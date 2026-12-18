<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Integration\SymfonyApplication;

use PHPUnit\Framework\TestCase;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Symfony\Form\Type\IdentifierType;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;
use Symfony\Component\Validator\Constraints\NotBlank;

final class FormApplicationSuite extends TestCase
{
    public function testZeroThroughRealConstraintAndRawSeparatedEditableForms(): void
    {
        $value = \Stdnum\NO\Vat::parse('NO 000 000 019 MVA (VAT)');
        self::assertSame('000000019MVA', $value->compact());
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new \Stdnum\Symfony\Validator\Identifier(type: 'no.vat');
            self::assertCount(0, $validator->validate('NO 000 000 019 MVA (VAT)', $constraint));
            self::assertCount(0, $validator->validate($value, $constraint));
            self::assertCount(1, $validator->validate('000000019', $constraint));
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach ([[\Stdnum\NO\VatFormat::Raw, '000000019MVA'], [\Stdnum\NO\VatFormat::Separated, '000 000 019 MVA']] as [$format, $display]) {
                $options = ['identifier_type' => 'no.vat', 'identifier_format' => $format, 'required' => false];
                $model = $factory->create(IdentifierType::class, $value, $options);
                self::assertSame($display, $model->createView()->vars['value']);
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit('NO 000 000 019 MVA (VAT)');
                self::assertTrue($form->isSynchronized());
                self::assertTrue($form->isValid());
                self::assertSame(\Stdnum\NO\Vat::class, $form->getData()::class);
                self::assertSame('000000019MVA', $form->getData()->compact());
                self::assertSame($display, $form->createView()->vars['value']);
                $roundtrip = $factory->create(IdentifierType::class, null, $options);
                $roundtrip->submit($display);
                self::assertTrue($roundtrip->isValid());
                self::assertSame('000000019MVA', $roundtrip->getData()->compact());
                $empty = $factory->create(IdentifierType::class, null, $options);
                $empty->submit('');
                self::assertTrue($empty->isValid());
                self::assertNull($empty->getData());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testSchemeSpecificFormsRoundTripAndRejectMaskedEditing(): void
    {
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach ([
                ['ca.passport', \Stdnum\CA\PassportFormat::Raw, \Stdnum\CA\PassportFormat::Masked, 'A000000BC'],
                ['de.passport', \Stdnum\DE\PassportFormat::Raw, \Stdnum\DE\PassportFormat::Masked, 'C01X0006H'],
                ['au.passport', \Stdnum\AU\PassportFormat::Raw, \Stdnum\AU\PassportFormat::Masked, 'PA1234567'],
                ['ro.passport', \Stdnum\RO\PassportFormat::Raw, \Stdnum\RO\PassportFormat::Masked, '000123456'],
                ['br.passport', \Stdnum\BR\PassportFormat::Raw, \Stdnum\BR\PassportFormat::Masked, 'AA000000'],
                ['jp.passport', \Stdnum\JP\PassportFormat::Raw, \Stdnum\JP\PassportFormat::Masked, 'AA0000000'],
                ['fr.passport', \Stdnum\FR\PassportFormat::Raw, \Stdnum\FR\PassportFormat::Masked, '00AB00000'],
                ['it.passport', \Stdnum\IT\PassportFormat::Raw, \Stdnum\IT\PassportFormat::Masked, 'YA0000000'],
                ['nl.passport', \Stdnum\NL\PassportFormat::Raw, \Stdnum\NL\PassportFormat::Masked, 'NA0000000'],
                ['ie.passport', \Stdnum\IE\PassportFormat::Raw, \Stdnum\IE\PassportFormat::Masked, 'PA0000000'],
                ['pl.passport', \Stdnum\PL\PassportFormat::Raw, \Stdnum\PL\PassportFormat::Masked, 'AA0000000'],
                ['es.passport', \Stdnum\ES\PassportFormat::Raw, \Stdnum\ES\PassportFormat::Masked, 'AAA000000'],
                ['fi.passport', \Stdnum\FI\PassportFormat::Raw, \Stdnum\FI\PassportFormat::Masked, 'AA0000000'],
                ['pt.passport', \Stdnum\PT\PassportFormat::Raw, \Stdnum\PT\PassportFormat::Masked, 'AA000000'],
                ['be.passport', \Stdnum\BE\PassportFormat::Raw, \Stdnum\BE\PassportFormat::Masked, 'AA000000'],
                ['ee.passport', \Stdnum\EE\PassportFormat::Raw, \Stdnum\EE\PassportFormat::Masked, 'KG0000000'],
                ['se.passport', \Stdnum\SE\PassportFormat::Raw, \Stdnum\SE\PassportFormat::Masked, '00000000'],
                ['se.passport', \Stdnum\SE\PassportFormat::Raw, \Stdnum\SE\PassportFormat::Masked, 'XA0000001'],
                ['dk.passport', \Stdnum\DK\PassportFormat::Raw, \Stdnum\DK\PassportFormat::Masked, '000123456'],
                ['gr.passport', \Stdnum\GR\PassportFormat::Raw, \Stdnum\GR\PassportFormat::Masked, 'AA0000000'],
                ['at.passport', \Stdnum\AT\PassportFormat::Raw, \Stdnum\AT\PassportFormat::Masked, 'A0000000'],
                ['at.passport', \Stdnum\AT\PassportFormat::Raw, \Stdnum\AT\PassportFormat::Masked, 'A00000000'],
                ['at.passport', \Stdnum\AT\PassportFormat::Raw, \Stdnum\AT\PassportFormat::Masked, 'AP0000000'],
                ['hu.passport', \Stdnum\HU\PassportFormat::Raw, \Stdnum\HU\PassportFormat::Masked, 'AA0000000'],
                ['hu.passport', \Stdnum\HU\PassportFormat::Raw, \Stdnum\HU\PassportFormat::Masked, 'AA000000'],
                ['lu.passport', \Stdnum\LU\PassportFormat::Raw, \Stdnum\LU\PassportFormat::Masked, 'A00000'],
                ['lu.passport', \Stdnum\LU\PassportFormat::Raw, \Stdnum\LU\PassportFormat::Masked, '0000000'],
                ['si.passport', \Stdnum\SI\PassportFormat::Raw, \Stdnum\SI\PassportFormat::Masked, 'PB0000000'],
                ['si.passport', \Stdnum\SI\PassportFormat::Raw, \Stdnum\SI\PassportFormat::Masked, 'PL0000000'],
                ['bg.passport', \Stdnum\BG\PassportFormat::Raw, \Stdnum\BG\PassportFormat::Masked, '000123456'],
                ['hr.passport', \Stdnum\HR\PassportFormat::Raw, \Stdnum\HR\PassportFormat::Masked, '007007007'],
                ['cz.passport', \Stdnum\CZ\PassportFormat::Raw, \Stdnum\CZ\PassportFormat::Masked, '0012345'],
                ['cz.passport', \Stdnum\CZ\PassportFormat::Raw, \Stdnum\CZ\PassportFormat::Masked, '10000000'],
                ['sk.passport', \Stdnum\SK\PassportFormat::Raw, \Stdnum\SK\PassportFormat::Masked, 'B0000000'],
                ['lv.passport', \Stdnum\LV\PassportFormat::Raw, \Stdnum\LV\PassportFormat::Masked, 'LV0000000'],
                ['li.passport', \Stdnum\LI\PassportFormat::Raw, \Stdnum\LI\PassportFormat::Masked, 'R00536'],
                ['al.passport', \Stdnum\AL\PassportFormat::Raw, \Stdnum\AL\PassportFormat::Masked, 'XB0003311'],
                ['ba.passport', \Stdnum\BA\PassportFormat::Raw, \Stdnum\BA\PassportFormat::Masked, 'W0012345'],
                ['me.passport', \Stdnum\ME\PassportFormat::Raw, \Stdnum\ME\PassportFormat::Masked, 'A00123456'],
                ['by.passport', \Stdnum\BY\PassportFormat::Raw, \Stdnum\BY\PassportFormat::Masked, 'AA0000001'],
                ['ru.passport', \Stdnum\RU\PassportFormat::Raw, \Stdnum\RU\PassportFormat::Masked, '621234567'],
                ['tr.passport', \Stdnum\TR\PassportFormat::Raw, \Stdnum\TR\PassportFormat::Masked, 'U00123456'],
                ['ge.passport', \Stdnum\GE\PassportFormat::Raw, \Stdnum\GE\PassportFormat::Masked, '25AA12345'],
                ['ad.passport', \Stdnum\AD\PassportFormat::Raw, \Stdnum\AD\PassportFormat::Masked, 'PP0000001'],
                ['sm.passport', \Stdnum\SM\PassportFormat::Raw, \Stdnum\SM\PassportFormat::Masked, 'O100001'],
                ['am.passport', \Stdnum\AM\PassportFormat::Raw, \Stdnum\AM\PassportFormat::Masked, 'AA0200001'],
                ['in.passport', \Stdnum\IN\PassportFormat::Raw, \Stdnum\IN\PassportFormat::Masked, 'A0000001'],
                ['cn.passport', \Stdnum\CN\PassportFormat::Raw, \Stdnum\CN\PassportFormat::Masked, 'EA0000000'],
                ['mx.passport', \Stdnum\MX\PassportFormat::Raw, \Stdnum\MX\PassportFormat::Masked, 'G00000001'],
                ['kr.passport', \Stdnum\KR\PassportFormat::Raw, \Stdnum\KR\PassportFormat::Masked, 'M000A0000'],
                ['ph.passport', \Stdnum\PH\PassportFormat::Raw, \Stdnum\PH\PassportFormat::Masked, 'P0000001A'],
                ['pk.passport', \Stdnum\PK\PassportFormat::Raw, \Stdnum\PK\PassportFormat::Masked, 'AB0000001'],
                ['ar.passport', \Stdnum\AR\PassportFormat::Raw, \Stdnum\AR\PassportFormat::Masked, 'AAL000001'],
                ['vn.passport', \Stdnum\VN\PassportFormat::Raw, \Stdnum\VN\PassportFormat::Masked, 'P00000001'],
                ['co.passport', \Stdnum\CO\PassportFormat::Raw, \Stdnum\CO\PassportFormat::Masked, 'AV000001'],
                ['sg.passport', \Stdnum\SG\PassportFormat::Raw, \Stdnum\SG\PassportFormat::Masked, 'E0012345A'],
                ['nz.passport', \Stdnum\NZ\PassportFormat::Raw, \Stdnum\NZ\PassportFormat::Masked, 'EA001234'],
                ['tw.passport', \Stdnum\TW\PassportFormat::Raw, \Stdnum\TW\PassportFormat::Masked, '300123456'],
                ['cl.passport', \Stdnum\CL\PassportFormat::Raw, \Stdnum\CL\PassportFormat::Masked, 'P00123456'],
                ['ir.passport', \Stdnum\IR\PassportFormat::Raw, \Stdnum\IR\PassportFormat::Masked, 'S00123456'],
                ['pe.passport', \Stdnum\PE\PassportFormat::Raw, \Stdnum\PE\PassportFormat::Masked, '000123456'],
                ['in.aadhaar', \Stdnum\IN\AadhaarFormat::Raw, \Stdnum\IN\AadhaarFormat::Masked, '999941057058'],
                ['id.nik', \Stdnum\ID\NikFormat::Raw, \Stdnum\ID\NikFormat::Masked, '3276055708900001'],
                ['mx.curp', \Stdnum\MX\CurpFormat::Raw, \Stdnum\MX\CurpFormat::Masked, 'AAPR630321HDFLRC09'],
                ['pk.cnic', \Stdnum\PK\CnicFormat::Raw, \Stdnum\PK\CnicFormat::Masked, '1234512345670'],
                ['kr.rrn', \Stdnum\KR\RrnFormat::Raw, \Stdnum\KR\RrnFormat::Masked, '1406153001434'],
                ['za.idnr', \Stdnum\ZA\IdnrFormat::Raw, \Stdnum\ZA\IdnrFormat::Masked, '8001015009087'],
                ['my.nric', \Stdnum\MY\NricFormat::Raw, \Stdnum\MY\NricFormat::Masked, '000229000000'],
                ['hk.hkid', \Stdnum\HK\HkidFormat::Raw, \Stdnum\HK\HkidFormat::Masked, 'D8993366'],
                ['id.npwp', \Stdnum\ID\NpwpFormat::Raw, \Stdnum\ID\NpwpFormat::Masked, '123456789072000'],
                ['jp.individual_number', \Stdnum\JP\IndividualNumberFormat::Raw, \Stdnum\JP\IndividualNumberFormat::Masked, '123456789018'],
                ['ng.nin', \Stdnum\NG\NinFormat::Raw, \Stdnum\NG\NinFormat::Masked, '00000000001'],
                ['bd.nid', \Stdnum\BD\NidFormat::Raw, \Stdnum\BD\NidFormat::Masked, '0123405678901'],
                ['th.pin', \Stdnum\TH\PinFormat::Raw, \Stdnum\TH\PinFormat::Masked, '1100101245299'],
                ['vn.mst', \Stdnum\VN\MstFormat::Raw, \Stdnum\VN\MstFormat::Masked, '0100047516'],
                ['pe.ruc', \Stdnum\PE\RucFormat::Raw, \Stdnum\PE\RucFormat::Masked, '20100066603'],
                ['pk.ntn', \Stdnum\PK\NtnFormat::Raw, \Stdnum\PK\NtnFormat::Masked, '0123456'],
                ['co.nit', \Stdnum\CO\NitFormat::Raw, \Stdnum\CO\NitFormat::Masked, '860324218'],
                ['il.idnr', \Stdnum\IL\IdnrFormat::Raw, \Stdnum\IL\IdnrFormat::Masked, '000000018'],
                ['lk.nic', \Stdnum\LK\NicFormat::Raw, \Stdnum\LK\NicFormat::Masked, '000010001V'],
                ['tw.natid', \Stdnum\TW\NatidFormat::Raw, \Stdnum\TW\NatidFormat::Masked, 'A100000001'],
                ['uy.cedula', \Stdnum\UY\CedulaFormat::Raw, \Stdnum\UY\CedulaFormat::Masked, '10000008'],
                ['is.kennitala', \Stdnum\IS\KennitalaFormat::Raw, \Stdnum\IS\KennitalaFormat::Masked, '0209804299'],
                ['ke.pin', \Stdnum\KE\PinFormat::Raw, \Stdnum\KE\PinFormat::Masked, 'A123456789Z'],
                ['nz.ird', \Stdnum\NZ\IrdFormat::Raw, \Stdnum\NZ\IrdFormat::Masked, '049091850'],
                ['ph.tin', \Stdnum\PH\TinFormat::Raw, \Stdnum\PH\TinFormat::Masked, '123456789'],
                ['za.tin', \Stdnum\ZA\TinFormat::Raw, \Stdnum\ZA\TinFormat::Masked, '1802042844'],
                ['ng.tax_id', \Stdnum\NG\TaxIdFormat::Raw, \Stdnum\NG\TaxIdFormat::Masked, '2511444152270'],
                ['cn.ric', \Stdnum\CN\RicFormat::Raw, \Stdnum\CN\RicFormat::Masked, '000000200002290002'],
                ['gb.nhs', \Stdnum\GB\NhsFormat::Raw, \Stdnum\GB\NhsFormat::Masked, '9694116422'],
                ['tw.ui', \Stdnum\TW\UiFormat::Raw, \Stdnum\TW\UiFormat::Masked, 'A900000016'],
                ['de.svnr', \Stdnum\DE\SvnrFormat::Raw, \Stdnum\DE\SvnrFormat::Masked, '13010180A009'],
                ['es.nss', \Stdnum\ES\NssFormat::Raw, \Stdnum\ES\NssFormat::Masked, '010000000099'],
                ['jp.corporate_number', \Stdnum\JP\CorporateNumberFormat::Raw, \Stdnum\JP\CorporateNumberFormat::Masked, '8700110005901'],
                ['de.steuernummer', \Stdnum\DE\SteuernummerFormat::Raw, \Stdnum\DE\SteuernummerFormat::Masked, '2866081508156'],
                ['global.eic', \Stdnum\Global\EicFormat::Raw, \Stdnum\Global\EicFormat::Masked, '11XRWENET12345-2'],
                ['eu.excise', \Stdnum\EU\ExciseFormat::Raw, \Stdnum\EU\ExciseFormat::Masked, 'DK31175143300'],
                ['ae.emirates_id', \Stdnum\AE\EmiratesIdFormat::Raw, \Stdnum\AE\EmiratesIdFormat::Masked, '784000000000000'],
                ['sa.national_id', \Stdnum\SA\NationalIdFormat::Raw, \Stdnum\SA\NationalIdFormat::Masked, '1000000000'],
                ['eg.national_id', \Stdnum\EG\NationalIdFormat::Raw, \Stdnum\EG\NationalIdFormat::Masked, '00000000000000'],
                ['sg.nric', \Stdnum\SG\NricFormat::Raw, \Stdnum\SG\NricFormat::Masked, 'S0000000Q'],
                ['sg.fin', \Stdnum\SG\FinFormat::Raw, \Stdnum\SG\FinFormat::Masked, 'G0000000Q'],
                ['br.nis', \Stdnum\BR\NisFormat::Raw, \Stdnum\BR\NisFormat::Masked, '00123456789'],
                ['in.tan', \Stdnum\IN\TanFormat::Raw, \Stdnum\IN\TanFormat::Masked, 'MUMN12345A'],
                ['global.vin', \Stdnum\Global\VinFormat::Raw, \Stdnum\Global\VinFormat::Masked, '1CPH423GA4G102745'],
                ['global.iccid', \Stdnum\Global\IccidFormat::Raw, \Stdnum\Global\IccidFormat::Masked, '8947010000123456784'],
                ['global.imsi', \Stdnum\Global\ImsiFormat::Raw, \Stdnum\Global\ImsiFormat::Masked, '001010123456789'],
                ['es.referencia_catastral', \Stdnum\ES\ReferenciaCatastralFormat::Raw, \Stdnum\ES\ReferenciaCatastralFormat::Masked, '0000000AB0000Z0000WX'],
                ['global.eui48', \Stdnum\Global\Eui48Format::Raw, \Stdnum\Global\Eui48Format::Masked, '00005E0053FF'],
                ['us.npi', \Stdnum\US\NpiFormat::Raw, \Stdnum\US\NpiFormat::Masked, '1234567893'],
                ['pt.citizen_card', \Stdnum\PT\CitizenCardFormat::Raw, \Stdnum\PT\CitizenCardFormat::Masked, '000000000ZZ4'],
                ['es.cups', \Stdnum\ES\CupsFormat::Raw, \Stdnum\ES\CupsFormat::Masked, 'ES0987543210987654ZF'],
                ['nz.bank_account', \Stdnum\NZ\BankAccountFormat::Raw, \Stdnum\NZ\BankAccountFormat::Masked, '010902000683890000'],
                ['no.kontonummer', \Stdnum\NO\KontonummerFormat::Raw, \Stdnum\NO\KontonummerFormat::Masked, '12341056789'],
                ['ro.onrc', \Stdnum\RO\OnrcFormat::Raw, \Stdnum\RO\OnrcFormat::Masked, 'J01/00019/91'],
                ['tr.tckimlik', \Stdnum\TR\TcKimlikFormat::Raw, \Stdnum\TR\TcKimlikFormat::Masked, '82345678902'],
                ['ru.inn', \Stdnum\RU\InnFormat::Raw, \Stdnum\RU\InnFormat::Masked, '0123456788'],
                ['ua.edrpou', \Stdnum\UA\EdrpouFormat::Raw, \Stdnum\UA\EdrpouFormat::Masked, '12345678'],
                ['ua.rntrc', \Stdnum\UA\RntrcFormat::Raw, \Stdnum\UA\RntrcFormat::Masked, '1234567890'],
                ['ar.dni', \Stdnum\AR\DniFormat::Raw, \Stdnum\AR\DniFormat::Masked, 'F1000007'],
                ['cl.rut', \Stdnum\CL\RutFormat::Raw, \Stdnum\CL\RutFormat::Masked, '555555555'],
                ['md.idno', \Stdnum\MD\IdnoFormat::Raw, \Stdnum\MD\IdnoFormat::Masked, '1012001123456'],
                ['rs.pib', \Stdnum\RS\PibFormat::Raw, \Stdnum\RS\PibFormat::Masked, '100000016'],
                ['do.rnc', \Stdnum\DO\RncFormat::Raw, \Stdnum\DO\RncFormat::Masked, '130999991'],
                ['al.nipt', \Stdnum\AL\NiptFormat::Raw, \Stdnum\AL\NiptFormat::Masked, 'J12345678N'],
                ['at.tin', \Stdnum\AT\TinFormat::Raw, \Stdnum\AT\TinFormat::Masked, '269135729'],
                ['by.unp', \Stdnum\BY\UnpFormat::Raw, \Stdnum\BY\UnpFormat::Masked, 'BB9999999'],
                ['cr.cpj', \Stdnum\CR\CpjFormat::Raw, \Stdnum\CR\CpjFormat::Masked, '3101A00001'],
                ['do.cedula', \Stdnum\DO\CedulaFormat::Raw, \Stdnum\DO\CedulaFormat::Masked, '00100000009'],
                ['do.ncf', \Stdnum\DO\NcfFormat::Raw, \Stdnum\DO\NcfFormat::Masked, 'B0100000001'],
                ['fr.nif', \Stdnum\FR\NifFormat::Raw, \Stdnum\FR\NifFormat::Masked, '3023217600053'],
                ['th.moa', \Stdnum\TH\MoaFormat::Raw, \Stdnum\TH\MoaFormat::Masked, '0104569000018'],
                ['pe.cui', \Stdnum\PE\CuiFormat::Raw, \Stdnum\PE\CuiFormat::Masked, '00000017'],
                ['nl.onderwijsnummer', \Stdnum\NL\OnderwijsnummerFormat::Raw, \Stdnum\NL\OnderwijsnummerFormat::Masked, '000000031'],
                ['sv.nit', \Stdnum\SV\NitFormat::Raw, \Stdnum\SV\NitFormat::Masked, '00003112999991'],
                ['mk.edb', \Stdnum\MK\EdbFormat::Raw, \Stdnum\MK\EdbFormat::Masked, '0000000000042'],
                ['mz.nuit', \Stdnum\MZ\NuitFormat::Raw, \Stdnum\MZ\NuitFormat::Masked, '000000042'],
                ['ad.nrt', \Stdnum\AD\NrtFormat::Raw, \Stdnum\AD\NrtFormat::Masked, 'F099999G'],
                ['mu.nid', \Stdnum\MU\NidFormat::Raw, \Stdnum\MU\NidFormat::Masked, 'Q290200000000Z'],
                ['fo.vn', \Stdnum\FO\VnFormat::Raw, \Stdnum\FO\VnFormat::Masked, '000042'],
                ['ao.nif', \Stdnum\AO\NifFormat::Raw, \Stdnum\AO\NifFormat::Masked, '5000000427'],
                ['ba.vat', \Stdnum\BA\VatFormat::Raw, \Stdnum\BA\VatFormat::Masked, '100000000017'],
                ['bh.vat', \Stdnum\BH\VatFormat::Raw, \Stdnum\BH\VatFormat::Masked, '200000000710003'],
                ['bo.ci', \Stdnum\BO\CiFormat::Raw, \Stdnum\BO\CiFormat::Masked, '0000042-1B'],
                ['gt.cui', \Stdnum\GT\CuiFormat::Raw, \Stdnum\GT\CuiFormat::Masked, '0000042000099'],
                ['pe.ce', \Stdnum\PE\CeFormat::Raw, \Stdnum\PE\CeFormat::Masked, '000000042'],
                ['py.cedula', \Stdnum\PY\CedulaFormat::Raw, \Stdnum\PY\CedulaFormat::Masked, '000042B'],
                ['rs.jmbg', \Stdnum\RS\JmbgFormat::Raw, \Stdnum\RS\JmbgFormat::Masked, '2902000704998'],
                ['tz.nin', \Stdnum\TZ\NinFormat::Raw, \Stdnum\TZ\NinFormat::Masked, '00000000000000004217'],
                ['uy.nie', \Stdnum\UY\NieFormat::Raw, \Stdnum\UY\NieFormat::Masked, '900000427'],
                ['ba.jib', \Stdnum\BA\JibFormat::Raw, \Stdnum\BA\JibFormat::Masked, '4200000000017'],
                ['ba.jmbg', \Stdnum\BA\JmbgFormat::Raw, \Stdnum\BA\JmbgFormat::Masked, '2902000014998'],
                ['ca.bc_pst', \Stdnum\CA\BcPstFormat::Raw, \Stdnum\CA\BcPstFormat::Masked, 'PST12345678'],
                ['ca.qst', \Stdnum\CA\QstFormat::Raw, \Stdnum\CA\QstFormat::Masked, '1234567890TQ0001'],
                ['ge.nid', \Stdnum\GE\NidFormat::Raw, \Stdnum\GE\NidFormat::Masked, '01001000042'],
                ['global.bitcoin', \Stdnum\Global\BitcoinFormat::Raw, \Stdnum\Global\BitcoinFormat::Masked, 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4'],
                ['np.nid', \Stdnum\NP\NidFormat::Raw, \Stdnum\NP\NidFormat::Masked, '0000042007'],
                ['za.vat', \Stdnum\ZA\VatFormat::Raw, \Stdnum\ZA\VatFormat::Masked, '4291163592'],
                ['be.eid', \Stdnum\BE\EidFormat::Raw, \Stdnum\BE\EidFormat::Masked, '595000004260'],
                ['ca.bc_phn', \Stdnum\CA\BcPhnFormat::Raw, \Stdnum\CA\BcPhnFormat::Masked, '9698658215'],
                ['es.cae', \Stdnum\ES\CaeFormat::Raw, \Stdnum\ES\CaeFormat::Masked, 'ES00001C1007Q'],
                ['eu.oss', \Stdnum\EU\OssFormat::Raw, \Stdnum\EU\OssFormat::Masked, 'IM0400000173'],
                ['fi.veronumero', \Stdnum\FI\VeronumeroFormat::Raw, \Stdnum\FI\VeronumeroFormat::Masked, '000000000017'],
                ['sn.ninea', \Stdnum\SN\NineaFormat::Raw, \Stdnum\SN\NineaFormat::Masked, '000000007'],
                ['gn.nifp', \Stdnum\GN\NifpFormat::Raw, \Stdnum\GN\NifpFormat::Masked, '000000422'],
                ['tn.mf', \Stdnum\TN\MfFormat::Raw, \Stdnum\TN\MfFormat::Masked, '0000042JAE042'],
                ['cr.dimex', \Stdnum\CR\DimexFormat::Raw, \Stdnum\CR\DimexFormat::Masked, '10000000007'],
                ['li.peid', \Stdnum\LI\PeidFormat::Raw, \Stdnum\LI\PeidFormat::Masked, '000000000017'],
                ['cu.ni', \Stdnum\CU\NiFormat::Raw, \Stdnum\CU\NiFormat::Masked, '00133190001'],
                ['sm.coe', \Stdnum\SM\CoeFormat::Raw, \Stdnum\SM\CoeFormat::Masked, 'SM00042'],
                ['gb.upn', \Stdnum\GB\UpnFormat::Raw, \Stdnum\GB\UpnFormat::Masked, 'H801200001001'],
                ['global.meid', \Stdnum\Global\MeidFormat::Raw, \Stdnum\Global\MeidFormat::Masked, 'AF0123450ABCDE'],
                ['az.voen', \Stdnum\AZ\VoenFormat::Raw, \Stdnum\AZ\VoenFormat::Masked, '0000000421'],
                ['at.businessid', \Stdnum\AT\FirmenbuchnummerFormat::Raw, \Stdnum\AT\FirmenbuchnummerFormat::Masked, '17a'],
                ['il.hp', \Stdnum\IL\HpFormat::Raw, \Stdnum\IL\HpFormat::Masked, '510000003'],
                ['eg.tn', \Stdnum\EG\TnFormat::Raw, \Stdnum\EG\TnFormat::Masked, '123456789'],
                ['ec.ci', \Stdnum\EC\CiFormat::Raw, \Stdnum\EC\CiFormat::Masked, '3000000001'],
                ['cr.cpf', \Stdnum\CR\CpfFormat::Raw, \Stdnum\CR\CpfFormat::Masked, '900010002'],
                ['bg.pnf', \Stdnum\BG\PnfFormat::Raw, \Stdnum\BG\PnfFormat::Masked, '0000000019'],
                ['is.vsk', \Stdnum\IS\VskFormat::Raw, \Stdnum\IS\VskFormat::Masked, '00017'],
                ['me.pib', \Stdnum\ME\PibFormat::Raw, \Stdnum\ME\PibFormat::Masked, '00000007'],
                ['dz.nif', \Stdnum\DZ\NifFormat::Raw, \Stdnum\DZ\NifFormat::Masked, '000000000000123'],
                ['gt.nit', \Stdnum\GT\NitFormat::Raw, \Stdnum\GT\NitFormat::Masked, '22255559'],
                ['py.ruc', \Stdnum\PY\RucFormat::Raw, \Stdnum\PY\RucFormat::Masked, '44444401'],
                ['ve.rif', \Stdnum\VE\RifFormat::Raw, \Stdnum\VE\RifFormat::Masked, 'V000000000'],
                ['de.w_idnr', \Stdnum\DE\WIdNrFormat::Raw, \Stdnum\DE\WIdNrFormat::Masked, 'DE12345678900001'],
                ['nl.rsin', \Stdnum\NL\RsinFormat::Raw, \Stdnum\NL\RsinFormat::Masked, '001212126'],
                ['tr.mersis', \Stdnum\TR\MersisFormat::Raw, \Stdnum\TR\MersisFormat::Masked, '0123456789000007'],
                ['us.cage', \Stdnum\US\CageFormat::Raw, \Stdnum\US\CageFormat::Masked, '0Q9Z0'],
                ['ng.rc', \Stdnum\NG\RcFormat::Raw, \Stdnum\NG\RcFormat::Masked, '0000049'],
                ['za.enterprise_registration_number', \Stdnum\ZA\EnterpriseRegistrationNumberFormat::Raw, \Stdnum\ZA\EnterpriseRegistrationNumberFormat::Masked, '200500001907'],
                ['global.sepa_creditor_identifier', \Stdnum\Global\SepaCreditorIdentifierFormat::Raw, \Stdnum\Global\SepaCreditorIdentifierFormat::Masked, 'DE98X0Y09999999999'],
                ['global.eid', \Stdnum\Global\EidFormat::Raw, \Stdnum\Global\EidFormat::Masked, '89049032123451234512345678901235'],
                ['us.uei', \Stdnum\US\UeiFormat::Raw, \Stdnum\US\UeiFormat::Masked, 'N9JAWEY8SJD5'],
                ['in.udyam', \Stdnum\IN\UdyamFormat::Raw, \Stdnum\IN\UdyamFormat::Masked, 'UDYAMZZ010000042'],
                ['in.llpin', \Stdnum\IN\LlpinFormat::Raw, \Stdnum\IN\LlpinFormat::Masked, 'ZZX0004'],
                ['ma.ice', \Stdnum\MA\IceFormat::Raw, \Stdnum\MA\IceFormat::Masked, '000000001000001'],
                ['ec.ruc', \Stdnum\EC\RucFormat::Raw, \Stdnum\EC\RucFormat::Masked, '0090000000001'],
                ['uy.rut', \Stdnum\UY\RutFormat::Raw, \Stdnum\UY\RutFormat::Masked, '010000000010'],
                ['gh.organisational_tin', \Stdnum\GH\OrganisationalTinFormat::Raw, \Stdnum\GH\OrganisationalTinFormat::Masked, 'V0200000000'],
                ['cz.bank_account', \Stdnum\CZ\BankAccountFormat::Raw, \Stdnum\CZ\BankAccountFormat::Masked, '00001900001234570710'],
                ['es.ccc', \Stdnum\ES\CccFormat::Raw, \Stdnum\ES\CccFormat::Masked, '00120345030000067890'],
                ['au.bsb', \Stdnum\AU\BsbFormat::Raw, \Stdnum\AU\BsbFormat::Masked, '012345'],
                ['in.din', \Stdnum\IN\DinFormat::Raw, \Stdnum\IN\DinFormat::Masked, '00000000'],
                ['us.ptin', \Stdnum\US\PtinFormat::Raw, \Stdnum\US\PtinFormat::Masked, 'P12345678'],
                ['in.epic', \Stdnum\IN\EpicFormat::Raw, \Stdnum\IN\EpicFormat::Masked, 'QZX0000007'],
                ['ph.pcn', \Stdnum\PH\PcnFormat::Raw, \Stdnum\PH\PcnFormat::Masked, '0000000000000007'],
                ['co.nuip', \Stdnum\CO\NuipFormat::Raw, \Stdnum\CO\NuipFormat::Masked, '2000000007'],
                ['et.fin', \Stdnum\ET\FinFormat::Raw, \Stdnum\ET\FinFormat::Masked, '000000000007'],
                ['in.cin', \Stdnum\IN\CinFormat::Raw, \Stdnum\IN\CinFormat::Masked, 'U01122GJ2022PTC134712'],
                ['hk.brn', \Stdnum\HK\BrnFormat::Raw, \Stdnum\HK\BrnFormat::Masked, 'C0012345'],
                ['nl.kvk', \Stdnum\NL\KvkFormat::Raw, \Stdnum\NL\KvkFormat::Masked, '00001234'],
                ['ae.trn', \Stdnum\AE\TrnFormat::Raw, \Stdnum\AE\TrnFormat::Masked, '001234567890000'],
                ['de.leitweg_id', \Stdnum\DE\LeitwegIdFormat::Raw, \Stdnum\DE\LeitwegIdFormat::Masked, '04011000-1234512345-06'],
                ['ru.ogrn', \Stdnum\RU\OgrnFormat::Raw, \Stdnum\RU\OgrnFormat::Masked, '1037700000030'],
                ['ar.cuit', \Stdnum\AR\CuitFormat::Raw, \Stdnum\AR\CuitFormat::Masked, '30160000011'],
                ['tw.ubn', \Stdnum\TW\UbnFormat::Raw, \Stdnum\TW\UbnFormat::Masked, '04595252'],
                ['cn.uscc', \Stdnum\CN\UsccFormat::Raw, \Stdnum\CN\UsccFormat::Masked, '91350100M000100Y43'],
                ['sg.uen', \Stdnum\SG\UenFormat::Raw, \Stdnum\SG\UenFormat::Masked, 'T09LL0001B'],
                ['kr.brn', \Stdnum\KR\BrnFormat::Raw, \Stdnum\KR\BrnFormat::Masked, '1018100016'],
                ['tr.vkn', \Stdnum\TR\VknFormat::Raw, \Stdnum\TR\VknFormat::Masked, '1230005284'],
                ['qa.passport', \Stdnum\QA\PassportFormat::Raw, \Stdnum\QA\PassportFormat::Masked, '00012345'],
                ['my.passport', \Stdnum\MY\PassportFormat::Raw, \Stdnum\MY\PassportFormat::Masked, 'A00000001'],
                ['th.passport', \Stdnum\TH\PassportFormat::Raw, \Stdnum\TH\PassportFormat::Masked, 'AA0000001'],
                ['za.passport', \Stdnum\ZA\PassportFormat::Raw, \Stdnum\ZA\PassportFormat::Masked, 'A00123456'],
                ['ng.passport', \Stdnum\NG\PassportFormat::Raw, \Stdnum\NG\PassportFormat::Masked, 'A00000001'],
                ['az.passport', \Stdnum\AZ\PassportFormat::Raw, \Stdnum\AZ\PassportFormat::Masked, 'C00000001'],
                ['kz.passport', \Stdnum\KZ\PassportFormat::Raw, \Stdnum\KZ\PassportFormat::Masked, 'N00000001'],
                ['uz.passport', \Stdnum\UZ\PassportFormat::Raw, \Stdnum\UZ\PassportFormat::Masked, 'AA0000001'],
                ['md.passport', \Stdnum\MD\PassportFormat::Raw, \Stdnum\MD\PassportFormat::Masked, 'BP0000000'],
                ['ua.passport', \Stdnum\UA\PassportFormat::Raw, \Stdnum\UA\PassportFormat::Masked, 'GR000000'],
                ['rs.passport', \Stdnum\RS\PassportFormat::Raw, \Stdnum\RS\PassportFormat::Masked, '000123456'],
                ['no.passport', \Stdnum\NO\PassportFormat::Raw, \Stdnum\NO\PassportFormat::Masked, 'CCC002251'],
                ['ch.passport', \Stdnum\CH\PassportFormat::Raw, \Stdnum\CH\PassportFormat::Masked, 'X0000001'],
                ['global.payment_card_pan', \Stdnum\Global\PaymentCardPanFormat::Raw, \Stdnum\Global\PaymentCardPanFormat::Masked, '0000000000000000'],
            ] as [$id, $rawFormat, $maskedFormat, $raw]) {
                foreach ([null, $rawFormat] as $format) {
                    $form = $factory->create(IdentifierType::class, null, ['identifier_type' => $id, 'identifier_format' => $format]);
                    $form->submit($raw);
                    self::assertTrue($form->isSynchronized());
                    self::assertSame($raw, $form->getData()->compact());
                    self::assertSame($raw, $form->createView()->vars['value']);
                }
                try {
                    $factory->create(IdentifierType::class, null, ['identifier_type' => $id, 'identifier_format' => $maskedFormat]);
                    self::fail('A display mask cannot be edited.');
                } catch (\InvalidArgumentException $error) {
                    self::assertStringNotContainsString($raw, $error->getMessage());
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testEoriFormRetainsPrefixAndNationalZeros(): void
    {
        self::assertTrue(class_exists(\Stdnum\EU\Eori::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach (['GB123456789000', 'XI123456789000', 'GB123456789000123'] as $raw) {
                $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'eu.eori', 'required' => false]);
                $form->submit(" \t".$raw."\r\n");
                self::assertTrue($form->isSynchronized());
                self::assertSame(\Stdnum\EU\Eori::class, $form->getData()::class);
                self::assertSame($raw, $form->getData()->compact());
            }
            $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'eu.eori']);
            $form->submit('ZZ123456789000');
            self::assertFalse($form->isSynchronized());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testGlnAndSsccFormsKeepExactRawLeadingZeros(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Gln::class));
        self::assertTrue(class_exists(\Stdnum\Global\Sscc::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach ([
                ['global.gln', \Stdnum\Global\Gln::class, '0000000000000'],
                ['global.sscc', \Stdnum\Global\Sscc::class, '000000000000000000'],
            ] as [$id, $class, $raw]) {
                $form = $factory->create(IdentifierType::class, null, ['identifier_type' => $id, 'required' => false]);
                $form->submit(" \t".$raw."\r\n");
                self::assertTrue($form->isSynchronized());
                self::assertSame($class, $form->getData()::class);
                self::assertSame($raw, $form->getData()->compact());
                $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer($id);
                self::assertSame($raw, $transformer->transform($form->getData()));
                self::assertSame($raw, $transformer->reverseTransform($raw)->compact());
                $invalid = $factory->create(IdentifierType::class, null, ['identifier_type' => $id]);
                $invalid->submit(substr($raw, 0, -1).'1');
                self::assertFalse($invalid->isSynchronized());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testDoiFormDecodesUriOnceAndEditsCanonicalUnicodeText(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Doi::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'global.doi', 'required' => false]);
            $form->submit('https://doi.org/10.1000/%C3%84%2F0000');
            self::assertTrue($form->isSynchronized());
            self::assertSame(\Stdnum\Global\Doi::class, $form->getData()::class);
            self::assertSame("10.1000/\u{00C4}/0000", $form->getData()->compact());
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.doi');
            self::assertSame("10.1000/\u{00C4}/0000", $transformer->transform($form->getData()));
            self::assertSame("10.1000/\u{00C4}/0000", $transformer->reverseTransform('https://doi.org/10.1000/%C3%84%2F0000')->compact());
            try {
                new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.doi', format: \Stdnum\Global\DoiFormat::Uri);
                self::fail('URI output is outside the existing Raw/Separated form editing contract.');
            } catch (\InvalidArgumentException $error) {
                self::assertStringNotContainsString('10.1000/', $error->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsanFormsPreserveLeadingZerosAndBothControlsInGroupedEditing(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isan::class));
        self::assertTrue(class_exists(\Stdnum\Global\Visan::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach ([
                ['global.isan', \Stdnum\Global\Isan::class, '000000003A8D0000Z', '0000-0000-3A8D-0000-Z', \Stdnum\Global\IsanFormat::Separated, \Stdnum\Global\IsanFormat::Printed],
                ['global.visan', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006', '0000-0000-3A8D-0000-Z-0000-0000-6', \Stdnum\Global\VisanFormat::Separated, \Stdnum\Global\VisanFormat::Printed],
            ] as [$id, $class, $raw, $separated, $separatedFormat, $printedFormat]) {
                $form = $factory->create(IdentifierType::class, null, ['identifier_type' => $id, 'required' => false]);
                $form->submit('ISAN '.$separated);
                self::assertTrue($form->isSynchronized());
                self::assertSame($class, $form->getData()::class);
                self::assertSame($raw, $form->getData()->compact());
                $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer($id, format: $separatedFormat);
                self::assertSame($separated, $transformer->transform($form->getData()));
                self::assertSame($raw, $transformer->reverseTransform($separated)->compact());
                try {
                    new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer($id, format: $printedFormat);
                    self::fail('Printed presentation is outside the established Raw/Separated form editing contract.');
                } catch (\InvalidArgumentException $error) {
                    self::assertStringNotContainsString($raw, $error->getMessage());
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testOrcidFormKeepsLeadingZerosAndExactGroupedEditing(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Orcid::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'global.orcid', 'required' => false]);
            $form->submit('https://orcid.org/0000-0000-0000-001X');
            self::assertTrue($form->isSynchronized());
            self::assertSame(\Stdnum\Global\Orcid::class, $form->getData()::class);
            self::assertSame('000000000000001X', $form->getData()->compact());
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.orcid', format: \Stdnum\Global\OrcidFormat::Separated);
            self::assertSame('0000-0000-0000-001X', $transformer->transform($form->getData()));
            self::assertSame('000000000000001X', $transformer->reverseTransform('0000-0000-0000-001X')->compact());
            try {
                new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.orcid', format: \Stdnum\Global\OrcidFormat::Uri);
                self::fail('URI presentation is outside the established Raw/Separated form editing contract.');
            } catch (\InvalidArgumentException $error) {
                self::assertStringNotContainsString('000000000000001X', $error->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsniFormKeepsLeadingZerosAndExactGroupedEditing(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isni::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'global.isni', 'required' => false]);
            $form->submit('ISNI 0000 0000 0000 001X');
            self::assertTrue($form->isSynchronized());
            self::assertSame(\Stdnum\Global\Isni::class, $form->getData()::class);
            self::assertSame('000000000000001X', $form->getData()->compact());
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.isni', format: \Stdnum\Global\IsniFormat::Separated);
            self::assertSame('0000 0000 0000 001X', $transformer->transform($form->getData()));
            self::assertSame('000000000000001X', $transformer->reverseTransform('0000 0000 0000 001X')->compact());
            try {
                new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.isni', format: \Stdnum\Global\IsniFormat::Printed);
                self::fail('Printed presentation is outside the established Raw/Separated form editing contract.');
            } catch (\InvalidArgumentException $error) {
                self::assertStringNotContainsString('000000000000001X', $error->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIswcFormKeepsLeadingWorkZerosAndExactGroupedEditing(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Iswc::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'global.iswc', 'required' => false]);
            $form->submit('ISWC T-034.524.680-1');
            self::assertTrue($form->isSynchronized());
            self::assertSame(\Stdnum\Global\Iswc::class, $form->getData()::class);
            self::assertSame('T0345246801', $form->getData()->compact());
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.iswc', format: \Stdnum\Global\IswcFormat::Separated);
            self::assertSame('T-034.524.680-1', $transformer->transform($form->getData()));
            self::assertSame('T0345246801', $transformer->reverseTransform('T-034.524.680-1')->compact());
            try {
                new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.iswc', format: \Stdnum\Global\IswcFormat::Printed);
                self::fail('Printed presentation is outside the established Raw/Separated form editing contract.');
            } catch (\InvalidArgumentException $error) {
                self::assertStringNotContainsString('T0345246801', $error->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsrcFormKeepsDesignationZerosAndExactPrintedEditing(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isrc::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'global.isrc', 'required' => false]);
            $form->submit('ISRC US-X0A-00-00000');
            self::assertTrue($form->isSynchronized());
            self::assertSame(\Stdnum\Global\Isrc::class, $form->getData()::class);
            self::assertSame('USX0A0000000', $form->getData()->compact());
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.isrc', format: \Stdnum\Global\IsrcFormat::Separated);
            self::assertSame('US-X0A-00-00000', $transformer->transform($form->getData()));
            self::assertSame('USX0A0000000', $transformer->reverseTransform('US-X0A-00-00000')->compact());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsmnFormCanonicalizesLegacyInputAndKeepsTextZeros(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Ismn::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $form = $factory->create(IdentifierType::class, null, ['identifier_type' => 'global.ismn', 'required' => false]);
            $form->submit('M000000001');
            self::assertTrue($form->isValid());
            self::assertSame(\Stdnum\Global\Ismn::class, $form->getData()::class);
            self::assertSame('9790000000001', $form->getData()->compact());
            self::assertSame('9790000000001', $form->createView()->vars['value']);
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('global.ismn');
            try {
                $transformer->transform(\Stdnum\Global\Gtin13::parse('9790000000001'));
                self::fail('Matching GTIN digits do not erase the selected ISMN identity.');
            } catch (\Symfony\Component\Form\Exception\TransformationFailedException $error) {
                self::assertNull($error->getPrevious());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testGstHstFormNormalizesOnlyCompleteProgramAccounts(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\GstHst::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $options = ['identifier_type' => 'ca.gst_hst', 'required' => false];
            foreach (['012345678RT0001', '000000000RT0000', '123456789RT9999'] as $raw) {
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit(substr($raw, 0, 9).' rt '.substr($raw, 11));
                self::assertTrue($form->isValid());
                self::assertInstanceOf(\Stdnum\CA\GstHst::class, $form->getData());
                self::assertSame($raw, $form->getData()->compact());
                self::assertSame($raw, $form->createView()->vars['value']);
            }
            foreach (['012345678', '123456789RP0001', '123456789RT000', '123456789 RT0001'] as $input) {
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit($input);
                self::assertFalse($form->isValid());
                self::assertStringNotContainsString($input, $form->getErrors()[0]->getMessage());
            }
            $empty = $factory->create(IdentifierType::class, null, $options);
            $empty->submit('');
            self::assertTrue($empty->isValid());
            self::assertNull($empty->getData());
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('ca.gst_hst');
            try {
                $transformer->transform(\Stdnum\CA\BusinessNumber::parse('012345678'));
                self::fail('BN and GST HST account selected objects remain distinct.');
            } catch (\Symfony\Component\Form\Exception\TransformationFailedException $error) {
                self::assertNull($error->getPrevious());
                self::assertStringNotContainsString('012345678', $error->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testBusinessNumberFormKeepsLexicalTextWithoutProgramSuffixes(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\BusinessNumber::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            $options = ['identifier_type' => 'ca.business_number', 'required' => false];
            foreach (['012345678', '000000000', '123456789', '999999999'] as $raw) {
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit("\t".$raw.' ');
                self::assertTrue($form->isValid());
                self::assertInstanceOf(\Stdnum\CA\BusinessNumber::class, $form->getData());
                self::assertSame($raw, $form->getData()->compact());
                self::assertSame($raw, $form->createView()->vars['value']);
            }
            foreach (['12345678', '1234567890', '123456789 RT 0001', '123-456-789'] as $input) {
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit($input);
                self::assertFalse($form->isValid());
                self::assertStringNotContainsString($input, $form->getErrors()[0]->getMessage());
            }
            $empty = $factory->create(IdentifierType::class, null, $options);
            $empty->submit('');
            self::assertTrue($empty->isValid());
            self::assertNull($empty->getData());
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('ca.business_number');
            try {
                $transformer->transform(\Stdnum\CA\Sin::parse('000000018'));
                self::fail('Matching digits do not erase the selected object identity.');
            } catch (\Symfony\Component\Form\Exception\TransformationFailedException $error) {
                self::assertNull($error->getPrevious());
                self::assertStringNotContainsString('000000018', $error->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testCanadianFormatOnlyTaxNumbersKeepCanonicalTextAndRejectSiblingObjects(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\Itn::class));
        self::assertTrue(class_exists(\Stdnum\CA\Ttn::class));
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach ([['ca.itn', \Stdnum\CA\Itn::class, '080000000', 'ca.ttn', '010000000'], ['ca.ttn', \Stdnum\CA\Ttn::class, '010000000', 'ca.itn', '080000000']] as [$id, $class, $raw, $otherId, $otherRaw]) {
                $options = ['identifier_type' => $id, 'required' => false];
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit($raw);
                self::assertTrue($form->isValid());
                self::assertInstanceOf($class, $form->getData());
                self::assertSame($raw, $form->getData()->compact());
                self::assertSame($raw, $form->createView()->vars['value']);
                foreach (['020000000', '08000000', '08-0000000'] as $input) {
                    $invalid = $factory->create(IdentifierType::class, null, $options);
                    $invalid->submit($input);
                    self::assertFalse($invalid->isValid());
                    self::assertStringNotContainsString($input, $invalid->getErrors()[0]->getMessage());
                }
                $empty = $factory->create(IdentifierType::class, null, $options);
                $empty->submit('');
                self::assertTrue($empty->isValid());
                self::assertNull($empty->getData());
                $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer($id);
                foreach ([(new IdentifierCodec($otherId))->parse($otherRaw), \Stdnum\CA\Sin::parse('000000018')] as $wrong) {
                    try {
                        $transformer->transform($wrong);
                        self::fail('A different registered object must be refused.');
                    } catch (\Symfony\Component\Form\Exception\TransformationFailedException $error) {
                        self::assertNull($error->getPrevious());
                        self::assertStringNotContainsString($wrong->compact(), $error->getMessage());
                    }
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testTfnFormsKeepBothWidthsAndRejectWrongObjectsWithoutExposingInput(): void
    {
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach ([['000 000 13', '00000013'], ['000 000 019', '000000019']] as [$input, $raw]) {
                $options = ['identifier_type' => 'au.tfn', 'identifier_format' => \Stdnum\AU\TfnFormat::Separated, 'required' => false];
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit($input);
                self::assertTrue($form->isValid());
                self::assertInstanceOf(\Stdnum\AU\Tfn::class, $form->getData());
                self::assertSame($raw, $form->getData()->compact());
                self::assertSame($input, $form->createView()->vars['value']);
                $empty = $factory->create(IdentifierType::class, null, $options);
                $empty->submit('');
                self::assertTrue($empty->isValid());
                self::assertNull($empty->getData());
            }
            $transformer = new \Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer('au.tfn');
            try {
                $transformer->transform(\Stdnum\CA\Sin::parse('123456782'));
                self::fail('A different registered object must be refused.');
            } catch (\Symfony\Component\Form\Exception\TransformationFailedException $error) {
                self::assertStringNotContainsString('123456782', $error->getMessage());
                self::assertNull($error->getPrevious());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testCompiledBundleFactorySubmitsEveryRegisteredTypeAndPreservesInvalidView(): void
    {
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            self::assertSame(1, $kernel->getContainer()->getParameter('stdnum_test.form_tag_count'));
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            self::assertSame(array_column(Registry::all(), 'class'), array_keys(IdentifierSamples::all()));
            $count = 0;
            foreach (IdentifierSamples::all() as $class => $sample) {
                $options = ['identifier_type' => Registry::idFor($class), 'identifier_now' => IdentifierSamples::now()];
                $form = $factory->create(IdentifierType::class, null, $options);
                $form->submit($sample['normalized']);
                self::assertTrue($form->isSynchronized());
                self::assertTrue($form->isValid());
                self::assertSame($class, $form->getData()::class);
                self::assertSame($sample['canonical'], $form->getData()->compact());
                self::assertSame($sample['canonical'], $form->createView()->vars['value']);
                $object = (new IdentifierCodec($class, now: IdentifierSamples::now()))->parse($sample['valid']);
                self::assertSame($sample['canonical'], $factory->create(IdentifierType::class, $object, $options)->createView()->vars['value']);
                $invalid = $factory->create(IdentifierType::class, null, $options);
                $invalid->submit($sample['invalid']);
                self::assertFalse($invalid->isSynchronized());
                self::assertFalse($invalid->isValid());
                self::assertCount(1, $invalid->getErrors());
                self::assertSame($sample['invalid'], $invalid->createView()->vars['value']);
                self::assertStringNotContainsString($sample['invalid'], $invalid->getErrors()[0]->getMessage());
                $count++;
            }
            self::assertSame(count(IdentifierSamples::all()), $count);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testBundleFormMessagesUseActualEnglishAndRomanianCatalogues(): void
    {
        foreach (['en' => 'The identifier could not be validated.', 'ro' => 'Identificatorul nu a putut fi validat.'] as $locale => $message) {
            $kernel = new Kernel(translation: true, locale: $locale, forms: true);
            try {
                $kernel->boot();
                $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
                $form = $factory->create(IdentifierType::class, options: ['identifier_type' => 'ro.vat']);
                $form->submit('11111111');
                self::assertFalse($form->isValid());
                self::assertSame($message, $form->getErrors()[0]->getMessage());
                self::assertSame('11111111', $form->createView()->vars['value']);
                $custom = $factory->create(IdentifierType::class, options: [
                    'identifier_type' => 'ro.vat',
                    'invalid_message' => 'stdnum.invalid_checksum',
                ]);
                $custom->submit('11111111');
                self::assertSame($locale === 'en' ? 'The identifier has an invalid checksum.' : 'Suma de control a identificatorului este incorectă.', $custom->getErrors()[0]->getMessage());
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testLiteralFormOverridesAndFieldParametersSurviveOversizedSubmissions(): void
    {
        $kernel = new Kernel(translation: true, locale: 'ro', overrides: true, forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach ([false, true] as $custom) {
                $options = ['identifier_type' => 'ro.vat'];
                if ($custom) {
                    $options['invalid_message'] = 'field.refusal';
                    $options['invalid_message_parameters'] = ['{{ label }}' => 'A'];
                }
                $form = $factory->create(IdentifierType::class, options: $options);
                $form->submit(str_repeat('x', 129));
                self::assertSame($custom ? 'Application field A.' : 'Application Form override.', $form->getErrors()[0]->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testBundleFormsComposeHostPresenceAndValidationGroups(): void
    {
        $kernel = new Kernel(forms: true);
        try {
            $kernel->boot();
            $factory = $kernel->getContainer()->get('stdnum_test.form_factory');
            foreach (['Default' => true, 'billing' => false] as $group => $expected) {
                $form = $factory->create(IdentifierType::class, options: [
                    'identifier_type' => 'ro.vat', 'required' => false, 'validation_groups' => [$group],
                    'constraints' => [new NotBlank(groups: ['billing'])],
                ]);
                $form->submit('');
                self::assertSame($expected, $form->isValid());
                self::assertNull($form->getData());
                self::assertSame('', $form->createView()->vars['value']);
            }
        } finally {
            $kernel->shutdown();
        }
    }
}
