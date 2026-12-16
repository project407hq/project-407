@php
    $serviceName = 'Native Mobile App Development';
@endphp

<x-layout
    title="Native Mobile App Development for iOS & Android | Project 407"
    description="Work directly with Kevin Whelan on a native iOS or Android app for customers or field teams. Explore offline access, integrations, launch planning, and pricing."
    inquiry-service="mobile"
    :service-name="$serviceName"
    :breadcrumbs="[['name' => 'Home', 'url' => route('home')], ['name' => 'Services', 'url' => route('services')], ['name' => $serviceName, 'url' => route('services.native-mobile-apps')]]"
>
    <div class="studio-page">
        <x-project-hero inquiry-service="mobile">
            <p>Native mobile app development</p>
            <h1>Native apps for<br><em>iOS &amp; Android.</em></h1>
            <p>I’m Kevin Whelan. I build mobile apps for the moments your customers or crews reach for their phones, from sharing a contact to signing off on a job.</p>

            <x-slot:visual>
                <a class="mobile-showcase" href="{{ route('products.remi') }}">
                    <div class="ember-hero__orbit">
                        <img src="{{ asset('images/work/remi/mobile.webp') }}" alt="Remi’s mobile contact list with sample meeting notes" width="390" height="844" fetchpriority="high">
                    </div>
                    <span>Explore Remi · Waitlist open <span aria-hidden="true">↗</span></span>
                </a>
            </x-slot:visual>
        </x-project-hero>

        <section class="studio-section">
            <div class="studio-split">
                <div>
                    <p class="studio-kicker">EXAMPLE / FIELD SERVICE</p>
                    <h2 class="studio-heading">Finish the paperwork on site.</h2>
                    <p class="service-examples__note">Imagine a technician finishing a job in a basement with no signal. Here’s how an app could save a second round of paperwork back at the office.</p>
                </div>
                <ol class="studio-list">
                    <li><span>01</span><strong>Capture the work</strong><p>Open the assigned job, take a photo, and collect the customer’s signature. The app already knows the address and work order.</p></li>
                    <li><span>02</span><strong>Save it offline</strong><p>The technician can see what’s saved on the phone and what’s still waiting to reach the office.</p></li>
                    <li><span>03</span><strong>Update the office</strong><p>When the connection returns, the app attaches the photos and signature to the existing job. The office can review it for billing without asking anyone to retype the details.</p></li>
                </ol>
            </div>
        </section>

        <section class="studio-section studio-section--dark">
            <div class="studio-split">
                <div>
                    <p class="studio-kicker">NATIVE APP OR MOBILE WEB?</p>
                    <h2 class="studio-heading">Who should install an app?</h2>
                </div>
                <div>
                    <p class="studio-lead">A crew using the same tool every day may benefit from offline storage, barcode scanning, and timely alerts. A customer who only needs to approve one quote may be better served by a link.</p>
                    <p class="studio-lead mt-6">In Remi, the person networking can keep private notes on their phone. The person they meet can open a shared card and save the contact without installing anything.</p>
                    <a class="studio-advisory__link" href="{{ route('products.remi') }}">SEE HOW REMI WORKS <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="studio-section">
            <div class="studio-split">
                <div>
                    <p class="studio-kicker">FROM IDEA TO RELEASE</p>
                    <h2 class="studio-heading">What goes into your first version?</h2>
                </div>
                <div class="studio-product-story__context">
                    <article><h3>Choose the first audience</h3><p>We look at the devices your users have, choose iOS, Android, or both, and pick one task to test with them first.</p></article>
                    <article><h3>Build and test on devices</h3><p>I design the screens, connect your existing systems, and test what happens when someone loses service, declines a permission, or switches phones.</p></article>
                    <article><h3>Plan distribution and upkeep</h3><p>We agree on store submission or internal distribution, who owns the accounts, and how to handle feedback and updates. Store review is independent. We identify developer fees, hosting, and support costs separately.</p></article>
                </div>
            </div>
        </section>

        <x-project-start inquiry-service="mobile" />
        <section class="ember-cta">
            <p>YOUR FIRST RELEASE</p>
            <h2>What should someone be able to do on their phone?</h2>
            <a href="{{ route('contact', ['service' => 'mobile']) }}#inquiry">DISCUSS YOUR MOBILE APP <span aria-hidden="true">↗</span></a>
        </section>
    </div>
</x-layout>
