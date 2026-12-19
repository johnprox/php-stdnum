<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum;

use DomainException;
use Exception;
use ReflectionProperty;
use SensitiveParameter;
use Stdnum\Contract\InvalidReason;
use Stdnum\Support\InputBound;
use Stdnum\Support\Redact;

/**
 * Base class every per-number exception extends.
 *
 * Carries a bounded or redacted input label and a typed {@see InvalidReason}.
 *
 * **Input retention depends on the type.** By default, an exception from a
 * constructor, `parse()`, or a national VAT number's `fromNationalNumber()`
 * carries `Redact::label($argument)`, where `$argument`
 * is the exact string the caller passed to that entry point: not the
 * whitespace-stripped, upper-cased, prefix-stripped, zero-padded or re-separated
 * form the type went on to examine. `DE\Vat::parse(' de 135792461 ')` and
 * `EU\Vat::parse(' de 135792461 ')` both carry `' de 135792461 '` (docs/development/architecture.md#privacy-and-disclosure).
 * The same retention rules apply to the factory's argument for direct factory calls.
 *
 * **The message never contains the input** — not as written, not normalised, not
 * as a preview of its first or last bytes: it names the type and the reason, e.g.
 * `German VAT has an invalid ISO 7064 Mod 11,10 check digit.` Consumer
 * applications log exception messages, and these inputs are personal identifiers.
 * Treat `$value` as personal data.
 *
 * The public property retains a length-bounded label. Ordinary short inputs may
 * be retained verbatim. Oversized inputs have a bounded preview, and types
 * with stricter retention policies can redact their input entirely.
 *
 * With trace arguments enabled, PHP wraps arguments marked #[SensitiveParameter]
 * in SensitiveParameterValue. This redacts them in rendered package frames.
 * A wrapper can still hold the original argument for the lifetime of the
 * exception. Application, framework and third-party frames follow their own
 * argument-handling policies.
 */
abstract class InvalidNumberException extends DomainException
{
    /**
     * The input label, bounded by {@see Redact::label} or redacted by the type.
     */
    public readonly string $value;

    /**
     * Final so {@see inputTooLarge()} can safely construct `new static` — the
     * shared factory must be able to build any subclass, which requires every
     * subclass to keep this exact signature. No subclass declares its own
     * constructor today; this makes that a guarantee rather than a coincidence.
     */
    final public function __construct(
        #[SensitiveParameter] string $value,
        public readonly InvalidReason $reason,
        string $message,
    ) {
        $this->value = $this->retainedInput($value);
        parent::__construct($message);
    }

    /**
     * This exception, carrying `$input` as its {@see $value} and unchanged in every
     * other respect: class, reason, message, code, file, line and trace.
     *
     * The checks inside a type build their exceptions from the form they examine,
     * so each public entry point calls this once, on the way out, with the
     * argument its caller passed (docs/development/architecture.md#privacy-and-disclosure). The copy keeps the original's
     * file, line and trace, so a stack trace still leads to the check that rejected
     * the value rather than to this method. Returns this same exception when it
     * already carries `$input`.
     *
     * @internal The library's entry points call it; it is not part of the public API.
     */
    final public function forInput(#[SensitiveParameter] string $input): static
    {
        if ($this->value === $this->retainedInput($input)) {
            return $this;
        }

        $copy = new static($input, $this->reason, $this->getMessage());
        $copy->file = $this->file;
        $copy->line = $this->line;
        (new ReflectionProperty(Exception::class, 'trace'))->setValue($copy, $this->getTrace());

        return $copy;
    }

    /** Sensitive identifier subclasses may retain no part of an input. */
    protected function retainedInput(#[SensitiveParameter] string $value): string
    {
        return Redact::label($value);
    }

    /**
     * The one resource refusal, shared by every type (docs/development/architecture.md#validation-and-typed-failures).
     *
     * Defined once here rather than per subclass because the outcome is
     * type-independent: it carries no identifier rule, so there is nothing for a
     * subclass to say about it. Each type still throws its OWN exception class —
     * `new static` — so an existing `catch (InvalidVatException)` keeps working
     * and the boundary methods stay total.
     *
     * It deliberately does NOT reuse `invalidLength()`: that factory's message
     * asserts how many digits the identifier must have, which is a claim about a
     * value nobody has looked at.
     */
    public static function inputTooLarge(#[SensitiveParameter] string $value): static
    {
        return new static($value, InputRejection::TooLarge, sprintf(
            'Input is longer than the %d-byte limit this library will inspect; '
            .'it was refused without being examined, so no conclusion is drawn about the number it may contain.',
            InputBound::MAX_INPUT_LENGTH,
        ));
    }
}
