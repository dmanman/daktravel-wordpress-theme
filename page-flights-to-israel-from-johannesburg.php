<?php
$route_slideshow_css_path = get_template_directory() . '/assets/css/route-slideshow.css';
wp_enqueue_style(
    'daktravel-route-slideshow',
    get_template_directory_uri() . '/assets/css/route-slideshow.css',
    array( 'daktravel-multilingual' ),
    file_exists( $route_slideshow_css_path ) ? (string) filemtime( $route_slideshow_css_path ) : wp_get_theme()->get( 'Version' )
);

/* Keep this Johannesburg-specific slideshow visually distinct from the main Israel Travel page. */
$israel_hero_images = array(
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/c/c6/Haifa%27s_Bahai_garden%2C_view_from_above.jpg',
        'alt'    => 'View over the Bahai Gardens and Haifa on Israel Mediterranean coast',
        'credit' => 'Haifa Bahá’í Gardens · Yuval Y / CC BY 2.5',
    ),
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/c/c0/Caesarea_Maritima_from_air.jpg',
        'alt'    => 'Aerial view of Caesarea Maritima and the Mediterranean coastline in Israel',
        'credit' => 'Caesarea Maritima aerial · Eldar Eldadi / CC BY-SA 4.0',
    ),
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/3/3e/The_Western_Wall%2C_Jerusalem.jpg',
        'alt'    => 'The Western Wall and prayer plaza in Jerusalem',
        'credit' => 'Western Wall, Jerusalem · Danielrosehill / CC BY 4.0',
    ),
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/c/c3/Israel-2013-Aerial_10-Negev.jpg',
        'alt'    => 'Aerial view of the Negev Desert in southern Israel',
        'credit' => 'Negev aerial · Andrew Shiva / CC BY-SA 4.0',
    ),
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/7/70/View_of_Acre_Harbor.jpg',
        'alt'    => 'View of Acre harbour and old city in northern Israel',
        'credit' => 'Acre Harbor · CallMeBarcode / CC BY-SA 4.0',
    ),
);

get_header();
?>
<main>
<section class="dak-page-hero">
    <div class="container dak-page-hero-grid">
        <div class="dak-page-hero-copy">
            <div class="eyebrow">Johannesburg to Tel Aviv · Checked <?php echo esc_html( daktravel_israel_routes_checked() ); ?></div>
            <h1>Flights from Johannesburg to Tel Aviv.</h1>
            <p class="lead">There are no nonstop flights, so you change planes once. Our most-booked route is Ethiopian Airlines through Addis Ababa; Etihad and the European airlines are the main alternatives. Below are the options, the journey times and what we check before you book.</p>
            <div class="dak-page-actions">
                <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Get a Johannesburg–Tel Aviv Quote</a>
                <a class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( daktravel_whatsapp_url( 'Good day D.A.K Travel. Please quote flights from Johannesburg to Tel Aviv.' ) ); ?>">WhatsApp Us</a>
            </div>
        </div>
        <figure class="dak-media-slot has-image dak-route-slideshow-frame">
            <div class="dak-route-slideshow dak-route-slideshow--<?php echo esc_attr( count( $israel_hero_images ) ); ?>" aria-hidden="true">
                <?php foreach ( $israel_hero_images as $index => $image ) : ?>
                    <span class="dak-route-slide dak-route-slide--<?php echo esc_attr( $index + 1 ); ?>">
                        <img
                            class="dak-media-image"
                            src="<?php echo esc_url( $image['url'] ); ?>"
                            alt="<?php echo esc_attr( $image['alt'] ); ?>"
                            <?php echo 0 === $index ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'; ?>
                            decoding="async"
                        >
                        <?php if ( ! empty( $image['credit'] ) ) : ?>
                            <span class="dak-route-slide-credit"><?php echo esc_html( $image['credit'] ); ?></span>
                        <?php endif; ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </figure>
    </div>
</section>

