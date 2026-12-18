#!/usr/bin/env python3
# SPDX-License-Identifier: MIT
"""Print the bundled locale list for the README and translation guide."""
from pathlib import Path
import sys

sys.dont_write_bytecode = True
ROOT = Path(__file__).resolve().parents[1]
sys.path.insert(0, str(ROOT / "translations"))
from schema import LOCALES

NAMES = {
    "sq": "Albanian",
    "am": "Amharic",
    "ar": "Arabic",
    "hy": "Armenian",
    "az": "Azerbaijani",
    "be": "Belarusian",
    "bn": "Bengali",
    "bs": "Bosnian",
    "bg": "Bulgarian",
    "my": "Burmese",
    "ca": "Catalan",
    "zh_CN": "Chinese (Simplified)",
    "zh_TW": "Chinese (Traditional)",
    "hr": "Croatian",
    "cs": "Czech",
    "da": "Danish",
    "dv": "Dhivehi",
    "nl": "Dutch",
    "dz": "Dzongkha",
    "en": "English",
    "et": "Estonian",
    "fo": "Faroese",
    "fil": "Filipino",
    "fi": "Finnish",
    "fr": "French",
    "ka": "Georgian",
    "de": "German",
    "el": "Greek",
    "ht": "Haitian Creole",
    "he": "Hebrew",
    "hi": "Hindi",
    "hu": "Hungarian",
    "is": "Icelandic",
    "id": "Indonesian",
    "ga": "Irish",
    "it": "Italian",
    "ja": "Japanese",
    "kk": "Kazakh",
    "km": "Khmer",
    "ko": "Korean",
    "ky": "Kyrgyz",
    "lo": "Lao",
    "lv": "Latvian",
    "lt": "Lithuanian",
    "lb": "Luxembourgish",
    "mk": "Macedonian",
    "ms": "Malay",
    "mt": "Maltese",
    "mn": "Mongolian",
    "ne": "Nepali",
    "nb": "Norwegian Bokmål",
    "nn": "Norwegian Nynorsk",
    "ps": "Pashto",
    "fa": "Persian",
    "pl": "Polish",
    "pt": "Portuguese (Portugal)",
    "pt_BR": "Portuguese (Brazil)",
    "ro": "Romanian",
    "ru": "Russian",
    "sr": "Serbian (Cyrillic)",
    "sr_Latn": "Serbian (Latin)",
    "si": "Sinhala",
    "sk": "Slovak",
    "sl": "Slovenian",
    "es": "Spanish",
    "sw": "Swahili",
    "sv": "Swedish",
    "tg": "Tajik",
    "ta": "Tamil",
    "th": "Thai",
    "tr": "Turkish",
    "tk": "Turkmen",
    "uk": "Ukrainian",
    "ur": "Urdu",
    "uz": "Uzbek",
    "vi": "Vietnamese",
}


def main():
    sources = {p.stem for p in (ROOT / "translations").glob("*.json")}
    if set(LOCALES) != sources or sources != NAMES.keys():
        raise SystemExit("Locale names, registered codes and JSON files must agree.")
    for first, last in ("AB", "CD", "EG", "HJ", "KL", "MP", "RS", "TZ"):
        items = [f"{name} `{code}`" for code, name in sorted(NAMES.items(), key=lambda item: item[1])
                 if first <= name[0] <= last]
        if items:
            print(f"- **{first}–{last}** " + ", ".join(items) + ".")


if __name__ == "__main__":
    main()
