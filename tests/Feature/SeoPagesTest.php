<?php

use Illuminate\Testing\TestResponse;

it('renders every indexable marketing page with canonical metadata', function (string $routeName, string $titlePhrase) {
    /** @var TestResponse $response */
    $response = $this->get(route($routeName));

    $response
        ->assertOk()
        ->assertSeeText($titlePhrase)
        ->assertSee('rel="canonical"', false)
        ->assertSee('application/ld+json', false);
})->with([
    ['home', 'Custom Software Development & Integrations'],
    ['services', 'Custom Software Development & Integrations | Services'],
    ['services.fractional-cto', 'Fractional CTO & Engineering Leadership'],
    ['services.custom-software', 'Custom Software & Web Application Development'],
    ['services.native-mobile-apps', 'Native Mobile App Development'],
    ['services.ai-app-help', 'Help With AI-Built Apps & Vibe Coding'],
    ['services.automation-integrations', 'Business Automation & Software Integrations'],
    ['approach', 'AI & Human Engineering Judgment'],
    ['products.index', 'Products Built by Project 407'],
    ['products.saydee', 'Saydee — The New Way of Doing CRM'],
    ['products.daysie', 'Daysie: Email & Calendar Coordination'],
    ['products.maeve', 'Maeve: Invoice Reminders & Follow-Up'],
    ['products.remi', 'Remi: Contact Cards, Notes & Introductions'],
    ['about', 'Kevin Whelan, Engineer & Technology Leader'],
    ['contact', 'Contact Kevin Whelan | Software Projects'],
]);

it('lists the service landing pages in the sitemap', function () {
    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(route('services.fractional-cto'))
        ->assertSee(route('approach'))
        ->assertSee(route('products.index'))
        ->assertSee(route('products.saydee'))
        ->assertSee(route('products.daysie'))
        ->assertSee(route('products.maeve'))
        ->assertSee(route('products.remi'))
        ->assertDontSee(route('work.407-haul-away'))
        ->assertDontSee(route('services.business-websites'))
        ->assertSee(route('services.native-mobile-apps'))
        ->assertSee(route('services.custom-software'))
        ->assertSee(route('services.ai-app-help'))
        ->assertSee(route('services.automation-integrations'));
});

it('keeps the privacy policy out of search indexes', function () {
    $this->get(route('privacy'))
        ->assertOk()
        ->assertSee('noindex, nofollow');
});

it('redirects retired portfolio and website pages to the current positioning', function (string $source, string $destination) {
    $this->get(route($source))->assertStatus(301)->assertRedirectToRoute($destination);
})->with([
    ['work.index', 'approach'],
    ['work.407-haul-away', 'approach'],
    ['services.business-websites', 'services.custom-software'],
]);

it('keeps software projects and advisory available without retired client work or employer affiliation', function (string $routeName) {
    $this->get(route($routeName))
        ->assertSuccessful()
        ->assertSee('Custom software', false)
        ->assertSee('fractional', false)
        ->assertDontSee('407 Haul Away')
        ->assertDontSee('MAGCOM');
})->with(['home', 'services', 'approach', 'about', 'contact']);

