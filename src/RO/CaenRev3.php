<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO;

use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\EU\NaceRev21;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\RO\Internal\CaenValue;
use Stringable;

/** Romanian national classification of economic activities, revision 3, classes. See ro.caen_rev3. */
#[NumberType(iso: Iso::RO, kind: Kind::EconomicActivity, name: 'Romanian classification of economic activities (CAEN Rev. 3)', localName: 'Clasificarea activităților din economia națională', abbreviation: 'CAEN Rev. 3', id: 'ro.caen_rev3')]
final readonly class CaenRev3 implements Detectable, Fakeable, Formattable, JsonSerializable, SemanticExtractor, Stringable
{
    use CaenValue;

    private const NACE = NaceRev21::class;

    private const LABELS = 'caen-rev3-labels';

    private const EXCEPTION = InvalidCaenRev3Exception::class;

    /** Same class in the paired EU edition, preserving leading zeros. */
    public function toNace(): NaceRev21
    {
        return new NaceRev21(substr($this->value, 0, 2).'.'.substr($this->value, 2));
    }
}
