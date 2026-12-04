<?php
$route_slideshow_css_path = get_template_directory() . '/assets/css/route-slideshow.css';
wp_enqueue_style(
    'daktravel-route-slideshow',
    get_template_directory_uri() . '/assets/css/route-slideshow.css',
    array( 'daktravel-multilingual' ),
    file_exists( $route_slideshow_css_path ) ? (string) filemtime( $route_slideshow_css_path ) : wp_get_theme()->get( 'Version' )
);

$israel_primary_image  = function_exists( 'daktravel_media_url' ) ? daktravel_media_url( 'daktravel_israel_image', 'large' ) : '';
$israel_primary_credit = '';
if ( ! $israel_primary_image ) {
    $israel_primary_image  = 'https://upload.wikimedia.org/wikipedia/commons/2/2b/Azriely_Center.jpg';
    $israel_primary_credit = 'Azrieli Center, Tel Aviv · Photo: Rastaman3000 / CC BY-SA 3.0';
}

$israel_hero_images = array(
    array(
        'url'    => $israel_primary_image,
        'alt'    => 'Tel Aviv, Israel for South Africa to Israel travel',
        'credit' => $israel_primary_credit,
    ),
    array(
        'url'    => 'https://images.pexels.com/photos/17291323/pexels-photo-17291323.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'alt'    => 'Aerial view of the Tel Aviv skyline and Mediterranean coastline',
        'credit' => '',
    ),
    array(
        'url'    => 'https://images.pexels.com/photos/30284228/pexels-photo-30284228.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'alt'    => 'Aerial view of Jerusalem and the Old City skyline',
        'credit' => '',
    ),
    array(
        'url'    => 'https://images.pexels.com/photos/30645989/pexels-photo-30645989.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'alt'    => 'Aerial view of the Dead Sea shoreline and turquoise water',
        'credit' => '',
    ),
);

get_header();
?>
<main>
<section class="dak-page-hero">
    <div class="container dak-page-hero-grid">
        <div class="dak-page-hero-copy">
            <div class="eyebrow">South Africa–Israel Travel · Established 2006</div>
            <h1>Flights and travel between South Africa and Israel, expertly managed.</h1>
            <p class="lead">D.A.K Travel books flights between South Africa and Israel for individuals, families, students, groups and organisations, in both directions. Most of our clients fly Ethiopian Airlines through Addis Ababa; we compare it with the other airlines for your dates and look after the booking until you're home.</p>
            <div class="dak-page-actions">
                <a class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( daktravel_whatsapp_url( 'Good day D.A.K Travel. Please assist me with travel between South Africa and Israel.' ) ); ?>">WhatsApp Us</a>
                <a class="btn btn--outline" href="<?php echo esc_url( home_url('/contact/?type=israel#enquiry') ); ?>">Email / Enquire</a>
            </div>
        </div>
        <figure class="dak-media-slot has-image dak-route-slideshow-frame">
            <div class="dak-route-slideshow" aria-hidden="true">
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

<section class="dak-intro-section">
    <div class="container dak-narrow">
        <div class="eyebrow">Flights to Israel from South Africa — and return</div>
        <h2>We compare the whole journey in both directions.</h2>
        <p class="lead">Whether you are flying from Johannesburg, Cape Town, Durban or a regional South African city to Israel, the best itinerary depends on more than the headline fare. We compare route, connection time, baggage, ticket structure, flexibility and how the return journey fits your plans.</p>
        <div class="dak-feature-list">
            <div class="dak-feature-row"><span class="num">01</span><strong>South Africa to Israel</strong><p>We compare Ethiopian Airlines with Etihad and the European airlines for your dates, from Johannesburg, Cape Town or Durban. See <a href="<?php echo esc_url( home_url( '/south-africa-israel-flight-routes/' ) ); ?>">routes and airlines</a>.</p></div>
            <div class="dak-feature-row"><span class="num">02</span><strong>Israel to South Africa</strong><p>We compare return and one-way options from Tel Aviv and coordinate onward South African connections where required.</p></div>
            <div class="dak-feature-row"><span class="num">03</span><strong>Fare conditions &amp; baggage</strong><p>We explain the important change, cancellation and baggage conditions before you commit to an itinerary.</p></div>
            <div class="dak-feature-row"><span class="num">04</span><strong>Help when plans change</strong><p>You have a real consultant who already understands how the booking fits together and can help when schedules or travel plans move.</p></div>
        </div>
    </div>
</section>

<section class="section section--ivory" aria-labelledby="south-africa-israel-city-guides">
    <div class="container">
        <div class="section-intro">
            <div class="eyebrow">Start from your city</div>
            <h2 id="south-africa-israel-city-guides">South Africa to Israel flight guides</h2>
            <p class="lead">The right route can differ depending on where in South Africa you begin. These guides explain the practical issues we consider for each starting point.</p>
        </div>
        <div class="service-grid">
            <article class="service-card"><div class="service-no">JOHANNESBURG</div><h3>Flights to Israel from Johannesburg</h3><p>Compare routing, connection time, baggage and fare flexibility from South Africa’s main international gateway.</p><a class="text-link" href="<?php echo esc_url( home_url('/flights-to-israel-from-johannesburg/') ); ?>">Johannesburg to Israel</a></article>
            <article class="service-card"><div class="service-no">CAPE TOWN</div><h3>Flights to Israel from Cape Town</h3><p>Understand international connections, possible feeder sectors and the return journey to Cape Town.</p><a class="text-link" href="<?php echo esc_url( home_url('/flights-to-israel-from-cape-town/') ); ?>">Cape Town to Israel</a></article>
            <article class="service-card"><div class="service-no">DURBAN</div><h3>Flights to Israel from Durban</h3><p>See how domestic and international connections can be coordinated as one complete journey.</p><a class="text-link" href="<?php echo esc_url( home_url('/flights-to-israel-from-durban/') ); ?>">Durban to Israel</a></article>
            <article class="service-card"><div class="service-no">ALL ROUTES</div><h3>Routes and airlines</h3><p>Every airline connecting South Africa and Israel, where you change planes and how long it takes.</p><a class="text-link" href="<?php echo esc_url( home_url( '/south-africa-israel-flight-routes/' ) ); ?>">See routes and airlines</a></article>
        </div>
    </div>