it('connects visitors to independently built products with honest availability', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeText('BUILT BY PROJECT 407')
        ->assertSeeText('Available')
        ->assertSeeText('In development')
        ->assertSeeText('Early access')
        ->assertSee(route('products.saydee'))
        ->assertSee(route('products.daysie'))
        ->assertSee(route('products.maeve'))
        ->assertSee(route('products.remi'))
        ->assertSee(route('contact'))
        ->assertDontSee('class="featured-build__steps"', false)
        ->assertDontSee('https://getsaydee.com');

    $this->get(route('products.daysie'))
        ->assertOk()
        ->assertSeeText('Google and Outlook')
        ->assertSeeText('review a prepared response before it goes out')
        ->assertSeeText('Lunch with Sam');

    $this->get(route('products.maeve'))
        ->assertOk()
        ->assertSeeText('Access is by invitation')
        ->assertSee('https://letmaeve.com');

    $this->get(route('products.remi'))
        ->assertOk()
        ->assertSeeText('Download Remi for iPhone or Android.')
        ->assertSeeText('Add to contacts')
        ->assertSeeText('without creating an account or installing the app')
        ->assertSeeText('Jack Johnson')
        ->assertSeeText('Contact saved');

    $this->get(route('products.saydee'))
        ->assertOk()
        ->assertSee('class="featured-build__steps"', false)
        ->assertSeeText('They asked for Friday. You promised to check tomorrow.')
        ->assertSeeText('The CRM features above are still in development.')
        ->assertSeeText('The current web app is available for requests, quotes, and jobs.')
        ->assertSeeTextInOrder(['CRM preview', 'Morgan asked for', 'Requested date', 'Friday', 'Your promise', 'Check tomorrow'])
        ->assertDontSeeText('Leaking kitchen faucet')
        ->assertDontSeeText('I built Saydee for service businesses')
        ->assertSeeText('Demo AI, email, and accounting actions are simulated or disabled.')
        ->assertSee('https://getsaydee.com');
});

it('links directly to both Remi stores wherever the app is featured', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSeeText('Available on iPhone and Android')
        ->assertSeeInOrder([
            'href="https://apps.apple.com/us/app/id6844016184"',
            'images/marketing/app-store.svg',
            'alt="Download Remi for iPhone on the App Store"',
            'href="https://play.google.com/store/apps/details?id=com.project407.remi"',
            'images/marketing/google-play.png',
            'alt="Get Remi for Android on Google Play"',
        ], false)
        ->assertDontSee('Waitlist')
        ->assertDontSee('waitlist');
})->with(['home', 'products.index', 'products.remi']);

it('connects the project entry points to their existing service sections', function () {
    foreach (['home', 'services'] as $routeName) {
        $this->get(route($routeName))
            ->assertOk()
            ->assertSee(route('services.custom-software').'#build-an-application', false)
            ->assertSee(route('services.custom-software').'#improve-existing-software', false)
            ->assertSee(route('services.automation-integrations'), false)
            ->assertSee(route('contact').'#inquiry', false);
    }

    $this->get(route('services.custom-software'))
        ->assertOk()
        ->assertSee('id="build-an-application"', false)
        ->assertSee('id="improve-existing-software"', false);

    $this->get(route('products.saydee'))
        ->assertOk()
        ->assertSee('id="saydee-walkthrough"', false);
});

it('shares an existing branded preview for each service and the home page', function (string $routeName) {
    $filename = 'images/marketing/share-'.str($routeName)->after('services.').'.png';

    $this->get(route($routeName))
        ->assertSuccessful()
        ->assertSee('property="og:image" content="'.asset($filename).'"', false)
        ->assertSee('name="twitter:image" content="'.asset($filename).'"', false);

    expect(getimagesize(public_path($filename)))->toMatchArray([1200, 630]);
})->with(['home', 'services', 'services.native-mobile-apps', 'services.custom-software',
    'services.fractional-cto', 'services.ai-app-help', 'services.automation-integrations']);

it('introduces Kevin early and distinguishes costs, examples and engineering experience', function () {
    $this->get(route('home'))->assertSuccessful()->assertSeeTextInOrder([
        'What can we build together?', 'Work directly with the person building it.',
        'What is busywork costing your business?', '$21,875', '625 hours', 'EXAMPLE · A HOME SERVICE BUSINESS',
        'CORPORATE ENGINEERING EXPERIENCE', 'From a handshake to a referral.',
        'How we’ll work together.', 'How project pricing works.', 'You don’t need to have it all figured out.',
    ]);
});

it('serves crawler guidance through Laravel without a static file overriding it', function () {
    expect(is_file(public_path('robots.txt')))->toBeFalse();

    $this->app->instance('env', 'production');

    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
        ->assertSee("User-agent: *\nDisallow:\n", false)
        ->assertSee('Sitemap: '.route('sitemap'), false);
});

it('blocks crawling and indexing outside production', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /', false);
    $this->get(route('home'))->assertOk()->assertSee('noindex, nofollow');
});

