@props(['inquiryService' => null])

<section id="pricing" class="studio-section studio-section--muted project-start" aria-labelledby="project-start-heading">
    <div id="where-we-start" class="studio-split">
        <div>
            <p class="studio-kicker">PROJECT PRICING</p>
            <h2 id="project-start-heading" class="studio-heading">How much will it cost?</h2>
            <p class="service-examples__note">A booking form that updates your calendar is a smaller project than an app that works offline across iOS and Android. I’ll help you decide what’s worth paying for in the first release.</p>
            <p class="service-examples__note">Before you commit, you’ll have the scope, price, and payment schedule in writing.</p>
        </div>
        <div class="project-start__options">
            <article>
                <span>01 / FIXED PRICE</span>
                <h3>One clearly defined project</h3>
                <p>When the work is clear, I quote a fixed price. We agree on what I’ll deliver and how we’ll check that it works.</p>
            </article>
            <article>
                <span>02 / PHASED BUILD</span>
                <h3>A larger app, one release at a time</h3>
                <p>We agree on the scope and price of each phase before it starts. You can put the first version to work before committing to more.</p>
            </article>
            <article>
                <span>03 / PAID ASSESSMENT</span>
                <h3>When the cost depends on existing software</h3>
                <p>If I need to review code or systems to estimate the build, we agree on the assessment fee first. You get written findings and a recommendation you can use independently.</p>
            </article>
            <p>Ongoing development, maintenance, and fractional CTO support have a separately agreed scope and fee.</p>
            <a class="studio-product__link" href="{{ request()->routeIs('contact') ? '#inquiry' : route('contact', $inquiryService ? ['service' => $inquiryService] : []).'#inquiry' }}">ASK ABOUT YOUR PROJECT <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>
