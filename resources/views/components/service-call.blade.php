<figure id="service-call" class="page-art" data-page-scene="service-call">
    <svg viewBox="0 0 640 480" role="img" aria-label="A customer approves a repair quote and a service van pulls up at the house.">
        <defs>
            <linearGradient id="call-sky" x2="0" y2="1">
                <stop stop-color="#83bcd2"/><stop offset="1" stop-color="#ffebc2"/>
            </linearGradient>
            <g id="shade-tree">
                <ellipse rx="32" ry="72" fill="#286451"/><path d="M0-45V104M0-7 18-28M0 26-18 2" stroke="#112e31" stroke-width="5"/>
            </g>
        </defs>
        <path fill="url(#call-sky)" d="M0 0H640V348H0Z"/>
        <circle cx="495" cy="112" r="72" fill="#fff5c5"/>
        <path d="M0 279Q124 172 252 241T640 194V355H0Z" fill="#83a981"/>
        <use href="#shade-tree" x="61" y="232"/><use href="#shade-tree" x="120" y="262"/>
        <use href="#shade-tree" x="604" y="207"/>
        <path d="M0 318H640V480H0Z" fill="#1c4843"/>
        <path d="M320 334V206L432 119 545 206V334Z" fill="#ffe9be"/>
        <path d="M506 169V124H527V193ZM310 225 432 126 562 224 575 210 432 92 291 210Z" fill="#15373d"/>
        <path d="M412 334V249Q435 227 459 249V334Z" fill="#df5136"/>
        <circle cx="449" cy="291" r="4" fill="#ffda7b"/>
        <path d="M408 334 380 372H480L462 334Z" fill="#ffcc90"/>
        @foreach ([344, 482] as $x)
            <g transform="translate({{ $x }} 233)">
                <rect width="40" height="57" fill="#284652"/>
                <path d="M20 0V57M0 27H40" stroke="#ffdfa7" stroke-width="4"/>
            </g>
        @endforeach
        <circle cx="433" cy="183" r="19" fill="#183a43"/>
        <path d="M0 376H640V480H0Z" fill="#26333b"/>
        <path d="M0 369H640" stroke="#ffd596" stroke-width="11"/>
        <path d="M-20 443H640" stroke="#fff5db" stroke-dasharray="82 58" stroke-width="6"/>
        <g class="call-approved">
            <rect x="45" y="56" width="239" height="55" rx="27" fill="#163c34"/>
            <path d="m66 84 9 9 16-19" stroke="#9dffbd" stroke-width="5" fill="none"/>
            <text x="103" y="91" font-size="22" font-weight="650" fill="#fffbed">Quote approved</text>
        </g>
        <g class="call-van">
            <ellipse cx="242" cy="407" rx="160" ry="12" fill="#111d28"/>
            <path d="M95 387V293Q95 276 112 276H290L342 331 379 344V387Z" fill="#f84f38"/>
            <path d="M96 366H378V383H96Z" fill="#c43a33"/>
            <path d="M262 289H285L325 333H262Z" fill="#20363d"/>
            <path d="M251 281V371M261 343H280M127 263H231" fill="none" stroke="#253339" stroke-width="6"/>
            <path d="M145 264V277M215 264V277" stroke="#253339" stroke-width="7"/>
            <path d="M368 349H379V361H368Z" fill="#fff8b8"/>
            <text x="132" y="345" font-family="var(--font-display)" font-size="61" font-weight="700" letter-spacing="-4" fill="#fff3dd">407</text>
            @foreach ([153, 323] as $x)
                <circle cx="{{ $x }}" cy="385" r="27" fill="#12252a"/><circle cx="{{ $x }}" cy="385" r="12" fill="#fff5d6"/>
            @endforeach
        </g>
    </svg>
    <x-scene-replay name="service call" />
</figure>
