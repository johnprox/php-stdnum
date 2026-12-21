<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ES;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\ES\Internal\DniControl;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Spanish DNI / NIE personal identity number value object.
 *
 * One class covers both natural-person forms, which share the mod-23 check
 * letter:
 *
 *   - **DNI** (Documento Nacional de Identidad, resident) — 8 digits + a check
 *     letter = `TABLE[digits mod 23]`;
 *   - **NIE** (Número de Identidad de Extranjero, foreigner) — a leading X/Y/Z
 *     mapped to 0/1/2, then 7 digits + the same mod-23 check letter.
 *
 * The DNI/NIE **is** the individual tax number (NIF), so this registers under
 * both {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure). The K/L/M special
 * NIFs and the CIF legal-entity form are a NIF-for-VAT concern handled by
 * {@see Vat}, not here. Input may carry whitespace and dashes; all are
 * stripped/upper-cased to the canonical 9-character form.
 *
 * Residual: the DNI is validated in the AEAT-canonical form of 8 digits + check
 * letter (9 chars), so an unpadded low DNI (e.g. `1234567L` for `01234567L`) fails
 * `InvalidLength` on its length alone — a leading zero does not change the `mod 23`
 * value, and both spellings carry the same check letter. Unpadded is common in the
 * wild — zero-pad to eight digits before validating.
 *
 * Provenance: the mod-23 scheme is sourced (Ministerio del Interior / AEAT);
 * see es.dni.
 *
 * Rules, sources and grades: docs/reference/es.md#es-dni-nie-provenance
 *
 * @link https://www.interior.gob.es/opencms/es/servicios-al-ciudadano/tramites-y-gestiones/dni/calculo-del-digito-de-control-del-nif-nie/ Ministerio del Interior — NIF/NIE control table and X/Y/Z substitution
 * @link https://sede.agenciatributaria.gob.es/Sede/ayuda/manuales-videos-folletos/manuales-practicos/guia-practica-cumplimentacion-modelo-censal-036/anexos/anexo-01-solicitud-nif-documentacion-aportar/informacion-sobre-numero-identificacion-fiscal/composicion-nif/personas-fisicas.html AEAT — DNI/NIE structure and leading zeros
 * @link https://www.boe.es/buscar/act.php?id=BOE-A-2007-15984 Agencia Estatal Boletín Oficial del Estado (consolidated tex… — Real Decreto 1065/2007 (Reglamento General de las actuaciones y los procedimientos de gest…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/spain-tin.pdf OECD (jurisdiction-supplied) — Spain - Information on Tax Identification Numbers
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Spain (ES), version 07/09/2015 — file TIN_-_country_sheet_ES_en.pdf in…
 * @link https://portal.seg-social.gob.es/wps/portal/importass/importass/Categorias/Altas,+bajas+y+modificaciones/Altas+y+afiliacion+de+trabajadores/Solicitar+el+numero+de+la+Seguridad+Social Tesorería General de la Seguridad Social (Import@ss) — Solicitar el Número de la Seguridad Social
 */
#[NumberType(
    iso: Iso::ES,
    kind: Kind::Person,
    name: 'DNI / NIE',
    localName: 'Documento Nacional de Identidad / Número de Identidad de Extranjero',
    abbreviation: 'DNI',
    additionalKinds: [Kind::Tax],
)]
final readonly class Dni implements Detectable, Formattable, Fakeable, SemanticExtractor, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidDniException::inputTooLarge($value);
            }

            $normalized = strtoupper(preg_replace('/[\s\-]+/', '', $value) ?? $value);

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The
            // DNI/NIE alphabet is digits, a leading X/Y/Z and a trailing check letter;
            // empty or anything else is InvalidFormat, a wrong-length in-alphabet value
            // is InvalidLength, and the all-digit middle stays InvalidFormat.
            if ($normalized === '' || preg_match('/[^0-9A-Z]/', $normalized) === 1) {
                throw InvalidDniException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 9) {
                throw InvalidDniException::invalidLength($normalized);
            }

            // Positions 1..7 (the seven middle characters) are always digits; only
            // the leading character (DNI digit / NIE letter) and the trailing check
            // letter may be non-digits.
            $middle = substr($normalized, 1, -1);
            if (! ctype_digit($middle)) {
                throw InvalidDniException::invalidFormat($normalized);
            }

            $first = $normalized[0];
            $control = $normalized[8];

            if (ctype_digit($first)) {
                // DNI: mod-23 over the leading 8 digits.
                $expected = DniControl::letter(substr($normalized, 0, 8));
            } elseif (str_contains('XYZ', $first)) {
                // NIE: X/Y/Z -> 0/1/2, then mod-23 over the resulting 8 digits.
                $expected = DniControl::letter((string) strpos('XYZ', $first).$middle);
            } else {
                throw InvalidDniException::invalidFormat($normalized);
            }

            if ($control !== $expected) {
                throw InvalidDniException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidDniException $e) {
            throw $e->forInput($value);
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
        } catch (InvalidDniException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value): bool
    {
        return self::tryParse($value) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason.
     */
    public static function check(#[\SensitiveParameter] string $value): ?InvalidReason
    {
        try {
            new self($value);

            return null;
        } catch (InvalidDniException $e) {
            return $e->reason;
        }
    }

    /**
     * Generate an eight-digit DNI with its mod-23 control letter by default.
     * Pass exactly X, Y or Z as niePrefix for that NIE's seven-digit form.
     * The optional selector follows seed and now to preserve positional seed use.
     * now is accepted and ignored: neither form encodes an issuance date.
     * Structural validity does not establish allocation or a reserved test number.
     *
     * @throws InvalidArgumentException when niePrefix is not null, X, Y or Z
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null, ?string $niePrefix = null): static
    {
        if ($niePrefix !== null && ! in_array($niePrefix, ['X', 'Y', 'Z'], true)) {
            throw new InvalidArgumentException('Dni::fake() niePrefix must be null, X, Y or Z.');
        }

        $rng = Fake::rng($seed);
        if ($niePrefix === null) {
            $body = sprintf('%08d', $rng->nextInt(0, 99_999_999));

            return new self($body.DniControl::letter($body));
        }

        $digits = sprintf('%07d', $rng->nextInt(0, 9_999_999));
        $body = (string) strpos('XYZ', $niePrefix).$digits;

        return new self($niePrefix.$digits.DniControl::letter($body));
    }

    /**
     * Corroboration surface: the mod-23 check letter only — no embedded date, so
     * a shallow (checksum-depth) match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public function niePrefix(): ?string
    {
        return ctype_digit($this->value[0]) ? null : $this->value[0];
    }

    public function registrationDigits(): string
    {
        return substr($this->value, $this->niePrefix() === null ? 0 : 1, -1);
    }

    public function controlLetter(): string
    {
        return $this->value[8];
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 9 characters, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(DniFormat $format = DniFormat::Raw): string
    {
        return match ($format) {
            DniFormat::Raw => $this->value,
            DniFormat::Masked => Mask::window($this->value, 1, 7),
            DniFormat::Separated => substr($this->value, 0, 8).'-'.substr($this->value, 8),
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

    /** Use the DNI including its control letter as the national VAT body. */
    public function toVat(): Vat
    {
        return new Vat($this->value);
    }
}
