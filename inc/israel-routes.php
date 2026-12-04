<?php
/**
 * South Africa–Israel flight connections, shared by the six Israel pages.
 *
 * One dated list keeps every page consistent. When an airline adds, drops or
 * suspends a route, edit daktravel_israel_connections() and the checked date;
 * every page updates together.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Month the connection list was last checked. Shown under every table.
 */
function daktravel_israel_routes_checked() {
    return apply_filters( 'daktravel_israel_routes_checked', 'December 2026' );
}

/**
 * Slugs of the pages that use the connection tables.
 */
function daktravel_israel_route_pages() {
    return array(
        'israel-travel',
        'south-africa-israel-flight-routes',
        'flights-to-israel-from-johannesburg',
        'flights-to-israel-from-cape-town',
        'flights-to-israel-from-durban',
        'flights-from-israel-to-south-africa',
    );
}

/**
 * Airport names for the South African departure codes used in the list.
 */
function daktravel_israel_origin_name( $code ) {
    $names = array(
        'JNB' => 'Johannesburg',
        'CPT' => 'Cape Town',
        'DUR' => 'Durban',
    );
    return isset( $names[ $code ] ) ? $names[ $code ] : $code;
}

/**
 * The connections, in the order D.A.K recommends them.
 *
 * Keys: airline, hub, from (airport codes with a flight to the hub),
 * journey, note, featured (bool), suspended (bool).
 */
function daktravel_israel_connections() {
    $connections = array(
        array(
            'airline'  => 'Ethiopian Airlines',
            'hub'      => 'Addis Ababa',
            'from'     => array( 'JNB', 'CPT', 'DUR' ),
            'journey'  => 'About 11–15 hours from Johannesburg',
            'note'     => 'The quickest one-stop route. Three flights a day from Johannesburg, two from Cape Town and daily from Durban from 11 December 2026. Many connections are the same day.',
            'featured' => true,
        ),
        array(
            'airline' => 'Etihad Airways',
            'hub'     => 'Abu Dhabi',
            'from'    => array( 'JNB' ),
            'journey' => 'About 14 hours at best from Johannesburg, often 18 or more',
            'note'    => 'One flight a day from Johannesburg and several a day to Tel Aviv, so the connection time depends on the day.',
        ),
        array(
            'airline' => 'Lufthansa and SWISS',
            'hub'     => 'Frankfurt, Munich or Zurich',
            'from'    => array( 'JNB', 'CPT' ),
            'journey' => 'About 18–24 hours from Johannesburg',
            'note'    => 'Good for a stopover in Europe or for Miles & More members. From Cape Town, Lufthansa flies all year and Edelweiss (to Zurich) from December to May.',
        ),
        array(
            'airline' => 'Air France and KLM',
            'hub'     => 'Paris or Amsterdam',
            'from'    => array( 'JNB', 'CPT' ),
            'journey' => 'About 18–24 hours from Johannesburg',
            'note'    => 'For Flying Blue members. Air France flies from Cape Town from December to May. KLM\'s Tel Aviv flights have recently made a stop on the way.',
        ),
        array(
            'airline' => 'British Airways',
            'hub'     => 'London Heathrow',
            'from'    => array( 'JNB', 'CPT' ),
            'journey' => 'About 18–24 hours from Johannesburg',
            'note'    => 'Daily London–Tel Aviv flights restarted in October 2026. Useful with Avios or a stopover in London.',
        ),
        array(
            'airline'   => 'Emirates',
            'hub'       => 'Dubai',
            'from'      => array( 'JNB', 'CPT', 'DUR' ),
            'journey'   => 'Not available at the moment',
            'note'      => 'Emirates stopped selling its flydubai connection to Tel Aviv in October 2026. We\'ll add it back when tickets through Dubai can be booked again.',
            'suspended' => true,
        ),
        array(
            'airline'   => 'Turkish Airlines',
            'hub'       => 'Istanbul',
            'from'      => array( 'JNB', 'CPT' ),
            'journey'   => 'Not available at the moment',
            'note'      => 'No Tel Aviv flights since October 2023.',
            'suspended' => true,
        ),
    );
    return apply_filters( 'daktravel_israel_connections', $connections );
}

