<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\EU\Vat;
use Stdnum\GB\Upn;
use Stdnum\GenericInvalidReason;
use Stdnum\IN\Epic;
use Stdnum\IN\Tan;
use Stdnum\MU\Nid;
use Stdnum\PT\CitizenCard;
use Stdnum\SG\Fin;
use Stdnum\SG\Nric;
use Stdnum\Tests\Contract\CharacterLocales;
use Stdnum\US\Ptin;

it('rejects non-ASCII bytes before checking length or routing a VAT prefix', function (string $class): void {
    CharacterLocales::exercise(static function () use ($class): void {
        expect($class::check('ZZ'))->toBe($class === Vat::class
            ? GenericInvalidReason::InvalidComponent
            : GenericInvalidReason::InvalidLength)
            ->and($class::check("\xE9A"))->toBe(GenericInvalidReason::InvalidFormat)
            ->and($class::check("A\xE9"))->toBe(GenericInvalidReason::InvalidFormat);
    });
})->with([Vat::class, Upn::class, Epic::class, Tan::class, Nid::class, CitizenCard::class, Fin::class, Nric::class, Ptin::class]);
