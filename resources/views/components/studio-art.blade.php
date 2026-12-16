@props(['subject'])

<svg class="studio-art" data-art="{{ $subject }}" viewBox="0 0 360 260" aria-hidden="true" fill="none" stroke="#f3eee2" stroke-width="2" stroke-linejoin="round" stroke-linecap="round">
    @switch($subject)
        @case('custom-software')
            @foreach ([68, 34, 0] as $offset)
                <g transform="translate(0 {{ $offset }})">
                    <path d="M37 92 176 20 322 92V111L181 182 37 111Z" fill="#262625" stroke="#b8b3ac"/>
                    <path d="M37 92 176 20 322 92 181 164Z" fill="{{ $loop->last ? '#ff484f' : '#373736' }}" stroke="{{ $loop->last ? '#ff484f' : '#b8b3ac' }}"/>
                    <path d="M181 164V182"/>
                </g>
            @endforeach
            <path d="m149 74-43 21 46 17m57-38 43 17-43 22m-48 13 34-68" stroke="#221f20" stroke-width="8"/>
            @break
        @case('automation-integrations')
            <g stroke="#9c9994">
                <path d="M34 38H94Q127 38 127 72V189Q127 222 94 222H34M326 38H266Q233 38 233 72V189Q233 222 266 222H326"/>
                <path d="M34 130H326" stroke-dasharray="5 6"/>
            </g>
            <g fill="#292928">
                @foreach ([38,130,222] as $y)
                    <circle cx="34" cy="{{ $y }}" r="15"/>
                    <rect x="311" y="{{ $y-15 }}" width="30" height="30" rx="5"/>
                @endforeach
            </g>
            <path d="m181 55 70 75-70 75-70-75Z" stroke="#ff484f" fill="#ff484f"/>
            <path d="M146 130H213M187 104 214 130 187 156" stroke-width="7" stroke="#241c1c"/>
            <circle cx="127" cy="94" r="5" fill="#f3eee2"/><circle cx="233" cy="169" r="5" fill="#f3eee2"/>
            @break
        @case('fractional-cto')
            <circle cx="180" cy="130" r="112" stroke="#6b6863"/>
            <circle cx="180" cy="130" r="96" stroke-width="12" stroke-dasharray="1 9.05"/>
            <path d="M180 46V214M96 130H264" stroke="#77726e" stroke-dasharray="4 6"/>
            <g transform="rotate(38 180 130)">
                <path d="M180 33 209 130 180 227 151 130Z" fill="#f3eee2"/>
                <path d="M180 33 209 130H151Z" fill="#ff484f" stroke="#ff484f"/>
                <circle cx="180" cy="130" r="12" fill="#171716"/>
            </g>
            @break
        @case('ai-app-help')
            <rect x="29" y="27" width="238" height="175" rx="16" fill="#272726"/>
            <path d="M29 64H267M48 46H50M64 46H66M80 46H82"/>
            <g stroke-width="7" stroke="#83817d">
                <path d="M57 92H111M127 92H192M74 117H103M74 143H140M57 169H98"/>
            </g>
            <path d="m263 174 63 59" stroke="#ff484f" stroke-width="24"/>
            <circle cx="207" cy="131" r="74" fill="#1c1c1b" stroke="#ff484f" stroke-width="10"/>
            <path d="m178 111-22 20 22 19m57-39 22 20-22 19m-17-53-22 67" stroke-width="6"/>
            @break
        @case('services')
            <g transform="translate(180 130)">
                @for ($i = 0; $i < 8; $i++)
                    <g transform="rotate({{ $i * 45 }})">
                        <rect x="-21" y="-115" width="42" height="76" rx="20" fill="{{ $i % 2 ? '#ff484f' : '#292927' }}" stroke="{{ $i % 2 ? '#ff484f' : '#efebdf' }}"/>
                    </g>
                @endfor
                <circle r="19" fill="#f3eee2"/>
            </g>
            @break
        @case('approach')
            <path d="M36 220H318M61 196V36H300V196M61 90H300M124 36V196M237 36V196" stroke="#77736f" stroke-dasharray="4 6"/>
            <path d="M60 130H189L124 42Z" fill="#262626"/>
            <circle cx="118" cy="145" r="56" stroke="#ff484f" stroke-width="5"/>
            <g transform="rotate(38 244 131)">
                <rect x="220" y="19" width="48" height="164" rx="5" fill="#ff484f" stroke="#ff484f"/>
                <path d="M220 184 244 236 268 184Z" fill="#f3eee2"/>
                <path d="M220 52H268M244 62V172" stroke="#281e1f" stroke-width="4"/>
                <path d="M238 222H250L244 236Z" fill="#1a1a19" stroke="#1a1a19"/>
            </g>
            @break
        @case('about')
            <path d="M25 217H335M48 194H312M69 171H291M93 148H267" stroke="#8f8b85"/>
            <circle cx="244" cy="95" r="56" fill="#ff484f" stroke="#ff484f"/>
            <path d="M29 194 102 116 190 193M91 194 166 88 249 194M208 194 259 127 319 194" fill="#1b1b1a" stroke-width="3"/>
            <path d="m140 125 22-7 11 11 11-15M67 80q14 0 18 9 6-9 18-9"/>
            <path d="M179 76V16L234 29 179 43" fill="#ff484f" stroke="#ff484f" transform="translate(-13 10)"/>
            @break
        @case('privacy')
            <path d="M113 125V88a67 67 0 0 1 134 0V125" stroke-width="14"/>
            <rect x="82" y="101" width="196" height="133" rx="24" fill="#ff484f" stroke="#ff484f"/>
            <path d="M170 171a20 20 0 1 1 20 0L196 201H164Z" fill="#231e1d" stroke="none"/>
            @break
        @case('contact')
            <path d="M128 100H282Q321 100 321 139V173Q321 206 288 206V237L243 206H128Q95 206 95 173V133Q95 100 128 100Z" fill="#292928"/>
            <path d="M74 29H209Q248 29 248 68V110Q248 148 210 148H116L69 184V148Q34 148 34 110V68Q34 29 74 29Z" fill="#ff484f" stroke="#ff484f"/>
            <path d="M93 89H94M141 89H142M189 89H190" stroke="#211c1c" stroke-width="18"/>
            @break
        @case('products')
            <g transform="rotate(-9 180 130)">
                <rect x="70" y="21" width="100" height="100" rx="22" fill="#ff484f" stroke="#ff484f"/>
                <circle cx="240" cy="71" r="49"/>
                <path d="M120 138 170 188 120 238 70 188Z"/>
                <path d="M190 236V138H290Q290 236 190 236Z" fill="#f3eee2"/>
            </g>
            @break
    @endswitch
</svg>
