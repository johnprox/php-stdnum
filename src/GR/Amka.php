<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GR;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GR\Internal\AmkaFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Greek AMKA (Αριθμός Μητρώου Κοινωνικής Ασφάλισης, social security number) value
 * object — the personal identifier every resident and worker in Greece must hold.
 *
 * Eleven digits `DDMMYY SSSS C`: a `DDMMYY` birth date, a **four-digit serial**
 * whose last digit's parity encodes sex (odd = male, even = female), and a
 * **Luhn** check digit over all eleven digits. The AMKA is the **social-security**
 * number, distinct from the Greek tax number (ΑΦΜ / AFM, the 9-digit number behind
 * {@see Vat}); it registers as {@see Kind::Person} alone.
 *
 * The two-digit year carries **no century marker**, so the birth date does not
 * resolve to one century — it is validated only as a real calendar date in *some*
 * century (the 1900s, falling back to the 2000s only for `290200` → 2000-02-29),
 * matching python-stdnum `gr/amka`. Because the century does not resolve,
 * **the future-date check does not apply** (docs/reference/gr.md#gr-amka-provenance): there is no unambiguous year to compare
 * against `now`, and the corroborated heuristic always yields a past date, so no
 * future case exists to reject. For the same reason the birth date is not exposed
 * as reliable semantics (no {@see \Stdnum\Contract\SemanticExtractor}).
 *
 * Input may carry whitespace and `-` separators; both are stripped.
 *
 * Provenance: the 11-digit structure, the `DDMMYY` prefix, the sex digit and the
 * Luhn check are [SOURCED] (amka.gr) and corroborated by python-stdnum `gr/amka`.
 * See gr.amka.
 * The Luhn check digit is [SOURCED] (gr.amka, upgraded 2026-07-21): a Region of
 * Attica government operational manual for a live state platform names *"Αριθμός
 * κοινωνικής ασφάλισης (AMKA)"* and states that the application validates it *"με
 * βάση τον αλγόριθμο Luhn"*. Not the issuing ministry, but an official government
 * specification applying the algorithm to this exact identifier, so the rule is
 * published.
 *
 * Generation uses a complete-date projection and positive serial, without a sex
 * selector or recoverable-century promise. DPA decision24/2013 §11 and Attica's
 * 2024 operational manual source that narrower domain (docs/reference/gr.md#gr-amka-provenance).
 *
 * Rules, sources and grades: docs/reference/gr.md#gr-amka-provenance
 *
 * @link https://www.dpa.gr/sites/default/files/2019-10/24_2013_2_-_12_12a_14.pdf Hellenic DPA decision24/2013 §11 — AMKA formation
 * @link https://www.socialattica.gr/sites/default/files/field/file/apps/paradoteo_iii_egheiridio_hrisis_-stelehi_domon_1.pdf Region of Attica operational manual, 13 June 2024 pp.11–12 — AMKA Luhn
 * @link https://diavgeia.gov.gr/doc/%CE%A8%CE%92%CE%A6%CE%A046%CE%9D%CE%9B%CE%94%CE%93-%CE%A0%CE%A7%CE%96?inline=true Υπουργείο Εργασίας και Κοινωνικής Ασφάλισης, Γενική Γραμματε… — Εγκύκλιος «Οδηγίες για την απόδοση και τη λειτουργία του Αριθμού Μητρώου Κοινωνικής Ασφάλι…
 * @link https://mitos.gov.gr/index.php/%CE%94%CE%94:%CE%88%CE%BA%CE%B4%CE%BF%CF%83%CE%B7_%CE%91%CE%9C%CE%9A%CE%91_%CF%83%CE%B5_%CE%88%CE%BB%CE%BB%CE%B7%CE%BD%CE%B5%CF%82_%CF%80%CE%BF%CE%BB%CE%AF%CF%84%CE%B5%CF%82_%CE%BA%CE%B1%CE%B9_%CE%BF%CE%BC%CE%BF%CE%B3%CE%B5%CE%BD%CE%B5%CE%AF%CF%82_(%CE%B5%CE%BD%CE%AE%CE%BB%CE%B9%CE%BA%CE%BF%CE%B9) Εθνικό Μητρώο Διοικητικών Διαδικασιών (mitos.gov.gr), θεσμικ… — ΔΔ: Έκδοση ΑΜΚΑ σε Έλληνες πολίτες και ομογενείς (ενήλικοι)
 * @link https://docs.govhub.gr/ipiresies/gsisregistry/pliroforiesforologikoumitroouv1.pdf Υπουργείο Οικονομικών, Κέντρο Διαλειτουργικότητας — Γ.Γ.Π.Σ.… — Πληροφορίες Φορολογικού Μητρώου (Α.Α.Δ.Ε.), έκδοση 1.0
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/greece-tin.pdf OECD (jurisdiction-supplied) — Greece - Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::GR,
    kind: Kind::Person,
    name: 'AMKA',
    localName: 'Αριθμός Μητρώου Κοινωνικής Ασφάλισης',
    abbreviation: 'AMKA',
)]
final readonly class Amka implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidAmkaException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                // Three characters (digits or Greek capitals with Latin homographs, the
                // third a letter) followed by a valid ΑΦΜ is the Greek Personal Number
                // (Π.Δ. 40/2025) — a declared class, not a typo. It can only be met here,
                // at the format rejection, since its letters are what make it non-digit
                // (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidAmkaException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidAmkaException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidAmkaException::invalidLength($normalized);
            }
            // The Luhn check runs before the date, matching the oracle's order.
            if (! Luhn::isValid($normalized)) {
                throw InvalidAmkaException::invalidChecksum($normalized);
            }
            if (! self::dateResolves($normalized)) {
                throw InvalidAmkaException::invalidDate($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidAmkaException $e) {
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
        } catch (InvalidAmkaException) {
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
        } catch (InvalidAmkaException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the Luhn check digit and the embedded (calendar-valid,
     * century-ambiguous) birth date — a middle-depth match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Complete nonfuture date projection in 1900-2099 and positive serial.
     * Only DDMMYY is encoded; the century is not recoverable (docs/reference/gr.md#gr-amka-provenance).
     * No sex selector or administrative-date branch is offered.
     */
    public static function fake(?DateTimeImmutable $birthDate = null, ?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return AmkaFaker::build($birthDate, $seed, $now);
    }

    public function value(): string
    {
        return $this->value;
    }

    /** DDMMYY with no century. */
    public function getDateCode(): string
    {
        return substr($this->value(), 0, 6);
    }

    /**
     * Canonical form: the fixed 11 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(AmkaFormat $format = AmkaFormat::Raw): string
    {
        return match ($format) {
            AmkaFormat::Raw => $this->value,
            AmkaFormat::Masked => Mask::window($this->value, 0, 6),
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
     * The `DDMMYY` prefix is a real calendar date in the 1900s or the 2000s. The
     * two-digit year has no century marker, so — like the oracle — the 1900s are
     * tried first and the 2000s only as a fallback (relevant solely for
     * `290200` → 2000-02-29, a leap day the 1900s cannot represent).
     */
    private static function dateResolves(#[\SensitiveParameter] string $digits): bool
    {
        $day = (int) substr($digits, 0, 2);
        $month = (int) substr($digits, 2, 2);
        $year = (int) substr($digits, 4, 2);

        return checkdate($month, $day, 1900 + $year) || checkdate($month, $day, 2000 + $year);
    }
}
