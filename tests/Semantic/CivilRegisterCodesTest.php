<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\EG\NationalId;
use Stdnum\GE\Nid;

it('reads only the common Georgian assignment fields across the changing position three', function (): void {
    // Historical art. 7 allows 001 as the office. Later PSDA art. 14(5)
    // and (7) assign a control to position three in both issuance routes.
    foreach (['01'.'001'.'006661', '02'.'9'.'17'.'000042'] as $index => $raw) {
        $id = Nid::parse($raw);
        expect($id->getAssignmentPrefix())->toBe(['01', '02'][$index])
            ->and($id->getSequenceNumber())->toBe(['006661', '000042'][$index])
            ->and($id->compact())->toBe($raw);
    }
});

it('preserves all four Egyptian serial digits and reads the opaque control', function (): void {
    // Minister of Interior decree 1121/1995 art. 3. Neither parity is attributed.
    foreach (['0001', '0432'] as $serial) {
        foreach (['0', '8'] as $check) {
            $id = NationalId::parse('304022901'.$serial.$check);
            expect($id->getSerialNumber())->toBe($serial)
                ->and($id->getCheckDigit())->toBe($check)
                ->and($id->getGovernorateCode())->toBe('01');
        }
    }
});
