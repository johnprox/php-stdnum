<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Symfony\Validator;

use Attribute;
use DateTimeImmutable;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Semantic\PersonalRequirements;
use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint;

/** Offline validation for one explicitly registered identifier type. */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final class Identifier extends Constraint
{
    public string $type;

    /** Older serialized constraint metadata omits this field entirely. */
    public ?PersonalRequirements $requirements = null;

    /**
     * Configuration is checked eagerly, including for optional/null fields.
     * Native parser options remain named and identifier-specific.
     *
     * @param array<string, mixed> $options
     * @param list<string>|null $groups
     */
    #[HasNamedArguments]
    public function __construct(
        string $type,
        #[\SensitiveParameter] public array $options = [],
        public ?DateTimeImmutable $now = null,
        public ?string $message = null,
        ?array $groups = null,
        #[\SensitiveParameter] mixed $payload = null,
        #[\SensitiveParameter] ?PersonalRequirements $requirements = null,
    ) {
        $this->type = (new IdentifierCodec($type, $options, $now, $requirements))->id;
        $this->requirements = $requirements;
        parent::__construct(null, $groups, $payload);
    }
}
