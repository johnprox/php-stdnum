#!/usr/bin/env python3
# SPDX-FileCopyrightText: 2026 Gabriel Marinescu and php-stdnum contributors
# SPDX-License-Identifier: MIT
"""Verify the packaged NACE maps, or reproduce them from pinned OJ and Eurostat sources."""
import argparse
from collections import Counter
from hashlib import sha256
from pathlib import Path
import re
import xml.etree.ElementTree as ET


OUTPUT = Path(__file__).resolve().parents[1] / 'resources/eu'
# SHA-256 of the original OJ and Eurostat publications (see eu.nace_rev2_1).
SOURCES = {
    'nace-rev2.xhtml': '3c24afdb65e7c453026031296bb8e2cb1bf8c4a57d4e794f11e06d6dc094f83e',
    'nace-rev21.xhtml': '94da84c3995261681e8505b6ffd60f1b2fdbbc9961e6986703dffe4d597b5e34',
    'nace-rev21-corrigendum.xhtml': '181ea96c5f54d4d637dd064f1e2a16fc68ace46571d81c6cf0bddac15242ac41',
    'nace2-skos.rdf': '2a6b59703b10ee31d91f855df02cb543da01ff29430ab9895521532e5920c8e3',
    'nace2-1-skos.rdf': '1c2bbd683cf1695e3918765e82e9f3f63feadb7be49d7f2eb9866b6549ff3e90',
}
ARTIFACTS = {
    'nace-matches.php': 'b084faee70e114cff9efa2cc8b07a6e95f0b94d729234288176470cd177d7a0f',
    'nace-rev2.php': '2c5d5e78056a8d84bf48d5632d07d617cd9161d411120bc3c420e8c11a098ce1',
    'nace-rev2-labels.php': '84466b5408a1a1c093c73a14909324150352d31d0c3481123ad790d13a591f9c',
    'nace-rev21.php': '2923f27f5b3277b0ca58b637a2ddfbc8a9356f7966cc0c1e09d8c05eae57a54e',
    'nace-rev21-labels.php': 'a0b58d229c63b02aee959b3a5713c8da0617911fa89ad12f1cdbbf56a29ecb97',
}
NS = {'x': 'http://www.w3.org/1999/xhtml', 'rdf': 'http://www.w3.org/1999/02/22-rdf-syntax-ns#',
      'skos': 'http://www.w3.org/2004/02/skos/core#'}
RDF_RESOURCE = '{' + NS['rdf'] + '}resource'


def read_source(directory, name):
    digest = SOURCES[name]
    path = directory / name
    if not path.exists():
        path = directory / (digest[:16] + '-' + name)
    data = path.read_bytes()
    if sha256(data).hexdigest() != digest:
        raise ValueError(f'Unexpected source bytes: {path}')
    return ET.fromstring(data)


def words(element):
    return ' '.join(''.join(element.itertext()).split())


def annex(document, counts):
    expected_headers = ['Division', 'Group', 'Class']
    tables = []
    for table in document.findall('.//x:table', NS):
        rows = table.findall('x:tbody/x:tr', NS)
        if len(rows) >= 2 and [words(td) for td in rows[1].findall('x:td', NS)][:3] == expected_headers:
            tables.append(rows[2:])
    if len(tables) != 1:
        raise ValueError('Expected one NACE annex with Division, Group and Class columns')
    rows = {}
    ancestry = []
    size = Counter()
    patterns = (r'[A-Z]', r'[0-9]{2}', r'[0-9]{2}\.[0-9]', r'[0-9]{2}\.[0-9]{2}')
    for row in tables[0]:
        division, group, klass, label, *_ = [words(td) for td in row.findall('x:td', NS)]
        section = re.fullmatch(r'SECTION ([A-Z]) [—–] (.+)', label)
        populated = [(level, val) for level, val in enumerate((division, group, klass), 1) if val]
        if section:
            populated.append((0, section.group(1)))
            label = section.group(2)
        [(level, code)] = populated
        if not re.fullmatch(patterns[level], code) or not label or code in rows or level > len(ancestry):
            raise ValueError(f'Invalid or duplicate NACE row: {code!r}')
        parent = ancestry[level - 1] if level else None
        if level >= 2 and not code.startswith(parent):
            raise ValueError(f'{code} outside the preceding parent {parent}')
        rows[code] = parent, label
        ancestry[level:] = [code]
        size[level] += 1
    if tuple(size[i] for i in range(4)) != counts:
        raise ValueError(f'Annex inventory disagrees with edition controls: {size}')
    return rows


def correct_section_u(rows, document):
    paragraphs = [words(p) for p in document.findall('.//x:p', NS)]
    old = re.fullmatch(r'‘SECTION U – (.+)’,', paragraphs[paragraphs.index('for:') + 1])
    new = re.fullmatch(r'‘SECTION U – (.+)’\.', paragraphs[paragraphs.index('read:') + 1])
    if old is None or new is None or rows['U'] != (None, old.group(1)) or old.group(1) == new.group(1):
        raise ValueError('Corrigendum does not match the enacted section U title')
    rows['U'] = None, new.group(1)