/**
 * Hebrew wording for the connections, keyed by the English airline name.
 * Keep in step with daktravel_israel_connections().
 */
function daktravel_israel_connections_he() {
    return array(
        'Ethiopian Airlines' => array(
            'airline' => 'אתיופיאן איירליינס',
            'hub'     => 'אדיס אבבה',
            'journey' => 'כ־11–15 שעות בין תל אביב ליוהנסבורג',
            'note'    => 'המסלול המהיר ביותר עם עצירה אחת. שלוש טיסות ביום ליוהנסבורג, שתיים לקייפטאון, וטיסה יומית לדרבן החל מ־11 בדצמבר 2026. קונקשנים רבים באותו היום.',
        ),
        'Etihad Airways' => array(
            'airline' => 'אתיחאד',
            'hub'     => 'אבו דאבי',
            'journey' => 'כ־14 שעות במקרה הטוב, לרוב 18 ומעלה',
            'note'    => 'טיסה אחת ביום ליוהנסבורג וכמה טיסות ביום מתל אביב, ולכן זמן הקונקשן תלוי ביום.',
        ),
        'Lufthansa and SWISS' => array(
            'airline' => 'לופטהנזה וסוויס',
            'hub'     => 'פרנקפורט, מינכן או ציריך',
            'journey' => 'כ־18–24 שעות בין תל אביב ליוהנסבורג',
            'note'    => 'מתאים לעצירת ביניים באירופה או לחברי Miles & More. לקייפטאון: לופטהנזה כל השנה, ואדלווייס (דרך ציריך) מדצמבר עד מאי.',
        ),
        'Air France and KLM' => array(
            'airline' => 'אייר פראנס ו־KLM',
            'hub'     => 'פריז או אמסטרדם',
            'journey' => 'כ־18–24 שעות בין תל אביב ליוהנסבורג',
            'note'    => 'לחברי Flying Blue. אייר פראנס טסה לקייפטאון מדצמבר עד מאי. טיסות KLM מתל אביב כללו לאחרונה עצירה בדרך.',
        ),
        'British Airways' => array(
            'airline' => 'בריטיש איירווייס',
            'hub'     => 'לונדון הית׳רו',
            'journey' => 'כ־18–24 שעות בין תל אביב ליוהנסבורג',
            'note'    => 'הטיסות היומיות בין תל אביב ללונדון חזרו באוקטובר 2026. נוח עם Avios או לעצירה בלונדון.',
        ),
        'Emirates' => array(
            'airline' => 'אמירייטס',
            'hub'     => 'דובאי',
            'journey' => 'לא זמין כרגע',
            'note'    => 'אמירייטס הפסיקה באוקטובר 2026 למכור את החיבור עם פליידובאי לתל אביב. נחזיר אותה לטבלה כשאפשר יהיה שוב להזמין כרטיס דרך דובאי.',
        ),
        'Turkish Airlines' => array(
            'airline' => 'טורקיש איירליינס',
            'hub'     => 'איסטנבול',
            'journey' => 'לא זמין כרגע',
            'note'    => 'אין טיסות לתל אביב מאז אוקטובר 2023.',
        ),
    );
}

/**
 * The checked month in Hebrew ("דצמבר 2026").
 */
function daktravel_israel_routes_checked_he() {
    $months = array(
        'January' => 'ינואר', 'February' => 'פברואר', 'March' => 'מרץ', 'April' => 'אפריל',
        'May' => 'מאי', 'June' => 'יוני', 'July' => 'יולי', 'August' => 'אוגוסט',
        'September' => 'ספטמבר', 'October' => 'אוקטובר', 'November' => 'נובמבר', 'December' => 'דצמבר',
    );
    return strtr( daktravel_israel_routes_checked(), $months );
}

/**
 * Connection table.
 *
 * @param array $args {
 *     @type string $origin    'JNB', 'CPT', 'DUR' or '' for every airport.
 *     @type string $direction 'to-israel' or 'to-south-africa'.
 *     @type string $caption   Optional caption; a dated default is used.
 *     @type string $lang      'en' or 'he'.
 * }
 */
