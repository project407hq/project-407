@props(['title', 'description', 'eyebrow', 'headline', 'accent', 'intro', 'problems', 'deliverables', 'outcomes', 'engagements' => [], 'stages' => [], 'relatedLinks' => [], 'faqs' => [], 'inquiryService' => 'software', 'artwork' => null, 'fitHeading' => 'Is this the right fit?'])

<x-layout
    :title="$title"
    :description="$description"
    :inquiry-service="$inquiryService"
    :service-name="str($title)->before(' |')->toString()"
    :breadcrumbs="[['name' => 'Home', 'url' => route('home')], ['name' => 'Services', 'url' => route('services')], ['name' => str($title)->before(' |')->toString(), 'url' => url()->current()]]"
>
    <div class="studio-page service-page">
        <section class="studio-intro">
            <div class="studio-intro__line"><span>{{ $eyebrow }}</span><span>PROJECT 407 · MA · NH · REMOTE</span></div>
            <h1>{{ $headline }} <em>{{ $accent }}</em></h1>
            @if ($artwork)
                <x-studio-art :subject="$artwork" />
            @endif
            <div class="studio-intro__foot">
                @isset($introAction)
                    {{ $introAction }}
                @else
                    <a href="#details">EXPLORE THE SERVICE ↓</a>
                @endisset
                <p>{{ $intro }}</p>
            </div>
        </section>

        {{ $slot }}

        <section id="details" class="studio-section">
            <div class="studio-split">
                <div><p class="studio-kicker">WHEN THIS HELPS</p><h2 class="studio-heading">{{ $fitHeading }}</h2></div>
                <ol class="studio-list">@foreach($problems as $index => $problem)<li><span>0{{ $index + 1 }}</span><strong>{{ $problem[0] }}</strong><p>{{ $problem[1] }}</p></li>@endforeach</ol>
            </div>
        </section>

        <section class="studio-section studio-section--muted">
            <div class="studio-split">
                <div><p class="studio-kicker">SERVICES</p><h2 class="studio-heading">Where I can help.</h2></div>
                <div class="service-page-grid">@foreach($deliverables as $deliverable)<article><span>＋</span><h3>{{ $deliverable[0] }}</h3><p>{{ $deliverable[1] }}</p></article>@endforeach</div>
            </div>
        </section>

        @if ($engagements !== [])
            <section class="studio-section service-examples" aria-labelledby="examples-heading">
                <div class="studio-split">
                    <div><p class="studio-kicker">POSSIBLE STARTING POINTS</p><h2 id="examples-heading" class="studio-heading">What you’ll get.</h2><p class="service-examples__note">We can start with one of these examples and adjust it to your budget and priorities.</p></div>
                    <div class="service-page-grid">
                        @foreach ($engagements as $engagement)
                            <article @if (isset($engagement['id'])) id="{{ $engagement['id'] }}" @endif><h3>{{ $engagement['title'] }}</h3><p>{{ $engagement['description'] }}</p><p><strong>What I deliver</strong><br> {{ $engagement['deliverable'] }}</p></article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="studio-section studio-section--dark">
            <p class="studio-kicker">WHAT SUCCESS LOOKS LIKE</p>
            <div class="studio-proof">@foreach($outcomes as $index => $outcome)<article><span>0{{ $index + 1 }}</span><h3>{{ $outcome[0] }}</h3><p>{{ $outcome[1] }}</p></article>@endforeach</div>
        </section>

        @if ($stages !== [])
            <section id="pricing" class="studio-section studio-section--muted">
                <div class="studio-split">
                    <div><p class="studio-kicker">PRICING &amp; DELIVERY</p><h2 class="studio-heading">How project pricing works.</h2><p class="service-examples__note">Before you commit, you’ll have the scope, price, and payment schedule in writing. If a paid assessment is needed first, we agree on its fee separately.</p></div>
                    <ol class="studio-list">
                        @foreach ($stages as $stage)
                            <li><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $stage['title'] }}</strong><p>{{ $stage['description'] }}</p></li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @endif

        @if ($relatedLinks !== [])
            <section class="studio-section service-related" aria-labelledby="related-heading">
                <div class="studio-split">
                    <div><p class="studio-kicker">RELATED WORK</p><h2 id="related-heading" class="studio-heading">Explore more.</h2></div>
                    <div class="studio-product-story__context">
                        @foreach ($relatedLinks as $relatedLink)
                            <article><h3><a href="{{ $relatedLink['url'] }}">{{ $relatedLink['title'] }} <span aria-hidden="true">↗</span></a></h3><p>{{ $relatedLink['description'] }}</p></article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($faqs !== [])
            <section class="studio-section"><div class="studio-split">
                <div><p class="studio-kicker">COMMON QUESTIONS</p><h2 class="studio-heading">Before we start.</h2></div>
                <div class="service-questions">
                    @foreach ($faqs as $faq)
                        <details>
                            <summary>{{ $faq[0] }}</summary>
                            <p>{{ $faq[1] }}</p>
                        </details>
                    @endforeach
                </div>
            </div></section>
        @endif

        <section class="ember-cta"><p>TALK THROUGH YOUR NEXT STEP</p><h2>You don’t need a brief<br>to start a conversation.</h2><a href="{{ route('contact', ['service' => $inquiryService]) }}#inquiry">DISCUSS YOUR PROJECT <span>↗</span></a></section>
    </div>
</x-layout>
