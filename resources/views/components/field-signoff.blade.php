<figure id="field-signoff" class="page-art field-art" data-page-scene="field-signoff">
    <svg viewBox="0 0 560 560" role="img" aria-label="A technician signs off on a job offline. The app syncs it with the office as soon as service returns.">
        <defs>
            <linearGradient id="field-sky" x2="0" y2="1">
                <stop stop-color="#f8464d"/><stop offset=".83" stop-color="#ffbc79"/>
            </linearGradient>
            <linearGradient id="field-metal" x2="1" y2=".3">
                <stop stop-color="#ece6dc"/><stop offset=".23" stop-color="#63605e"/><stop offset=".67" stop-color="#343437"/><stop offset="1" stop-color="#ada79f"/>
            </linearGradient>
            <clipPath id="field-screen"><rect x="155" y="36" width="250" height="488" rx="35"/></clipPath>
            <path id="field-fir" d="M0 0-9 20H-5L-15 39H-9L-20 60H-3V69H3V60H20L9 39H15L5 20H9Z"/>
        </defs>
        <g fill="none" stroke="#f59b84" opacity=".22">
            @for ($i = 0; $i < 12; $i++)
                <path d="M-8 215Q28 88 140 153T304 172Q446 20 544 125T488 355Q402 391 388 439T176 487C56 449 44 318 0 275Q-17 252-8 215Z" transform="translate(280 280) scale({{ .48 + .042 * $i }}) translate(-280 -280)"/>
            @endfor
        </g>
        <g transform="rotate(9 280 280)">
            <rect x="140" y="25" width="277" height="515" rx="47" fill="#090a0a" opacity=".8"/>
            <rect x="141" y="22" width="278" height="516" rx="47" fill="url(#field-metal)"/>
            <rect x="145" y="24" width="272" height="511" rx="44" fill="#111114" stroke="#c4bdb3"/>
            <g clip-path="url(#field-screen)">
                <rect x="155" y="36" width="250" height="488" fill="#fffbf1"/>
                <path fill="url(#field-sky)" d="M155 36H405V264H155Z"/>
                <circle cx="316" cy="154" r="50" fill="#fff1b4"/>
                <path d="M155 157 194 117 213 132 227 129 303 187 365 139 405 161V262H155Z" fill="#ea5d41"/>
                <path d="M155 173 220 142 264 173 300 166 336 181 405 134V262H155Z" fill="#a13941"/>
                <path d="M155 172 205 188 259 201 332 187 405 157V262H155Z" fill="#612736"/>
                <g fill="#2b202a">
                    @foreach ([158, 178, 195, 352, 374, 393, 405] as $x)
                        <use href="#field-fir" x="{{ $x }}" y="{{ 142 + $loop->index % 3 * 16 }}"/>
                    @endforeach
                    <path d="M155 194Q296 244 405 190V265H155Z"/>
                </g>
                <g transform="translate(286 195)">
                    <path d="M-30 18V-6L0-25 31-6V18Z" fill="#ffd296"/>
                    <path d="m-40-5 40-28L40-5H30L0-24-30-5Z" fill="#271d24"/>
                    <path d="M-5 18V-1H5V18M-23-4H-13V6H-23ZM14-4H24V6H14Z" fill="#693333"/>
                </g>
                <path d="M155 235Q275 195 405 227V265H155Z" fill="#392534"/>
                <path d="M299 214Q199 223 323 233T304 268H229Q372 242 271 236T299 214" fill="#fa955d"/>
                <rect x="242" y="45" width="76" height="19" rx="9.5" fill="#141317"/>
                <text x="176" y="293" font-size="14" font-weight="650" fill="#8b5745">WORK ORDER 407</text>
                <text x="176" y="328" font-size="27" font-weight="700" fill="#241e20">Site inspection</text>
                <path d="M176 346H383M176 440H383" stroke="#d5c8bb"/>
                <text x="176" y="371" font-size="15" fill="#675f59">Customer signature</text>
                <g stroke="#292f65" stroke-width="3" stroke-linecap="round" fill="none">
                    <path class="field-ink" pathLength="1" d="M188 425C244 364 257 382 212 422S243 361 232 409 253 395 251 410 280 393 278 404 315 394 299 402 323 404 331 397"/>
                    <path class="field-ink field-underline" pathLength="1" d="M221 428Q303 411 364 416"/>
                </g>
                <rect x="175" y="454" width="210" height="43" rx="12" fill="#343339"/>
                <text x="280" y="481" text-anchor="middle" fill="white" font-size="16" font-weight="600">Awaiting signature</text>
                <g class="field-saved">
                    <rect x="175" y="454" width="210" height="43" rx="12" fill="#343339"/>
                    <text x="280" y="481" text-anchor="middle" fill="white" font-size="16" font-weight="600">Saved offline</text>
                </g>
                <g class="field-online">
                    <rect x="175" y="454" width="210" height="43" rx="12" fill="#154f40"/>
                    <path d="m196 475 5 5 10-11" stroke="#98eaca" stroke-width="3" fill="none"/>
                    <text x="225" y="481" fill="white" font-size="16" font-weight="600">Synced to office</text>
                </g>
                <rect x="239" y="510" width="82" height="5" rx="2.5" fill="#232325"/>
            </g>
        </g>
        <g class="field-signal" transform="translate(92 144) rotate(-12)">
            <rect x="-44" y="-44" width="88" height="88" rx="25" fill="#ff484d"/>
            <path d="M-26-8Q0-32 26-8M-15 4Q0-10 15 4" fill="none" stroke="#211c1a" stroke-linecap="round" stroke-width="7"/>
            <circle cy="16" r="5" fill="#211c1a"/>
        </g>
    </svg>
    <x-scene-replay name="field sign-off" />
</figure>
