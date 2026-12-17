<section id="products" class="studio-products" aria-labelledby="products-heading">
    <h2 class="sr-only" id="products-heading">Explore the products</h2>
    <div class="studio-products__grid">
        <article class="studio-product">
            <x-product-cover product="saydee" />
            <div class="studio-product__meta"><span>01 / CUSTOMER RELATIONSHIPS</span><span class="studio-product__status">CRM in development</span></div>
            <h3>Saydee</h3>
            <p>The new way of doing CRM. Keep track of what a customer asked for, what each of you promised, and whose turn it is to follow up.</p>
            <p class="studio-product__craft">People · Conversations · Commitments</p>
            <a class="studio-product__link" href="{{ route('products.saydee') }}">EXPLORE SAYDEE <span aria-hidden="true">↗</span></a>
        </article>

        <article class="studio-product">
            <x-product-cover product="daysie" />
            <div class="studio-product__meta"><span>02 / EMAIL &amp; CALENDAR</span><span class="studio-product__status">In development</span></div>
            <h3>Daysie</h3>
            <p>A client asks when you’re free. Daysie checks your calendars and drafts a reply from the right account, keeping your personal plans private.</p>
            <p class="studio-product__craft">Email · Calendar · Meeting coordination</p>
            <a class="studio-product__link" href="{{ route('products.daysie') }}">EXPLORE DAYSIE <span aria-hidden="true">↗</span></a>
        </article>

        <article class="studio-product">
            <x-product-cover product="maeve" />
            <div class="studio-product__meta"><span>03 / INVOICE FOLLOW-UP</span><span class="studio-product__status">Early access</span></div>
            <h3>Maeve</h3>
            <p>Start with an overdue invoice, review a prepared reminder, and keep replies, payment promises, and recorded payments together.</p>
            <p class="studio-product__craft">Invoice reminders · Customer replies · Payment updates</p>
            <a class="studio-product__link" href="{{ route('products.maeve') }}">EXPLORE MAEVE <span aria-hidden="true">↗</span></a>
        </article>

        <article class="studio-product">
            <x-product-cover product="remi" />
            <div class="studio-product__meta"><span>04 / PEOPLE &amp; CONNECTIONS</span><span class="studio-product__status">Waitlist open</span></div>
            <h3>Remi</h3>
            <p>Meet someone once. Find them when it matters. Keep a current card, private memories, and a path to introductions that both people approve.</p>
            <p class="studio-product__craft">Shared cards · Private memories · Thoughtful introductions</p>
            <a class="studio-product__link" href="{{ route('products.remi') }}">EXPLORE REMI <span aria-hidden="true">↗</span></a>
        </article>
    </div>

    <div class="studio-products__foot"><p>Have a workflow that needs this kind of thinking?</p><a href="{{ route('contact') }}#inquiry">DISCUSS YOUR PROJECT <span aria-hidden="true">↗</span></a></div>
</section>
