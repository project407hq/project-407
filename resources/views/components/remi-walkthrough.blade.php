<section id="remi-walkthrough" class="studio-products featured-build" aria-labelledby="remi-walkthrough-heading">
    <header class="studio-products__intro">
        <div>
            <p class="studio-kicker">BUILT BY PROJECT 407 / REMI</p>
            <h2 id="remi-walkthrough-heading">From a handshake to a referral.</h2>
            <span class="studio-product__status">Available on iPhone and Android</span>
        </div>
        <p>You met a plumber at breakfast last month. Now a client needs one, and you can’t remember the name. That’s why I built Remi.</p>
    </header>
    <div class="featured-build__body">
        <x-breakfast-introduction />
        <div class="featured-build__summary">
            <h3>Share your card in seconds</h3>
            <p>A QR code or link lets someone save your details without an app or account.</p>
            <h3>Find someone by what you remember</h3>
            <p>Save a private note. Later, ask Remi, “Who was the plumber I met at breakfast?”</p>
            <h3>Make an introduction with permission</h3>
            <p>Remi asks both people before sharing contact details. Your notes stay private.</p>
            <x-remi-store-badges class="mt-6" />
        </div>
    </div>
    <div class="featured-build__actions">
        <a href="{{ route('contact') }}#inquiry">DISCUSS YOUR PROJECT <span aria-hidden="true">↗</span></a>
        <a href="{{ route('products.remi') }}#the-build">SEE HOW I BUILT REMI <span aria-hidden="true">↗</span></a>
    </div>
    <div class="featured-build__other">
        <p>More products I’m building</p>
        <nav aria-label="More product builds">
            <a href="{{ route('products.saydee') }}">Saydee · Available on web · CRM in development ↗</a>
            <a href="{{ route('products.daysie') }}">Daysie · In development ↗</a>
            <a href="{{ route('products.maeve') }}">Maeve · Early access ↗</a>
            <a href="{{ route('products.index') }}">All products ↗</a>
        </nav>
    </div>
</section>