function daktravel_israel_connections_table( $args = array() ) {
    $args = wp_parse_args(
        $args,
        array(
            'origin'    => '',
            'direction' => 'to-israel',
            'caption'   => '',
            'lang'      => 'en',
        )
    );

    if ( 'he' === $args['lang'] ) {
        return daktravel_israel_connections_table_he( $args );
    }

    $origin  = strtoupper( (string) $args['origin'] );
    $inbound = ( 'to-south-africa' === $args['direction'] );
    $rows    = array();
    $via_jnb = array();

    foreach ( daktravel_israel_connections() as $row ) {
        $from = isset( $row['from'] ) ? (array) $row['from'] : array();
        if ( '' === $origin || in_array( $origin, $from, true ) ) {
            $rows[] = $row;
        } elseif ( empty( $row['suspended'] ) ) {
            $via_jnb[] = $row['airline'];
        }
    }

    if ( empty( $rows ) ) {
        return '';
    }

    if ( '' !== $args['caption'] ) {
        $caption = $args['caption'];
    } elseif ( '' !== $origin ) {
        $city    = daktravel_israel_origin_name( $origin );
        $caption = $inbound
            ? sprintf( 'Tel Aviv to %s: one-stop connections (checked %s)', $city, daktravel_israel_routes_checked() )
            : sprintf( '%s to Tel Aviv: one-stop connections (checked %s)', $city, daktravel_israel_routes_checked() );
    } else {
        $caption = $inbound
            ? sprintf( 'Israel to South Africa: one-stop connections (checked %s)', daktravel_israel_routes_checked() )
            : sprintf( 'South Africa to Israel: one-stop connections (checked %s)', daktravel_israel_routes_checked() );
    }

    $from_label = $inbound ? 'Flies to' : 'Flies from';

    ob_start();
    ?>
    <div class="dak-route-table-wrap">
        <table class="dak-route-table">
            <caption><?php echo esc_html( $caption ); ?></caption>
            <thead>
                <tr>
                    <th scope="col">Airline</th>
                    <th scope="col">Connects in</th>
                    <?php if ( '' === $origin ) : ?><th scope="col"><?php echo esc_html( $from_label ); ?></th><?php endif; ?>
                    <th scope="col">Typical journey</th>
                    <th scope="col">Good to know</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ( $rows as $row ) : ?>
                <?php
                $classes = array();
                if ( ! empty( $row['featured'] ) ) {
                    $classes[] = 'is-featured';
                }
                if ( ! empty( $row['suspended'] ) ) {
                    $classes[] = 'is-suspended';
                }
                $cities = array_map( 'daktravel_israel_origin_name', (array) $row['from'] );
                ?>
                <tr<?php echo $classes ? ' class="' . esc_attr( implode( ' ', $classes ) ) . '"' : ''; ?>>
                    <th scope="row">
                        <?php echo esc_html( $row['airline'] ); ?>
                        <?php if ( ! empty( $row['featured'] ) ) : ?><br><span class="dak-route-tag">Most booked</span><?php endif; ?>
                        <?php if ( ! empty( $row['suspended'] ) ) : ?><br><span class="dak-route-tag dak-route-tag--muted">Suspended</span><?php endif; ?>
                    </th>
                    <td data-label="Connects in"><?php echo esc_html( $row['hub'] ); ?></td>
                    <?php if ( '' === $origin ) : ?><td data-label="<?php echo esc_attr( $from_label ); ?>"><?php echo esc_html( implode( ', ', $cities ) ); ?></td><?php endif; ?>
                    <td data-label="Typical journey"><?php echo esc_html( $row['journey'] ); ?></td>
                    <td data-label="Good to know"><?php echo esc_html( $row['note'] ); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ( '' !== $origin && $via_jnb ) : ?>
        <p class="dak-route-note">
            <?php
            echo esc_html(
                sprintf(
                    'From %1$s you can also fly to Johannesburg and connect there with %2$s on one ticket.',
                    daktravel_israel_origin_name( $origin ),
                    daktravel_israel_list_names( $via_jnb, 'or' )
                )
            );
            ?>
        </p>
    <?php endif; ?>
    <p class="dak-route-note">Schedules and journey times change with the season. We confirm the current flights, connection times and fares for your dates before you book.</p>
    <?php
    return ob_get_clean();
}

