<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

// Independent 1-based inclusive positions from the named national authorities
// and standards in the reference guides. The fixtures are the existing synthetic
// or published specimens. Never print personal substrings on assertion failure.
it('reads personal number positions including significant zeroes', function (string $selector, array $positions): void {
    $classes = array_column(Registry::all(), 'class', 'id');
    $class = $classes[$selector];
    $sample = IdentifierSamples::all()[$class];
    $identifier = (new IdentifierCodec($class, now: IdentifierSamples::now()))->parse($sample['normalized']);
    $digits = $sample['canonical'];
    foreach ([$identifier, unserialize(serialize($identifier))] as $copy) {
        expect($copy instanceof SemanticExtractor)->toBeTrue($selector);
        foreach ($positions as $method => [$first, $last]) {
            $expected = substr($digits, $first - 1, $last - $first + 1);
            expect(strlen($expected) === $last - $first + 1)->toBeTrue($selector)
                ->and(is_callable([$copy, $method]))->toBeTrue($selector.'.'.$method)
                ->and($copy->{$method}() === $expected)->toBeTrue($selector.'.'.$method);
        }
    }
})->with([
    // ICP, Dachverband, BC Ministry of Health §3, DSP and SARS Appendix D.
    'ae.emirates_id' => ['ae.emirates_id', ['serialNumber' => [8, 14], 'checkDigit' => [15, 15]]],
    'at.vnr' => ['at.vnr', ['sequenceNumber' => [1, 3], 'checkDigit' => [4, 4]]],
    'ca.bc_phn' => ['ca.bc_phn', ['body' => [1, 9], 'checkDigit' => [10, 10]]],
    'ie.pps' => ['ie.pps', ['body' => [1, 7], 'checkLetter' => [8, 8]]],
    'za.tin' => ['za.tin', ['body' => [1, 9], 'checkDigit' => [10, 10]]],
    // Receita Federal, VKVV §2, DPA 24/2013 §11, PP 40/2019 and Registers Iceland.
    'br.cpf' => ['br.cpf', ['fiscalRegionCode' => [9, 9]]],
    'de.svnr' => ['de.svnr', ['nameInitial' => [9, 9], 'serialNumber' => [10, 11], 'checkDigit' => [12, 12]]],
    'gr.amka' => ['gr.amka', ['sequenceNumber' => [7, 10], 'checkDigit' => [11, 11]]],
    'id.nik' => ['id.nik', ['sequenceNumber' => [13, 16]]],
    'is.kennitala' => ['is.kennitala', ['centuryCode' => [10, 10]]],
    // ICTA ten-place NICN, RGD 28.11.2013 art. 1, Skatteetaten and FBR.
    'lk.nic' => ['lk.nic', ['birthYearDigits' => [1, 2], 'dayCode' => [3, 5], 'serialNumber' => [6, 8], 'checkDigit' => [9, 9], 'voterCode' => [10, 10]]],
    'lu.matricule' => ['lu.matricule', ['sequenceNumber' => [9, 11], 'checkDigits' => [12, 13]]],
    'no.d_nummer' => ['no.d_nummer', ['individualNumber' => [7, 9], 'checkDigits' => [10, 11]]],
    'no.fodselsnummer' => ['no.fodselsnummer', ['individualNumber' => [7, 9], 'checkDigits' => [10, 11]]],
    'pk.cnic' => ['pk.cnic', ['localityCode' => [1, 5], 'familyNumber' => [6, 12]]],
    // IRAS, NPB4-12 Annex 5, BORA, NVİ, Order 822 and Identification Act §7.
    'sg.fin' => ['sg.fin', ['controlLetter' => [9, 9]]],
    'sg.nric' => ['sg.nric', ['controlLetter' => [9, 9]]],
    'sv.nit' => ['sv.nit', ['checkDigit' => [14, 14]]],
    'th.pin' => ['th.pin', ['groupCode' => [6, 7], 'sequenceNumber' => [8, 12], 'checkDigit' => [13, 13]]],
    'tr.tckimlik' => ['tr.tckimlik', ['body' => [1, 9], 'checkDigits' => [10, 11]]],
    'ua.rntrc' => ['ua.rntrc', ['checkDigit' => [10, 10]]],
    'za.idnr' => ['za.idnr', ['citizenshipCode' => [11, 11]]],
]);
