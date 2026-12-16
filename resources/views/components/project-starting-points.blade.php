@props(['heading' => 'What would you like to change?'])

<section id="project-paths" class="ember-capabilities project-paths" aria-labelledby="project-paths-heading">
    <div>
        <p>PROJECT 407 SERVICES</p>
        <h2 id="project-paths-heading">{{ $heading }}</h2>
        @if ($slot->isNotEmpty())
            <p class="ember-capabilities__intro">{{ $slot }}</p>
        @endif
    </div>
    <ol>
        <li>
            <span>01</span>
            <strong><a href="{{ route('services.custom-software') }}#build-an-application">Custom web applications</a></strong>
            <p>Give customers a place to approve quotes, check progress, or request service without calling your office.</p>
        </li>
        <li>
            <span>02</span>
            <strong><a href="{{ route('services.native-mobile-apps') }}">Native mobile apps</a></strong>
            <p>Give crews an iOS or Android app to capture photos and signatures on site, even when the signal drops.</p>
        </li>
        <li>
            <span>03</span>
            <strong><a href="{{ route('services.automation-integrations') }}">Automation &amp; integrations</a></strong>
            <p>Turn a website inquiry into a customer record and a follow-up task in the tools your team already uses.</p>
        </li>
        <li>
            <span>04</span>
            <strong><a href="{{ route('services.custom-software') }}#improve-existing-software">Improve existing software</a></strong>
            <p>Fix a recurring issue, add a missing feature, or get a stalled project ready for customers.</p>
        </li>
    </ol>
</section>
