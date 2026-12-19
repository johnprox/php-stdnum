<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Fakeable;
use Stdnum\InvalidNumberException;
use Stdnum\Registry\Registry;

/*
 * The faker contract (Deterministic generation and time), enforced on every registered `Fakeable` type.
 *
 * `Stdnum\Contract\Fakeable` can declare only the zero-argument `fake()`: each type's
 * own options come first and differ, and a PHP interface cannot require named
 * parameters. So the convention — `seed` and `now` on every faker, one error contract
 * for an impossible request — is checked here, by reflection over the registry. The
 * populations carry their expected size, so a new faker fails these tests until it is
 * counted, and a type that silently stops being a faker fails them too.
 */

/** @return list<class-string> every registered class implementing Fakeable */
function fakeableClasses(): array
{
    Registry::flush();
    $classes = [];
    foreach (Registry::all() as $entry) {
        if (is_subclass_of($entry['class'], Fakeable::class)) {
            $classes[] = $entry['class'];
        }
    }
    sort($classes);

    return $classes;
}

/** @return array<string, ReflectionParameter> the named parameters of $class::fake() */
function fakeParameters(string $class): array
{
    $parameters = [];
    foreach ((new ReflectionMethod($class, 'fake'))->getParameters() as $parameter) {
        $parameters[$parameter->getName()] = $parameter;
    }

    return $parameters;
}

/** @return list<class-string> the Fakeable classes whose fake() takes every named option in $options */
function fakeableWith(string ...$options): array
{
    return array_values(array_filter(
        fakeableClasses(),
        static fn (string $class): bool => array_diff($options, array_keys(fakeParameters($class))) === [],
    ));
}

/** Whether the type's check() takes a reference instant. */
function checkTakesNow(string $class): bool
{
    foreach ((new ReflectionMethod($class, 'check'))->getParameters() as $parameter) {
        if ($parameter->getName() === 'now') {
            return true;
        }
    }

    return false;
}

/**
 * Every refusal message $fake throws for the seeds, or the first non-refusal it met.
 *
 * @param Closure(int): mixed $fake
 *
 * @return array{list<string>, list<string>} [distinct InvalidArgumentException messages, anything else]
 */
function refusalsOver(Closure $fake, int $seeds): array
{
    $messages = [];
    $other = [];
    for ($seed = 0; $seed < $seeds; $seed++) {
        try {
            $other[] = sprintf('seed %d returned %s', $seed, (string) $fake($seed));
        } catch (InvalidArgumentException $e) {
            $messages[$e->getMessage()] = true;
        } catch (Throwable $e) {
            $other[] = sprintf('seed %d threw %s: %s', $seed, $e::class, $e->getMessage());
        }
    }

    return [array_keys($messages), $other];
}

