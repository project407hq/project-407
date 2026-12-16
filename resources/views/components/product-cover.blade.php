@props(['product'])

<a class="product-cover" href="{{ route('products.'.$product) }}#{{ $product }}-demo" aria-label="Watch the {{ ucfirst($product) }} animation" data-cover="{{ $product }}">
    <svg viewBox="0 0 640 420" aria-hidden="true">
        @switch($product)
            @case('saydee')
                <path fill="#fa713e" d="M0 0H640V420H0Z"/>
                <g transform="translate(320 210)" fill="#ffab59">
                    @for ($i = 0; $i < 20; $i++)
                        <path transform="rotate({{ $i * 18 }})" d="M0 0-32-400H32Z"/>
                    @endfor
                </g>
                <g class="cover-subject">
                    <g transform="translate(320 210) rotate(43)">
                        <path d="M-89-110Q-84-146-46-167V-85L0-57 46-85V-167Q126-113 76-27L39 8V136A39 39 0 0 1-39 136V8Q-107-35-89-110Z" fill="#172e37"/>
                        <path d="M-14 9H14V89H-14Z" fill="#42606a"/>
                        <circle cy="136" r="17" fill="#ffad57"/>
                    </g>
                    <g transform="translate(417 274)">
                        <circle r="64" fill="#fbf1ce"/>
                        <path d="m-30 0 20 20 40-42" fill="none" stroke="#18383d" stroke-width="15"/>
                    </g>
                </g>
                @break
            @case('daysie')
                <path fill="#bae5f4" d="M0 0H640V420H0Z"/>
                <g class="cover-subject">
                    <circle cx="322" cy="215" r="132" fill="#ffba40"/>
                    @for ($i = -5; $i <= 5; $i++)
                        <path d="M322 65V30" transform="rotate({{ $i * 18 }} 322 215)" stroke="#ff9a32" stroke-width="10" stroke-linecap="round"/>
                    @endfor
                </g>
                <path d="M0 190Q175 160 323 251T640 222V420H0Z" fill="#478fd5"/>
                <path d="M0 278C265 383 389 148 640 197V420H0Z" fill="#1a51ae"/>
                <path d="M0 288C180 232 432 445 640 299V420H0Z" fill="#162e78"/>
                <path d="M49 111H193M67 94H153M458 152H607M487 135H564" stroke="#fff7df" stroke-width="12" stroke-linecap="round"/>
                <path d="M233 206H396M295 222H362M313 238H385" stroke="#fff4c4" stroke-width="7" stroke-linecap="round"/>
                @break
            @case('maeve')
                <path fill="#332361" d="M0 0H640V420H0Z"/>
                <g stroke="#9c8df2" fill="none" opacity=".38">
                    @for ($i = 0; $i < 9; $i++)
                        <circle cx="500" cy="94" r="{{ 64 + 35 * $i }}"/>
                    @endfor
                </g>
                <path d="M-20 372Q77 279 133 338C237 430 30 439 133 331L221 259" stroke="#f3d798" stroke-width="5" stroke-dasharray="11 12" fill="none"/>
                <g class="cover-subject">
                    <path d="M111 151 526 72 355 360 267 235Z" fill="#fdf4dd"/>
                    <path d="M111 151 526 72 267 235Z" fill="#d4c9ff"/>
                    <path d="M267 235 256 324 526 72Z" fill="#7858df"/>
                    <path d="M256 324 316 304 284 254Z" fill="#b399ff"/>
                </g>
                @break
            @case('remi')
                <path fill="#acedd7" d="M0 0H640V420H0Z"/>
                <g class="cover-subject">
                    <path fill="#293566" d="M-5 420Q40 349 123 320L119 265C59 213 73 75 173 77Q265 73 268 178L295 224 266 228Q264 285 208 273V310Q276 331 306 420Z"/>
                    <path fill="#7462e6" transform="translate(640 0) scale(-1 1)" d="M-5 420Q40 349 123 320L119 265C59 213 73 75 173 77Q265 73 268 178L295 224 266 228Q264 285 208 273V310Q276 331 306 420Z"/>
                    <path d="M145 318 180 368 211 318M429 318 465 369 496 318" fill="none" stroke="#e2f7ec" stroke-width="6"/>
                    <circle cx="237" cy="180" r="8" fill="#fff6e4"/><circle cx="403" cy="180" r="8" fill="#fff6e4"/>
                </g>
                <path d="M320 39Q323 93 372 98 326 102 320 157 314 103 268 98 316 94 320 39" fill="#ff603c"/>
                @break
        @endswitch
    </svg>
</a>
