<figure id="breakfast" class="page-art" data-page-scene="breakfast">
    <svg viewBox="0 0 640 480" role="img" aria-label="At a networking breakfast, a handwritten note connects Jack Johnson’s business card with the plumber a client needs.">
        <defs>
            <pattern id="cafe-tile" width="120" height="120" patternUnits="userSpaceOnUse" patternTransform="rotate(16)">
                <rect width="120" height="120" fill="#235848"/>
                <path d="M0 0H60V120H120V60H0Z" fill="#2b6151"/>
            </pattern>
            <radialGradient id="espresso">
                <stop stop-color="#cb834a"/><stop offset=".8" stop-color="#b4642d"/><stop offset="1" stop-color="#67351e"/>
            </radialGradient>
        </defs>
        <rect width="640" height="480" fill="url(#cafe-tile)"/>
        <path d="M0 150 338 0H450L0 228ZM0 242 478 0H640V70L0 386Z" fill="#fff7af" opacity=".08"/>
        <g transform="translate(490 110) rotate(35)">
            <ellipse cx="10" cy="22" rx="133" ry="125" fill="#0c2a25" opacity=".56"/>
            <circle r="129" fill="#d0bc97"/>
            <circle cy="-5" r="128" fill="#f8efd6"/>
            <circle r="96" fill="#ddc7a7"/>
            <rect x="72" y="-15" width="50" height="30" rx="14" fill="#b19471"/>
            <rect x="72" y="-22" width="50" height="30" rx="14" fill="#fff6dc"/>
            <circle cy="-9" r="86" fill="#fff9e8"/>
            <circle cy="-9" r="78" fill="url(#espresso)"/>
            <g fill="#ffedc6" transform="translate(0 -12) rotate(-46)">
                <path d="M0-28C-26-67-64-16 0 5 64-16 26-67 0-28M-9 41Q0 17 0-20 8 20-9 58Z"/>
                @foreach ([-1, 1] as $side)
                    <path transform="scale({{ $side }} 1)" d="M4 9Q31 4 43-21 46 1 4 17M6 23Q40 11 49-4 46 18 6 30M6 36Q25 30 38 20 32 36 6 41"/>
                @endforeach
            </g>
        </g>
        <g transform="translate(55 94) rotate(-11 150 95)">
            <g class="cafe-card">
                <rect x="4" y="14" width="318" height="184" rx="8" fill="#102e26" opacity=".48"/>
                <rect width="318" height="184" rx="8" fill="#fff8ea"/>
                <path d="M24 32H61V45Q61 60 46 60H39" stroke="#e95034" stroke-width="13" fill="none"/>
                <path d="M24 47H42M41 50V70M62 22V42" stroke="#e95034" stroke-width="5"/>
                <text x="83" y="48" font-family="var(--font-display)" font-size="18" font-weight="700" fill="#b53e28">JOHNSON FAMILY</text>
                <text x="83" y="69" font-size="16" letter-spacing="3" fill="#274d40">PLUMBING</text>
                <path d="M23 97H294" stroke="#958e79"/>
                <text x="22" y="151" fill="#163c34" font-family="var(--font-display)" font-size="41" letter-spacing="-2" font-weight="700">Jack Johnson</text>
            </g>
        </g>
        <g transform="translate(296 256) rotate(8 132 82)">
            <g class="cafe-note">
                <path d="M4 12H269L265 182H4Z" fill="#102e26" opacity=".48"/>
                <path d="M0 0H264V146L237 172H0Z" fill="#ffe492"/>
                <path d="M237 172V146H264" fill="#e1b450"/>
                <path d="M22 71H241M22 118H241" stroke="#dbba6a"/>
                <g fill="#233a33" font-family="Georgia, serif" font-style="italic">
                    <text x="25" y="60" font-size="26">Met at breakfast</text>
                    <text x="25" y="109" font-size="33">Plumber</text>
                </g>
                <path class="cafe-mark" d="M148 86C61 55-7 99 30 121S211 109 148 84L118 77" pathLength="1" fill="none" stroke="#d3422b" stroke-width="4" stroke-linecap="round"/>
            </g>
        </g>
        <g transform="translate(70 437) rotate(-38)">
            <rect x="-6" y="2" width="215" height="20" rx="5" fill="#142d22" opacity=".62"/>
            <path d="M0 0H195L226 10 195 20H0Z" fill="#ffd292"/>
            <path d="M0 0H195V20H0Z" fill="#ff6246"/>
            <path d="M0 13H195V20H0Z" fill="#b83228"/>
            <path d="M0 0H27V20H0ZM211 5 226 10 211 15Z" fill="#221e20"/>
            <rect x="22" width="15" height="20" fill="#ffc35b"/>
        </g>
    </svg>
    <x-scene-replay name="networking breakfast" />
</figure>
