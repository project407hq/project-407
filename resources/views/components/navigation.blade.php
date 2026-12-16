@props(['contactUrl', 'inquiryUrl', 'pricingUrl'])

<header
    x-data="{ open: false, scrolled: window.scrollY > 16 }"
    x-init="$watch('open', value => $nextTick(() => (value ? $refs.firstMenuLink : $refs.menuTrigger).focus()))"
    x-trap.inert.noscroll.noautofocus.noreturn="open"
    @scroll.window="scrolled = window.scrollY > 16"
    @keydown.escape.window="open = false"
    :class="{ 'is-scrolled': scrolled && ! open }"
    :role="open ? 'dialog' : null"
    :aria-modal="open ? 'true' : null"
    aria-label="Site navigation"
    class="ember-nav"
>
    <a href="{{ route('home') }}" class="ember-nav__logo" aria-label="Project 407 home">
        <strong>PROJECT</strong>
        <span>407<i aria-hidden="true">_</i></span>
    </a>

    <div class="ember-nav__actions">
        <nav aria-label="Quick links" x-show="!open">
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ $pricingUrl }}">Pricing</a>
        </nav>
        <a href="{{ $inquiryUrl }}" @click="open = false">Talk to Kevin</a>
        <button x-ref="menuTrigger" type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="main-menu" aria-label="Toggle navigation">
            <span></span><span></span>
        </button>
    </div>

    <div
        x-cloak
        x-show="open"
        id="main-menu"
        class="ember-nav__menu"
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <nav aria-label="Main navigation">
            <a x-ref="firstMenuLink" href="{{ route('services') }}" @click="open = false"><span>01</span>Services</a>
            <a href="{{ route('services.native-mobile-apps') }}" @click="open = false"><span>02</span>Mobile apps</a>
            <a href="{{ route('products.index') }}" @click="open = false"><span>03</span>Products</a>
            <a href="{{ route('about') }}" @click="open = false"><span>04</span>About</a>
            <a href="{{ route('approach') }}" @click="open = false"><span>05</span>Approach</a>
            <a href="{{ $pricingUrl }}" @click="open = false"><span>06</span>Pricing</a>
            <a href="{{ $contactUrl }}" @click="open = false"><span>07</span>Contact</a>
        </nav>
        <p><a href="tel:+19788779784">(978) 877-9784</a><br><a href="mailto:kevin@project-407.com">kevin@project-407.com</a></p>
    </div>
</header>