def corroborate(rows, document, scheme):
    base = 'http://data.europa.eu/ux2/' + scheme + '/'
    nodes = {}
    links = {}
    for item in document.findall('rdf:Description', NS):
        in_scheme = item.find('skos:inScheme', NS)
        if in_scheme is None or in_scheme.get(RDF_RESOURCE) != base + scheme:
            continue
        uri = item.attrib['{' + NS['rdf'] + '}about']
        broader = item.find('skos:broader', NS)
        parent = None if broader is None else broader.attrib[RDF_RESOURCE]
        notation = item.findtext('skos:notation', namespaces=NS)
        if not notation or uri in nodes:
            raise ValueError(f'Missing notation or duplicate Eurostat concept {uri}')
        nodes[uri] = notation, parent
        target = 'http://data.europa.eu/ux2/' + ('nace2/' if scheme == 'nace2.1' else 'nace2.1/')
        links[notation] = [ref.attrib[RDF_RESOURCE][len(target):] for ref in item.findall('skos:closeMatch', NS)
                           if ref.attrib[RDF_RESOURCE].startswith(target)]
    facts = {code: None if parent is None else nodes[parent][0] for code, parent in nodes.values()}
    if len(facts) != len(nodes) or facts != {code: pair[0] for code, pair in rows.items()}:
        raise ValueError('Eurostat SKOS membership or immediate parents disagree with the legal annex')


    return links


def correspondence(links):
    # Resolve exact SKOS URI tails to annex notation in the other edition.
    keys = {edition: {code.replace('.', ''): code for code in rows} for edition, rows in links.items()}
    result, pairs = {}, {}
    for edition, other in [('2', '21'), ('21', '2')]:
        pairs[edition] = set()
        for code, refs in sorted(links[edition].items()):
            targets = sorted(keys[other][ref] for ref in refs)
            if (not targets) != (edition == '21' and code == '46.89') or len(set(targets)) != len(targets):
                raise ValueError(f'Unexpected Eurostat correspondence for {edition}:{code}')
            for match in targets:
                if len(match) != len(code):
                    raise ValueError(f'Cross-level match for {edition}:{code}')
                pairs[edition].add((code, match) if edition == '2' else (match, code))
            result[edition + ':' + code] = (' '.join(targets),)
    if pairs['2'] != pairs['21'] or len(pairs['2']) != 1597:
        raise ValueError('Eurostat correspondence directions disagree')
    return render(result, 0)


def php_string(value):
    if value is None:
        return 'null'
    return "'" + value.replace('\\', '\\\\').replace("'", "\\'") + "'"


def render(rows, field):
    lines = ['<?php', '', 'declare(strict_types=1);', '', '// Generated by bin/generate-nace.py. See NOTICE.md for attribution.', 'return [']
    lines.extend(f'    {php_string(code)} => {php_string(pair[field])},' for code, pair in rows.items())
    return ('\n'.join([*lines, '];', ''])).encode()


def generate(directory):
    maps, links = {}, {}
    for stem, dataset, scheme, counts in [('nace-rev2', 'nace2', 'nace2', (21, 88, 272, 615)),
                                          ('nace-rev21', 'nace2-1', 'nace2.1', (22, 87, 287, 651))]:
        rows = annex(read_source(directory, stem + '.xhtml'), counts)
        if stem == 'nace-rev21':
            correct_section_u(rows, read_source(directory, stem + '-corrigendum.xhtml'))
        links[stem.removeprefix('nace-rev')] = corroborate(rows, read_source(directory, dataset + '-skos.rdf'), scheme)
        maps[stem + '.php'] = render(rows, 0)
        maps[stem + '-labels.php'] = render(rows, 1)
    maps['nace-matches.php'] = correspondence(links)
    return maps


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--sources', type=Path, help='directory containing the five original XML files (see eu.nace_rev2_1)')
    parser.add_argument('--write', action='store_true', help='regenerate the five PHP maps after source qualification')
    args = parser.parse_args()
    if args.write and args.sources is None:
        parser.error('--write requires --sources')
    maps = generate(args.sources) if args.sources is not None else {}
    if maps and {name: sha256(data).hexdigest() for name, data in maps.items()} != ARTIFACTS:
        raise SystemExit('Regenerated catalogs differ from the immutable edition digests')
    for name, data in maps.items():
        if args.write:
            (OUTPUT / name).write_bytes(data)
        elif (OUTPUT / name).read_bytes() != data:
            raise SystemExit(f'Source rebuild differs from packaged {name}')
    for name, digest in ARTIFACTS.items():
        if sha256((OUTPUT / name).read_bytes()).hexdigest() != digest:
            raise SystemExit(f'Immutable NACE artifact drift: {name}')
    print('NACE Rev. 2 and Rev. 2.1 catalog maps verified' + (' against both annexes and Eurostat hierarchies' if maps else ''))


if __name__ == '__main__':
    main()
