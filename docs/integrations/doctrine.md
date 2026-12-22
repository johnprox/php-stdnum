# Doctrine

Use a named DBAL type for each identifier column. A successful write stores canonical text, preserving leading zeros. On conversion back to PHP you get an object of the exact registered class. The DBAL adapter works without Symfony. ORM mapping and DoctrineBundle integration are optional. [Compatibility](../guide/compatibility.md)

[Register types](#register-types-and-map-a-column) · [Read and write](#read-and-write-values) · [ORM](#orm-configuration) · [DoctrineBundle](#symfony-and-doctrinebundle) · [Schema changes](#schema-changes-and-value-replacement) · [Derived fields](#read-derived-fields-after-hydration) · [SQLite example](#store-and-read-a-pesel-with-dbal) · [Related values](#use-a-related-value-after-hydration)

## Register types and map a column

Install the library and a compatible DBAL version in the application. For a complete example with an entity, start with [ORM configuration](#orm-configuration).

```sh
composer require "php-stdnum/php-stdnum:^0.5.0" 'doctrine/dbal:^3.10 || ^4.5'
```

In the bootstrap file, after loading Composer’s autoloader, register the types once.

```php
use Stdnum\Doctrine\IdentifierTypeRegistry;

IdentifierTypeRegistry::registerAll();
```

In an entity, map the property to the specific type. Put the imports at file scope and the property declaration inside the entity.

```php
use Doctrine\ORM\Mapping as ORM;
use Stdnum\RO\Cnp\Cnp;

#[ORM\Column(type: 'stdnum_ro_cnp', length: 128, nullable: true)]
private ?Cnp $identifier = null;
```

Find the type in the [selector inventory](../../IDENTIFIERS.md) or [identifier catalogue](https://php-stdnum.org/identifiers.html). Names derive from stable selectors. For example, `ro.cnp` maps to `stdnum_ro_cnp`, and `eu.vat` to `stdnum_eu_vat`. `typeMap()` returns all name/class pairs even without DBAL installed. `assertCompatible()` checks existing registrations. `registerAll()` verifies the whole mapping before registration and preserves existing instances with the expected mappings. A conflicting name or class raises a configuration error. Both registry methods accept an optional `Doctrine\DBAL\Types\TypeRegistry` for an isolated registry. Generated classes such as `Stdnum\Doctrine\Types\Generated\RoCnpType` expose both the DBAL name (`TYPE_NAME`) and selector (`TYPE_ID`). On DBAL 4.6, inspecting registrations can resolve lazy types during iteration. [Generated type map](../../resources/doctrine/types.generated.php) · [DBAL type registry](https://github.com/doctrine/dbal/blob/1b56fbfb22704712786fea81ff4bb156fcc6427e/src/Types/TypeRegistry.php)

## Read and write values

The default SQL declaration is `VARCHAR(128)`. Write a valid string or an object of the exact selected class. Reads restore the same type. Null converts to null in either direction and the database enforces `NOT NULL`. Empty or invalid strings, incorrect PHP types and different identifier classes raise `IdentifierConversionException`. This exception extends DBAL’s `ConversionException`. Symfony’s `MapEntity` resolver can therefore treat a malformed lookup as an absent entity. Corrupt stored values still fail during typed hydration. When `MapEntity` hydrates such a row, it can likewise answer 404, as it does for DBAL's own types. Direct conversions still raise the exception. All registered types support canonical text conversion. The application controls storage, access, encryption or tokenization, including for PANs and passports.

Entity hydration converts mapped identifier properties to their registered classes. Raw DBAL fetches return driver scalars. ORM scalar projections, including `getScalarResult()`, can return plain text depending on the projection and hydration mode. Request conversion when consuming such results, and bind the type explicitly for query parameters. The following fragments assume a DBAL connection, a stored string and an ORM query with an `:identifier` parameter.

```php
$value = $connection->convertToPHPValue($storedText, 'stdnum_ro_cnp');
$connection->executeQuery('SELECT identifier FROM customers WHERE identifier = ?', [$value], ['stdnum_ro_cnp']);
$query->setParameter('identifier', $value, 'stdnum_ro_cnp'); // ORM DQL
```

Conversion uses default native parser policy. Shared DBAL types have no per-column clock, options, value or tenant state. Fields requiring custom parser policy need application-specific handling. Storage performs no registration lookup. The package conversion error reports the type, direction and reason. SQL loggers, parameter dumps and application exception handlers may record bound values. Configure those facilities separately.

## ORM configuration

This standalone example uses PHP 8.4 or newer with `pdo_sqlite`, DBAL 4.6 and ORM 3.8. The setup helper needs a cache implementation. Install these packages in an empty directory.

```sh
composer require "php-stdnum/php-stdnum:^0.5.0" 'doctrine/dbal:4.6.*' \
    'doctrine/orm:3.8.*' 'symfony/cache:7.4.*'
```

Save this as `customer.php` beside `composer.json` and run `php customer.php`. It stores a generated CNP in memory and clears the identity map so that the next read must hydrate the entity from SQLite.

```php
<?php
require __DIR__.'/vendor/autoload.php';

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\ORMSetup;
use Stdnum\Doctrine\IdentifierTypeRegistry;
use Stdnum\Doctrine\Types\Generated\RoCnpType;
use Stdnum\RO\Cnp\Cnp;

#[ORM\Entity]
#[ORM\Table(name: 'customers')]
class Customer
{
    #[ORM\Id, ORM\Column]
    public int $id = 1;

    #[ORM\Column(type: RoCnpType::TYPE_NAME, length: 128)]
    public Cnp $identifier;
}

IdentifierTypeRegistry::registerAll();
$connection = DriverManager::getConnection([
    'driver' => 'pdo_sqlite',
    'memory' => true,
]);
$connection->executeStatement(
    'CREATE TABLE customers (id INTEGER PRIMARY KEY, identifier VARCHAR(128))'
);

$config = ORMSetup::createAttributeMetadataConfig([], isDevMode: true);
$config->enableNativeLazyObjects(true);
$entityManager = new EntityManager($connection, $config);

$customer = new Customer();
$customer->identifier = Cnp::fake(
    seed: 42, now: new DateTimeImmutable('2026-06-15 UTC'),
);
$entityManager->persist($customer);
$entityManager->flush();
$entityManager->clear();

$read = $entityManager->find(Customer::class, 1);
echo $read->identifier::class, PHP_EOL; // Stdnum\RO\Cnp\Cnp
```

Here the class is already loaded and requested by name. In an application, supply your entity directories as the first argument so discovery can find the classes. Enable native lazy objects before creating the entity manager on PHP 8.4+, including with Symfony VarExporter 8. PHP 8.3 requires the earlier proxy configuration with `ORMSetup::createAttributeMetadataConfiguration($paths, isDevMode: true)` and no native lazy objects.

## Symfony and DoctrineBundle

If DoctrineBundle is missing, install it with `composer require doctrine/doctrine-bundle`. Keep the existing entries in `config/bundles.php`, check that FrameworkBundle and DoctrineBundle are listed and add StdnumBundle. Enable the Doctrine integration in `config/packages/stdnum.yaml`.

```php
return [
    \Symfony\Bundle\FrameworkBundle\FrameworkBundle::class => ['all' => true],
    \Doctrine\Bundle\DoctrineBundle\DoctrineBundle::class => ['all' => true],
    // ... the application's other bundles
    \Stdnum\Symfony\StdnumBundle::class => ['all' => true],
];
```

```yaml
stdnum:
    validation: false # Required in a Doctrine-only host without symfony/validator.
    doctrine:
        enabled: true
```

The bundle supplies the generated mappings. A guard checks the effective type registrations before connection creation to catch global or application configuration conflicts. This includes tagged overrides and nonshared type services. The original factory creates each connection. An explicitly enabled integration requires DBAL and an active DoctrineBundle. The standard connection-local provider generated by DoctrineBundle is checked against the same effective registrations. At connection creation, the guard checks the effective provider for wrong-class resolution and prohibited aliases, including providers set later in container compilation. The container rejects custom per-connection type providers detected during compilation. If one omits a registration, DBAL can report an unknown type during conversion. [DoctrineBundle type registration](https://github.com/doctrine/DoctrineBundle/blob/467740778a47d0bb9833dd94ee5d4e5151f7c70f/src/DependencyInjection/Compiler/RegisterDbalTypePass.php#L254) · [Connection factory](https://github.com/doctrine/DoctrineBundle/blob/467740778a47d0bb9833dd94ee5d4e5151f7c70f/src/ConnectionFactory.php#L176)

DoctrineBundle 2 works with Symfony 6.4/7.x. On PHP 8.4+, set `doctrine.orm.enable_native_lazy_objects: true` when using native lazy objects, including with VarExporter 8.x. DoctrineBundle 3 requires PHP 8.4+, enables native lazy objects and uses DBAL 4. The tested Symfony 8.1 configuration uses Bundle 3. With DoctrineBundle 2.19.4 and DBAL 4.6, the bundle’s connection factory can emit a deprecation for `Type::hasType()` during registration.

## Schema changes and value replacement

DBAL 3 preserves a named type through DC2Type comment hints. With DBAL 4, schema introspection returns ordinary string columns and the entity mapping retains the identifier meaning. Schema comparison and migration SQL depend on the database platform. If the application uses Doctrine Migrations with Symfony, inspect the output of `php bin/console doctrine:migrations:diff` before applying it. Check the column length and nullability, then round-trip a fixture on the target platform. Reading a formatted legacy value leaves its stored text unchanged. Migrate integer columns or stored values explicitly, accounting for zeros lost to numeric storage or changes to parsing policy.

ORM 3.7.6 compares replacement objects by identity, so an equivalent new object can create a change set. ORM 3.8 compares converted database values and can leave an equal replacement clean. For consistent application behavior, compare the class and `compact()` before assigning the property. [ORM 3.7.6 UnitOfWork](https://github.com/doctrine/orm/blob/3.7.6/src/UnitOfWork.php#L664-L673) · [ORM 3.8 comparison](https://github.com/doctrine/orm/blob/243f25157055d553da52d7c4bbe73c4623dadc61/src/UnitOfWork.php#L1147-L1180)

## Read derived fields after hydration

Use the existing column type to persist canonical text and [read components](../guide/components.md) from the hydrated object. For example, after loading a non-null `stdnum_pl_pesel` value, call `$record->pesel->ageInYears($reference)` with a civil reference day.
Keep [personal requirements](../guide/personal-requirements.md) at the application boundary. They add no columns or automatic checks to DBAL, and nullable columns still hydrate as null.

## Store and read a PESEL with DBAL

This standalone SQLite example needs [DBAL](#register-types-and-map-a-column), the `pdo_sqlite` extension and Composer's autoloader. Save the file in the project root. With DBAL 3.10, configure `Doctrine\DBAL\Schema\DefaultSchemaManagerFactory` on your connection configuration to avoid the legacy schema manager deprecation. DBAL 4 uses it by default. It writes a synthetic identifier to an in-memory table using a named parameter type. The raw read returns text, so convert it before reading any fields.

```php
<?php
require __DIR__.'/vendor/autoload.php';

use Doctrine\DBAL\DriverManager;
use Stdnum\Doctrine\IdentifierTypeRegistry;
use Stdnum\PL\Pesel\Pesel;

IdentifierTypeRegistry::registerAll();
$db = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
$db->executeStatement('CREATE TABLE customers (pesel VARCHAR(128))');

$day = new DateTimeImmutable('2026-03-01 UTC');
$fixture = Pesel::fake(
    birthDate: new DateTimeImmutable('2006-03-02 UTC'), seed: 42, now: $day,
);
$type = 'stdnum_pl_pesel';
$db->insert('customers', ['pesel' => $fixture], ['pesel' => $type]);

$text = $db->fetchOne('SELECT pesel FROM customers');
$number = $db->convertToPHPValue($text, $type);
var_dump($text === $fixture->compact()); // bool(true)
echo $number->ageInYears($day), PHP_EOL; // 19
var_dump($db->convertToPHPValue(null, $type)); // NULL
```

Keep the original column as text through a migration. Check for invalid rows before enabling typed reads and resolve rejected values against the authorized source. A default mapping stores the complete identifier. Restrict access to the column and the derived fields. [PESEL rules](../reference/pl.md#pl-pesel-provenance) · [Storage and disclosure](../guide/serialization.md)

## Use a related value after hydration

A `stdnum_ca_gst_hst` column hydrates to the full program account. Call `$account->toBusinessNumber()` on that object for a [Canadian registration lookup key](../guide/americas-and-australia.md#business-accounts-and-establishments). If you need both columns, map the business number separately as `stdnum_ca_business_number`. Conversions leave the source object unchanged and the account column continues to reject a bare business number.
