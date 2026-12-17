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

        <section class="ember-founder ember-founder--compact">
            <div class="relative min-h-80">
                <img src="{{ asset('images/marketing/kevin-whelan-portrait-v2.webp') }}" class="absolute inset-0 size-full object-cover object-[center_35%]" alt="Kevin Whelan, founder of Project 407" width="1122" height="1402" loading="lazy" decoding="async">
            </div>
            <div class="ember-founder__story">
                <p>KEVIN WHELAN · FOUNDER &amp; ENGINEER</p>
                <h2>Work directly with the person building it.</h2>
                <p class="ember-founder__lead">I’m Kevin. When we sit down together, I’ll start with the tools you already pay for. If a change to your current setup would solve the problem, I’ll tell you. If we need to build something, I’ll write the code.</p>
                <p class="ember-founder__note">Software should perform the work. You stay in charge of the decisions. <a href="{{ route('approach') }}">See how I work.</a></p>
                <a href="{{ route('about') }}">MEET KEVIN <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <x-work-cost />
        <x-workflow-examples />

        <figure class="project-recommendation">
            <div><p class="studio-kicker">CORPORATE ENGINEERING EXPERIENCE</p><blockquote>“He contributed to platform initiatives that helped drive roughly a 20% reduction in OpEx, working across teams to improve how our services were built, deployed, and maintained.”</blockquote></div>
            <figcaption>MICHAEL MEYER III<span>Former Engineering Manager,<br>Trader Interactive</span></figcaption>
        </figure>

        <x-remi-walkthrough />

        <section class="project-steps studio-section studio-section--dark" aria-labelledby="process-heading">
            <p class="studio-kicker">THE PROCESS</p>
            <h2 id="process-heading" class="studio-heading">How we’ll work together.</h2>
            <ol class="studio-proof">
                <li><span>01</span><h3>Walk me through a day.</h3><p>Show me one job from first call to final invoice. We’ll decide where a change would help most.</p></li>
                <li><span>02</span><h3>Try it as I build it.</h3><p>Once we agree on scope and price, you’ll try working software with your team and tell me what needs adjusting.</p></li>
                <li><span>03</span><h3>Put it to work.</h3><p>We’ll test daily tasks and the things that can go wrong, then plan for access and support after launch.</p></li>
            </ol>
            <p class="project-steps__links">Already building? <a href="{{ route('services.ai-app-help') }}">Get help with an AI-built app</a> or <a href="{{ route('services.fractional-cto') }}">explore fractional CTO support</a>.</p>
        </section>

        <x-project-start />

        <section class="ember-cta project-close">
            <h2>You don’t need to have it all figured out.</h2>
            <div>Tell me what’s slowing you down or what you’d like to build. We’ll work out the next step together.</div>
            <a href="{{ route('contact') }}#inquiry">TALK TO KEVIN <span aria-hidden="true">↗</span></a>
        </section>
    </div>
</x-layout>
