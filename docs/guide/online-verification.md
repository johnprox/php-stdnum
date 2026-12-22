# Verify EU VAT registration with VIES

Parsing a VAT number checks its national structure offline. For an authorized check of cross-border registration, use the separate `Stdnum\Vies\Vies` client. The two examples below run locally and send **no requests to VIES**. Save each as `example.php` next to `vendor/` and run `php example.php`.

## Onboard a supplier

For an EU form that collects a VAT number **with its country prefix**, use `Stdnum\EU\Vat` (`eu.vat`). It selects the national validator and keeps the prefix in its canonical form. For a German-only field, use `Stdnum\DE\Vat` (`de.vat`) and store the country alongside the national digits. [EU VAT dispatch rules](../reference/eu.md#eu-vat-provenance-and-dispatch) · [Build a prefixed number from a national value](../reference/eu.md#country-prefix-and-dispatch)

This example needs the [core package](../../README.md#installation) and PHP's `pdo_sqlite` extension for the in-memory supplier table. Parse each input once and return the typed reason before writing anything on failure.

```php
<?php
require __DIR__.'/vendor/autoload.php';

use Stdnum\Contract\InvalidReason;
use Stdnum\EU\InvalidVatException;
use Stdnum\EU\Vat;

function onboard(PDO $db, int $id, string $input): ?InvalidReason
{
    try {
        $vat = Vat::parse($input);
    } catch (InvalidVatException $failure) {
        return $failure->reason;
    }

    $insert = $db->prepare(
        'INSERT INTO suppliers (id, vat_number) VALUES (?, ?)'
    );
    $insert->execute([$id, $vat->compact()]);

    return null;
}

$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE suppliers (id INTEGER, vat_number TEXT)');

onboard($db, 1, 'DE 135 792 460');
echo $db->query('SELECT vat_number FROM suppliers')->fetchColumn(),
    PHP_EOL;

$failure = onboard($db, 2, 'DE 135 792 461');
echo $failure?->value, PHP_EOL;
```

The first line prints `DE135792460` for the synthetic supplier. Changing the last digit prints `invalid_checksum` and leaves the table with one row. [Laravel form requests and casts](../integrations/laravel.md) · [Symfony validation](../integrations/symfony.md) · [Doctrine types](../integrations/doctrine.md)

## Check a registration

Install these packages in an empty Composer project to try the verifier. Guzzle supplies the PSR-18 HTTP client and its PSR-7 package supplies the PSR-17 request factory. Symfony Cache implements the PSR-16 interface from `psr/simple-cache`. The verifier requires a cache object even if you choose to store nothing. All these packages are optional for offline validation.

```sh
composer require "php-stdnum/php-stdnum:^0.5.0" \
    "guzzlehttp/guzzle:^7.10" "guzzlehttp/psr7:^2.8" \
    "symfony/cache:^7.4" "psr/simple-cache:^3.0"
```

[Guzzle's mock handler](https://docs.guzzlephp.org/en/stable/testing.html#mock-handler) returns three responses in order. A fresh in-memory cache and `ttl: 0` ensure that even the first positive result cannot mask the next response. The synthetic VAT number stays inside this process.

```php
<?php
require __DIR__.'/vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use Stdnum\EU\Vat;
use Stdnum\Vies\Vies;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Psr16Cache;

$accepted = '{"isValid":true,"userError":"VALID"}';
$rejected = '{"isValid":false,"userError":"INVALID"}';
$mock = new MockHandler([
    new Response(200, [], $accepted),
    new Response(200, [], $rejected),
    new Response(503),
]);

$verifier = new Vies(
    new Client(['handler' => $mock]),
    new HttpFactory(),
    new Psr16Cache(new ArrayAdapter()),
    cacheKeySecret: random_bytes(32),
    ttl: 0,
);

$vat = Vat::parse('DE 135 792 460');
for ($i = 0; $i < 3; ++$i) {
    $result = $verifier->verify($vat);
    echo $result->status->name;
    if ($result->reason !== null) {
        echo ' (', $result->reason->value, ')';
    }
    echo PHP_EOL;
}
```

Branch on `$result->status` using `Stdnum\Verification\ExistenceStatus`. The rows below show the program's three output lines and how to handle each outcome.

| Output | Application decision |
| --- | --- |
| `Exists` | Record confirmation of cross-border registration at the time checked. |
| `NotExists` | Review registration. The service returned both `INVALID` and `false`. A domestically registered trader may receive this result. It supplies no structural validation rule. |
| `Undetermined (service_unavailable)` | Keep verification pending. Use `$result->reason` to decide when to retry within a bounded backoff policy. Preserve earlier completed checks. |

Timeouts, rate limits, unavailable member states, malformed responses and contradictory replies also yield `Undetermined`. A bare `false` without the explicit negative code cannot settle registration. [Commission response vocabulary](https://ec.europa.eu/taxation_customs/vies/rest-api/translations?lang=en)

### Eligible VAT types

`verify()` takes a `Stdnum\Verification\ExistenceVerifiable` object. In v0.4.0 the [registry](../reference/api.md#registry-and-detection) has 28 implementing types. Use `eu.vat` or one of the following national selectors.

- `at.vat`, `be.vat`, `bg.vat`, `cy.vat`, `cz.vat`, `de.vat`, `dk.vat`, `ee.vat`, `es.vat`
- `fi.vat`, `fr.vat`, `gr.vat`, `hr.vat`, `hu.vat`, `ie.vat`, `it.partita_iva`, `lt.vat`, `lu.vat`
- `lv.vat`, `mt.vat`, `nl.vat`, `pl.vat`, `pt.vat`, `ro.vat`, `se.vat`, `si.vat`, `sk.vat`

### Network boundary

In a separate application service, inject a real PSR-18 client only for an authorized lookup. With the cURL handler, for example, `new Client(['connect_timeout' => 2.0, 'timeout' => 5.0])` sets [connection and total timeouts in seconds](https://docs.guzzlephp.org/en/stable/request-options.html#connect-timeout). Choose deadlines within the application's response budget, including read timeouts where supported. Keep the mock in tests.

Constructing `Vies` makes no request. With a real transport, calling `verify()` on a cache miss or read failure sends the country and VAT number in a GET URL to the European Commission. Protect request logs accordingly. The client uses the REST endpoint behind the VIES website. The Commission's contracted interface is SOAP, and the REST response can change.

When recording a check, associate the supplier and canonical VAT number with the status, optional reason and receipt time. The answer may come from cache and carries no authority timestamp. The application remains responsible for tax treatment and regulatory requirements.

## Caching and privacy

The example uses a temporary key. For a shared cache, supply a stable, nonempty secret from application configuration and keep it separate from the cache backend. Positive results are cached for one day by default. Negative results are cached only if you supply a positive `negativeTtl`. Undetermined results are never cached. A failed cache write preserves the completed result. Use `cacheReadFailures()` and `cacheWriteFailures()` or the optional `onCacheFailure` observer to monitor the store.

The default result and cache entry omit trader names and addresses. Set `cacheTraderInfo: true` only if you are authorized to receive and retain those details. They may identify a sole trader. Configure access and retention accordingly.
