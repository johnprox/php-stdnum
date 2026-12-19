# Doctrine

Use a named DBAL type for each identifier column. A successful write stores canonical text, preserving leading zeros. On conversion back to PHP you get an object of the exact registered class. The DBAL adapter works without Symfony. ORM mapping and DoctrineBundle integration are optional. [Compatibility](../guide/compatibility.md)

[Register types](#register-types-and-map-a-column) · [Read and write](#read-and-write-values) · [ORM](#orm-configuration) · [DoctrineBundle](#symfony-and-doctrinebundle) · [Schema changes](#schema-changes-and-value-replacement) · [SQLite example](#store-and-read-a-pesel-with-dbal)

## Register types and map a column

Install the library and a compatible DBAL version in the application. For an ORM entity, also install a compatible Doctrine ORM 3.

```sh
composer require "php-stdnum/php-stdnum:^0.4.0" 'doctrine/dbal:^3.10 || ^4.5'
```

Register the types once at bootstrap.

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

Names derive from stable selectors. For example, `ro.cnp` maps to `stdnum_ro_cnp`, and `eu.vat` to `stdnum_eu_vat`. `typeMap()` returns all name/class pairs even without DBAL installed. `assertCompatible()` checks existing registrations. `registerAll()` verifies the whole mapping before registration and preserves existing instances with the expected mappings. A conflicting name or class raises a configuration error. On DBAL 4.6, inspecting registrations can resolve lazy types during iteration. [Generated type map](../../resources/doctrine/types.generated.php) · [DBAL type registry](https://github.com/doctrine/dbal/blob/1b56fbfb22704712786fea81ff4bb156fcc6427e/src/Types/TypeRegistry.php)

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

Given a DBAL `$connection` and mapped classes in `Entity/`, configure an ORM 3.7 or 3.8 EntityManager as follows. On PHP 8.4 or newer, enable native lazy objects before constructing it. Symfony VarExporter 8.x requires this mode.

```php
$configuration = \Doctrine\ORM\ORMSetup::createAttributeMetadataConfiguration(
    [__DIR__.'/Entity'],
    isDevMode: true,
);
if (PHP_VERSION_ID >= 80400) {
    $configuration->enableNativeLazyObjects(true);
}
$entityManager = new \Doctrine\ORM\EntityManager($connection, $configuration);
```

## Symfony and DoctrineBundle

Keep the bundles already listed in `config/bundles.php`, make sure FrameworkBundle and DoctrineBundle are among them and add StdnumBundle. Then enable Doctrine in the package configuration.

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

The bundle supplies the generated mappings. A guard checks the effective type registrations before connection creation to catch global or application configuration conflicts. This includes tagged overrides and nonshared type services. The original factory creates each connection. An explicitly enabled integration requires DBAL and an active DoctrineBundle. The standard connection-local provider generated by DoctrineBundle is checked against the same effective registrations. At connection creation, the guard checks the effective provider for wrong-class resolution and prohibited aliases, including providers set later in container compilation. Custom replacement providers remain unsupported. If one omits a registration, DBAL can report an unknown type during conversion. [DoctrineBundle type registration](https://github.com/doctrine/DoctrineBundle/blob/467740778a47d0bb9833dd94ee5d4e5151f7c70f/src/DependencyInjection/Compiler/RegisterDbalTypePass.php#L254) · [Connection factory](https://github.com/doctrine/DoctrineBundle/blob/467740778a47d0bb9833dd94ee5d4e5151f7c70f/src/ConnectionFactory.php#L176)

DoctrineBundle 2 works with Symfony 6.4/7.x. On PHP 8.4+, set `doctrine.orm.enable_native_lazy_objects: true` when using native lazy objects, including with VarExporter 8.x. DoctrineBundle 3 requires PHP 8.4+, enables native lazy objects and uses DBAL 4. The tested Symfony 8.1 configuration uses Bundle 3.

## Schema changes and value replacement

DBAL 3 preserves a named type through DC2Type comment hints. With DBAL 4, schema introspection returns ordinary string columns and the entity mapping retains the identifier meaning. Schema comparison and migration SQL depend on the database platform. Reading a formatted legacy value leaves its stored text unchanged. Migrate integer columns or stored values explicitly, accounting for zeros lost to numeric storage or changes to parsing policy.

ORM 3.7.6 compares replacement objects by identity, so an equivalent new object can create a change set. ORM 3.8 compares converted database values and can leave an equal replacement clean. For consistent application behavior, compare the class and `compact()` before assigning the property. [ORM 3.7.6 UnitOfWork](https://github.com/doctrine/orm/blob/3.7.6/src/UnitOfWork.php#L664-L673) · [ORM 3.8 comparison](https://github.com/doctrine/orm/blob/243f25157055d553da52d7c4bbe73c4623dadc61/src/UnitOfWork.php#L1147-L1180)

## Read derived fields after hydration

Use the existing column type to persist canonical text. For example, after loading a non-null `stdnum_pl_pesel` value, call `$record->pesel->ageInYears($reference)` with a civil reference day.
Keep [personal requirements](../reference/api.md#comparing-personal-fields) at the application boundary. They add no columns or automatic checks to DBAL, and nullable columns still hydrate as null.

## Store and read a PESEL with DBAL

This standalone SQLite example needs [DBAL](#register-types-and-map-a-column), the `pdo_sqlite` extension and Composer's autoloader. It writes a synthetic identifier to an in-memory table using a named parameter type. The raw read returns text, so convert it before reading any fields.

```php
use Doctrine\DBAL\DriverManager;
use Stdnum\Doctrine\IdentifierTypeRegistry;
use Stdnum\PL\Pesel\Pesel;

IdentifierTypeRegistry::registerAll();
$db = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
$db->executeStatement('CREATE TABLE customers (pesel VARCHAR(128))');

$day = new DateTimeImmutable('2026-03-01 UTC');
$fixture = Pesel::fake(birthDate: new DateTimeImmutable('2006-03-02 UTC'), seed: 42, now: $day);
$type = 'stdnum_pl_pesel';
$db->insert('customers', ['pesel' => $fixture], ['pesel' => $type]);

$text = $db->fetchOne('SELECT pesel FROM customers');
$number = $db->convertToPHPValue($text, $type);
var_dump($text === $fixture->compact()); // bool(true)
echo $number->ageInYears($day), PHP_EOL; // 19
var_dump($db->convertToPHPValue(null, $type)); // NULL
```

Keep the original column as text through a migration. Check for invalid rows before enabling typed reads and resolve rejected values against the authorized source. A default mapping stores the complete identifier. Restrict access to the column and the derived fields. [PESEL rules](../reference/pl.md#pl-pesel-provenance) · [Storage and disclosure](../guide/serialization.md)
