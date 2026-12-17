<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Semantic;

use DateTimeImmutable;
use InvalidArgumentException;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Validator;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\IT\CodiceFiscale\Enum\Sex as ItalianSex;
use Stdnum\PL\Pesel\Enum\Sex as PolishSex;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Cnp\Enum\Gender;

/** Optional comparisons on decoded fields. A known mismatch takes precedence over missing data. */
final readonly class PersonalRequirements
{
    public function __construct(
        private DateTimeImmutable $at,
        private ?int $minAge = null,
        private ?int $maxAge = null,
        #[\SensitiveParameter] private ?DateTimeImmutable $birthDate = null,
        #[\SensitiveParameter] private ?EncodedSex $sex = null,
    ) {
        if ($minAge === null && $maxAge === null && $birthDate === null && $sex === null) {
            throw new InvalidArgumentException('Supply at least one personal requirement.');
        }
        if (($minAge ?? 0) < 0 || ($maxAge !== null && $maxAge < ($minAge ?? 0))) {
            throw new InvalidArgumentException('Age bounds must be non-negative and in ascending order.');
        }
    }

    public function reference(): DateTimeImmutable
    {
        return $this->at;
    }

    /** Null means that every requested comparison succeeded. */
    public function failure(#[\SensitiveParameter] Validator $identifier): ?RequirementFailure
    {
        $unavailable = false;
        if ($this->sex !== null) {
            $actual = self::sex($identifier);
            if ($actual !== null && $actual !== $this->sex) {
                return RequirementFailure::Mismatch;
            }
            $unavailable = $actual === null;
        }
        if ($this->birthDate !== null || $this->minAge !== null || $this->maxAge !== null) {
            if (!$identifier instanceof EncodesBirthDate && !$identifier instanceof Cnp) {
                return RequirementFailure::Unavailable;
            }
            $birth = CivilAge::birthDate($identifier);
            if ($birth === null) {
                return RequirementFailure::Unavailable;
            }
            if ($this->birthDate !== null && date_format($birth, 'Y-m-d') !== date_format($this->birthDate, 'Y-m-d')) {
                return RequirementFailure::Mismatch;
            }
            if ($this->minAge !== null || $this->maxAge !== null) {
                $age = CivilAge::fromDate($birth, $this->at);
                if ($age === null) {
                    return RequirementFailure::Unavailable;
                }
                if (($this->minAge !== null && $age < $this->minAge) || ($this->maxAge !== null && $age > $this->maxAge)) {
                    return RequirementFailure::Mismatch;
                }
            }
        }

        return $unavailable ? RequirementFailure::Unavailable : null;
    }

    private static function sex(#[\SensitiveParameter] Validator $identifier): ?EncodedSex
    {
        $sex = match (true) {
            $identifier instanceof EncodesSex, $identifier instanceof Pesel, $identifier instanceof CodiceFiscale => $identifier->getSex(),
            $identifier instanceof Cnp => $identifier->getGender(),
            default => null,
        };

        return match ($sex) {
            PolishSex::Male, ItalianSex::Male, Gender::Male => EncodedSex::Male,
            PolishSex::Female, ItalianSex::Female, Gender::Female => EncodedSex::Female,
            default => $sex,
        };
    }

    /** @return array{} */
    public function __debugInfo(): array
    {
        return [];
    }
}