</section>

<?php
$tel_aviv = daktravel_media_image( 'daktravel_telaviv_image', 'large', 'dak-israel-strip-image', 'Tel Aviv, Israel' );
if ( ! $tel_aviv ) {
    $tel_aviv = '<img class="dak-israel-strip-image" src="https://images.unsplash.com/photo-1646226303063-1e5334284894?auto=format&amp;fit=crop&amp;fm=jpg&amp;q=80&amp;w=1400" alt="Tel Aviv coastline and city, Israel" loading="lazy" width="1400" height="1050">';
}

$jerusalem = daktravel_media_image( 'daktravel_jerusalem_image', 'large', 'dak-israel-strip-image', 'Jerusalem, Israel' );
if ( ! $jerusalem ) {
    $jerusalem = '<img class="dak-israel-strip-image" src="https://images.unsplash.com/photo-1575667456742-4269014e68aa?auto=format&amp;fit=crop&amp;fm=jpg&amp;q=80&amp;w=1400" alt="Old City of Jerusalem, Israel" loading="lazy" width="1400" height="1050">';
}

$dead_sea = daktravel_media_image( 'daktravel_deadsea_image', 'large', 'dak-israel-strip-image', 'The Dead Sea, Israel' );
if ( ! $dead_sea ) {
    $dead_sea = '<img class="dak-israel-strip-image" src="https://images.unsplash.com/photo-1683968851645-46f11ec9cec5?auto=format&amp;fit=crop&amp;fm=jpg&amp;q=80&amp;w=1400" alt="Dead Sea, Israel" loading="lazy" width="1400" height="1050">';
}
?>
<section class="dak-israel-strip" aria-label="Israel destination imagery">
    <div class="container dak-israel-strip-grid">
        <figure><div class="dak-israel-strip-media"><?php echo wp_kses_post( $tel_aviv ); ?></div><figcaption>Tel Aviv</figcaption></figure>
        <figure><div class="dak-israel-strip-media"><?php echo wp_kses_post( $jerusalem ); ?></div><figcaption>Jerusalem</figcaption></figure>
        <figure><div class="dak-israel-strip-media"><?php echo wp_kses_post( $dead_sea ); ?></div><figcaption>Dead Sea</figcaption></figure>
    </div>
</section>

<section class="dak-dark-band">
    <div class="container dak-narrow">
        <div class="eyebrow">South Africa–Israel specialists</div>
        <h2>Travel between South Africa and Israel is specialist work for us.</h2>
        <p>D.A.K has years of experience arranging South Africa–Israel travel, domestic connections across South Africa, family trips, youth and community groups, organisations and travellers who need extra assistance. We focus on building an itinerary that works in practice, not simply displaying the lowest fare.</p>
    </div>
</section>

<section class="section" aria-labelledby="south-africa-israel-faq">
    <div class="container dak-narrow">
        <div class="eyebrow">Common questions</div>
        <h2 id="south-africa-israel-faq">South Africa to Israel travel questions</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row dak-feature-row--qa"><strong>What is the best way to fly from South Africa to Israel?</strong><p>For most of our clients, Ethiopian Airlines through Addis Ababa: one of the shortest journeys, from Johannesburg, Cape Town or Durban. For particular dates, cabins or frequent-flyer programmes another airline can suit better, and we compare them for you.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Which airlines fly between South Africa and Israel?</strong><p>There are no nonstop flights. Ethiopian Airlines through Addis Ababa is the route we book most; Etihad, Lufthansa, SWISS, Air France, KLM and British Airways also connect. Our <a href="<?php echo esc_url( home_url( '/south-africa-israel-flight-routes/' ) ); ?>">routes and airlines guide</a> lists them, with the date we last checked.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can you arrange flights from Cape Town or Durban as well as Johannesburg?</strong><p>Yes. We plan journeys from Johannesburg, Cape Town, Durban and regional South African cities, including domestic feeder sectors where appropriate.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can D.A.K help with groups travelling to Israel?</strong><p>Yes. Our <a href="<?php echo esc_url( home_url('/groups-delegations/') ); ?>">group and delegation travel service</a> can coordinate multiple passengers, different origin cities, deadlines and international connections.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can you help if the airline changes my flight?</strong><p>Yes. We can review the changed itinerary and available alternatives subject to the airline’s rules, availability and the conditions of your ticket.</p></div>
        </div>
    </div>
</section>

<section class="dak-quiet-cta">
    <div class="container dak-quiet-cta-inner">
        <div><div class="eyebrow">Start here</div><h2>Send us your South Africa–Israel travel dates.</h2><p>Tell us where you are starting, where you need to return to and whether price, journey time or flexibility matters most.</p></div>
        <div class="dak-page-actions"><a class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( daktravel_whatsapp_url( 'Good day D.A.K Travel. Please assist me with travel between South Africa and Israel.' ) ); ?>">WhatsApp Us</a><a class="btn btn--outline" href="<?php echo esc_url( home_url('/contact/?type=israel#enquiry') ); ?>">Send Enquiry</a></div>
    </div>
</section>
</main>
<?php get_footer(); ?>