it('counts every Fakeable type', function (): void {
    expect(fakeableClasses())->toBe([
        Stdnum\AD\CodiPostal::class,
        Stdnum\AD\Nrt::class,
        Stdnum\AD\Passport::class,
        Stdnum\AE\EmiratesId::class,
        Stdnum\AE\Trn::class,
        Stdnum\AF\Passport::class,
        Stdnum\AF\Postcode::class,
        Stdnum\AF\Tin::class,
        Stdnum\AG\Passport::class,
        Stdnum\AI\Postcode::class,
        Stdnum\AI\Tin::class,
        Stdnum\AL\KodiPostar::class,
        Stdnum\AL\Nipt::class,
        Stdnum\AL\Passport::class,
        Stdnum\AM\Passport::class,
        Stdnum\AM\Postcode::class,
        Stdnum\AM\Tin::class,
        Stdnum\AO\Bi::class,
        Stdnum\AO\Nif::class,
        Stdnum\AO\Passport::class,
        Stdnum\AR\Cbu::class,
        Stdnum\AR\Cpa::class,
        Stdnum\AR\Cuit::class,
        Stdnum\AR\Cvu::class,
        Stdnum\AR\Dni::class,
        Stdnum\AR\Passport::class,
        Stdnum\AT\Firmenbuchnummer::class,
        Stdnum\AT\Passport::class,
        Stdnum\AT\Postleitzahl::class,
        Stdnum\AT\Tin::class,
        Stdnum\AT\Vat::class,
        Stdnum\AT\Vnr::class,
        Stdnum\AU\Abn::class,
        Stdnum\AU\Acn::class,
        Stdnum\AU\Arbn::class,
        Stdnum\AU\Bsb::class,
        Stdnum\AU\Passport::class,
        Stdnum\AU\Postcode::class,
        Stdnum\AU\Tfn::class,
        Stdnum\AW\Persoonsnummer::class,
        Stdnum\AZ\Fin::class,
        Stdnum\AZ\Passport::class,
        Stdnum\AZ\Postcode::class,
        Stdnum\AZ\Voen::class,
        Stdnum\BA\Jib::class,
        Stdnum\BA\Jmbg::class,
        Stdnum\BA\Passport::class,
        Stdnum\BA\PostanskiBroj::class,
        Stdnum\BA\Vat::class,
        Stdnum\BB\PostalCode::class,
        Stdnum\BB\Tin::class,
        Stdnum\BD\Nid::class,
        Stdnum\BD\Postcode::class,
        Stdnum\BE\Bis::class,
        Stdnum\BE\Eid::class,
        Stdnum\BE\OgmVcs::class,
        Stdnum\BE\Passport::class,
        Stdnum\BE\Postcode::class,
        Stdnum\BE\Rrn::class,
        Stdnum\BE\Vat::class,
        Stdnum\BF\CodePostal::class,
        Stdnum\BG\Egn::class,
        Stdnum\BG\Passport::class,
        Stdnum\BG\Pnf::class,
        Stdnum\BG\Postcode::class,
        Stdnum\BG\Vat::class,
        Stdnum\BH\Postcode::class,
        Stdnum\BH\Vat::class,
        Stdnum\BM\PostalCode::class,
        Stdnum\BN\Poskod::class,
        Stdnum\BO\Ci::class,
        Stdnum\BR\Cep::class,
        Stdnum\BR\Cnpj::class,
        Stdnum\BR\Cpf::class,
        Stdnum\BR\Nis::class,
        Stdnum\BR\Passport::class,
        Stdnum\BS\Passport::class,
        Stdnum\BT\PostalCode::class,
        Stdnum\BY\Passport::class,
        Stdnum\BY\Postcode::class,
        Stdnum\BY\Unp::class,
        Stdnum\BZ\Passport::class,
        Stdnum\BZ\Tin::class,
        Stdnum\CA\BcPhn::class,
        Stdnum\CA\BcPst::class,
        Stdnum\CA\BusinessNumber::class,
        Stdnum\CA\GstHst::class,
        Stdnum\CA\Itn::class,
        Stdnum\CA\Passport::class,
        Stdnum\CA\PostalCode::class,
        Stdnum\CA\Qst::class,
        Stdnum\CA\Sin::class,
        Stdnum\CA\TrustAccountNumber::class,
        Stdnum\CA\Ttn::class,
        Stdnum\CD\CodePostal::class,
        Stdnum\CH\Passport::class,
        Stdnum\CH\Plz::class,
        Stdnum\CH\QrReference::class,
        Stdnum\CH\Uid::class,
        Stdnum\CH\Vat::class,
        Stdnum\CI\Passport::class,
        Stdnum\CK\Rmd::class,
        Stdnum\CL\CodigoPostal::class,
        Stdnum\CL\Passport::class,
        Stdnum\CL\Rut::class,
        Stdnum\CN\Passport::class,
        Stdnum\CN\PostalCode::class,
        Stdnum\CN\Ric::class,
        Stdnum\CN\Uscc::class,
        Stdnum\CO\CodigoPostal::class,
        Stdnum\CO\Nit::class,
        Stdnum\CO\Nuip::class,
        Stdnum\CO\Passport::class,
        Stdnum\CR\CodigoPostal::class,
        Stdnum\CR\Cpf::class,
        Stdnum\CR\Cpj::class,
        Stdnum\CR\Dimex::class,
        Stdnum\CR\Passport::class,
        Stdnum\CU\CodigoPostal::class,
        Stdnum\CU\Ni::class,
        Stdnum\CU\Passport::class,
        Stdnum\CV\CodigoPostal::class,
        Stdnum\CW\Crib::class,
        Stdnum\CY\Passport::class,
        Stdnum\CY\PostalCode::class,
        Stdnum\CY\Vat::class,
        Stdnum\CZ\BankAccount::class,
        Stdnum\CZ\Ico::class,
        Stdnum\CZ\Passport::class,
        Stdnum\CZ\Psc::class,
        Stdnum\CZ\Rc::class,
        Stdnum\CZ\Vat::class,
        Stdnum\DE\IdNr::class,
        Stdnum\DE\LeitwegId::class,
        Stdnum\DE\Passport::class,
        Stdnum\DE\Personalausweis::class,
        Stdnum\DE\Postleitzahl::class,
        Stdnum\DE\Steuernummer::class,
        Stdnum\DE\Svnr::class,
        Stdnum\DE\Vat::class,
        Stdnum\DE\WIdNr::class,
        Stdnum\DE\Wkn::class,
        Stdnum\DJ\CodePostal::class,
        Stdnum\DK\Cpr::class,
        Stdnum\DK\Passport::class,
        Stdnum\DK\Postnummer::class,
        Stdnum\DK\Vat::class,
        Stdnum\DM\Passport::class,
        Stdnum\DO\Cedula::class,
        Stdnum\DO\CodigoPostal::class,
        Stdnum\DO\Ncf::class,
        Stdnum\DO\Passport::class,
        Stdnum\DO\Rnc::class,
        Stdnum\DZ\CodePostal::class,
        Stdnum\DZ\Nif::class,
        Stdnum\DZ\Passport::class,
        Stdnum\EC\Ci::class,
        Stdnum\EC\CodigoPostal::class,
        Stdnum\EC\Passport::class,
        Stdnum\EC\Ruc::class,
        Stdnum\EE\Isikukood::class,
        Stdnum\EE\Passport::class,
        Stdnum\EE\Registrikood::class,
        Stdnum\EE\Sihtnumber::class,
        Stdnum\EE\Vat::class,
        Stdnum\EG\NationalId::class,
        Stdnum\EG\Passport::class,
        Stdnum\EG\Postcode::class,
        Stdnum\EG\Tn::class,
        Stdnum\ES\Cae::class,
        Stdnum\ES\Ccc::class,
        Stdnum\ES\Cups::class,
        Stdnum\ES\Dni::class,
        Stdnum\ES\Nss::class,
        Stdnum\ES\Passport::class,
        Stdnum\ES\PostalCode::class,
        Stdnum\ES\ReferenciaCatastral::class,
        Stdnum\ES\Vat::class,
        Stdnum\ET\Postcode::class,
        Stdnum\EU\Banknote::class,
        Stdnum\EU\EcNumber::class,
        Stdnum\EU\Eori::class,
        Stdnum\EU\Excise::class,
        Stdnum\EU\NaceRev2::class,
        Stdnum\EU\NaceRev21::class,
        Stdnum\EU\Oss::class,
        Stdnum\EU\Vat::class,
        Stdnum\FI\AssociationId::class,
        Stdnum\FI\Hetu::class,
        Stdnum\FI\Passport::class,
        Stdnum\FI\Postinumero::class,
        Stdnum\FI\Vat::class,
        Stdnum\FI\Veronumero::class,
        Stdnum\FI\Ytunnus::class,
        Stdnum\FJ\Passport::class,
        Stdnum\FJ\Tin::class,
        Stdnum\FO\Postnummar::class,
        Stdnum\FO\Vn::class,
        Stdnum\FR\CodePostal::class,
        Stdnum\FR\Nif::class,
        Stdnum\FR\Nir::class,
        Stdnum\FR\Passport::class,
        Stdnum\FR\Siren::class,
        Stdnum\FR\Siret::class,
        Stdnum\FR\Vat::class,
        Stdnum\GB\CompanyNumber::class,
        Stdnum\GB\Nhs::class,
        Stdnum\GB\Nino::class,
        Stdnum\GB\Passport::class,
        Stdnum\GB\Postcode::class,
        Stdnum\GB\SortCode::class,
        Stdnum\GB\Upn::class,
        Stdnum\GB\Utr::class,
        Stdnum\GB\Vat::class,
        Stdnum\GD\Passport::class,
        Stdnum\GD\Tin::class,
        Stdnum\GE\Nid::class,
        Stdnum\GE\Passport::class,
        Stdnum\GE\Postcode::class,
        Stdnum\GH\OrganisationalTin::class,
        Stdnum\GH\Passport::class,
        Stdnum\GH\Postcode::class,
        Stdnum\GN\Nifp::class,
        Stdnum\GR\Amka::class,
        Stdnum\GR\Passport::class,
        Stdnum\GR\Tk::class,
        Stdnum\GR\Vat::class,
        Stdnum\GT\CodigoPostal::class,
        Stdnum\GT\Cui::class,
        Stdnum\GT\Nit::class,
        Stdnum\GT\Passport::class,
        Stdnum\GW\Postcode::class,
        Stdnum\GY\Passport::class,
        Stdnum\GY\Postcode::class,
        Stdnum\Global\AirWaybill::class,
        Stdnum\Global\Bic::class,
        Stdnum\Global\Cfi::class,
        Stdnum\Global\Cusip::class,
        Stdnum\Global\Doi::class,
        Stdnum\Global\Duns::class,
        Stdnum\Global\Eid::class,
        Stdnum\Global\Eui48::class,
        Stdnum\Global\Figi::class,
        Stdnum\Global\Gln::class,
        Stdnum\Global\Grid::class,
        Stdnum\Global\Gtin12::class,
        Stdnum\Global\Gtin13::class,
        Stdnum\Global\Gtin14::class,
        Stdnum\Global\Gtin8::class,
        Stdnum\Global\Iban::class,
        Stdnum\Global\Iccid::class,
        Stdnum\Global\Imei::class,
        Stdnum\Global\Imeisv::class,
        Stdnum\Global\Imo::class,
        Stdnum\Global\Imsi::class,
        Stdnum\Global\Isan::class,
        Stdnum\Global\Isbn10::class,
        Stdnum\Global\Isbn13::class,
        Stdnum\Global\Isil::class,
        Stdnum\Global\Isin::class,
        Stdnum\Global\Ismn::class,
        Stdnum\Global\Isni::class,
        Stdnum\Global\Iso6346::class,
        Stdnum\Global\Isrc::class,
        Stdnum\Global\Issn::class,
        Stdnum\Global\Iswc::class,
        Stdnum\Global\Lei::class,
        Stdnum\Global\Mic::class,
        Stdnum\Global\Orcid::class,
        Stdnum\Global\PaymentCardPan::class,
        Stdnum\Global\RfCreditorReference::class,
        Stdnum\Global\Ror::class,
        Stdnum\Global\Sedol::class,
        Stdnum\Global\SepaCreditorIdentifier::class,
        Stdnum\Global\Sscc::class,
        Stdnum\Global\Uetr::class,
        Stdnum\Global\Upi::class,
        Stdnum\Global\Vin::class,
        Stdnum\Global\Visan::class,
        Stdnum\HK\Brn::class,
        Stdnum\HK\Hkid::class,
        Stdnum\HN\CodigoPostal::class,
        Stdnum\HR\Passport::class,
        Stdnum\HR\PostanskiBroj::class,
        Stdnum\HR\Vat::class,
        Stdnum\HT\CodePostal::class,
        Stdnum\HT\Passport::class,
        Stdnum\HU\Adoazonosito::class,
        Stdnum\HU\Iranyitoszam::class,
        Stdnum\HU\Passport::class,
        Stdnum\HU\Vat::class,
        Stdnum\ID\KodePos::class,
        Stdnum\ID\Nik::class,
        Stdnum\ID\Npwp::class,
        Stdnum\IE\CroCompanyNumber::class,
        Stdnum\IE\Eircode::class,
        Stdnum\IE\Passport::class,
        Stdnum\IE\Pps::class,
        Stdnum\IE\Vat::class,
        Stdnum\IL\Hp::class,
        Stdnum\IL\Idnr::class,
        Stdnum\IL\Mikud::class,
        Stdnum\IN\Aadhaar::class,
        Stdnum\IN\Cin::class,
        Stdnum\IN\Din::class,
        Stdnum\IN\Epic::class,
        Stdnum\IN\Gstin::class,
        Stdnum\IN\Ifsc::class,
        Stdnum\IN\Llpin::class,
        Stdnum\IN\Pan::class,
        Stdnum\IN\Passport::class,
        Stdnum\IN\Pin::class,
        Stdnum\IN\Tan::class,
        Stdnum\IN\Udyam::class,
        Stdnum\IQ\Postcode::class,
        Stdnum\IR\Passport::class,
        Stdnum\IR\Postcode::class,
        Stdnum\IS\Kennitala::class,
        Stdnum\IS\Postnumer::class,
        Stdnum\IS\Vsk::class,
        Stdnum\IT\Aic::class,
        Stdnum\IT\Cap::class,
        Stdnum\IT\CodiceFiscale\CodiceFiscale::class,
        Stdnum\IT\PartitaIva\PartitaIva::class,
        Stdnum\IT\Passport::class,
        Stdnum\JM\Passport::class,
        Stdnum\JM\Trn::class,
        Stdnum\JO\Postcode::class,
        Stdnum\JP\CorporateNumber::class,
        Stdnum\JP\InvoiceRegistrationNumber::class,
        Stdnum\JP\Passport::class,
        Stdnum\JP\Postcode::class,
        Stdnum\KE\Pin::class,
        Stdnum\KE\Postcode::class,
        Stdnum\KG\Postcode::class,
        Stdnum\KH\Passport::class,
        Stdnum\KH\PostalCode::class,
        Stdnum\KI\Postcode::class,
        Stdnum\KM\CodePostal::class,
        Stdnum\KN\PostalCode::class,
        Stdnum\KR\Brn::class,
        Stdnum\KR\Passport::class,
        Stdnum\KR\PostalCode::class,
        Stdnum\KW\Postcode::class,
        Stdnum\KY\Postcode::class,
        Stdnum\KZ\Passport::class,
        Stdnum\KZ\Postcode::class,
        Stdnum\LA\Passport::class,
        Stdnum\LA\Postcode::class,
        Stdnum\LB\Passport::class,
        Stdnum\LB\Postcode::class,
        Stdnum\LC\Postcode::class,
        Stdnum\LI\Passport::class,
        Stdnum\LI\Peid::class,
        Stdnum\LK\Nic::class,
        Stdnum\LK\Passport::class,
        Stdnum\LK\Postcode::class,
        Stdnum\LR\Postcode::class,
        Stdnum\LS\Postcode::class,
        Stdnum\LT\AsmensKodas::class,
        Stdnum\LT\Passport::class,
        Stdnum\LT\PastoKodas::class,
        Stdnum\LT\Vat::class,
        Stdnum\LU\CodePostal::class,
        Stdnum\LU\LegalMatricule::class,
        Stdnum\LU\Matricule::class,
        Stdnum\LU\Passport::class,
        Stdnum\LU\Vat::class,
        Stdnum\LV\Passport::class,
        Stdnum\LV\PastaIndekss::class,
        Stdnum\LV\PersonasKods::class,
        Stdnum\LV\Vat::class,
        Stdnum\MA\CodePostal::class,
        Stdnum\MA\Ice::class,
        Stdnum\MD\CodPostal::class,
        Stdnum\MD\Idno::class,
        Stdnum\MD\Passport::class,
        Stdnum\ME\Jmbg::class,
        Stdnum\ME\Passport::class,
        Stdnum\ME\Pib::class,
        Stdnum\ME\PostanskiBroj::class,
        Stdnum\MG\CodePostal::class,
        Stdnum\MK\Edb::class,
        Stdnum\MK\Jmbg::class,
        Stdnum\MK\PostenskiBroj::class,
        Stdnum\MM\Postcode::class,
        Stdnum\MN\Postcode::class,
        Stdnum\MS\Postcode::class,
        Stdnum\MT\IdentityCard::class,
        Stdnum\MT\Passport::class,
        Stdnum\MT\Postcode::class,
        Stdnum\MT\Vat::class,
        Stdnum\MU\Nid::class,
        Stdnum\MU\Postcode::class,
        Stdnum\MV\Postcode::class,
        Stdnum\MW\Postcode::class,
        Stdnum\MX\Clabe::class,
        Stdnum\MX\CodigoPostal::class,
        Stdnum\MX\Curp::class,
        Stdnum\MX\Passport::class,
        Stdnum\MX\Rfc::class,
        Stdnum\MY\Nric::class,
        Stdnum\MY\Passport::class,
        Stdnum\MY\Poskod::class,
        Stdnum\MZ\Bi::class,
        Stdnum\MZ\Cep::class,
        Stdnum\MZ\Nuit::class,
        Stdnum\NA\Postcode::class,
        Stdnum\NE\CodePostal::class,
        Stdnum\NG\JtbTin::class,
        Stdnum\NG\Nin::class,
        Stdnum\NG\Passport::class,
        Stdnum\NG\Postcode::class,
        Stdnum\NG\Rc::class,
        Stdnum\NI\CodigoPostal::class,
        Stdnum\NL\Brin::class,
        Stdnum\NL\Bsn::class,
        Stdnum\NL\Kvk::class,
        Stdnum\NL\Onderwijsnummer::class,
        Stdnum\NL\Passport::class,
        Stdnum\NL\Postcode::class,
        Stdnum\NL\Rsin::class,
        Stdnum\NL\Vat::class,
        Stdnum\NO\DNummer::class,
        Stdnum\NO\Fodselsnummer::class,
        Stdnum\NO\Kontonummer::class,
        Stdnum\NO\Organisasjonsnummer::class,
        Stdnum\NO\Passport::class,
        Stdnum\NO\Postnummer::class,
        Stdnum\NO\Vat::class,
        Stdnum\NP\Nid::class,
        Stdnum\NP\PostalCode::class,
        Stdnum\NR\Postcode::class,
        Stdnum\NU\Postcode::class,
        Stdnum\NZ\BankAccount::class,
        Stdnum\NZ\Ird::class,
        Stdnum\NZ\Passport::class,
        Stdnum\NZ\Postcode::class,
        Stdnum\OM\Postcode::class,
        Stdnum\OM\Vatin::class,
        Stdnum\PE\Ce::class,
        Stdnum\PE\Cpn::class,
        Stdnum\PE\Cui::class,
        Stdnum\PE\Passport::class,
        Stdnum\PE\Ruc::class,
        Stdnum\PG\PostalCode::class,
        Stdnum\PH\Passport::class,
        Stdnum\PH\Pcn::class,
        Stdnum\PH\Tin::class,
        Stdnum\PH\ZipCode::class,
        Stdnum\PK\Cnic::class,
        Stdnum\PK\Ntn::class,
        Stdnum\PK\Passport::class,
        Stdnum\PK\Postcode::class,
        Stdnum\PL\Krs::class,
        Stdnum\PL\Passport::class,
        Stdnum\PL\Pesel\Pesel::class,
        Stdnum\PL\Pna::class,
        Stdnum\PL\Regon::class,
        Stdnum\PL\Vat::class,
        Stdnum\PS\Postcode::class,
        Stdnum\PT\CitizenCard::class,
        Stdnum\PT\CodigoPostal::class,
        Stdnum\PT\Passport::class,
        Stdnum\PT\Vat::class,
        Stdnum\PY\Cedula::class,
        Stdnum\PY\CodigoPostal::class,
        Stdnum\PY\Passport::class,
        Stdnum\PY\Ruc::class,
        Stdnum\QA\Passport::class,
        Stdnum\RO\CaenRev2::class,
        Stdnum\RO\CaenRev3::class,
        Stdnum\RO\Cnp\Cnp::class,
        Stdnum\RO\CodPostal::class,
        Stdnum\RO\Nif::class,
        Stdnum\RO\Onrc::class,
        Stdnum\RO\Passport::class,
        Stdnum\RO\Vat::class,
        Stdnum\RS\Jmbg::class,
        Stdnum\RS\Pak::class,
        Stdnum\RS\Passport::class,
        Stdnum\RS\Pib::class,
        Stdnum\RU\Inn::class,
        Stdnum\RU\Ogrn::class,
        Stdnum\RU\Passport::class,
        Stdnum\RU\Postcode::class,
        Stdnum\SA\NationalId::class,
        Stdnum\SA\Passport::class,
        Stdnum\SA\PostalCode::class,
        Stdnum\SC\Tin::class,
        Stdnum\SD\Postcode::class,
        Stdnum\SE\Orgnr::class,
        Stdnum\SE\Passport::class,
        Stdnum\SE\Personnummer::class,
        Stdnum\SE\Postnummer::class,
        Stdnum\SE\Samordningsnummer::class,
        Stdnum\SE\Vat::class,
        Stdnum\SG\Passport::class,
        Stdnum\SG\PostalCode::class,
        Stdnum\SG\Uen::class,
        Stdnum\SI\Emso::class,
        Stdnum\SI\Maticna::class,
        Stdnum\SI\Passport::class,
        Stdnum\SI\PostnaStevilka::class,
        Stdnum\SI\Vat::class,
        Stdnum\SK\Ico::class,
        Stdnum\SK\Passport::class,
        Stdnum\SK\Psc::class,
        Stdnum\SK\Rc::class,
        Stdnum\SK\Vat::class,
        Stdnum\SM\Coe::class,
        Stdnum\SM\Passport::class,
        Stdnum\SN\CodePostal::class,
        Stdnum\SN\Ninea::class,
        Stdnum\SN\Passport::class,
        Stdnum\SV\CodigoPostal::class,
        Stdnum\SV\Nit::class,
        Stdnum\SV\Passport::class,
        Stdnum\SZ\Postcode::class,
        Stdnum\TH\Moa::class,
        Stdnum\TH\Passport::class,
        Stdnum\TH\Pin::class,
        Stdnum\TH\Postcode::class,
        Stdnum\TJ\Passport::class,
        Stdnum\TJ\Postcode::class,
        Stdnum\TL\CodigoPostal::class,
        Stdnum\TM\Postcode::class,
        Stdnum\TN\CodePostal::class,
        Stdnum\TN\Mf::class,
        Stdnum\TN\Passport::class,
        Stdnum\TR\Mersis::class,
        Stdnum\TR\Passport::class,
        Stdnum\TR\PostaKodu::class,
        Stdnum\TR\TcKimlik::class,
        Stdnum\TR\Vkn::class,
        Stdnum\TT\Bir::class,
        Stdnum\TT\Passport::class,
        Stdnum\TT\PostalCode::class,
        Stdnum\TV\Postcode::class,
        Stdnum\TW\Natid::class,
        Stdnum\TW\Passport::class,
        Stdnum\TW\TaxCode::class,
        Stdnum\TW\Ubn::class,
        Stdnum\TW\Ui::class,
        Stdnum\TW\ZipCode::class,
        Stdnum\TZ\Nin::class,
        Stdnum\TZ\Passport::class,
        Stdnum\TZ\Postcode::class,
        Stdnum\UA\Edrpou::class,
        Stdnum\UA\Passport::class,
        Stdnum\UA\Postcode::class,
        Stdnum\UA\Rntrc::class,
        Stdnum\UG\Passport::class,
        Stdnum\UG\Postcode::class,
        Stdnum\US\Atin::class,
        Stdnum\US\Cage::class,
        Stdnum\US\Ein::class,
        Stdnum\US\Itin::class,
        Stdnum\US\Mbi::class,
        Stdnum\US\Naics2022::class,
        Stdnum\US\Npi::class,
        Stdnum\US\Passport::class,
        Stdnum\US\Ptin::class,
        Stdnum\US\Rtn::class,
        Stdnum\US\Ssn::class,
        Stdnum\US\Uei::class,
        Stdnum\US\ZipCode::class,
        Stdnum\UY\Cedula::class,
        Stdnum\UY\CodigoPostal::class,
        Stdnum\UY\Nie::class,
        Stdnum\UY\Passport::class,
        Stdnum\UY\Rut::class,
        Stdnum\UZ\Passport::class,
        Stdnum\UZ\Postcode::class,
        Stdnum\VC\Postcode::class,
        Stdnum\VE\Passport::class,
        Stdnum\VE\Rif::class,
        Stdnum\VE\ZonaPostal::class,
        Stdnum\VG\Postcode::class,
        Stdnum\VN\Mst::class,
        Stdnum\VN\Passport::class,
        Stdnum\VN\PostalCode::class,
        Stdnum\WS\Passport::class,
        Stdnum\WS\Postcode::class,
        Stdnum\XK\Passport::class,
        Stdnum\XK\Postcode::class,
        Stdnum\YE\Passport::class,
        Stdnum\ZA\EnterpriseRegistrationNumber::class,
        Stdnum\ZA\Idnr::class,
        Stdnum\ZA\Passport::class,
        Stdnum\ZA\Postcode::class,
        Stdnum\ZA\Tin::class,
        Stdnum\ZA\Vat::class,
        Stdnum\ZM\Passport::class,
    ]);
});

