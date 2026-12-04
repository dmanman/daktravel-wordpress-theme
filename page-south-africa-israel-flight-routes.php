<?php get_header(); ?>
<main>
<section class="dak-page-hero">
    <div class="container dak-page-hero-grid">
        <div class="dak-page-hero-copy">
            <div class="eyebrow">Routes &amp; airlines · Checked <?php echo esc_html( daktravel_israel_routes_checked() ); ?></div>
            <h1>Flights between South Africa and Israel: routes and airlines.</h1>
            <p class="lead">There are no nonstop flights between South Africa and Israel, so every journey connects once on the way. Here are the airlines that connect Johannesburg, Cape Town and Durban with Tel Aviv, and the route we book most: Ethiopian Airlines through Addis Ababa.</p>
            <div class="dak-page-actions">
                <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Ask Us to Compare Your Dates</a>
                <a class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( daktravel_whatsapp_url( 'Good day D.A.K Travel. Please compare flights between South Africa and Israel for my dates.' ) ); ?>">WhatsApp Us</a>
            </div>
        </div>
        <?php echo wp_kses_post( daktravel_media_slot( 'daktravel_israel_image', 'South Africa to Israel flight route planning', 'South Africa–Israel route planning', 'https://upload.wikimedia.org/wikipedia/commons/2/2b/Azriely_Center.jpg' ) ); ?>
    </div>
</section>

