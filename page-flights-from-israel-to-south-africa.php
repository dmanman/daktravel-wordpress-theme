<?php
$route_slideshow_css_path = get_template_directory() . '/assets/css/route-slideshow.css';
wp_enqueue_style(
    'daktravel-route-slideshow',
    get_template_directory_uri() . '/assets/css/route-slideshow.css',
    array( 'daktravel-multilingual' ),
    file_exists( $route_slideshow_css_path ) ? (string) filemtime( $route_slideshow_css_path ) : wp_get_theme()->get( 'Version' )
);

$south_africa_hero_images = array(
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/9/9f/Cape_Town_Table_Mountain.jpg',
        'alt'    => 'Cape Town and Table Mountain, South Africa',
        'credit' => 'Cape Town & Table Mountain · Photo: Matthiasmullie / CC BY-SA 4.0',
    ),
    array(
        'url'    => 'https://images.pexels.com/photos/6624568/pexels-photo-6624568.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'alt'    => 'Aerial view of Cape Town coastline, beaches and mountains',
        'credit' => '',
    ),
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/2/22/South_Africa_-_Drakensberg_%2816261357780%29.jpg',
        'alt'    => 'Panoramic view of the Drakensberg mountains in South Africa',
        'credit' => 'Drakensberg · Diriye Amey / CC BY 2.0',
    ),
    array(
        'url'    => 'https://upload.wikimedia.org/wikipedia/commons/a/a2/View_over_Vaal_Dam.jpg',
        'alt'    => 'Wide view across Vaal Dam in South Africa',
        'credit' => 'Vaal Dam · Ossewa / CC BY-SA 4.0',
    ),
    array(
        'url'    => 'https://images.pexels.com/photos/34166928/pexels-photo-34166928.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'alt'    => 'Aerial view of Blyde River Canyon in South Africa',
        'credit' => '',
    ),
    array(
        'url'    => 'https://images.pexels.com/photos/33621915/pexels-photo-33621915.jpeg?auto=compress&cs=tinysrgb&w=1600',
        'alt'    => 'Aerial view of an African elephant in the South African bush',
        'credit' => '',
    ),
);

get_header();
?>
<main>
<section class="dak-page-hero">
    <div class="container dak-page-hero-grid">
        <div class="dak-page-hero-copy">
            <div class="eyebrow">Tel Aviv to South Africa · Checked <?php echo esc_html( daktravel_israel_routes_checked() ); ?></div>
            <h1>Flights from Israel to South Africa.</h1>
            <p class="lead">For Israelis visiting South Africa, olim flying home to see family and South Africans returning from Israel. Most of our clients fly Ethiopian Airlines from Tel Aviv through Addis Ababa to Johannesburg, Cape Town or Durban. We book one-way and return tickets that start in Israel.</p>
            <div class="dak-page-actions">
                <a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Get a Tel Aviv–South Africa Quote</a>
                <a class="btn btn--whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( daktravel_whatsapp_url( 'Good day D.A.K Travel. Please quote flights from Tel Aviv to South Africa.' ) ); ?>">WhatsApp Us</a>
            </div>
        </div>
        <figure class="dak-media-slot has-image dak-route-slideshow-frame">
            <div class="dak-route-slideshow dak-route-slideshow--<?php echo esc_attr( count( $south_africa_hero_images ) ); ?>" aria-hidden="true">
                <?php foreach ( $south_africa_hero_images as $index => $image ) : ?>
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