it('distinguishes year selectors from birth date options on the two registration generators', function (): void {
    expect(fakeableWith('year'))->toBe([Stdnum\LU\LegalMatricule::class])
        ->and(fakeableWith('registrationYear'))->toBe([Stdnum\MT\IdentityCard::class]);
    $now = new DateTimeImmutable('2026-06-15');
    expect(substr(Stdnum\LU\LegalMatricule::fake(seed: 42, now: $now)->value(), 0, 4))->toBe('2026')
        ->and(substr(Stdnum\MT\IdentityCard::fake(seed: 42, now: $now)->value(), 5))->toBe('26L');
    expect(fn () => Stdnum\LU\LegalMatricule::fake(birthDate: $now))->toThrow(Error::class)
        ->and(fn () => Stdnum\MT\IdentityCard::fake(birthDate: $now))->toThrow(Error::class);
});

it('gives every Fakeable type a named seed and a named now, both nullable and defaulting to null', function (): void {
    $wrong = [];
    foreach (fakeableClasses() as $class) {
        $parameters = fakeParameters($class);
        foreach (['seed' => 'int', 'now' => DateTimeImmutable::class] as $name => $type) {
            $parameter = $parameters[$name] ?? null;
            $declared = $parameter?->getType();
            if ($parameter === null
                || ! $declared instanceof ReflectionNamedType
                || $declared->getName() !== $type
                || ! $declared->allowsNull()
                || ! $parameter->isDefaultValueAvailable()
                || $parameter->getDefaultValue() !== null) {
                $wrong[] = "{$class}::fake() \${$name}";
            }
        }
    }

    expect($wrong)->toBe([]);
});

