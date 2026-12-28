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
        $palettes = [
            'produce' => ['#0F3D2A', '#1E7A4E', '#C9E8A8', '#F2C14E'],
            'food' => ['#3A1F0B', '#8C4A1B', '#F3C677', '#E86A33'],
            'textile' => ['#10233F', '#2B4E7E', '#BFD7F2', '#E8C46A'],
            'garment' => ['#10233F', '#2B4E7E', '#BFD7F2', '#E8C46A'],
            'building' => ['#241F1B', '#5B4A3A', '#D9CBB3', '#B98C4A'],
            'chemical' => ['#0B2B2B', '#14707A', '#A8E3E0', '#F0A93B'],
            'handicraft' => ['#2C1526', '#7A2E52', '#F2C4D8', '#E8A33D'],
            'machinery' => ['#15181C', '#38414A', '#B9C4CF', '#D98A2B'],
            'packaging' => ['#1D2416', '#4A5C2A', '#D7E3B0', '#E0A43C'],
            'leather' => ['#2A1A12', '#6B4227', '#E4C9A8', '#C4793A'],
            'cosmetic' => ['#2A1526', '#7A2E63', '#F5C7E4', '#E8B04B'],
        ];

        // Colour follows the root trade line, so every produce item shares a family.
        $slug = $product->category?->parent?->slug ?: ($product->category?->slug ?? '');
        $aliases = [
            'citrus' => 'produce', 'dates' => 'produce', 'grapes' => 'produce', 'strawberries' => 'produce',
            'onions' => 'produce', 'potatoes' => 'produce',
            'olive' => 'food', 'pickles' => 'food', 'juices' => 'food', 'frozen' => 'food', 'halva' => 'food',
            'cotton' => 'textile', 'woven' => 'textile', 'garments' => 'textile', 'textiles' => 'textile', 'towels' => 'textile',
            'marble' => 'building', 'ceramics' => 'building', 'cement' => 'building', 'steel' => 'building', 'insulation' => 'building',
            'polymer' => 'chemical', 'fertilisers' => 'chemical', 'salts' => 'chemical', 'paints' => 'chemical', 'detergents' => 'chemical',
            'rugs' => 'handicraft', 'glassware' => 'handicraft', 'copper' => 'handicraft', 'basketry' => 'handicraft', 'fragrance' => 'handicraft',
            'machinery' => 'machinery', 'machines' => 'machinery', 'pumps' => 'machinery', 'spare' => 'machinery', 'tools' => 'machinery',
            'corrugated' => 'packaging', 'films' => 'packaging', 'labels' => 'packaging', 'containers' => 'packaging', 'caps' => 'packaging',
            'leather' => 'leather', 'shoe' => 'leather', 'footwear' => 'leather', 'bags' => 'leather',
            'skincare' => 'cosmetic', 'hair' => 'cosmetic', 'oils' => 'cosmetic', 'manufacturing' => 'cosmetic',
        ];
        $key = collect(array_keys($palettes))->first(fn ($k) => str_contains($slug, $k));
        if ($key === null) {
            $key = collect($aliases)->first(fn ($palette, $needle) => str_contains($slug, $needle));
        }
        [$bg, $mid, $light, $accent] = $palettes[$key ?? 'produce'];

        $seed = crc32($product->slug);
        $rand = fn (int $i) => (($seed >> ($i * 3)) % 100) / 100;

        $c1x = 20 + $rand(1) * 45;
        $c1y = 25 + $rand(2) * 40;
        $c2x = 55 + $rand(3) * 35;
        $c2y = 45 + $rand(4) * 40;
        $r1 = 70 + $rand(5) * 60;
        $r2 = 40 + $rand(6) * 50;
        $bandY = 180 + $rand(7) * 60;
        $stripes = 4 + (int) ($rand(8) * 4);

        $stripesSvg = '';
        for ($i = 0; $i < $stripes; $i++) {
            $x = 30 + $i * (300 / $stripes);
            $stripesSvg .= sprintf('<rect x="%.1f" y="%d" width="14" height="%d" rx="7" fill="%s" opacity="0.18"/>', $x, 250, 60 + $rand(9) * 40, $light);
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 360" width="480" height="360" role="img">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg}"/>
      <stop offset="100%" stop-color="{$mid}"/>
    </linearGradient>
    <radialGradient id="glow" cx="50%" cy="50%" r="50%">
      <stop offset="0%" stop-color="{$light}" stop-opacity="0.85"/>
      <stop offset="100%" stop-color="{$light}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="480" height="360" fill="url(#bg)"/>
  <circle cx="{$c1x}%" cy="{$c1y}%" r="{$r1}" fill="url(#glow)" opacity="0.55"/>
  <circle cx="{$c2x}%" cy="{$c2y}%" r="{$r2}" fill="none" stroke="{$light}" stroke-opacity="0.5" stroke-width="2"/>
  <circle cx="{$c2x}%" cy="{$c2y}%" r="{$r2}" fill="none" stroke="{$accent}" stroke-opacity="0.7" stroke-width="2" stroke-dasharray="10 14" transform="rotate(-18 240 180)"/>
  <path d="M0 {$bandY} C 120 200, 220 300, 480 240 L480 360 L0 360 Z" fill="{$accent}" opacity="0.16"/>
  {$stripesSvg}
  <rect x="24" y="24" width="86" height="26" rx="13" fill="{$bg}" opacity="0.55"/>
  <text x="37" y="42" font-family="ui-sans-serif, system-ui, sans-serif" font-size="13" font-weight="700" fill="{$light}" letter-spacing="1.2">EXPORT</text>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