/**
 * Hebrew connection table (all airports; for the /he/ flight pages).
 */
function daktravel_israel_connections_table_he( $args ) {
    $inbound = ( 'to-south-africa' === $args['direction'] );
    $he      = daktravel_israel_connections_he();
    $cities  = array( 'JNB' => 'יוהנסבורג', 'CPT' => 'קייפטאון', 'DUR' => 'דרבן' );
    $checked = daktravel_israel_routes_checked_he();
    $caption = '' !== $args['caption'] ? $args['caption'] : (
        $inbound
            ? sprintf( 'מישראל לדרום אפריקה: טיסות עם עצירה אחת (נבדק ב%s)', $checked )
            : sprintf( 'מדרום אפריקה לישראל: טיסות עם עצירה אחת (נבדק ב%s)', $checked )
    );
    $city_label = $inbound ? 'טסה אל' : 'טסה מ־';

    ob_start();
    ?>
    <div class="dak-route-table-wrap">
        <table class="dak-route-table">
            <caption><?php echo esc_html( $caption ); ?></caption>
            <thead>
                <tr>
                    <th scope="col">חברת תעופה</th>
                    <th scope="col">עצירה ב־</th>
                    <th scope="col"><?php echo esc_html( $city_label ); ?></th>
                    <th scope="col">משך טיפוסי</th>
                    <th scope="col">כדאי לדעת</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ( daktravel_israel_connections() as $row ) : ?>
                <?php
                if ( ! isset( $he[ $row['airline'] ] ) ) {
                    continue;
                }
                $text    = $he[ $row['airline'] ];
                $classes = array();
                if ( ! empty( $row['featured'] ) ) {
                    $classes[] = 'is-featured';
                }
                if ( ! empty( $row['suspended'] ) ) {
                    $classes[] = 'is-suspended';
                }
                $names = array();
                foreach ( (array) $row['from'] as $code ) {
                    $names[] = isset( $cities[ $code ] ) ? $cities[ $code ] : $code;
                }
                ?>
                <tr<?php echo $classes ? ' class="' . esc_attr( implode( ' ', $classes ) ) . '"' : ''; ?>>
                    <th scope="row">
                        <?php echo esc_html( $text['airline'] ); ?>
                        <?php if ( ! empty( $row['featured'] ) ) : ?><br><span class="dak-route-tag">הכי נפוץ אצלנו</span><?php endif; ?>
                        <?php if ( ! empty( $row['suspended'] ) ) : ?><br><span class="dak-route-tag dak-route-tag--muted">מושעה</span><?php endif; ?>
                    </th>
                    <td data-label="עצירה ב־"><?php echo esc_html( $text['hub'] ); ?></td>
                    <td data-label="<?php echo esc_attr( $city_label ); ?>"><?php echo esc_html( implode( ', ', $names ) ); ?></td>
                    <td data-label="משך טיפוסי"><?php echo esc_html( $text['journey'] ); ?></td>
                    <td data-label="כדאי לדעת"><?php echo esc_html( $text['note'] ); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="dak-route-note">לוחות הזמנים ומשכי הטיסה משתנים לפי העונה. לפני ההזמנה אנחנו מאשרים את הטיסות, זמני הקונקשן והמחירים לתאריכים שלכם.</p>
    <?php
    return ob_get_clean();
}

/**
 * Ethiopian Airlines facts in Hebrew, written for travellers leaving Israel.
 */