/** @return array<class-string, array{string, string}> Bounded complete input dates; AT/FR/GR project only the fields their number encodes. */
function boundedDateFakerDomains(): array
{
    return [
        Stdnum\AT\Vnr::class => ['1800-01-01', '2099-12-31'],
        Stdnum\BE\Bis::class => ['1900-01-01', '2099-12-31'],
        Stdnum\BE\Rrn::class => ['1900-01-01', '2099-12-31'],
        Stdnum\BG\Egn::class => ['1800-01-01', '2099-12-31'],
        Stdnum\CN\Ric::class => ['1800-01-01', '2099-12-31'],
        Stdnum\CZ\Rc::class => ['1854-01-01', '2053-12-31'],
        Stdnum\CZ\Vat::class => ['1900-01-01', '2053-12-31'],
        Stdnum\DK\Cpr::class => ['1858-01-01', '2057-12-31'],
        Stdnum\EE\Isikukood::class => ['1800-01-01', '2099-12-31'],
        Stdnum\FI\Hetu::class => ['1800-01-01', '2099-12-31'],
        Stdnum\FR\Nir::class => ['1900-01-01', '2099-12-31'],
        Stdnum\GR\Amka::class => ['1900-01-01', '2099-12-31'],
        Stdnum\HU\Adoazonosito::class => ['1867-01-01', '2140-10-15'],
        Stdnum\IT\CodiceFiscale\CodiceFiscale::class => ['2000-01-01', '2099-12-31'],
        Stdnum\LT\AsmensKodas::class => ['1800-01-01', '2099-12-31'],
        Stdnum\LU\Matricule::class => ['0001-01-01', '9999-12-31'],
        Stdnum\SE\Personnummer::class => ['1800-01-01', '2099-12-31'],
        Stdnum\SE\Samordningsnummer::class => ['1800-01-01', '2099-12-31'],
        Stdnum\SI\Emso::class => ['1900-01-01', '2099-12-31'],
        Stdnum\SK\Rc::class => ['1854-01-01', '2053-12-31'],
    ];
}

it('makes fake(seed:, now:) deterministic and valid for every Fakeable type, across a seed sweep and reference dates near the ends of the supported range', function (): void {
    $utc = new DateTimeZone('UTC');
    $failures = [];
    foreach (fakeableClasses() as $class) {
        foreach (['2026-06-15', '2024-02-29', '1850-06-15', '2150-06-15'] as $iso) {
            $now = new DateTimeImmutable($iso, $utc);
            $firstDay = match ($class) {
                Stdnum\BA\Jmbg::class => '2016-02-01',
                Stdnum\EG\NationalId::class => '2004-02-01',
                Stdnum\MX\Curp::class, Stdnum\TZ\Nin::class => '1984-02-01',
                Stdnum\CU\Ni::class => '2004-02-01',
                Stdnum\MU\Nid::class => '1984-02-01',
                Stdnum\SV\Nit::class => '2004-02-01',
                default => boundedDateFakerDomains()[$class][0] ?? null,
            };
            if (($firstDay !== null && $iso < $firstDay)
                || ($class === Stdnum\MT\IdentityCard::class && ($now->format('Y') < 1900 || $now->format('Y') > 2099 || $now->format('Y') === '2000'))) {
                [$messages, $other] = refusalsOver(static fn (int $seed): mixed => $class::fake(seed: $seed, now: $now), 200);
                if (count($messages) !== 1 || $other !== [] || reachedThePrng(static fn (): mixed => $class::fake(now: $now))) {
                    $failures[$class][] = 'pre-domain reference must refuse deterministically before drawing';
                }

                continue;
            }
            for ($seed = 0; $seed < 200; $seed++) {
                try {
                    $firstObject = $class::fake(seed: $seed, now: $now);
                    $againObject = $class::fake(seed: $seed, now: $now);
                    $first = $firstObject instanceof \Stdnum\Contract\SensitiveIdentifier ? $firstObject->compact() : (string) $firstObject;
                    $again = $againObject instanceof \Stdnum\Contract\SensitiveIdentifier ? $againObject->compact() : (string) $againObject;
                    $reason = checkTakesNow($class) ? $class::check($first, now: $now) : $class::check($first);
                    $failure = $first === $again && $reason === null ? null : 'replay differed or the generated value was rejected';
                } catch (Throwable $e) {
                    $failure = 'threw '.$e::class;
                }
                if ($failure !== null) {
                    $failures[$class][] = sprintf('seed %d now %s %s', $seed, $iso, $failure);
                }
            }
        }
    }

    // One line per failing type; every clock has200 values or a proven impossible request.
    $summary = array_map(static fn (array $f): string => sprintf('%d failed, first: %s', count($f), $f[0]), $failures);

    expect($summary)->toBe([]);
});

it('refuses a birth date after now with InvalidArgumentException from every faker that takes one, the same way for every seed', function (): void {
    $now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));
    $population = fakeableWith('birthDate');

    $results = [];
    foreach ($population as $class) {
        $results[$class] = refusalsOver(static fn (int $seed): mixed => $class::fake(birthDate: $now->modify('+1 day'), seed: $seed, now: $now), 20);
        // The day itself is not in the future.
        expect((string) $class::fake(birthDate: $now, seed: 1, now: $now))->not->toBe('');
    }

    expect($population)->toBe([Stdnum\AT\Vnr::class, Stdnum\BE\Bis::class, Stdnum\BE\Rrn::class, Stdnum\BG\Egn::class, Stdnum\CN\Ric::class, Stdnum\CZ\Rc::class, Stdnum\CZ\Vat::class, Stdnum\DK\Cpr::class, Stdnum\EE\Isikukood::class, Stdnum\FI\Hetu::class, Stdnum\FR\Nir::class, Stdnum\GR\Amka::class, Stdnum\HU\Adoazonosito::class, Stdnum\IT\CodiceFiscale\CodiceFiscale::class, Stdnum\LT\AsmensKodas::class, Stdnum\LU\Matricule::class, Stdnum\PL\Pesel\Pesel::class, Stdnum\RO\Cnp\Cnp::class, Stdnum\SE\Personnummer::class, Stdnum\SE\Samordningsnummer::class, Stdnum\SI\Emso::class, Stdnum\SK\Rc::class])
        ->and(array_map(static fn (array $r): array => [count($r[0]), $r[1]], $results))
        ->toBe(array_fill_keys($population, [1, []]));
});

it('refuses an inverted or negative age window with InvalidArgumentException from every faker that takes one', function (): void {
    $population = fakeableWith('minAge', 'maxAge');

    $results = [];
    foreach ($population as $class) {
        foreach ([[5, 1], [-1, 10], [10, -1]] as [$min, $max]) {
            $results["{$class} [{$min}, {$max}]"] = refusalsOver(static fn (int $seed): mixed => $class::fake(minAge: $min, maxAge: $max, seed: $seed), 5)[1];
        }
    }

    expect($population)->toBe(array_column(unfillableAgeWindows(), 0))
        ->and($results)->toBe(array_fill_keys(array_keys($results), []));
});

/**
 * For each faker that takes an age window, a request no seed can satisfy: the
 * window's every day lies before the identifier's century table begins.
 *
 * @return array<string, array{class-string, string}> [class, reference date]
 */
function unfillableAgeWindows(): array
{
    return [
        'BE Bis' => [Stdnum\BE\Bis::class, '1899-12-31'],
        'BE Rrn' => [Stdnum\BE\Rrn::class, '1899-12-31'],
        'BG Egn' => [Stdnum\BG\Egn::class, '1799-12-31'],
        'CN Ric' => [Stdnum\CN\Ric::class, '1799-12-31'],
        'CZ Rc' => [Stdnum\CZ\Rc::class, '1853-12-31'],
        'DK Cpr' => [Stdnum\DK\Cpr::class, '1857-12-31'],
        'EE Isikukood' => [Stdnum\EE\Isikukood::class, '1799-12-31'],
        'FI Hetu' => [Stdnum\FI\Hetu::class, '1799-12-31'],
        'HU Adoazonosito' => [Stdnum\HU\Adoazonosito::class, '1866-12-31'],
        'LT AsmensKodas' => [Stdnum\LT\AsmensKodas::class, '1799-12-31'],
        'PL\Pesel (the 1800s band is the earliest)' => [Stdnum\PL\Pesel\Pesel::class, '1799-12-31'],
        'RO\Cnp (S=3/4 cover the 1800s, the earliest)' => [Stdnum\RO\Cnp\Cnp::class, '1799-12-31'],
        'SK Rc' => [Stdnum\SK\Rc::class, '1853-12-31'],
    ];
}

it('refuses an age window its identifier cannot fill with one InvalidArgumentException for every seed, decided before generation', function (string $class, string $iso): void {
    $now = new DateTimeImmutable($iso, new DateTimeZone('UTC'));

    [$messages, $other] = refusalsOver(static fn (int $seed): mixed => $class::fake(seed: $seed, now: $now), 30);

    expect($other)->toBe([])
        ->and($messages)->toHaveCount(1);
})->with(unfillableAgeWindows());

it('covers every faker that takes an age window', function (): void {
    $covered = array_values(array_unique(array_map(static fn (array $case): string => $case[0], unfillableAgeWindows())));
    sort($covered);

    expect($covered)->toBe(fakeableWith('minAge', 'maxAge'))
        ->and($covered)->toHaveCount(13);
});

/*
 * The bound of the fakers' date arithmetic. A faker pins its reference
 * date, and an explicit birth date, to midnight UTC by writing the calendar date as
 * `Y-m-d` and reading it back. PHP 8.3, 8.4 and 8.5 read back as the same day exactly
 * the dates from -292277022657-01-28 to 9999-12-31: the first is the first midnight
 * UTC with a 64-bit timestamp (PHP_INT_MIN seconds is -292277022657-01-27 08:29:52),
 * and after the last `Y` writes a year of five digits or more without the sign PHP's
 * parser requires of one (FakeTest pins both ends against PHP). Outside the bound a
 * faker threw DateMalformedStringException, or went on from another date than the
 * one it was given.
 */

/** A calendar day at midnight UTC, built with setDate() so that years PHP cannot parse can be expressed. */
function boundDay(int $year, int $month, int $day): DateTimeImmutable
{
    return (new DateTimeImmutable('2026-06-15 00:00:00', new DateTimeZone('UTC')))->setDate($year, $month, $day);
}

/**
 * Whether $fake, called once without a seed, drew from the global mt_rand sequence.
 * Fake::rng(null) takes its seed from mt_rand, so a call refused before that leaves the
 * sequence where it was: the refusal came before the PRNG existed, so before any draw.
 *
 * @param Closure(): mixed $fake
 */
function reachedThePrng(Closure $fake): bool
{
    mt_srand(50);
    $next = mt_rand();
    mt_srand(50);
    try {
        $fake();
    } catch (Throwable) {
        // the outcome is checked elsewhere; only the PRNG's state matters here
    }
    $reached = mt_rand() !== $next;
    mt_srand();

    return $reached;
}