it('allows production marketing pages to be indexed with a clean canonical URL', function (string $routeName) {
    $this->app->instance('env', 'production');

    $this->get(route($routeName).'?utm_source=linkedin')
        ->assertOk()
        ->assertSee('index, follow')
        ->assertSee('href="'.route($routeName).'"', false)
        ->assertDontSee('utm_source');
})->with(['services.fractional-cto', 'services.ai-app-help', 'services.native-mobile-apps']);

it('describes service pages with connected service and breadcrumb structured data', function (string $routeName, string $serviceName) {
    $response = $this->get(route($routeName))->assertOk();

    preg_match('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $response->getContent(), $matches);
    $data = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
    $nodes = collect($data['@graph'])->keyBy('@type');

    expect($nodes['Service']['name'])->toBe($serviceName)
        ->and($nodes['Service']['url'])->toBe(route($routeName))
        ->and($nodes['Service']['provider']['@id'])->toBe($nodes['Organization']['@id'])
        ->and($nodes['Organization']['sameAs'])->toContain('https://www.linkedin.com/company/project407/')
        ->and($nodes['WebPage']['mainEntity']['@id'])->toBe($nodes['Service']['@id'])
        ->and($nodes['WebPage']['breadcrumb']['@id'])->toBe($nodes['BreadcrumbList']['@id'])
        ->and($nodes['BreadcrumbList']['itemListElement'])->toHaveCount(3)
        ->and($nodes['BreadcrumbList']['itemListElement'][2]['item'])->toBe(route($routeName));
})->with([
    ['services.custom-software', 'Custom Software & Web Application Development'],
    ['services.native-mobile-apps', 'Native Mobile App Development'],
    ['services.ai-app-help', 'Help With AI-Built Apps & Vibe Coding'],
    ['services.fractional-cto', 'Fractional CTO & Engineering Leadership'],
    ['services.automation-integrations', 'Business Automation & Software Integrations'],
]);

it('links to AI app help from relevant page content', function (string $routeName) {
    $response = $this->get(route($routeName))->assertSuccessful();

    preg_match('/<main\b[^>]*>(.*?)<\/main>/s', $response->getContent(), $matches);

    expect($matches[1])->toContain('href="'.route('services.ai-app-help').'"');
})->with([
    'home',
    'services',
    'services.custom-software',
    'approach',
    'products.saydee',
    'products.daysie',
    'products.maeve',
    'products.remi',
]);

it('keeps service-specific inquiry links and a clean contact canonical', function (string $routeName, string $service) {
    $serviceResponse = $this->get(route($routeName))
        ->assertOk()
        ->assertSee(route('contact', ['service' => $service]).'#inquiry', false);

    preg_match_all('/href="'.preg_quote(route('contact'), '/').'([^"]*)"/', $serviceResponse->getContent(), $contactLinks);

    foreach ($contactLinks[1] as $suffix) {
        expect($suffix)->toContain('service='.$service);
    }

    $response = $this->get(route('contact', ['service' => $service]));
    preg_match('/<link\s+rel="canonical"\s+href="([^"]+)"/s', $response->getContent(), $matches);

    expect($matches[1])->toBe(route('contact'));
})->with([
    ['services.custom-software', 'software'],
    ['services.native-mobile-apps', 'mobile'],
    ['services.ai-app-help', 'support'],
    ['services.automation-integrations', 'support'],
    ['services.fractional-cto', 'advisory'],
]);

it('features the studio on the homepage and an offline sign-off on the native app page', function () {
    $home = $this->get(route('home'))->assertOk();
    preg_match('/<section class="ember-hero">(.*?)<\/section>/s', $home->getContent(), $hero);

    expect($hero[1])->toContain('>407</span>')
        ->not->toContain(route('products.remi'))
        ->not->toContain('data-product-scene');

    $this->get(route('services.native-mobile-apps'))
        ->assertOk()
        ->assertSee('data-page-scene="field-signoff"', false)
        ->assertSeeText('Saved offline')
        ->assertSeeText('Synced to office')
        ->assertSee(route('products.remi'));
});

it('shows Remi as the featured example after the homepage services', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder([
            'What can we build together?',
            'Show me where work gets stuck. We’ll decide what’s worth building, and I’ll handle the development.',
            'data-page-scene="breakfast"',
            'Met at breakfast',
            route('products.remi').'#the-build',
            route('products.saydee'),
        ], false)
        ->assertDontSee('data-product-scene="saydee"', false);
});