<section class="dak-intro-section" id="airlines" aria-labelledby="jnb-airlines-heading">
    <div class="container">
        <div class="section-intro">
            <div class="eyebrow">Airlines from Johannesburg</div>
            <h2 id="jnb-airlines-heading">Johannesburg–Tel Aviv flights by airline.</h2>
            <p class="lead">All of these fly from O.R. Tambo to their home airport, where you connect to Tel Aviv. The same airlines fly you home.</p>
        </div>
        <?php echo daktravel_israel_connections_table( array( 'origin' => 'JNB' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section section--ivory" id="ethiopian" aria-labelledby="jnb-ethiopian-heading">
    <div class="container dak-route-feature">
        <div>
            <div class="eyebrow">The route we book most</div>
            <h2 id="jnb-ethiopian-heading">Johannesburg to Tel Aviv on Ethiopian.</h2>
            <p class="lead">Most of our clients flying from Johannesburg to Israel choose Ethiopian Airlines. You fly to Addis Ababa, change planes and continue to Tel Aviv, usually on the same day.</p>
            <p>It is often the quickest connection and the fares are usually competitive. Because we book it so often, we can tell you quickly which flights connect well for your dates and what the fare includes.</p>
            <p><a class="text-link" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Ask for an Ethiopian quote</a></p>
        </div>
        <?php echo daktravel_israel_ethiopian_facts_list(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section" aria-labelledby="jnb-check-heading">
    <div class="container dak-narrow">
        <div class="eyebrow">What we check</div>
        <h2 id="jnb-check-heading">Before we book your Johannesburg–Tel Aviv ticket.</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row"><span class="num">01</span><strong>Total time, door to door</strong><p>We compare the whole journey, including the wait at the connecting airport, not only the flying time.</p></div>
            <div class="dak-feature-row"><span class="num">02</span><strong>A safe connection</strong><p>We avoid connections that are too tight to survive a small delay, and tell you if a long wait comes with a transit hotel.</p></div>
            <div class="dak-feature-row"><span class="num">03</span><strong>Baggage and fare rules</strong><p>We tell you how many bags are included and what it costs to change your dates, so the cheapest fare doesn't turn out expensive.</p></div>
            <div class="dak-feature-row"><span class="num">04</span><strong>Getting home</strong><p>The return from Tel Aviv is booked on the same ticket, including any onward flight to another South African city.</p></div>
        </div>
    </div>
</section>

<section class="section section--ivory">
    <div class="container">
        <div class="section-intro"><div class="eyebrow">Other departure cities</div><h2>Not starting in Johannesburg?</h2></div>
        <div class="service-grid">
            <article class="service-card"><div class="service-no">CAPE TOWN</div><h3>Cape Town to Tel Aviv</h3><p>Fly from Cape Town straight to the connecting airport, or through Johannesburg on one ticket.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-to-israel-from-cape-town/' ) ); ?>">Cape Town guide</a></article>
            <article class="service-card"><div class="service-no">DURBAN</div><h3>Durban to Tel Aviv</h3><p>Fewer airlines fly from Durban, so we often combine a domestic flight with the international one.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-to-israel-from-durban/' ) ); ?>">Durban guide</a></article>
        </div>
    </div>
</section>

<section class="dak-dark-band"><div class="container dak-narrow"><div class="eyebrow">D.A.K Travel, Johannesburg</div><h2>A Johannesburg agency that specialises in Israel.</h2><p>Since 2006 we have booked South Africa–Israel flights for families, students, elderly travellers, communal organisations and groups. If something changes, you call a consultant who knows your booking.</p></div></section>

<section class="section" aria-labelledby="johannesburg-israel-faq">
    <div class="container dak-narrow">
        <div class="eyebrow">Questions</div>
        <h2 id="johannesburg-israel-faq">Johannesburg to Tel Aviv flight questions</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row dak-feature-row--qa"><strong>Is there a direct flight from Johannesburg to Tel Aviv?</strong><p>Not at the moment. Every route changes planes once; the most popular change is in Addis Ababa with Ethiopian Airlines.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>How long does it take?</strong><p>On Ethiopian, about 11 to 15 hours when the connection in Addis Ababa is on the same day. Through Abu Dhabi or Europe it is usually 18 hours or more, so we always check the total time.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Which airline is best from Johannesburg?</strong><p>For most of our clients, Ethiopian. If you prefer a particular airline, want to collect miles or need a different cabin, we compare Etihad, Lufthansa, SWISS, Air France, KLM and British Airways for your dates.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>When should I book?</strong><p>For Pesach, the autumn chagim, December–January and the July school holidays, two to four months ahead. At other times a few weeks is usually enough.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can you change my booking if plans change?</strong><p>Yes. Contact us and we'll arrange the change with the airline under your fare rules, which we explain before you book.</p></div>
        </div>
    </div>
</section>

<section class="dak-quiet-cta"><div class="container dak-quiet-cta-inner"><div><div class="eyebrow">More South Africa–Israel travel</div><h2>Comparing more routes?</h2><p>See <a href="<?php echo esc_url( home_url( '/south-africa-israel-flight-routes/' ) ); ?>">all South Africa–Israel routes and airlines</a>, <a href="<?php echo esc_url( home_url( '/flights-from-israel-to-south-africa/' ) ); ?>">flights from Israel to South Africa</a>, or our <a href="<?php echo esc_url( home_url( '/israel-travel/' ) ); ?>">South Africa–Israel travel service</a>.</p></div><div class="dak-page-actions"><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Send Your Dates</a></div></div></section>
</main>
<?php get_footer(); ?>
