<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Exception\NotNullConstraintViolationException;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Type;
use Stdnum\Doctrine\IdentifierConversionException;
use Stdnum\Doctrine\IdentifierTypeRegistry;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

it('reads civil fields on a pre-existing scalar while persisting only that scalar', function (): void {
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    try {
        $raw = '440524200002290424'; // Synthetic leap day from TemporalFieldsTest.
        $id = $connection->convertToPHPValue($raw, 'stdnum_cn_ric');
        expect($id)->toBeInstanceOf(\Stdnum\CN\Ric::class)
            ->and(\Stdnum\Semantic\CivilAge::years($id, new DateTimeImmutable('2023-02-28')))->toBe(22)
            ->and($id->encodedSex())->toBe(\Stdnum\Semantic\EncodedSex::Female)
            ->and($connection->convertToDatabaseValue($id, 'stdnum_cn_ric'))->toBe($raw)
            ->and($connection->convertToPHPValue(null, 'stdnum_cn_ric'))->toBeNull();
    } finally {
        $connection->close();
    }
});

it('stores and hydrates scheme-specific examples and preserves null', function (): void {
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    try {
        $connection->executeStatement('CREATE TABLE identifier_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
        foreach ([
            ['stdnum_global_payment_card_pan', \Stdnum\Global\PaymentCardPan::class, '0000000000000000'],
            ['stdnum_ca_passport', \Stdnum\CA\Passport::class, 'A000000BC'],
            ['stdnum_de_passport', \Stdnum\DE\Passport::class, 'C01X0006H'],
            ['stdnum_au_passport', \Stdnum\AU\Passport::class, 'PA1234567'],
            ['stdnum_ro_passport', \Stdnum\RO\Passport::class, '000123456'],
            ['stdnum_br_passport', \Stdnum\BR\Passport::class, 'AA000000'],
            ['stdnum_jp_passport', \Stdnum\JP\Passport::class, 'AA0000000'],
            ['stdnum_fr_passport', \Stdnum\FR\Passport::class, '00AB00000'],
            ['stdnum_it_passport', \Stdnum\IT\Passport::class, 'YA0000000'],
            ['stdnum_nl_passport', \Stdnum\NL\Passport::class, 'NA0000000'],
            ['stdnum_ie_passport', \Stdnum\IE\Passport::class, 'PA0000000'],
            ['stdnum_pl_passport', \Stdnum\PL\Passport::class, 'AA0000000'],
            ['stdnum_es_passport', \Stdnum\ES\Passport::class, 'AAA000000'],
            ['stdnum_fi_passport', \Stdnum\FI\Passport::class, 'AA0000000'],
            ['stdnum_lt_passport', \Stdnum\LT\Passport::class, '00123456'],
            ['stdnum_cy_passport', \Stdnum\CY\Passport::class, 'L00000000'],
            ['stdnum_pt_passport', \Stdnum\PT\Passport::class, 'AA000000'],
            ['stdnum_be_passport', \Stdnum\BE\Passport::class, 'AA000000'],
            ['stdnum_ee_passport', \Stdnum\EE\Passport::class, 'KG0000000'],
            ['stdnum_se_passport', \Stdnum\SE\Passport::class, '00000000'],
            ['stdnum_se_passport', \Stdnum\SE\Passport::class, 'XA0000001'],
            ['stdnum_dk_passport', \Stdnum\DK\Passport::class, '000123456'],
            ['stdnum_gr_passport', \Stdnum\GR\Passport::class, 'AA0000000'],
            ['stdnum_at_passport', \Stdnum\AT\Passport::class, 'A0000000'],
            ['stdnum_at_passport', \Stdnum\AT\Passport::class, 'A00000000'],
            ['stdnum_at_passport', \Stdnum\AT\Passport::class, 'AP0000000'],
            ['stdnum_hu_passport', \Stdnum\HU\Passport::class, 'AA0000000'],
            ['stdnum_hu_passport', \Stdnum\HU\Passport::class, 'AA000000'],
            ['stdnum_lu_passport', \Stdnum\LU\Passport::class, 'A00000'],
            ['stdnum_lu_passport', \Stdnum\LU\Passport::class, '0000000'],
            ['stdnum_si_passport', \Stdnum\SI\Passport::class, 'PB0000000'],
            ['stdnum_si_passport', \Stdnum\SI\Passport::class, 'PL0000000'],
            ['stdnum_bg_passport', \Stdnum\BG\Passport::class, '000123456'],
            ['stdnum_hr_passport', \Stdnum\HR\Passport::class, '007007007'],
            ['stdnum_cz_passport', \Stdnum\CZ\Passport::class, '0012345'],
            ['stdnum_cz_passport', \Stdnum\CZ\Passport::class, '10000000'],
            ['stdnum_sk_passport', \Stdnum\SK\Passport::class, 'B0000000'],
            ['stdnum_lv_passport', \Stdnum\LV\Passport::class, 'LV0000000'],
            ['stdnum_li_passport', \Stdnum\LI\Passport::class, 'R00536'],
            ['stdnum_al_passport', \Stdnum\AL\Passport::class, 'XB0003311'],
            ['stdnum_ba_passport', \Stdnum\BA\Passport::class, 'W0012345'],
            ['stdnum_me_passport', \Stdnum\ME\Passport::class, 'A00123456'],
            ['stdnum_by_passport', \Stdnum\BY\Passport::class, 'AA0000001'],
            ['stdnum_ru_passport', \Stdnum\RU\Passport::class, '621234567'],
            ['stdnum_tr_passport', \Stdnum\TR\Passport::class, 'U00123456'],
            ['stdnum_ge_passport', \Stdnum\GE\Passport::class, '25AA12345'],
            ['stdnum_ad_passport', \Stdnum\AD\Passport::class, 'PP0000001'],
            ['stdnum_sm_passport', \Stdnum\SM\Passport::class, 'O100001'],
            ['stdnum_am_passport', \Stdnum\AM\Passport::class, 'AA0200001'],
            ['stdnum_in_passport', \Stdnum\IN\Passport::class, 'A0000001'],
            ['stdnum_cn_passport', \Stdnum\CN\Passport::class, 'EA0000000'],
            ['stdnum_mx_passport', \Stdnum\MX\Passport::class, 'G00000001'],
            ['stdnum_kr_passport', \Stdnum\KR\Passport::class, 'M000A0000'],
            ['stdnum_ph_passport', \Stdnum\PH\Passport::class, 'P0000001A'],
            ['stdnum_pk_passport', \Stdnum\PK\Passport::class, 'AB0000001'],
            ['stdnum_ar_passport', \Stdnum\AR\Passport::class, 'AAL000001'],
            ['stdnum_vn_passport', \Stdnum\VN\Passport::class, 'P00000001'],
            ['stdnum_co_passport', \Stdnum\CO\Passport::class, 'AV000001'],
            ['stdnum_sg_passport', \Stdnum\SG\Passport::class, 'E0012345A'],
            ['stdnum_nz_passport', \Stdnum\NZ\Passport::class, 'EA001234'],
            ['stdnum_tw_passport', \Stdnum\TW\Passport::class, '300123456'],
            ['stdnum_cl_passport', \Stdnum\CL\Passport::class, 'P00123456'],
            ['stdnum_ir_passport', \Stdnum\IR\Passport::class, 'S00123456'],
            ['stdnum_pe_passport', \Stdnum\PE\Passport::class, '000123456'],
            ['stdnum_in_aadhaar', \Stdnum\IN\Aadhaar::class, '999941057058'],
            ['stdnum_id_nik', \Stdnum\ID\Nik::class, '3276055708900001'],
            ['stdnum_mx_curp', \Stdnum\MX\Curp::class, 'AAPR630321HDFLRC09'],
            ['stdnum_pk_cnic', \Stdnum\PK\Cnic::class, '1234512345670'],
            ['stdnum_kr_rrn', \Stdnum\KR\Rrn::class, '1406153001434'],
            ['stdnum_za_idnr', \Stdnum\ZA\Idnr::class, '8001015009087'],
            ['stdnum_my_nric', \Stdnum\MY\Nric::class, '000229000000'],
            ['stdnum_hk_hkid', \Stdnum\HK\Hkid::class, 'D8993366'],
            ['stdnum_id_npwp', \Stdnum\ID\Npwp::class, '123456789072000'],
            ['stdnum_jp_individual_number', \Stdnum\JP\IndividualNumber::class, '123456789018'],
            ['stdnum_ng_nin', \Stdnum\NG\Nin::class, '00000000001'],
            ['stdnum_bd_nid', \Stdnum\BD\Nid::class, '0123405678901'],
            ['stdnum_th_pin', \Stdnum\TH\Pin::class, '1100101245299'],
            ['stdnum_vn_mst', \Stdnum\VN\Mst::class, '0100047516'],
            ['stdnum_pe_ruc', \Stdnum\PE\Ruc::class, '20100066603'],
            ['stdnum_pk_ntn', \Stdnum\PK\Ntn::class, '0123456'],
            ['stdnum_co_nit', \Stdnum\CO\Nit::class, '860324218'],
            ['stdnum_il_idnr', \Stdnum\IL\Idnr::class, '000000018'],
            ['stdnum_lk_nic', \Stdnum\LK\Nic::class, '000010001V'],
            ['stdnum_tw_natid', \Stdnum\TW\Natid::class, 'A100000001'],
            ['stdnum_uy_cedula', \Stdnum\UY\Cedula::class, '10000008'],
            ['stdnum_is_kennitala', \Stdnum\IS\Kennitala::class, '0209804299'],
            ['stdnum_ke_pin', \Stdnum\KE\Pin::class, 'A123456789Z'],
            ['stdnum_nz_ird', \Stdnum\NZ\Ird::class, '049091850'],
            ['stdnum_ph_tin', \Stdnum\PH\Tin::class, '123456789'],
            ['stdnum_za_tin', \Stdnum\ZA\Tin::class, '1802042844'],
            ['stdnum_ng_tax_id', \Stdnum\NG\TaxId::class, '2511444152270'],
            ['stdnum_cn_ric', \Stdnum\CN\Ric::class, '000000200002290002'],
            ['stdnum_gb_nhs', \Stdnum\GB\Nhs::class, '9694116422'],
            ['stdnum_tw_ui', \Stdnum\TW\Ui::class, 'A900000016'],
            ['stdnum_de_svnr', \Stdnum\DE\Svnr::class, '13010180A009'],
            ['stdnum_es_nss', \Stdnum\ES\Nss::class, '010000000099'],
            ['stdnum_jp_corporate_number', \Stdnum\JP\CorporateNumber::class, '8700110005901'],
            ['stdnum_de_steuernummer', \Stdnum\DE\Steuernummer::class, '2866081508156'],
            ['stdnum_global_eic', \Stdnum\Global\Eic::class, '11XRWENET12345-2'],
            ['stdnum_eu_excise', \Stdnum\EU\Excise::class, 'DK31175143300'],
            ['stdnum_ae_emirates_id', \Stdnum\AE\EmiratesId::class, '784000000000000'],
            ['stdnum_sa_national_id', \Stdnum\SA\NationalId::class, '1000000000'],
            ['stdnum_eg_national_id', \Stdnum\EG\NationalId::class, '00000000000000'],
            ['stdnum_sg_nric', \Stdnum\SG\Nric::class, 'S0000000Q'],
            ['stdnum_sg_fin', \Stdnum\SG\Fin::class, 'G0000000Q'],
            ['stdnum_br_nis', \Stdnum\BR\Nis::class, '00123456789'],
            ['stdnum_in_tan', \Stdnum\IN\Tan::class, 'MUMN12345A'],
            ['stdnum_global_vin', \Stdnum\Global\Vin::class, '1CPH423GA4G102745'],
            ['stdnum_global_iccid', \Stdnum\Global\Iccid::class, '8947010000123456784'],
            ['stdnum_global_imsi', \Stdnum\Global\Imsi::class, '001010123456789'],
            ['stdnum_es_referencia_catastral', \Stdnum\ES\ReferenciaCatastral::class, '0000000AB0000Z0000WX'],
            ['stdnum_global_eui48', \Stdnum\Global\Eui48::class, '00005E0053FF'],
            ['stdnum_us_npi', \Stdnum\US\Npi::class, '1234567893'],
            ['stdnum_pt_citizen_card', \Stdnum\PT\CitizenCard::class, '000000000ZZ4'],
            ['stdnum_es_cups', \Stdnum\ES\Cups::class, 'ES0987543210987654ZF'],
            ['stdnum_nz_bank_account', \Stdnum\NZ\BankAccount::class, '010902000683890000'],
            ['stdnum_no_kontonummer', \Stdnum\NO\Kontonummer::class, '12341056789'],
            ['stdnum_de_w_idnr', \Stdnum\DE\WIdNr::class, 'DE12345678900001'],
            ['stdnum_nl_rsin', \Stdnum\NL\Rsin::class, '001212126'],
            ['stdnum_tr_mersis', \Stdnum\TR\Mersis::class, '0123456789000007'],
            ['stdnum_us_cage', \Stdnum\US\Cage::class, '0Q9Z0'],
            ['stdnum_ng_rc', \Stdnum\NG\Rc::class, '0000049'],
            ['stdnum_za_enterprise_registration_number', \Stdnum\ZA\EnterpriseRegistrationNumber::class, '200500001907'],
            ['stdnum_global_sepa_creditor_identifier', \Stdnum\Global\SepaCreditorIdentifier::class, 'DE98X0Y09999999999'],
            ['stdnum_global_eid', \Stdnum\Global\Eid::class, '89049032123451234512345678901235'],
            ['stdnum_us_uei', \Stdnum\US\Uei::class, 'N9JAWEY8SJD5'],
            ['stdnum_in_udyam', \Stdnum\IN\Udyam::class, 'UDYAMZZ010000042'],
            ['stdnum_in_llpin', \Stdnum\IN\Llpin::class, 'ZZX0004'],
            ['stdnum_ma_ice', \Stdnum\MA\Ice::class, '000000001000001'],
            ['stdnum_ec_ruc', \Stdnum\EC\Ruc::class, '0090000000001'],
            ['stdnum_uy_rut', \Stdnum\UY\Rut::class, '010000000010'],
            ['stdnum_gh_organisational_tin', \Stdnum\GH\OrganisationalTin::class, 'V0200000000'],
            ['stdnum_cz_bank_account', \Stdnum\CZ\BankAccount::class, '00001900001234570710'],
            ['stdnum_es_ccc', \Stdnum\ES\Ccc::class, '00120345030000067890'],
            ['stdnum_au_bsb', \Stdnum\AU\Bsb::class, '012345'],
            ['stdnum_in_din', \Stdnum\IN\Din::class, '00000000'],
            ['stdnum_us_ptin', \Stdnum\US\Ptin::class, 'P12345678'],
            ['stdnum_in_epic', \Stdnum\IN\Epic::class, 'QZX0000007'],
            ['stdnum_ph_pcn', \Stdnum\PH\Pcn::class, '0000000000000007'],
            ['stdnum_co_nuip', \Stdnum\CO\Nuip::class, '2000000007'],
            ['stdnum_et_fin', \Stdnum\ET\Fin::class, '000000000007'],
            ['stdnum_in_cin', \Stdnum\IN\Cin::class, 'U01122GJ2022PTC134712'],
            ['stdnum_hk_brn', \Stdnum\HK\Brn::class, 'C0012345'],
            ['stdnum_nl_kvk', \Stdnum\NL\Kvk::class, '00001234'],
            ['stdnum_ae_trn', \Stdnum\AE\Trn::class, '001234567890000'],
            ['stdnum_de_leitweg_id', \Stdnum\DE\LeitwegId::class, '04011000-1234512345-06'],
            ['stdnum_ru_ogrn', \Stdnum\RU\Ogrn::class, '1037700000030'],
            ['stdnum_ar_cuit', \Stdnum\AR\Cuit::class, '30160000011'],
            ['stdnum_tw_ubn', \Stdnum\TW\Ubn::class, '04595252'],
            ['stdnum_cn_uscc', \Stdnum\CN\Uscc::class, '91350100M000100Y43'],
            ['stdnum_sg_uen', \Stdnum\SG\Uen::class, 'T09LL0001B'],
            ['stdnum_kr_brn', \Stdnum\KR\Brn::class, '1018100016'],
            ['stdnum_tr_vkn', \Stdnum\TR\Vkn::class, '1230005284'],
            ['stdnum_gh_passport', \Stdnum\GH\Passport::class, 'H0000042'],
            ['stdnum_tz_passport', \Stdnum\TZ\Passport::class, 'TZZ000042'],
            ['stdnum_ao_passport', \Stdnum\AO\Passport::class, 'N0000042'],
            ['stdnum_tt_passport', \Stdnum\TT\Passport::class, 'TA000042'],
            ['stdnum_uy_passport', \Stdnum\UY\Passport::class, 'D000042'],
            ['stdnum_fj_passport', \Stdnum\FJ\Passport::class, '000042'],
            ['stdnum_jm_passport', \Stdnum\JM\Passport::class, 'A0000042'],
            ['stdnum_dz_passport', \Stdnum\DZ\Passport::class, '0000042'],
            ['stdnum_lk_passport', \Stdnum\LK\Passport::class, 'N0000042'],
            ['stdnum_af_passport', \Stdnum\AF\Passport::class, 'O0000042'],
            ['stdnum_sn_passport', \Stdnum\SN\Passport::class, '000042'],
            ['stdnum_tn_passport', \Stdnum\TN\Passport::class, 'Y000042'],
            ['stdnum_zm_passport', \Stdnum\ZM\Passport::class, 'ZN000042'],
            ['stdnum_do_passport', \Stdnum\DO\Passport::class, 'SC0000420'],
            ['stdnum_ht_passport', \Stdnum\HT\Passport::class, 'PP0000042'],
            ['stdnum_cu_passport', \Stdnum\CU\Passport::class, 'B000042'],
            ['stdnum_ci_passport', \Stdnum\CI\Passport::class, '58CI00042'],
            ['stdnum_bs_passport', \Stdnum\BS\Passport::class, 'ER0000042'],
            ['stdnum_ve_passport', \Stdnum\VE\Passport::class, '000000042'],
            ['stdnum_gt_passport', \Stdnum\GT\Passport::class, '000000042'],
            ['stdnum_ag_passport', \Stdnum\AG\Passport::class, 'A000042'],
            ['stdnum_lb_passport', \Stdnum\LB\Passport::class, 'RL0000042'],
            ['stdnum_om_passport', \Stdnum\OM\Passport::class, '00000042'],
            ['stdnum_ws_passport', \Stdnum\WS\Passport::class, 'T161042'],
            ['stdnum_gy_passport', \Stdnum\GY\Passport::class, 'R0000042'],
            ['stdnum_kh_passport', \Stdnum\KH\Passport::class, 'N0000042'],
            ['stdnum_cr_passport', \Stdnum\CR\Passport::class, '102340056'],
            ['stdnum_sv_passport', \Stdnum\SV\Passport::class, 'A00000042'],
            ['stdnum_tj_passport', \Stdnum\TJ\Passport::class, '000000042'],
            ['stdnum_bz_passport', \Stdnum\BZ\Passport::class, 'P0000042'],
            ['stdnum_gd_passport', \Stdnum\GD\Passport::class, 'G0000047'],
            ['stdnum_ye_passport', \Stdnum\YE\Passport::class, '00000042'],
            ['stdnum_dm_passport', \Stdnum\DM\Passport::class, 'R0000042'],
            ['stdnum_py_passport', \Stdnum\PY\Passport::class, 'A014682'],
            ['stdnum_ec_passport', \Stdnum\EC\Passport::class, 'B1463001'],
            ['stdnum_la_passport', \Stdnum\LA\Passport::class, 'P0000042'],
            ['stdnum_qa_passport', \Stdnum\QA\Passport::class, '00012345'],
            ['stdnum_my_passport', \Stdnum\MY\Passport::class, 'A00000001'],
            ['stdnum_th_passport', \Stdnum\TH\Passport::class, 'AA0000001'],
            ['stdnum_za_passport', \Stdnum\ZA\Passport::class, 'A00123456'],
            ['stdnum_ng_passport', \Stdnum\NG\Passport::class, 'A00000001'],
            ['stdnum_az_passport', \Stdnum\AZ\Passport::class, 'C00000001'],
            ['stdnum_kz_passport', \Stdnum\KZ\Passport::class, 'N00000001'],
            ['stdnum_uz_passport', \Stdnum\UZ\Passport::class, 'AA0000001'],
            ['stdnum_md_passport', \Stdnum\MD\Passport::class, 'BP0000000'],
            ['stdnum_ua_passport', \Stdnum\UA\Passport::class, 'GR000000'],
            ['stdnum_rs_passport', \Stdnum\RS\Passport::class, '000123456'],
            ['stdnum_no_passport', \Stdnum\NO\Passport::class, 'CCC002251'],
            ['stdnum_ch_passport', \Stdnum\CH\Passport::class, 'X0000001'],
            ['stdnum_ao_nif', \Stdnum\AO\Nif::class, '5000000427'],
            ['stdnum_ba_vat', \Stdnum\BA\Vat::class, '100000000017'],
            ['stdnum_bh_vat', \Stdnum\BH\Vat::class, '200000000710003'],
            ['stdnum_bo_ci', \Stdnum\BO\Ci::class, '0000042-1B'],
            ['stdnum_gt_cui', \Stdnum\GT\Cui::class, '0000042000099'],
            ['stdnum_pe_ce', \Stdnum\PE\Ce::class, '000000042'],
            ['stdnum_py_cedula', \Stdnum\PY\Cedula::class, '000042B'],
            ['stdnum_rs_jmbg', \Stdnum\RS\Jmbg::class, '2902000704998'],
            ['stdnum_tz_nin', \Stdnum\TZ\Nin::class, '00000000000000004217'],
            ['stdnum_uy_nie', \Stdnum\UY\Nie::class, '900000427'],
            ['stdnum_ba_jib', \Stdnum\BA\Jib::class, '4200000000017'],
            ['stdnum_ba_jmbg', \Stdnum\BA\Jmbg::class, '2902000014998'],
            ['stdnum_ca_bc_pst', \Stdnum\CA\BcPst::class, 'PST12345678'],
            ['stdnum_ca_qst', \Stdnum\CA\Qst::class, '1234567890TQ0001'],
            ['stdnum_ge_nid', \Stdnum\GE\Nid::class, '01001000042'],
            ['stdnum_global_bitcoin', \Stdnum\Global\Bitcoin::class, 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4'],
            ['stdnum_np_nid', \Stdnum\NP\Nid::class, '0000042007'],
            ['stdnum_za_vat', \Stdnum\ZA\Vat::class, '4291163592'],
            ['stdnum_be_eid', \Stdnum\BE\Eid::class, '595000004260'],
            ['stdnum_ca_bc_phn', \Stdnum\CA\BcPhn::class, '9698658215'],
            ['stdnum_es_cae', \Stdnum\ES\Cae::class, 'ES00001C1007Q'],
            ['stdnum_eu_oss', \Stdnum\EU\Oss::class, 'IM0400000173'],
            ['stdnum_fi_veronumero', \Stdnum\FI\Veronumero::class, '000000000017'],
            ['stdnum_sn_ninea', \Stdnum\SN\Ninea::class, '000000007'],
            ['stdnum_gn_nifp', \Stdnum\GN\Nifp::class, '000000422'],
            ['stdnum_tn_mf', \Stdnum\TN\Mf::class, '0000042JAE042'],
            ['stdnum_cr_dimex', \Stdnum\CR\Dimex::class, '10000000007'],
            ['stdnum_li_peid', \Stdnum\LI\Peid::class, '000000000017'],
            ['stdnum_cu_ni', \Stdnum\CU\Ni::class, '00133190001'],
            ['stdnum_sm_coe', \Stdnum\SM\Coe::class, 'SM00042'],
            ['stdnum_gb_upn', \Stdnum\GB\Upn::class, 'H801200001001'],
            ['stdnum_global_meid', \Stdnum\Global\Meid::class, 'AF0123450ABCDE'],
            ['stdnum_az_voen', \Stdnum\AZ\Voen::class, '0000000421'],
        ] as [$name, $class, $raw]) {
            foreach ([$raw, $class::parse($raw)] as $input) {
                $connection->insert('identifier_values', ['id' => 1, 'identifier' => $input], ['identifier' => $name]);
                $stored = $connection->fetchOne('SELECT identifier FROM identifier_values WHERE id = 1');
                expect($stored)->toBe($raw);
                $hydrated = $connection->convertToPHPValue($stored, $name);
                expect($hydrated)->toBeInstanceOf($class)->and($hydrated->compact())->toBe($raw);
                $connection->delete('identifier_values', ['id' => 1]);
            }
            expect($connection->convertToDatabaseValue(null, $name))->toBeNull()
                ->and($connection->convertToPHPValue(null, $name))->toBeNull();
        }
    } finally {
        $connection->close();
    }
});

$applicationRows = [];
foreach (IdentifierSamples::all() as $applicationClass => $applicationSample) {
    $applicationRows[$applicationClass] = [$applicationClass, $applicationSample];
}

it('stores EORI prefixes and national zeros through the selected customs DBAL type', function (): void {
    expect(class_exists(\Stdnum\EU\Eori::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_eu_eori';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\EuEoriType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE eori_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach (['GB123456789000', 'XI123456789000', 'GB123456789000123'] as $index => $raw) {
        $connection->insert('eori_values', ['id' => $index + 1, 'identifier' => " \t".$raw."\r\n"], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM eori_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $value = $connection->convertToPHPValue($stored, $name);
        expect($value)->toBeInstanceOf(\Stdnum\EU\Eori::class)->and($value->compact())->toBe($raw);
    }
    expect($connection->convertToPHPValue(null, $name))->toBeNull();
    try {
        $connection->convertToDatabaseValue(\Stdnum\EU\Vat::parse('DE135792460'), $name);
        test()->fail('The selected customs DBAL type rejects a VAT object.');
    } catch (IdentifierConversionException $error) {
        expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
    }
    $connection->close();
});

it('stores GLN and SSCC as distinct bare numeric keys with every leading zero', function (): void {
    expect(class_exists(\Stdnum\Global\Gln::class))->toBeTrue()->and(class_exists(\Stdnum\Global\Sscc::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE gs1_key_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach ([
        ['stdnum_global_gln', \Stdnum\Global\Gln::class, \Stdnum\Doctrine\Types\Generated\GlobalGlnType::class, '0000000000000', \Stdnum\Global\Gtin13::class, '0000000000000'],
        ['stdnum_global_sscc', \Stdnum\Global\Sscc::class, \Stdnum\Doctrine\Types\Generated\GlobalSsccType::class, '000000000000000000', \Stdnum\Global\Gln::class, '0000000000000'],
    ] as $index => [$name, $class, $type, $raw, $other, $otherRaw]) {
        expect(Type::getType($name))->toBeInstanceOf($type);
        $connection->insert('gs1_key_values', ['id' => $index + 1, 'identifier' => " \t".$raw."\r\n"], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM gs1_key_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $value = $connection->convertToPHPValue($stored, $name);
        expect($value)->toBeInstanceOf($class)->and($value->compact())->toBe($raw)
            ->and($connection->convertToPHPValue(null, $name))->toBeNull();
        try {
            $connection->convertToDatabaseValue($other::parse($otherRaw), $name);
            test()->fail('Explicit GS1 DBAL types retain independent selected identities.');
        } catch (IdentifierConversionException $error) {
            expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
        }
    }
    $connection->close();
});

it('stores DOI Unicode suffixes and zeros through the exact generated DBAL type', function (): void {
    expect(class_exists(\Stdnum\Global\Doi::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_global_doi';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\GlobalDoiType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE doi_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    $connection->insert('doi_values', ['id' => 1, 'identifier' => 'https://doi.org/10.1000/%C3%84%2F0000'], ['identifier' => $name]);
    $stored = $connection->fetchOne('SELECT identifier FROM doi_values WHERE id = 1');
    expect($stored)->toBe("10.1000/\u{00C4}/0000");
    $value = $connection->convertToPHPValue($stored, $name);
    expect($value)->toBeInstanceOf(\Stdnum\Global\Doi::class)->and($value->compact())->toBe("10.1000/\u{00C4}/0000")
        ->and($connection->convertToPHPValue(null, $name))->toBeNull();
    try {
        $connection->convertToDatabaseValue(\Stdnum\Global\Orcid::parse('000000000000001X'), $name);
        test()->fail('The selected DOI DBAL type rejects another identifier object.');
    } catch (IdentifierConversionException $error) {
        expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
    }
    $connection->close();
});

it('stores ISAN work and version controls with separate exact generated DBAL types', function (): void {
    expect(class_exists(\Stdnum\Global\Isan::class))->toBeTrue();
    expect(class_exists(\Stdnum\Global\Visan::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE isan_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach ([
        ['stdnum_global_isan', \Stdnum\Global\Isan::class, \Stdnum\Doctrine\Types\Generated\GlobalIsanType::class, '000000003A8D0000Z', 'ISAN 0000-0000-3A8D-0000-Z', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006'],
        ['stdnum_global_visan', \Stdnum\Global\Visan::class, \Stdnum\Doctrine\Types\Generated\GlobalVisanType::class, '000000003A8D0000Z000000006', 'ISAN 0000-0000-3A8D-0000-Z-0000-0000-6', \Stdnum\Global\Isan::class, '000000003A8D0000Z'],
    ] as $index => [$name, $class, $type, $raw, $printed, $other, $otherRaw]) {
        expect(Type::getType($name))->toBeInstanceOf($type);
        $connection->insert('isan_values', ['id' => $index + 1, 'identifier' => $printed], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM isan_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $value = $connection->convertToPHPValue($stored, $name);
        expect($value)->toBeInstanceOf($class)->and($value->compact())->toBe($raw)
            ->and($connection->convertToPHPValue(null, $name))->toBeNull();
        try {
            $connection->convertToDatabaseValue($other::parse($otherRaw), $name);
            test()->fail('Work and version objects retain separate selected identities.');
        } catch (IdentifierConversionException $error) {
            expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
        }
    }
    $connection->close();
});

it('stores ORCID leading zeros and terminal X with the exact generated public identity DBAL type', function (): void {
    expect(class_exists(\Stdnum\Global\Orcid::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_global_orcid';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\GlobalOrcidType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE orcid_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    // Constructed bodies0/ending1 have controls1/X; no assignment or existence claim.
    foreach (['0000000000000001', '000000000000001X'] as $index => $raw) {
        $connection->insert('orcid_values', ['id' => $index + 1, 'identifier' => 'https://orcid.org/'.implode('-', str_split($raw, 4))], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM orcid_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $value = $connection->convertToPHPValue($stored, $name);
        expect($value)->toBeInstanceOf(\Stdnum\Global\Orcid::class)->and($value->compact())->toBe($raw);
    }
    expect($connection->convertToPHPValue(null, $name))->toBeNull();
    try {
        $connection->convertToDatabaseValue(\Stdnum\Global\Isni::parse('000000000000001X'), $name);
        test()->fail('ISNI and ORCID retain separate selected identities despite equal numeric text.');
    } catch (IdentifierConversionException $error) {
        expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
    }
    $connection->close();
});

it('stores ISNI leading zeros and terminal X with the exact generated public identity DBAL type', function (): void {
    expect(class_exists(\Stdnum\Global\Isni::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_global_isni';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\GlobalIsniType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE isni_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    // ISO2024 arithmetic illustration and synthetic weighted sum2/controlX; no assignment claim.
    foreach (['1422458635730476', '000000000000001X'] as $index => $raw) {
        $connection->insert('isni_values', ['id' => $index + 1, 'identifier' => $raw], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM isni_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $value = $connection->convertToPHPValue($stored, $name);
        expect($value)->toBeInstanceOf(\Stdnum\Global\Isni::class)->and($value->compact())->toBe($raw);
    }
    expect($connection->convertToPHPValue(null, $name))->toBeNull();
    try {
        $connection->convertToDatabaseValue(\Stdnum\Global\Isrc::parse('USX0A0000000'), $name);
        test()->fail('A recording object retains a separate identity from a public identity.');
    } catch (IdentifierConversionException $error) {
        expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
    }
    $connection->close();
});

it('stores ISWC leading work zeros with the exact generated musical work DBAL type', function (): void {
    expect(class_exists(\Stdnum\Global\Iswc::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_global_iswc';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\GlobalIswcType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE iswc_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    // ISO illustration and independent positive lower-bound body/control, never allocated-work claims.
    foreach (['T0345246801', 'T0000000010'] as $index => $raw) {
        $connection->insert('iswc_values', ['id' => $index + 1, 'identifier' => $raw], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM iswc_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $value = $connection->convertToPHPValue($stored, $name);
        expect($value)->toBeInstanceOf(\Stdnum\Global\Iswc::class)->and($value->compact())->toBe($raw);
    }
    expect($connection->convertToPHPValue(null, $name))->toBeNull();
    try {
        $connection->convertToDatabaseValue(\Stdnum\Global\Isrc::parse('USX0A0000000'), $name);
        test()->fail('A recording object retains a separate identity from a musical work.');
    } catch (IdentifierConversionException $error) {
        expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
    }
    $connection->close();
});

it('stores ISRC designation zeros with the exact generated recording DBAL type', function (): void {
    expect(class_exists(\Stdnum\Global\Isrc::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_global_isrc';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\GlobalIsrcType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE isrc_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach (['00000', '99999'] as $index => $designation) {
        $connection->insert('isrc_values', ['id' => $index + 1, 'identifier' => 'ISRC US-X0A-00-'.$designation], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM isrc_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe('USX0A00'.$designation);
        $value = $connection->convertToPHPValue($stored, $name);
        expect($value)->toBeInstanceOf(\Stdnum\Global\Isrc::class)->and($value->compact())->toBe('USX0A00'.$designation);
    }
    expect($connection->convertToPHPValue(null, $name))->toBeNull();
    try {
        $connection->convertToDatabaseValue(\Stdnum\Global\Isin::parse('DE0001234565'), $name);
        test()->fail('Recording persistence must refuse a selected security object.');
    } catch (IdentifierConversionException $error) {
        expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
    }
    $connection->close();
});

it('stores modern ISMN digits from legacy input with an exact generated DBAL type', function (): void {
    expect(class_exists(\Stdnum\Global\Ismn::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_global_ismn';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\GlobalIsmnType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE ismn_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    $connection->insert('ismn_values', ['id' => 1, 'identifier' => 'M000000001'], ['identifier' => $name]);
    $stored = $connection->fetchOne('SELECT identifier FROM ismn_values WHERE id = 1');
    expect($stored)->toBe('9790000000001');
    $value = $connection->convertToPHPValue($stored, $name);
    expect($value)->toBeInstanceOf(\Stdnum\Global\Ismn::class)->and($value->compact())->toBe('9790000000001')
        ->and($connection->convertToPHPValue(null, $name))->toBeNull();
    foreach ([\Stdnum\Global\Gtin13::parse('9790000000001'), \Stdnum\Global\Isbn13::parse('9780000000002')] as $wrong) {
        try {
            $connection->convertToDatabaseValue($wrong, $name);
            test()->fail('ISMN storage rejects other registered objects.');
        } catch (IdentifierConversionException $error) {
            expect($error->reason)->toBe('wrong_identifier_type')->and($error->getPrevious())->toBeNull();
        }
    }
    $connection->close();
});

it('preserves full GST HST account text and exact generated DBAL identity', function (): void {
    expect(class_exists(\Stdnum\CA\GstHst::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_ca_gst_hst';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\CaGstHstType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE gst_hst_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach (['012345678RT0001', '000000000RT0000', '123456789RT9999'] as $index => $raw) {
        $connection->insert('gst_hst_values', ['id' => $index + 1, 'identifier' => substr($raw, 0, 9).' rt '.substr($raw, 11)], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM gst_hst_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $object = $connection->convertToPHPValue($stored, $name);
        expect($object)->toBeInstanceOf(\Stdnum\CA\GstHst::class)->and($object->compact())->toBe($raw)
            ->and(strlen($object->compact()))->toBe(15);
        $business = $object->toBusinessNumber();
        expect($business->value())->toBe(substr($raw, 0, 9))
            ->and($connection->convertToDatabaseValue($object, $name))->toBe($raw);
    }
    expect($connection->convertToPHPValue(null, $name))->toBeNull();
    foreach ([[\Stdnum\CA\BusinessNumber::parse('012345678'), 'wrong_identifier_type'], ['123456789RT000', 'invalid_length'], ['123456789RP0001', 'invalid_format']] as [$input, $reason]) {
        try {
            $connection->convertToDatabaseValue($input, $name);
            test()->fail('GST HST storage must retain its selected program account.');
        } catch (IdentifierConversionException $error) {
            expect($error->type)->toBe('ca.gst_hst')->and($error->reason)->toBe($reason)
                ->and($error->getPrevious())->toBeNull();
        }
    }
    $connection->close();
});

it('preserves Business Number lexical text and exact generated DBAL identity', function (): void {
    expect(class_exists(\Stdnum\CA\BusinessNumber::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $name = 'stdnum_ca_business_number';
    expect(Type::getType($name))->toBeInstanceOf(\Stdnum\Doctrine\Types\Generated\CaBusinessNumberType::class);
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE bn_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach (['012345678', '000000000', '123456789', '999999999'] as $index => $raw) {
        $connection->insert('bn_values', ['id' => $index + 1, 'identifier' => "\t".$raw.' '], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM bn_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $object = $connection->convertToPHPValue($stored, $name);
        expect($object)->toBeInstanceOf(\Stdnum\CA\BusinessNumber::class)->and($object->compact())->toBe($raw)
            ->and(strlen($object->compact()))->toBe(9);
    }
    expect($connection->convertToPHPValue(null, $name))->toBeNull();
    foreach ([[\Stdnum\CA\Sin::parse('000000018'), 'wrong_identifier_type'], ['12345678', 'invalid_length'], ['123456789 RT 0001', 'invalid_format']] as [$input, $reason]) {
        try {
            $connection->convertToDatabaseValue($input, $name);
            test()->fail('BN storage must retain the selected lexical domain.');
        } catch (IdentifierConversionException $error) {
            expect($error->type)->toBe('ca.business_number')->and($error->reason)->toBe($reason)
                ->and($error->getPrevious())->toBeNull();
        }
    }
    $connection->close();
});

it('preserves Canadian format-only tax number zeros and generated type identity without checksum coercion', function (): void {
    expect(class_exists(\Stdnum\CA\Itn::class))->toBeTrue();
    expect(class_exists(\Stdnum\CA\Ttn::class))->toBeTrue();
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE canadian_tax_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach ([['ca.itn', \Stdnum\CA\Itn::class, \Stdnum\Doctrine\Types\Generated\CaItnType::class, '080000000', 'ca.ttn', '010000000'], ['ca.ttn', \Stdnum\CA\Ttn::class, \Stdnum\Doctrine\Types\Generated\CaTtnType::class, '010000000', 'ca.itn', '080000000']] as $index => [$id, $class, $generated, $raw, $otherId, $otherRaw]) {
        $name = 'stdnum_'.str_replace('.', '_', $id);
        expect(Type::getType($name))->toBeInstanceOf($generated);
        $connection->insert('canadian_tax_values', ['id' => $index + 1, 'identifier' => "\t".$raw.' '], ['identifier' => $name]);
        $stored = $connection->fetchOne('SELECT identifier FROM canadian_tax_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $object = $connection->convertToPHPValue($stored, $name);
        expect($object)->toBeInstanceOf($class)->and($object->compact())->toBe($raw)
            ->and($object instanceof \Stdnum\Contract\Fakeable)->toBeTrue()
            ->and($connection->convertToPHPValue(null, $name))->toBeNull();
        foreach ([[(new IdentifierCodec($otherId))->parse($otherRaw), 'wrong_identifier_type'], ['020000000', 'invalid_component'], ['08000000', 'invalid_length'], ['08-0000000', 'invalid_format']] as [$input, $reason]) {
            try {
                $connection->convertToDatabaseValue($input, $name);
                test()->fail('The selected Canadian tax type must not coerce another identifier.');
            } catch (IdentifierConversionException $error) {
                expect($error->type)->toBe($id)->and($error->reason)->toBe($reason)->and($error->getPrevious())->toBeNull();
            }
        }
    }
    $connection->close();
});

it('stores eight and nine TFN digits as distinct complete text and refuses foreign objects', function (): void {
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $connection->executeStatement('CREATE TABLE tfn_values (id INTEGER PRIMARY KEY, identifier VARCHAR(128) NULL)');
    foreach ([['000 000 13', '00000013'], ['000 000 019', '000000019']] as $index => [$input, $raw]) {
        $connection->insert('tfn_values', ['id' => $index + 1, 'identifier' => $input], ['identifier' => 'stdnum_au_tfn']);
        $stored = $connection->fetchOne('SELECT identifier FROM tfn_values WHERE id = ?', [$index + 1]);
        expect($stored)->toBe($raw);
        $object = $connection->convertToPHPValue($stored, 'stdnum_au_tfn');
        expect($object)->toBeInstanceOf(\Stdnum\AU\Tfn::class)->and($object->compact())->toBe($raw);
    }
    expect($connection->convertToPHPValue(null, 'stdnum_au_tfn'))->toBeNull()
        ->and(fn () => $connection->convertToDatabaseValue(\Stdnum\CA\Sin::parse('123456782'), 'stdnum_au_tfn'))->toThrow(IdentifierConversionException::class)
        ->and(fn () => $connection->convertToPHPValue('000000013', 'stdnum_au_tfn'))->toThrow(IdentifierConversionException::class);
    $connection->close();
});

it('runs real SQLite binding conversion null and invalid-storage contracts for every registered type', function (string $class, array $sample): void {
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $id = Registry::idFor($class);
    $name = 'stdnum_'.str_replace('.', '_', $id);
    $schema = new Schema();
    $table = $schema->createTable('values_table');
    $table->addColumn('id', 'integer');
    $table->setPrimaryKey(['id']);
    $table->addColumn('identifier', $name, ['notnull' => false]);
    foreach ($schema->toSql($connection->getDatabasePlatform()) as $sql) {
        $connection->executeStatement($sql);
    }
    $connection->insert('values_table', ['id' => 1, 'identifier' => $sample['normalized']], ['identifier' => $name]);
    $object = (new IdentifierCodec($class))->parse($sample['valid']);
    $connection->insert('values_table', ['id' => 2, 'identifier' => $object], ['identifier' => $name]);
    $connection->insert('values_table', ['id' => 3, 'identifier' => null], ['identifier' => $name]);
    $values = $connection->fetchFirstColumn('SELECT identifier FROM values_table ORDER BY id');
    expect($values)->toBe([$sample['canonical'], $sample['canonical'], null]);
    foreach (array_slice($values, 0, 2) as $value) {
        $hydrated = $connection->convertToPHPValue($value, $name);
        expect($hydrated::class)->toBe($class)->and($hydrated->compact())->toBe($sample['canonical']);
    }
    expect($connection->executeQuery('SELECT ?', [$object], [$name])->fetchOne())->toBe($sample['canonical']);
    $statement = $connection->prepare('SELECT ?');
    $statement->bindValue(1, $object, $name);
    expect($statement->executeQuery()->fetchOne())->toBe($sample['canonical']);
    expect(fn () => $connection->insert('values_table', ['id' => 4, 'identifier' => $sample['invalid']], ['identifier' => $name]))->toThrow(IdentifierConversionException::class);
    $connection->executeStatement('UPDATE values_table SET identifier = ? WHERE id = 1', [$sample['invalid']]);
    $stored = $connection->fetchOne('SELECT identifier FROM values_table WHERE id = 1');
    expect(fn () => $connection->convertToPHPValue($stored, $name))->toThrow(IdentifierConversionException::class);
    $connection->executeStatement('CREATE TABLE required_value (identifier VARCHAR(128) NOT NULL)');
    expect(fn () => $connection->insert('required_value', ['identifier' => null], ['identifier' => $name]))->toThrow(NotNullConstraintViolationException::class);
    $connection->close();
})->with($applicationRows);

it('creates introspects compares migrates and recompares the complete SQLite identifier schema', function (): void {
    IdentifierTypeRegistry::registerAll();
    $connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    $schema = new Schema();
    $table = $schema->createTable('identifier_schema');
    foreach (Registry::all() as $entry) {
        $column = str_replace('.', '_', $entry['id']);
        $table->addColumn($column, 'stdnum_'.$column, ['length' => 128, 'notnull' => false]);
    }
    expect($table->getColumns())->toHaveCount(count(IdentifierSamples::all()));
    $platform = $connection->getDatabasePlatform();
    foreach ($schema->toSql($platform) as $sql) {
        $connection->executeStatement($sql);
    }
    $manager = $connection->createSchemaManager();
    $actual = $manager->introspectSchema();
    expect($actual->getTable('identifier_schema')->getColumns())->toHaveCount(count(IdentifierSamples::all()));
    $comparator = $manager->createComparator();
    expect($platform->getAlterSchemaSQL($comparator->compareSchemas($actual, $schema)))->toBe([]);
    // SQLite DBAL 3 keeps DC2Type comments. DBAL 4 removed them and retains VARCHAR.
    $customTypesRetained = method_exists(Type::class, 'requiresSQLCommentHint');
    foreach ($actual->getTable('identifier_schema')->getColumns() as $column) {
        $name = $column->getName();
        $expected = $customTypesRetained ? 'stdnum_'.$name : 'string';
        expect(Type::getTypeRegistry()->lookupName($column->getType()))->toBe($expected);
        expect($column->getLength())->toBe(128);
    }
    $target = clone $schema;
    $target->getTable('identifier_schema')->addColumn('application_note', 'string', ['length' => 32, 'notnull' => false]);
    $migration = $platform->getAlterSchemaSQL($comparator->compareSchemas($actual, $target));
    expect($migration)->not->toBe([]);
    if (class_exists(\Doctrine\Migrations\AbstractMigration::class)) {
        $factory = \Doctrine\Migrations\DependencyFactory::fromConnection(
            new \Doctrine\Migrations\Configuration\Migration\ConfigurationArray([]),
            new \Doctrine\Migrations\Configuration\Connection\ExistingConnection($connection),
        );
        $factory->getMetadataStorage()->ensureInitialized();
        $applicationMigration = new class ($connection, new \Psr\Log\NullLogger()) extends \Doctrine\Migrations\AbstractMigration {
            public function up(Schema $schema): void
            {
                $schema->getTable('identifier_schema')->addColumn('application_note', 'string', ['length' => 32, 'notnull' => false]);
            }
        };
        $version = new \Doctrine\Migrations\Version\Version('ApplicationNoteMigration');
        $plan = new \Doctrine\Migrations\Metadata\MigrationPlan($version, $applicationMigration, \Doctrine\Migrations\Version\Direction::UP);
        $results = $factory->getMigrator()->migrate(
            new \Doctrine\Migrations\Metadata\MigrationPlanList([$plan], \Doctrine\Migrations\Version\Direction::UP),
            new \Doctrine\Migrations\MigratorConfiguration(),
        );
        expect($results)->toHaveCount(1);
        expect($plan->getResult()->hasError())->toBeFalse();
        expect($plan->getResult()->hasSql())->toBeTrue();
        expect($connection->fetchOne('SELECT COUNT(*) FROM doctrine_migration_versions'))->toBe(1);
        $after = $manager->introspectSchema();
        $after->dropTable('doctrine_migration_versions');
        expect($platform->getAlterSchemaSQL($comparator->compareSchemas($after, $target)))->toBe([]);
    } else {
        foreach ($migration as $sql) {
            $connection->executeStatement($sql);
        }
        expect($platform->getAlterSchemaSQL($comparator->compareSchemas($manager->introspectSchema(), $target)))->toBe([]);
    }
    $connection->close();
});
