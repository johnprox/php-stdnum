#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Build minimal IBAN facts and independent vectors from pinned SWIFT sources.

Usage: python3 tests/Global/Iban/build-fixtures.py --registry-txt <103.txt>
       --registry-pdf <103.pdf> [--check]
No validator, production country table, PHP RNG or third-party library is read.
SWIFT's publications are not bundled; supply the public Release 103 downloads.
"""

from __future__ import annotations

import argparse
import csv
import hashlib
import io
import json
import re
import subprocess
from pathlib import Path

TXT_SHA256 = "ad13d9595a991790ad1a5a1363d574a43357c710e3bce2170f95c9bef8932df0"
PDF_SHA256 = "4f352af630187cf9253619d8a46d37edc0e6cecddecfe5dcaa69ac52035f958a"
COUNTRIES = "AD AE AL AT AZ BA BE BG BH BI BR BY CH CR CY CZ DE DJ DK DO EE EG ES FI FK FO FR GB GE GI GL GR GT HN HR HU IE IL IQ IS IT JO KW KZ LB LC LI LT LU LV LY MC MD ME MK MN MR MT MU NI NL NO OM PK PL PS PT QA RO RS RU SA SC SD SE SI SK SM SO ST SV TL TN TR UA VA VG XK YE".split()


def expand(value: str) -> str:
    return "".join(str(ord(c.upper()) - 55) if c.isalpha() else c for c in value)


def construct(country: str, bban: str) -> str:
    # Python arbitrary-precision integer, not streaming machine-int arithmetic.
    control = 98 - int(expand(bban + country + "00")) % 97
    return country + f"{control:02}" + bban


def remainder(value: str) -> int:
    return int(expand(value[4:] + value[:4])) % 97


def grammar(notation: str) -> str:
    pieces = re.findall(r"(\d+)!([nac])", notation)
    assert "".join(n + "!" + c for n, c in pieces) == notation
    return "".join({"n": "[0-9]", "a": "[A-Z]", "c": "[A-Z0-9]"}[c] + "{" + n + "}" for n, c in pieces)


def synthetic_bban(country: str, notation: str) -> str:
    """Choose one deterministic test character at every national BBAN position."""
    alphabets = {"n": "0123456789", "a": "ABCDEFGHIJKLMNOPQRSTUVWXYZ",
                 "c": "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"}
    body = []
    for width, kind in re.findall(r"(\d+)!([nac])", notation):
        alphabet = alphabets[kind]
        for _ in range(int(width)):
            index = len(body) + 1
            byte = hashlib.sha256(f"IBAN test {country} {index}".encode()).digest()[0]
            body.append(alphabet[byte % len(alphabet)])
    return "".join(body)


def get_sources(txt_path: Path, pdf_path: Path) -> list[dict]:
    txt = txt_path.read_bytes()
    pdf = pdf_path.read_bytes()
    assert hashlib.sha256(txt).hexdigest() == TXT_SHA256, "Wrong, corrupt or stale SWIFT TXT"
    assert pdf.startswith(b"%PDF-"), "SWIFT PDF response is not a PDF"
    assert hashlib.sha256(pdf).hexdigest() == PDF_SHA256, "Wrong, corrupt or stale SWIFT PDF"
    text = subprocess.run(["pdftotext", "-layout", str(pdf_path), "-"], check=True, capture_output=True, text=True).stdout
    assert "Release 103 – Sep 2026" in text
    pages = text.split("\f")
    assert len(pages) == 98 and "Version 103" in pages[5] and "BR updated." in pages[5]
    rows = list(csv.reader(io.StringIO(txt.decode("cp1252")), delimiter="\t"))
    assert rows[0] == ["Data element"] + ["Description - Pattern - Example"] * 89
    assert all(len(row) == 90 for row in rows)
    data = {row[0]: row[1:] for row in rows if row[0]}
    assert data["IBAN prefix country code (ISO 3166)"] == COUNTRIES
    result = []
    for index, country in enumerate(COUNTRIES):
        def cell(key: str) -> str:
            return data[key][index]

        profile = {
            "country": country,
            "length": int(cell("IBAN length")),
            "bban": cell("BBAN structure"),
            "bank": cell("Bank identifier position within the BBAN"),
            "branch": cell("Branch identifier position within the BBAN") or None,
        }
        sample = cell("IBAN electronic format example")
        assert sample[:2] == country and len(sample) == profile["length"]
        assert len(sample) == 4 + int(cell("BBAN length"))
        assert re.fullmatch(grammar(profile["bban"]), sample[4:])
        assert remainder(sample) == 1
        assert construct(country, sample[4:]) == sample
        assert cell("IBAN structure").startswith(country + "2!n")
        # CZ renders 4!n16!n as 4!n6!n10!n in its IBAN row. Compare the
        # actual per-position classes, without manufacturing a discrepancy.
        position_classes = lambda value: "".join(c * int(n) for n, c in re.findall(r"(\d+)!([nac])", value))
        assert position_classes(cell("IBAN structure")[len(country + "2!n"):]) == position_classes(profile["bban"])
        # Read BOTH actual downloads. PDF layout differs for BY's example and
        # LC's heading; check dimensions/positions and specimen independently.
        page = pages[index + 7]

        def pdf_field(key: str) -> str:
            found = re.search(r"^ *" + re.escape(key) + r"(?: +([^\n]+))?$", page, re.M)
            assert found is not None, (country, key, "PDF field absent")
            return (found.group(1) or "").strip()

        for key in ["BBAN structure", "BBAN length", "IBAN length", "Bank identifier position within the BBAN", "Branch identifier position within the BBAN"]:
            assert pdf_field(key) == cell(key), (country, key, "PDF/TXT mismatch")
        for field in ("Bank", "Branch"):
            pattern = cell(f"{field} identifier pattern").strip()
            assert pdf_field(f"{field} identifier length") == pattern, (country, field, "PDF/TXT pattern mismatch")
            positions = profile[field.lower()]
            if positions in (None, "N/A"):
                assert field == "Branch" and pattern in ("", "N/A")
                continue
            start, end = map(int, positions.split("-"))
            assert 1 <= start <= end <= profile["length"] - 4
            assert len(position_classes(pattern)) == end - start + 1, (country, field, "width mismatch")
        assert sample in page, (country, "PDF/TXT specimen mismatch")
        profile["synthetic"] = construct(country, synthetic_bban(country, profile["bban"]))
        assert profile["synthetic"] != sample
        result.append(profile)
    assert all(p["bank"] for p in result)
    assert sum(p["branch"] not in (None, "N/A") for p in result) == 32
    assert result[10]["bban"] == "8!c5!n10!n1!c1!c", "Release 103 Brazilian structure"
    return result


def mulberry_words(seed: int):
    # Unbounded Python multiplication reduced modulo 2**32; independent of PHP
    # split-multiply. Integer scaling equals floor(float*span) for these spans.
    state = seed & 0xFFFFFFFF
    while True:
        state = (state + 0x6D2B79F5) & 0xFFFFFFFF
        word = state
        word = ((word ^ (word >> 15)) * (word | 1)) & 0xFFFFFFFF
        word = (word ^ (word + (((word ^ (word >> 7)) * (word | 61)) & 0xFFFFFFFF))) & 0xFFFFFFFF
        yield (word ^ (word >> 14)) & 0xFFFFFFFF


def generated(seed: int, country: str) -> str:
    words = mulberry_words(seed)
    alphabets = ["0123456789"] * 18 if country == "DE" else ["ABCDEFGHIJKLMNOPQRSTUVWXYZ"] * 4 + ["0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"] * 16
    bban = "".join(alphabet[(next(words) * len(alphabet)) // (1 << 32)] for alphabet in alphabets)
    return construct(country, bban)


def fixtures(profiles: list[dict]) -> dict[str, object]:
    vectors = []
    for p in profiles:
        country = p["country"]
        value = p["synthetic"]
        vectors.append([country + " synthetic profile control", value, None])
        vectors.append([country + " changed control", value[:2] + f"{(int(value[2:4]) + 1) % 100:02}" + value[4:], "invalid_checksum"])
        vectors.append([country + " short BBAN with recomputed control", construct(country, value[4:-1]), "invalid_length"])
        vectors.append([country + " long BBAN with recomputed control", construct(country, value[4:] + "0"), "invalid_length"])
        offset = 0
        for width, character in re.findall(r"(\d+)!([nac])", p["bban"]):
            if character in "na":
                wrong = "A" if character == "n" else "0"
                body = value[4:4 + offset] + wrong + value[5 + offset:]
                vectors.append([country + " wrong BBAN class at " + str(offset + 1), construct(country, body), "invalid_format"])
            offset += int(width)
    # Validate congruent seam alternatives per ISO 6.2; construction 6.3 emits
    # only 02..98. A generation NOTE is not a separate validation predicate.
    seams = {}
    for index in range(10000):
        value = construct("DE", f"{index:018}")
        digits = value[2:4]
        if digits in ["97", "98", "02"] and digits not in seams:
            alias = {"97": "00", "98": "01", "02": "99"}[digits]
            alternative = value[:2] + alias + value[4:]
            assert remainder(alternative) == 1
            seams[digits] = [value, alternative]
        if len(seams) == 3:
            break
    assert len(seams) == 3
    for canonical, alternative in seams.values():
        vectors.append(["canonical seam " + canonical[2:4], canonical, None])
        vectors.append(["congruent validation seam " + alternative[2:4], alternative, None])
    synthetic = [
        construct("DE", "0" * 18), construct("DE", "000000010000000001"),
        construct("RO", "AAAA" + "0" * 16), construct("RO", "ZZZZ0123456789ABCDEF"),
        construct("BR", "A1B2C3D4" + "00000" + "0000000000" + "0" + "0"),
        construct("RU", "9" * 29), construct("LC", "ZZZZ" + "Z" * 24),
        construct("MU", "AAAA" + "00" + "00" + "0" * 12 + "000" + "ZZZ"),
    ]
    vectors.extend(["synthetic boundary " + str(index), value, None] for index, value in enumerate(synthetic))
    seeds = list(range(2000)) + [-1, -42, 4294967295, 4294967296, 4294967338, -4294967254, -(1 << 63), (1 << 63) - 1]
    return {
        "registry-103.json": {
            "schema_version": 1,
            "source": {"issuer": "SWIFT, ISO 13616 Registration Authority", "release": 103, "published": "2026-09-17", "pdf": "https://www.swift.com/sites/default/files/files/iban-registry_4.pdf", "pdf_sha256": PDF_SHA256, "txt": "https://www.swift.com/sites/default/files/files/iban-registry_2.txt", "txt_sha256": TXT_SHA256},
            "specimen_scope": "Independently constructed examples from the field grammar. They may coincide with issued accounts.",
            "profiles": profiles,
        },
        "vectors.generated.json": {"schema_version": 1, "construction": "Independent Python arbitrary-precision decimal expansion/MOD97; synthetic BBANs constructed from Release 103 field classes, without reading a PHP validator.", "rows": vectors},
        "faker.generated.json": {"schema_version": 1, "subsets": {"DE": "18 decimal BBAN positions, one draw per character", "RO": "4 A-Z then 16 0-9A-Z BBAN positions, one draw per character"}, "seed_policy": "uint32; exact integer multiplication and scaling in Python", "rows": [[seed, generated(seed, "DE"), generated(seed, "RO")] for seed in seeds]},
    }


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--registry-txt", type=Path, required=True)
    parser.add_argument("--registry-pdf", type=Path, required=True)
    parser.add_argument("--check", action="store_true")
    args = parser.parse_args()
    built = fixtures(get_sources(args.registry_txt, args.registry_pdf))
    for name, value in built.items():
        data = (json.dumps(value, ensure_ascii=False, indent=2) + "\n").encode()
        target = Path(__file__).parent / name
        if args.check:
            assert target.read_bytes() == data, "Fixture drift: " + name
        else:
            target.write_bytes(data)
        print(name, hashlib.sha256(data).hexdigest())


if __name__ == "__main__":
    main()
