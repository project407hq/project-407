@props(['product'])

<div class="product-cover" data-cover="{{ $product }}">
    <div class="cover-art" id="{{ $product }}-example" aria-hidden="true">
        @switch($product)
            @case('saydee')
                <img class="cover-logo" src="{{ asset('images/marketing/saydee-logo-light.svg') }}" alt="">
                <span class="promise-preview">CRM preview</span>
                <div class="promise-copy">
                    They asked for Friday.<br>
                    You promised to<br>
                    <strong>check tomorrow.</strong>
                </div>
                <div class="promise-contact">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2"/></svg>
                    Morgan Lee <span>Call notes</span>
                </div>
                @break
            @case('daysie')
                <img class="cover-logo" src="{{ asset('images/marketing/daysie-logo.png') }}" alt="">
                <div class="meeting-day">
                    <strong>Tuesday</strong>
                    <div><span>1 PM</span><b>Team call</b></div>
                    <div><span>2 PM</span><b>Free on both calendars</b></div>
                    <div><span>3 PM</span><b>Personal</b></div>
                </div>
                <div class="meeting-reply">
                    <span><svg viewBox="0 0 24 24"><path d="m10 5-7 7 7 7M3 12h10q8 0 8 8"/></svg>Draft from Work</span>
                    How’s Tuesday at 2?
                </div>
                @break
            @case('maeve')
                <div class="overdue-invoice">
                    <img src="{{ asset('images/marketing/maeve-logo.svg') }}" alt="" loading="lazy">
                    <span>Invoice #1048</span>
                    <strong>$1,850</strong>
                    <b>8 days overdue</b>
                </div>
                <div class="invoice-reminder">
                    <span><svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/></svg>Reminder for review</span>
                    Hi Casey, when can we expect payment on #1048?
                </div>
                @break
            @case('remi')
                <strong class="cover-remi">remi<svg viewBox="0 0 24 24"><path d="M5 19 19 5M7 5h12v12"/></svg></strong>
                <div class="memory-search">
                    <svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                    Plumber I met at breakfast
                </div>
                <div class="memory-match">
                    <div><b>JJ</b><span><strong>Jack Johnson</strong>Johnson Family Plumbing</span></div>
                    <p><svg viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>Met at the builders’ breakfast</p>
                </div>
                @break
        @endswitch
    </div>
    <a href="{{ route('products.'.$product) }}#{{ $product }}-demo" aria-label="Watch the {{ ucfirst($product) }} animation" aria-describedby="{{ $product }}-example">
        <svg class="cover-play" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
            <path d="M8 5.8a1 1 0 0 1 1.52-.85l10 6.2a1 1 0 0 1 0 1.7l-10 6.2A1 1 0 0 1 8 18.2z"/>
        </svg>
    </a>
</div>