/**
 * Days outside the bound: its two neighbours, and values that made a faker throw
 * DateMalformedStringException or that read back as another date.
 *
 * @return array<string, array{int, int, int}> [year, month, day]
 */
function datesOutsideTheFakerBound(): array
{
    return [
        'the day after the last, 10000-01-01 (not read back)' => [10000, 1, 1],
        '10600-06-15 (read back as 2000-06-15)' => [10600, 6, 15],
        '99999-06-15 (read back as 2009-06-15)' => [99999, 6, 15],
        '292277026597-06-15 (after the last 64-bit timestamp)' => [292277026597, 6, 15],
        '9000000000000000000-06-15' => [9_000_000_000_000_000_000, 6, 15],
        'year PHP_INT_MAX' => [PHP_INT_MAX, 6, 15],
        'the day before the first, -292277022657-01-27' => [-292277022657, 1, 27],
        '-9223372036854775807-06-15 (read back as 0001-06-13)' => [-9_223_372_036_854_775_807, 6, 15],
        'year PHP_INT_MIN (PHP 8.3 writes it --9223372036854775808)' => [PHP_INT_MIN, 6, 15],
    ];
}

it('refuses a reference date outside the bound with one InvalidArgumentException naming it, before the first draw, from every faker that reads its reference date', function (int $year, int $month, int $day): void {
    $now = boundDay($year, $month, $day);
    $inside = boundDay(2026, 6, 15);
    $readsReferenceDate = array_values(array_filter(fakeableClasses(), static fn (string $class): bool => in_array($class, [
        Stdnum\BA\Jmbg::class, Stdnum\CN\Ric::class, Stdnum\CU\Ni::class, Stdnum\EE\Isikukood::class,
        Stdnum\EG\NationalId::class, Stdnum\MU\Nid::class, Stdnum\MX\Curp::class, Stdnum\SV\Nit::class, Stdnum\TZ\Nin::class, Stdnum\ZA\Idnr::class,
    ], true) || array_intersect(['birthDate', 'year', 'registrationYear'], array_keys(fakeParameters($class))) !== []));

    $results = [];
    foreach (fakeableClasses() as $class) {
        if (in_array($class, $readsReferenceDate, true)) {
            [$messages, $other] = refusalsOver(static fn (int $seed): mixed => $class::fake(seed: $seed, now: $now), 20);
            $results[$class] = [
                count($messages),
                $other,
                $messages !== [] && str_contains($messages[0], $now->format('Y-m-d')),
                reachedThePrng(static fn (): mixed => $class::fake(now: $now)),
            ];
        } else {
            $changed = [];
            for ($seed = 0; $seed < 20; $seed++) {
                try {
                    $value = (string) $class::fake(seed: $seed, now: $now);
                } catch (Throwable $e) {
                    $value = $e::class;
                }
                if ($value !== (string) $class::fake(seed: $seed, now: $inside)) {
                    $changed[] = $seed;
                }
            }
            $results[$class] = $changed;
        }
        // The probe sees a draw: a request inside the bound reaches the PRNG.
        expect(reachedThePrng(static fn (): mixed => $class::fake(now: $inside)))->toBeTrue();
    }

    expect($readsReferenceDate)->toBe([Stdnum\AT\Vnr::class, Stdnum\BA\Jmbg::class, Stdnum\BE\Bis::class, Stdnum\BE\Rrn::class, Stdnum\BG\Egn::class, Stdnum\CN\Ric::class, Stdnum\CU\Ni::class, Stdnum\CZ\Rc::class, Stdnum\CZ\Vat::class, Stdnum\DK\Cpr::class, Stdnum\EE\Isikukood::class, Stdnum\EG\NationalId::class, Stdnum\FI\Hetu::class, Stdnum\FR\Nir::class, Stdnum\GR\Amka::class, Stdnum\HU\Adoazonosito::class, Stdnum\IT\CodiceFiscale\CodiceFiscale::class, Stdnum\LT\AsmensKodas::class, Stdnum\LU\LegalMatricule::class, Stdnum\LU\Matricule::class, Stdnum\MT\IdentityCard::class, Stdnum\MU\Nid::class, Stdnum\MX\Curp::class, Stdnum\PL\Pesel\Pesel::class, Stdnum\RO\Cnp\Cnp::class, Stdnum\SE\Personnummer::class, Stdnum\SE\Samordningsnummer::class, Stdnum\SI\Emso::class, Stdnum\SK\Rc::class, Stdnum\SV\Nit::class, Stdnum\TZ\Nin::class, Stdnum\ZA\Idnr::class])
        ->and($results)->toBe([
            Stdnum\AD\CodiPostal::class => [],
            Stdnum\AD\Nrt::class => [],
            Stdnum\AD\Passport::class => [],
            Stdnum\AE\EmiratesId::class => [],
            Stdnum\AE\Trn::class => [],
            Stdnum\AF\Passport::class => [],
            Stdnum\AF\Postcode::class => [],
            Stdnum\AF\Tin::class => [],
            Stdnum\AG\Passport::class => [],
            Stdnum\AI\Postcode::class => [],
            Stdnum\AI\Tin::class => [],
            Stdnum\AL\KodiPostar::class => [],
            Stdnum\AL\Nipt::class => [],
            Stdnum\AL\Passport::class => [],
            Stdnum\AM\Passport::class => [],
            Stdnum\AM\Postcode::class => [],
            Stdnum\AM\Tin::class => [],
            Stdnum\AO\Bi::class => [],
            Stdnum\AO\Nif::class => [],
            Stdnum\AO\Passport::class => [],
            Stdnum\AR\Cbu::class => [],
            Stdnum\AR\Cpa::class => [],
            Stdnum\AR\Cuit::class => [],
            Stdnum\AR\Cvu::class => [],
            Stdnum\AR\Dni::class => [],
            Stdnum\AR\Passport::class => [],
            Stdnum\AT\Firmenbuchnummer::class => [],
            Stdnum\AT\Passport::class => [],
            Stdnum\AT\Postleitzahl::class => [],
            Stdnum\AT\Tin::class => [],
            Stdnum\AT\Vat::class => [],
            Stdnum\AT\Vnr::class => [1, [], true, false],
            Stdnum\AU\Abn::class => [],
            Stdnum\AU\Acn::class => [],
            Stdnum\AU\Arbn::class => [],
            Stdnum\AU\Bsb::class => [],
            Stdnum\AU\Passport::class => [],
            Stdnum\AU\Postcode::class => [],
            Stdnum\AU\Tfn::class => [],
            Stdnum\AW\Persoonsnummer::class => [],
            Stdnum\AZ\Fin::class => [],
            Stdnum\AZ\Passport::class => [],
            Stdnum\AZ\Postcode::class => [],
            Stdnum\AZ\Voen::class => [],
            Stdnum\BA\Jib::class => [],
            Stdnum\BA\Jmbg::class => [1, [], true, false],
            Stdnum\BA\Passport::class => [],
            Stdnum\BA\PostanskiBroj::class => [],
            Stdnum\BA\Vat::class => [],
            Stdnum\BB\PostalCode::class => [],
            Stdnum\BB\Tin::class => [],
            Stdnum\BD\Nid::class => [],
            Stdnum\BD\Postcode::class => [],
            Stdnum\BE\Bis::class => [1, [], true, false],
            Stdnum\BE\Eid::class => [],
            Stdnum\BE\OgmVcs::class => [],
            Stdnum\BE\Passport::class => [],
            Stdnum\BE\Postcode::class => [],
            Stdnum\BE\Rrn::class => [1, [], true, false],
            Stdnum\BE\Vat::class => [],
            Stdnum\BF\CodePostal::class => [],
            Stdnum\BG\Egn::class => [1, [], true, false],
            Stdnum\BG\Passport::class => [],
            Stdnum\BG\Pnf::class => [],
            Stdnum\BG\Postcode::class => [],
            Stdnum\BG\Vat::class => [],
            Stdnum\BH\Postcode::class => [],
            Stdnum\BH\Vat::class => [],
            Stdnum\BM\PostalCode::class => [],
            Stdnum\BN\Poskod::class => [],
            Stdnum\BO\Ci::class => [],
            Stdnum\BR\Cep::class => [],
            Stdnum\BR\Cnpj::class => [],
            Stdnum\BR\Cpf::class => [],
            Stdnum\BR\Nis::class => [],
            Stdnum\BR\Passport::class => [],
            Stdnum\BS\Passport::class => [],
            Stdnum\BT\PostalCode::class => [],
            Stdnum\BY\Passport::class => [],
            Stdnum\BY\Postcode::class => [],
            Stdnum\BY\Unp::class => [],
            Stdnum\BZ\Passport::class => [],
            Stdnum\BZ\Tin::class => [],
            Stdnum\CA\BcPhn::class => [],
            Stdnum\CA\BcPst::class => [],
            Stdnum\CA\BusinessNumber::class => [],
            Stdnum\CA\GstHst::class => [],
            Stdnum\CA\Itn::class => [],
            Stdnum\CA\Passport::class => [],
            Stdnum\CA\PostalCode::class => [],
            Stdnum\CA\Qst::class => [],
            Stdnum\CA\Sin::class => [],
            Stdnum\CA\TrustAccountNumber::class => [],
            Stdnum\CA\Ttn::class => [],
            Stdnum\CD\CodePostal::class => [],
            Stdnum\CH\Passport::class => [],
            Stdnum\CH\Plz::class => [],
            Stdnum\CH\QrReference::class => [],
            Stdnum\CH\Uid::class => [],
            Stdnum\CH\Vat::class => [],
            Stdnum\CI\Passport::class => [],
            Stdnum\CK\Rmd::class => [],
            Stdnum\CL\CodigoPostal::class => [],
            Stdnum\CL\Passport::class => [],
            Stdnum\CL\Rut::class => [],
            Stdnum\CN\Passport::class => [],
            Stdnum\CN\PostalCode::class => [],
            Stdnum\CN\Ric::class => [1, [], true, false],
            Stdnum\CN\Uscc::class => [],
            Stdnum\CO\CodigoPostal::class => [],
            Stdnum\CO\Nit::class => [],
            Stdnum\CO\Nuip::class => [],
            Stdnum\CO\Passport::class => [],
            Stdnum\CR\CodigoPostal::class => [],
            Stdnum\CR\Cpf::class => [],
            Stdnum\CR\Cpj::class => [],
            Stdnum\CR\Dimex::class => [],
            Stdnum\CR\Passport::class => [],
            Stdnum\CU\CodigoPostal::class => [],
            Stdnum\CU\Ni::class => [1, [], true, false],
            Stdnum\CU\Passport::class => [],
            Stdnum\CV\CodigoPostal::class => [],
            Stdnum\CW\Crib::class => [],
            Stdnum\CY\Passport::class => [],
            Stdnum\CY\PostalCode::class => [],
            Stdnum\CY\Vat::class => [],
            Stdnum\CZ\BankAccount::class => [],
            Stdnum\CZ\Ico::class => [],
            Stdnum\CZ\Passport::class => [],
            Stdnum\CZ\Psc::class => [],
            Stdnum\CZ\Rc::class => [1, [], true, false],
            Stdnum\CZ\Vat::class => [1, [], true, false],
            Stdnum\DE\IdNr::class => [],
            Stdnum\DE\LeitwegId::class => [],
            Stdnum\DE\Passport::class => [],
            Stdnum\DE\Personalausweis::class => [],
            Stdnum\DE\Postleitzahl::class => [],
            Stdnum\DE\Steuernummer::class => [],
            Stdnum\DE\Svnr::class => [],
            Stdnum\DE\Vat::class => [],
            Stdnum\DE\WIdNr::class => [],
            Stdnum\DE\Wkn::class => [],
            Stdnum\DJ\CodePostal::class => [],
            Stdnum\DK\Cpr::class => [1, [], true, false],
            Stdnum\DK\Passport::class => [],
            Stdnum\DK\Postnummer::class => [],
            Stdnum\DK\Vat::class => [],
            Stdnum\DM\Passport::class => [],
            Stdnum\DO\Cedula::class => [],
            Stdnum\DO\CodigoPostal::class => [],
            Stdnum\DO\Ncf::class => [],
            Stdnum\DO\Passport::class => [],
            Stdnum\DO\Rnc::class => [],
            Stdnum\DZ\CodePostal::class => [],
            Stdnum\DZ\Nif::class => [],
            Stdnum\DZ\Passport::class => [],
            Stdnum\EC\Ci::class => [],
            Stdnum\EC\CodigoPostal::class => [],
            Stdnum\EC\Passport::class => [],
            Stdnum\EC\Ruc::class => [],
            Stdnum\EE\Isikukood::class => [1, [], true, false],
            Stdnum\EE\Passport::class => [],
            Stdnum\EE\Registrikood::class => [],
            Stdnum\EE\Sihtnumber::class => [],
            Stdnum\EE\Vat::class => [],
            Stdnum\EG\NationalId::class => [1, [], true, false],
            Stdnum\EG\Passport::class => [],
            Stdnum\EG\Postcode::class => [],
            Stdnum\EG\Tn::class => [],
            Stdnum\ES\Cae::class => [],
            Stdnum\ES\Ccc::class => [],
            Stdnum\ES\Cups::class => [],
            Stdnum\ES\Dni::class => [],
            Stdnum\ES\Nss::class => [],
            Stdnum\ES\Passport::class => [],
            Stdnum\ES\PostalCode::class => [],
            Stdnum\ES\ReferenciaCatastral::class => [],
            Stdnum\ES\Vat::class => [],
            Stdnum\ET\Postcode::class => [],
            Stdnum\EU\Banknote::class => [],
            Stdnum\EU\EcNumber::class => [],
            Stdnum\EU\Eori::class => [],
            Stdnum\EU\Excise::class => [],
            Stdnum\EU\NaceRev2::class => [],
            Stdnum\EU\NaceRev21::class => [],
            Stdnum\EU\Oss::class => [],
            Stdnum\EU\Vat::class => [],
            Stdnum\FI\AssociationId::class => [],
            Stdnum\FI\Hetu::class => [1, [], true, false],
            Stdnum\FI\Passport::class => [],
            Stdnum\FI\Postinumero::class => [],
            Stdnum\FI\Vat::class => [],
            Stdnum\FI\Veronumero::class => [],
            Stdnum\FI\Ytunnus::class => [],
            Stdnum\FJ\Passport::class => [],
            Stdnum\FJ\Tin::class => [],
            Stdnum\FO\Postnummar::class => [],
            Stdnum\FO\Vn::class => [],
            Stdnum\FR\CodePostal::class => [],
            Stdnum\FR\Nif::class => [],
            Stdnum\FR\Nir::class => [1, [], true, false],
            Stdnum\FR\Passport::class => [],
            Stdnum\FR\Siren::class => [],
            Stdnum\FR\Siret::class => [],
            Stdnum\FR\Vat::class => [],
            Stdnum\GB\CompanyNumber::class => [],
            Stdnum\GB\Nhs::class => [],
            Stdnum\GB\Nino::class => [],
            Stdnum\GB\Passport::class => [],
            Stdnum\GB\Postcode::class => [],
            Stdnum\GB\SortCode::class => [],
            Stdnum\GB\Upn::class => [],
            Stdnum\GB\Utr::class => [],
            Stdnum\GB\Vat::class => [],
            Stdnum\GD\Passport::class => [],
            Stdnum\GD\Tin::class => [],
            Stdnum\GE\Nid::class => [],
            Stdnum\GE\Passport::class => [],
            Stdnum\GE\Postcode::class => [],
            Stdnum\GH\OrganisationalTin::class => [],
            Stdnum\GH\Passport::class => [],
            Stdnum\GH\Postcode::class => [],
            Stdnum\GN\Nifp::class => [],
            Stdnum\GR\Amka::class => [1, [], true, false],
            Stdnum\GR\Passport::class => [],
            Stdnum\GR\Tk::class => [],
            Stdnum\GR\Vat::class => [],
            Stdnum\GT\CodigoPostal::class => [],
            Stdnum\GT\Cui::class => [],
            Stdnum\GT\Nit::class => [],
            Stdnum\GT\Passport::class => [],
            Stdnum\GW\Postcode::class => [],
            Stdnum\GY\Passport::class => [],
            Stdnum\GY\Postcode::class => [],
            Stdnum\Global\AirWaybill::class => [],
            Stdnum\Global\Bic::class => [],
            Stdnum\Global\Cfi::class => [],
            Stdnum\Global\Cusip::class => [],
            Stdnum\Global\Doi::class => [],
            Stdnum\Global\Duns::class => [],
            Stdnum\Global\Eid::class => [],
            Stdnum\Global\Eui48::class => [],
            Stdnum\Global\Figi::class => [],
            Stdnum\Global\Gln::class => [],
            Stdnum\Global\Grid::class => [],
            Stdnum\Global\Gtin12::class => [],
            Stdnum\Global\Gtin13::class => [],
            Stdnum\Global\Gtin14::class => [],
            Stdnum\Global\Gtin8::class => [],
            Stdnum\Global\Iban::class => [],
            Stdnum\Global\Iccid::class => [],
            Stdnum\Global\Imei::class => [],
            Stdnum\Global\Imeisv::class => [],
            Stdnum\Global\Imo::class => [],
            Stdnum\Global\Imsi::class => [],
            Stdnum\Global\Isan::class => [],
            Stdnum\Global\Isbn10::class => [],
            Stdnum\Global\Isbn13::class => [],
            Stdnum\Global\Isil::class => [],
            Stdnum\Global\Isin::class => [],
            Stdnum\Global\Ismn::class => [],
            Stdnum\Global\Isni::class => [],
            Stdnum\Global\Iso6346::class => [],
            Stdnum\Global\Isrc::class => [],
            Stdnum\Global\Issn::class => [],
            Stdnum\Global\Iswc::class => [],
            Stdnum\Global\Lei::class => [],
            Stdnum\Global\Mic::class => [],
            Stdnum\Global\Orcid::class => [],
            Stdnum\Global\PaymentCardPan::class => [],
            Stdnum\Global\RfCreditorReference::class => [],
            Stdnum\Global\Ror::class => [],
            Stdnum\Global\Sedol::class => [],
            Stdnum\Global\SepaCreditorIdentifier::class => [],
            Stdnum\Global\Sscc::class => [],
            Stdnum\Global\Uetr::class => [],
            Stdnum\Global\Upi::class => [],
            Stdnum\Global\Vin::class => [],
            Stdnum\Global\Visan::class => [],
            Stdnum\HK\Brn::class => [],
            Stdnum\HK\Hkid::class => [],
            Stdnum\HN\CodigoPostal::class => [],
            Stdnum\HR\Passport::class => [],
            Stdnum\HR\PostanskiBroj::class => [],
            Stdnum\HR\Vat::class => [],
            Stdnum\HT\CodePostal::class => [],
            Stdnum\HT\Passport::class => [],
            Stdnum\HU\Adoazonosito::class => [1, [], true, false],
            Stdnum\HU\Iranyitoszam::class => [],
            Stdnum\HU\Passport::class => [],
            Stdnum\HU\Vat::class => [],
            Stdnum\ID\KodePos::class => [],
            Stdnum\ID\Nik::class => [],
            Stdnum\ID\Npwp::class => [],
            Stdnum\IE\CroCompanyNumber::class => [],
            Stdnum\IE\Eircode::class => [],
            Stdnum\IE\Passport::class => [],
            Stdnum\IE\Pps::class => [],
            Stdnum\IE\Vat::class => [],
            Stdnum\IL\Hp::class => [],
            Stdnum\IL\Idnr::class => [],
            Stdnum\IL\Mikud::class => [],
            Stdnum\IN\Aadhaar::class => [],
            Stdnum\IN\Cin::class => [],
            Stdnum\IN\Din::class => [],
            Stdnum\IN\Epic::class => [],
            Stdnum\IN\Gstin::class => [],
            Stdnum\IN\Ifsc::class => [],
            Stdnum\IN\Llpin::class => [],
            Stdnum\IN\Pan::class => [],
            Stdnum\IN\Passport::class => [],
            Stdnum\IN\Pin::class => [],
            Stdnum\IN\Tan::class => [],
            Stdnum\IN\Udyam::class => [],
            Stdnum\IQ\Postcode::class => [],
            Stdnum\IR\Passport::class => [],
            Stdnum\IR\Postcode::class => [],
            Stdnum\IS\Kennitala::class => [],
            Stdnum\IS\Postnumer::class => [],
            Stdnum\IS\Vsk::class => [],
            Stdnum\IT\Aic::class => [],
            Stdnum\IT\Cap::class => [],
            Stdnum\IT\CodiceFiscale\CodiceFiscale::class => [1, [], true, false],
            Stdnum\IT\PartitaIva\PartitaIva::class => [],
            Stdnum\IT\Passport::class => [],
            Stdnum\JM\Passport::class => [],
            Stdnum\JM\Trn::class => [],
            Stdnum\JO\Postcode::class => [],
            Stdnum\JP\CorporateNumber::class => [],
            Stdnum\JP\InvoiceRegistrationNumber::class => [],
            Stdnum\JP\Passport::class => [],
            Stdnum\JP\Postcode::class => [],
            Stdnum\KE\Pin::class => [],
            Stdnum\KE\Postcode::class => [],
            Stdnum\KG\Postcode::class => [],
            Stdnum\KH\Passport::class => [],
            Stdnum\KH\PostalCode::class => [],
            Stdnum\KI\Postcode::class => [],
            Stdnum\KM\CodePostal::class => [],
            Stdnum\KN\PostalCode::class => [],
            Stdnum\KR\Brn::class => [],
            Stdnum\KR\Passport::class => [],
            Stdnum\KR\PostalCode::class => [],
            Stdnum\KW\Postcode::class => [],
            Stdnum\KY\Postcode::class => [],
            Stdnum\KZ\Passport::class => [],
            Stdnum\KZ\Postcode::class => [],
            Stdnum\LA\Passport::class => [],
            Stdnum\LA\Postcode::class => [],
            Stdnum\LB\Passport::class => [],
            Stdnum\LB\Postcode::class => [],
            Stdnum\LC\Postcode::class => [],
            Stdnum\LI\Passport::class => [],
            Stdnum\LI\Peid::class => [],
            Stdnum\LK\Nic::class => [],
            Stdnum\LK\Passport::class => [],
            Stdnum\LK\Postcode::class => [],
            Stdnum\LR\Postcode::class => [],
            Stdnum\LS\Postcode::class => [],
            Stdnum\LT\AsmensKodas::class => [1, [], true, false],
            Stdnum\LT\Passport::class => [],
            Stdnum\LT\PastoKodas::class => [],
            Stdnum\LT\Vat::class => [],
            Stdnum\LU\CodePostal::class => [],
            Stdnum\LU\LegalMatricule::class => [1, [], true, false],
            Stdnum\LU\Matricule::class => [1, [], true, false],
            Stdnum\LU\Passport::class => [],
            Stdnum\LU\Vat::class => [],
            Stdnum\LV\Passport::class => [],
            Stdnum\LV\PastaIndekss::class => [],
            Stdnum\LV\PersonasKods::class => [],
            Stdnum\LV\Vat::class => [],
            Stdnum\MA\CodePostal::class => [],
            Stdnum\MA\Ice::class => [],
            Stdnum\MD\CodPostal::class => [],
            Stdnum\MD\Idno::class => [],
            Stdnum\MD\Passport::class => [],
            Stdnum\ME\Jmbg::class => [],
            Stdnum\ME\Passport::class => [],
            Stdnum\ME\Pib::class => [],
            Stdnum\ME\PostanskiBroj::class => [],
            Stdnum\MG\CodePostal::class => [],
            Stdnum\MK\Edb::class => [],
            Stdnum\MK\Jmbg::class => [],
            Stdnum\MK\PostenskiBroj::class => [],
            Stdnum\MM\Postcode::class => [],
            Stdnum\MN\Postcode::class => [],
            Stdnum\MS\Postcode::class => [],
            Stdnum\MT\IdentityCard::class => [1, [], true, false],
            Stdnum\MT\Passport::class => [],
            Stdnum\MT\Postcode::class => [],
            Stdnum\MT\Vat::class => [],
            Stdnum\MU\Nid::class => [1, [], true, false],
            Stdnum\MU\Postcode::class => [],
            Stdnum\MV\Postcode::class => [],
            Stdnum\MW\Postcode::class => [],
            Stdnum\MX\Clabe::class => [],
            Stdnum\MX\CodigoPostal::class => [],
            Stdnum\MX\Curp::class => [1, [], true, false],
            Stdnum\MX\Passport::class => [],
            Stdnum\MX\Rfc::class => [],
            Stdnum\MY\Nric::class => [],
            Stdnum\MY\Passport::class => [],
            Stdnum\MY\Poskod::class => [],
            Stdnum\MZ\Bi::class => [],
            Stdnum\MZ\Cep::class => [],
            Stdnum\MZ\Nuit::class => [],
            Stdnum\NA\Postcode::class => [],
            Stdnum\NE\CodePostal::class => [],
            Stdnum\NG\JtbTin::class => [],
            Stdnum\NG\Nin::class => [],
            Stdnum\NG\Passport::class => [],
            Stdnum\NG\Postcode::class => [],
            Stdnum\NG\Rc::class => [],
            Stdnum\NI\CodigoPostal::class => [],
            Stdnum\NL\Brin::class => [],
            Stdnum\NL\Bsn::class => [],
            Stdnum\NL\Kvk::class => [],
            Stdnum\NL\Onderwijsnummer::class => [],
            Stdnum\NL\Passport::class => [],
            Stdnum\NL\Postcode::class => [],
            Stdnum\NL\Rsin::class => [],
            Stdnum\NL\Vat::class => [],
            Stdnum\NO\DNummer::class => [],
            Stdnum\NO\Fodselsnummer::class => [],
            Stdnum\NO\Kontonummer::class => [],
            Stdnum\NO\Organisasjonsnummer::class => [],
            Stdnum\NO\Passport::class => [],
            Stdnum\NO\Postnummer::class => [],
            Stdnum\NO\Vat::class => [],
            Stdnum\NP\Nid::class => [],
            Stdnum\NP\PostalCode::class => [],
            Stdnum\NR\Postcode::class => [],
            Stdnum\NU\Postcode::class => [],
            Stdnum\NZ\BankAccount::class => [],
            Stdnum\NZ\Ird::class => [],
            Stdnum\NZ\Passport::class => [],
            Stdnum\NZ\Postcode::class => [],
            Stdnum\OM\Postcode::class => [],
            Stdnum\OM\Vatin::class => [],
            Stdnum\PE\Ce::class => [],
            Stdnum\PE\Cpn::class => [],
            Stdnum\PE\Cui::class => [],
            Stdnum\PE\Passport::class => [],
            Stdnum\PE\Ruc::class => [],
            Stdnum\PG\PostalCode::class => [],
            Stdnum\PH\Passport::class => [],
            Stdnum\PH\Pcn::class => [],
            Stdnum\PH\Tin::class => [],
            Stdnum\PH\ZipCode::class => [],
            Stdnum\PK\Cnic::class => [],
            Stdnum\PK\Ntn::class => [],
            Stdnum\PK\Passport::class => [],
            Stdnum\PK\Postcode::class => [],
            Stdnum\PL\Krs::class => [],
            Stdnum\PL\Passport::class => [],
            Stdnum\PL\Pesel\Pesel::class => [1, [], true, false],
            Stdnum\PL\Pna::class => [],
            Stdnum\PL\Regon::class => [],
            Stdnum\PL\Vat::class => [],
            Stdnum\PS\Postcode::class => [],
            Stdnum\PT\CitizenCard::class => [],
            Stdnum\PT\CodigoPostal::class => [],
            Stdnum\PT\Passport::class => [],
            Stdnum\PT\Vat::class => [],
            Stdnum\PY\Cedula::class => [],
            Stdnum\PY\CodigoPostal::class => [],
            Stdnum\PY\Passport::class => [],
            Stdnum\PY\Ruc::class => [],
            Stdnum\QA\Passport::class => [],
            Stdnum\RO\CaenRev2::class => [],
            Stdnum\RO\CaenRev3::class => [],
            Stdnum\RO\Cnp\Cnp::class => [1, [], true, false],
            Stdnum\RO\CodPostal::class => [],
            Stdnum\RO\Nif::class => [],
            Stdnum\RO\Onrc::class => [],
            Stdnum\RO\Passport::class => [],
            Stdnum\RO\Vat::class => [],
            Stdnum\RS\Jmbg::class => [],
            Stdnum\RS\Pak::class => [],
            Stdnum\RS\Passport::class => [],
            Stdnum\RS\Pib::class => [],
            Stdnum\RU\Inn::class => [],
            Stdnum\RU\Ogrn::class => [],
            Stdnum\RU\Passport::class => [],
            Stdnum\RU\Postcode::class => [],
            Stdnum\SA\NationalId::class => [],
            Stdnum\SA\Passport::class => [],
            Stdnum\SA\PostalCode::class => [],
            Stdnum\SC\Tin::class => [],
            Stdnum\SD\Postcode::class => [],
            Stdnum\SE\Orgnr::class => [],
            Stdnum\SE\Passport::class => [],
            Stdnum\SE\Personnummer::class => [1, [], true, false],
            Stdnum\SE\Postnummer::class => [],
            Stdnum\SE\Samordningsnummer::class => [1, [], true, false],
            Stdnum\SE\Vat::class => [],
            Stdnum\SG\Passport::class => [],
            Stdnum\SG\PostalCode::class => [],
            Stdnum\SG\Uen::class => [],
            Stdnum\SI\Emso::class => [1, [], true, false],
            Stdnum\SI\Maticna::class => [],
            Stdnum\SI\Passport::class => [],
            Stdnum\SI\PostnaStevilka::class => [],
            Stdnum\SI\Vat::class => [],
            Stdnum\SK\Ico::class => [],
            Stdnum\SK\Passport::class => [],
            Stdnum\SK\Psc::class => [],
            Stdnum\SK\Rc::class => [1, [], true, false],
            Stdnum\SK\Vat::class => [],
            Stdnum\SM\Coe::class => [],
            Stdnum\SM\Passport::class => [],
            Stdnum\SN\CodePostal::class => [],
            Stdnum\SN\Ninea::class => [],
            Stdnum\SN\Passport::class => [],
            Stdnum\SV\CodigoPostal::class => [],
            Stdnum\SV\Nit::class => [1, [], true, false],
            Stdnum\SV\Passport::class => [],
            Stdnum\SZ\Postcode::class => [],
            Stdnum\TH\Moa::class => [],
            Stdnum\TH\Passport::class => [],
            Stdnum\TH\Pin::class => [],
            Stdnum\TH\Postcode::class => [],
            Stdnum\TJ\Passport::class => [],
            Stdnum\TJ\Postcode::class => [],
            Stdnum\TL\CodigoPostal::class => [],
            Stdnum\TM\Postcode::class => [],
            Stdnum\TN\CodePostal::class => [],
            Stdnum\TN\Mf::class => [],
            Stdnum\TN\Passport::class => [],
            Stdnum\TR\Mersis::class => [],
            Stdnum\TR\Passport::class => [],
            Stdnum\TR\PostaKodu::class => [],
            Stdnum\TR\TcKimlik::class => [],
            Stdnum\TR\Vkn::class => [],
            Stdnum\TT\Bir::class => [],
            Stdnum\TT\Passport::class => [],
            Stdnum\TT\PostalCode::class => [],
            Stdnum\TV\Postcode::class => [],
            Stdnum\TW\Natid::class => [],
            Stdnum\TW\Passport::class => [],
            Stdnum\TW\TaxCode::class => [],
            Stdnum\TW\Ubn::class => [],
            Stdnum\TW\Ui::class => [],
            Stdnum\TW\ZipCode::class => [],
            Stdnum\TZ\Nin::class => [1, [], true, false],
            Stdnum\TZ\Passport::class => [],
            Stdnum\TZ\Postcode::class => [],
            Stdnum\UA\Edrpou::class => [],
            Stdnum\UA\Passport::class => [],
            Stdnum\UA\Postcode::class => [],
            Stdnum\UA\Rntrc::class => [],
            Stdnum\UG\Passport::class => [],
            Stdnum\UG\Postcode::class => [],
            Stdnum\US\Atin::class => [],
            Stdnum\US\Cage::class => [],
            Stdnum\US\Ein::class => [],
            Stdnum\US\Itin::class => [],
            Stdnum\US\Mbi::class => [],
            Stdnum\US\Naics2022::class => [],
            Stdnum\US\Npi::class => [],
            Stdnum\US\Passport::class => [],
            Stdnum\US\Ptin::class => [],
            Stdnum\US\Rtn::class => [],
            Stdnum\US\Ssn::class => [],
            Stdnum\US\Uei::class => [],
            Stdnum\US\ZipCode::class => [],
            Stdnum\UY\Cedula::class => [],
            Stdnum\UY\CodigoPostal::class => [],
            Stdnum\UY\Nie::class => [],
            Stdnum\UY\Passport::class => [],
            Stdnum\UY\Rut::class => [],
            Stdnum\UZ\Passport::class => [],
            Stdnum\UZ\Postcode::class => [],
            Stdnum\VC\Postcode::class => [],
            Stdnum\VE\Passport::class => [],
            Stdnum\VE\Rif::class => [],
            Stdnum\VE\ZonaPostal::class => [],
            Stdnum\VG\Postcode::class => [],
            Stdnum\VN\Mst::class => [],
            Stdnum\VN\Passport::class => [],
            Stdnum\VN\PostalCode::class => [],
            Stdnum\WS\Passport::class => [],
            Stdnum\WS\Postcode::class => [],
            Stdnum\XK\Passport::class => [],
            Stdnum\XK\Postcode::class => [],
            Stdnum\YE\Passport::class => [],
            Stdnum\ZA\EnterpriseRegistrationNumber::class => [],
            Stdnum\ZA\Idnr::class => [1, [], true, false],
            Stdnum\ZA\Passport::class => [],
            Stdnum\ZA\Postcode::class => [],
            Stdnum\ZA\Tin::class => [],
            Stdnum\ZA\Vat::class => [],
            Stdnum\ZM\Passport::class => [],
        ]);
})->with(datesOutsideTheFakerBound());

