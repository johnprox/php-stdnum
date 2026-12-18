<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Localization;

use InvalidArgumentException;
use SensitiveParameter;

/** @internal Bounded application lookup only. Frameworks resolve their own locales. */
final class MessageLocales
{
    private const ALIASES = ['iw' => 'he', 'in' => 'id', 'tl' => 'fil'];

    public static function normalize(#[SensitiveParameter] string $locale): string
    {
        if (preg_match('/\A([a-zA-Z]{2,3})(?:[-_]([a-zA-Z]{4}))?(?:[-_]([a-zA-Z]{2}|[0-9]{3}))?\z/', $locale, $parts) !== 1) {
            throw new InvalidArgumentException('Invalid validation message locale.');
        }

        return strtolower($parts[1])
            . (empty($parts[2]) ? '' : '_'.ucfirst(strtolower($parts[2])))
            . (isset($parts[3]) ? '_'.strtoupper($parts[3]) : '');
    }

    /** @return list<string> */
    public static function candidates(#[SensitiveParameter] string $locale): array
    {
        $exact = self::normalize($locale);
        $candidates = [$exact];
        $parts = explode('_', $exact);
        // Prefer the requested spelling over its alias at each level of specificity.
        $requested = $parts[0];
        $language = self::ALIASES[$requested] ?? $requested;
        $parts[0] = $language;
        $candidates[] = implode('_', $parts);
        $script = strlen($parts[1] ?? '') === 4 ? $parts[1] : null;
        $region = $parts[$script === null ? 1 : 2] ?? null;
        if ($script !== null) {
            $candidates[] = $requested.'_'.$script;
            $candidates[] = $language.'_'.$script;
        }
        if ($language === 'zh') {
            $variant = match ($script ?? $region) {
                'Hans', 'CN', 'SG' => 'zh_CN',
                'Hant', 'TW', 'HK', 'MO' => 'zh_TW',
                default => null,
            };
            if ($variant !== null) {
                $candidates[] = $variant;
            }
        } else {
            // A region can use a different script from the language default (sr_ME, mn_CN).
            $base = BundledLocales::DEFAULT_SCRIPTS[$language] ?? null;
            $regional = BundledLocales::DEFAULT_SCRIPTS[$language.'_'.$region] ?? $base;
            if ($script === null && $regional !== $base) {
                $candidates[] = $language.'_'.$regional;
            } elseif ($script !== null && $region !== null && $script === $regional) {
                $candidates[] = $requested.'_'.$region;
                $candidates[] = $language.'_'.$region;
            }
            if (($script ?? $regional) === $base) {
                $candidates[] = $requested;
                $candidates[] = $language;
            }
        }
        $candidates[] = 'en';

        return array_values(array_unique($candidates));
    }
}
