<x-layout title="Custom Software Development & Integrations | Services | Project 407" description="Explore web apps, native mobile apps, integrations, and project pricing. Work directly with Kevin Whelan on a software project or a technical decision.">
    <div class="studio-page">
        <section class="studio-intro">
            <div class="studio-intro__line"><span>WEB · MOBILE · AUTOMATION</span><span>WORK DIRECTLY WITH KEVIN</span></div>
            <h1>What can I<br><em>build for you?</em></h1>
            <x-studio-art subject="services" />
            <div class="studio-intro__foot"><a href="#project-paths">FIND YOUR STARTING POINT ↓</a><p>From a customer portal to a native mobile app, I’ll help you choose what’s worth building and what your existing tools can already handle.</p></div>
        </section>

        <x-project-starting-points />

        <section class="studio-section studio-section--muted" aria-labelledby="ai-app-heading">
            <div class="studio-split">
                <div><p class="studio-kicker">ALREADY BUILDING WITH AI?</p><h2 id="ai-app-heading" class="studio-heading">Keep building.<br>Get help where you need it.</h2></div>
                <div><p class="studio-lead">Bring the app you’ve started and the problem you’re working through. I can help with a technical decision, a specific fix, code review, or getting ready to launch. A focused session or a small piece of work can be the whole engagement.</p><a class="studio-advisory__link" href="{{ route('services.ai-app-help') }}">GET HELP WITH YOUR AI-BUILT APP <span aria-hidden="true">↗</span></a></div>
            </div>
        </section>

        <x-project-start />

        <section id="technical-leadership" class="studio-section studio-advisory">
            <div class="studio-split">
                <div><p class="studio-kicker">ALSO AVAILABLE / TECHNICAL ADVISORY</p><h2 class="studio-heading">Know what to build next.<br>Give your team a clear direction.</h2></div>
                <div><p class="studio-lead">If you’re weighing a vendor proposal, unsure what your application needs, or trying to set priorities for an engineering team, I can help. My fractional CTO work connects those decisions to what your business needs to accomplish.</p><p class="service-examples__note">Start with one decision or agree on ongoing support. We decide what I’ll own, how we’ll work together, and the cost before we begin.</p><a class="studio-advisory__link" href="{{ route('services.fractional-cto') }}">EXPLORE FRACTIONAL CTO SUPPORT <span aria-hidden="true">↗</span></a></div>
            </div>
        </section>

        <section class="studio-section studio-section--dark">
            <div class="featured-build__body">
                <x-service-call />
                <div>
                    <p class="studio-kicker">BUILT BY PROJECT 407 / SAYDEE WEB APP</p>
                    <h2 class="studio-heading">From a voice note to a job.</h2>
                    <p class="studio-lead mt-6">A customer calls about a leak while you’re out on a job. Tell Saydee what you heard. Review the request, send a quote, and carry the details into the job when the customer accepts.</p>
                    <a class="studio-advisory__link" href="{{ route('products.saydee') }}#saydee-walkthrough">EXPLORE SAYDEE’S CRM PREVIEW <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="ember-cta"><p>AN APPLICATION, A FEATURE, OR A CONNECTION BETWEEN TOOLS</p><h2>Start with what<br>you want to improve.</h2><a href="{{ route('contact') }}#inquiry">DISCUSS YOUR PROJECT <span aria-hidden="true">↗</span></a></section>
    </div>
</x-layout>
