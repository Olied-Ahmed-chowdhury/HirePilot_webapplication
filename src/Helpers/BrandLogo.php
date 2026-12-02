<?php
/**
 * HirePilot AI — Custom SVG Brand & Employer Logo Generator
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

namespace HirePilot\Helpers;

class BrandLogo
{
    /**
     * Custom HirePilot AI vector wing/pilot emblem.
     */
    public static function appMark(int $size = 34): string
    {
        $r = max(6, (int) round($size * 0.24));
        return <<<HTML
<span class="hp-brand-emblem" style="width:{$size}px;height:{$size}px;border-radius:{$r}px;">
  <svg width="{$size}" height="{$size}" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
      <linearGradient id="hpLogoGrad" x1="0" y1="0" x2="36" y2="36" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#4F46E5"/>
        <stop offset="100%" stop-color="#2563EB"/>
      </linearGradient>
    </defs>
    <rect width="36" height="36" rx="9" fill="url(#hpLogoGrad)"/>
    <path d="M9.5 18.2L26.5 10.5L21.2 26.8L16.9 20.6L9.5 18.2Z" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round" fill="rgba(255,255,255,0.18)"/>
    <path d="M26.5 10.5L16.9 20.6" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round"/>
  </svg>
</span>
HTML;
    }

    /**
     * Deterministic unique company SVG badge/emblem based on employer name.
     */
    public static function company(string $companyName, int $size = 42): string
    {
        $clean = trim($companyName) !== '' ? trim($companyName) : 'Company';
        $lower = strtolower($clean);
        $titleAttr = htmlspecialchars($clean, ENT_QUOTES, 'UTF-8');

        // Curated high-craft vector emblems for recognizable companies
        if (str_contains($lower, 'stripe')) {
            return self::wrapSvg($size, '#635BFF', $titleAttr, '<path d="M18.2 14.3c0-1 .8-1.4 2.1-1.4 1.9 0 4.3.6 6.2 1.6V8.9c-2.1-.8-4.1-1.2-6.2-1.2-5 0-8.4 2.6-8.4 7 0 6.8 9.4 5.7 9.4 8.7 0 1.2-1 1.6-2.4 1.6-2.1 0-4.8-.9-6.9-2v5.7c2.3 1 4.7 1.4 6.9 1.4 5.1 0 8.7-2.5 8.7-7-.1-7.4-9.4-6-9.4-8.8z" fill="#fff"/>');
        }
        if (str_contains($lower, 'figma')) {
            return self::wrapSvg($size, '#0F172A', $titleAttr, '<circle cx="15" cy="12" r="3.5" fill="#F24E1E"/><circle cx="22" cy="12" r="3.5" fill="#FF7262"/><circle cx="15" cy="19" r="3.5" fill="#A259FF"/><circle cx="22" cy="19" r="3.5" fill="#1ABCFE"/><circle cx="15" cy="26" r="3.5" fill="#0ACF83"/>');
        }
        if (str_contains($lower, 'openai')) {
            return self::wrapSvg($size, '#111827', $titleAttr, '<circle cx="18" cy="18" r="7.5" stroke="#fff" stroke-width="2" fill="none"/><path d="M18 8.5v19M9.8 13.2l16.4 9.6M26.2 13.2L9.8 22.8" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/>');
        }
        if (str_contains($lower, 'canva')) {
            return self::wrapSvg($size, '#00C4CC', $titleAttr, '<circle cx="18" cy="18" r="10" fill="rgba(255,255,255,0.22)"/><path d="M22.2 21.8c-1 1.3-2.5 2-4.2 2-3.1 0-5.2-2.4-5.2-5.8 0-3.5 2.2-5.9 5.3-5.9 1.7 0 3.1.7 4 1.9" stroke="#fff" stroke-width="2.4" stroke-linecap="round" fill="none"/>');
        }
        if (str_contains($lower, 'lenovo')) {
            return self::wrapSvg($size, '#E2231A', $titleAttr, '<text x="18" y="21.5" text-anchor="middle" fill="#fff" font-family="Plus Jakarta Sans,sans-serif" font-weight="700" font-size="8.2">Lenovo</text>');
        }
        if (str_contains($lower, 'google')) {
            return self::wrapSvg($size, '#FFFFFF', $titleAttr, '<path d="M26.5 18.2c0-.6-.1-1.2-.2-1.8H18v3.5h4.8c-.2 1.1-.8 2.1-1.8 2.7v2.3h2.9c1.7-1.6 2.6-3.9 2.6-6.7z" fill="#4285F4"/><path d="M18 26.8c2.4 0 4.4-.8 5.9-2.2l-2.9-2.3c-.8.5-1.8.9-3 .9-2.3 0-4.3-1.6-5-3.7h-3v2.3c1.5 3 4.6 5 8 5z" fill="#34A853"/><path d="M13 19.5c-.2-.5-.3-1-.3-1.5s.1-1 .3-1.5v-2.3h-3C9.4 15.4 9 16.7 9 18s.4 2.6 1 3.8l3-2.3z" fill="#FBBC05"/><path d="M18 12.8c1.3 0 2.5.4 3.4 1.3l2.5-2.5C22.4 10.2 20.4 9.2 18 9.2c-3.4 0-6.5 2-8 5l3 2.3c.7-2.1 2.7-3.7 5-3.7z" fill="#EA4335"/>', true);
        }
        if (str_contains($lower, 'microsoft')) {
            return self::wrapSvg($size, '#F8FAFC', $titleAttr, '<rect x="8.5" y="8.5" width="8.5" height="8.5" fill="#F25022"/><rect x="19" y="8.5" width="8.5" height="8.5" fill="#7FBA00"/><rect x="8.5" y="19" width="8.5" height="8.5" fill="#00A4EF"/><rect x="19" y="19" width="8.5" height="8.5" fill="#FFB900"/>', true);
        }
        if (str_contains($lower, 'github')) {
            return self::wrapSvg($size, '#0F172A', $titleAttr, '<path d="M18 9.2a8.8 8.8 0 00-2.8 17.1c.4.1.6-.2.6-.4v-1.6c-2.5.5-3-1.1-3-1.1-.4-1-1-1.3-1-1.3-.8-.5.1-.5.1-.5.9.1 1.4.9 1.4.9.8 1.4 2.1 1 2.6.8.1-.6.3-1 .6-1.2-2-.2-4.1-1-4.1-4.4 0-1 .3-1.8.9-2.4-.1-.2-.4-1.1.1-2.3 0 0 .8-.2 2.5.9a8.5 8.5 0 014.5 0c1.7-1.1 2.5-.9 2.5-.9.5 1.2.2 2.1.1 2.3.6.6.9 1.4.9 2.4 0 3.4-2.1 4.2-4.1 4.4.3.3.6.8.6 1.7v2.4c0 .2.2.5.6.4A8.8 8.8 0 0018 9.2z" fill="#fff"/>');
        }

        // Extract clean 2-letter monogram
        $words = preg_split('/[\s\-\.&]+/', $clean) ?: [$clean];
        $words = array_values(array_filter($words));
        if (count($words) >= 2) {
            $initials = strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        } else {
            $initials = strtoupper(mb_substr($clean, 0, 2));
        }

        // Deterministic executive color palette + subtle geometric watermark
        $themes = [
            ['bg' => '#0F172A', 'accent' => '#38BDF8', 'fg' => '#FFFFFF'],
            ['bg' => '#1E1B4B', 'accent' => '#818CF8', 'fg' => '#FFFFFF'],
            ['bg' => '#1D4ED8', 'accent' => '#93C5FD', 'fg' => '#FFFFFF'],
            ['bg' => '#065F46', 'accent' => '#34D399', 'fg' => '#FFFFFF'],
            ['bg' => '#0F766E', 'accent' => '#5EEAD4', 'fg' => '#FFFFFF'],
            ['bg' => '#3730A3', 'accent' => '#A5B4FC', 'fg' => '#FFFFFF'],
            ['bg' => '#9A3412', 'accent' => '#FDBA74', 'fg' => '#FFFFFF'],
            ['bg' => '#881337', 'accent' => '#FDA4AF', 'fg' => '#FFFFFF'],
        ];

        $hash   = abs(crc32($lower));
        $theme  = $themes[$hash % count($themes)];
        $shape  = $hash % 4;
        $safeInit = htmlspecialchars($initials, ENT_QUOTES, 'UTF-8');

        $motif = match ($shape) {
            0 => "<circle cx=\"29\" cy=\"7\" r=\"8\" fill=\"{$theme['accent']}\" fill-opacity=\"0.24\"/><circle cx=\"7\" cy=\"30\" r=\"5\" fill=\"{$theme['accent']}\" fill-opacity=\"0.16\"/>",
            1 => "<path d=\"M22 0L36 14V0H22Z\" fill=\"{$theme['accent']}\" fill-opacity=\"0.28\"/><path d=\"M0 24L12 36H0V24Z\" fill=\"{$theme['accent']}\" fill-opacity=\"0.18\"/>",
            2 => "<rect x=\"23\" y=\"3\" width=\"10\" height=\"10\" rx=\"3\" transform=\"rotate(20 28 8)\" fill=\"{$theme['accent']}\" fill-opacity=\"0.25\"/>",
            default => "<path d=\"M0 28Q18 18 36 28V36H0Z\" fill=\"{$theme['accent']}\" fill-opacity=\"0.22\"/>",
        };

        $inner = $motif . "<text x=\"18\" y=\"22.2\" text-anchor=\"middle\" fill=\"{$theme['fg']}\" font-family=\"Plus Jakarta Sans,Inter,sans-serif\" font-weight=\"700\" font-size=\"13\" letter-spacing=\"-0.03em\">{$safeInit}</text>";

        return self::wrapSvg($size, $theme['bg'], $titleAttr, $inner);
    }

    private static function wrapSvg(int $size, string $bg, string $titleAttr, string $innerSvg, bool $border = false): string
    {
        $r = max(7, (int) round($size * 0.22));
        $bd = $border ? 'border:1px solid #CBD5E1;' : '';
        return <<<HTML
<span class="hp-co-logo" title="{$titleAttr}" style="width:{$size}px;height:{$size}px;border-radius:{$r}px;{$bd}overflow:hidden;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
  <svg width="{$size}" height="{$size}" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect width="36" height="36" fill="{$bg}"/>
    {$innerSvg}
  </svg>
</span>
HTML;
    }
}
