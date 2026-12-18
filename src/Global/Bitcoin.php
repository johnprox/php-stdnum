<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Bitcoin mainnet and testnet payment destination encodings (docs/reference/banking-and-securities.md#global-bitcoin-provenance). */
#[GlobalNumberType(kind: Kind::Object, name: 'Bitcoin payment address', id: 'global.bitcoin')]
final readonly class Bitcoin implements Detectable, SensitiveIdentifier, Formattable, SemanticExtractor, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    private const BASE58 = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';

    private const BECH32 = 'qpzry9x8gf2tvdw0s3jn54khce6mua7l';

    private const GENERATORS = [0x3B6A57B2, 0x26508E6D, 0x1EA119FA, 0x3D4233DD, 0x2A1462B3];

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBitcoinException::inputTooLarge($value);
        }
        $lower = strtolower($value);
        if (str_starts_with($lower, 'bc1') || str_starts_with($lower, 'tb1')) {
            if ($value !== $lower && $value !== strtoupper($value)) {
                throw InvalidBitcoinException::invalidFormat($value);
            }
            self::checkWitness($lower);
            $value = $lower;
        } else {
            self::checkLegacy($value);
        }
        $this->number = new SensitiveParameterValue($value);
    }

    private static function checkLegacy(#[\SensitiveParameter] string $value): void
    {
        if ($value === '' || strspn($value, self::BASE58) !== strlen($value)) {
            throw InvalidBitcoinException::invalidFormat($value);
        }
        // Decode base 58 by multiplying a little-endian byte string.
        $bytes = '';
        foreach (str_split($value) as $char) {
            $carry = (int) strpos(self::BASE58, $char);
            for ($i = 0, $size = strlen($bytes); $i < $size; $i++) {
                $total = ord($bytes[$i]) * 58 + $carry;
                $bytes[$i] = chr($total & 255);
                $carry = $total >> 8;
            }
            if ($carry !== 0) {
                // Emit the final carry as one unsigned byte (at most 57).
                $bytes .= pack('C', $carry);
            }
        }
        $decoded = str_repeat("\0", strspn($value, '1')).strrev($bytes);
        if (strlen($decoded) !== 25) {
            throw InvalidBitcoinException::invalidLength($value);
        }
        if (! in_array(ord($decoded[0]), [0, 5, 111, 196], true)) {
            throw InvalidBitcoinException::invalidComponent($value);
        }
        $body = substr($decoded, 0, 21);
        $digest = hash('sha256', hash('sha256', $body, true), true);
        if (substr($decoded, 21) !== substr($digest, 0, 4)) {
            throw InvalidBitcoinException::invalidChecksum($value);
        }
    }

    private static function checkWitness(#[\SensitiveParameter] string $value): void
    {
        $data = substr($value, 3);
        if (strspn($data, self::BECH32) !== strlen($data)) {
            throw InvalidBitcoinException::invalidFormat($value);
        }
        // One version symbol, a program encoded in 5-bit groups, six checksum symbols.
        $groupCount = strlen($data) - 7;
        $bits = $groupCount * 5;
        $length = intdiv($bits, 8);
        if ($length < 2 || $length > 40) {
            throw InvalidBitcoinException::invalidLength($value);
        }
        $version = (int) strpos(self::BECH32, $data[0]);
        if ($version > 16) {
            throw InvalidBitcoinException::invalidComponent($value);
        }
        if ($version === 0 && ! in_array($length, [20, 32], true)) {
            throw InvalidBitcoinException::invalidLength($value);
        }
        $padding = $bits % 8;
        $last = (int) strpos(self::BECH32, $data[$groupCount]);
        if ($padding > 4 || ($last & ((1 << $padding) - 1)) !== 0) {
            throw InvalidBitcoinException::invalidFormat($value);
        }
        // BIP-173 HRP expansion: high five-bit groups, zero, low groups.
        $first = ord($value[0]);
        $second = ord($value[1]);
        $symbols = [$first >> 5, $second >> 5, 0, $first & 31, $second & 31];
        foreach (str_split($data) as $char) {
            $symbols[] = (int) strpos(self::BECH32, $char);
        }
        $residue = 1;
        foreach ($symbols as $symbol) {
            $feedback = $residue >> 25;
            $residue = (($residue & 0x1FFFFFF) << 5) ^ $symbol;
            foreach (self::GENERATORS as $bit => $generator) {
                if (($feedback & (1 << $bit)) !== 0) {
                    $residue ^= $generator;
                }
            }
        }
        if ($residue !== ($version === 0 ? 1 : 0x2BC830A3)) {
            throw InvalidBitcoinException::invalidChecksum($value);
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
        } catch (InvalidBitcoinException) {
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
        } catch (InvalidBitcoinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Bitcoin address has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    /** Classify the validated address without decoding the Base58 payload again. */
    public function addressProfile(): BitcoinAddressProfile
    {
        // At exactly 25 decoded bytes, each accepted legacy version has a disjoint initial.
        return match ($this->value()[0]) {
            '1' => BitcoinAddressProfile::MainnetP2pkh,
            '3' => BitcoinAddressProfile::MainnetP2sh,
            'm', 'n' => BitcoinAddressProfile::TestnetP2pkh,
            '2' => BitcoinAddressProfile::TestnetP2sh,
            'b' => BitcoinAddressProfile::MainnetSegwit,
            't' => BitcoinAddressProfile::TestnetSegwit,
            default => throw new LogicException('Unexpected Bitcoin address prefix after validation.'),
        };
    }

    /** Native SegWit versions 0–16. A legacy address carries no witness version. */
    public function witnessVersion(): ?int
    {
        return match ($this->addressProfile()) {
            BitcoinAddressProfile::MainnetSegwit, BitcoinAddressProfile::TestnetSegwit => (int) strpos(self::BECH32, $this->value()[3]),
            default => null,
        };
    }

    /** Program size in bytes for native witness addresses. */
    public function witnessProgramLength(): ?int
    {
        if ($this->witnessVersion() === null) {
            return null;
        }

        // Exclude bc1/tb1, the version and six checksum symbols. Discard validated padding.
        return intdiv((strlen($this->value()) - 10) * 5, 8);
    }

    public function format(#[\SensitiveParameter] BitcoinFormat $format = BitcoinFormat::Raw): string
    {
        return match ($format) {
            BitcoinFormat::Raw => $this->value(),
            BitcoinFormat::Masked => Mask::window($this->value()),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->format();
    }

    public function __toString(): string
    {
        return $this->format();
    }

    /** @return array<never, never> */
    public function __debugInfo(): array
    {
        return [];
    }
}
