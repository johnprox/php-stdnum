<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\EU\Internal\NaceCatalog;
use Stdnum\EU\Internal\NaceValue;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\RO\CaenRev3;
use Stringable;

/** Statistical classification of economic activities, Rev. 2.1. See eu.nace_rev2_1. */
#[NumberType(iso: Iso::EU, kind: Kind::EconomicActivity, name: 'Statistical classification of economic activities (NACE Rev. 2.1)', abbreviation: 'NACE Rev. 2.1', id: 'eu.nace_rev2_1')]
final readonly class NaceRev21 implements Detectable, Fakeable, Formattable, JsonSerializable, SemanticExtractor, Stringable
{
    use NaceValue;

    private const EXCEPTION = InvalidNaceRev21Exception::class;

    /** The Romanian catalogue covers classes only. */
    public function toCaen(): ?CaenRev3
    {
        return $this->level() === 'class' ? new CaenRev3(str_replace('.', '', $this->value)) : null;
    }

    /**
     * Eurostat SKOS close matches in code order. No automatic reclassification.
     *
     * @return list<NaceRev2>
     */
    public function rev2Matches(): array
    {
        return array_map(NaceRev2::parse(...), NaceCatalog::matches($this));
    }
}