function daktravel_israel_ethiopian_facts_he() {
    return array(
        'המסלול'          => 'מתל אביב לאדיס אבבה (כארבע שעות), ומשם ליוהנסבורג, קייפטאון או דרבן.',
        'טיסות'           => 'שלוש ביום ליוהנסבורג, שתיים ביום לקייפטאון, וטיסה יומית לדרבן החל מ־11 בדצמבר 2026.',
        'משך הנסיעה'      => 'כ־11 עד 15 שעות. טיסת הבוקר מתל אביב מגיעה ליוהנסבורג באותו ערב.',
        'קונקשן ארוך'     => 'שהייה באזור הטרנזיט באדיס אבבה אינה דורשת ויזה. בהמתנה של 8 עד 24 שעות על כרטיס אחד של אתיופיאן, חברת התעופה מספקת בדרך כלל מלון וויזת מעבר.',
        'כבודה'           => 'כבודה רשומה כלולה במחלקת תיירים. אנחנו מאשרים את מספר המזוודות והמשקל לפי הכרטיס שלכם.',
        'ארוחות כשרות'    => 'אנחנו מזמינים ארוחות כשרות (KSML) כבר בזמן ההזמנה.',
        'אם הטיסות נעצרות' => 'אתיופיאן השעתה את הטיסות לתל אביב לתקופות קצרות בזמן עימותים באזור, לאחרונה מפברואר עד אפריל 2026. אם זה קורה, אנחנו דואגים לכם להזמנה חלופית.',
    );
}

/**
 * Hebrew Ethiopian panel list markup.
 */
function daktravel_israel_ethiopian_facts_list_he() {
    $html = '<ul class="dak-route-facts">';
    foreach ( daktravel_israel_ethiopian_facts_he() as $label => $text ) {
        $html .= '<li><strong>' . esc_html( $label ) . '</strong><span>' . esc_html( $text ) . '</span></li>';
    }
    return $html . '</ul>';
}

/**
 * "A, B and C" (or "A, B or C").
 */
function daktravel_israel_list_names( $names, $conjunction = 'and' ) {
    $names = array_values( array_unique( (array) $names ) );
    if ( count( $names ) < 2 ) {
        return implode( '', $names );
    }
    $last = array_pop( $names );
    $glue = count( $names ) > 1 ? ', ' . $conjunction . ' ' : ' ' . $conjunction . ' ';
    return implode( ', ', $names ) . $glue . $last;
}

/**
 * Ethiopian Airlines facts for the featured panel: label => text.
 */
function daktravel_israel_ethiopian_facts() {
    $facts = array(
        'The route'          => 'Johannesburg, Cape Town or Durban to Addis Ababa, then about four hours on to Tel Aviv.',
        'Flights'            => 'Three a day from Johannesburg, two a day from Cape Town, and daily from Durban from 11 December 2026.',
        'Journey time'       => 'About 11 to 15 hours. In December 2026, the 08:20 from Johannesburg reaches Tel Aviv at 20:10 the same day.',
        'Coming home'        => 'The morning flight from Tel Aviv reaches Johannesburg the same evening.',
        'Long connections'   => 'Staying airside in Addis Ababa needs no visa. For a wait of 8 to 24 hours on one Ethiopian ticket, the airline normally provides a hotel and transit visa.',
        'Baggage'            => 'Checked bags are included in Economy. We confirm the number and weight for your fare.',
        'Kosher meals'       => 'We request kosher meals (KSML) when we book.',
        'If flights stop'    => 'Ethiopian has paused Tel Aviv flights for short periods during regional conflicts, most recently from February to April 2026. If it happens, we rebook you.',
    );
    return apply_filters( 'daktravel_israel_ethiopian_facts', $facts );
}

/**
 * Featured panel list markup.
 */
function daktravel_israel_ethiopian_facts_list() {
    $facts = daktravel_israel_ethiopian_facts();
    if ( empty( $facts ) ) {
        return '';
    }
    $html = '<ul class="dak-route-facts">';
    foreach ( $facts as $label => $text ) {
        $html .= '<li><strong>' . esc_html( $label ) . '</strong><span>' . esc_html( $text ) . '</span></li>';
    }
    return $html . '</ul>';
}

/**
 * Load the table styles on the Israel pages only.
 */
function daktravel_israel_routes_styles() {
    // The hub page links to the guides but has no table of its own.
    if ( ! is_page( array_diff( daktravel_israel_route_pages(), array( 'israel-travel' ) ) ) ) {
        return;
    }
    $path = get_template_directory() . '/assets/css/israel-routes.css';
    wp_enqueue_style(
        'daktravel-israel-routes',
        get_template_directory_uri() . '/assets/css/israel-routes.css',
        array( 'daktravel-multilingual' ),
        file_exists( $path ) ? (string) filemtime( $path ) : wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'daktravel_israel_routes_styles', 20 );
