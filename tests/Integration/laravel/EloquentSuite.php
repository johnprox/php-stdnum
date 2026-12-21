<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Laravel\Casts\IdentifierCast;
use Stdnum\Laravel\Casts\IdentifierCastException;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

final class IdentifierFixtureRecord extends Model
{
    protected $table = 'identifiers';

    public $timestamps = false;

    protected $fillable = ['identifier', 'label'];
}

final class EloquentSuite extends TestCase
{
    public function testSchemeSpecificCastsRoundTripThroughTheModel(): void
    {
        foreach ([
            ['us.passport', \Stdnum\US\Passport::class, 'E00007734'],
            ['gb.passport', \Stdnum\GB\Passport::class, '000123456'],
            ['ca.passport', \Stdnum\CA\Passport::class, 'A000000BC'],
            ['de.passport', \Stdnum\DE\Passport::class, 'C01X0006H'],
            ['au.passport', \Stdnum\AU\Passport::class, 'PA1234567'],
            ['gr.passport', \Stdnum\GR\Passport::class, 'AA0000000'],
            ['at.passport', \Stdnum\AT\Passport::class, 'A0000000'],
            ['at.passport', \Stdnum\AT\Passport::class, 'A00000000'],
            ['at.passport', \Stdnum\AT\Passport::class, 'AP0000000'],
            ['hu.passport', \Stdnum\HU\Passport::class, 'AA0000000'],
            ['hu.passport', \Stdnum\HU\Passport::class, 'AA000000'],
            ['lu.passport', \Stdnum\LU\Passport::class, 'A00000'],
            ['lu.passport', \Stdnum\LU\Passport::class, '0000000'],
            ['si.passport', \Stdnum\SI\Passport::class, 'PB0000000'],
            ['si.passport', \Stdnum\SI\Passport::class, 'PL0000000'],
            ['bg.passport', \Stdnum\BG\Passport::class, '000123456'],
            ['hr.passport', \Stdnum\HR\Passport::class, '007007007'],
            ['cz.passport', \Stdnum\CZ\Passport::class, '0012345'],
            ['cz.passport', \Stdnum\CZ\Passport::class, '10000000'],
            ['sk.passport', \Stdnum\SK\Passport::class, 'B0000000'],
            ['lv.passport', \Stdnum\LV\Passport::class, 'LV0000000'],
            ['li.passport', \Stdnum\LI\Passport::class, 'R00536'],
            ['al.passport', \Stdnum\AL\Passport::class, 'XB0003311'],
            ['ba.passport', \Stdnum\BA\Passport::class, 'W0012345'],
            ['me.passport', \Stdnum\ME\Passport::class, 'A00123456'],
            ['by.passport', \Stdnum\BY\Passport::class, 'AA0000001'],
            ['ru.passport', \Stdnum\RU\Passport::class, '621234567'],
            ['tr.passport', \Stdnum\TR\Passport::class, 'U00123456'],
            ['ge.passport', \Stdnum\GE\Passport::class, '25AA12345'],
            ['ad.passport', \Stdnum\AD\Passport::class, 'PP0000001'],
            ['sm.passport', \Stdnum\SM\Passport::class, 'O100001'],
            ['am.passport', \Stdnum\AM\Passport::class, 'AA0200001'],
            ['in.passport', \Stdnum\IN\Passport::class, 'A0000001'],
            ['cn.passport', \Stdnum\CN\Passport::class, 'EA0000000'],
            ['mx.passport', \Stdnum\MX\Passport::class, 'G00000001'],
            ['kr.passport', \Stdnum\KR\Passport::class, 'M000A0000'],
            ['ph.passport', \Stdnum\PH\Passport::class, 'P0000001A'],
            ['pk.passport', \Stdnum\PK\Passport::class, 'AB0000001'],
            ['ar.passport', \Stdnum\AR\Passport::class, 'AAL000001'],
            ['vn.passport', \Stdnum\VN\Passport::class, 'P00000001'],
            ['co.passport', \Stdnum\CO\Passport::class, 'AV000001'],
            ['sg.passport', \Stdnum\SG\Passport::class, 'E0012345A'],
            ['nz.passport', \Stdnum\NZ\Passport::class, 'EA001234'],
            ['tw.passport', \Stdnum\TW\Passport::class, '300123456'],
            ['cl.passport', \Stdnum\CL\Passport::class, 'P00123456'],
            ['ir.passport', \Stdnum\IR\Passport::class, 'S00123456'],
            ['pe.passport', \Stdnum\PE\Passport::class, '000123456'],
            ['in.aadhaar', \Stdnum\IN\Aadhaar::class, '999941057058'],
            ['id.nik', \Stdnum\ID\Nik::class, '3276055708900001'],
            ['mx.curp', \Stdnum\MX\Curp::class, 'AAPR630321HDFLRC09'],
            ['pk.cnic', \Stdnum\PK\Cnic::class, '1234512345670'],
            ['kr.rrn', \Stdnum\KR\Rrn::class, '1406153001434'],
            ['za.idnr', \Stdnum\ZA\Idnr::class, '8001015009087'],
            ['my.nric', \Stdnum\MY\Nric::class, '000229000000'],
            ['hk.hkid', \Stdnum\HK\Hkid::class, 'D8993366'],
            ['id.npwp', \Stdnum\ID\Npwp::class, '123456789072000'],
            ['jp.individual_number', \Stdnum\JP\IndividualNumber::class, '123456789018'],
            ['ng.nin', \Stdnum\NG\Nin::class, '00000000001'],
            ['bd.nid', \Stdnum\BD\Nid::class, '0123405678901'],
            ['th.pin', \Stdnum\TH\Pin::class, '1100101245299'],
            ['vn.mst', \Stdnum\VN\Mst::class, '0100047516'],
            ['pe.ruc', \Stdnum\PE\Ruc::class, '20100066603'],
            ['pk.ntn', \Stdnum\PK\Ntn::class, '0123456'],
            ['co.nit', \Stdnum\CO\Nit::class, '860324218'],
            ['il.idnr', \Stdnum\IL\Idnr::class, '000000018'],
            ['lk.nic', \Stdnum\LK\Nic::class, '000010001V'],
            ['tw.natid', \Stdnum\TW\Natid::class, 'A100000001'],
            ['uy.cedula', \Stdnum\UY\Cedula::class, '10000008'],
            ['is.kennitala', \Stdnum\IS\Kennitala::class, '0209804299'],
            ['ke.pin', \Stdnum\KE\Pin::class, 'A123456789Z'],
            ['nz.ird', \Stdnum\NZ\Ird::class, '049091850'],
            ['ph.tin', \Stdnum\PH\Tin::class, '123456789'],
            ['za.tin', \Stdnum\ZA\Tin::class, '1802042844'],
            ['ng.tax_id', \Stdnum\NG\TaxId::class, '2511444152270'],
            ['cn.ric', \Stdnum\CN\Ric::class, '000000200002290002'],
            ['gb.nhs', \Stdnum\GB\Nhs::class, '9694116422'],
            ['tw.ui', \Stdnum\TW\Ui::class, 'A900000016'],
            ['de.svnr', \Stdnum\DE\Svnr::class, '13010180A009'],
            ['es.nss', \Stdnum\ES\Nss::class, '010000000099'],
            ['jp.corporate_number', \Stdnum\JP\CorporateNumber::class, '8700110005901'],
            ['de.steuernummer', \Stdnum\DE\Steuernummer::class, '2866081508156'],
            ['global.eic', \Stdnum\Global\Eic::class, '11XRWENET12345-2'],
            ['eu.excise', \Stdnum\EU\Excise::class, 'DK31175143300'],
            ['ae.emirates_id', \Stdnum\AE\EmiratesId::class, '784000000000000'],
            ['sa.national_id', \Stdnum\SA\NationalId::class, '1000000000'],
            ['eg.national_id', \Stdnum\EG\NationalId::class, '00000000000000'],
            ['sg.nric', \Stdnum\SG\Nric::class, 'S0000000Q'],
            ['sg.fin', \Stdnum\SG\Fin::class, 'G0000000Q'],
            ['br.nis', \Stdnum\BR\Nis::class, '00123456789'],
            ['in.tan', \Stdnum\IN\Tan::class, 'MUMN12345A'],
            ['global.vin', \Stdnum\Global\Vin::class, '1CPH423GA4G102745'],
            ['global.iccid', \Stdnum\Global\Iccid::class, '8947010000123456784'],
            ['global.imsi', \Stdnum\Global\Imsi::class, '001010123456789'],
            ['es.referencia_catastral', \Stdnum\ES\ReferenciaCatastral::class, '0000000AB0000Z0000WX'],
            ['global.eui48', \Stdnum\Global\Eui48::class, '00005E0053FF'],
            ['us.npi', \Stdnum\US\Npi::class, '1234567893'],
            ['pt.citizen_card', \Stdnum\PT\CitizenCard::class, '000000000ZZ4'],
            ['es.cups', \Stdnum\ES\Cups::class, 'ES0987543210987654ZF'],
            ['nz.bank_account', \Stdnum\NZ\BankAccount::class, '010902000683890000'],
            ['no.kontonummer', \Stdnum\NO\Kontonummer::class, '12341056789'],
            ['de.w_idnr', \Stdnum\DE\WIdNr::class, 'DE12345678900001'],
            ['nl.rsin', \Stdnum\NL\Rsin::class, '001212126'],
            ['tr.mersis', \Stdnum\TR\Mersis::class, '0123456789000007'],
            ['us.cage', \Stdnum\US\Cage::class, '0Q9Z0'],
            ['ng.rc', \Stdnum\NG\Rc::class, '0000049'],
            ['za.enterprise_registration_number', \Stdnum\ZA\EnterpriseRegistrationNumber::class, '200500001907'],
            ['global.sepa_creditor_identifier', \Stdnum\Global\SepaCreditorIdentifier::class, 'DE98X0Y09999999999'],
            ['global.eid', \Stdnum\Global\Eid::class, '89049032123451234512345678901235'],
            ['us.uei', \Stdnum\US\Uei::class, 'N9JAWEY8SJD5'],
            ['in.udyam', \Stdnum\IN\Udyam::class, 'UDYAMZZ010000042'],
            ['in.llpin', \Stdnum\IN\Llpin::class, 'ZZX0004'],
            ['ma.ice', \Stdnum\MA\Ice::class, '000000001000001'],
            ['ec.ruc', \Stdnum\EC\Ruc::class, '0090000000001'],
            ['uy.rut', \Stdnum\UY\Rut::class, '010000000010'],
            ['gh.organisational_tin', \Stdnum\GH\OrganisationalTin::class, 'V0200000000'],
            ['cz.bank_account', \Stdnum\CZ\BankAccount::class, '00001900001234570710'],
            ['es.ccc', \Stdnum\ES\Ccc::class, '00120345030000067890'],
            ['au.bsb', \Stdnum\AU\Bsb::class, '012345'],
            ['in.din', \Stdnum\IN\Din::class, '00000000'],
            ['us.ptin', \Stdnum\US\Ptin::class, 'P12345678'],
            ['in.epic', \Stdnum\IN\Epic::class, 'QZX0000007'],
            ['ph.pcn', \Stdnum\PH\Pcn::class, '0000000000000007'],
            ['co.nuip', \Stdnum\CO\Nuip::class, '2000000007'],
            ['et.fin', \Stdnum\ET\Fin::class, '000000000007'],
            ['in.cin', \Stdnum\IN\Cin::class, 'U01122GJ2022PTC134712'],
            ['hk.brn', \Stdnum\HK\Brn::class, 'C0012345'],
            ['nl.kvk', \Stdnum\NL\Kvk::class, '00001234'],
            ['ae.trn', \Stdnum\AE\Trn::class, '001234567890000'],
            ['de.leitweg_id', \Stdnum\DE\LeitwegId::class, '04011000-1234512345-06'],
            ['ru.ogrn', \Stdnum\RU\Ogrn::class, '1037700000030'],
            ['ar.cuit', \Stdnum\AR\Cuit::class, '30160000011'],
            ['tw.ubn', \Stdnum\TW\Ubn::class, '04595252'],
            ['cn.uscc', \Stdnum\CN\Uscc::class, '91350100M000100Y43'],
            ['sg.uen', \Stdnum\SG\Uen::class, 'T09LL0001B'],
            ['kr.brn', \Stdnum\KR\Brn::class, '1018100016'],
            ['tr.vkn', \Stdnum\TR\Vkn::class, '1230005284'],
            ['gh.passport', \Stdnum\GH\Passport::class, 'H0000042'],
            ['tz.passport', \Stdnum\TZ\Passport::class, 'TZZ000042'],
            ['ao.passport', \Stdnum\AO\Passport::class, 'N0000042'],
            ['tt.passport', \Stdnum\TT\Passport::class, 'TA000042'],
            ['uy.passport', \Stdnum\UY\Passport::class, 'D000042'],
            ['fj.passport', \Stdnum\FJ\Passport::class, '000042'],
            ['jm.passport', \Stdnum\JM\Passport::class, 'A0000042'],
            ['dz.passport', \Stdnum\DZ\Passport::class, '0000042'],
            ['lk.passport', \Stdnum\LK\Passport::class, 'N0000042'],
            ['af.passport', \Stdnum\AF\Passport::class, 'O0000042'],
            ['sn.passport', \Stdnum\SN\Passport::class, '000042'],
            ['tn.passport', \Stdnum\TN\Passport::class, 'Y000042'],
            ['zm.passport', \Stdnum\ZM\Passport::class, 'ZN000042'],
            ['do.passport', \Stdnum\DO\Passport::class, 'SC0000420'],
            ['ht.passport', \Stdnum\HT\Passport::class, 'PP0000042'],
            ['cu.passport', \Stdnum\CU\Passport::class, 'B000042'],
            ['ci.passport', \Stdnum\CI\Passport::class, '58CI00042'],
            ['bs.passport', \Stdnum\BS\Passport::class, 'ER0000042'],
            ['ve.passport', \Stdnum\VE\Passport::class, '000000042'],
            ['gt.passport', \Stdnum\GT\Passport::class, '000000042'],
            ['ag.passport', \Stdnum\AG\Passport::class, 'A000042'],
            ['lb.passport', \Stdnum\LB\Passport::class, 'RL0000042'],
            ['om.passport', \Stdnum\OM\Passport::class, '00000042'],
            ['ws.passport', \Stdnum\WS\Passport::class, 'T161042'],
            ['gy.passport', \Stdnum\GY\Passport::class, 'R0000042'],
            ['kh.passport', \Stdnum\KH\Passport::class, 'N0000042'],
            ['cr.passport', \Stdnum\CR\Passport::class, '102340056'],
            ['sv.passport', \Stdnum\SV\Passport::class, 'A00000042'],
            ['tj.passport', \Stdnum\TJ\Passport::class, '000000042'],
            ['bz.passport', \Stdnum\BZ\Passport::class, 'P0000042'],
            ['gd.passport', \Stdnum\GD\Passport::class, 'G0000047'],
            ['ye.passport', \Stdnum\YE\Passport::class, '00000042'],
            ['dm.passport', \Stdnum\DM\Passport::class, 'R0000042'],
            ['py.passport', \Stdnum\PY\Passport::class, 'A014682'],
            ['ec.passport', \Stdnum\EC\Passport::class, 'B1463001'],
            ['la.passport', \Stdnum\LA\Passport::class, 'P0000042'],
            ['qa.passport', \Stdnum\QA\Passport::class, '00012345'],
            ['my.passport', \Stdnum\MY\Passport::class, 'A00000001'],
            ['th.passport', \Stdnum\TH\Passport::class, 'AA0000001'],
            ['za.passport', \Stdnum\ZA\Passport::class, 'A00123456'],
            ['ng.passport', \Stdnum\NG\Passport::class, 'A00000001'],
            ['az.passport', \Stdnum\AZ\Passport::class, 'C00000001'],
            ['kz.passport', \Stdnum\KZ\Passport::class, 'N00000001'],
            ['uz.passport', \Stdnum\UZ\Passport::class, 'AA0000001'],
            ['md.passport', \Stdnum\MD\Passport::class, 'BP0000000'],
            ['ua.passport', \Stdnum\UA\Passport::class, 'GR000000'],
            ['rs.passport', \Stdnum\RS\Passport::class, '000123456'],
            ['no.passport', \Stdnum\NO\Passport::class, 'CCC002251'],
            ['ch.passport', \Stdnum\CH\Passport::class, 'X0000001'],
            ['ao.nif', \Stdnum\AO\Nif::class, '5000000427'],
            ['ba.vat', \Stdnum\BA\Vat::class, '100000000017'],
            ['bh.vat', \Stdnum\BH\Vat::class, '200000000710003'],
            ['bo.ci', \Stdnum\BO\Ci::class, '0000042-1B'],
            ['gt.cui', \Stdnum\GT\Cui::class, '0000042000099'],
            ['pe.ce', \Stdnum\PE\Ce::class, '000000042'],
            ['py.cedula', \Stdnum\PY\Cedula::class, '000042B'],
            ['rs.jmbg', \Stdnum\RS\Jmbg::class, '2902000704998'],
            ['tz.nin', \Stdnum\TZ\Nin::class, '00000000000000004217'],
            ['uy.nie', \Stdnum\UY\Nie::class, '900000427'],
            ['ba.jib', \Stdnum\BA\Jib::class, '4200000000017'],
            ['ba.jmbg', \Stdnum\BA\Jmbg::class, '2902000014998'],
            ['ca.bc_pst', \Stdnum\CA\BcPst::class, 'PST12345678'],
            ['ca.qst', \Stdnum\CA\Qst::class, '1234567890TQ0001'],
            ['ge.nid', \Stdnum\GE\Nid::class, '01001000042'],
            ['global.bitcoin', \Stdnum\Global\Bitcoin::class, 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4'],
            ['np.nid', \Stdnum\NP\Nid::class, '0000042007'],
            ['za.vat', \Stdnum\ZA\Vat::class, '4291163592'],
            ['be.eid', \Stdnum\BE\Eid::class, '595000004260'],
            ['ca.bc_phn', \Stdnum\CA\BcPhn::class, '9698658215'],
            ['es.cae', \Stdnum\ES\Cae::class, 'ES00001C1007Q'],
            ['eu.oss', \Stdnum\EU\Oss::class, 'IM0400000173'],
            ['fi.veronumero', \Stdnum\FI\Veronumero::class, '000000000017'],
            ['sn.ninea', \Stdnum\SN\Ninea::class, '000000007'],
            ['gn.nifp', \Stdnum\GN\Nifp::class, '000000422'],
            ['tn.mf', \Stdnum\TN\Mf::class, '0000042JAE042'],
            ['cr.dimex', \Stdnum\CR\Dimex::class, '10000000007'],
            ['li.peid', \Stdnum\LI\Peid::class, '000000000017'],
            ['cu.ni', \Stdnum\CU\Ni::class, '00133190001'],
            ['sm.coe', \Stdnum\SM\Coe::class, 'SM00042'],
            ['gb.upn', \Stdnum\GB\Upn::class, 'H801200001001'],
            ['global.meid', \Stdnum\Global\Meid::class, 'AF0123450ABCDE'],
            ['az.voen', \Stdnum\AZ\Voen::class, '0000000421'],
            ['ro.passport', \Stdnum\RO\Passport::class, '000123456'],
            ['br.passport', \Stdnum\BR\Passport::class, 'AA000000'],
            ['jp.passport', \Stdnum\JP\Passport::class, 'AA0000000'],
            ['fr.passport', \Stdnum\FR\Passport::class, '00AB00000'],
            ['it.passport', \Stdnum\IT\Passport::class, 'YA0000000'],
            ['nl.passport', \Stdnum\NL\Passport::class, 'NA0000000'],
            ['ie.passport', \Stdnum\IE\Passport::class, 'PA0000000'],
            ['pl.passport', \Stdnum\PL\Passport::class, 'AA0000000'],
            ['es.passport', \Stdnum\ES\Passport::class, 'AAA000000'],
            ['fi.passport', \Stdnum\FI\Passport::class, 'AA0000000'],
            ['lt.passport', \Stdnum\LT\Passport::class, '00123456'],
            ['cy.passport', \Stdnum\CY\Passport::class, 'L00000000'],
            ['pt.passport', \Stdnum\PT\Passport::class, 'AA000000'],
            ['be.passport', \Stdnum\BE\Passport::class, 'AA000000'],
            ['ee.passport', \Stdnum\EE\Passport::class, 'KG0000000'],
            ['se.passport', \Stdnum\SE\Passport::class, '00000000'],
            ['se.passport', \Stdnum\SE\Passport::class, 'XA0000001'],
            ['dk.passport', \Stdnum\DK\Passport::class, '000123456'],
            ['global.payment_card_pan', \Stdnum\Global\PaymentCardPan::class, '0000000000000000'],
        ] as [$id, $class, $raw]) {
            self::assertTrue(class_exists($class));
            $identifier = $class::parse($raw);
            $record = $this->record($id);
            foreach ([$raw, $identifier] as $input) {
                $record->identifier = $input;
                self::assertTrue($record->save());
                self::assertSame($raw, $record->getAttributes()['identifier']);
                $loaded = $record->fresh();
                self::assertSame($class, $loaded->identifier::class);
                self::assertSame($raw, $loaded->identifier->compact());
                self::assertSame($raw, $loaded->toArray()['identifier']);
            }
            $cast = new IdentifierCast($id);
            self::assertSame($raw, $cast->serialize($record, 'identifier', $identifier, []));
            self::assertNull($cast->set($record, 'identifier', null, []));
            self::assertNull($cast->get($record, 'identifier', null, []));
            self::assertNull($cast->serialize($record, 'identifier', null, []));
        }
    }

    public function testEoriCastRetainsPrefixZerosAndSelectedIdentity(): void
    {
        self::assertTrue(class_exists(\Stdnum\EU\Eori::class));
        $record = $this->record('eu.eori');
        foreach (['GB123456789000', 'XI123456789000', 'GB123456789000123'] as $raw) {
            $record->identifier = " \t".$raw."\r\n";
            self::assertTrue($record->save());
            self::assertSame($raw, $record->getAttributes()['identifier']);
            self::assertSame($raw, $record->fresh()->identifier->compact());
            self::assertSame(\Stdnum\EU\Eori::class, $record->fresh()->identifier::class);
        }
        try {
            $record->identifier = \Stdnum\EU\Vat::parse('DE135792460');
            self::fail('Customs selection must refuse a VAT object.');
        } catch (IdentifierCastException $error) {
            self::assertSame('wrong_identifier_type', $error->reason);
            self::assertNull($error->getPrevious());
        }
    }

    public function testGlnAndSsccCastsRetainTypedLeadingZeros(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Gln::class));
        self::assertTrue(class_exists(\Stdnum\Global\Sscc::class));
        foreach ([
            ['global.gln', \Stdnum\Global\Gln::class, '0000000000000', \Stdnum\Global\Gtin13::class, '0000000000000'],
            ['global.sscc', \Stdnum\Global\Sscc::class, '000000000000000000', \Stdnum\Global\Gln::class, '0000000000000'],
        ] as [$id, $class, $raw, $other, $otherRaw]) {
            $record = $this->record($id);
            $record->identifier = " \t".$raw."\r\n";
            self::assertTrue($record->save());
            self::assertSame($raw, $record->getAttributes()['identifier']);
            self::assertSame($raw, $record->fresh()->identifier->compact());
            self::assertSame($class, $record->fresh()->identifier::class);
            try {
                $record->identifier = $other::parse($otherRaw);
                self::fail('Explicit GS1 casts preserve the selected identifier identity.');
            } catch (IdentifierCastException $error) {
                self::assertSame('wrong_identifier_type', $error->reason);
                self::assertNull($error->getPrevious());
            }
        }
    }

    public function testDoiUnicodeSuffixAndZerosPersistAsCanonicalText(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Doi::class));
        $record = $this->record('global.doi');
        $record->identifier = 'https://doi.org/10.1000/%C3%84%2F0000';
        self::assertTrue($record->save());
        self::assertSame("10.1000/\u{00C4}/0000", $record->getAttributes()['identifier']);
        self::assertSame("10.1000/\u{00C4}/0000", $record->fresh()->identifier->compact());
        self::assertSame(\Stdnum\Global\Doi::class, $record->fresh()->identifier::class);
        try {
            $record->identifier = \Stdnum\Global\Orcid::parse('000000000000001X');
            self::fail('The selected DOI cast must reject another identifier object.');
        } catch (IdentifierCastException $error) {
            self::assertSame('wrong_identifier_type', $error->reason);
            self::assertNull($error->getPrevious());
        }
    }

    public function testIsanWorkAndVersionZerosPersistWithoutSelectedObjectCoercion(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isan::class));
        self::assertTrue(class_exists(\Stdnum\Global\Visan::class));
        foreach ([
            ['global.isan', \Stdnum\Global\Isan::class, '000000003A8D0000Z', 'ISAN 0000-0000-3A8D-0000-Z', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006'],
            ['global.visan', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006', 'ISAN 0000-0000-3A8D-0000-Z-0000-0000-6', \Stdnum\Global\Isan::class, '000000003A8D0000Z'],
        ] as [$id, $class, $raw, $printed, $other, $otherRaw]) {
            $record = $this->record($id);
            $record->identifier = $printed;
            self::assertTrue($record->save());
            self::assertSame($raw, $record->getAttributes()['identifier']);
            self::assertSame($raw, $record->fresh()->identifier->compact());
            self::assertSame($class, $record->fresh()->identifier::class);
            try {
                $record->identifier = $other::parse($otherRaw);
                self::fail('Work and version objects retain separate selected identities.');
            } catch (IdentifierCastException $error) {
                self::assertSame('wrong_identifier_type', $error->reason);
                self::assertNull($error->getPrevious());
            }
        }
    }

    public function testOrcidPublicIdentityZerosPersistAsTextWithoutIsniObjectCoercion(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Orcid::class));
        $record = $this->record('global.orcid');
        $record->identifier = 'https://orcid.org/0000-0000-0000-001X';
        self::assertTrue($record->save());
        self::assertSame('000000000000001X', $record->getAttributes()['identifier']);
        self::assertSame('000000000000001X', $record->fresh()->identifier->compact());
        self::assertSame(\Stdnum\Global\Orcid::class, $record->fresh()->identifier::class);
        try {
            $record->identifier = \Stdnum\Global\Isni::parse('000000000000001X');
            self::fail('ISNI and ORCID retain separate selected identities despite shared numeric arithmetic.');
        } catch (\Stdnum\Laravel\Casts\IdentifierCastException $error) {
            self::assertSame('wrong_identifier_type', $error->reason);
            self::assertNull($error->getPrevious());
        }
    }

    public function testIsniPublicIdentityZerosPersistAsTextWithoutRecordingObjectCoercion(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isni::class));
        $record = $this->record('global.isni');
        $record->identifier = 'ISNI 0000 0000 0000 001X';
        self::assertTrue($record->save());
        self::assertSame('000000000000001X', $record->getAttributes()['identifier']);
        self::assertSame('000000000000001X', $record->fresh()->identifier->compact());
        self::assertSame(\Stdnum\Global\Isni::class, $record->fresh()->identifier::class);
        try {
            $record->identifier = \Stdnum\Global\Isrc::parse('USX0A0000000');
            self::fail('Recording and public identity objects retain separate selected identities.');
        } catch (\Stdnum\Laravel\Casts\IdentifierCastException $error) {
            self::assertSame('wrong_identifier_type', $error->reason);
            self::assertNull($error->getPrevious());
        }
    }

    public function testIswcWorkNumberZerosPersistAsTextWithoutRecordingObjectCoercion(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Iswc::class));
        $record = $this->record('global.iswc');
        $record->identifier = 'ISWC T-034.524.680-1';
        self::assertTrue($record->save());
        self::assertSame('T0345246801', $record->getAttributes()['identifier']);
        self::assertSame('T0345246801', $record->fresh()->identifier->compact());
        self::assertSame(\Stdnum\Global\Iswc::class, $record->fresh()->identifier::class);
        try {
            $record->identifier = \Stdnum\Global\Isrc::parse('USX0A0000000');
            self::fail('Recording and musical work objects retain separate selected identities.');
        } catch (\Stdnum\Laravel\Casts\IdentifierCastException $error) {
            self::assertSame('wrong_identifier_type', $error->reason);
            self::assertNull($error->getPrevious());
        }
    }

    public function testIsrcDesignationZerosPersistAsTextWithoutIsinObjectCoercion(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isrc::class));
        $record = $this->record('global.isrc');
        $record->identifier = 'ISRC US-X0A-00-00000';
        self::assertTrue($record->save());
        self::assertSame('USX0A0000000', $record->getAttributes()['identifier']);
        self::assertSame('USX0A0000000', $record->fresh()->identifier->compact());
        self::assertSame(\Stdnum\Global\Isrc::class, $record->fresh()->identifier::class);
        try {
            $record->identifier = \Stdnum\Global\Isin::parse('DE0001234565');
            self::fail('An ISIN object cannot become a recording identifier through matching syntax.');
        } catch (\Stdnum\Laravel\Casts\IdentifierCastException $error) {
            self::assertSame('wrong_identifier_type', $error->reason);
            self::assertNull($error->getPrevious());
        }
    }

    public function testIsmnLegacyInputStoresCanonicalDigitsAndRefusesGtinObjects(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Ismn::class));
        $record = $this->record('global.ismn');
        $record->identifier = 'M000000001';
        self::assertTrue($record->save());
        self::assertSame('9790000000001', $record->getAttributes()['identifier']);
        self::assertSame('9790000000001', $record->fresh()->identifier->compact());
        self::assertSame(\Stdnum\Global\Ismn::class, $record->fresh()->identifier::class);
        try {
            $record->identifier = \Stdnum\Global\Gtin13::parse('9790000000001');
            self::fail('A GTIN object cannot become an ISMN by matching digits.');
        } catch (\Stdnum\Laravel\Casts\IdentifierCastException $error) {
            self::assertSame('wrong_identifier_type', $error->reason);
            self::assertNull($error->getPrevious());
        }
    }

    public function testGstHstPersistsFullAccountAndBothDigitComponents(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\GstHst::class));
        foreach (['012345678RT0001', '000000000RT0000', '123456789RT9999'] as $raw) {
            $record = $this->record('ca.gst_hst');
            $record->identifier = substr($raw, 0, 9).' rt '.substr($raw, 11);
            self::assertTrue($record->save());
            self::assertSame($raw, $this->app['db']->table('identifiers')->where('id', $record->id)->value('identifier'));
            $loaded = $record->fresh();
            self::assertInstanceOf(\Stdnum\CA\GstHst::class, $loaded->identifier);
            self::assertSame($raw, $loaded->identifier->compact());
            self::assertSame(15, strlen($loaded->identifier->compact()));
            self::assertSame(substr($raw, 0, 9), $loaded->identifier->toBusinessNumber()->value());
            self::assertFalse($loaded->isDirty('identifier'));
            foreach ([[\Stdnum\CA\BusinessNumber::parse('012345678'), 'wrong_identifier_type'], ['123456789RT000', 'invalid_length'], ['123456789RP0001', 'invalid_format']] as [$input, $reason]) {
                try {
                    $loaded->identifier = $input;
                    self::fail('A GST HST account must retain its selected full identity.');
                } catch (IdentifierCastException $error) {
                    self::assertSame('ca.gst_hst', $error->type);
                    self::assertSame($reason, $error->reason);
                    self::assertNull($error->getPrevious());
                    self::assertSame($raw, $loaded->getAttributes()['identifier']);
                }
            }
            $loaded->identifier = null;
            self::assertTrue($loaded->save());
            self::assertNull($loaded->fresh()->identifier);
        }
    }

    public function testBusinessNumberPersistsNineDigitTextWithoutAccountCoercion(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\BusinessNumber::class));
        foreach (['012345678', '000000000', '123456789', '999999999'] as $raw) {
            $record = $this->record('ca.business_number');
            $record->identifier = "\t".$raw.' ';
            self::assertTrue($record->save());
            self::assertSame($raw, $this->app['db']->table('identifiers')->where('id', $record->id)->value('identifier'));
            $loaded = $record->fresh();
            self::assertInstanceOf(\Stdnum\CA\BusinessNumber::class, $loaded->identifier);
            self::assertSame($raw, $loaded->identifier->compact());
            self::assertSame(9, strlen($loaded->identifier->compact()));
            foreach ([[\Stdnum\CA\Sin::parse('000000018'), 'wrong_identifier_type'], ['12345678', 'invalid_length'], ['123456789 RT 0001', 'invalid_format']] as [$input, $reason]) {
                try {
                    $loaded->identifier = $input;
                    self::fail('A BN must retain the selected nine-digit contract.');
                } catch (IdentifierCastException $error) {
                    self::assertSame('ca.business_number', $error->type);
                    self::assertSame($reason, $error->reason);
                    self::assertNull($error->getPrevious());
                    self::assertSame($raw, $loaded->getAttributes()['identifier']);
                }
            }
            $loaded->identifier = null;
            self::assertTrue($loaded->save());
            self::assertNull($loaded->fresh()->identifier);
        }
    }

    private Application $app;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app = identifierTestApp();
        $this->app['config']->set('database.default', 'sqlite');
        $this->app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true,
        ]);
        foreach (['identifiers' => true, 'required_identifiers' => false] as $name => $nullable) {
            $this->app['db']->connection()->getSchemaBuilder()->create($name, function (Blueprint $table) use ($nullable): void {
                $table->increments('id');
                $column = $table->string('identifier', 128);
                if ($nullable) {
                    $column->nullable();
                }
                $table->string('label')->default('fixture');
                $table->string('guarded_token')->default('protected');
            });
        }
    }

    protected function tearDown(): void
    {
        $this->app['db']->disconnect();
        Model::unsetConnectionResolver();
        Model::unsetEventDispatcher();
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

    private function record(string $id, string $table = 'identifiers'): IdentifierFixtureRecord
    {
        return (new IdentifierFixtureRecord())->setTable($table)->mergeCasts(['identifier' => IdentifierCast::class.':'.$id]);
    }

    public function testTfnPersistenceKeepsHistoricalWidthLeadingZerosAndExactSelectedType(): void
    {
        foreach ([['000 000 13', '00000013'], ['000 000 019', '000000019']] as [$input, $canonical]) {
            $record = $this->record('au.tfn');
            $record->identifier = $input;
            self::assertTrue($record->save());
            self::assertSame($canonical, $this->app['db']->table('identifiers')->where('id', $record->id)->value('identifier'));
            $loaded = $record->fresh();
            self::assertInstanceOf(\Stdnum\AU\Tfn::class, $loaded->identifier);
            self::assertSame($canonical, $loaded->identifier->compact());
            self::assertSame($canonical, $loaded->toArray()['identifier']);
            foreach ([\Stdnum\CA\Sin::parse('123456782'), \Stdnum\AU\Acn::parse('123456780')] as $wrong) {
                try {
                    $loaded->identifier = $wrong;
                    self::fail('A different selected type must be refused.');
                } catch (IdentifierCastException $error) {
                    self::assertSame('au.tfn', $error->type);
                    self::assertNull($error->getPrevious());
                }
            }
            $loaded->identifier = null;
            self::assertTrue($loaded->save());
            self::assertNull($loaded->fresh()->identifier);
        }
    }

    public function testCanadianFormatOnlyTaxNumbersPreserveLeadingZerosAndRefuseSiblingObjects(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\Itn::class));
        self::assertTrue(class_exists(\Stdnum\CA\Ttn::class));
        foreach ([['ca.itn', \Stdnum\CA\Itn::class, '080000000', 'ca.ttn', '010000000'], ['ca.ttn', \Stdnum\CA\Ttn::class, '010000000', 'ca.itn', '080000000']] as [$id, $class, $raw, $otherId, $otherRaw]) {
            $record = $this->record($id);
            $record->identifier = "\t".$raw.' ';
            self::assertTrue($record->save());
            self::assertSame($raw, $this->app['db']->table('identifiers')->where('id', $record->id)->value('identifier'));
            $loaded = $record->fresh();
            self::assertInstanceOf($class, $loaded->identifier);
            self::assertSame($raw, $loaded->identifier->compact());
            self::assertSame($raw, $loaded->toArray()['identifier']);
            $other = (new IdentifierCodec($otherId))->parse($otherRaw);
            foreach ([[$other, 'wrong_identifier_type'], ['020000000', 'invalid_component'], ['08000000', 'invalid_length'], ['08-0000000', 'invalid_format']] as [$input, $reason]) {
                try {
                    $loaded->identifier = $input;
                    self::fail('A mismatched tax number must be refused.');
                } catch (IdentifierCastException $error) {
                    self::assertSame($id, $error->type);
                    self::assertSame($reason, $error->reason);
                    self::assertNull($error->getPrevious());
                    self::assertSame($raw, $loaded->getAttributes()['identifier']);
                }
            }
            $loaded->identifier = null;
            self::assertTrue($loaded->save());
            self::assertNull($loaded->fresh()->identifier);
        }
    }

    #[DataProvider('identifiers')]
    public function testEveryRegisteredTypePersistsAsCanonicalTextAndRestoresExactClass(string $class, array $sample): void
    {
        $id = Registry::idFor($class);
        $model = $this->record($id);
        $model->fill(['identifier' => $sample['normalized'], 'label' => 'saved', 'guarded_token' => 'replacement']);
        self::assertSame('protected', $model->getAttribute('guarded_token') ?? 'protected');
        self::assertSame($sample['canonical'], $model->getAttributes()['identifier']);
        self::assertTrue($model->save());
        $stored = $this->app['db']->table('identifiers')->where('id', $model->id)->first();
        self::assertIsString($stored->identifier);
        self::assertSame($sample['canonical'], $stored->identifier);
        self::assertSame('protected', $stored->guarded_token);
        self::assertSame('text', $this->app['db']->selectOne('SELECT typeof(identifier) AS value FROM identifiers WHERE id = ?', [$model->id])->value);

        $loaded = $model->newQuery()->findOrFail($model->id);
        self::assertSame($class, $loaded->identifier::class);
        self::assertSame($sample['canonical'], $loaded->identifier->compact());
        self::assertNotSame($loaded->identifier, $loaded->identifier, 'Object caching must remain disabled.');
        self::assertFalse($loaded->isDirty());

        foreach ([$sample['valid'], $sample['normalized'], (new IdentifierCodec($id, now: IdentifierSamples::now()))->parse($sample['valid'])] as $equivalent) {
            $loaded->identifier = $equivalent;
            self::assertFalse($loaded->isDirty('identifier'));
        }
        self::assertTrue($loaded->save());
        self::assertSame($sample['canonical'], $loaded->fresh()->identifier->compact());

        $wrongClass = $class === \Stdnum\RO\Cnp\Cnp::class ? \Stdnum\PL\Pesel\Pesel::class : \Stdnum\RO\Cnp\Cnp::class;
        $wrong = (new IdentifierCodec($wrongClass))->parse(IdentifierSamples::all()[$wrongClass]['valid']);
        foreach ([$sample['invalid'], '', ' ', 1, 1.5, false, [], new stdClass(), $wrong] as $invalid) {
            try {
                $loaded->identifier = $invalid;
                self::fail('Invalid assignments must fail safely.');
            } catch (IdentifierCastException $error) {
                self::assertSame($id, $error->type);
                self::assertSame('write', $error->direction);
                self::assertNull($error->getPrevious());
                self::assertSame($sample['canonical'], $loaded->getAttributes()['identifier']);
            }
        }
        $loaded->identifier = null;
        self::assertTrue($loaded->isDirty('identifier'));
        self::assertTrue($loaded->save());
        self::assertNull($loaded->fresh()->identifier);
        self::assertNull($this->app['db']->table('identifiers')->where('id', $loaded->id)->value('identifier'));

        $required = $this->record($id, 'required_identifiers');
        $required->identifier = $sample['valid'];
        self::assertTrue($required->save());
        $required->identifier = null;
        try {
            $required->save();
            self::fail('The database must enforce NOT NULL.');
        } catch (QueryException) {
            self::assertSame($sample['canonical'], $this->app['db']->table('required_identifiers')->where('id', $required->id)->value('identifier'));
        }

        $legacyId = $this->app['db']->table('identifiers')->insertGetId(['identifier' => $sample['normalized']]);
        $legacy = $model->newQuery()->findOrFail($legacyId);
        $connection = $this->app['db']->connection();
        $connection->flushQueryLog();
        $connection->enableQueryLog();
        self::assertSame($sample['canonical'], $legacy->identifier->compact());
        self::assertSame($sample['normalized'], $legacy->getAttributes()['identifier']);
        self::assertFalse($legacy->isDirty());
        self::assertTrue($legacy->save());
        self::assertSame([], $connection->getQueryLog(), 'Reading and saving without assignment must not update legacy storage.');
        $connection->disableQueryLog();
        self::assertSame($sample['normalized'], $this->app['db']->table('identifiers')->where('id', $legacyId)->value('identifier'));
        $legacy->identifier = $sample['normalized'];
        self::assertSame($sample['canonical'], $legacy->getAttributes()['identifier']);
        self::assertSame($sample['canonical'] !== $sample['normalized'], $legacy->isDirty('identifier'));
        self::assertTrue($legacy->save());

        // Query-builder updates bypass the cast. The next model read detects corrupt storage.
        $this->app['db']->table('identifiers')->where('id', $legacyId)->update(['identifier' => $sample['invalid']]);
        $corrupt = $model->newQuery()->findOrFail($legacyId);
        try {
            $corrupt->identifier;
            self::fail('Invalid stored text must not silently become null or raw text.');
        } catch (IdentifierCastException $error) {
            self::assertSame($id, $error->type);
            self::assertSame('read', $error->direction);
            self::assertNull($error->getPrevious());
            self::assertStringNotContainsString($sample['invalid'], $error->getMessage());
        }
        self::assertSame($sample['invalid'], $corrupt->getAttributes()['identifier']);
    }

    public function testMatchingDigitsDoNotEraseAcNandArbnRegisterIdentity(): void
    {
        foreach ([[\Stdnum\AU\Acn::class, \Stdnum\AU\Arbn::class], [\Stdnum\AU\Arbn::class, \Stdnum\AU\Acn::class]] as [$selected, $other]) {
            $record = $this->record(Registry::idFor($selected));
            $record->identifier = $selected::parse('010000003');
            self::assertSame('010000003', $record->getAttributes()['identifier']);
            self::assertSame($selected, $record->identifier::class);
            try {
                $record->identifier = $other::parse('010000003');
                self::fail('Matching digits must not erase the registered object type.');
            } catch (IdentifierCastException $error) {
                self::assertSame(Registry::idFor($selected), $error->type);
                self::assertSame('010000003', $record->getAttributes()['identifier']);
            }
        }
    }

    public function testPopulationAndLeadingZeroExceptionalValues(): void
    {
        $classes = array_column(Registry::all(), 'class');
        $fixtures = array_keys(IdentifierSamples::all());
        sort($classes);
        sort($fixtures);
        self::assertSame(array_column(Registry::all(), 'id'), array_keys(self::identifiers()));
        self::assertSame($classes, $fixtures);
        foreach (IdentifierSamples::exceptional() as $sample) {
            if ($sample['options'] !== []) {
                continue; // Persistence uses the native default policy, never mutable per-column options.
            }
            $record = $this->record(Registry::idFor($sample['class']));
            $record->identifier = $sample['value'];
            self::assertTrue($record->save());
            self::assertSame($sample['canonical'], $record->fresh()->identifier->compact());
            self::assertSame($sample['canonical'], $this->app['db']->table('identifiers')->where('id', $record->id)->value('identifier'));
        }
    }

    public function testChangedCanonicalValueAndInterleavedCastSelectors(): void
    {
        $first = $this->record('ro.vat');
        $first->identifier = '11111110';
        self::assertTrue($first->save());
        $second = $this->record('eu.vat');
        $second->identifier = 'DE135792460';
        self::assertTrue($second->save());
        $first->identifier = 'RO 135 481 468';
        self::assertTrue($first->isDirty('identifier'));
        self::assertTrue($first->save());
        self::assertSame(\Stdnum\RO\Vat::class, $first->fresh()->identifier::class);
        self::assertSame('135481468', $first->fresh()->identifier->compact());
        self::assertSame(\Stdnum\EU\Vat::class, $second->fresh()->identifier::class);
        self::assertSame('DE135792460', $second->fresh()->identifier->compact());
        $first->newQuery()->whereKey($first->id)->update(['identifier' => 'RO 111 111 10']);
        self::assertSame('RO 111 111 10', $this->app['db']->table('identifiers')->where('id', $first->id)->value('identifier'));
        self::assertSame('11111110', $first->fresh()->identifier->compact());
    }

    public function testSerializationAndApplicationMassAssignmentPoliciesRemainExplicit(): void
    {
        $record = $this->record('ro.cnp');
        $record->identifier = IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid'];
        self::assertTrue($record->save());
        $serialized = $record->fresh()->toArray();
        self::assertSame($record->identifier->compact(), $serialized['identifier']);
        self::assertEqualsCanonicalizing(['id', 'identifier', 'label', 'guarded_token'], array_keys($serialized));
        self::assertSame($serialized, json_decode($record->fresh()->toJson(), true, flags: JSON_THROW_ON_ERROR));
        self::assertArrayNotHasKey('identifier', $record->fresh()->makeHidden('identifier')->toArray());
        self::assertSame(['label' => 'fixture'], $record->fresh()->setVisible(['label'])->toArray());

        Model::preventSilentlyDiscardingAttributes();
        try {
            $guarded = $this->record('ro.cnp');
            $this->expectException(\Illuminate\Database\Eloquent\MassAssignmentException::class);
            $guarded->fill(['identifier' => null, 'guarded_token' => 'replacement']);
        } finally {
            Model::preventSilentlyDiscardingAttributes(false);
        }
    }

    public function testCallbacksRejectWrongStoredTypesAndProtectTheirTraceArguments(): void
    {
        $before = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '0');
        try {
            $cast = new IdentifierCast('ro.cnp');
            self::assertTrue($cast->withoutObjectCaching);
            $record = $this->record('ro.cnp');
            $sensitive = '1850327414660';
            foreach (['get' => 'read', 'set' => 'write', 'serialize' => 'serialize'] as $method => $direction) {
                try {
                    $cast->$method($record, 'identifier', $sensitive, ['identifier' => $sensitive]);
                    self::fail('Invalid input must fail.');
                } catch (IdentifierCastException $error) {
                    self::assertSame($direction, $error->direction);
                    self::assertNull($error->getPrevious());
                    self::assertFalse(property_exists($error, 'value'));
                    self::assertStringNotContainsString($sensitive, $error->getMessage());
                    $seen = 0;
                    foreach ($error->getTrace() as $frame) {
                        if (($frame['class'] ?? null) !== IdentifierCast::class) {
                            continue;
                        }
                        ++$seen;
                        foreach ($frame['args'] as $argument) {
                            self::assertTrue($argument instanceof SensitiveParameterValue || in_array($argument, ['read', 'write', 'serialize'], true));
                        }
                    }
                    self::assertGreaterThan(0, $seen);
                }
            }
            foreach ([1, false, [], new stdClass(), (new IdentifierCodec('ro.cnp'))->parse('1850327414665')] as $wrong) {
                try {
                    $cast->get($record, 'identifier', $wrong, []);
                    self::fail('Stored values must be strings.');
                } catch (IdentifierCastException $error) {
                    self::assertSame('invalid_type', $error->reason);
                }
            }
            self::assertNull($cast->get($record, 'identifier', null, []));
            self::assertNull($cast->set($record, 'identifier', null, []));
            self::assertNull($cast->serialize($record, 'identifier', null, []));
            $sameDigits = (new IdentifierCodec('sk.rc'))->parse('7103194175');
            try {
                (new IdentifierCast('cz.rc'))->set($record, 'identifier', $sameDigits, []);
                self::fail('Identical text does not make a different registered object compatible.');
            } catch (IdentifierCastException $error) {
                self::assertSame('wrong_identifier_type', $error->reason);
            }
            $artificial = (new IdentifierCodec('fi.hetu', options: ['allowArtificial' => true]))->parse('131052-900W');
            try {
                (new IdentifierCast('fi.hetu'))->set($record, 'identifier', $artificial, []);
                self::fail('A persistence type must retain the native default parser policy.');
            } catch (IdentifierCastException $error) {
                self::assertSame('write', $error->direction);
            }
        } finally {
            ini_set('zend.exception_ignore_args', $before);
        }
    }

    public function testUnregisteredSelectorRemainsConfigurationError(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new IdentifierCast('unregistered.identifier');
    }
}
