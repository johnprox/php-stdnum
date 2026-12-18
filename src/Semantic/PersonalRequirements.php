<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Semantic;

use DateTimeImmutable;
use InvalidArgumentException;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesBirthDateCandidates;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Validator;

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
            $actual = $identifier instanceof EncodesSex ? $identifier->encodedSex() : null;
            if ($actual !== null && $actual !== $this->sex) {
                return RequirementFailure::Mismatch;
            }
            $unavailable = $actual === null;
        }
        if ($this->birthDate !== null || $this->minAge !== null || $this->maxAge !== null) {
            if (!$identifier instanceof EncodesBirthDate) {
                return RequirementFailure::Unavailable;
            }
            $result = $this->dateResult($identifier);
            if ($result !== null) {
                return $result;
            }
        }

        return $unavailable ? RequirementFailure::Unavailable : null;
    }

    private function dateResult(#[\SensitiveParameter] EncodesBirthDate $identifier): ?RequirementFailure
    {
        if (!$identifier instanceof EncodesBirthDateCandidates) {
            $birth = $identifier->encodedBirthDate();

            return $birth === null ? RequirementFailure::Unavailable : $this->compareDate($birth);
        }

        $candidates = $identifier->birthDateCandidates();
        if ($candidates === []) {
            return RequirementFailure::Unavailable;
        }

        $first = $this->compareDate($candidates[0]);
        foreach (array_slice($candidates, 1) as $candidate) {
            if ($this->compareDate($candidate) !== $first) {
                return RequirementFailure::Unavailable;
            }
        }

        return $first;
    }

    private function compareDate(#[\SensitiveParameter] DateTimeImmutable $birth): ?RequirementFailure
    {
        if ($this->birthDate !== null && date_format($birth, 'Y-m-d') !== date_format($this->birthDate, 'Y-m-d')) {
            return RequirementFailure::Mismatch;
        }
        if ($this->minAge === null && $this->maxAge === null) {
            return null;
        }
        $age = CivilAge::fromDate($birth, $this->at);
        if ($age === null) {
            return RequirementFailure::Unavailable;
        }
        if (($this->minAge !== null && $age < $this->minAge) || ($this->maxAge !== null && $age > $this->maxAge)) {
            return RequirementFailure::Mismatch;
        }

        return null;
    }

    /** @return array{} */
    public function __debugInfo(): array
    {
        return [];
    }
}
