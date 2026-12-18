<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SI;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\SI\Internal\EmsoFaker;
use Stdnum\Support\BirthDate;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\PersonalRegisterFields;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Slovenian EMŠO (enotna matična številka občana, Unique Master Citizen Number)
 * value object — the citizen registry number issued by the Central Population
 * Register (CRP).
 *
 * Thirteen digits `DD MM YYY RR SSS K`: a birth date whose year field is **three**
 * digits, a 2-digit **register number** (`RR`, not a geographic region), a 3-digit
 * serial (its value's band gives the sex — `<500` male, `≥500` female) and a
 * weighted mod-11 check digit.
 * The three-digit year resolves the century unambiguously — `<800` → 2000s
 * (2000–2799), otherwise 1000s (1800–1999) — so the birth date resolves and
 * **the future-date check applies** (the documented birth-date policy): a date after `now` is rejected, a deliberate
 * divergence from python-stdnum `si/emso`, which does not future-check.
 *
 * This is the ex-Yugoslav **JMBG** scheme; Slovenia is one of several successor
 * states that kept it. It is the citizen identifier only — Slovenia's tax number
 * (davčna številka, {@see Vat}) is a separate 8-digit number — so the EMŠO
 * registers as {@see Kind::Person} alone (docs/reference/si.md#si-emso-provenance), like the French NIR.
 *
 * The register field is **not validated** — but for a *sourced* reason, not "no
 * enumeration exists": Slovenia-native EMŠOs use register `50` (widened to `50`–`59`
 * in 2024), yet under ZCRP čl. 26(1) a person recorded before 1999-02-18 keeps the
 * EMŠO issued in another former-SFRJ republic, whose register code differs — so a
 * valid Slovenian-register EMŠO may carry a non-`50` code and enforcing one would
 * false-negative them (docs/development/architecture.md#vat-and-online-verification). Input may carry whitespace (the only separator the
 * source recognises); it is stripped. Pass `now` to override the reference date.
 *
 * Provenance: the weighted mod-11 check digit (weights `7…2` twice, `K = 11 − r`,
 * remainder 0 → 0, remainder 1 → invalid) is [SOURCED] to **two** independent state
 * instruments — *Uredba o načinu določanja OIŠ* (Ur. l. RS 8/1999 čl. 4) and ZPIZ
 * *Modul 11* (Priloga 6, two worked examples `1001939010017` / `2001939010010`).
 * The 13-digit layout + sex band are [SOURCED] to **ZCRP čl. 8(2)** (as amended by
 * ZCRP-B, Ur. l. RS 32/2024); only the three-digit-year `<800` century split is
 * [CORROBORATED:si-emso-century] (Wikipedia JMBG/EMŠO + python-stdnum). See si.emso.
 *
 * Rules, sources and grades: docs/reference/si.md#si-emso-provenance
 *
 * @link https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/1999-01-0345 Vlada Republike Slovenije, Uradni list RS — Uredba o načinu določanja osebne identifikacijske številke, Uradni list RS št. 8/1999 (10.…
 * @link https://www.fu.gov.si/davki_in_druge_dajatve/poslovanje_z_nami/vpis_v_davcni_register_in_davcna_stevilka Finančna uprava Republike Slovenije (FURS) — Vpis v davčni register in davčna številka
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/slovenia-tin.pdf Finančna uprava Republike Slovenije, via the OECD AEOI porta… — Jurisdiction's name: SLOVENIA — Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::SI,
    kind: Kind::Person,
    name: 'EMŠO',
    localName: 'enotna matična številka občana',
    abbreviation: 'EMŠO',
)]
final readonly class Emso implements EncodesSex, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use PersonalRegisterFields;
    use SerializesDatedIdentifier;

    /** Check-digit weights over the first twelve digits (7…2 twice). */
    private const WEIGHTS = [7, 6, 5, 4, 3, 2, 7, 6, 5, 4, 3, 2];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidEmsoException::inputTooLarge($value);
            }

            $normalized = preg_replace('/\s+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidEmsoException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 13) {
                throw InvalidEmsoException::invalidLength($normalized);
            }

            // The three-digit year resolves the century: <800 -> 2000s, else 1000s.
            // The birth date (a real, non-future calendar date) is checked before the
            // check digit, matching the oracle's order.
            $day = (int) substr($normalized, 0, 2);
            $month = (int) substr($normalized, 2, 2);
            $yyy = (int) substr($normalized, 4, 3);
            $year = $yyy < 800 ? 2000 + $yyy : 1000 + $yyy;

            if (BirthDate::check($year, $month, $day, $now)->violation !== null) {
                throw InvalidEmsoException::invalidDate($normalized);
            }
            if (self::checkDigit($normalized) !== (int) $normalized[12]) {
                throw InvalidEmsoException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidEmsoException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    /**
     * Complete dates1900..2099 with ordinary register50 and exact sex bands.
     * Structural generation only; no issuance, allocation or reservation claim.
     */
    public static function fake(?DateTimeImmutable $birthDate = null, ?string $sex = null, ?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return EmsoFaker::build($birthDate, $sex, $seed, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidEmsoException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): bool
    {
        return self::tryParse($value, $now) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason.
     */
    public static function check(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?InvalidReason
    {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidEmsoException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the weighted mod-11 check digit and the embedded,
     * century-resolved, non-future birth date — a middle-depth match in
     * `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 13 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(EmsoFormat $format = EmsoFormat::Raw): string
    {
        return match ($format) {
            EmsoFormat::Raw => $this->value,
            EmsoFormat::Masked => Mask::window($this->value, 0, 7),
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

    /**
     * The weighted mod-11 check digit over the first twelve digits, per ZPIZ
     * *Modul 11* (Priloga 6): `K = 11 − (Σ wᵢ·dᵢ mod 11)`, with two seams —
     * remainder 0 → `K = 0`, and remainder 1 → **the number is invalid** (*"Če je
     * ostanek pri delitvi enak '1', je številka napačna"*: no such EMŠO is ever
     * issued). `(11 − r) mod 11` yields 0 for r=0 and 10 for r=1; a returned 10
     * never equals a base-10 check digit, so the r=1 base is rejected. This
     * is the opposite of the SI davčna convention (si.vat §c) and diverges from
     * python-stdnum `si/emso`, whose `mod 10` wrongly maps r=1 → 0.
     */
    private static function checkDigit(#[\SensitiveParameter] string $digits): int
    {
        $total = Weighted::sum($digits, self::WEIGHTS);

        return (11 - $total % 11) % 11;
    }
}
