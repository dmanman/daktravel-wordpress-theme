<?php get_header(); ?>
<main>
<section class="dak-page-hero">
    <div class="container dak-page-hero-grid">
        <div class="dak-page-hero-copy">
            <div class="eyebrow">Cape Town to Tel Aviv · Checked <?php echo esc_html( daktravel_israel_routes_checked() ); ?></div>
            <h1>Flights from Cape Town to Tel Aviv.</h1>
            <p class="lead">There are no nonstop flights, so you change planes once. From Cape Town you can fly straight to Addis Ababa on Ethiopian Airlines, our most-booked route, or to Europe, without going through Johannesburg.</p>
            <div class="dak-page-actions">
                <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Get a Cape Town–Tel Aviv Quote</a>
                <a class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( daktravel_whatsapp_url( 'Good day D.A.K Travel. Please quote flights from Cape Town to Tel Aviv.' ) ); ?>">WhatsApp Us</a>
            </div>
        </div>
        <?php echo wp_kses_post( daktravel_media_slot( 'daktravel_israel_image', 'Tel Aviv, Israel for Cape Town to Israel travel', 'Cape Town to Israel travel', 'https://images.unsplash.com/photo-1646226303063-1e5334284894?auto=format&fit=crop&fm=jpg&q=82&w=1800' ) ); ?>
    </div>
</section>

<section class="dak-intro-section" id="airlines" aria-labelledby="cpt-airlines-heading">
    <div class="container">
        <div class="section-intro">
            <div class="eyebrow">Airlines from Cape Town</div>
            <h2 id="cpt-airlines-heading">Cape Town–Tel Aviv flights by airline.</h2>
            <p class="lead">These airlines fly from Cape Town International to their home airport, where you connect to Tel Aviv. The same airlines fly you home.</p>
        </div>
        <?php echo daktravel_israel_connections_table( array( 'origin' => 'CPT' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section section--ivory" id="ethiopian" aria-labelledby="cpt-ethiopian-heading">
    <div class="container dak-route-feature">
        <div>
            <div class="eyebrow">The route we book most</div>
            <h2 id="cpt-ethiopian-heading">Cape Town to Tel Aviv on Ethiopian.</h2>
            <p class="lead">Ethiopian flies twice a day from Cape Town to Addis Ababa, where you change for Tel Aviv. No domestic flight, and often one of the shortest journeys.</p>
            <p>Most of our Cape Town clients fly this way. Because we book it so often, we can tell you quickly which flights connect well for your dates and what the fare includes.</p>
            <p><a class="text-link" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Ask for an Ethiopian quote</a></p>
        </div>
        <?php echo daktravel_israel_ethiopian_facts_list(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section" aria-labelledby="cpt-options-heading">
    <div class="container dak-narrow">
        <div class="eyebrow">Your options</div>
        <h2 id="cpt-options-heading">Three ways to fly from Cape Town.</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row"><span class="num">01</span><strong>Through Addis Ababa</strong><p>Ethiopian from Cape Town, changing in Addis Ababa. Usually the quickest and the route most of our clients choose.</p></div>
            <div class="dak-feature-row"><span class="num">02</span><strong>Through Europe</strong><p>Lufthansa to Frankfurt, Edelweiss to Zurich, Air France to Paris, KLM to Amsterdam or British Airways to London. Longer, but useful for a stopover or for collecting miles. Some of these fly from Cape Town only in summer.</p></div>
            <div class="dak-feature-row"><span class="num">03</span><strong>Through Johannesburg</strong><p>A domestic flight to Johannesburg, then Ethiopian or Etihad. We put both flights on one ticket so the airline is responsible if the first is late.</p></div>
        </div>
    </div>
</section>

<section class="dak-dark-band"><div class="container dak-narrow"><div class="eyebrow">Coming home</div><h2>The return to Cape Town, on the same ticket.</h2><p>We book the trip home from Tel Aviv with the outward flights, so your return to Cape Town is planned and changed together. If you want to come home to a different city, we can arrange that too.</p></div></section>

<section class="section" aria-labelledby="cpt-israel-faq">
    <div class="container dak-narrow">
        <div class="eyebrow">Questions</div>
        <h2 id="cpt-israel-faq">Cape Town to Tel Aviv flight questions</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row dak-feature-row--qa"><strong>Do I have to fly through Johannesburg?</strong><p>No. Ethiopian, Lufthansa, Edelweiss, Air France, KLM and British Airways all fly from Cape Town to their own hub, where you connect to Tel Aviv.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>How long does it take from Cape Town to Tel Aviv?</strong><p>It depends on the day and the connection. Ethiopian through Addis Ababa is usually the quickest; we give you the total time for each option before you book.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Should I book the Johannesburg flight separately to save money?</strong><p>Usually not. On one ticket the airline must rebook you if the domestic flight is late; on separate tickets a missed connection can mean buying a new international ticket.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can I fly into Tel Aviv and come home to Johannesburg instead?</strong><p>Yes. Different departure and return cities are possible where the fare allows it.</p></div>
        </div>
    </div>
</section>

<section class="dak-quiet-cta"><div class="container dak-quiet-cta-inner"><div><div class="eyebrow">More South Africa–Israel travel</div><h2>Comparing more routes?</h2><p>See <a href="<?php echo esc_url( home_url( '/south-africa-israel-flight-routes/' ) ); ?>">all South Africa–Israel routes and airlines</a>, <a href="<?php echo esc_url( home_url( '/flights-to-israel-from-johannesburg/' ) ); ?>">Johannesburg to Tel Aviv flights</a>, <a href="<?php echo esc_url( home_url( '/flights-from-israel-to-south-africa/' ) ); ?>">flights from Israel to South Africa</a>, or our <a href="<?php echo esc_url( home_url( '/israel-travel/' ) ); ?>">South Africa–Israel travel service</a>.</p></div><div class="dak-page-actions"><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Send Your Dates</a></div></div></section>
</main>
<?php get_footer(); ?>
