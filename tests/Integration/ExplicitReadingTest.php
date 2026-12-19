<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

it('keeps new semantic fields out of automatic Symfony object discovery', function (): void {
    // Measured with ObjectNormalizer alone before the semantic additions.
    // These are key names only. Some older releases also expose a public value.
    $existing = [
        'ar.cbu' => ['accountIdentification', 'branchCode', 'firstCheckDigit', 'institutionCode', 'secondCheckDigit'],
        'ar.cvu' => ['customerReference', 'firstCheckDigit', 'pspCode', 'secondCheckDigit'],
        'be.ogm_vcs' => ['checkDigits', 'reference'],
        'br.cnpj' => ['body', 'checkDigits', 'establishmentOrder', 'root'],
        'br.cpf' => ['body', 'checkDigits'],
        'ch.qr_reference' => ['checkDigit', 'reference'],
        'cy.vat' => ['mayBeNaturalPerson'],
        'cz.ico' => ['body', 'checkDigit', 'validChecksum'],
        'cz.vat' => ['isNaturalPerson'],
        'de.vat' => ['checkDigit'],
        'ee.registrikood' => ['code'],
        'es.vat' => ['isNaturalPerson'],
        'eu.vat' => ['country', 'prefix'],
        'fi.ytunnus' => ['body', 'checkDigit'],
        'fr.siret' => ['nic', 'siren'],
        'fr.vat' => ['key', 'siren'],
        'global.cusip' => ['body', 'checkDigit', 'issueIdentifier', 'issuerIdentifier'],
        'global.doi' => ['prefix', 'suffix'],
        'global.figi' => ['body', 'checkDigit', 'providerPrefix'],
        'global.imei' => ['checkDigit', 'serialNumber', 'typeAllocationCode'],
        'global.imeisv' => ['serialNumber', 'softwareVersionNumber', 'softwareVersionReserved', 'typeAllocationCode'],
        'global.imo' => ['body', 'checkDigit'],
        'global.isan' => ['episode', 'root'],
        'global.iso6346' => ['checkDigit', 'equipmentCategory', 'ownerCode', 'serialNumber'],
        'global.rf_creditor_reference' => ['checkDigits', 'reference'],
        'global.sedol' => ['body', 'checkDigit'],
        'global.visan' => ['episode', 'isan', 'root', 'version', 'versionKind'],
        'in.gstin' => ['checkCharacter', 'entityCode', 'nationalIdentifier', 'stateCode'],
        'in.pan' => ['controlCharacter', 'holderTypeCode', 'nameInitial', 'serial', 'series'],
        'it.codice_fiscale' => ['birthDate', 'birthDateCandidates', 'centuryIsInferred', 'placeOfBirth', 'placeOfBirthCode', 'sex'],
        'it.partita_iva' => ['checkDigit'],
        'lu.legal_matricule' => ['series'],
        'mt.identity_card' => ['letter'],
        'mx.clabe' => ['accountReference', 'body', 'checkDigit', 'institutionCode', 'plazaOrProductCode'],
        'mx.rfc' => ['checkCharacter', 'dateCode', 'generic', 'homoclave', 'nameCode'],
        'pl.pesel' => ['birthDate', 'century', 'checkDigit', 'serialNumber', 'sex'],
        'pl.regon' => ['checkDigit', 'localUnit', 'parentRegon'],
        'pl.vat' => ['checkDigit'],
        'pt.vat' => ['isNaturalPerson'],
        'ro.cnp' => ['adult', 'age', 'ageInYears', 'birthDate', 'birthDateCandidates', 'century', 'centuryIsInferred', 'checkDigit', 'county', 'foreignResident', 'gender', 'historical', 'identityCard', 'isForeignResident', 'isHistorical', 'minor', 'sequenceNumber', 'unifiedCounty', 'vote'],
        'ro.nif' => ['assigned'],
        'se.orgnr' => ['body', 'checkDigit'],
        'si.maticna' => ['body', 'checkDigit', 'entityNumber', 'unitReference'],
        'us.rtn' => ['body', 'checkDigit', 'federalReserveRoutingSymbol', 'institutionIdentifier', 'prefix', 'series'],
    ];
    $normalizer = new Serializer([new ObjectNormalizer()]);
    $samples = IdentifierSamples::all();
    foreach (Registry::all() as ['class' => $class, 'id' => $selector]) {
        $codec = new IdentifierCodec($class, now: IdentifierSamples::now());
        $item = $codec->parse($samples[$class]['normalized']);
        $allowed = $existing[$selector] ?? [];
        if (property_exists($item, 'value') && (new ReflectionProperty($item, 'value'))->isPublic()) {
            $allowed[] = 'value';
        }
        $collection = $normalizer->normalize([(object) ['id' => $item], (object) ['id' => unserialize(serialize($item))]]);
        foreach ($collection as $object) {
            $extra = array_values(array_diff(array_keys($object['id']), $allowed));
            expect($extra)->toBe([], $selector);
        }
    }
});