<section class="dak-intro-section" id="airlines" aria-labelledby="airlines-heading">
    <div class="container">
        <div class="section-intro">
            <div class="eyebrow">Airlines and connections</div>
            <h2 id="airlines-heading">Which airlines fly between South Africa and Israel?</h2>
            <p class="lead">Each airline flies you to its home airport, where you change planes for Tel Aviv. The same airlines fly the return journey.</p>
        </div>
        <?php echo daktravel_israel_connections_table(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section section--ivory" id="ethiopian" aria-labelledby="ethiopian-heading">
    <div class="container dak-route-feature">
        <div>
            <div class="eyebrow">The route we book most</div>
            <h2 id="ethiopian-heading">Ethiopian Airlines via Addis Ababa.</h2>
            <p class="lead">Most of our South Africa–Israel clients fly Ethiopian. It flies from Johannesburg, Cape Town and Durban, and the change in Addis Ababa is one of the shortest ways to Tel Aviv.</p>
            <p>Because we book Ethiopian so often, we know its fares, baggage rules and timings well, and we can usually tell you quickly whether it suits your dates. When it doesn't, we compare the alternatives in the table above.</p>
            <p><a class="text-link" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Ask for an Ethiopian quote</a></p>
        </div>
        <?php echo daktravel_israel_ethiopian_facts_list(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section" aria-labelledby="choosing-heading">
    <div class="container dak-narrow">
        <div class="eyebrow">Choosing a flight</div>
        <h2 id="choosing-heading">What to compare besides the price.</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row"><span class="num">01</span><strong>Total journey time</strong><p>Two fares a few hundred rand apart can differ by many hours door to door. We give you the total time, not only the flying time.</p></div>
            <div class="dak-feature-row"><span class="num">02</span><strong>The connection</strong><p>Too short and a delay can cost you the second flight; too long and you sit in a transit lounge for half a day. We look for a sensible gap and check whether a long wait comes with a transit hotel.</p></div>
            <div class="dak-feature-row"><span class="num">03</span><strong>Baggage</strong><p>Allowances differ by airline and by fare. Families and travellers taking gifts or extra luggage often save more by choosing the right baggage allowance than by choosing the cheapest fare.</p></div>
            <div class="dak-feature-row"><span class="num">04</span><strong>Change and refund rules</strong><p>Cheap fares can be expensive to change. If your dates might move, we show you what a change would cost before you book.</p></div>
            <div class="dak-feature-row"><span class="num">05</span><strong>One ticket for the whole trip</strong><p>We book the whole journey, including any domestic flight in South Africa, on one ticket where we can. Then the airline is responsible for getting you there if one flight is late.</p></div>
        </div>
    </div>
</section>

<section class="dak-dark-band" aria-labelledby="busy-dates-heading">
    <div class="container dak-narrow">
        <div class="eyebrow">Busy dates</div>
        <h2 id="busy-dates-heading">Book early for the chagim and school holidays.</h2>
        <p>Flights between South Africa and Israel fill up first around Pesach, Rosh Hashanah to Sukkot, the December–January holidays and the July school holidays. For these dates we suggest booking two to four months ahead. Ben Gurion Airport closes for Yom Kippur, so no flights arrive or leave on that day.</p>
    </div>
</section>

<section class="section section--ivory" aria-labelledby="route-by-city">
    <div class="container">
        <div class="section-intro">
            <div class="eyebrow">Where are you starting?</div>
            <h2 id="route-by-city">Flight guides by city</h2>
        </div>
        <div class="service-grid">
            <article class="service-card"><div class="service-no">JOHANNESBURG</div><h3>Johannesburg to Tel Aviv</h3><p>The widest choice of airlines and times, and the gateway for most domestic connections.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-to-israel-from-johannesburg/' ) ); ?>">Johannesburg guide</a></article>
            <article class="service-card"><div class="service-no">CAPE TOWN</div><h3>Cape Town to Tel Aviv</h3><p>Fly straight from Cape Town to the connecting airport, or go through Johannesburg on one ticket.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-to-israel-from-cape-town/' ) ); ?>">Cape Town guide</a></article>
            <article class="service-card"><div class="service-no">DURBAN</div><h3>Durban to Tel Aviv</h3><p>Fewer airlines fly from Durban, so we often combine a domestic flight with the international one.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-to-israel-from-durban/' ) ); ?>">Durban guide</a></article>
            <article class="service-card"><div class="service-no">FROM ISRAEL</div><h3>Tel Aviv to South Africa</h3><p>For Israelis, olim visiting family and anyone booking from the Israeli side.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-from-israel-to-south-africa/' ) ); ?>">Israel to South Africa guide</a></article>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="before-you-fly-heading">
    <div class="container dak-narrow">
        <div class="eyebrow">Before you fly</div>
        <h2 id="before-you-fly-heading">A short checklist.</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row"><span class="num">01</span><strong>Passport</strong><p>Valid for at least six months after you return, with blank pages. Dual citizens should travel on the passport they booked with.</p></div>
            <div class="dak-feature-row"><span class="num">02</span><strong>Israel's ETA-IL</strong><p>Most visitors who don't need a visa must apply for an ETA-IL before they travel. See our <a href="<?php echo esc_url( home_url( '/israel-eta-il-entry-requirements/' ) ); ?>">ETA-IL guide</a>.</p></div>
            <div class="dak-feature-row"><span class="num">03</span><strong>South Africa's traveller declaration</strong><p>Travellers to and from South Africa complete a SARS traveller declaration. See our <a href="<?php echo esc_url( home_url( '/south-africa-traveller-declaration/' ) ); ?>">traveller declaration guide</a>.</p></div>
            <div class="dak-feature-row"><span class="num">04</span><strong>Kosher meals and assistance</strong><p>Tell us when you book. We request kosher meals (KSML), wheelchair help and seats together for families, and we recheck them before you fly.</p></div>
        </div>
    </div>
</section>

<section class="section section--ivory" aria-labelledby="route-planning-faq">
    <div class="container dak-narrow">
        <div class="eyebrow">Questions</div>
        <h2 id="route-planning-faq">South Africa–Israel flight questions</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row dak-feature-row--qa"><strong>Are there direct flights between South Africa and Israel?</strong><p>Not at the moment. El Al stopped flying Johannesburg–Tel Aviv in March 2024, so every route now connects once: in Addis Ababa, Abu Dhabi or a European city. If a nonstop service returns, we'll update this page.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>How long is the flight from Johannesburg to Tel Aviv?</strong><p>On Ethiopian, about 11 to 15 hours when the connection in Addis Ababa is on the same day. Through Abu Dhabi or Europe it is usually 18 to 24 hours.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Which airline is best?</strong><p>For most of our clients it's Ethiopian Airlines: short total journey, departures from all three main cities and fares that are usually competitive. Others may suit better for particular dates, a preferred cabin, or when you want to collect miles with a specific airline.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>What if my flight is cancelled or changed?</strong><p>Call or WhatsApp us. We already know your booking and can rebook you with the airline. Flights to Israel have been changed at short notice in recent years, so we also explain the change and refund rules before you buy.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can I fly into Tel Aviv and come home from somewhere else?</strong><p>Yes. We can book open-jaw trips, stopovers on the way (for example a few days in Europe) and returns to a different South African city.</p></div>
        </div>
    </div>
</section>

<section class="dak-quiet-cta">
    <div class="container dak-quiet-cta-inner">
        <div><div class="eyebrow">Send us your dates</div><h2>We'll compare the options for you.</h2><p>Tell us where you're starting, when you want to travel and what matters most: price, journey time or flexibility. See also our <a href="<?php echo esc_url( home_url( '/israel-travel/' ) ); ?>">South Africa–Israel travel service</a> and <a href="<?php echo esc_url( home_url( '/groups-delegations/' ) ); ?>">group travel to Israel</a>.</p></div>
        <div class="dak-page-actions"><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Send Your Dates</a></div>
    </div>
</section>
</main>
<?php get_footer(); ?>
