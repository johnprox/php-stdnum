<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Symfony\Validator;

use Attribute;
use DateTimeImmutable;
use InvalidArgumentException;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Semantic\PersonalRequirements;
use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint;

/** Offline validation for one explicitly registered identifier type. */
#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD | Attribute::TARGET_PARAMETER | Attribute::IS_REPEATABLE)]
final class Identifier extends Constraint
{
    // Older validators pass options to the native parser without reading
    // requirements. An unsupported option makes that downgrade fail closed.
    private const string POLICY_MARKER = 'stdnum.requirements';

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

    /** @return array<string, mixed> */
    public function __serialize(): array
    {
        $options = $this->options;
        $requirements = $this->requirements ?? null;
        if ($requirements !== null) {
            $options[self::POLICY_MARKER] = true;
        }

        // Match the existing property order and initialize the lazy default group.
        $data = [
            'payload' => $this->payload,
            'groups' => $this->groups,
            'type' => $this->type,
            'options' => $options,
            'now' => $this->now,
            'message' => $this->message,
        ];
        if ($requirements !== null) {
            $data['requirements'] = $requirements;
        }

        return $data;
    }

    /**
     * Keep property-based restoration for previously compiled Validator metadata.
     * Adding __unserialize would change the object layout expected by VarExporter.
     */
    public function __wakeup(): void
    {
        if (array_key_exists(self::POLICY_MARKER, $this->options)) {
            if ($this->options[self::POLICY_MARKER] !== true || $this->requirements === null) {
                throw new InvalidArgumentException('Incomplete identifier requirements in cached metadata.');
            }
            unset($this->options[self::POLICY_MARKER]);
        }

        new IdentifierCodec($this->type, $this->options, $this->now, $this->requirements);
    }
}
