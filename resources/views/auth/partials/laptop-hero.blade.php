{{-- Register page illustration: a person working on a laptop, with floating holographic panels. Decorative only. --}}
<svg class="auth-hero" viewBox="0 0 460 380" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <defs>
        <radialGradient id="hero-floor" cx="50%" cy="50%" r="50%">
            <stop offset="0" stop-color="#2ac8d2" stop-opacity=".35"/>
            <stop offset="1" stop-color="#2ac8d2" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="hero-lid" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#11525b"/>
            <stop offset="1" stop-color="#062a30"/>
        </linearGradient>
        <linearGradient id="hero-hoodie" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#0d6470"/>
            <stop offset="1" stop-color="#083c44"/>
        </linearGradient>
        <linearGradient id="hero-face" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#b98263"/>
            <stop offset="1" stop-color="#d7a487"/>
        </linearGradient>
        <linearGradient id="hero-panel" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#2ac8d2" stop-opacity=".22"/>
            <stop offset="1" stop-color="#2ac8d2" stop-opacity=".04"/>
        </linearGradient>
        <filter id="hero-glow" x="-50%" y="-50%" width="200%" height="200%">
            <feGaussianBlur stdDeviation="4" result="b"/>
            <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
    </defs>

    {{-- floor glow --}}
    <ellipse cx="230" cy="352" rx="190" ry="22" fill="url(#hero-floor)"/>

    {{-- data links from the laptop to the panels --}}
    <path class="auth-hero-link" d="M182 200 C120 170 110 130 98 118" stroke="#2ac8d2" stroke-opacity=".55" stroke-width="1.4" stroke-dasharray="4 6"/>
    <path class="auth-hero-link" d="M278 196 C330 160 350 120 360 110" stroke="#2ac8d2" stroke-opacity=".55" stroke-width="1.4" stroke-dasharray="4 6"/>
    <path class="auth-hero-link" d="M288 228 C330 220 352 206 368 196" stroke="#e0603f" stroke-opacity=".5" stroke-width="1.4" stroke-dasharray="4 6"/>

    {{-- person: hoodie / shoulders --}}
    <path d="M122 268 C122 214 150 186 192 180 L268 180 C310 186 338 214 338 268 Z" fill="url(#hero-hoodie)" stroke="#2ac8d2" stroke-opacity=".35"/>
    <path d="M204 180 Q230 204 256 180" stroke="#2ac8d2" stroke-opacity=".45" stroke-width="1.5" fill="none"/>
    {{-- neck --}}
    <rect x="218" y="156" width="24" height="28" rx="8" fill="#a9735a"/>
    {{-- head --}}
    <ellipse cx="230" cy="128" rx="31" ry="35" fill="url(#hero-face)"/>
    <ellipse cx="199" cy="132" rx="6" ry="9" fill="#b98263"/>
    <ellipse cx="261" cy="132" rx="6" ry="9" fill="#b98263"/>
    {{-- hair --}}
    <path d="M197 124 C192 92 212 80 232 80 C256 80 270 94 264 124 C258 108 246 100 230 102 C214 102 202 110 197 124 Z" fill="#14181c"/>
    {{-- headphones --}}
    <path d="M195 128 C192 86 268 86 265 128" stroke="#0b2f35" stroke-width="5" fill="none" stroke-linecap="round"/>
    <rect x="189" y="120" width="11" height="22" rx="5" fill="#0b2f35" stroke="#2ac8d2" stroke-opacity=".7"/>
    <rect x="260" y="120" width="11" height="22" rx="5" fill="#0b2f35" stroke="#2ac8d2" stroke-opacity=".7"/>
    <circle class="auth-hero-led" cx="194.5" cy="131" r="2" fill="#2ac8d2" filter="url(#hero-glow)"/>
    {{-- glasses with screen reflection --}}
    <g stroke="#0b2f35" stroke-width="2.2">
        <rect x="207" y="122" width="19" height="13" rx="5" fill="#2ac8d2" fill-opacity=".28"/>
        <rect x="234" y="122" width="19" height="13" rx="5" fill="#2ac8d2" fill-opacity=".28"/>
        <path d="M226 127 h8"/>
    </g>
    <path d="M211 125 l5 0 M238 125 l5 0" stroke="#e8fdff" stroke-opacity=".8" stroke-width="1.4" stroke-linecap="round"/>
    {{-- smile --}}
    <path d="M222 149 Q230 154 238 149" stroke="#6e4030" stroke-width="2" fill="none" stroke-linecap="round"/>
    {{-- screen light on the face --}}
    <ellipse cx="230" cy="150" rx="26" ry="14" fill="#2ac8d2" opacity=".12"/>

    {{-- hands on the keyboard, peeking past the lid --}}
    <path d="M150 262 C158 246 170 240 184 242" stroke="#0d6470" stroke-width="16" stroke-linecap="round" fill="none"/>
    <path d="M310 262 C302 246 290 240 276 242" stroke="#0d6470" stroke-width="16" stroke-linecap="round" fill="none"/>

    {{-- laptop: back of the lid faces us --}}
    <rect x="160" y="186" width="140" height="80" rx="9" fill="url(#hero-lid)" stroke="#2ac8d2" stroke-opacity=".55"/>
    <rect x="160" y="186" width="140" height="80" rx="9" fill="none" stroke="#a6f4f8" stroke-opacity=".12" stroke-width="5"/>
    <circle class="auth-hero-logo" cx="230" cy="226" r="17" fill="#2ac8d2" fill-opacity=".16" stroke="#2ac8d2" stroke-opacity=".8" filter="url(#hero-glow)"/>
    <text x="230" y="231" text-anchor="middle" font-family="Poppins, sans-serif" font-size="13" font-weight="700" fill="#e8fdff" letter-spacing="1">MV</text>
    {{-- keyboard base --}}
    <path d="M146 266 H314 L322 274 H138 Z" fill="#0a3d44" stroke="#2ac8d2" stroke-opacity=".5"/>

    {{-- desk --}}
    <rect x="56" y="274" width="348" height="12" rx="6" fill="#0c3a41" stroke="#2ac8d2" stroke-opacity=".45"/>
    <path d="M62 274 H398" stroke="#a6f4f8" stroke-opacity=".35"/>
    <rect x="82" y="286" width="10" height="62" rx="3" fill="#082c32"/>
    <rect x="368" y="286" width="10" height="62" rx="3" fill="#082c32"/>

    {{-- mug with steam --}}
    <rect x="340" y="248" width="22" height="26" rx="5" fill="#c2412c"/>
    <path d="M362 255 h5 a6 6 0 0 1 0 12 h-5" stroke="#c2412c" stroke-width="3" fill="none"/>
    <path class="auth-hero-steam" d="M346 242 c-4 -6 4 -10 0 -16 M356 242 c-4 -6 4 -10 0 -16" stroke="#ffffff" stroke-opacity=".35" stroke-width="2" stroke-linecap="round" fill="none"/>

    {{-- plant --}}
    <path d="M96 274 h26 l-3 -20 h-20 z" fill="#0a3d44" stroke="#2ac8d2" stroke-opacity=".4"/>
    <path d="M109 254 C100 236 92 232 86 232 C92 242 100 248 109 254 Z M109 254 C114 232 124 226 132 226 C126 240 118 248 109 254 Z M109 254 C108 236 110 224 114 216 C116 232 114 244 109 254 Z" fill="#13a3b3" fill-opacity=".75"/>

    {{-- floating panel: bar chart (left) --}}
    <g class="auth-hero-float">
        <rect x="14" y="58" width="112" height="72" rx="12" fill="url(#hero-panel)" stroke="#2ac8d2" stroke-opacity=".55"/>
        <rect x="26" y="70" width="44" height="5" rx="2.5" fill="#a6f4f8" fill-opacity=".7"/>
        <rect x="28" y="104" width="10" height="16" rx="2" fill="#2ac8d2" fill-opacity=".55"/>
        <rect x="44" y="96" width="10" height="24" rx="2" fill="#2ac8d2" fill-opacity=".7"/>
        <rect x="60" y="88" width="10" height="32" rx="2" fill="#2ac8d2" fill-opacity=".85"/>
        <rect x="76" y="100" width="10" height="20" rx="2" fill="#2ac8d2" fill-opacity=".6"/>
        <rect x="92" y="82" width="10" height="38" rx="2" fill="#e0603f" fill-opacity=".9"/>
    </g>

    {{-- floating panel: line chart (right) --}}
    <g class="auth-hero-float delay-1">
        <rect x="318" y="34" width="128" height="80" rx="12" fill="url(#hero-panel)" stroke="#2ac8d2" stroke-opacity=".55"/>
        <rect x="330" y="46" width="52" height="5" rx="2.5" fill="#a6f4f8" fill-opacity=".7"/>
        <path d="M330 98 L350 86 L366 92 L384 72 L402 78 L432 58" stroke="#2ac8d2" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" fill="none" filter="url(#hero-glow)"/>
        <circle cx="432" cy="58" r="3.5" fill="#e8fdff"/>
    </g>

    {{-- floating chip: new lead --}}
    <g class="auth-hero-float delay-2">
        <rect x="336" y="174" width="112" height="38" rx="19" fill="#062a30" fill-opacity=".85" stroke="#e0603f" stroke-opacity=".7"/>
        <circle cx="356" cy="193" r="10" fill="#e0603f" fill-opacity=".9"/>
        <path d="M352 193 l3 3 l6 -6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        <rect x="374" y="186" width="56" height="5" rx="2.5" fill="#ffffff" fill-opacity=".75"/>
        <rect x="374" y="196" width="36" height="4" rx="2" fill="#ffffff" fill-opacity=".35"/>
    </g>
</svg>
