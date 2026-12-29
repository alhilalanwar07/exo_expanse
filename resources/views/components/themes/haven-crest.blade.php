{{-- Couple initials crest for the quote section: gold laurel, enamel medallion in the text color, gold letters.
     Drawn in the photo's own units (oval = 250 x 375), so it scales with the frame. --}}
@props(['first', 'second', 'solo' => false])

@php
    // Wide letters (M, W, ...) get a smaller size so every pair stays inside the medallion.
    $wide = preg_match_all('/[MWOQGDHN]/u', $first . $second) + preg_match_all('/[MWJ]/u', $first . $second);
    $letterSize = [58, 57, 54, 50, 45][min($wide, 4)];
@endphp

<svg {{ $attributes->class(['haven-crest', 'haven-crest--solo' => $solo]) }} viewBox="{{ $solo ? '-40 215 330 222' : '-40 -14 330 451' }}"
    role="img" aria-label="Inisial {{ $first }} dan {{ $second }}">
    <defs>
        <linearGradient id="havenGold" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#8A6424"/><stop offset=".22" stop-color="#E9CB84"/><stop offset=".42" stop-color="#FFF4CF"/>
            <stop offset=".58" stop-color="#D2A650"/><stop offset=".8" stop-color="#9A7029"/><stop offset="1" stop-color="#F0D693"/>
        </linearGradient>
        <linearGradient id="havenGoldLine" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="250" y2="400">
            <stop offset="0" stop-color="#B78A3A"/><stop offset=".3" stop-color="#E8CB85"/><stop offset=".5" stop-color="#9A7029"/>
            <stop offset=".75" stop-color="#E3C277"/><stop offset="1" stop-color="#94692A"/>
        </linearGradient>
        <linearGradient id="havenGoldText" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#FFF3CC"/><stop offset=".45" stop-color="#EBCB80"/><stop offset=".62" stop-color="#C99A43"/><stop offset="1" stop-color="#F6E0A4"/>
        </linearGradient>
        <radialGradient id="havenGoldBead" cx=".35" cy=".3" r=".8">
            <stop offset="0" stop-color="#FFF6D8"/><stop offset=".5" stop-color="#D9B05C"/><stop offset="1" stop-color="#83591C"/>
        </radialGradient>
        <radialGradient id="havenEnamel" cx=".38" cy=".28" r=".85">
            <stop offset="0" class="haven-crest-enamel-hi"/><stop offset=".55" class="haven-crest-enamel"/><stop offset="1" class="haven-crest-enamel-lo"/>
        </radialGradient>
        <linearGradient id="havenGlint" x1="0" x2="1" y1="0" y2="0">
            <stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#FFF7DC" stop-opacity=".5"/><stop offset="1" stop-color="#fff" stop-opacity="0"/>
        </linearGradient>
        <clipPath id="havenCrestClip"><circle cx="125" cy="378" r="52"/></clipPath>
        {{-- Two-tone leaf: lit half + shaded half, for an embossed gold look --}}
        <g id="havenLeaf">
            <path d="M0 0C5-5.6 15-6.4 27 0Z" fill="#E6C77F"/><path d="M0 0C5 5.6 15 6.4 27 0Z" fill="#AD7F33"/>
            <path d="M0 0H24" stroke="#7E5820" stroke-width=".5" fill="none"/>
        </g>
        <g id="havenSpray">
            <path d="M183.2 380.6 L190.4 377.2 L197.4 373.3 L204.2 369.1 L210.7 364.5 L217 359.5 L223 354.2 L228.7 348.5 L234 342.6 L239 336.3 L243.7 329.8 L247.9 323 L251.8 316 L255.3 308.8 L258.4 301.4 L261.1 293.9 L263.3 286.2 L265.1 278.4 L266.5 270.5 L267.4 262.6 L267.9 254.6 L268 246.6 L267.5 238.6 L266.7 230.6 L265.4 222.7" fill="none" stroke="url(#havenGoldLine)" stroke-width="1.3" stroke-linecap="round"/>
            <use href="#havenLeaf" transform="translate(192.1 376.3) rotate(-62) scale(1.12)"/>
            <use href="#havenLeaf" transform="translate(192.1 376.3) rotate(6) scale(0.90)"/>
            <use href="#havenLeaf" transform="translate(205.9 367.9) rotate(-67.9) scale(1.07)"/>
            <use href="#havenLeaf" transform="translate(205.9 367.9) rotate(-1) scale(0.86)"/>
            <circle cx="219.6" cy="372.6" r="2.5" fill="url(#havenGoldBead)"/>
            <use href="#havenLeaf" transform="translate(218.6 358.1) rotate(-73.8) scale(1.03)"/>
            <use href="#havenLeaf" transform="translate(218.6 358.1) rotate(-8) scale(0.82)"/>
            <use href="#havenLeaf" transform="translate(230.2 346.9) rotate(-79.7) scale(0.98)"/>
            <use href="#havenLeaf" transform="translate(230.2 346.9) rotate(-15) scale(0.79)"/>
            <use href="#havenLeaf" transform="translate(240.4 334.4) rotate(-85.6) scale(0.94)"/>
            <use href="#havenLeaf" transform="translate(240.4 334.4) rotate(-22) scale(0.75)"/>
            <circle cx="253.6" cy="333.5" r="2.2" fill="url(#havenGoldBead)"/>
            <use href="#havenLeaf" transform="translate(249.2 320.9) rotate(-91.5) scale(0.89)"/>
            <use href="#havenLeaf" transform="translate(249.2 320.9) rotate(-29) scale(0.71)"/>
            <use href="#havenLeaf" transform="translate(256.4 306.5) rotate(-97.5) scale(0.85)"/>
            <use href="#havenLeaf" transform="translate(256.4 306.5) rotate(-36) scale(0.68)"/>
            <use href="#havenLeaf" transform="translate(261.9 291.4) rotate(-103.4) scale(0.80)"/>
            <use href="#havenLeaf" transform="translate(261.9 291.4) rotate(-43) scale(0.64)"/>
            <circle cx="272.6" cy="285.7" r="1.8" fill="url(#havenGoldBead)"/>
            <use href="#havenLeaf" transform="translate(265.7 275.7) rotate(-109.3) scale(0.76)"/>
            <use href="#havenLeaf" transform="translate(265.7 275.7) rotate(-50) scale(0.61)"/>
            <use href="#havenLeaf" transform="translate(267.7 259.7) rotate(-115.2) scale(0.71)"/>
            <use href="#havenLeaf" transform="translate(267.7 259.7) rotate(-57) scale(0.57)"/>
            <use href="#havenLeaf" transform="translate(267.9 243.6) rotate(-121.1) scale(0.67)"/>
            <use href="#havenLeaf" transform="translate(267.9 243.6) rotate(-64) scale(0.53)"/>
            <circle cx="274.6" cy="235" r="1.5" fill="url(#havenGoldBead)"/>
            <use href="#havenLeaf" transform="translate(266.2 227.6) rotate(-127) scale(0.62)"/>
            <use href="#havenLeaf" transform="translate(266.2 227.6) rotate(-71) scale(0.50)"/>
            <use href="#havenLeaf" transform="translate(265.4 222.7) rotate(-101) scale(.62)"/>
        </g>
    </defs>

    @unless($solo)
        <rect x="-6" y="-6" width="262" height="387" rx="131" fill="none" stroke="url(#havenGoldLine)" stroke-width="1"/>
        <rect x="-.5" y="-.5" width="251" height="376" rx="125.5" fill="none" stroke="url(#havenGoldLine)" stroke-width="3.5"/>
    @endunless

    <g class="haven-crest-laurel">
        <use href="#havenSpray"/>
        <use href="#havenSpray" transform="matrix(-1 0 0 1 250 0)"/>
    </g>

    <g class="haven-crest-medal">
        <circle cx="125" cy="378" r="56" fill="url(#havenGold)"/>
        <circle cx="125" cy="378" r="52" fill="url(#havenEnamel)"/>
        <g fill="url(#havenGoldBead)"><circle cx="172.5" cy="378" r="1.35"/><circle cx="172.1" cy="384.2" r="1.35"/><circle cx="170.9" cy="390.3" r="1.35"/><circle cx="168.9" cy="396.2" r="1.35"/><circle cx="166.1" cy="401.8" r="1.35"/><circle cx="162.7" cy="406.9" r="1.35"/><circle cx="158.6" cy="411.6" r="1.35"/><circle cx="153.9" cy="415.7" r="1.35"/><circle cx="148.8" cy="419.1" r="1.35"/><circle cx="143.2" cy="421.9" r="1.35"/><circle cx="137.3" cy="423.9" r="1.35"/><circle cx="131.2" cy="425.1" r="1.35"/><circle cx="125" cy="425.5" r="1.35"/><circle cx="118.8" cy="425.1" r="1.35"/><circle cx="112.7" cy="423.9" r="1.35"/><circle cx="106.8" cy="421.9" r="1.35"/><circle cx="101.3" cy="419.1" r="1.35"/><circle cx="96.1" cy="415.7" r="1.35"/><circle cx="91.4" cy="411.6" r="1.35"/><circle cx="87.3" cy="406.9" r="1.35"/><circle cx="83.9" cy="401.8" r="1.35"/><circle cx="81.1" cy="396.2" r="1.35"/><circle cx="79.1" cy="390.3" r="1.35"/><circle cx="77.9" cy="384.2" r="1.35"/><circle cx="77.5" cy="378" r="1.35"/><circle cx="77.9" cy="371.8" r="1.35"/><circle cx="79.1" cy="365.7" r="1.35"/><circle cx="81.1" cy="359.8" r="1.35"/><circle cx="83.9" cy="354.2" r="1.35"/><circle cx="87.3" cy="349.1" r="1.35"/><circle cx="91.4" cy="344.4" r="1.35"/><circle cx="96.1" cy="340.3" r="1.35"/><circle cx="101.2" cy="336.9" r="1.35"/><circle cx="106.8" cy="334.1" r="1.35"/><circle cx="112.7" cy="332.1" r="1.35"/><circle cx="118.8" cy="330.9" r="1.35"/><circle cx="125" cy="330.5" r="1.35"/><circle cx="131.2" cy="330.9" r="1.35"/><circle cx="137.3" cy="332.1" r="1.35"/><circle cx="143.2" cy="334.1" r="1.35"/><circle cx="148.8" cy="336.9" r="1.35"/><circle cx="153.9" cy="340.3" r="1.35"/><circle cx="158.6" cy="344.4" r="1.35"/><circle cx="162.7" cy="349.1" r="1.35"/><circle cx="166.1" cy="354.2" r="1.35"/><circle cx="168.9" cy="359.8" r="1.35"/><circle cx="170.9" cy="365.7" r="1.35"/><circle cx="172.1" cy="371.8" r="1.35"/></g>
        <circle cx="125" cy="378" r="43.5" fill="none" stroke="url(#havenGoldLine)" stroke-width=".9"/>
        <g class="haven-crest-letters" font-size="{{ $letterSize }}" text-anchor="middle">
            <text x="125" y="378"><tspan dy=".23em">{{ $first }}</tspan><tspan class="haven-crest-front" dx="-.17em" dy=".2em">{{ $second }}</tspan></text>
        </g>
        <g clip-path="url(#havenCrestClip)"><rect class="haven-crest-glint" x="50" y="318" width="34" height="120" fill="url(#havenGlint)"/></g>
    </g>
</svg>
