<?php get_header(); ?>
<main>
<section class="dak-page-hero">
    <div class="container dak-page-hero-grid">
        <div class="dak-page-hero-copy">
            <div class="eyebrow">Durban to Tel Aviv · Checked <?php echo esc_html( daktravel_israel_routes_checked() ); ?></div>
            <h1>Flights from Durban to Tel Aviv.</h1>
            <p class="lead">There are no nonstop flights, so you change planes at least once. From 11 December 2026 Ethiopian Airlines flies daily from Durban to Addis Ababa, our most-booked route to Tel Aviv. Otherwise you connect through Johannesburg.</p>
            <div class="dak-page-actions">
                <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Get a Durban–Tel Aviv Quote</a>
                <a class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( daktravel_whatsapp_url( 'Good day D.A.K Travel. Please quote flights from Durban to Tel Aviv.' ) ); ?>">WhatsApp Us</a>
            </div>
        </div>
        <?php echo wp_kses_post( daktravel_media_slot( 'daktravel_israel_image', 'Tel Aviv, Israel for Durban to Israel travel', 'Durban to Israel travel', 'https://images.unsplash.com/photo-1646226303063-1e5334284894?auto=format&fit=crop&fm=jpg&q=82&w=1800' ) ); ?>
    </div>
</section>

<section class="dak-intro-section" id="airlines" aria-labelledby="dur-airlines-heading">
    <div class="container">
        <div class="section-intro">
            <div class="eyebrow">Airlines from Durban</div>
            <h2 id="dur-airlines-heading">Durban–Tel Aviv flights by airline.</h2>
            <p class="lead">Only Ethiopian flies from King Shaka to an airport with onward flights to Tel Aviv. The note under the table lists the airlines you can reach through Johannesburg.</p>
        </div>
        <?php echo daktravel_israel_connections_table( array( 'origin' => 'DUR' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section section--ivory" id="ethiopian" aria-labelledby="dur-ethiopian-heading">
    <div class="container dak-route-feature">
        <div>
            <div class="eyebrow">The route we book most</div>
            <h2 id="dur-ethiopian-heading">Durban to Tel Aviv on Ethiopian.</h2>
            <p class="lead">From 11 December 2026 Ethiopian flies daily from Durban to Addis Ababa, where you change for Tel Aviv. You avoid a domestic flight and a change in Johannesburg.</p>
            <p>Most of our clients flying to Israel choose Ethiopian. Because we book it so often, we can tell you quickly which flights connect well for your dates and what the fare includes.</p>
            <p><a class="text-link" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Ask for an Ethiopian quote</a></p>
        </div>
        <?php echo daktravel_israel_ethiopian_facts_list(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section" aria-labelledby="dur-options-heading">
    <div class="container dak-narrow">
        <div class="eyebrow">Your options</div>
        <h2 id="dur-options-heading">Two ways to fly from Durban.</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row"><span class="num">01</span><strong>Through Addis Ababa</strong><p>Ethiopian from King Shaka, changing in Addis Ababa. One change only.</p></div>
            <div class="dak-feature-row"><span class="num">02</span><strong>Through Johannesburg</strong><p>A domestic flight to Johannesburg, then Ethiopian, Etihad or a European airline. Useful when the Durban flight doesn't suit your dates. We put every flight on one ticket so the airline is responsible if the first is late.</p></div>
        </div>
    </div>
</section>

<section class="dak-dark-band"><div class="container dak-narrow"><div class="eyebrow">Coming home</div><h2>The return to Durban, on the same ticket.</h2><p>We book the trip home from Tel Aviv with the outward flights. If you come back through Johannesburg, you clear passport control and customs there and check your bags in again, so we leave enough time for the connection.</p></div></section>

<section class="section" aria-labelledby="dur-israel-faq">
    <div class="container dak-narrow">
        <div class="eyebrow">Questions</div>
        <h2 id="dur-israel-faq">Durban to Tel Aviv flight questions</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row dak-feature-row--qa"><strong>Is there a flight from Durban to Israel without going through Johannesburg?</strong><p>Yes. From 11 December 2026 Ethiopian flies daily from Durban to Addis Ababa, with connections to Tel Aviv. There is no nonstop flight.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Should I book the Johannesburg flight separately to save money?</strong><p>Usually not. On one ticket the airline must rebook you if the domestic flight is late; on separate tickets a missed connection can mean buying a new international ticket.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>How long does it take from Durban to Tel Aviv?</strong><p>It depends on the day and the connection. We give you the total time for each option before you book.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can I come home to a different city?</strong><p>Yes. You can fly out from Durban and come home to Johannesburg or Cape Town, for example, where the fare allows it.</p></div>
        </div>
    </div>
</section>

<section class="dak-quiet-cta"><div class="container dak-quiet-cta-inner"><div><div class="eyebrow">More South Africa–Israel travel</div><h2>Comparing more routes?</h2><p>See <a href="<?php echo esc_url( home_url( '/south-africa-israel-flight-routes/' ) ); ?>">all South Africa–Israel routes and airlines</a>, <a href="<?php echo esc_url( home_url( '/flights-to-israel-from-johannesburg/' ) ); ?>">Johannesburg to Tel Aviv flights</a>, <a href="<?php echo esc_url( home_url( '/flights-from-israel-to-south-africa/' ) ); ?>">flights from Israel to South Africa</a>, or our <a href="<?php echo esc_url( home_url( '/israel-travel/' ) ); ?>">South Africa–Israel travel service</a>.</p></div><div class="dak-page-actions"><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Send Your Dates</a></div></div></section>
</main>
<?php get_footer(); ?>
