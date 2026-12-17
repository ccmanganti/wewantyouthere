<?php

namespace App\Support;

final class DebutPlaceholderPortraits
{
    /** Generic decorative artwork, never a real or generated likeness of a customer. */
    public static function at(int $position): array
    {
        $wide = $position === 2;
        $width = $wide ? 900 : 600;
        $height = $wide ? 600 : 900;
        $cx = $width / 2;
        $cy = $height / 2;
        $num = str_pad((string)($position + 1), 2, '0', STR_PAD_LEFT);
        $palettes = [['#f7d9e4','#ab5277'],['#f8e9ec','#762e4e'],['#e9b4c9','#7c3e60'],['#f7d5dd','#a26282'],['#e8c0d1','#6a304d'],['#f9e5eb','#aa5379']];
        [$paper, $ink] = $palettes[$position % count($palettes)];
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="$width" height="$height" viewBox="0 0 $width $height">
<defs><radialGradient id="paper"><stop stop-color="#fff8fa"/><stop offset="1" stop-color="$paper"/></radialGradient></defs>
<rect width="$width" height="$height" fill="url(#paper)"/>
<rect x="25" y="25" width="{$width}" height="{$height}" fill="none"/>
<g transform="translate($cx $cy)" fill="none" stroke="$ink" opacity=".6">
<ellipse rx="165" ry="215" stroke-width="1.5"/>
<ellipse rx="151" ry="201" stroke-width="1" stroke-dasharray="3 7"/>
<g transform="translate(0 -75)" stroke-width="2.3" stroke-linecap="round">
<path d="M0 85 C-12 32 25 -6 0 -65 M0 5 C-72 -10 -77 -55 -23 -42 C-6 -38 1 -18 0 5 M0 20 C69 0 72 -44 24 -36 C5 -31 0 -10 0 20 M0 -59 C-47 -102 35 -115 0 -59Z"/>
</g>
</g>
<g transform="translate($cx $cy)" fill="$ink" text-anchor="middle">
<text y="66" font-family="Georgia,serif" font-size="28" font-style="italic">A beautiful memory</text>
<text y="104" font-family="Arial,sans-serif" font-size="13" letter-spacing="2">PHOTO PLACEHOLDER $num</text>
<text y="130" font-family="Arial,sans-serif" font-size="11">Replace with your portrait</text>
</g>
</svg>
SVG;
        return ['data:image/svg+xml;base64,'.base64_encode($svg), [$width, $height]];
    }
}
