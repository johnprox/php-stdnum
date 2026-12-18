# Security policy

## Report privately

Report a vulnerability or personal data found in this repository through GitHub’s **Security → Advisories → Report a vulnerability** (preferred) or privately by email at [security@php-stdnum.org](mailto:security@php-stdnum.org). [GitHub private vulnerability reporting](https://github.com/php-stdnum/php-stdnum/security/advisories/new)

Include the affected version and describe the issue, the application boundary involved and the potential security impact. Provide a minimal reproduction using synthetic data. Keep real personal identifiers, production data and credentials out of the report. We coordinate the fix and disclosure date with reporters and credit them unless they prefer otherwise.

Use either private channel for unintended disclosure through library masking, serialization, exceptions or adapters, denial of service from adversarial input, or a validation error with a demonstrated security impact. Use GitHub Issues for ordinary correctness bugs without security impact, such as false positives, false negatives and formatting errors, and for documented coverage gaps. [Public issue templates](https://github.com/php-stdnum/php-stdnum/issues/new/choose)

During the 0.x series, only the latest release receives security fixes. Laravel 12 and 13 are the supported Laravel families. Laravel 11 is a legacy compatibility target outside the current support and CI matrix. [Compatibility](docs/guide/compatibility.md)

## Protect identifiers in applications

String conversion, JSON, native serialization, editable fields and ORM converters can disclose the full identifier, including payment card and passport numbers. Select a masked representation explicitly when the recipient needs only a partial value. Application storage controls must protect both the database and serialized objects.

Treat decoded fields and expected values in personal requirements as sensitive. Avoid logging policies, cached constraints or complete violations. A Symfony violation can retain its constraint even when its message discloses no personal details. [Cache isolation and deployment](docs/integrations/symfony.md#cached-constraints)

Package-generated validation messages omit the submitted value. Input-bearing parameters use SensitiveParameter, and the per-type exception property retains its documented redacted or bounded form. Framework-owned requests, form error data, traces, logs and scalar queries have their own disclosure behavior. Applications decide who can access identifiers, how to protect transfer and storage, and when to delete them. The generic converter provides no PCI storage assurance. The Indian VID checker is transient. [Serialization and persistence](docs/guide/serialization.md)

## Data in this repository

Use synthetic personal numbers or specimens the issuer explicitly identifies as fictional. Swedish personal-number fixtures include Skatteverket test personnummer and samordningsnummer that the agency blocks from real assignment. Use synthetic or published sandbox PANs.

The repository also includes real organisation identifiers to test rules against issuance. The authority corpora document their sources, dates, legal-person filters and reuse terms. Examples include company VAT registrations confirmed by VIES or a national register, Luxembourg legal-person matricules and published corporate registry identifiers. The vectors retain the Agenzia delle Entrate's published Partita IVA and some VAT examples from other libraries that may be real company registrations. The test tree is excluded from distribution archives. [Corpus disclosures](tests/Reality/corpora/README.md) · [Notices and attribution](NOTICE.md)
