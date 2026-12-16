@props(['inquiryService' => null])

<section class="ember-hero">
    <div class="ember-hero__content">
        {{ $slot }}
        <div class="ember-hero__summary">
            <a href="{{ route('contact', $inquiryService ? ['service' => $inquiryService] : []) }}#inquiry">Talk to Kevin <span aria-hidden="true">↗</span></a>
            <a href="#pricing">How pricing works <span aria-hidden="true">↓</span></a>
        </div>
    </div>

    @isset($visual)
        {{ $visual }}
    @else
        <div class="ember-hero__orbit ember-hero__brand" aria-hidden="true">
            <span class="ember-hero__monogram">407</span>
        </div>
    @endisset
</section>