it('reserves each product animation for its own page', function (string $product, string $example) {
    $page = $this->get(route('products.'.$product))
        ->assertOk()
        ->assertSee('data-product-scene="'.$product.'"', false)
        ->assertSee('aria-label="Replay the '.ucfirst($product).' animation"', false)
        ->assertDontSeeText('SAMPLE DATA')
        ->assertDontSeeText('PUBLIC CARD ON DESKTOP')
        ->assertDontSeeText('DESKTOP WEB PREVIEW');

    expect(substr_count($page->getContent(), 'data-product-scene='))->toBe(1);

    $gallery = $this->get(route('products.index'))
        ->assertOk()
        ->assertSee('data-cover="'.$product.'"', false)
        ->assertSee(route('products.'.$product).'#'.$product.'-demo', false)
        ->assertSee('aria-label="Watch the '.ucfirst($product).' animation"', false);

    $gallery->assertSeeText($example)
        ->assertDontSee('images/marketing/cover-', false)
        ->assertDontSee('data-product-scene=', false);
})->with([
    ['remi', 'Plumber I met at breakfast'],
    ['maeve', 'Reminder for review'],
    ['saydee', 'They asked for Friday.'],
    ['daysie', 'Free on both calendars'],
]);

it('uses dedicated artwork outside the product detail pages', function (string $routeName, string $artwork) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertDontSee('data-product-scene=', false)
        ->assertSee($artwork, false);
})->with([
    ['home', 'data-page-scene="breakfast"'],
    ['services', 'data-page-scene="service-call"'],
    ['services.native-mobile-apps', 'data-page-scene="field-signoff"'],
    ['services.custom-software', 'data-art="custom-software"'],
    ['services.ai-app-help', 'data-art="ai-app-help"'],
    ['services.automation-integrations', 'data-art="automation-integrations"'],
    ['services.fractional-cto', 'data-art="fractional-cto"'],
    ['products.index', 'data-art="products"'],
    ['approach', 'data-art="approach"'],
    ['about', 'data-art="about"'],
    ['contact', 'data-art="contact"'],
    ['privacy', 'data-art="privacy"'],
]);

it('keeps the homepage sales proof and service discovery links', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Custom Software Development &amp; Integrations', false)
        ->assertSeeText('MICHAEL MEYER III')
        ->assertSeeText('roughly a 20% reduction in OpEx')
        ->assertSeeText('BUILT BY PROJECT 407')
        ->assertSeeText('Software should perform the work')
        ->assertSee(route('services.native-mobile-apps'))
        ->assertSee(route('services.custom-software'))
        ->assertSee(route('services.automation-integrations'))
        ->assertSee(route('services.ai-app-help'))
        ->assertSee(route('services.fractional-cto'))
        ->assertSee(route('approach'))
        ->assertSee(route('about'));
});

it('explains pricing before an inquiry without requiring a budget', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSee('href="#pricing"', false)
        ->assertSee('id="pricing"', false)
        ->assertSeeText('FIXED PRICE')
        ->assertSeeText('PHASED BUILD')
        ->assertSeeText('PAID ASSESSMENT')
        ->assertSeeText('payment schedule in writing')
        ->assertDontSee('name="budget"', false);
})->with(['home', 'services', 'services.native-mobile-apps', 'contact']);

it('links to the native app service from the main content', function (string $routeName) {
    $response = $this->get(route($routeName))->assertOk();
    preg_match('/<main\b[^>]*>(.*?)<\/main>/s', $response->getContent(), $matches);

    expect($matches[1])->toContain('href="'.route('services.native-mobile-apps').'"');
})->with(['home', 'services', 'services.custom-software', 'products.remi']);
