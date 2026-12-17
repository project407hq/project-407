@props(['inquiryService' => null])

<section id="pricing" class="studio-section studio-section--muted project-start" aria-labelledby="project-start-heading">
    <div id="where-we-start" class="studio-split">
        <div>
            <p class="studio-kicker">PROJECT PRICING</p>
            <h2 id="project-start-heading" class="studio-heading">How project pricing works.</h2>
            <p class="service-examples__note">We’ll compare the cost of building with the time you could free up or the business you could win. Before you commit, you’ll have the scope, price, and payment schedule in writing.</p>
        </div>
        <div class="project-start__options">
            <article>
                <span>01 / FIXED PRICE</span>
                <h3>One defined project</h3>
                <p>We agree on the result, how we’ll test it and one price for the work.</p>
            </article>
            <article>
                <span>02 / PHASED BUILD</span>
                <h3>One release at a time</h3>
                <p>Each phase has its own scope and price. Try the first release before committing to the next.</p>
            </article>
            <article>
                <span>03 / PAID ASSESSMENT</span>
                <h3>Review existing software</h3>
                <p>If I need to inspect the code to quote the work, we agree on a fee first. You keep the written findings and recommendations.</p>
            </article>
            <p>Maintenance and fractional CTO support are priced separately.</p>
            <a class="studio-product__link" href="{{ request()->routeIs('contact') ? '#inquiry' : route('contact', $inquiryService ? ['service' => $inquiryService] : []).'#inquiry' }}">ASK ABOUT YOUR PROJECT <span aria-hidden="true">↗</span></a>
        </div>
    </div>
</section>