it('refuses a reference day before the synthetic birth-date domain before drawing a seed', function (string $class): void {
    $before = new DateTimeImmutable('1799-12-31 23:59 -11:00');
    $first = new DateTimeImmutable('1800-01-01 00:01 +14:00');

    expect(fn () => $class::fake(now: $before))->toThrow(InvalidArgumentException::class)
        ->and(reachedThePrng(static fn () => $class::fake(now: $before)))->toBeFalse()
        ->and(reachedThePrng(static fn () => $class::fake(now: $first)))->toBeTrue();
})->with([Stdnum\CN\Ric::class, Stdnum\EE\Isikukood::class, Stdnum\ZA\Idnr::class]);

it('refuses a birth date outside the bound with one InvalidArgumentException naming it, before the first draw, from every faker that takes one', function (int $year, int $month, int $day): void {
    $now = boundDay(2026, 6, 15);
    $birthDate = boundDay($year, $month, $day);
    $population = fakeableWith('birthDate');

    $results = [];
    foreach ($population as $class) {
        [$messages, $other] = refusalsOver(static fn (int $seed): mixed => $class::fake(birthDate: $birthDate, seed: $seed, now: $now), 20);
        $results[$class] = [
            count($messages),
            $other,
            $messages !== [] && str_contains($messages[0], $birthDate->format('Y-m-d')),
            reachedThePrng(static fn (): mixed => $class::fake(birthDate: $birthDate, now: $now)),
        ];
    }

    expect($population)->toBe([Stdnum\AT\Vnr::class, Stdnum\BE\Bis::class, Stdnum\BE\Rrn::class, Stdnum\BG\Egn::class, Stdnum\CN\Ric::class, Stdnum\CZ\Rc::class, Stdnum\CZ\Vat::class, Stdnum\DK\Cpr::class, Stdnum\EE\Isikukood::class, Stdnum\FI\Hetu::class, Stdnum\FR\Nir::class, Stdnum\GR\Amka::class, Stdnum\HU\Adoazonosito::class, Stdnum\IT\CodiceFiscale\CodiceFiscale::class, Stdnum\LT\AsmensKodas::class, Stdnum\LU\Matricule::class, Stdnum\PL\Pesel\Pesel::class, Stdnum\RO\Cnp\Cnp::class, Stdnum\SE\Personnummer::class, Stdnum\SE\Samordningsnummer::class, Stdnum\SI\Emso::class, Stdnum\SK\Rc::class])
        ->and($results)->toBe(array_fill_keys($population, [1, [], true, false]));
})->with(datesOutsideTheFakerBound());

