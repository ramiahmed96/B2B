<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class ProductImageController extends Controller
{
    /**
     * Deterministic, authored SVG tile per product: no stock photography, no
     * external requests, and the same product always renders the same image.
     */
    public function __invoke(Product $product): Response
    {
        // Neutral placeholder: a sand tile with the trade-line monogram, so a grid that
        // mixes photographs and fallbacks still reads as deliberate rather than broken.
        // The tile follows the reader's language: the trade line name and the caption
        // are translated, so an Arabic grid never shows an English placeholder.
        $name = (string) ($product->category?->displayName() ?? $product->displayName());
        $monogram = mb_strtoupper(mb_substr(trim($name), 0, 1));
        $label = mb_strimwidth($name, 0, 26, '…');
        $caption = (string) __('ui.card.photo_soon');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="800" height="600" role="img">
  <defs>
    <linearGradient id="tile" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#F4F1E9"/>
      <stop offset="100%" stop-color="#E7E2D4"/>
    </linearGradient>
    <linearGradient id="badge" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#12795A"/>
      <stop offset="100%" stop-color="#0A4534"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#tile)"/>
  <circle cx="400" cy="270" r="150" fill="#12795A" opacity="0.06"/>
  <circle cx="400" cy="270" r="150" fill="none" stroke="#12795A" stroke-opacity="0.18" stroke-width="2"/>
  <rect x="352" y="222" width="96" height="96" rx="26" fill="url(#badge)"/>
  <text x="400" y="286" text-anchor="middle" font-family="ui-sans-serif, system-ui, sans-serif"
        font-size="46" font-weight="700" fill="#EAF3EE">{$monogram}</text>
  <text x="400" y="392" text-anchor="middle" font-family="ui-sans-serif, system-ui, sans-serif"
        font-size="22" font-weight="600" fill="#3B4A43">{$label}</text>
  <text x="400" y="424" text-anchor="middle" font-family="ui-sans-serif, system-ui, sans-serif"
        font-size="16" fill="#6A756E" letter-spacing="1.5">{$caption}</text>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
