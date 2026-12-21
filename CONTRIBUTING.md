# Contributing to php-stdnum

For a documentation fix, edit the relevant guide and check its links and examples. For a wrong validation result, start with a small failing example. The German VAT [test](tests/DE/VatTest.php), [synthetic vectors](tests/DE/TestVectors.php) and [implementation](src/DE/Vat.php) show how the pieces fit together.

**Fluent in a supported language?** You can [comment on the translation review](https://github.com/php-stdnum/php-stdnum/issues/16) without knowing PHP or setting up a checkout. A suggestion for one message helps. We also welcome full catalogue reviews, even if you found nothing to change. Include the locale and keep message keys and placeholders intact.

## 1. Set up a checkout

Use Composer 2 and a 64-bit PHP CLI (8.3–8.6). Development checks use BCMath and PDO SQLite. Some fixture builders also require Python 3 or Node.js. Install dependencies with the PHP version you intend to run.

```sh
git clone https://github.com/php-stdnum/php-stdnum.git
cd php-stdnum
composer install
composer check-platform-reqs
vendor/bin/pest tests/DE/VatTest.php --parallel
```

## 2. Make a change

- **Documentation** belongs in the [user guides, integration guides, reference or development guides](docs/README.md). Edit a catalogue's generator or reviewed input when its output needs a correction.
- **Translations** can also be submitted by pull request. Follow the [translation guide](docs/development/translations.md#editing-or-adding-a-locale), edit the source JSON and include the regenerated files. Use `Refs #16` to keep the review open.
- **Identifier rules** need an issuing authority, the exact field and an applicable edition or period. Derive a synthetic vector independently or use an explicitly fictional issuer specimen. Change one field to exercise the rejection, assert the typed reason and see the assertion fail before editing the validator. After the change, run the focused test again. [Researching identifier rules](docs/development/research.md)
- **New identifiers** follow a neighbouring value object. Declare the country or global scheme, purpose and stable selector. Add the contract and adapter fixtures. **New generators** also need independent seeded vectors, option boundaries and a reviewed generation domain. [Implementation contracts](docs/development/architecture.md) · [Generated files and fixtures](docs/development/testing.md#generated-files-and-fixtures)

For a documentation change, check affected examples, links, metadata and generated files. For an implementation change, run the relevant Pest tests and quality checks. `--parallel` lets Pest choose the number of workers for your machine. [Testing guide](docs/development/testing.md)

## 3. Open a pull request

Pull requests run ordinary CI, including offline authority replay. Maintainers run live authority checks weekly and request hosted mutation measurements separately. [Workflow and test commands](docs/development/testing.md)

Describe the change and how you checked it. For a rule, link its primary source, quote the passages identifying the field and the rule, and include the failing and passing test results. Keep commits independently revertible, use a short [Conventional Commit](https://www.conventionalcommits.org/) subject and record user-visible changes under Unreleased in the [changelog](CHANGELOG.md).

Use synthetic or explicitly fictional identifiers for people in reports, fixtures and pull requests. Report incorrect results as bugs, evidence gaps as known limitations, and vulnerabilities or personal-data exposures privately. [Security policy](SECURITY.md) · [Code of Conduct](CODE_OF_CONDUCT.md)