it('serves a request on the last day of the bound and refuses the same ages a day later, before the first draw', function (): void {
    $last = boundDay(9999, 12, 31);
    $after = boundDay(10000, 1, 1);
    $population = fakeableWith('minAge', 'maxAge');

    $results = [];
    foreach ($population as $class) {
        // Births from 1800 to 2099 are 7,900 to 8,199 years old on 9999-12-31, and a year older the next day.
        $invalid = [];
        for ($seed = 0; $seed < 20; $seed++) {
            $value = (string) $class::fake(minAge: 7900, maxAge: 8199, seed: $seed, now: $last);
            if ($class::check($value, now: $last) !== null) {
                $invalid[] = $value;
            }
        }
        [$messages, $other] = refusalsOver(static fn (int $seed): mixed => $class::fake(minAge: 7901, maxAge: 8200, seed: $seed, now: $after), 20);
        $results[$class] = [$invalid, count($messages), $other, reachedThePrng(static fn (): mixed => $class::fake(minAge: 7901, maxAge: 8200, now: $after))];
    }

    expect($population)->toBe(array_column(unfillableAgeWindows(), 0))
        ->and($results)->toBe(array_fill_keys($population, [[], 1, [], false]));
});

it('refuses an age window that leaves the bound with InvalidArgumentException before the first draw, and clips one that only reaches past it', function (): void {
    $now = boundDay(2026, 6, 15);
    // 2026 - (-292277022657): with a youngest age above it, every birth date of the window precedes the bound.
    $past = 2026 + 292277022657 + 1;
    $population = fakeableWith('minAge', 'maxAge');

    $refused = [];
    $clipped = [];
    foreach ($population as $class) {
        foreach ([[$past, $past], [$past, PHP_INT_MAX], [PHP_INT_MAX, PHP_INT_MAX]] as [$min, $max]) {
            [$messages, $other] = refusalsOver(static fn (int $seed): mixed => $class::fake(minAge: $min, maxAge: $max, seed: $seed, now: $now), 20);
            $refused["{$class} [{$min}, {$max}]"] = [count($messages), $other, reachedThePrng(static fn (): mixed => $class::fake(minAge: $min, maxAge: $max, now: $now))];
        }
        // A window whose oldest end leaves the bound is turned into dates only inside the
        // identifier's century table, so it is served (Deterministic generation and time).
        foreach ([[0, $past], [0, PHP_INT_MAX - 1]] as [$min, $max]) {
            $invalid = [];
            for ($seed = 0; $seed < 20; $seed++) {
                $value = (string) $class::fake(minAge: $min, maxAge: $max, seed: $seed, now: $now);
                if ($class::check($value, now: $now) !== null) {
                    $invalid[] = $value;
                }
            }
            $clipped["{$class} [{$min}, {$max}]"] = $invalid;
        }
    }

    expect($population)->toBe(array_column(unfillableAgeWindows(), 0))
        ->and($refused)->toHaveCount(39)
        ->and($refused)->toBe(array_fill_keys(array_keys($refused), [1, [], false]))
        ->and($clipped)->toHaveCount(26)
        ->and($clipped)->toBe(array_fill_keys(array_keys($clipped), []));
});


