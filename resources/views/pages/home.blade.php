<x-layout
    title="Custom Software Development & Integrations | Project 407"
    description="Kevin Whelan builds custom web apps, native iOS and Android apps, and integrations for businesses in Massachusetts, New Hampshire, and beyond."
>
    <div class="ember-home">
        <x-project-hero>
            <p>Massachusetts · New Hampshire · Remote</p>
            <h1>Custom software.<br><em>Less busywork.</em></h1>
            <p>I’m Kevin Whelan. I build web apps, <a href="{{ route('services.native-mobile-apps') }}">native iOS and Android apps</a>, and integrations that take repeat data entry and follow-up off your team’s plate.</p>
        </x-project-hero>

        <x-project-starting-points heading="What can we build together?">
            Show me where work gets stuck. We’ll decide what’s worth building, and I’ll handle the development.
        </x-project-starting-points>

        <x-remi-walkthrough />

        <figure class="project-recommendation">
            <div><p class="studio-kicker">CORPORATE ENGINEERING EXPERIENCE</p><blockquote>“He contributed to platform initiatives that helped drive roughly a 20% reduction in OpEx, working across teams to improve how our services were built, deployed, and maintained.”</blockquote></div>
            <figcaption>MICHAEL MEYER III<span>Former Engineering Manager,<br>Trader Interactive</span></figcaption>
        </figure>

        <section class="studio-section studio-advisory home-support" aria-label="Focused technical help and leadership">
            <article>
                <p class="studio-kicker">HELP WITH YOUR AI-BUILT APP</p>
                <h2 id="ai-app-heading" class="studio-heading">Started an app with AI?</h2>
                <p class="studio-lead">Keep building it yourself and bring me in for guidance, a code review, a focused fix, or launch support. A session or a small piece of development can be the whole engagement.</p>
                <a class="studio-advisory__link" href="{{ route('services.ai-app-help') }}">GET HELP WITH YOUR AI-BUILT APP <span aria-hidden="true">↗</span></a>
            </article>
            <article>
                <p class="studio-kicker">ALSO AVAILABLE / FRACTIONAL CTO</p>
                <h2 class="studio-heading">A clearer direction for your team.</h2>
                <p class="studio-lead">Evaluate a vendor, review an application, or turn competing priorities into a plan your team can deliver. Start with one decision or bring me in for ongoing fractional CTO support.</p>
                <a class="studio-advisory__link" href="{{ route('services.fractional-cto') }}">EXPLORE FRACTIONAL CTO SUPPORT <span aria-hidden="true">↗</span></a>
            </article>
        </section>

        <section class="ember-founder ember-founder--compact">
            <div class="relative min-h-80">
                <img src="{{ asset('images/marketing/kevin-whelan-portrait-v2.webp') }}" class="absolute inset-0 size-full object-cover object-[center_35%]" alt="Kevin Whelan, founder of Project 407" width="1122" height="1402" loading="lazy" decoding="async">
            </div>
            <div class="ember-founder__story">
                <p>KEVIN WHELAN · FOUNDER &amp; ENGINEER</p>
                <h2>Work directly with the person building it.</h2>
                <p class="ember-founder__lead">From our first conversation through launch, I’ll help you decide what to build, show you working software along the way, and plan for what happens after launch.</p>
                <p class="ember-founder__note">Software should perform the work. I start by looking at what your current tools could handle automatically and where you still need a person to decide. <a href="{{ route('approach') }}">See how I work.</a></p>
                <a href="{{ route('about') }}">MEET KEVIN <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <x-project-start />
    </div>
</x-layout>