<section class="dak-intro-section" id="airlines" aria-labelledby="tlv-airlines-heading">
    <div class="container">
        <div class="section-intro">
            <div class="eyebrow">Airlines from Tel Aviv</div>
            <h2 id="tlv-airlines-heading">Tel Aviv–South Africa flights by airline.</h2>
            <p class="lead">There are no nonstop flights, so you change planes once. Each airline below flies from Ben Gurion to its home airport and on to South Africa.</p>
        </div>
        <?php echo daktravel_israel_connections_table( array( 'direction' => 'to-south-africa' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section section--ivory" id="ethiopian" aria-labelledby="tlv-ethiopian-heading">
    <div class="container dak-route-feature">
        <div>
            <div class="eyebrow">The route we book most</div>
            <h2 id="tlv-ethiopian-heading">Tel Aviv to South Africa on Ethiopian.</h2>
            <p class="lead">Ethiopian flies from Ben Gurion to Addis Ababa, where you change for Johannesburg, Cape Town or Durban. It is the route most of our clients take in both directions.</p>
            <p>Because the airline flies to all three South African cities, many travellers going to Cape Town or Durban avoid an extra domestic flight.</p>
            <p><a class="text-link" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Ask for an Ethiopian quote</a></p>
        </div>
        <?php echo daktravel_israel_ethiopian_facts_list(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
    </div>
</section>

<section class="section" aria-labelledby="tlv-practical-heading">
    <div class="container dak-narrow">
        <div class="eyebrow">Travelling from Israel</div>
        <h2 id="tlv-practical-heading">Leaving Ben Gurion and arriving in South Africa.</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row"><span class="num">01</span><strong>Get to Ben Gurion early</strong><p>Security questioning and check-in take time. Israel Airports Authority asks international passengers to arrive three hours before departure, and earlier at busy times.</p></div>
            <div class="dak-feature-row"><span class="num">02</span><strong>Visas for South Africa</strong><p>Israeli passport holders can visit South Africa for up to 90 days without a visa. Other passports have different rules; we check yours when you book.</p></div>
            <div class="dak-feature-row"><span class="num">03</span><strong>SARS traveller declaration</strong><p>Travellers arriving in South Africa complete a traveller declaration for SARS. See our <a href="<?php echo esc_url( home_url( '/south-africa-traveller-declaration/' ) ); ?>">traveller declaration guide</a>.</p></div>
            <div class="dak-feature-row"><span class="num">04</span><strong>Changing to a domestic flight</strong><p>If you change planes in Johannesburg for another South African city, you clear passport control and customs there and check your bags in again. We leave enough time for this and put both flights on one ticket where we can.</p></div>
        </div>
    </div>
</section>

<section class="section section--ivory">
    <div class="container">
        <div class="section-intro"><div class="eyebrow">Where in South Africa?</div><h2>Flying to Cape Town, Durban or a smaller city?</h2></div>
        <div class="service-grid">
            <article class="service-card"><div class="service-no">CAPE TOWN</div><h3>Tel Aviv to Cape Town</h3><p>Some airlines fly into Cape Town directly from their hub; otherwise we connect you through Johannesburg on one ticket.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-to-israel-from-cape-town/' ) ); ?>">Cape Town guide</a></article>
            <article class="service-card"><div class="service-no">DURBAN</div><h3>Tel Aviv to Durban</h3><p>Ethiopian flies from Addis Ababa to King Shaka daily from 11 December 2026. Other airlines connect through Johannesburg.</p><a class="text-link" href="<?php echo esc_url( home_url( '/flights-to-israel-from-durban/' ) ); ?>">Durban guide</a></article>
            <article class="service-card"><div class="service-no">ELSEWHERE</div><h3>George, Gqeberha, East London and more</h3><p>We add the domestic flight from Johannesburg or Cape Town and time the connection properly.</p><a class="text-link" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Ask about your city</a></article>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="israel-south-africa-faq">
    <div class="container dak-narrow">
        <div class="eyebrow">Questions</div>
        <h2 id="israel-south-africa-faq">Israel to South Africa flight questions</h2>
        <div class="dak-feature-list">
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can a South African agency book a ticket that starts in Israel?</strong><p>Yes. We book one-way and return tickets from Tel Aviv, and you deal with us in South Africa throughout the trip.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>How long is the flight from Tel Aviv to Johannesburg?</strong><p>On Ethiopian, about 11 to 15 hours; the morning flight from Tel Aviv reaches Johannesburg the same evening. Through Abu Dhabi or Europe it is usually 18 hours or more.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Can I fly back to a different South African city?</strong><p>Yes. You can arrive in Cape Town and leave from Johannesburg, for example, where the fare allows it.</p></div>
            <div class="dak-feature-row dak-feature-row--qa"><strong>Should I book the domestic flight separately?</strong><p>Usually not. On one ticket the airline must rebook you if the international flight is late; on separate tickets you may have to buy a new domestic ticket.</p></div>
        </div>
    </div>
</section>

<section class="dak-quiet-cta"><div class="container dak-quiet-cta-inner"><div><div class="eyebrow">More South Africa–Israel travel</div><h2>Booking both directions?</h2><p>See <a href="<?php echo esc_url( home_url( '/south-africa-israel-flight-routes/' ) ); ?>">all South Africa–Israel routes and airlines</a>, <a href="<?php echo esc_url( home_url( '/flights-to-israel-from-johannesburg/' ) ); ?>">Johannesburg to Tel Aviv flights</a>, or our <a href="<?php echo esc_url( home_url( '/israel-travel/' ) ); ?>">South Africa–Israel travel service</a>.</p></div><div class="dak-page-actions"><a class="btn btn--outline" href="<?php echo esc_url( home_url( '/contact/?type=israel#enquiry' ) ); ?>">Send Your Dates</a></div></div></section>
</main>
<?php get_footer(); ?>