it('enumerates every bounded input-date generation domain and refuses its lower neighbour before drawing', function (): void {
    $domains = boundedDateFakerDomains();
    $newDated = array_values(array_diff(fakeableWith('birthDate'), [Stdnum\PL\Pesel\Pesel::class, Stdnum\RO\Cnp\Cnp::class]));
    expect(array_keys($domains))->toBe($newDated)->and($domains)->toHaveCount(20);
    foreach ($domains as $class => [$first, $last]) {
        $day = new DateTimeImmutable($first, new DateTimeZone('UTC'));
        [$messages, $other] = refusalsOver(static fn (int $seed): mixed => $class::fake(now: $day->modify('-1 day'), seed: $seed), 20);
        expect($messages)->toHaveCount(1)->and($other)->toBe([])
            ->and(reachedThePrng(static fn (): mixed => $class::fake(now: $day->modify('-1 day'))))->toBeFalse();
        foreach ([$day, new DateTimeImmutable($last, new DateTimeZone('UTC'))] as $boundary) {
            foreach ([0, 1, 42, -1] as $seed) {
                try {
                    $identifier = $class::fake(birthDate: $boundary, now: $boundary, seed: $seed);
                } catch (InvalidNumberException $error) {
                    $this->fail(sprintf('%s rejected its own generated boundary value for %s and seed %d (%s).', $class, $boundary->format('Y-m-d'), $seed, $error::class));
                }
                $reason = checkTakesNow($class) ? $class::check($identifier->compact(), now: $boundary) : $class::check($identifier->compact());
                expect((string) $identifier)->not->toBe('')->and($reason)->toBeNull();
            }
        }
    }
});
