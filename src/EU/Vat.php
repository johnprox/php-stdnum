<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use ReflectionMethod;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\BranchFaceted;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\DispatchingDetectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Contract\TemporalNationalVatNumber;
use Stdnum\InvalidNumberException;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\InputBound;
use Stdnum\Support\SerializesDatedIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * EU VAT identification number — a dispatcher/facade over the national VAT
 * validators, not a validator of digits itself.
 *
 * An EU VAT is a two-letter country prefix followed by that member state's
 * national VAT number. This type strips and resolves the prefix (resolving the
 * Greek VAT prefix `EL` to ISO `GR`, and canonicalizing a friendly `GR` input
 * back to `EL` for the stored value and the VIES country code — gr.vat), looks
 * the national VAT validator up in the registry, and delegates the actual
 * validation to it. It adds **no** national logic: the checksum, length and
 * format rules live in each national `Vat` type, reachable directly as well
 * ({@see \Stdnum\IT\PartitaIva\PartitaIva}, {@see \Stdnum\DE\Vat}). New member
 * states are additive — register a national VAT type and the dispatcher routes
 * to it with no change here.
 *
 * As an {@see ExistenceVerifiable} it exposes the (country code, national
 * number) pair the VIES verifier needs, so any EU VAT is checkable against VIES
 * through the one verifier already built ({@see \Stdnum\Vies\Vies}) — the
 * facade performs no I/O itself.
 *
 * It reports, instead of a national reason, the declared Union-level classes that
 * are not VAT numbers ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the OSS
 * and IOSS numbers, Northern Ireland's XI VAT, and the cross-border SME scheme's EX
 * number when its base is a valid VAT number (`eu-sme-ex-number`, consulted only
 * after the national type refused the value). The customs EORI number (`eu-eori`) is
 * declared only: where a Member State builds it from the VAT number it is that VAT
 * number, so no shape separates it.
 *
 * Rules, sources and grades: docs/reference/eu.md#eu-vat-provenance-and-dispatch
 * (A dispatcher with no identifier of its own: each national VAT type carries its sources.)
 */
