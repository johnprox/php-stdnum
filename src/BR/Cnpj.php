<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BR;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\BR\Internal\CnpjChecksum;
use Stdnum\BR\Internal\CnpjFaker;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Brazilian CNPJ: numeric legacy and uppercase alphanumeric forms in one type.
 * Root8 and establishment order4 precede two decimal MOD11 controls. ASCII-48
 * preserves the numeric algorithm. Accepts bare or XX.XXX.XXX/XXXX-NN text.
 * Getters expose encoded text, never assignment, company existence, status or
 * branch authorization. No registration queries are performed.
 * Sources, rules and limitations: docs/reference/br.md#br-cnpj-provenance.
 *
 * @link https://normas.receita.fazenda.gov.br/sijut2consulta/link.action?idAto=127567 Consolidated IN2119
 * @link https://normas.receita.fazenda.gov.br/sijut2consulta/link.action?idAto=141102 IN2229 and rectified AnnexXV
 * @link https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/documentos-tecnicos/cnpj RFB/SERPRO technical manual and reference code
 * @link https://www.gov.br/receitafederal/pt-br/assuntos/orientacao-tributaria/cadastros/cnpj/tabelas-utilizadas-pelo-programa-cnpj/anexo_viii_in_rfb_20119_2022.pdf CNPJ rural natural-person enrolment, item1.1.61
 */
#[NumberType(iso: Iso::BR, kind: Kind::Company, name: 'Brazilian legal entity register number', localName: 'Cadastro Nacional da Pessoa Jurídica', abbreviation: 'CNPJ', additionalKinds: [Kind::Tax, Kind::Person], id: 'br.cnpj')]
final readonly class Cnpj implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidCnpjException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9A-Z]+\z/D', $normalized) !== 1) {
                if (preg_match('/\A[0-9A-Z]{2}\.[0-9A-Z]{3}\.[0-9A-Z]{3}\/[0-9A-Z]{4}-[0-9]{2}\z/D', $normalized) !== 1) {
                    throw InvalidCnpjException::invalidFormat($normalized);
                }
                $normalized = str_replace(['.', '/', '-'], '', $normalized);
            }
            if (strlen($normalized) !== 14) {
                throw InvalidCnpjException::invalidLength($normalized);
            }
            if (preg_match('/\A[0-9A-Z]{12}[0-9]{2}\z/D', $normalized) !== 1) {
                throw InvalidCnpjException::invalidFormat($normalized);
            }
            if ($normalized === '00000000000000') {
                throw InvalidCnpjException::invalidComponent($normalized);
            }
            if (CnpjChecksum::digits(substr($normalized, 0, 12)) !== substr($normalized, 12)) {
                throw InvalidCnpjException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidCnpjException $exception) {
            throw $exception->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidCnpjException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value): bool
    {
        return self::tryParse($value) !== null;
    }

    public static function check(#[\SensitiveParameter] string $value): ?InvalidReason
    {
        try {
            new self($value);

            return null;
        } catch (InvalidCnpjException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Numeric by default; alphanumeric selects a first-letter synthetic subset.
     * Both domains qualify shape and controls only; now is ignored.
     */
    public static function fake(
        #[\SensitiveParameter] bool $alphanumeric = false,
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(CnpjFaker::build(Fake::rng($seed), $alphanumeric));
    }

    public function getBody(): string
    {
        return substr($this->value, 0, 12);
    }

    public function getRoot(): string
    {
        return substr($this->value, 0, 8);
    }

    public function getEstablishmentOrder(): string
    {
        return substr($this->value, 8, 4);
    }

    public function getCheckDigits(): string
    {
        return substr($this->value, 12);
    }

    /** Keep the eight-position root and recompute both controls for the supplied order. */
    public function withEstablishmentOrder(#[\SensitiveParameter] string $order): self
    {
        if (preg_match('/\A[0-9A-Z]{4}\z/D', $order) !== 1) {
            throw new InvalidArgumentException('A CNPJ establishment order requires four ASCII digits or uppercase letters.');
        }

        $body = $this->getRoot().$order;

        return new self($body.CnpjChecksum::digits($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] CnpjFormat $format = CnpjFormat::Raw): string
    {
        return match ($format) {
            CnpjFormat::Raw => $this->value,
            CnpjFormat::Masked => Mask::window($this->value),
            CnpjFormat::Separated => substr($this->value, 0, 2).'.'.substr($this->value, 2, 3).'.'.substr($this->value, 5, 3).'/'.$this->getEstablishmentOrder().'-'.$this->getCheckDigits(),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
