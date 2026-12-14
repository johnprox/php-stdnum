<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\IdentifierPresenter;
use Stdnum\Laravel\Resources\IdentifierResource;
use Stdnum\Laravel\Resources\IdentifierResourceException;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Contract\TraceSurvey;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

final class NestedIdentifierFixtureResource extends JsonResource
{
    public function toArray(#[\SensitiveParameter] Request $request): array
    {
        return ['identifier' => IdentifierResource::masked($this->resource), 'nullable' => IdentifierResource::masked(null), 'scalar' => (new IdentifierPresenter())->present($this->resource, 'masked')];
    }
}

final class ResourceSuite extends TestCase
{
    public function testNumericResourceCollectionKeysNeverSelectRepresentations(): void
    {
        $this->app->instance('request', Request::create('/'));
        $pan = \Stdnum\Global\PaymentCardPan::parse('0000000000000000');
        $passport = \Stdnum\IE\Passport::parse('PA0000000');
        $business = \Stdnum\CA\BusinessNumber::parse('123456789');
        try {
            $resource = IdentifierResource::collection([$pan, $passport, $business]);
        } catch (\Throwable $error) {
            self::fail('Numeric collection keys must not become representations: '.$error::class);
        }
        self::assertSame([
            ['type' => 'global.payment_card_pan', 'value' => '0000000000000000'],
            ['type' => 'ie.passport', 'value' => 'PA0000000'],
            ['type' => 'ca.business_number', 'value' => '123456789'],
        ], json_decode(json_encode($resource, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR));
    }

    public function testNamedResourceCollectionKeysPreserveCanonicalValues(): void
    {
        $this->app->instance('request', Request::create('/'));
        $pan = \Stdnum\Global\PaymentCardPan::parse('0000000000000000');
        $passport = \Stdnum\IE\Passport::parse('PA0000000');
        $resource = IdentifierResource::collection(collect(['raw' => $pan, 'canonical' => $passport]));
        self::assertSame([
            'raw' => ['type' => 'global.payment_card_pan', 'value' => '0000000000000000'],
            'canonical' => ['type' => 'ie.passport', 'value' => 'PA0000000'],
        ], json_decode(json_encode($resource, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR));
        self::assertSame('0000000000000000', IdentifierResource::canonical($pan)->resolve()['value']);
        self::assertSame('PA0000000', IdentifierResource::native($passport, 'raw')->resolve()['value']);
    }

    public function testResourceCollectionsStayMaskedThroughTheHttpKernel(): void
    {
        $pan = \Stdnum\Global\PaymentCardPan::parse('0000000000000000');
        $passport = \Stdnum\IE\Passport::parse('PA0000000');
        foreach ([[$pan, $passport], collect(['raw' => $pan, 'canonical' => $passport])] as $index => $identifiers) {
            $path = '/collection-'.$index;
            Route::get($path, static fn () => IdentifierResource::collection($identifiers, 'masked'));
            $request = Request::create($path, 'GET', server: ['HTTP_ACCEPT' => 'application/json']);
            $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
            $response = $kernel->handle($request);
            $kernel->terminate($request, $response);
            self::assertSame(200, $response->getStatusCode(), $response->getContent());
            $expected = [
                ['type' => 'global.payment_card_pan', 'value' => '************0000'],
                ['type' => 'ie.passport', 'value' => '*********'],
            ];
            self::assertSame(['data' => $index === 0 ? $expected : array_combine(['raw', 'canonical'], $expected)], json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR));
        }
    }

    public function testNamedResourceCollectionsStayMaskedThroughTheHttpKernel(): void
    {
        $pan = \Stdnum\Global\PaymentCardPan::parse('0000000000000000');
        $passport = \Stdnum\IE\Passport::parse('PA0000000');
        self::assertSame(['data' => [
            'raw' => ['type' => 'global.payment_card_pan', 'value' => '************0000'],
            'canonical' => ['type' => 'ie.passport', 'value' => '*********'],
        ]], $this->json(IdentifierResource::collection(collect(['raw' => $pan, 'canonical' => $passport]), 'masked')));
    }

    public function testResourceCollectionsRejectInvalidMembersWithoutDisclosingThem(): void
    {
        foreach ([[null], ['raw' => '0000000000000001']] as $identifiers) {
            try {
                IdentifierResource::collection($identifiers, 'masked');
                self::fail('Collection members must be registered identifier objects.');
            } catch (IdentifierResourceException $error) {
                self::assertSame('invalid_type', $error->reason);
                self::assertNull($error->getPrevious());
                self::assertSame('The identifier must be a registered identifier object.', $error->getMessage());
            }
        }
    }

    public function testCollectionProtectsBothMapArgumentsInResourceFrames(): void
    {
        $key = 'submitted-key-257931';
        $before = ini_set('zend.exception_ignore_args', '0');
        try {
            IdentifierResource::collection([$key => 'invalid member']);
            self::fail('Collection members must be registered identifier objects.');
        } catch (IdentifierResourceException $error) {
            $mapped = false;
            foreach ($error->getTrace() as $frame) {
                if (! TraceSurvey::isLibraryFrame($frame)) {
                    continue;
                }
                if (TraceSurvey::key($frame, 0) === IdentifierResource::class.'::{closure}@0') {
                    self::assertCount(2, $frame['args']);
                    self::assertContainsOnlyInstancesOf(SensitiveParameterValue::class, $frame['args']);
                    $mapped = true;
                }
                foreach ($frame['args'] as $arg) {
                    self::assertNull(TraceSurvey::carried($arg, TraceSurvey::forms($key), null));
                }
            }
            self::assertTrue($mapped, 'Laravel must call the resource mapper with both member and key.');
        } finally {
            ini_set('zend.exception_ignore_args', $before);
        }
    }

    public function testPaginatedResourceCollectionsMaskWithoutChangingThePaginator(): void
    {
        $this->app->instance('request', Request::create('/'));
        $pan = \Stdnum\Global\PaymentCardPan::parse('0000000000000000');
        foreach ([\Illuminate\Pagination\LengthAwarePaginator::class, \Illuminate\Pagination\CursorPaginator::class] as $class) {
            $paginator = $class === \Illuminate\Pagination\LengthAwarePaginator::class
                ? new $class([$pan], 1, 10)
                : new $class([$pan], 10);
            try {
                $response = $this->json(IdentifierResource::collection($paginator, 'masked'));
            } catch (\Throwable $error) {
                self::fail('Pagination keys must not become representations: '.$error::class);
            }
            self::assertSame([['type' => 'global.payment_card_pan', 'value' => '************0000']], $response['data']);
            self::assertArrayHasKey('links', $response);
            self::assertArrayHasKey('meta', $response);
            self::assertSame($pan, $paginator->getCollection()->first());
        }
    }

    public function testSensitiveIdentifierHttpMasksAndSupportsCanonicalOutput(): void
    {
        foreach ([
            ['ee.passport', \Stdnum\EE\Passport::class, 'KG0000000', 'KG000000X'],
            ['se.passport', \Stdnum\SE\Passport::class, '00000000', '0000000<'],
            ['se.passport', \Stdnum\SE\Passport::class, 'XA0000001', 'XA000000<'],
            ['dk.passport', \Stdnum\DK\Passport::class, '000123456', '00012345X'],
            ['gr.passport', \Stdnum\GR\Passport::class, 'AA0000000', 'AA000000X'],
            ['at.passport', \Stdnum\AT\Passport::class, 'A0000000', 'A000000X'],
            ['at.passport', \Stdnum\AT\Passport::class, 'A00000000', 'A0000000X'],
            ['at.passport', \Stdnum\AT\Passport::class, 'AP0000000', 'AP000000X'],
            ['hu.passport', \Stdnum\HU\Passport::class, 'AA0000000', 'AA000000X'],
            ['hu.passport', \Stdnum\HU\Passport::class, 'AA000000', 'AA00000X'],
            ['lu.passport', \Stdnum\LU\Passport::class, 'A00000', 'A0000X'],
            ['lu.passport', \Stdnum\LU\Passport::class, '0000000', '000000X'],
            ['si.passport', \Stdnum\SI\Passport::class, 'PB0000000', 'PB000000X'],
            ['si.passport', \Stdnum\SI\Passport::class, 'PL0000000', 'PL000000X'],
            ['bg.passport', \Stdnum\BG\Passport::class, '000123456', '00012345X'],
            ['hr.passport', \Stdnum\HR\Passport::class, '007007007', '00700700X'],
            ['cz.passport', \Stdnum\CZ\Passport::class, '0012345', '001234X'],
            ['cz.passport', \Stdnum\CZ\Passport::class, '10000000', '1000000X'],
            ['sk.passport', \Stdnum\SK\Passport::class, 'B0000000', 'B000000X'],
            ['lv.passport', \Stdnum\LV\Passport::class, 'LV0000000', 'LV000000X'],
            ['li.passport', \Stdnum\LI\Passport::class, 'R00536', 'R0053X'],
            ['al.passport', \Stdnum\AL\Passport::class, 'XB0003311', 'XB000331X'],
            ['ba.passport', \Stdnum\BA\Passport::class, 'W0012345', 'W001234X'],
            ['me.passport', \Stdnum\ME\Passport::class, 'A00123456', 'A0012345<'],
            ['by.passport', \Stdnum\BY\Passport::class, 'AA0000001', 'AA000000X'],
            ['ru.passport', \Stdnum\RU\Passport::class, '621234567', '62123456X'],
            ['tr.passport', \Stdnum\TR\Passport::class, 'U00123456', 'U0012345X'],
            ['ge.passport', \Stdnum\GE\Passport::class, '25AA12345', '25AA1234X'],
            ['ad.passport', \Stdnum\AD\Passport::class, 'PP0000001', 'PP000000X'],
            ['sm.passport', \Stdnum\SM\Passport::class, 'O100001', '0100001'],
            ['am.passport', \Stdnum\AM\Passport::class, 'AA0200001', 'AA020000X'],
            ['in.passport', \Stdnum\IN\Passport::class, 'A0000001', 'A000000X'],
            ['cn.passport', \Stdnum\CN\Passport::class, 'EA0000000', 'EA000000X'],
            ['mx.passport', \Stdnum\MX\Passport::class, 'G00000001', 'G0000000X'],
            ['kr.passport', \Stdnum\KR\Passport::class, 'M000A0000', 'M000A000X'],
            ['ph.passport', \Stdnum\PH\Passport::class, 'P0000001A', 'P00000010'],
            ['pk.passport', \Stdnum\PK\Passport::class, 'AB0000001', 'AB000000X'],
            ['ar.passport', \Stdnum\AR\Passport::class, 'AAL000001', 'AAL00001X'],
            ['vn.passport', \Stdnum\VN\Passport::class, 'P00000001', 'P0000000X'],
            ['co.passport', \Stdnum\CO\Passport::class, 'AV000001', 'AV00000A'],
            ['sg.passport', \Stdnum\SG\Passport::class, 'E0012345A', 'E00123450'],
            ['nz.passport', \Stdnum\NZ\Passport::class, 'EA001234', 'EA00123A'],
            ['tw.passport', \Stdnum\TW\Passport::class, '300123456', '30012345A'],
            ['cl.passport', \Stdnum\CL\Passport::class, 'P00123456', 'P0012345A'],
            ['ir.passport', \Stdnum\IR\Passport::class, 'S00123456', 'S0012345A'],
            ['pe.passport', \Stdnum\PE\Passport::class, '000123456', '00012345A'],
            ['in.aadhaar', \Stdnum\IN\Aadhaar::class, '999941057058', '99994105705!'],
            ['id.nik', \Stdnum\ID\Nik::class, '3276055708900001', '327605570890000!'],
            ['mx.curp', \Stdnum\MX\Curp::class, 'AAPR630321HDFLRC09', 'AAPR630321HDFLRC0!'],
            ['pk.cnic', \Stdnum\PK\Cnic::class, '1234512345670', '123451234567!'],
            ['kr.rrn', \Stdnum\KR\Rrn::class, '1406153001434', '140615300143!'],
            ['za.idnr', \Stdnum\ZA\Idnr::class, '8001015009087', '800101500908!'],
            ['my.nric', \Stdnum\MY\Nric::class, '000229000000', '00022900000!'],
            ['hk.hkid', \Stdnum\HK\Hkid::class, 'D8993366', 'D899336!'],
            ['id.npwp', \Stdnum\ID\Npwp::class, '123456789072000', '12345678907200!'],
            ['jp.individual_number', \Stdnum\JP\IndividualNumber::class, '123456789018', '12345678901!'],
            ['ng.nin', \Stdnum\NG\Nin::class, '00000000001', '0000000000X'],
            ['bd.nid', \Stdnum\BD\Nid::class, '0123405678901', '012340567890X'],
            ['th.pin', \Stdnum\TH\Pin::class, '1100101245299', '110010124529!'],
            ['vn.mst', \Stdnum\VN\Mst::class, '0100047516', '010004751X'],
            ['pe.ruc', \Stdnum\PE\Ruc::class, '20100066603', '2010006660!'],
            ['pk.ntn', \Stdnum\PK\Ntn::class, '0123456', '01234@6'],
            ['co.nit', \Stdnum\CO\Nit::class, '860324218', '86032421!'],
            ['il.idnr', \Stdnum\IL\Idnr::class, '000000018', '00000001!'],
            ['lk.nic', \Stdnum\LK\Nic::class, '000010001V', '000010001!'],
            ['tw.natid', \Stdnum\TW\Natid::class, 'A100000001', 'A10000000!'],
            ['uy.cedula', \Stdnum\UY\Cedula::class, '10000008', '1000000!'],
            ['is.kennitala', \Stdnum\IS\Kennitala::class, '0209804299', '020980429!'],
            ['ke.pin', \Stdnum\KE\Pin::class, 'A123456789Z', 'A123456789!'],
            ['nz.ird', \Stdnum\NZ\Ird::class, '049091850', '04909185!'],
            ['ph.tin', \Stdnum\PH\Tin::class, '123456789', '12345678!'],
            ['za.tin', \Stdnum\ZA\Tin::class, '1802042844', '180204284!'],
            ['ng.tax_id', \Stdnum\NG\TaxId::class, '2511444152270', '251144415227!'],
            ['cn.ric', \Stdnum\CN\Ric::class, '000000200002290002', '00000020000229000!'],
            ['gb.nhs', \Stdnum\GB\Nhs::class, '9694116422', '969411642!'],
            ['tw.ui', \Stdnum\TW\Ui::class, 'A900000016', 'A90000001!'],
            ['de.svnr', \Stdnum\DE\Svnr::class, '13010180A009', '13010180A00!'],
            ['es.nss', \Stdnum\ES\Nss::class, '010000000099', '01000000009!'],
            ['jp.corporate_number', \Stdnum\JP\CorporateNumber::class, '8700110005901', '870011000590!'],
            ['de.steuernummer', \Stdnum\DE\Steuernummer::class, '2866081508156', '286608150815!'],
            ['global.eic', \Stdnum\Global\Eic::class, '11XRWENET12345-2', '11XRWENET12345-!'],
            ['eu.excise', \Stdnum\EU\Excise::class, 'DK31175143300', 'DK3117514330!'],
            ['ae.emirates_id', \Stdnum\AE\EmiratesId::class, '784000000000000', '78400000000000X'],
            ['sa.national_id', \Stdnum\SA\NationalId::class, '1000000000', '2000000000', 'invalid_component'],
            ['eg.national_id', \Stdnum\EG\NationalId::class, '00000000000000', '0000000000000X'],
            ['sg.nric', \Stdnum\SG\Nric::class, 'S0000000Q', 'F0000000Q'],
            ['sg.fin', \Stdnum\SG\Fin::class, 'G0000000Q', 'S0000000Q'],
            ['br.nis', \Stdnum\BR\Nis::class, '00123456789', '001.23456.78-'],
            ['in.tan', \Stdnum\IN\Tan::class, 'MUMN12345A', 'MUMN12X45A'],
            ['global.vin', \Stdnum\Global\Vin::class, '1CPH423GA4G102745', '1CPH423GI4G102745'],
            ['global.iccid', \Stdnum\Global\Iccid::class, '8947010000123456784', '8947010000123456785', 'invalid_checksum'],
            ['global.imsi', \Stdnum\Global\Imsi::class, '001010123456789', '00101012345678X'],
            ['es.referencia_catastral', \Stdnum\ES\ReferenciaCatastral::class, '0000000AB0000Z0000WX', '0000000AB0000Z0000W3', 'invalid_component'],
            ['global.eui48', \Stdnum\Global\Eui48::class, '00005E0053FF', '02005E0053FF', 'invalid_component'],
            ['us.npi', \Stdnum\US\Npi::class, '1234567893', '1234567894', 'invalid_checksum'],
            ['pt.citizen_card', \Stdnum\PT\CitizenCard::class, '000000000ZZ4', '00000000 0 ZZ5', 'invalid_checksum'],
            ['es.cups', \Stdnum\ES\Cups::class, 'ES0987543210987654ZF', 'XX0987543210987654ZF'],
            ['nz.bank_account', \Stdnum\NZ\BankAccount::class, '010902000683890000', '01/0902/0068389/00'],
            ['no.kontonummer', \Stdnum\NO\Kontonummer::class, '12341056789', '1234-10-56789'],
            ['de.w_idnr', \Stdnum\DE\WIdNr::class, 'DE12345678900001', 'D!123456789-00001', 'invalid_format'],
            ['nl.rsin', \Stdnum\NL\Rsin::class, '001212126', '001212125', 'invalid_checksum'],
            ['tr.mersis', \Stdnum\TR\Mersis::class, '0123456789000007', '012345678900000X', 'invalid_format'],
            ['us.cage', \Stdnum\US\Cage::class, '0Q9Z0', '0Q9ZA', 'invalid_format'],
            ['ng.rc', \Stdnum\NG\Rc::class, '0000049', 'BN0000049', 'invalid_format'],
            ['za.enterprise_registration_number', \Stdnum\ZA\EnterpriseRegistrationNumber::class, '200500001907', '2005/000019-07', 'invalid_format'],
            ['global.sepa_creditor_identifier', \Stdnum\Global\SepaCreditorIdentifier::class, 'DE98X0Y09999999999', 'DE97X0Y09999999999', 'invalid_checksum'],
            ['global.eid', \Stdnum\Global\Eid::class, '89049032123451234512345678901235', '89049032123451234512345678901236', 'invalid_checksum'],
            ['us.uei', \Stdnum\US\Uei::class, 'N9JAWEY8SJD5', 'N9JAWEY8SJD4', 'invalid_checksum'],
            ['in.udyam', \Stdnum\IN\Udyam::class, 'UDYAMZZ010000042', 'UDYAM-Z1-01-0000042'],
            ['in.llpin', \Stdnum\IN\Llpin::class, 'ZZX0004', 'ZZ1-0004'],
            ['ma.ice', \Stdnum\MA\Ice::class, '000000001000001', '00000000100000A'],
            ['ec.ruc', \Stdnum\EC\Ruc::class, '0090000000001', '0090000000002', 'invalid_component'],
            ['uy.rut', \Stdnum\UY\Rut::class, '010000000010', '010000000020', 'invalid_component'],
            ['gh.organisational_tin', \Stdnum\GH\OrganisationalTin::class, 'V0200000000', 'P0000000000', 'invalid_component'],
            ['cz.bank_account', \Stdnum\CZ\BankAccount::class, '00001900001234570710', '19/123457/0710'],
            ['es.ccc', \Stdnum\ES\Ccc::class, '00120345030000067890', '0012/0345/03/0000067890'],
            ['au.bsb', \Stdnum\AU\Bsb::class, '012345', '012/345'],
            ['in.din', \Stdnum\IN\Din::class, '00000000', '00A00000'],
            ['us.ptin', \Stdnum\US\Ptin::class, 'P12345678', 'S12345678'],
            ['in.epic', \Stdnum\IN\Epic::class, 'QZX0000007', 'QZX00000X7'],
            ['ph.pcn', \Stdnum\PH\Pcn::class, '0000000000000007', '0000-0000-0000-X007'],
            ['co.nuip', \Stdnum\CO\Nuip::class, '2000000007', '123456789', 'invalid_length'],
            ['et.fin', \Stdnum\ET\Fin::class, '000000000007', '00000000000A'],
            ['in.cin', \Stdnum\IN\Cin::class, 'U01122GJ2022PTC134712', 'U01122GJ2022PT0134712'],
            ['hk.brn', \Stdnum\HK\Brn::class, 'C0012345', 'C0012F45'],
            ['nl.kvk', \Stdnum\NL\Kvk::class, '00001234', '000A1234'],
            ['ae.trn', \Stdnum\AE\Trn::class, '001234567890000', '1234567890', 'invalid_length'],
            ['de.leitweg_id', \Stdnum\DE\LeitwegId::class, '04011000-1234512345-06', '04011000-1234512345-07', 'invalid_checksum'],
            ['ru.ogrn', \Stdnum\RU\Ogrn::class, '1037700000030', '103770000003!'],
            ['ar.cuit', \Stdnum\AR\Cuit::class, '30160000011', '3016000001!'],
            ['tw.ubn', \Stdnum\TW\Ubn::class, '04595252', '0459525!'],
            ['cn.uscc', \Stdnum\CN\Uscc::class, '91350100M000100Y43', '91350100M000100Y4!'],
            ['sg.uen', \Stdnum\SG\Uen::class, 'T09LL0001B', 'T09LL0001!'],
            ['kr.brn', \Stdnum\KR\Brn::class, '1018100016', '101810001!'],
            ['tr.vkn', \Stdnum\TR\Vkn::class, '1230005284', '123000528!'],
            ['gh.passport', \Stdnum\GH\Passport::class, 'H0000042', 'H000004<'],
            ['tz.passport', \Stdnum\TZ\Passport::class, 'TZZ000042', 'TZZ00004<'],
            ['ao.passport', \Stdnum\AO\Passport::class, 'N0000042', 'N000004<'],
            ['tt.passport', \Stdnum\TT\Passport::class, 'TA000042', 'TA00004<'],
            ['uy.passport', \Stdnum\UY\Passport::class, 'D000042', 'D00004<'],
            ['fj.passport', \Stdnum\FJ\Passport::class, '000042', '00004<'],
            ['jm.passport', \Stdnum\JM\Passport::class, 'A0000042', 'A000004<'],
            ['dz.passport', \Stdnum\DZ\Passport::class, '0000042', '000004<'],
            ['lk.passport', \Stdnum\LK\Passport::class, 'N0000042', 'N000004<'],
            ['af.passport', \Stdnum\AF\Passport::class, 'O0000042', 'O000004<'],
            ['sn.passport', \Stdnum\SN\Passport::class, '000042', '00004<'],
            ['tn.passport', \Stdnum\TN\Passport::class, 'Y000042', 'Y00004<'],
            ['zm.passport', \Stdnum\ZM\Passport::class, 'ZN000042', 'ZN00004<'],
            ['do.passport', \Stdnum\DO\Passport::class, 'SC0000420', 'SC000042<'],
            ['ht.passport', \Stdnum\HT\Passport::class, 'PP0000042', 'PP000004<'],
            ['cu.passport', \Stdnum\CU\Passport::class, 'B000042', 'B00004<'],
            ['ci.passport', \Stdnum\CI\Passport::class, '58CI00042', '58CI0004<'],
            ['bs.passport', \Stdnum\BS\Passport::class, 'ER0000042', 'ER000004<'],
            ['ve.passport', \Stdnum\VE\Passport::class, '000000042', '00000004<'],
            ['gt.passport', \Stdnum\GT\Passport::class, '000000042', '00000004<'],
            ['ag.passport', \Stdnum\AG\Passport::class, 'A000042', 'A00004<'],
            ['lb.passport', \Stdnum\LB\Passport::class, 'RL0000042', 'RL000004<'],
            ['om.passport', \Stdnum\OM\Passport::class, '00000042', '0000004<'],
            ['ws.passport', \Stdnum\WS\Passport::class, 'T161042', 'T16104<'],
            ['gy.passport', \Stdnum\GY\Passport::class, 'R0000042', 'R000004<'],
            ['kh.passport', \Stdnum\KH\Passport::class, 'N0000042', 'N000004<'],
            ['cr.passport', \Stdnum\CR\Passport::class, '102340056', '10234005<'],
            ['sv.passport', \Stdnum\SV\Passport::class, 'A00000042', 'A0000004<'],
            ['tj.passport', \Stdnum\TJ\Passport::class, '000000042', '00000004<'],
            ['bz.passport', \Stdnum\BZ\Passport::class, 'P0000042', 'P000004<'],
            ['gd.passport', \Stdnum\GD\Passport::class, 'G0000047', 'G000004<'],
            ['ye.passport', \Stdnum\YE\Passport::class, '00000042', '0000004<'],
            ['dm.passport', \Stdnum\DM\Passport::class, 'R0000042', 'R000004<'],
            ['py.passport', \Stdnum\PY\Passport::class, 'A014682', 'A01468<'],
            ['ec.passport', \Stdnum\EC\Passport::class, 'B1463001', 'B146300<'],
            ['la.passport', \Stdnum\LA\Passport::class, 'P0000042', 'P000004<'],
            ['qa.passport', \Stdnum\QA\Passport::class, '00012345', '0001234A'],
            ['my.passport', \Stdnum\MY\Passport::class, 'A00000001', 'A0000000X'],
            ['th.passport', \Stdnum\TH\Passport::class, 'AA0000001', 'AA000000X'],
            ['za.passport', \Stdnum\ZA\Passport::class, 'A00123456', 'E00123456'],
            ['ng.passport', \Stdnum\NG\Passport::class, 'A00000001', 'A0000000X'],
            ['az.passport', \Stdnum\AZ\Passport::class, 'C00000001', 'C0000000X'],
            ['kz.passport', \Stdnum\KZ\Passport::class, 'N00000001', 'N0000000X'],
            ['uz.passport', \Stdnum\UZ\Passport::class, 'AA0000001', 'AA000000X'],
            ['md.passport', \Stdnum\MD\Passport::class, 'BP0000000', 'BP000000X'],
            ['ua.passport', \Stdnum\UA\Passport::class, 'GR000000', 'GR00000X'],
            ['rs.passport', \Stdnum\RS\Passport::class, '000123456', '00012345X'],
            ['no.passport', \Stdnum\NO\Passport::class, 'CCC002251', 'CCC00225X'],
            ['ch.passport', \Stdnum\CH\Passport::class, 'X0000001', 'I0000001'],
            ['ao.nif', \Stdnum\AO\Nif::class, '5000000427', '000000000X', 'invalid_format'],
            ['ba.vat', \Stdnum\BA\Vat::class, '100000000017', '10000000001X', 'invalid_format'],
            ['bh.vat', \Stdnum\BH\Vat::class, '200000000710003', '20000000071000X', 'invalid_format'],
            ['bo.ci', \Stdnum\BO\Ci::class, '0000042-1B', '0000042-1B LP', 'invalid_format'],
            ['gt.cui', \Stdnum\GT\Cui::class, '0000042000099', '0000-04200-0099', 'invalid_format'],
            ['pe.ce', \Stdnum\PE\Ce::class, '000000042', '000-000-042', 'invalid_format'],
            ['py.cedula', \Stdnum\PY\Cedula::class, '000042B', '42-AB', 'invalid_format'],
            ['rs.jmbg', \Stdnum\RS\Jmbg::class, '2902000704998', '290200070499X', 'invalid_format'],
            ['tz.nin', \Stdnum\TZ\Nin::class, '00000000000000004217', '00000000-00000-00042-0X', 'invalid_format'],
            ['uy.nie', \Stdnum\UY\Nie::class, '900000427', '800000427', 'invalid_component'],
            ['ba.jib', \Stdnum\BA\Jib::class, '4200000000017', '420000000001X', 'invalid_format'],
            ['ba.jmbg', \Stdnum\BA\Jmbg::class, '2902000014998', '290200001499X', 'invalid_format'],
            ['ca.bc_pst', \Stdnum\CA\BcPst::class, 'PST12345678', 'PST 1234 5678', 'invalid_format'],
            ['ca.qst', \Stdnum\CA\Qst::class, '1234567890TQ0001', '1234567890RT0001', 'invalid_format'],
            ['ge.nid', \Stdnum\GE\Nid::class, '01001000042', '0100100004X', 'invalid_format'],
            ['global.bitcoin', \Stdnum\Global\Bitcoin::class, 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4', 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t5', 'invalid_checksum'],
            ['np.nid', \Stdnum\NP\Nid::class, '0000042007', '000004200X', 'invalid_format'],
            ['za.vat', \Stdnum\ZA\Vat::class, '4291163592', 'ZA4291163592', 'invalid_format'],
            ['be.eid', \Stdnum\BE\Eid::class, '595000004260', '615000004260', 'invalid_component'],
            ['ca.bc_phn', \Stdnum\CA\BcPhn::class, '9698658215', '9698658214', 'invalid_checksum'],
            ['es.cae', \Stdnum\ES\Cae::class, 'ES00001C1007Q', 'ES00001C10070', 'invalid_format'],
            ['eu.oss', \Stdnum\EU\Oss::class, 'IM0400000173', 'IM040000017X', 'invalid_format'],
            ['fi.veronumero', \Stdnum\FI\Veronumero::class, '000000000017', '00000000001X', 'invalid_format'],
            ['sn.ninea', \Stdnum\SN\Ninea::class, '000000007', '00000000X', 'invalid_format'],
            ['gn.nifp', \Stdnum\GN\Nifp::class, '000000422', '000000423', 'invalid_checksum'],
            ['tn.mf', \Stdnum\TN\Mf::class, '0000042JAE042', '0000042J//A/E/042'],
            ['cr.dimex', \Stdnum\CR\Dimex::class, '10000000007', '1000000000X'],
            ['li.peid', \Stdnum\LI\Peid::class, '000000000017', '00000000001X'],
            ['cu.ni', \Stdnum\CU\Ni::class, '00133190001', '0013319000X'],
            ['sm.coe', \Stdnum\SM\Coe::class, 'SM00042', 'SM 00042'],
            ['gb.upn', \Stdnum\GB\Upn::class, 'H801200001001', 'J801200001001', 'invalid_checksum'],
            ['global.meid', \Stdnum\Global\Meid::class, 'AF0123450ABCDE', 'AF0123450ABCDEF', 'invalid_checksum'],
            ['az.voen', \Stdnum\AZ\Voen::class, '0000000421', '0000000423', 'invalid_component'],
        ] as $case) {
            [$id, $class, $raw, $invalid, $reason] = $case + [4 => 'invalid_format'];
            $identifier = $class::parse($raw);
            $mask = str_repeat('*', strlen($raw));
            self::assertSame('"'.$raw.'"', json_encode($identifier, JSON_THROW_ON_ERROR));
            self::assertSame(['data' => ['type' => $id, 'value' => $mask]], $this->json(IdentifierResource::masked($identifier)));
            self::assertSame(['data' => ['type' => $id, 'value' => $raw]], $this->json(IdentifierResource::canonical($identifier)));
            self::assertSame(['data' => ['type' => $id, 'value' => $raw]], $this->json(IdentifierResource::native($identifier, 'raw')));
            self::assertSame(['data' => [['type' => $id, 'value' => $mask]]], $this->json(IdentifierResource::collection([$identifier], 'masked')));
            self::assertSame(['data' => ['canonical' => ['type' => $id, 'value' => $mask]]], $this->json(IdentifierResource::collection(collect(['canonical' => $identifier]), 'masked')));
            try {
                IdentifierResource::fromString($id, $invalid);
                self::fail('Invalid identifier syntax must not become a Resource.');
            } catch (IdentifierResourceException $error) {
                self::assertSame($reason, $error->reason);
                self::assertNull($error->getPrevious());
                self::assertStringNotContainsString($invalid, $error->getMessage());
            }
        }
    }

    public function testBrazilianResourcesPreserveCpfAndBothCnpjVariantsWithSelectedMasks(): void
    {
        foreach ([
            ['br.cpf', '000.000.001-91', '00000000191', '0*********1'],
            ['br.cnpj', '00.000.000/0001-91', '00000000000191', '**************'],
            ['br.cnpj', '12.ABC.345/01DE-35', '12ABC34501DE35', '**************'],
            ['br.cnpj', '00.000.000/E08G-12', '00000000E08G12', '**************'],
        ] as [$id, $input, $raw, $mask]) {
            self::assertSame(['data' => ['type' => $id, 'value' => $mask]], $this->json(IdentifierResource::fromString($id, $input, 'masked')));
            self::assertSame(['data' => ['type' => $id, 'value' => $raw]], $this->json(IdentifierResource::fromString($id, $input, representation: 'canonical')));
        }
    }

    public function testPanHttpMasksLastFourWhenSelectedAndPreservesCanonicalJson(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\PaymentCardPan::class));
        $pan = \Stdnum\Global\PaymentCardPan::parse('0000000000000000');
        self::assertSame(['data' => ['type' => 'global.payment_card_pan', 'value' => '************0000']], $this->json(IdentifierResource::masked($pan)));
        self::assertSame(['data' => ['identifier' => ['type' => 'global.payment_card_pan', 'value' => '************0000'], 'nullable' => null, 'scalar' => '************0000']], $this->json(new NestedIdentifierFixtureResource($pan)));
        self::assertSame(['data' => ['type' => 'global.payment_card_pan', 'value' => '0000000000000000']], $this->json(IdentifierResource::canonical($pan)));
        $response = new \Illuminate\Http\JsonResponse((object) ['pan' => $pan]);
        self::assertSame(['pan' => '0000000000000000'], json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR));
        try {
            IdentifierResource::fromString('global.payment_card_pan', '0000000000000001');
            self::fail('The synthetic single-check-digit fault must be rejected.');
        } catch (IdentifierResourceException $error) {
            self::assertSame('invalid_checksum', $error->reason);
            self::assertNull($error->getPrevious());
            self::assertStringNotContainsString('0000000000000001', json_encode(get_object_vars($error), JSON_THROW_ON_ERROR));
            self::assertStringNotContainsString('0000000000000001', $error->getMessage());
        }
    }

    public function testEoriResourceMasksTheWholeNationalIdentifier(): void
    {
        self::assertTrue(class_exists(\Stdnum\EU\Eori::class));
        foreach (['GB123456789000', 'XI123456789000', 'GB123456789000123'] as $raw) {
            $object = \Stdnum\EU\Eori::parse($raw);
            $mask = substr($raw, 0, 2).str_repeat('*', strlen($raw) - 2);
            self::assertSame(['data' => ['type' => 'eu.eori', 'value' => $mask]], $this->json(IdentifierResource::masked($object)));
            self::assertSame(['data' => ['type' => 'eu.eori', 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
            self::assertSame('"'.$raw.'"', json_encode($object));
            self::assertFalse(method_exists($object, 'isRegistered'));
        }
    }

    public function testGlnAndSsccResourcesMaskKeysAndPreserveExplicitCanonicalOutput(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Gln::class));
        self::assertTrue(class_exists(\Stdnum\Global\Sscc::class));
        foreach ([
            ['global.gln', \Stdnum\Global\Gln::class, '0000000000000', '0***********0'],
            ['global.sscc', \Stdnum\Global\Sscc::class, '000000000000000000', '0****************0'],
        ] as [$id, $class, $raw, $mask]) {
            $object = $class::parse($raw);
            self::assertSame(['data' => ['type' => $id, 'value' => $mask]], $this->json(IdentifierResource::masked($object)));
            self::assertSame(['data' => ['type' => $id, 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
            self::assertSame(['data' => ['type' => $id, 'value' => $raw]], $this->json(IdentifierResource::native($object, 'raw')));
            self::assertSame('"'.$raw.'"', json_encode($object));
            self::assertFalse(method_exists($object, 'isRegistered'));
        }
    }

    public function testDoiHttpMasksUnicodeTextAndRequiresExplicitUriDisclosure(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Doi::class));
        $raw = "10.1000/\u{00C4}/0000";
        $object = \Stdnum\Global\Doi::parse('https://doi.org/10.1000/%C3%84%2F0000');
        self::assertSame(['data' => ['type' => 'global.doi', 'value' => str_repeat('*', strlen($raw))]], $this->json(IdentifierResource::masked($object)));
        self::assertSame(['data' => ['type' => 'global.doi', 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
        self::assertSame(['data' => ['type' => 'global.doi', 'value' => 'https://doi.org/10.1000/%C3%84%2F0000']], $this->json(IdentifierResource::native($object, 'uri')));
        self::assertSame($raw, json_decode(json_encode($object, JSON_THROW_ON_ERROR), true, flags: JSON_THROW_ON_ERROR));
        self::assertFalse(method_exists($object, 'isRegistered'));
    }

    public function testIsanHttpMasksBothControlsWhenRequested(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isan::class));
        self::assertTrue(class_exists(\Stdnum\Global\Visan::class));
        foreach ([
            ['global.isan', \Stdnum\Global\Isan::class, '000000003A8D0000Z', '0000-0000-3A8D-0000-Z', '0***************Z'],
            ['global.visan', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006', '0000-0000-3A8D-0000-Z-0000-0000-6', '0************************6'],
        ] as [$id, $class, $raw, $separated, $masked]) {
            $object = $class::parse('ISAN '.$separated);
            self::assertSame(['data' => ['type' => $id, 'value' => $masked]], $this->json(IdentifierResource::masked($object)));
            self::assertSame(['data' => ['type' => $id, 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
            self::assertSame(['data' => ['type' => $id, 'value' => $separated]], $this->json(IdentifierResource::native($object, 'separated')));
            self::assertSame(['data' => ['type' => $id, 'value' => 'ISAN '.$separated]], $this->json(IdentifierResource::native($object, 'printed')));
            self::assertSame('"'.$raw.'"', json_encode($object));
            self::assertFalse(method_exists($object, 'isRegistered'));
        }
    }

    public function testOrcidHttpMasksPublicIdentityTextWhenRequested(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Orcid::class));
        $object = \Stdnum\Global\Orcid::parse('https://orcid.org/0000-0000-0000-001X');
        self::assertSame(['data' => ['type' => 'global.orcid', 'value' => '0**************X']], $this->json(IdentifierResource::masked($object)));
        self::assertSame(['data' => ['type' => 'global.orcid', 'value' => '000000000000001X']], $this->json(IdentifierResource::canonical($object)));
        self::assertSame(['data' => ['type' => 'global.orcid', 'value' => '0000-0000-0000-001X']], $this->json(IdentifierResource::native($object, 'separated')));
        self::assertSame(['data' => ['type' => 'global.orcid', 'value' => 'https://orcid.org/0000-0000-0000-001X']], $this->json(IdentifierResource::native($object, 'uri')));
        self::assertSame('"000000000000001X"', json_encode($object));
        self::assertFalse(method_exists($object, 'isRegistered'));
    }

    public function testIsniHttpMasksPublicIdentityTextWhenRequested(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isni::class));
        $object = \Stdnum\Global\Isni::parse('ISNI 0000 0000 0000 001X');
        self::assertSame(['data' => ['type' => 'global.isni', 'value' => '0**************X']], $this->json(IdentifierResource::masked($object)));
        self::assertSame(['data' => ['type' => 'global.isni', 'value' => '000000000000001X']], $this->json(IdentifierResource::canonical($object)));
        self::assertSame(['data' => ['type' => 'global.isni', 'value' => '0000 0000 0000 001X']], $this->json(IdentifierResource::native($object, 'separated')));
        self::assertSame(['data' => ['type' => 'global.isni', 'value' => 'ISNI 0000 0000 0000 001X']], $this->json(IdentifierResource::native($object, 'printed')));
        self::assertSame('"000000000000001X"', json_encode($object));
        self::assertFalse(method_exists($object, 'isRegistered'));
    }

    public function testIswcHttpMasksWorkTextWhenRequested(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Iswc::class));
        $object = \Stdnum\Global\Iswc::parse('ISWC T-034.524.680-1');
        self::assertSame(['data' => ['type' => 'global.iswc', 'value' => 'T*********1']], $this->json(IdentifierResource::masked($object)));
        self::assertSame(['data' => ['type' => 'global.iswc', 'value' => 'T0345246801']], $this->json(IdentifierResource::canonical($object)));
        self::assertSame(['data' => ['type' => 'global.iswc', 'value' => 'T-034.524.680-1']], $this->json(IdentifierResource::native($object, 'separated')));
        self::assertSame(['data' => ['type' => 'global.iswc', 'value' => 'ISWC T-034.524.680-1']], $this->json(IdentifierResource::native($object, 'printed')));
        self::assertSame('"T0345246801"', json_encode($object));
        self::assertFalse(method_exists($object, 'isRegistered'));
    }

    public function testIsrcHttpMasksRecordingTextWhenRequested(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isrc::class));
        $object = \Stdnum\Global\Isrc::parse('ISRC US-X0A-00-00000');
        self::assertSame(['data' => ['type' => 'global.isrc', 'value' => 'U**********0']], $this->json(IdentifierResource::masked($object)));
        self::assertSame(['data' => ['type' => 'global.isrc', 'value' => 'USX0A0000000']], $this->json(IdentifierResource::canonical($object)));
        self::assertSame(['data' => ['type' => 'global.isrc', 'value' => 'US-X0A-00-00000']], $this->json(IdentifierResource::native($object, 'separated')));
        self::assertSame('"USX0A0000000"', json_encode($object));
        self::assertFalse(method_exists($object, 'getRightsOwner'));
    }

    public function testIsmnHttpMasksModernCanonicalTextAfterLegacyInput(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Ismn::class));
        $object = \Stdnum\Global\Ismn::parse('M000000001');
        self::assertSame(['data' => ['type' => 'global.ismn', 'value' => '9***********1']], $this->json(IdentifierResource::masked($object)));
        self::assertSame(['data' => ['type' => 'global.ismn', 'value' => '9790000000001']], $this->json(IdentifierResource::canonical($object)));
        self::assertSame('"9790000000001"', json_encode($object));
    }

    public function testGstHstHttpRetainsRtContextAndMasksDigitsOnRequest(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\GstHst::class));
        foreach ([['123456789RT0001', '1********RT***1'], ['012345678RT0001', '0********RT***1'], ['000000000RT0000', '0********RT***0'], ['123456789RT9999', '1********RT***9']] as [$raw, $masked]) {
            $object = \Stdnum\CA\GstHst::parse($raw);
            self::assertSame(['data' => ['type' => 'ca.gst_hst', 'value' => $masked]], $this->json(IdentifierResource::masked($object)));
            self::assertSame(['data' => ['type' => 'ca.gst_hst', 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
            self::assertSame(['data' => ['identifier' => ['type' => 'ca.gst_hst', 'value' => $masked], 'nullable' => null, 'scalar' => $masked]], $this->json(new NestedIdentifierFixtureResource($object)));
            self::assertSame(['data' => ['type' => 'ca.gst_hst', 'value' => substr($raw, 0, 9).' RT '.substr($raw, 11)]], $this->json(IdentifierResource::native($object, 'separated')));
            self::assertSame(json_encode($raw), json_encode($object));
            self::assertTrue($object instanceof \Stdnum\Contract\Fakeable);
            self::assertFalse(method_exists($object, 'isRegistered'));
            self::assertFalse(method_exists($object, 'isSimplified'));
        }
    }

    public function testBusinessNumberHttpSupportsSelectedMasksAndCanonicalOutput(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\BusinessNumber::class));
        foreach ([['123456789', '1*******9'], ['012345678', '0*******8'], ['000000000', '0*******0']] as [$raw, $masked]) {
            $object = \Stdnum\CA\BusinessNumber::parse($raw);
            self::assertSame(['data' => ['type' => 'ca.business_number', 'value' => $masked]], $this->json(IdentifierResource::masked($object)));
            self::assertSame(['data' => ['type' => 'ca.business_number', 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
            self::assertSame(['data' => ['identifier' => ['type' => 'ca.business_number', 'value' => $masked], 'nullable' => null, 'scalar' => $masked]], $this->json(new NestedIdentifierFixtureResource($object)));
            self::assertSame(json_encode($raw), json_encode($object));
            self::assertTrue($object instanceof \Stdnum\Contract\Fakeable);
            try {
                IdentifierResource::native($object, 'separated');
                self::fail('A BN has no qualified internal grouping.');
            } catch (\Stdnum\Laravel\Resources\IdentifierResourceConfigurationException $error) {
                self::assertNull($error->getPrevious());
            }
        }
    }

    private Application $app;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app = identifierTestApp();
    }

    protected function tearDown(): void
    {
        if (class_exists(IdentifierResource::class)) {
            IdentifierResource::wrap('data');
        }
        removeIdentifierTestApp($this->app, $this);
        parent::tearDown();
    }

    public static function identifiers(): array
    {
        $rows = [];
        foreach (IdentifierSamples::all() as $class => $sample) {
            $rows[Registry::idFor($class)] = [$class, $sample];
        }

        return $rows;
    }

    private function json(#[\SensitiveParameter] mixed $resource): array
    {
        Route::get('/resource', static fn () => $resource);
        $request = Request::create('/resource', 'GET', server: ['HTTP_ACCEPT' => 'application/json']);
        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);
        self::assertSame(200, $response->getStatusCode(), $response->getContent());

        return json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);
    }

    private function expectedMask(#[\SensitiveParameter] object $identifier): string
    {
        $method = new ReflectionMethod($identifier, 'format');
        $enum = $method->getParameters()[0]->getType()->getName();
        foreach ($enum::cases() as $format) {
            if ($format->name === 'Masked') {
                return $identifier->format($format);
            }
        }

        // Independent policy expectation: every canonical byte is redacted.
        return str_repeat('*', strlen($identifier->compact()));
    }

    public function testTfnHttpMasksBothWidthsAndDisclosesOnlyExplicitCanonicalText(): void
    {
        foreach ([['00000013', '000 000 13', '0******3'], ['000000019', '000 000 019', '0*******9']] as [$raw, $separated, $masked]) {
            $object = \Stdnum\AU\Tfn::parse($raw);
            self::assertSame(['data' => ['type' => 'au.tfn', 'value' => $masked]], $this->json(IdentifierResource::masked($object)));
            self::assertSame(['data' => ['type' => 'au.tfn', 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
            self::assertSame(['data' => ['type' => 'au.tfn', 'value' => $separated]], $this->json(IdentifierResource::native($object, 'separated')));
            self::assertSame($raw, (new IdentifierCodec('au.tfn'))->parse($separated)->compact());
            self::assertSame(['data' => ['identifier' => ['type' => 'au.tfn', 'value' => $masked], 'nullable' => null, 'scalar' => $masked]], $this->json(new NestedIdentifierFixtureResource($object)));
        }
    }

    public function testCanadianFormatOnlyTaxNumberHttpOutputSupportsExplicitMasking(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\Itn::class));
        self::assertTrue(class_exists(\Stdnum\CA\Ttn::class));
        foreach ([['ca.itn', \Stdnum\CA\Itn::class, '080000000'], ['ca.ttn', \Stdnum\CA\Ttn::class, '010000000']] as [$id, $class, $raw]) {
            $object = $class::parse($raw);
            self::assertSame(['data' => ['type' => $id, 'value' => '0*******0']], $this->json(IdentifierResource::masked($object)));
            self::assertSame(['data' => ['type' => $id, 'value' => $raw]], $this->json(IdentifierResource::canonical($object)));
            self::assertSame(['data' => ['identifier' => ['type' => $id, 'value' => '0*******0'], 'nullable' => null, 'scalar' => '0*******0']], $this->json(new NestedIdentifierFixtureResource($object)));
            self::assertSame(json_encode($raw), json_encode($object));
            self::assertSame($raw, (string) $object);
            self::assertTrue($object instanceof \Stdnum\Contract\Fakeable);
            try {
                IdentifierResource::native($object, 'separated');
                self::fail('No Canadian ITN or TTN internal grouping is qualified.');
            } catch (\Stdnum\Laravel\Resources\IdentifierResourceConfigurationException $error) {
                self::assertNull($error->getPrevious());
            }
        }
    }

    #[DataProvider('identifiers')]
    public function testEveryRegisteredTypeThroughRealHttpMaskedCanonicalNestedAndMetadata(string $class, array $sample): void
    {
        self::assertTrue(class_exists(IdentifierResource::class), 'IdentifierResource must be available.');
        $object = (new IdentifierCodec($class, now: IdentifierSamples::now()))->parse($sample['valid']);
        $id = Registry::idFor($class);
        $masked = $this->expectedMask($object);
        $expected = ['type' => $id, 'value' => $masked];
        self::assertNotSame($sample['canonical'], $masked);
        self::assertSame(['data' => ['type' => $id, 'value' => $sample['canonical']]], $this->json(new IdentifierResource($object)));
        self::assertSame(['data' => $expected], $this->json(IdentifierResource::masked($object)));
        self::assertSame(['data' => ['type' => $id, 'value' => $sample['canonical']]], $this->json(IdentifierResource::canonical($object)));
        self::assertSame(['data' => ['identifier' => $expected, 'nullable' => null, 'scalar' => $masked]], $this->json(new NestedIdentifierFixtureResource($object)));
        self::assertSame(['data' => ['type' => $id, 'value' => $masked, 'metadata' => ['iso' => Registry::resolve($id)['iso'], 'name' => Registry::resolve($id)['name']]]], $this->json(IdentifierResource::masked($object, metadata: ['iso', 'name'])));
        self::assertSame(['data' => ['type' => $id, 'value' => $sample['canonical']]], $this->json(IdentifierResource::fromString($id, $sample['normalized'], representation: 'canonical', now: IdentifierSamples::now())));
        foreach (['', $sample['invalid'], str_repeat('9', 129)] as $invalid) {
            try {
                IdentifierResource::fromString($id, $invalid, now: IdentifierSamples::now());
                self::fail('Invalid canonical input must never become a Resource.');
            } catch (IdentifierResourceException $exception) {
                self::assertNull($exception->getPrevious());
                if ($invalid !== '') {
                    self::assertStringNotContainsString($invalid, $exception->getMessage());
                }
            }
        }
        Route::post('/resource-invalid', static function (#[\SensitiveParameter] Request $request) use ($id) {
            try {
                return IdentifierResource::fromString($id, $request->input('identifier'), now: IdentifierSamples::now());
            } catch (IdentifierResourceException $exception) {
                return response()->json(['reason' => $exception->reason, 'message' => $exception->getMessage()], 422);
            }
        });
        $request = Request::create('/resource-invalid', 'POST', ['identifier' => $sample['invalid']], server: ['HTTP_ACCEPT' => 'application/json']);
        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);
        self::assertSame(422, $response->getStatusCode());
        $error = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame(\Stdnum\Integration\ReasonCode::for((new IdentifierCodec($id, now: IdentifierSamples::now()))->check($sample['invalid'])), $error['reason']);
        self::assertStringNotContainsString($sample['invalid'], $error['message']);
        $nativeEnum = (new ReflectionMethod($class, 'format'))->getParameters()[0]->getType()->getName();
        foreach ($nativeEnum::cases() as $native) {
            $nativeExpected = ['data' => ['type' => $id, 'value' => $object->format($native)]];
            self::assertSame($nativeExpected, $this->json(IdentifierResource::native($object, $native)));
            self::assertSame($nativeExpected, $this->json(IdentifierResource::native($object, strtolower($native->name))));
        }
        self::assertSame($sample['canonical'], $object->jsonSerialize());
    }

    public function testResourcePopulationIncludesTheSelectedRegressionClasses(): void
    {
        $classes = array_column(Registry::all(), 'class');
        $fixtures = array_keys(IdentifierSamples::all());
        sort($classes);
        sort($fixtures);
        self::assertSame(array_column(Registry::all(), 'id'), array_keys(self::identifiers()));
        self::assertSame($classes, $fixtures);
        foreach ([\Stdnum\CA\GstHst::class, \Stdnum\CA\BusinessNumber::class, \Stdnum\CA\Itn::class, \Stdnum\CA\Ttn::class, \Stdnum\CA\TrustAccountNumber::class, \Stdnum\CH\Ahv::class, \Stdnum\CY\Vat::class, \Stdnum\FR\Vat::class, \Stdnum\GR\Vat::class, \Stdnum\MT\Vat::class, \Stdnum\EE\Isikukood::class] as $class) {
            self::assertArrayHasKey(Registry::idFor($class), self::identifiers());
        }
    }

    public function testNullFactoriesRootWrappingNativeFormatsZerosAndNoRichCnpExport(): void
    {
        self::assertTrue(class_exists(IdentifierResource::class));
        self::assertNull(IdentifierResource::masked(null));
        self::assertNull(IdentifierResource::canonical(null));
        $object = (new IdentifierCodec('ro.cnp'))->parse(IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid']);
        $expected = ['type' => 'ro.cnp', 'value' => $object->format(\Stdnum\RO\Cnp\Enum\CnpFormat::Masked)];
        IdentifierResource::withoutWrapping();
        self::assertSame('data', JsonResource::$wrap, 'Identifier-specific wrapping must not mutate the application base Resource.');
        self::assertSame($expected, $this->json(IdentifierResource::masked($object)));
        self::assertSame(['type', 'value'], array_keys($this->json(IdentifierResource::masked($object))));
        IdentifierResource::wrap('item');
        self::assertSame(['item' => $expected], $this->json(IdentifierResource::masked($object)));
        IdentifierResource::wrap('data');
        self::assertSame($object->format(\Stdnum\RO\Cnp\Enum\CnpFormat::Separated), $this->json(IdentifierResource::native($object, \Stdnum\RO\Cnp\Enum\CnpFormat::Separated))['data']['value']);
        self::assertSame('***********', $this->json(IdentifierResource::fromString('eu.vat', 'DE135792460', 'masked'))['data']['value']);
        self::assertSame('000099998B57', $this->json(IdentifierResource::fromString('nl.vat', 'nl000099998b57', 'canonical'))['data']['value']);
        self::assertSame(['data' => ['nullable' => null]], $this->json(new class (null) extends JsonResource {
            public function toArray(#[\SensitiveParameter] Request $request): array
            {
                return ['nullable' => IdentifierResource::masked(null)];
            }
        }));
    }

    public function testWrongTypesSelectorsAndUnsupportedFormatsNeverCoerceOrAutoload(): void
    {
        self::assertTrue(class_exists(IdentifierResource::class));
        $cnp = (new IdentifierCodec('ro.cnp'))->parse(IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid']);
        $other = (new IdentifierCodec('pl.pesel'))->parse(IdentifierSamples::all()[\Stdnum\PL\Pesel\Pesel::class]['valid']);
        foreach ([null, 123, true, [], new stdClass(), new class () implements Stringable {
            public function __toString(): string
            {
                throw new RuntimeException('Coercion must not happen.');
            }
        }] as $wrong) {
            try {
                new IdentifierResource($wrong);
                self::fail('Wrong PHP type accepted.');
            } catch (IdentifierResourceException $exception) {
                self::assertSame('invalid_type', $exception->reason);
            }
        }
        foreach ([$other, $cnp] as $wrong) {
            try {
                IdentifierResource::fromString('ro.cnp', $wrong);
                self::fail('Typed-string factory must accept strings only.');
            } catch (IdentifierResourceException $exception) {
                self::assertContains($exception->reason, ['invalid_type', 'wrong_identifier_type']);
            }
        }
        $autoloads = [];
        $loader = static function (string $class) use (&$autoloads): void {
            $autoloads[] = $class;
        };
        spl_autoload_register($loader);
        try {
            foreach (['Unknown\\Attack', 'unknown.selector', 'stdClass', str_repeat('x', 267)] as $selector) {
                try {
                    IdentifierResource::fromString($selector, '1850327414665');
                    self::fail('Unknown selector accepted.');
                } catch (InvalidArgumentException $exception) {
                    self::assertStringNotContainsString('1850327414665', $exception->getMessage());
                }
            }
            self::assertSame([], $autoloads);
        } finally {
            spl_autoload_unregister($loader);
        }
        foreach (['unknown', 'canonical', \Stdnum\PL\Pesel\Enum\PeselFormat::Separated] as $format) {
            try {
                IdentifierResource::native($cnp, $format);
                self::fail('Unsupported representation accepted.');
            } catch (InvalidArgumentException $exception) {
                self::assertNull($exception->getPrevious());
            }
        }
        try {
            IdentifierResource::native((new IdentifierCodec('eu.vat'))->parse('DE135792460'), 'masked');
            self::fail('EU VAT has no actual native Masked case.');
        } catch (\Stdnum\Laravel\Resources\IdentifierResourceConfigurationException $exception) {
            self::assertSame('unsupported_representation', $exception->reason);
            self::assertSame('eu.vat', $exception->type);
            self::assertNull($exception->getPrevious());
        }
        try {
            IdentifierResource::masked($cnp, metadata: ['getBirthDate']);
            self::fail('Sensitive arbitrary metadata accepted.');
        } catch (InvalidArgumentException $exception) {
            self::assertNull($exception->getPrevious());
        }
    }

    public function testMakeConvenienceFactoryProtectsRawExceptionArguments(): void
    {
        self::assertTrue(class_exists(IdentifierResource::class));
        $beforeIgnore = ini_set('zend.exception_ignore_args', '0');
        $beforeLength = ini_set('zend.exception_string_param_max_len', '1000000');
        try {
            try {
                IdentifierResource::make('1850327414660');
                self::fail('An untyped string must never become a Resource.');
            } catch (IdentifierResourceException $exception) {
                self::assertSame('invalid_type', $exception->reason);
                self::assertStringNotContainsString('1850327414660', (string) $exception);
                foreach ($exception->getTrace() as $frame) {
                    if (str_starts_with($frame['class'] ?? '', 'Stdnum\\')) {
                        self::assertStringNotContainsString('1850327414660', print_r($frame['args'] ?? [], true));
                    }
                }
            }
            foreach ([['bad', 'masked', [], '1850327414660'], ['identifier' => 'bad', 'unknown' => '1850327414660'], ['bad', 'masked', 'representation' => 'canonical'], []] as $arguments) {
                try {
                    IdentifierResource::make(...$arguments);
                    self::fail('Malformed factory arguments must be rejected before constructor forwarding.');
                } catch (Throwable $exception) {
                    self::assertInstanceOf(\Stdnum\Laravel\Resources\IdentifierResourceConfigurationException::class, $exception);
                    self::assertStringNotContainsString('1850327414660', (string) $exception);
                    self::assertNull($exception->getPrevious());
                }
            }
            $object = (new IdentifierCodec('ro.cnp'))->parse('1850327414665');
            self::assertSame(['data' => ['type' => 'ro.cnp', 'value' => $object->compact()]], $this->json(IdentifierResource::make(identifier: $object)));
        } finally {
            ini_set('zend.exception_ignore_args', $beforeIgnore);
            ini_set('zend.exception_string_param_max_len', $beforeLength);
        }
    }

    public function testLocalesOverridesFallbackExceptionTracesAndDebugDoNotLeakInput(): void
    {
        self::assertTrue(class_exists(IdentifierResource::class));
        $invalid = '1850327414660';
        foreach (['en' => 'The identifier has an invalid checksum.', 'ro' => 'Câmpul identifier are o cifră de control incorectă.'] as $locale => $message) {
            $this->app->setLocale($locale);
            try {
                IdentifierResource::fromString('ro.cnp', $invalid);
                self::fail('Invalid input accepted.');
            } catch (IdentifierResourceException $exception) {
                self::assertSame($message, $exception->getMessage());
                self::assertSame('invalid_checksum', $exception->reason);
            }
            try {
                IdentifierResource::fromString('ro.cnp', false);
                self::fail('Wrong PHP type accepted.');
            } catch (IdentifierResourceException $exception) {
                self::assertSame('invalid_type', $exception->reason);
                self::assertSame($locale === 'en' ? 'The identifier has an incorrect input type.' : 'Câmpul identifier trebuie să fie un șir de caractere sau un identificator de tipul cerut.', $exception->getMessage());
            }
            $foreign = (new IdentifierCodec('pl.pesel'))->parse(IdentifierSamples::all()[\Stdnum\PL\Pesel\Pesel::class]['valid']);
            try {
                IdentifierResource::fromString('ro.cnp', $foreign);
                self::fail('A different identifier target must not be accepted.');
            } catch (IdentifierResourceException $exception) {
                self::assertSame('wrong_identifier_type', $exception->reason);
                self::assertSame($locale === 'en' ? 'The identifier has the wrong identifier type.' : 'Câmpul identifier este un identificator de alt tip.', $exception->getMessage());
            }
            $fallback = new IdentifierResourceException('safe_unmapped_reason', 'ro.cnp');
            self::assertSame('safe_unmapped_reason', $fallback->reason);
            self::assertSame($locale === 'en' ? 'The identifier could not be validated.' : 'Câmpul identifier nu este un identificator valid.', $fallback->getMessage());
            try {
                IdentifierResource::native((new IdentifierCodec('ro.cnp'))->parse('1850327414665'), 'unsupported');
                self::fail('Unsupported representation accepted.');
            } catch (\Stdnum\Laravel\Resources\IdentifierResourceConfigurationException $exception) {
                self::assertSame('unsupported_representation', $exception->reason);
                self::assertStringNotContainsString('stdnum::', $exception->getMessage());
                self::assertNull($exception->getPrevious());
                self::assertSame($locale === 'en' ? 'The identifier presentation format is not supported.' : 'Formatul de prezentare al identificatorului nu este acceptat.', $exception->getMessage());
            }
        }
        foreach (['en', 'ro'] as $locale) {
            $this->app->setLocale($locale);
            $this->app['translator']->addLines(['validation.types.ro.cnp.unsupported_representation' => 'Custom type presentation error.'], $locale, 'stdnum');
            try {
                IdentifierResource::native((new IdentifierCodec('ro.cnp'))->parse('1850327414665'), 'unsupported');
                self::fail('Unsupported representation accepted.');
            } catch (\Stdnum\Laravel\Resources\IdentifierResourceConfigurationException $exception) {
                self::assertSame('Custom type presentation error.', $exception->getMessage());
                self::assertSame('unsupported_representation', $exception->reason);
            }
        }
        $this->app['translator']->addLines(['validation.types.ro.cnp.invalid_checksum' => 'Custom safe error.'], 'ro', 'stdnum');
        try {
            IdentifierResource::fromString('ro.cnp', $invalid);
            self::fail('Invalid input accepted.');
        } catch (IdentifierResourceException $exception) {
            self::assertSame('Custom safe error.', $exception->getMessage());
        }
        $this->app->setLocale('zz');
        $this->app['translator']->setFallback('zz');
        try {
            IdentifierResource::fromString('ro.cnp', $invalid);
            self::fail('Invalid input accepted.');
        } catch (IdentifierResourceException $exception) {
            self::assertSame('The identifier has an invalid checksum.', $exception->getMessage());
        }
        $beforeIgnore = ini_set('zend.exception_ignore_args', '0');
        $beforeLength = ini_set('zend.exception_string_param_max_len', '1000000');
        try {
            try {
                IdentifierResource::fromString('ro.cnp', $invalid);
                self::fail('Invalid input accepted.');
            } catch (IdentifierResourceException $exception) {
                self::assertNull($exception->getPrevious());
                self::assertStringNotContainsString($invalid, (string) $exception);
                foreach ($exception->getTrace() as $frame) {
                    if (str_starts_with($frame['class'] ?? '', 'Stdnum\\')) {
                        self::assertStringNotContainsString($invalid, print_r($frame['args'] ?? [], true));
                    }
                }
            }
            $object = (new IdentifierCodec('ro.cnp'))->parse('1850327414665');
            foreach ([IdentifierResource::masked($object), IdentifierResource::canonical($object)] as $resource) {
                self::assertStringNotContainsString('1850327414665', print_r($resource, true));
            }
        } finally {
            ini_set('zend.exception_ignore_args', $beforeIgnore);
            ini_set('zend.exception_string_param_max_len', $beforeLength);
        }
    }
}