#[NumberType(
    iso: Iso::EU,
    kind: Kind::Vat,
    name: 'EU VAT',
    localName: 'VAT identification number',
    abbreviation: 'VAT',
)]
final readonly class Vat implements BranchCorroborated, BranchFaceted, DispatchingDetectable, TemporalDetectable, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    /** The full canonical VAT: country prefix + national number, no separators. */
    public string $value;

    /** The two-letter VAT country prefix as written (e.g. `IT`, `DE`, `EL`). */
    public string $prefix;

    /** The resolved member state (Greece resolves from the `EL` prefix). */
    public Iso $country;

    private NationalVatNumber $national;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);

            if (preg_match('/\A[A-Z]{2}/', $normalized) !== 1) {
                throw InvalidVatException::invalidFormat($value);
            }

            $prefix = substr($normalized, 0, 2);
            $rest = substr($normalized, 2);

            // A prefix this dispatcher does not route may still be a REAL identifier
            // we deliberately do not model — the non-Union OSS number (EU + 9 digits)
            // and Northern Ireland's XI VAT are both declared classes with a published
            // shape. Saying so beats an InvalidComponent that reads like a typo, and it
            // is reported identically by the constructor, parse() and check()
            // (docs/development/architecture.md#validation-and-typed-failures).
            $country = self::countryFor($prefix);
            if ($country === null) {
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($value);
                }

                throw InvalidVatException::unsupportedCountry($value, $prefix);
            }

            $class = self::nationalVatClass($country);
            if ($class === null) {
                // A prefix that names a country with no national VAT type may still
                // open a declared class: `IM` resolves to Iso::IM (Isle of Man), yet an
                // `IM` + ten-digit value is the EU import scheme's IOSS number, not a
                // Manx VAT number — and `IN` (India) likewise opens the IOSS
                // intermediary number. Same placement and same reason on every path as
                // the unrouted-prefix branch above (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($value);
                }

                throw InvalidVatException::unsupportedCountry($value, $prefix);
            }

            try {
                // National-only path (docs/development/architecture.md#vat-and-online-verification): does NOT strip a prefix again, so a
                // doubled prefix like DEDE… / ELGR… — where $rest still leads with the
                // country prefix — is rejected instead of silently re-stripped.
                //
                // Forward the reference instant to the delegates whose national
                // validation depends on it (the BG/CZ/LV personal-code forms), so an
                // EU VAT can be pinned to $now instead of the wall clock; the
                // date-free delegates take the plain entry.
                $national = is_a($class, TemporalNationalVatNumber::class, true)
                    ? $class::fromNationalNumber($rest, $now)
                    : $class::fromNationalNumber($rest);
            } catch (InvalidNumberException $e) {
                // A value the national type refused may still be a declared EU-level
                // class: a valid VAT number followed by the suffix EX is the cross-border
                // SME scheme's EX number (Directive 2006/112/EC art. 284(3)), not a
                // malformed VAT number. Consulted only after the delegate refused the
                // value, so it can never claim a valid one (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($value);
                }

                throw InvalidVatException::national($value, $e->reason);
            }

            // Canonicalize the Greek prefix: GR is the ISO 3166 code, but the VAT
            // prefix sanctioned by Directive 2006/112/EC art. 215 — and the only
            // spelling VIES accepts — is EL. Storing GR would validate offline yet
            // make an invalid VIES request (GR → INVALID_INPUT).
            $this->national = $national;
            $this->prefix = self::canonicalPrefix($prefix);
            $this->country = $country;
            $this->value = $this->prefix.$national->value();
        } catch (InvalidVatException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Canonicalize a VAT prefix to the spelling the value and VIES both use:
     * Greece's ISO code `GR` becomes its VAT prefix `EL`; all others are
     * unchanged.
     */
    private static function canonicalPrefix(#[\SensitiveParameter] string $prefix): string
    {
        return $prefix === 'GR' ? 'EL' : $prefix;
    }

    /** The immutable delegate already validated at construction time. */
    public function toNational(): NationalVatNumber
    {
        return $this->national;
    }

    /**
     * Revalidate a registered national VAT number in its EU representation.
     * BG, CZ and LV require an explicit reference day, even for company forms.
     *
     * @throws InvalidArgumentException For an unregistered implementation or a missing required day.
     * @throws InvalidVatException If the EU number fails validation on that day.
     */
    public static function fromNational(
        #[\SensitiveParameter] NationalVatNumber $national,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): self {
        if ($national instanceof TemporalNationalVatNumber && $now === null) {
            throw new InvalidArgumentException('This national VAT type requires an explicit reference day.');
        }

        /** @var string $iso Every registered NationalVatNumber has a country. */
        $iso = Registry::resolve($national::class)['iso'];

        return new self(self::canonicalPrefix($iso).$national->value(), $now);
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidVatException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): bool
    {
        return self::tryParse($value, $now) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason —
     * the national validator's own reason when the prefix routed successfully.
     */
    public static function check(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?InvalidReason
    {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidVatException $e) {
            return $e->reason;
        }
    }

    /**
     * Generate through a national Faker, defaulting to the stable DE domain.
     *
     * Country aliases follow countryFor(); GR and EL produce canonical EL.
     * The delegate receives seed and now unchanged, with no dispatcher draw.
     * National formation options remain on the national types. No registration
     * or allocation is implied by the resulting prefixed structural value.
     */
    public static function fake(?string $country = null, ?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $resolved = self::countryFor($country ?? 'DE');
        $class = $resolved === null ? null : self::nationalVatClass($resolved);
        if ($class === null || ! is_a($class, Fakeable::class, true)) {
            throw new InvalidArgumentException('EU VAT Faker requires a country with a national Faker.');
        }

        // Fakeable declares only the no-argument call: parameter positions vary
        // between types. Invoke the named seed/now convention checked by the
        // registry contract tests without pretending the interface declares it.
        $national = (new ReflectionMethod($class, 'fake'))->invokeArgs(null, ['seed' => $seed, 'now' => $now]);
        if (! $national instanceof NationalVatNumber) {
            throw new LogicException('A national VAT Faker must return a national VAT number.');
        }

        return new static(self::canonicalPrefix($resolved->value).$national->value(), $now);
    }

    /**
     * Resolve a two-letter VAT prefix to its member state, or null when the
     * prefix is not a supported national issuer.
     *
     * Handles the one prefix that differs from the ISO 3166-1 code: Greece
     * issues VAT under `EL` while its country code is `GR`. The supranational
     * `EU` prefix (One-Stop-Shop / self) is explicitly refused so the dispatcher
     * never routes to its own jurisdiction.
     */
    public static function countryFor(#[\SensitiveParameter] string $prefix): ?Iso
    {
        $prefix = strtoupper($prefix);

        $code = $prefix === 'EL' ? 'GR' : $prefix; // Greek VAT prefix quirk
        $iso = Iso::tryFrom($code);

        return $iso?->isOfficiallyAssigned() ? $iso : null;
    }

    /**
     * The registered national VAT validator for a member state, or null when
     * none is registered yet. Requires the {@see NationalVatNumber} capability
     * (the prefix-free dispatch entry) and never resolves to the dispatcher
     * itself — which is a VAT type but deliberately not a national node.
     *
     * @return class-string<NationalVatNumber>|null
     */
    private static function nationalVatClass(#[\SensitiveParameter] Iso $country): ?string
    {
        foreach (Registry::byIso($country) as $entry) {
            if ($entry['kind'] !== Kind::Vat->value) {
                continue;
            }
            if ($entry['class'] === self::class) {
                continue; // defensive: never route back into the dispatcher
            }
            if (is_a($entry['class'], NationalVatNumber::class, true)) {
                return $entry['class'];
            }
        }

        return null;
    }

    /**
     * Corroboration surface (MAXIMAL): the **union of its delegates' maxima** — a
     * checksum plus an embedded birth date, because the facade routes to national
     * types whose deepest branches validate a date (the Czech/Bulgarian/Latvian
     * personal-code VAT forms). The static surface must be at least the union of what
     * any delegate can report, or the per-value {@see corroborations()} — which
     * propagates the delegate's set verbatim — would exceed it and silently violate
     * the `corroborations() ⊆ corroboration()` contract. The per-value set narrows
     * this back to exactly what the routed national value cleared, so a facade
     * never out-ranks the national node it wraps.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): the facade credits exactly
     * what its delegate validated — never more. A dispatcher adds no digit logic of
     * its own, so it inherits the routed national value's actual branch evidence
     * (its `corroborations()` when the national type refines per value, else its
     * static `corroboration()`). This enforces the invariant that a facade's
     * corroboration depth cannot exceed its delegate's: a national structure-only
     * branch (e.g. the Czech leading-6 form, or a French 000-pseudo-SIREN with an
     * alphanumeric key) yields `[]` here too, so the dispatcher never outranks the
     * exact national validator it wraps.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->national instanceof BranchCorroborated
            ? $this->national->corroborations()
            : $this->national::corroboration();
    }

    /**
     * Branch-level facets (Registry and detection): the facade advertises exactly what its
     * routed delegate is. A dispatcher has **no identity of its own** — it
     * validates a member state's national number, not an identifier of the
     * Union — so it carries the
     * per-value facets the delegate reports (its `kinds()` when the national type
     * refines per value, e.g. `ES\Vat` K-form → `{vat, tax, person}`, else the
     * national type's class-level facets). For example,
     * `Stdnum::detect('ESK0000000T', Scope::country(Iso::EU))` labels the EU VAT
     * candidate with the Spanish number's person, tax and VAT facets.
     *
     * The facade's `#[NumberType]` stays `{vat}` on purpose (widening it would index
     * the dispatcher under every national facet in the registry), so its advertised
     * `kinds()` can exceed its own declared set — the one place the "subset of the
     * declared kinds" note is read against the delegate, not the facade.
     *
     * @return list<Kind>
     */
    public function kinds(): array
    {
        if ($this->national instanceof BranchFaceted) {
            return $this->national->kinds();
        }

        $nationalClass = $this->national::class;
        foreach (Registry::all() as $entry) {
            if ($entry['class'] === $nationalClass) {
                return array_map(static fn (string $k): Kind => Kind::from($k), Registry::kindsOf($entry));
            }
        }

        return [Kind::Vat];
    }

    /**
     * The national type this facade delegated to — so detection collapses the two
     * into one match instead of tying.
     */
    public function delegateType(): string
    {
        return $this->national::class;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: prefix + national number, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the VAT country prefix (pure — no I/O). VIES
     * keys Greece under its VAT prefix `EL`, so the prefix — not the ISO code —
     * is what the service expects.
     */
    public function existenceCountryCode(): string
    {
        return $this->prefix;
    }

    /**
     * VIES existence-check input: the national number without the prefix.
     */
    public function existenceNationalNumber(): string
    {
        return $this->national->value();
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Separated => $this->prefix.' '.$this->national->value(),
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
