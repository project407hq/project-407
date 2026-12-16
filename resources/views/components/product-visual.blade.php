@props(['product', 'linked' => false])

@php
    $name = ucfirst($product);
    $description = match ($product) {
        'remi' => 'One phone shares Jack Johnson’s Remi card by QR code. A second phone scans it and saves his contact details.',
        'saydee' => 'Saydee turns a voice note about a leaking faucet into a job request for the owner to review.',
        'daysie' => 'Daysie brings a work call and a personal lunch together in one schedule, keeping each calendar distinct.',
        'maeve' => 'Maeve prepares a reminder about an outstanding invoice for $1,850 and leaves it ready for review.',
    };
@endphp

<figure id="{{ $product }}-demo" class="studio-product-visual studio-product-visual--{{ $product }}" data-product-scene="{{ $product }}">
    <div class="scene" role="img" aria-label="{{ $description }}">
        <div aria-hidden="true">
            @switch($product)
                @case('remi')
                    <div class="exchange-phone exchange-phone--share">
                        <div class="exchange-screen">
                            <strong class="exchange-logo">remi<span>↗</span></strong>
                            <svg class="exchange-code" viewBox="0 0 25 25" fill="currentColor">
                                <path fill-rule="evenodd" d="M0 0h7v7H0zM1 1v5h5V1zm1 1h3v3H2zM18 0h7v7h-7zm1 1v5h5V1zm1 1h3v3h-3zM0 18h7v7H0zm1 1v5h5v-5zm1 1h3v3H2z"/>
                                <path d="M9 0h2v3H9zm3 1h2v1h-2zm3-1h1v3h-1zM8 4h2v3H8zm3-1h3v2h-3zm4 1h2v3h-2zm-3 2h1v3h-1zM0 8h3v1H0zm4 0h5v2H4zm6 0h1v3h-1zm4 0h4v2h-4zm5 0h4v1h-4zm5 1h1v3h-1zM1 10h2v3H1zm3 1h1v3H4zm2 0h3v1H6zm6-1h2v3h-2zm4 1h3v2h-3zm4-1h2v2h-2zM0 14h3v2H0zm5-1h2v2H5zm3 0h3v3H8zm3 1h3v1h-3zm4 0h2v3h-2zm3 0h3v1h-3zm4-1h3v3h-3zM4 16h4v1H4zm5 1h2v3H9zm3-1h2v2h-2zm5 1h4v4h-4zm5 0h2v2h-2zM8 21h2v4H8zm3 1h3v2h-3zm2-3h3v2h-3zm2 3h2v3h-2zm3 0h3v1h-3zm4-2h3v2h-3zm1 3h2v2h-2zm-4 1h3v1h-3z"/>
                            </svg>
                            <span>Jack Johnson</span>
                            <small>Johnson Family Plumbing</small>
                        </div>
                    </div>
                    <div class="exchange-phone exchange-phone--receive">
                        <div class="exchange-scan"><i></i></div>
                        <div class="exchange-screen">
                            <strong class="exchange-logo">remi<span>↗</span></strong>
                            <svg class="scene__portrait" viewBox="0 0 88 88" fill="none">
                                <rect width="88" height="88" rx="44" fill="#bbeede"/>
                                <path d="M4 91Q6 69 33 65H54Q82 69 84 91" fill="#4651bf"/>
                                <path d="M32 50V68Q43 83 56 68L54 46Z" fill="#d47a53"/>
                                <path d="M32 51L55 46V63Q43 72 32 56" fill="#a64e37"/>
                                <path d="M23 32Q22 12 47 15Q68 15 63 41L61 52H24Z" fill="#25223b"/>
                                <path d="M28 27H61V47Q60 62 46 64Q32 63 28 48Q19 47 22 39Q23 35 28 38Z" fill="#ffa979"/>
                                <path d="M26 33L33 29L32 42Q34 55 43 49Q49 45 55 49L61 47Q63 65 47 66Q29 64 28 48Z" fill="#2b253c"/>
                                <path d="M45 54Q49 59 54 54Z" fill="white"/>
                                <path d="M48 39L51 44H48" stroke="#bf5c44" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M36 35L42 34M54 34L58 35" stroke="#312438" stroke-width="2" stroke-linecap="round"/>
                                <g fill="#27243a"><circle cx="40" cy="40" r="1.7"/><circle cx="56" cy="40" r="1.7"/></g>
                                <path d="M21 30Q20 10 40 9Q59 7 63 25L35 31Z" fill="#5967ed"/>
                                <path d="M21 30Q46 19 72 25Q71 31 46 31H21" fill="#333c94"/>
                                <path d="M37 16L42 14L44 19L39 21Z" fill="white"/>
                                <path d="M31 63L43 75L33 81L25 67ZM56 63L44 75L54 81L62 67Z" fill="#263572"/>
                            </svg>
                            <strong>Jack Johnson</strong>
                            <small>Johnson Family Plumbing</small>
                            <div class="exchange-save">
                                <span>Add to contacts</span>
                                <span>✓ Contact saved</span>
                            </div>
                        </div>
                    </div>
                    @break

                @case('saydee')
                    <div class="scene__light"></div>
                    <div class="scene__device scene__dashboard">
                        <img src="{{ asset('images/work/saydee/desktop.webp') }}" alt="" width="1440" height="900" loading="lazy" decoding="async">
                    </div>
                    <div class="scene__story">
                        <div class="scene__voice">
                            <svg viewBox="0 0 24 24"><rect x="9" y="2" width="6" height="13" rx="3"/><path d="M5 11a7 7 0 0 0 14 0m-7 7v4"/></svg>
                            <div>
                                @foreach ([3, 6, 10, 5, 8, 15, 10, 6, 11, 4, 8, 12, 17, 13, 6, 4, 9, 12, 5, 3] as $height)
                                    <i style="height: {{ $height * 5 }}%"></i>
                                @endforeach
                            </div>
                            0:04
                        </div>
                        <div class="scene__request">
                            <small>Morgan Lee</small>
                            <strong>Leaking kitchen faucet</strong>
                            <span><i></i>Ready to review</span>
                        </div>
                    </div>
                    @break

                @case('daysie')
                    <div class="daybook">
                        <div class="daybook__sheet">
                            <div class="daybook__date"><strong>12</strong><span>Thursday<small>November</small></span></div>
                            <div class="daybook__schedule">
                                <div><small>10:00 AM · Consulting</small>Project planning</div>
                                <div><small>12:30 PM · Personal</small>Lunch with Sam</div>
                            </div>
                        </div>
                        <div class="daybook__page"><span>Wednesday</span>11</div>
                        <i class="daybook__rings"></i>
                    </div>
                    <div class="daybook__clock"><i></i></div>
                    @break

                @case('maeve')
                    <div class="mail">
                        <div class="mail__flap"></div>
                        <div class="mail__letter">
                            <div><strong>Maeve</strong><small>Reminder draft</small></div>
                            <p>Hi Casey,</p>
                            <p>Just checking in on the <strong>$1,850</strong><br>invoice from last week.</p>
                        </div>
                        <div class="mail__fold"></div>
                        <div class="mail__seal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 5 5 10-10"/></svg>
                            Ready for review
                        </div>
                    </div>
                    @break
            @endswitch
        </div>
    </div>

    @if ($linked)
        <a class="studio-product__visual-link" href="{{ route('products.'.$product) }}" aria-label="Explore the {{ $name }} project"></a>
    @endif
    <button type="button" class="scene-replay" aria-label="Replay the {{ $name }} animation" hidden>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4v6h6M4 10a8.5 8.5 0 1 1 .7 6"/></svg>
    </button>
</figure>
