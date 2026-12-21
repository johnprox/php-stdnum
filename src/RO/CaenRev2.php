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
use Stdnum\EU\NaceRev2;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\RO\Internal\CaenValue;
use Stringable;

/** Romanian national classification of economic activities, revision 2, classes. See ro.caen_rev3. */
#[NumberType(iso: Iso::RO, kind: Kind::EconomicActivity, name: 'Romanian classification of economic activities (CAEN Rev. 2)', localName: 'Clasificarea activităților din economia națională', abbreviation: 'CAEN Rev. 2', id: 'ro.caen_rev2')]
final readonly class CaenRev2 implements Detectable, Fakeable, Formattable, JsonSerializable, SemanticExtractor, Stringable
{
    use CaenValue;

    private const NACE = NaceRev2::class;

    private const LABELS = 'caen-rev2-labels';

    private const EXCEPTION = InvalidCaenRev2Exception::class;

    /** Same class in the paired EU edition, preserving leading zeros. */
    public function toNace(): NaceRev2
    {
        return new NaceRev2(substr($this->value, 0, 2).'.'.substr($this->value, 2));
    }
}
