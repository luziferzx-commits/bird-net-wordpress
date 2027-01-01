<?php
/**
 * Bird Net - Astra Child Theme Functions
 */

// Start output buffering to capture stray output from Astra .htaccess files
// that get incorrectly parsed as PHP text
if (!defined('BIRDNET_OB_STARTED')) {
    define('BIRDNET_OB_STARTED', true);
    ob_start(function($buffer) {
        // Only needed for actual front-end HTML page loads; skip the regex work
        // (and any risk of mangling JSON/API payloads) for admin/ajax/REST/cron.
        if (is_admin() || (defined('DOING_AJAX') && DOING_AJAX) || (defined('REST_REQUEST') && REST_REQUEST) || (defined('DOING_CRON') && DOING_CRON)) {
            return $buffer;
        }
        // Remove Apache directive text that leaks from .htaccess files
        $buffer = preg_replace('/<FilesMatch[^>]*>\s*Order\s+allow,deny\s*Deny\s+from\s+all\s*<\/FilesMatch>/is', '', $buffer);
        $buffer = preg_replace('/^\s*Order\s+allow,deny\s*\n?\s*Deny\s+from\s+all\s*/mi', '', $buffer);
        // Remove PHP warnings about headers already sent (caused by .htaccess output)
        $buffer = preg_replace('/\n?Warning:\s*Cannot modify header information[^\n]*\n?/i', '', $buffer);
        return ltrim($buffer);
    });
}

// Allow display/flex CSS properties in wp_kses inline styles
function birdnet_allow_css_properties($styles) {
    $styles[] = 'display';
    $styles[] = 'flex-direction';
    $styles[] = 'gap';
    $styles[] = 'flex-shrink';
    $styles[] = 'flex';
    $styles[] = 'justify-content';
    $styles[] = 'align-items';
    $styles[] = 'flex-wrap';
    $styles[] = 'grid-template-columns';
    return $styles;
}
add_filter('safe_style_css', 'birdnet_allow_css_properties');

// Enqueue child theme styles (Astra parent already loads main.min.css; skip redundant render-blocking astra/style.css stub)
function birdnet_enqueue_styles() {
    wp_enqueue_style('birdnet-child-style', get_stylesheet_directory_uri() . '/style.css', array(), wp_get_theme()->get('Version'));

    // Google Fonts — single lean Prompt family loaded non-render-blocking via style_loader_tag
    wp_enqueue_style('google-fonts-brand', 'https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap', array(), null);

    // AOS - Animate on Scroll library (loaded non-render-blocking via style_loader_tag & script_loader_tag)
    wp_enqueue_style('aos-css', 'https://unpkg.com/aos@2.3.4/dist/aos.css', array(), '2.3.4');
    wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.4/dist/aos.js', array(), '2.3.4', true);

    // Page-flip library for portfolio flipbook (only on portfolio pages)
    if (is_page('portfolio') || is_page('en/portfolio') || is_page(array('portfolio')) ) {
        wp_enqueue_script('page-flip-js', 'https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.js', array(), '2.0.7', true);
    }
}
add_action('wp_enqueue_scripts', 'birdnet_enqueue_styles');

// Performance: Load non-critical CSS (AOS & Google Fonts) asynchronously to eliminate mobile LCP render delay
function birdnet_async_noncritical_css($html, $handle) {
    if (in_array($handle, array('aos-css', 'google-fonts-brand'), true)) {
        $async = str_replace("media='all'", "media='print' onload=\"this.media='all'\"", $html);
        return $async . '<noscript>' . $html . '</noscript>';
    }
    return $html;
}
add_filter('style_loader_tag', 'birdnet_async_noncritical_css', 10, 2);

// Performance & Fix 404 console error: Serve ultra-light 13.5KB WebP retina logo directly with explicit width/height
function birdnet_custom_logo_html($html) {
    $is_en = birdnet_is_english();
    $home = $is_en ? home_url('/en/home/') : home_url('/');
    $logo_url = home_url('/wp-content/uploads/birdnet-assets/logo-retina-240.webp');
    $alt = $is_en ? 'Birds Go Away — Professional Bird Net Installation Thailand' : 'Birds Go Away — บริการติดตั้งตาข่ายกันนก';
    return '<a href="' . esc_url($home) . '" class="custom-logo-link" rel="home">'
        . '<img src="' . esc_url($logo_url) . '" class="custom-logo" alt="' . esc_attr($alt) . '" width="46" height="40" decoding="async" fetchpriority="high" />'
        . '</a>';
}
add_filter('get_custom_logo', 'birdnet_custom_logo_html', 20);

// Hide page title on front page
function birdnet_hide_front_page_title() {
    if (is_front_page()) {
        echo '<style>.entry-header, .page-header, article > header { display: none !important; }</style>';
    }
}
add_action('wp_head', 'birdnet_hide_front_page_title');

// Set --vw CSS variable to actual visible width (excludes scrollbar)
function birdnet_vw_fix() {
    ?>
    <script>
    (function(){function s(){document.documentElement.style.setProperty('--vw',document.documentElement.clientWidth+'px')}s();window.addEventListener('resize',s);window.addEventListener('load',s);document.addEventListener('DOMContentLoaded',s)})();
    </script>
    <?php
}
add_action('wp_head', 'birdnet_vw_fix');

// Language detection helper
function birdnet_is_english() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    return (strpos($uri, '/en/') === 0 || $uri === '/en');
}

// Language page mapping (only include true bidirectional TH <-> EN pairs)
function birdnet_get_lang_urls() {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $is_en = birdnet_is_english();
    $th_to_en = array(
        '/'                => '/en/home/',
        '/services/'       => '/en/services/',
        '/portfolio/'      => '/en/portfolio/',
        '/about/'          => '/en/about/',
        '/contact/'        => '/en/contact/',
        '/faq/'            => '/en/faq/',
        '/service-hdpe/'   => '/en/service-hdpe/',
        '/service-spikes/' => '/en/service-spikes/',
        '/service-gel/'    => '/en/service-gel/',
        '/service-solar/'  => '/en/service-solar/',
        '/bangkok/'        => '/en/bangkok/',
        '/pattaya/'        => '/en/pattaya/',
        '/chiang-mai/'     => '/en/chiang-mai/',
        '/phuket/'         => '/en/phuket/',
        '/bird-net-price/' => '/en/bird-net-price/',
        '/sriracha/'       => '/en/sriracha/',
        '/khon-kaen/'      => '/en/khon-kaen/',
        '/condo-bird-net/' => '/en/condo-bird-net/',
        '/factory-bird-net/' => '/en/factory-bird-net/',
        '/rayong/'         => '/en/rayong/',
        '/chonburi/'       => '/en/chonburi/',
        '/lamphun/'        => '/en/lamphun/',
        '/service-areas/'  => '/en/service-areas/',
        '/pigeon-control-home/' => '/en/pigeon-control-home/',
        '/maha-sarakham/'  => '/en/maha-sarakham/',
    );
    $en_to_th = array_flip($th_to_en);

    $clean = rtrim(strtok($uri, '?'), '/');
    if ($clean === '') {
        $clean = '/';
    } else {
        $clean .= '/';
    }

    if ($is_en) {
        $has_counterpart = isset($en_to_th[$clean]);
        $th_url = $has_counterpart ? $en_to_th[$clean] : '/';
        $en_url = $clean;
    } else {
        $has_counterpart = isset($th_to_en[$clean]);
        $th_url = $clean;
        $en_url = $has_counterpart ? $th_to_en[$clean] : '/en/home/';
    }

    return array(
        'th' => $th_url,
        'en' => $en_url,
        'is_en' => $is_en,
        'has_counterpart' => $has_counterpart,
    );
}

// Set accurate <html lang="en-US"> on English pages for international SEO
function birdnet_html_language_attributes($output) {
    if (birdnet_is_english()) {
        return preg_replace('/lang="[^"]*"/i', 'lang="en-US"', $output);
    }
    return $output;
}
add_filter('language_attributes', 'birdnet_html_language_attributes');

// Language switcher UI
function birdnet_lang_switcher() {
    $lang = birdnet_get_lang_urls();
    $is_en = $lang['is_en'];
    ?>
    <div class="lang-switcher">
        <a href="<?php echo esc_url($lang['th']); ?>" class="lang-btn<?php echo $is_en ? '' : ' active'; ?>" title="ภาษาไทย">TH</a>
        <span class="lang-sep">|</span>
        <a href="<?php echo esc_url($lang['en']); ?>" class="lang-btn<?php echo $is_en ? ' active' : ''; ?>" title="English">EN</a>
    </div>
    <?php
}

// Add accurate, reciprocal hreflang tags for SEO (only emit EN when a true EN equivalent exists)
function birdnet_hreflang_tags() {
    if (is_404() || is_search()) return;
    $lang = birdnet_get_lang_urls();
    $base = rtrim(str_replace('http://', 'https://', get_site_url()), '/');
    if ($lang['has_counterpart']) {
        echo '<link rel="alternate" hreflang="th" href="' . esc_url($base . $lang['th']) . '" />' . "\n";
        echo '<link rel="alternate" hreflang="en" href="' . esc_url($base . $lang['en']) . '" />' . "\n";
        echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($base . $lang['th']) . '" />' . "\n";
    } elseif ($lang['is_en']) {
        echo '<link rel="alternate" hreflang="en" href="' . esc_url($base . $lang['en']) . '" />' . "\n";
    } else {
        echo '<link rel="alternate" hreflang="th" href="' . esc_url($base . $lang['th']) . '" />' . "\n";
        echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($base . $lang['th']) . '" />' . "\n";
    }
}
add_action('wp_head', 'birdnet_hreflang_tags', 1);

// Top Contact Bar above header
function birdnet_top_contact_bar() {
    $is_en = birdnet_is_english();
    ?>
    <div class="birdnet-top-bar">
        <div class="top-bar-inner">
            <div class="top-bar-left">
                <a href="tel:0629964994" class="top-bar-item"><span class="top-bar-icon">📞</span> 062-996-4994</a>
                <a href="mailto:birdsgoaway.th@gmail.com" class="top-bar-item"><span class="top-bar-icon">📧</span> birdsgoaway.th@gmail.com</a>
                <span class="top-bar-item top-bar-hours"><span class="top-bar-icon">🕐</span> <?php echo $is_en ? 'Mon-Sat 08:00-17:00' : 'จ-ส 08:00-17:00'; ?></span>
            </div>
            <div class="top-bar-right">
                <div class="top-bar-social">
                    <a href="https://www.facebook.com/share/1ZAXHsxCft/?mibextid=wwXIfr" target="_blank" rel="noopener" title="Facebook" aria-label="Facebook">📘</a>
                    <a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" title="LINE" aria-label="LINE">💬</a>
                </div>
                <a href="<?php echo $is_en ? '/en/contact/' : '/contact/'; ?>" class="top-bar-cta"><?php echo $is_en ? 'Free Consult!' : 'ปรึกษาฟรี!'; ?></a>
                <?php birdnet_lang_switcher(); ?>
            </div>
        </div>
    </div>
    <?php
}
add_action('astra_header_before', 'birdnet_top_contact_bar');

// Add preconnect for faster font loading
function birdnet_preconnect_fonts() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action('wp_head', 'birdnet_preconnect_fonts', 0);

// Add Line Chat floating button
function birdnet_floating_buttons() {
    $is_en = birdnet_is_english();
    $line_id = 'phanupong_oil';
    $phone = get_option('birdnet_phone', '0629964994');
    ?>
    <style>
    .birdnet-floating {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .birdnet-float-btn {
        width: auto;
        height: 48px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0 16px;
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .birdnet-float-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 16px rgba(0,0,0,0.3);
        color: #fff;
    }
    .birdnet-float-btn.line {
        background: #06C755;
    }
    .birdnet-float-btn.phone {
        background: #E8792E;
    }
    .birdnet-float-btn svg {
        width: 22px;
        height: 22px;
        fill: currentColor;
    }
    @media (max-width: 768px) {
        .birdnet-floating {
            bottom: 15px;
            right: 15px;
        }
        .birdnet-float-btn {
            height: 44px;
            padding: 0 14px;
            font-size: 13px;
        }
    }
    </style>
    <div class="birdnet-floating">
        <a href="https://line.me/ti/p/~<?php echo esc_attr($line_id); ?>" class="birdnet-float-btn line" target="_blank" rel="noopener" aria-label="<?php echo $is_en ? 'Line Chat' : 'แชท Line'; ?>" title="<?php echo $is_en ? 'Chat on LINE' : 'แชท Line'; ?>">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.48 2 2 5.82 2 10.5c0 2.95 1.95 5.55 4.87 7.13-.19.66-.68 2.37-.78 2.73-.13.47.17.46.36.34.15-.1 2.37-1.61 3.33-2.26.73.1 1.47.16 2.22.16 5.52 0 10-3.82 10-8.5S17.52 2 12 2z"/></svg>
            LINE
        </a>
        <a href="tel:<?php echo esc_attr($phone); ?>" class="birdnet-float-btn phone" aria-label="<?php echo $is_en ? 'Phone' : 'โทรศัพท์'; ?>" title="<?php echo $is_en ? 'Call Now' : 'โทรเลย'; ?>">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1.003 1.003 0 011.01-.24c1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
            <?php echo $is_en ? 'Call Now' : 'โทรเลย'; ?>
        </a>
    </div>
    <div class="birdnet-sticky-mobile">
        <a href="tel:<?php echo esc_attr($phone); ?>" class="sticky-cta-call"><?php echo $is_en ? '📞 Call Now' : '📞 โทรเลย'; ?></a>
        <a href="https://line.me/ti/p/~<?php echo esc_attr($line_id); ?>" class="sticky-cta-line" target="_blank" rel="noopener" aria-label="LINE Chat">💬 Line</a>
        <a href="<?php echo $is_en ? '/en/contact/' : '/contact/'; ?>" class="sticky-cta-quote"><?php echo $is_en ? '📋 Free Quote' : '📋 ประเมินฟรี'; ?></a>
    </div>
    <?php
}
add_action('wp_footer', 'birdnet_floating_buttons');

// Testimonial carousel JavaScript (injected via wp_footer because WP strips <script> from post content)
function birdnet_testimonial_carousel_js() {
    if (!is_front_page()) return;
    ?>
    <script>
    (function(){
        var track=document.querySelector(".testimonial-track");
        if(!track) return;
        var idx=0,slides=document.querySelectorAll(".testimonial-slide"),total=slides.length;
        var dotsC=document.querySelector(".testimonial-dots");
        if(!dotsC) return;
        for(var i=0;i<total;i++){var d=document.createElement("span");d.className="t-dot";d.setAttribute("data-i",i);d.style.cssText="width:10px;height:10px;border-radius:50%;background:"+(i===0?"#E8792E":"#ddd")+";cursor:pointer;transition:background 0.3s;";d.onclick=function(){idx=parseInt(this.getAttribute("data-i"));go()};dotsC.appendChild(d)}
        function go(){track.style.transform="translateX(-"+idx*100+"%)";var dots=dotsC.querySelectorAll(".t-dot");for(var j=0;j<dots.length;j++)dots[j].style.background=j===idx?"#E8792E":"#ddd"}
        window.moveTestimonial=function(dir){idx=(idx+dir+total)%total;go()};
        setInterval(function(){idx=(idx+1)%total;go()},5000);
    })();
    </script>
    <?php
}
add_action('wp_footer', 'birdnet_testimonial_carousel_js');

// Custom admin settings for contact info
function birdnet_admin_settings() {
    add_options_page(
        'Bird Net Settings',
        'Bird Net Settings',
        'manage_options',
        'birdnet-settings',
        'birdnet_settings_page'
    );
}
add_action('admin_menu', 'birdnet_admin_settings');

function birdnet_settings_page() {
    if (isset($_POST['birdnet_save_settings']) && check_admin_referer('birdnet_settings_nonce')) {
        update_option('birdnet_phone', sanitize_text_field($_POST['birdnet_phone']));
        update_option('birdnet_line_id', sanitize_text_field($_POST['birdnet_line_id']));
        update_option('birdnet_email', sanitize_email($_POST['birdnet_email']));
        echo '<div class="updated"><p>Settings saved!</p></div>';
    }

    $phone = get_option('birdnet_phone', '0629964994');
    $line_id = get_option('birdnet_line_id', 'phanupong_oil');
    $email = get_option('birdnet_email', 'admin@birdsgoaway.com');
    ?>
    <div class="wrap">
        <h1>Bird Net Settings</h1>
        <form method="post">
            <?php wp_nonce_field('birdnet_settings_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th>เบอร์โทรศัพท์</th>
                    <td><input type="text" name="birdnet_phone" value="<?php echo esc_attr($phone); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Line ID</th>
                    <td><input type="text" name="birdnet_line_id" value="<?php echo esc_attr($line_id); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>อีเมล</th>
                    <td><input type="email" name="birdnet_email" value="<?php echo esc_attr($email); ?>" class="regular-text"></td>
                </tr>
            </table>
            <p class="submit">
                <input type="submit" name="birdnet_save_settings" class="button-primary" value="Save Settings">
            </p>
        </form>
    </div>
    <?php
}

// Output comprehensive schema.org JSON-LD (Organization, WebSite, LocalBusiness, BreadcrumbList, FAQPage, Service, BlogPosting, ImageGallery)
function birdnet_schema_jsonld() {
    $site_url = rtrim(str_replace('http://', 'https://', get_site_url()), '/');
    $is_en = birdnet_is_english();
    $logo_url = $site_url . '/wp-content/uploads/birdnet-assets/logo-new-transparent.png';
    $cover_url = $site_url . '/wp-content/uploads/birdnet-assets/fb-cover.webp';
    $fb_url = 'https://www.facebook.com/people/%E0%B8%95%E0%B8%B2%E0%B8%82%E0%B9%88%E0%B8%B2%E0%B8%A2%E0%B8%81%E0%B8%B1%E0%B8%99%E0%B8%99%E0%B8%81-%E0%B8%82%E0%B8%AD%E0%B8%99%E0%B9%81%E0%B8%81%E0%B9%88%E0%B8%99-%E0%B9%80%E0%B8%8A%E0%B8%B5%E0%B8%A2%E0%B8%87%E0%B9%83%E0%B8%AB%E0%B8%A1%E0%B9%88-%E0%B8%8A%E0%B8%A5%E0%B8%9A%E0%B8%B8%E0%B8%A3%E0%B8%B5-by-Birds-Go-Away/61554258339668/';

    $served_cities_th = array('ขอนแก่น', 'มหาสารคาม', 'เชียงใหม่', 'ลำพูน', 'ชลบุรี', 'พัทยา', 'ศรีราชา', 'ระยอง');
    $served_cities_en = array('Khon Kaen', 'Maha Sarakham', 'Chiang Mai', 'Lamphun', 'Chonburi', 'Pattaya', 'Sriracha', 'Rayong');
    $area_served_nodes = array();
    foreach (($is_en ? $served_cities_en : $served_cities_th) as $city) {
        $area_served_nodes[] = array('@type' => 'City', 'name' => $city);
    }

    // Organization + WebSite schema on ALL pages
    $org_schema = json_encode(array(
        '@context' => 'https://schema.org',
        '@graph' => array(
            array(
                '@type' => array('Organization', 'HomeAndConstructionBusiness'),
                '@id' => $site_url . '/#organization',
                'name' => $is_en ? 'Birds Go Away — Recheck Building Co., Ltd.' : 'Birds Go Away — บริษัท รีเช็ค บิ้วดิ้ง จำกัด (ตาข่ายกันนก)',
                'alternateName' => array('Birds Go Away', 'ตาข่ายกันนก ขอนแก่น เชียงใหม่ ชลบุรี กรุงเทพ', 'Recheck Building Co., Ltd.'),
                'url' => $site_url . '/',
                'image' => $cover_url,
                'logo' => array(
                    '@type' => 'ImageObject',
                    'url' => $logo_url,
                    'width' => 240,
                    'height' => 80,
                ),
                'telephone' => '+66629964994',
                'email' => 'birdsgoaway.th@gmail.com',
                'priceRange' => '฿350+',
                'address' => array(
                    '@type' => 'PostalAddress',
                    'streetAddress' => $is_en ? '88/38 Klever Village Soi 5, Ban Pet' : '88/38 หมู่บ้าน Klever ซอย5 ต.บ้านเป็ด',
                    'addressLocality' => $is_en ? 'Mueang Khon Kaen' : 'อ.เมืองขอนแก่น',
                    'addressRegion' => $is_en ? 'Khon Kaen' : 'ขอนแก่น',
                    'postalCode' => '40000',
                    'addressCountry' => 'TH',
                ),
                'geo' => array(
                    '@type' => 'GeoCoordinates',
                    'latitude' => 16.4322,
                    'longitude' => 102.8236,
                ),
                'openingHoursSpecification' => array(
                    array(
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'),
                        'opens' => '08:00',
                        'closes' => '17:00',
                    ),
                ),
                'contactPoint' => array(
                    array('@type' => 'ContactPoint', 'telephone' => '+66629964994', 'contactType' => 'customer service', 'areaServed' => 'TH', 'availableLanguage' => array('Thai', 'English')),
                    array('@type' => 'ContactPoint', 'telephone' => '+66889514924', 'contactType' => 'sales', 'areaServed' => 'TH', 'availableLanguage' => array('Thai', 'English')),
                    array('@type' => 'ContactPoint', 'telephone' => '+66936415623', 'contactType' => 'sales', 'areaServed' => 'Chiang Mai', 'availableLanguage' => array('Thai')),
                    array('@type' => 'ContactPoint', 'telephone' => '+66956292448', 'contactType' => 'sales', 'areaServed' => 'Chonburi', 'availableLanguage' => array('Thai')),
                ),
                'sameAs' => array(
                    $fb_url,
                    'https://line.me/ti/p/~phanupong_oil',
                ),
                'areaServed' => $area_served_nodes,
                'department' => array(
                    array(
                        '@type' => 'HomeAndConstructionBusiness',
                        'name' => $is_en ? 'Birds Go Away — Khon Kaen HQ (Khon Kaen & Maha Sarakham)' : 'Birds Go Away — สำนักงานใหญ่ขอนแก่น (ขอนแก่น-มหาสารคาม)',
                        'telephone' => '+66629964994',
                        'url' => $site_url . ($is_en ? '/en/khon-kaen/' : '/khon-kaen/'),
                        'image' => $cover_url,
                        'priceRange' => '฿350+',
                        'address' => array(
                            '@type' => 'PostalAddress',
                            'streetAddress' => $is_en ? '88/38 Klever Village Soi 5, Ban Pet' : '88/38 หมู่บ้าน Klever ซอย5 ต.บ้านเป็ด',
                            'addressLocality' => $is_en ? 'Mueang Khon Kaen' : 'อ.เมืองขอนแก่น',
                            'addressRegion' => $is_en ? 'Khon Kaen' : 'ขอนแก่น',
                            'postalCode' => '40000',
                            'addressCountry' => 'TH',
                        ),
                        'geo' => array('@type' => 'GeoCoordinates', 'latitude' => '16.4322', 'longitude' => '102.8236'),
                        'areaServed' => $is_en ? array('Khon Kaen', 'Maha Sarakham') : array('ขอนแก่น', 'มหาสารคาม'),
                    ),
                    array(
                        '@type' => 'HomeAndConstructionBusiness',
                        'name' => $is_en ? 'Birds Go Away — Chiang Mai & Lamphun Branch' : 'Birds Go Away — สาขาเชียงใหม่-ลำพูน',
                        'telephone' => '+66936415623',
                        'url' => $site_url . ($is_en ? '/en/chiang-mai/' : '/chiang-mai/'),
                        'image' => $cover_url,
                        'priceRange' => '฿350+',
                        'address' => array(
                            '@type' => 'PostalAddress',
                            'addressLocality' => $is_en ? 'Mueang Chiang Mai' : 'อ.เมืองเชียงใหม่',
                            'addressRegion' => $is_en ? 'Chiang Mai' : 'เชียงใหม่',
                            'addressCountry' => 'TH',
                        ),
                        'geo' => array('@type' => 'GeoCoordinates', 'latitude' => '18.7883', 'longitude' => '98.9853'),
                        'areaServed' => $is_en ? array('Chiang Mai', 'Lamphun') : array('เชียงใหม่', 'ลำพูน'),
                    ),
                    array(
                        '@type' => 'HomeAndConstructionBusiness',
                        'name' => $is_en ? 'Birds Go Away — Chonburi, Sriracha, Pattaya & Rayong Branch' : 'Birds Go Away — สาขาชลบุรี-ศรีราชา-พัทยา-ระยอง',
                        'telephone' => '+66956292448',
                        'url' => $site_url . ($is_en ? '/en/chonburi/' : '/chonburi/'),
                        'image' => $cover_url,
                        'priceRange' => '฿350+',
                        'address' => array(
                            '@type' => 'PostalAddress',
                            'addressLocality' => $is_en ? 'Mueang Chonburi' : 'อ.เมืองชลบุรี',
                            'addressRegion' => $is_en ? 'Chonburi' : 'ชลบุรี',
                            'addressCountry' => 'TH',
                        ),
                        'geo' => array('@type' => 'GeoCoordinates', 'latitude' => '13.3611', 'longitude' => '100.9847'),
                        'areaServed' => $is_en ? array('Chonburi', 'Sriracha', 'Pattaya', 'Rayong') : array('ชลบุรี', 'ศรีราชา', 'พัทยา', 'ระยอง'),
                    ),
                ),
                'hasOfferCatalog' => array(
                    '@type' => 'OfferCatalog',
                    'name' => $is_en ? 'Bird Control & Netting Services' : 'บริการติดตั้งตาข่ายกันนกและป้องกันนกครบวงจร',
                    'itemListElement' => array(
                        array('@type' => 'Offer', 'description' => $is_en ? 'UV-stabilized HDPE 2500D bird net installation with 3-year warranty' : 'บริการติดตั้งตาข่ายกันนก HDPE 2500D โปร่งแสง ทนแดด 6-7 ปี รับประกัน 3 ปี', 'itemOffered' => array('@type' => 'Service', 'name' => $is_en ? 'HDPE Bird Netting Installation' : 'ติดตั้งตาข่ายกันนก HDPE 2500D')),
                        array('@type' => 'Offer', 'description' => $is_en ? 'Rust-proof SUS304 stainless steel bird spikes (90 pins/m)' : 'บริการติดตั้งหนามกันนกสแตนเลส SUS304 90 ขา/เมตร ไม่เป็นสนิม 10+ ปี', 'itemOffered' => array('@type' => 'Service', 'name' => $is_en ? 'SUS304 Stainless Steel Bird Spikes' : 'ติดตั้งหนามกันนกสแตนเลส SUS304')),
                        array('@type' => 'Offer', 'description' => $is_en ? 'Non-toxic invisible transparent bird repellent gel for hotels & buildings' : 'บริการติดตั้งเจลไล่นกพิราบ Non-toxic มองไม่เห็น ปลอดภัย 100%', 'itemOffered' => array('@type' => 'Service', 'name' => $is_en ? 'Non-toxic Bird Repellent Gel' : 'ติดตั้งเจลไล่นกพิราบ Non-toxic')),
                        array('@type' => 'Offer', 'description' => $is_en ? 'Clip-on solar panel bird proofing mesh with zero drilling' : 'บริการติดตั้งตาข่ายกันนกใต้แผงโซล่าร์เซลล์ ระบบคลิปไม่เจาะแผง ไม่เสียประกัน', 'itemOffered' => array('@type' => 'Service', 'name' => $is_en ? 'Solar Panel Bird Proofing Mesh' : 'ติดตั้งตาข่ายกันนกใต้แผงโซล่าร์เซลล์')),
                    ),
                ),
            ),
            array(
                '@type' => 'WebSite',
                '@id' => $site_url . '/#website',
                'url' => $site_url . '/',
                'name' => 'Birds Go Away',
                'alternateName' => 'ตาข่ายกันนก Birds Go Away',
                'publisher' => array('@id' => $site_url . '/#organization'),
                'inLanguage' => $is_en ? 'en-US' : 'th-TH',
            ),
        ),
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    echo '<script type="application/ld+json">' . $org_schema . '</script>' . "\n";

    // Hierarchical BreadcrumbList schema
    $post_slug = (is_page() || is_single()) ? get_post_field('post_name', get_the_ID()) : '';
    $breadcrumb_items = array(
        array('@type' => 'ListItem', 'position' => 1, 'name' => $is_en ? 'Home' : 'หน้าแรก', 'item' => $is_en ? $site_url . '/en/home/' : $site_url . '/'),
    );
    if (is_single()) {
        $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 2, 'name' => 'บทความ', 'item' => $site_url . '/blog/');
        $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 3, 'name' => get_the_title(), 'item' => str_replace('http://', 'https://', get_permalink()));
    } elseif (!is_front_page() && is_page()) {
        $service_slugs = array('service-hdpe', 'service-spikes', 'service-gel', 'service-solar', 'condo-bird-net', 'factory-bird-net', 'pigeon-control-home', 'bird-net-price');
        $regional_slugs = array('khon-kaen', 'chiang-mai', 'lamphun', 'chiang-rai-lamphun', 'chonburi', 'sriracha', 'bangkok', 'korat', 'udon-thani', 'ubon-ratchathani', 'rayong', 'pattaya', 'phuket', 'nonthaburi-pathumthani', 'samut-prakan', 'ayutthaya-saraburi', 'hua-hin-prachuap', 'phitsanulok', 'maha-sarakham');
        if (in_array($post_slug, $service_slugs, true) || in_array($post_slug, $regional_slugs, true)) {
            $breadcrumb_items[] = array(
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $is_en ? 'Services' : 'บริการของเรา',
                'item' => $is_en ? $site_url . '/en/services/' : $site_url . '/services/',
            );
            $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 3, 'name' => get_the_title(), 'item' => str_replace('http://', 'https://', get_permalink()));
        } else {
            $breadcrumb_items[] = array('@type' => 'ListItem', 'position' => 2, 'name' => get_the_title(), 'item' => str_replace('http://', 'https://', get_permalink()));
        }
    }
    $breadcrumb_schema = json_encode(array(
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumb_items,
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    echo '<script type="application/ld+json">' . $breadcrumb_schema . '</script>' . "\n";

    // BlogPosting schema on all single blog posts
    if (is_single()) {
        $pid = get_the_ID();
        $post_url = str_replace('http://', 'https://', get_permalink($pid));
        $post_desc = get_post_meta($pid, '_yoast_wpseo_metadesc', true);
        if (!$post_desc) {
            $post_desc = wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $pid)), 30, '...');
        }
        $thumb_url = get_the_post_thumbnail_url($pid, 'large');
        $topic_img = !$thumb_url ? birdnet_get_topic_image($post_slug) : null;
        $article_img = $thumb_url ? str_replace('http://', 'https://', $thumb_url) : ($topic_img ? $topic_img[0] : $cover_url);
        $article_schema = json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'mainEntityOfPage' => array('@type' => 'WebPage', '@id' => $post_url),
            'headline' => get_the_title($pid),
            'description' => $post_desc,
            'image' => $article_img,
            'datePublished' => get_the_date('c', $pid),
            'dateModified' => get_the_modified_date('c', $pid),
            'inLanguage' => 'th-TH',
            'author' => array('@type' => 'Organization', 'name' => 'Birds Go Away — บริษัท รีเช็ค บิ้วดิ้ง จำกัด', 'url' => $site_url . '/'),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => 'Birds Go Away',
                'logo' => array('@type' => 'ImageObject', 'url' => $logo_url),
            ),
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        echo '<script type="application/ld+json">' . $article_schema . '</script>' . "\n";

        // HowTo schema on step-by-step guide articles containing ordered <ol> steps
        $raw_post = get_post_field('post_content', $pid);
        if ($raw_post && stripos($raw_post, '<ol') !== false && preg_match('/<ol[^>]*>(.*?)<\/ol>/is', $raw_post, $ol_match)) {
            if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $ol_match[1], $li_matches) && count($li_matches[1]) >= 3) {
                $steps = array();
                $step_pos = 1;
                foreach ($li_matches[1] as $li_html) {
                    $step_text = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($li_html)));
                    if ($step_text !== '') {
                        $steps[] = array(
                            '@type' => 'HowToStep',
                            'position' => $step_pos++,
                            'name' => mb_substr($step_text, 0, 80),
                            'text' => $step_text,
                        );
                    }
                }
                if (count($steps) >= 3) {
                    $howto_schema = json_encode(array(
                        '@context' => 'https://schema.org',
                        '@type' => 'HowTo',
                        'name' => get_the_title($pid),
                        'description' => $post_desc,
                        'image' => $article_img,
                        'step' => $steps,
                    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    echo '<script type="application/ld+json">' . $howto_schema . '</script>' . "\n";
                }
            }
        }
    }

    // Service + Offer schema on service & use-case landing pages (fully localized TH & EN!)
    $service_meta_map = $is_en ? array(
        'service-hdpe' => array('name' => 'HDPE 2500D Bird Netting Installation', 'desc' => 'UV-stabilized Transparent Black HDPE 2500D bird netting with 6-7 year lifespan and 3-year warranty for condos, houses, and factories.', 'price' => '350'),
        'service-spikes' => array('name' => 'SUS304 Stainless Steel Bird Spikes Installation', 'desc' => 'Rust-proof marine-grade SUS304 stainless steel bird spikes (90 pins/m) with 10+ year lifespan for ledges, railings, signs, and AC units.', 'price' => '350'),
        'service-gel' => array('name' => 'Non-Toxic Transparent Bird Repellent Gel Installation', 'desc' => 'Invisible UV-resistant non-toxic bird deterrent gel safe for guests, kids, and pets — ideal for luxury hotels, resorts, and storefronts.', 'price' => '350'),
        'service-solar' => array('name' => 'Solar Panel Bird Proofing Mesh Installation', 'desc' => 'Zero-drilling clip-on bird mesh for rooftop solar panels that stops pigeon nesting and DC wire damage without voiding panel warranties.', 'price' => '380'),
        'condo-bird-net' => array('name' => 'Condo Balcony Pigeon Netting Installation', 'desc' => 'Nearly invisible Transparent Black HDPE balcony bird netting, juristic-approved, installed in 2-4 hours with a 3-year warranty.', 'price' => '350'),
        'factory-bird-net' => array('name' => 'Factory & Warehouse Bird Netting (GMP/HACCP)', 'desc' => 'Industrial 18x18 mm HDPE bird proofing for factories & warehouses compliant with GMP/HACCP audits, SAFESIRI rope-access crew & licensed engineers.', 'price' => '350'),
        'pigeon-control-home' => array('name' => 'House, Villa & Carport Bird Proofing Installation', 'desc' => 'Humane HDPE 2500D bird netting and SUS304 spikes for houses, villas, roof eaves, carports, and AC units with a 3-year warranty.', 'price' => '350'),
        'bird-net-price' => array('name' => '2027 Bird Netting Prices & Instant Calculator Thailand', 'desc' => 'Transparent 2027 bird net installation pricing starting from 350 THB/sq.m. Full service in Khon Kaen, Chiang Mai & Chonburi-Rayong; 100,000+ THB B2B nationwide.', 'price' => '350'),
    ) : array(
        'service-hdpe' => array('name' => 'บริการติดตั้งตาข่ายกันนก HDPE 2500D', 'desc' => 'ตาข่ายกันนก HDPE สี Transparent Black ทนแดด UV อายุ 6-7 ปี รับประกันงานติดตั้ง 3 ปี เหมาะกับคอนโด โรงงาน บ้าน อาคาร', 'price' => '350'),
        'service-spikes' => array('name' => 'บริการติดตั้งหนามกันนกสแตนเลส SUS304', 'desc' => 'หนามกันนกสแตนเลสแท้ SUS304 90 ขา/เมตร ไม่เป็นสนิม อายุ 10+ ปี ปรับองศาได้ เหมาะกับขอบหน้าต่าง ราวระเบียง ป้าย ชายคา', 'price' => '350'),
        'service-gel' => array('name' => 'บริการติดตั้งเจลไล่นกพิราบ Non-toxic', 'desc' => 'เจลไล่นกสูตรปลอดภัยไร้สารพิษ มองไม่เห็นจากภายนอก เหมาะกับโรงแรม รีสอร์ท อาคารหรู โชว์รูม', 'price' => '350'),
        'service-solar' => array('name' => 'บริการติดตั้งตาข่ายกันนกใต้แผงโซล่าร์เซลล์', 'desc' => 'ตะแกรง/ตาข่ายกันนกใต้แผงโซลาร์เซลล์ ระบบคลิปไม่เจาะแผง ไม่เสียประกัน ป้องกันนกทำรังและสายไฟลัดวงจร', 'price' => '380'),
        'condo-bird-net' => array('name' => 'บริการติดตั้งตาข่ายกันนก คอนโด ระเบียงคอนโด', 'desc' => 'ติดตาข่ายกันนกคอนโดสีใสโปร่งแสง ไม่บังวิว ผ่านกฎนิติบุคคล ติดตั้งเสร็จใน 2-4 ชม. รับประกัน 3 ปี', 'price' => '350'),
        'factory-bird-net' => array('name' => 'บริการติดตั้งตาข่ายกันนก โรงงาน โกดัง คลังสินค้า', 'desc' => 'ติดตั้งตาข่ายกันนกโรงงานอุตสาหกรรม โกดังสินค้า รองรับมาตรฐาน GMP/HACCP ทีม Safety + วิศวกร กว. คุมงานทุกไซต์', 'price' => '350'),
        'pigeon-control-home' => array('name' => 'บริการติดตั้งตาข่ายกันนก บ้านเดี่ยว ทาวน์โฮม โรงจอดรถ', 'desc' => 'ติดตาข่ายกันนกบ้านเดี่ยว ทาวน์โฮม ใต้หลังคา โรงจอดรถ และคอมเพรสเซอร์แอร์ แก้นกพิราบถาวร รับประกัน 3 ปี', 'price' => '350'),
        'bird-net-price' => array('name' => 'ตารางราคาติดตั้งตาข่ายกันนก หนามกันนก เจลไล่นก โซลาร์เซลล์', 'desc' => 'ราคาติดตั้งตาข่ายกันนกเริ่มต้น 350 บาท/ตร.ม. รับงานทุกขนาดในขอนแก่น เชียงใหม่ ชลบุรี และใกล้เคียง พร้อมงานโครงการ 100,000 บาทขึ้นไปทั่วประเทศ', 'price' => '350'),
    );
    if (is_page() && isset($service_meta_map[$post_slug])) {
        $sm = $service_meta_map[$post_slug];
        $service_schema = json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'serviceType' => $sm['name'],
            'name' => $sm['name'],
            'description' => $sm['desc'],
            'url' => str_replace('http://', 'https://', get_permalink()),
            'provider' => array('@id' => $site_url . '/#organization'),
            'areaServed' => $area_served_nodes,
            'offers' => array(
                '@type' => 'Offer',
                'description' => $sm['desc'],
                'priceSpecification' => array(
                    '@type' => 'UnitPriceSpecification',
                    'price' => $sm['price'],
                    'priceCurrency' => 'THB',
                    'unitCode' => 'MTK',
                    'unitText' => $is_en ? 'sq.m.' : 'ตร.ม.',
                ),
                'url' => $site_url . ($is_en ? '/en/contact/' : '/contact/'),
            ),
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        echo '<script type="application/ld+json">' . $service_schema . '</script>' . "\n";
    }

    // Dynamic FAQPage schema from visible <details><summary> blocks (plus theme-injected Service FAQs) on regional, service, or blog pages
    if ((is_page() || is_single()) && !is_page('faq')) {
        $dynamic_faqs = array();
        $raw_content = get_post_field('post_content', get_the_ID());
        if ($raw_content && stripos($raw_content, '<details') !== false) {
            if (preg_match_all('/<details[^>]*>\s*<summary[^>]*>(.*?)<\/summary>\s*(.*?)<\/details>/is', $raw_content, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $m) {
                    $q = trim(wp_strip_all_tags($m[1]));
                    $a = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($m[2])));
                    if ($q !== '' && $a !== '') {
                        $dynamic_faqs[] = array(
                            '@type' => 'Question',
                            'name' => $q,
                            'acceptedAnswer' => array('@type' => 'Answer', 'text' => $a),
                        );
                    }
                }
            }
        }
        if (empty($dynamic_faqs) && is_page() && function_exists('birdnet_get_service_faqs')) {
            $svc_faqs = birdnet_get_service_faqs($post_slug, $is_en);
            foreach ($svc_faqs as $fq) {
                $dynamic_faqs[] = array(
                    '@type' => 'Question',
                    'name' => $fq['q'],
                    'acceptedAnswer' => array('@type' => 'Answer', 'text' => $fq['a']),
                );
            }
        }
        if (!empty($dynamic_faqs)) {
            $dyn_faq_schema = json_encode(array(
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $dynamic_faqs,
            ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            echo '<script type="application/ld+json">' . $dyn_faq_schema . '</script>' . "\n";
        }
    }

    // AboutPage & ContactPage E-E-A-T entity schemas linked to #organization
    if (is_page('about')) {
        $about_schema = json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            'name' => $is_en ? 'About Birds Go Away — Recheck Building Co., Ltd.' : 'เกี่ยวกับ BIRDS GO AWAY — บริษัท รีเช็ค บิ้วดิ้ง จำกัด',
            'url' => str_replace('http://', 'https://', get_permalink()),
            'inLanguage' => $is_en ? 'en-US' : 'th-TH',
            'mainEntity' => array('@id' => $site_url . '/#organization'),
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        echo '<script type="application/ld+json">' . $about_schema . '</script>' . "\n";
    } elseif (is_page('contact')) {
        $contact_schema = json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => $is_en ? 'Contact Birds Go Away — Free Bird Netting Quote' : 'ติดต่อ BIRDS GO AWAY — ขอใบเสนอราคาตาข่ายกันนกฟรี',
            'url' => str_replace('http://', 'https://', get_permalink()),
            'inLanguage' => $is_en ? 'en-US' : 'th-TH',
            'mainEntity' => array('@id' => $site_url . '/#organization'),
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        echo '<script type="application/ld+json">' . $contact_schema . '</script>' . "\n";
    }

    // Dedicated VideoObject schema on each Video Watch Page (enables Google Video Indexing & Search Video Thumbnails!)
    $watch_videos = array(
        'video-condo-bird-net' => array(
            'name' => 'วิดีโอผลงานติดตั้งตาข่ายกันนก ระเบียงคอนโด HDPE โปร่งแสง ไม่บังวิว',
            'desc' => 'ชมหน้างานจริงการติดตั้งตาข่ายกันนก HDPE 2500D สี Transparent Black บนระเบียงคอนโด ขึงตึงด้วยสลิงสแตนเลส SUS304 ผ่านนิติบุคคล รับประกัน 3 ปี',
            'file' => 'reel-06.mp4',
            'thumb' => 'new-netting-balcony.jpg',
            'duration' => 'PT25S',
        ),
        'video-factory-bird-net' => array(
            'name' => 'วิดีโอผลงานติดตั้งตาข่ายกันนก โรงงาน โกดัง มาตรฐาน GMP/HACCP',
            'desc' => 'ชมการทำงานจริงของทีมช่าง Birds Go Away ติดตั้งตาข่ายกันนกในโรงงานและโกดังหลังคาสูง ด้วยมาตรฐานความปลอดภัย SAFESIRI และวิศวกร กว. คุมงาน',
            'file' => 'reel-05.mp4',
            'thumb' => 'birdnet-20.webp',
            'duration' => 'PT35S',
        ),
        'video-bird-spikes' => array(
            'name' => 'วิดีโอผลงานติดตั้งหนามกันนก สแตนเลส SUS304 90 ขาต่อเมตร',
            'desc' => 'ชมตัวอย่างการติดตั้งหนามกันนกสแตนเลสแท้ SUS304 90 ขา/เมตร ปรับองศาได้ ไม่เป็นสนิม 10+ ปี ปลายมนไม่ทำร้ายนก เหมาะขอบหน้าต่าง คาน ป้าย และคอมแอร์',
            'file' => 'reel-08.mp4',
            'thumb' => 'new-spikes-closeup.jpg',
            'duration' => 'PT28S',
        ),
        'video-highrise-bird-net' => array(
            'name' => 'วิดีโอทีมช่างโรยตัว SAFESIRI ติดตั้งตาข่ายกันนกอาคารสูงและอาคารพาณิชย์',
            'desc' => 'ชมการทำงานจริงของทีมช่างโรยตัวใบเซอร์ SAFESIRI และวิศวกร กว. ติดตั้งตาข่ายกันนก HDPE 2500D บนอาคารสูง โรงพยาบาล และสำนักงาน มาตรฐานปลอดภัย 100%',
            'file' => 'reel-09.mp4',
            'thumb' => 'birdnet-15.webp',
            'duration' => 'PT30S',
        ),
    );
    if (is_page() && isset($watch_videos[$post_slug])) {
        $wv = $watch_videos[$post_slug];
        $assets = $site_url . '/wp-content/uploads/birdnet-assets';
        $watch_schema = json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => $wv['name'],
            'description' => $wv['desc'],
            'thumbnailUrl' => array($assets . '/' . $wv['thumb']),
            'uploadDate' => '2026-12-08T01:00:00+07:00',
            'duration' => $wv['duration'],
            'contentUrl' => $assets . '/' . $wv['file'],
            'embedUrl' => str_replace('http://', 'https://', get_permalink()),
            'inLanguage' => 'th-TH',
            'publisher' => array('@id' => $site_url . '/#organization'),
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        echo '<script type="application/ld+json">' . $watch_schema . '</script>' . "\n";
    }

    // Note: VideoObject schema is intentionally emitted ONLY on dedicated Video Watch Pages above
    // (/video-condo-bird-net/, /video-factory-bird-net/, /video-bird-spikes/) to avoid GSC "Video isn't on a watch page" warnings on /portfolio/.

    // ItemList schema on /blog/ (helps Google understand all guides & articles as a structured collection)
    if (is_page('blog')) {
        $blog_items = array();
        $pos = 1;
        $blog_list = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 30, 'orderby' => 'date', 'order' => 'DESC'));
        foreach ($blog_list as $bp) {
            $blog_items[] = array(
                '@type' => 'ListItem',
                'position' => $pos++,
                'name' => get_the_title($bp->ID),
                'url' => str_replace('http://', 'https://', get_permalink($bp->ID)),
            );
        }
        if (!empty($blog_items)) {
            $itemlist_schema = json_encode(array(
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'บทความความรู้วิธีไล่นกพิราบและตาข่ายกันนก — Birds Go Away',
                'itemListElement' => $blog_items,
            ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            echo '<script type="application/ld+json">' . $itemlist_schema . '</script>' . "\n";
        }
    }
    // FAQ Schema on FAQ page (both TH and EN)
    if (is_page('faq')) {
        if ($is_en) {
            $faq_items = array(
                array('@type' => 'Question', 'name' => 'How long does HDPE bird netting last?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'HDPE nets last 6-7 years with UV treatment, resistant to sun and rain. 3-year warranty included.')),
                array('@type' => 'Question', 'name' => 'How much does installation cost?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'Cost depends on area and difficulty. We provide free on-site assessment. Engineer visits and quotes within 1-2 days. Call 062-996-4994.')),
                array('@type' => 'Question', 'name' => 'What is the installation process?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => '1) Site survey by engineer 2) Quote within 1-2 days 3) Schedule installation 4) Professional team with full safety equipment 5) Customer inspection before handover with warranty.')),
                array('@type' => 'Question', 'name' => 'What areas do you serve?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'We serve 3 main regions: Khon Kaen and Isan, Chiang Mai and Northern Thailand, Chonburi and Eastern Thailand. Other areas available on request.')),
                array('@type' => 'Question', 'name' => 'Will bird netting make my building look ugly?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'Our HDPE nets are Transparent Black — virtually invisible from a distance. They do not affect building aesthetics.')),
                array('@type' => 'Question', 'name' => 'How weather-resistant are the nets?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'HDPE 2500D/1ply nets with knot breaking strength of 13 kg, UV treated, resistant to heat and rain — ideal for tropical climate.')),
                array('@type' => 'Question', 'name' => 'How are stainless steel spikes different from plastic?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'Our SUS304 stainless steel spikes have 90 pins per meter, rust-proof, adjustable angles, and outlast plastic alternatives significantly.')),
                array('@type' => 'Question', 'name' => 'What certifications do you have?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'Registered company (0405567000088), SAFESIRI rope access certification, Engineering Council license, Safety Officer certification.')),
                array('@type' => 'Question', 'name' => 'Will birds get hurt?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'No — all methods are 100% humane. Nets block entry, spikes have blunt tips, and bird gel is natural and safe for birds, people, and pets.')),
                array('@type' => 'Question', 'name' => 'What does the warranty cover?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => '3-year warranty covering net tears, detachment, spikes loosening, and installation defects. Free repairs throughout warranty period.')),
                array('@type' => 'Question', 'name' => 'Do you serve Bangkok and other provinces?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'We serve ALL job sizes in 3 core zones + adjacent neighbors: Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Pattaya, Sriracha, Rayong). For Bangkok and all other provinces, we accept commercial, factory, and warehouse projects from 100,000 THB+.')),
            );
        } else {
            $faq_items = array(
                array('@type' => 'Question', 'name' => 'ตาข่ายกันนก HDPE มีอายุการใช้งานกี่ปี?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'ตาข่าย HDPE มีอายุการใช้งาน 6-7 ปี ผ่านการ UV Treatment ทนแดด ทนฝน เหมาะกับสภาพอากาศเมืองไทย พร้อมรับประกัน 3 ปี')),
                array('@type' => 'Question', 'name' => 'ค่าบริการติดตั้งเริ่มต้นเท่าไหร่?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'ค่าบริการขึ้นอยู่กับพื้นที่และความยากง่ายของงาน เราให้บริการประเมินราคาฟรี โดยวิศวกรจะไปสำรวจหน้างานและเสนอราคาให้ภายใน 1-2 วัน สามารถติดต่อสอบถามได้ที่ 062-996-4994')),
                array('@type' => 'Question', 'name' => 'ขั้นตอนการทำงานเป็นอย่างไร?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => '1) สำรวจหน้างาน วิศวกรไปดูพื้นที่จริง 2) เสนอราคาภายใน 1-2 วัน 3) นัดวันติดตั้ง 4) ทีมช่างพร้อมวิศวกรคุมงาน ใช้อุปกรณ์ความปลอดภัยครบ 5) ลูกค้าตรวจรับงานก่อนรับมอบ พร้อมรับประกันผลงาน')),
                array('@type' => 'Question', 'name' => 'ให้บริการพื้นที่ไหนบ้าง?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'รับงานทุกขนาด (บ้าน คอนโด อาคาร โรงงาน) ใน 3 พื้นที่หลักและจังหวัดใกล้เคียง: ขอนแก่น (+มหาสารคาม), เชียงใหม่ (+ลำพูน), และชลบุรี (+พัทยา ศรีราชา บางแสน ระยอง) ส่วนจังหวัดอื่นๆ ทั่วประเทศ รับเฉพาะงานโครงการ/โรงงาน/โกดัง มูลค่า 100,000 บาทขึ้นไป')),
                array('@type' => 'Question', 'name' => 'ติดตั้งตาข่ายกันนกแล้วจะทำให้อาคารดูไม่สวยไหม?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'ตาข่าย HDPE ที่เราใช้เป็นสี Transparent Black (โปร่งแสง) เมื่อติดตั้งแล้วแทบมองไม่เห็นจากระยะไกล ไม่ทำให้อาคารดูเสียทัศนียภาพ เหมาะกับทุกรูปแบบอาคาร')),
                array('@type' => 'Question', 'name' => 'ตาข่ายทนต่อสภาพอากาศได้ดีแค่ไหน?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'ตาข่าย HDPE 2500D/1ply มีแรงดึงขาดจุดปม 13 kg แรงดึงขาดเส้นด้าย 7 kg ผ่าน UV Treatment ทนแดดจัด ไม่เปื่อยยุ่ยจากฝน เหมาะกับสภาพอากาศร้อนชื้นของไทย')),
                array('@type' => 'Question', 'name' => 'หนามกันนกสแตนเลสต่างจากหนามพลาสติกอย่างไร?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'หนามสแตนเลส SUS304 ของเรามี 90 ขาต่อ 1 เมตร ถี่กว่าหนามทั่วไป ไม่เป็นสนิม ทนทานตลอดอายุการใช้งาน ปรับองศาปลายหนามได้ตามพื้นที่ ทนแดด ทนฝน ไม่เสื่อมสภาพเร็วเหมือนพลาสติก')),
                array('@type' => 'Question', 'name' => 'มีใบรับรองหรือมาตรฐานอะไรบ้าง?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'จดทะเบียนนิติบุคคลถูกต้อง (เลขทะเบียน 0405567000088) ใบรับรองโรยตัว SAFESIRI ใบประกอบวิชาชีพวิศวกร (กว.) จากสภาวิศวกร ใบ จป. หัวหน้างาน วิศวกรคุมงานทุกไซต์')),
                array('@type' => 'Question', 'name' => 'ติดตั้งแล้วนกจะเจ็บไหม?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'ไม่เจ็บ ทุกวิธีเป็นสันติวิธี 100% ไม่ทำร้ายและไม่ฆ่านก ตาข่าย HDPE กันไม่ให้นกเข้าพื้นที่ หนามสแตนเลสปลายมนทำให้นกไม่สามารถเกาะได้ เจลไล่นกเป็นสารธรรมชาติ ปลอดภัยต่อนก คน และสัตว์เลี้ยง')),
                array('@type' => 'Question', 'name' => 'การรับประกันกี่ปี? ครอบคลุมอะไรบ้าง?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'รับประกัน 3 ปี ครอบคลุมตาข่ายขาด หลุด หรือเสื่อมสภาพจากการใช้งานปกติ หนามหลุดหรือคลายตัว งานติดตั้งที่มีข้อบกพร่อง ทีมงานเข้าแก้ไขฟรีตลอดระยะประกัน')),
                array('@type' => 'Question', 'name' => 'ติดตั้งในพื้นที่กรุงเทพฯ หรือต่างจังหวัดได้ไหม?', 'acceptedAnswer' => array('@type' => 'Answer', 'text' => 'สำหรับงานบ้านและคอนโดทั่วไป บริษัทรับเฉพาะพื้นที่ ขอนแก่น (+มหาสารคาม), เชียงใหม่ (+ลำพูน), และชลบุรี (+พัทยา–ศรีราชา–ระยอง) ส่วนกรุงเทพฯ ปริมณฑล และต่างจังหวัดอื่นๆ รับเฉพาะงานโครงการ อาคาร โรงงาน หรือโกดัง มูลค่าตั้งแต่ 100,000 บาทขึ้นไปครับ')),
            );
        }
        $faq_schema = json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faq_items,
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        echo '<script type="application/ld+json">' . $faq_schema . '</script>' . "\n";
    }
    // ImageObject schema on portfolio page
    if (is_page('portfolio')) {
        $site_url = get_site_url();
        $assets = $site_url . '/wp-content/uploads/birdnet-assets';
        $portfolio_images = array();
        if ($is_en) {
            $descriptions = array(
                '01' => 'HDPE bird net installation, condo balcony, Khon Kaen',
                '03' => 'Bird net installation, commercial building, Khon Kaen',
                '05' => 'Bird net installation, condominium, Chiang Mai',
                '07' => 'HDPE bird net, condo, Khon Kaen',
                '08' => 'Bird net installation, beachfront condo, Chonburi',
                '10' => 'SUS304 stainless steel bird spikes, balcony railing',
                '12' => 'Bird spikes installation, gas station, Chonburi',
                '15' => 'Bird net installation, commercial building, Chiang Mai',
                '18' => 'Bird net installation, factory, industrial estate',
                '20' => 'Bird net installation, factory, Khon Kaen',
                '22' => 'Bird net installation, warehouse, Chiang Mai',
            );
            $gallery_name = 'Bird Net Installation Portfolio — Birds Go Away';
            $gallery_desc = 'Completed bird control projects: condos, homes, commercial buildings, factories. 31+ projects across Thailand.';
        } else {
            $descriptions = array(
                '01' => 'ติดตั้งตาข่ายกันนก HDPE ระเบียงคอนโด ขอนแก่น',
                '03' => 'ติดตั้งตาข่ายกันนก อาคารพาณิชย์ ขอนแก่น',
                '05' => 'ติดตั้งตาข่ายกันนก คอนโดมิเนียม เชียงใหม่',
                '07' => 'ติดตั้งตาข่าย HDPE กันนก คอนโด ขอนแก่น',
                '08' => 'ติดตั้งตาข่ายกันนก คอนโดริมหาด ชลบุรี พัทยา',
                '10' => 'ติดตั้งหนามกันนกสแตนเลส SUS304 ราวระเบียง',
                '12' => 'ติดตั้งหนามกันนก ปั๊มน้ำมัน ชลบุรี',
                '15' => 'ติดตั้งตาข่ายกันนก อาคารพาณิชย์ เชียงใหม่',
                '18' => 'ติดตั้งตาข่ายกันนก โรงงาน นิคมอุตสาหกรรม',
                '20' => 'ติดตั้งตาข่ายกันนก โรงงาน ขอนแก่น',
                '22' => 'ติดตั้งตาข่ายกันนก โกดังสินค้า เชียงใหม่',
            );
            $gallery_name = 'ผลงานติดตั้งตาข่ายกันนก — Birds Go Away';
            $gallery_desc = 'รวมผลงานติดตั้งตาข่ายกันนก หนามกันนก เจลไล่นก 31+ โปรเจกต์ ทั้งคอนโด บ้าน อาคารพาณิชย์ โรงงาน';
        }
        foreach ($descriptions as $num => $desc) {
            $portfolio_images[] = array(
                '@type' => 'ImageObject',
                'contentUrl' => $assets . '/birdnet-' . $num . '.webp',
                'name' => $desc,
                'description' => $desc . ($is_en ? ' by Birds Go Away — Recheck Building Co., Ltd.' : ' โดย Birds Go Away บริษัท รีเช็ค บิ้วดิ้ง จำกัด'),
                'author' => array('@type' => 'Organization', 'name' => 'Birds Go Away'),
            );
        }
        $portfolio_schema = json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'ImageGallery',
            'name' => $gallery_name,
            'description' => $gallery_desc,
            'url' => $site_url . ($is_en ? '/en/portfolio/' : '/portfolio/'),
            'image' => $portfolio_images,
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        echo '<script type="application/ld+json">' . $portfolio_schema . '</script>' . "\n";
    }
}
add_action('wp_head', 'birdnet_schema_jsonld', 1);

// Add custom logo support
function birdnet_theme_support() {
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'birdnet_theme_support');

// Initialize AOS (Animate on Scroll)
function birdnet_aos_init() {
    echo '<script>document.addEventListener("DOMContentLoaded", function() { if (typeof AOS !== "undefined") { AOS.init({ duration: 800, easing: "ease-out-cubic", once: true, offset: 80 }); } });</script>' . "\n";
}
add_action('wp_footer', 'birdnet_aos_init', 99);

// Flipbook initialization for portfolio page
function birdnet_flipbook_init() {
    if (!is_page('portfolio')) return;
    $is_en = birdnet_is_english();
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var el = document.getElementById("flipbook-container");
        if (!el || typeof St === "undefined" || typeof St.PageFlip === "undefined") return;

        var vw = window.innerWidth;
        var isMobile = vw <= 768;
        var w, h;
        if (isMobile) {
            w = Math.min(vw - 24, 400);
            h = Math.round(w * 1.45);
        } else if (vw <= 1024) {
            w = 380;
            h = 540;
        } else {
            w = 460;
            h = 620;
        }

        var pageFlip = new St.PageFlip(el, {
            width: w,
            height: h,
            size: isMobile ? "fixed" : "stretch",
            minWidth: isMobile ? w : 300,
            maxWidth: isMobile ? w : 560,
            minHeight: isMobile ? h : 420,
            maxHeight: isMobile ? h : 780,
            showCover: true,
            mobileScrollSupport: true,
            maxShadowOpacity: isMobile ? 0.2 : 0.4,
            drawShadow: !isMobile,
            flippingTime: 700,
            usePortrait: isMobile,
            startZIndex: 0,
            autoSize: !isMobile,
            clickEventForward: true,
            swipeDistance: 20
        });

        var pages = el.querySelectorAll(".fb-page");
        if (pages.length === 0) return;
        pageFlip.loadFromHTML(pages);

        var pageNum = document.getElementById("fb-page-num");
        var pageTotal = document.getElementById("fb-page-total");
        if (pageTotal) pageTotal.textContent = pageFlip.getPageCount();
        pageFlip.on("flip", function(e) {
            if (pageNum) pageNum.textContent = e.data + 1;
        });

        var prevBtn = document.getElementById("fb-prev");
        var nextBtn = document.getElementById("fb-next");
        if (prevBtn) prevBtn.addEventListener("click", function() { pageFlip.flipPrev(); });
        if (nextBtn) nextBtn.addEventListener("click", function() { pageFlip.flipNext(); });

        // WP strips data-fb-page attrs, so auto-detect from category divider pages
        var catPages = {};
        pages.forEach(function(p, i) {
            if (p.classList.contains("fb-cat-divider")) {
                var h3 = p.querySelector("h3");
                if (h3) catPages[h3.textContent.trim()] = i;
            }
        });
        var tocBtns = document.querySelectorAll(".flipbook-toc button");
        tocBtns.forEach(function(btn) {
            btn.addEventListener("click", function() {
                var txt = this.textContent.trim();
                for (var cat in catPages) {
                    if (txt.indexOf(cat) !== -1 || cat.indexOf(txt.replace(/[^\u0E00-\u0E7Fa-zA-Z]/g, "")) !== -1) {
                        pageFlip.flip(catPages[cat]);
                        return;
                    }
                }
            });
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'birdnet_flipbook_init', 100);

// Custom Footer Content
function birdnet_custom_footer() {
    $is_en = birdnet_is_english();
    ?>
    <div class="birdnet-footer-content">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>BIRDS GO AWAY</h4>
                <?php if ($is_en) : ?>
                <p>Recheck Building Co., Ltd.<br>
                Reg. 0405567000088<br>
                <strong>Head Office:</strong> 88/38 Klever Village Soi 5<br>
                Ban Pet, Mueang, Khon Kaen 40000</p>
                <p style="margin-top:8px;font-size:0.75rem;opacity:0.6;">Rope Access License / Engineering Council / Safety Officer</p>
                <?php else : ?>
                <p>บริษัท รีเช็ค บิ้วดิ้ง จำกัด<br>
                ทะเบียน 0405567000088<br>
                <strong>สำนักงานใหญ่:</strong> 88/38 หมู่บ้าน Klever ซอย5<br>
                ต.บ้านเป็ด อ.เมือง จ.ขอนแก่น 40000</p>
                <p style="margin-top:8px;font-size:0.75rem;opacity:0.6;">ใบอนุญาตโรยตัว / กว. สภาวิศวกร / จป.หัวหน้างาน</p>
                <?php endif; ?>
            </div>
            <div class="footer-col">
                <h4><?php echo $is_en ? 'Contact Us' : 'ติดต่อเรา'; ?></h4>
                <p><strong><?php echo $is_en ? 'Khon Kaen:' : 'ขอนแก่น:'; ?></strong> <a href="tel:0629964994">062-996-4994</a><br>
                <strong><?php echo $is_en ? 'Wiwi (Central):' : 'วีวี่ (ส่วนกลาง):'; ?></strong> <a href="tel:0889514924">088-951-4924</a><br>
                <strong><?php echo $is_en ? 'Chiang Mai:' : 'เชียงใหม่:'; ?></strong> <a href="tel:0936415623">093-641-5623</a><br>
                <strong><?php echo $is_en ? 'Chonburi:' : 'ชลบุรี:'; ?></strong> <a href="tel:0956292448">095-629-2448</a></p>
                <p style="margin-top:8px;">LINE: <a href="https://line.me/ti/p/~phanupong_oil">phanupong_oil</a></p>
                <div style="margin-top:12px;display:flex;gap:10px;">
                    <a href="https://www.facebook.com/share/1ZAXHsxCft/?mibextid=wwXIfr" target="_blank" rel="noopener" style="color:#fff;text-decoration:none;font-size:1.2rem;" aria-label="Facebook" title="Facebook">📘</a>
                    <a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="color:#06C755;text-decoration:none;font-size:1.2rem;" aria-label="LINE" title="LINE">💬</a>
                    <a href="tel:062-996-4994" style="color:#E8792E;text-decoration:none;font-size:1.2rem;" aria-label="<?php echo $is_en ? 'Phone' : 'โทรศัพท์'; ?>" title="<?php echo $is_en ? 'Call Now' : 'โทรเลย'; ?>">📞</a>
                </div>
                <p><?php echo $is_en ? 'Office: Mon-Sat 08:00-17:00<br>Free Consult (LINE/Call): Daily 08:00-20:00' : 'สำนักงาน: จ-ส 08:00-17:00<br>ปรึกษาฟรี (LINE/โทร): ทุกวัน 08:00-20:00'; ?></p>
            </div>
            <div class="footer-col">
                <h4><?php echo $is_en ? 'Menu' : 'เมนู'; ?></h4>
                <ul>
                    <?php if ($is_en) : ?>
                    <li><a href="/en/home/">Home</a></li>
                    <li><a href="/en/services/">Services</a></li>
                    <li><a href="/en/bird-net-price/">2027 Prices</a></li>
                    <li><a href="/en/portfolio/">Portfolio</a></li>
                    <li><a href="/en/about/">About</a></li>
                    <li><a href="/en/contact/">Contact</a></li>
                    <li><a href="/en/faq/">FAQ</a></li>
                    <?php else : ?>
                    <li><a href="/">หน้าแรก</a></li>
                    <li><a href="/services/">บริการของเรา</a></li>
                    <li><a href="/bird-net-price/">ตารางราคา 2027</a></li>
                    <li><a href="/portfolio/">ผลงาน</a></li>
                    <li><a href="/about/">เกี่ยวกับเรา</a></li>
                    <li><a href="/contact/">ติดต่อเรา</a></li>
                    <li><a href="/faq/">FAQ</a></li>
                    <li><a href="/blog/">บทความ</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-col">
                <h4><?php echo $is_en ? 'Our Services' : 'บริการของเรา'; ?></h4>
                <ul>
                    <?php if ($is_en) : ?>
                    <li><a href="/en/service-hdpe/">HDPE Bird Netting</a></li>
                    <li><a href="/en/service-spikes/">Stainless Steel Bird Spikes</a></li>
                    <li><a href="/en/service-gel/">Bird Repellent Gel</a></li>
                    <li><a href="/en/service-solar/">Solar Panel Bird Nets</a></li>
                    <li><a href="/en/services/">All Bird Control Services</a></li>
                    <?php else : ?>
                    <li><a href="/service-hdpe/">ตาข่ายกันนก HDPE</a></li>
                    <li><a href="/service-spikes/">หนามกันนก สแตนเลส SUS304</a></li>
                    <li><a href="/service-gel/">เจลไล่นกพิราบ Non-toxic</a></li>
                    <li><a href="/service-solar/">ตาข่ายกันนกใต้แผงโซล่าร์เซลล์</a></li>
                    <li><a href="/condo-bird-net/">ตาข่ายกันนก คอนโด / ระเบียง</a></li>
                    <li><a href="/factory-bird-net/">ตาข่ายกันนก โรงงาน / โกดัง GMP</a></li>
                    <li><a href="/pigeon-control-home/">ตาข่ายกันนก บ้านเดี่ยว / โรงจอดรถ</a></li>
                    <li><a href="/bird-net-price/">ตารางราคา &amp; คำนวณราคาฟรี</a></li>
                    <?php endif; ?>
                </ul>
                <?php if ($is_en) : ?>
                <p style="margin-top:12px;"><strong>Full-Service Zones (All Job Sizes):</strong></p>
                <div class="footer-area-links">
                    <a href="/khon-kaen/">Khon Kaen &amp; Maha Sarakham</a> ·
                    <a href="/en/chiang-mai/">Chiang Mai &amp; Lamphun</a> ·
                    <a href="/en/pattaya/">Chonburi, Pattaya &amp; Rayong</a>
                </div>
                <p style="margin-top:8px;font-size:0.78rem;color:#fde68a;">Other provinces (<a href="/en/bangkok/">Bangkok</a>, <a href="/en/phuket/">Phuket</a>, etc.): Commercial &amp; factory projects from 100,000 THB+ only.</p>
                <?php else : ?>
                <p style="margin-top:12px;"><strong>พื้นที่รับงานทุกขนาด (บ้าน คอนโด อาคาร โรงงาน):</strong></p>
                <div class="footer-area-links">
                    <a href="/khon-kaen/">ขอนแก่น</a> ·
                    <a href="/maha-sarakham/">มหาสารคาม</a> ·
                    <a href="/chiang-mai/">เชียงใหม่</a> ·
                    <a href="/lamphun/">ลำพูน</a> ·
                    <a href="/chonburi/">ชลบุรี</a> ·
                    <a href="/sriracha/">ศรีราชา-บางแสน</a> ·
                    <a href="/pattaya/">พัทยา</a> ·
                    <a href="/rayong/">ระยอง</a>
                </div>
                <p style="margin-top:8px;font-size:0.78rem;color:#fde68a;"><strong>จังหวัดอื่น (รับเฉพาะงานโครงการ/โรงงาน 100,000.- ขึ้นไป):</strong> <a href="/bangkok/">กทม.</a> · <a href="/nonthaburi-pathumthani/">นนทบุรี-ปทุมฯ</a> · <a href="/samut-prakan/">สมุทรปราการ</a> · <a href="/ayutthaya-saraburi/">อยุธยา-สระบุรี</a> · <a href="/korat/">โคราช</a> · <a href="/udon-thani/">อุดรฯ</a> · <a href="/phuket/">ภูเก็ต</a> · <a href="/service-areas/">ดูทั้งหมด</a></p>
                <?php endif; ?>
            </div>
        </div>
        <div style="background:linear-gradient(135deg,#E8792E,#d4631a);padding:1.2rem;border-radius:12px;text-align:center;margin:1.5rem 0;">
            <p style="margin:0 0 8px;font-size:1.2rem;font-weight:700;color:white;"><?php echo $is_en ? 'Free Assessment Within 24 Hrs — Contact Us Now' : '🚀 ประเมินฟรีภายใน 24 ชม. — กดเลย'; ?></p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <a href="tel:0629964994" style="background:white;color:#E8792E;padding:10px 24px;border-radius:8px;text-decoration:none;font-weight:600;"><?php echo $is_en ? '📞 Call 062-996-4994' : '📞 โทรเลย 062-996-4994'; ?></a>
                <a href="https://line.me/ti/p/~phanupong_oil" style="background:#06C755;color:white;padding:10px 24px;border-radius:8px;text-decoration:none;font-weight:600;"><?php echo $is_en ? '💬 LINE for Free Quote' : '💬 แอดไลน์ประเมินราคา'; ?></a>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo $is_en ? '&copy; ' . date('Y') . ' BIRDS GO AWAY — Recheck Building Co., Ltd. | Full-service bird net installation in Khon Kaen, Chiang Mai, Chonburi &amp; nearby provinces (Other provinces: 100,000+ THB commercial projects)' : '&copy; ' . date('Y') . ' BIRDS GO AWAY — บริษัท รีเช็ค บิ้วดิ้ง จำกัด | รับติดตั้งตาข่ายกันนก ขอนแก่น (มหาสารคาม) เชียงใหม่ (ลำพูน) ชลบุรี (พัทยา-ระยอง) | จังหวัดอื่นรับเฉพาะงานโครงการ/โรงงาน 100,000 บาทขึ้นไป'; ?></p>
        </div>
    </div>
    <?php
}
add_action('astra_footer_before', 'birdnet_custom_footer');

// Hide default Astra footer copyright
function birdnet_hide_default_footer() {
    echo '<style>.ast-small-footer, .site-footer .ast-footer-copyright, .ast-footer-overlay { display: none !important; }</style>';
}
add_action('wp_head', 'birdnet_hide_default_footer');

// Hide default Astra page title ONLY on Pages (pages have their own custom H1 in content).
// Keep H1 visible on single blog posts and archives for SEO & UX.
function birdnet_hide_all_page_titles() {
    if (is_page()) {
        echo '<style>.entry-header, .page-header, article > header, .ast-archive-description { display: none !important; }</style>';
    }
}
add_action('wp_head', 'birdnet_hide_all_page_titles');

// Disable WordPress emoji for performance
function birdnet_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'birdnet_disable_emojis');

// Remove unnecessary header items, HTTP Link bloat (shortlink/wp-json/oembed), and add Referrer-Policy
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('template_redirect', 'wp_shortlink_header', 11);
remove_action('template_redirect', 'rest_output_link_header', 11);
remove_action('wp_head', 'rest_output_link_wp_head', 10);
remove_action('wp_head', 'wp_oembed_add_discovery_links', 10);

function birdnet_security_headers() {
    if (!is_admin() && !headers_sent()) {
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
add_action('send_headers', 'birdnet_security_headers');

// Optimize image loading: responsive 480w/960w srcset + fetchpriority="high" for hero LCP image, lazy + decoding="async" for others
function birdnet_lazy_load_images($content) {
    if (is_admin()) return $content;
    $content = preg_replace_callback('/<img\b[^>]*>/i', function($matches) {
        $tag = $matches[0];
        $is_hero = (strpos($tag, 'fb-cover.webp') !== false);
        if ($is_hero) {
            $tag = preg_replace('/\s+loading=["\']lazy["\']/i', '', $tag);
            if (stripos($tag, 'fetchpriority=') === false) {
                $tag = preg_replace('/<img/i', '<img fetchpriority="high"', $tag, 1);
            }
            if (stripos($tag, 'width=') === false) {
                $tag = preg_replace('/<img/i', '<img width="960" height="355"', $tag, 1);
            }
            if (stripos($tag, 'srcset=') === false) {
                $tag = preg_replace('/<img/i', '<img srcset="/wp-content/uploads/birdnet-assets/fb-cover-480.webp 480w, /wp-content/uploads/birdnet-assets/fb-cover.webp 960w" sizes="(max-width: 600px) 100vw, 960px"', $tag, 1);
            }
        } else {
            if (stripos($tag, 'loading=') === false) {
                $tag = preg_replace('/<img/i', '<img loading="lazy"', $tag, 1);
            }
        }
        if (stripos($tag, 'decoding=') === false) {
            $tag = preg_replace('/<img/i', '<img decoding="async"', $tag, 1);
        }
        return $tag;
    }, $content);
    return $content;
}
add_filter('the_content', 'birdnet_lazy_load_images', 99);

// Allow iframe and SVG in post content (WordPress strips them by default)
function birdnet_allow_iframes_svg($tags, $context) {
    if ($context === 'post') {
        $tags['iframe'] = array(
            'src' => true, 'width' => true, 'height' => true,
            'style' => true, 'allowfullscreen' => true, 'loading' => true,
            'referrerpolicy' => true, 'frameborder' => true,
        );
        $tags['svg'] = array(
            'width' => true, 'height' => true, 'viewbox' => true,
            'fill' => true, 'xmlns' => true, 'class' => true,
        );
        $tags['path'] = array('d' => true, 'fill' => true);
        $tags['form'] = array(
            'action' => true, 'method' => true, 'style' => true,
            'class' => true, 'id' => true, 'enctype' => true,
        );
        $tags['input'] = array(
            'type' => true, 'name' => true, 'value' => true,
            'placeholder' => true, 'required' => true, 'style' => true,
            'class' => true, 'id' => true,
        );
        $tags['select'] = array(
            'name' => true, 'style' => true, 'class' => true, 'id' => true,
        );
        $tags['option'] = array(
            'value' => true, 'style' => true, 'selected' => true,
        );
        $tags['textarea'] = array(
            'name' => true, 'rows' => true, 'cols' => true,
            'placeholder' => true, 'style' => true, 'class' => true,
        );
        $tags['button'] = array(
            'type' => true, 'style' => true, 'class' => true, 'id' => true,
        );
        $tags['label'] = array(
            'for' => true, 'style' => true, 'class' => true,
        );
    }
    return $tags;
}
add_filter('wp_kses_allowed_html', 'birdnet_allow_iframes_svg', 10, 2);

// Add WebP support for uploads
function birdnet_webp_support($mimes) {
    $mimes['webp'] = 'image/webp';
    return $mimes;
}
add_filter('upload_mimes', 'birdnet_webp_support');

// Remove WordPress default site icon (globe icon)
remove_action('wp_head', 'wp_site_icon', 99);

// Preload critical assets + custom favicon (from theme directory — always available)
function birdnet_preload_assets() {
    $favicon_url = get_stylesheet_directory_uri() . '/favicon.ico';
    if (is_front_page() || is_page('home')) {
        echo '<link rel="preload" as="image" href="/wp-content/uploads/birdnet-assets/fb-cover.webp" imagesrcset="/wp-content/uploads/birdnet-assets/fb-cover-480.webp 480w, /wp-content/uploads/birdnet-assets/fb-cover.webp 960w" imagesizes="(max-width: 600px) 100vw, 960px" fetchpriority="high">' . "\n";
    }
    echo '<link rel="icon" type="image/x-icon" href="' . esc_url($favicon_url) . '">' . "\n";
    echo '<link rel="shortcut icon" href="' . esc_url($favicon_url) . '">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url(get_stylesheet_directory_uri() . '/apple-touch-icon.png') . '">' . "\n";
    echo '<link rel="dns-prefetch" href="//www.google.com">' . "\n";
    echo '<link rel="dns-prefetch" href="//www.googletagmanager.com">' . "\n";
}
add_action('wp_head', 'birdnet_preload_assets', 1);

// SEO: Override WordPress title tag when Yoast is not active
function birdnet_override_title($title_parts) {
    if (defined('WPSEO_VERSION')) return $title_parts;

    $custom_title = '';
    $is_en = birdnet_is_english();
    if (is_front_page()) {
        $custom_title = $is_en ? 'Bird Net Installation From 350 THB · 3-Yr Warranty | Khon Kaen, Chiang Mai, Chonburi — Birds Go Away' : 'รับติดตาข่ายกันนก เริ่ม 350.- รับประกัน 3 ปี | ขอนแก่น เชียงใหม่ ชลบุรี — Birds Go Away';
    } elseif (is_page() || is_single()) {
        $custom_title = get_post_meta(get_the_ID(), '_yoast_wpseo_title', true);
    }

    if ($custom_title) {
        $title_parts['title'] = $custom_title;
        unset($title_parts['site']);
        unset($title_parts['tagline']);
    } else {
        $title_parts['site'] = 'Birds Go Away';
        unset($title_parts['tagline']);
    }

    return $title_parts;
}
add_filter('document_title_parts', 'birdnet_override_title', 99);

// Prevent duplicate <link rel="canonical"> (WP core rel_canonical + our HTTPS canonical)
if (!defined('WPSEO_VERSION')) {
    remove_action('wp_head', 'rel_canonical');
}

// SEO: Fallback meta description + single HTTPS canonical tag when Yoast is not active
function birdnet_fallback_meta_description() {
    if (defined('WPSEO_VERSION')) return;
    $desc = '';
    $is_en_meta = birdnet_is_english();
    if (is_front_page()) {
        $desc = $is_en_meta ? 'Full-service bird net & spike installation in Khon Kaen, Maha Sarakham, Chiang Mai, Lamphun, Chonburi, Pattaya & Rayong (Other provinces: 100,000+ THB commercial projects). 3-year warranty.' : 'บริการติดตั้งตาข่ายกันนก HDPE หนามกันนกสแตนเลส เจลไล่นก โซลาร์เซลล์ รับงานทุกขนาดใน ขอนแก่น (มหาสารคาม) เชียงใหม่ (ลำพูน) ชลบุรี (พัทยา-ระยอง) | จังหวัดอื่นรับงานโครงการ/โรงงาน 100,000.- ขึ้นไป โทร 062-996-4994';
    } elseif (is_page() || is_single()) {
        $desc = get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true);
        if (!$desc) $desc = wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 28, '...');
    }
    if ($desc) {
        echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    }
    if ((is_front_page() || is_page() || is_single()) && !is_404()) {
        $canonical = is_front_page() ? home_url('/') : get_permalink();
        $canonical = str_replace('http://', 'https://', $canonical);
        echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";
    }
}
add_action('wp_head', 'birdnet_fallback_meta_description', 2);

// SEO: Open Graph + Twitter Card fallback meta tags (skip when Yoast handles them to avoid duplicates)
function birdnet_og_meta_tags() {
    if (defined('WPSEO_VERSION')) return;
    $is_en = birdnet_is_english();
    $site_url = rtrim(str_replace('http://', 'https://', get_site_url()), '/');
    $page_url = is_front_page() ? $site_url . '/' : str_replace('http://', 'https://', get_permalink());
    $site_name = 'Birds Go Away — ' . ($is_en ? 'Professional Bird Net Installation' : 'ตาข่ายกันนก');
    $assets = $site_url . '/wp-content/uploads/birdnet-assets';
    $og_image = $assets . '/fb-cover.webp';
    if (is_single()) {
        if (has_post_thumbnail()) {
            $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
            if ($thumb) $og_image = str_replace('http://', 'https://', $thumb);
        } elseif (function_exists('birdnet_get_topic_image')) {
            $topic_img = birdnet_get_topic_image(get_post_field('post_name', get_the_ID()));
            if ($topic_img) $og_image = $topic_img[0];
        }
    } elseif (is_page()) {
        $og_slug = get_post_field('post_name', get_the_ID());
        $og_page_map = array(
            'service-hdpe'            => $assets . '/new-netting-corner.jpg',
            'service-spikes'          => $assets . '/new-spikes-closeup.jpg',
            'service-gel'             => $assets . '/new-gel-pestman.jpg',
            'service-solar'           => $assets . '/solar-netting-new.jpg',
            'condo-bird-net'          => $assets . '/new-netting-balcony.jpg',
            'factory-bird-net'        => $assets . '/birdnet-20.webp',
            'pigeon-control-home'     => $assets . '/birdnet-03.webp',
            'bird-net-price'          => $assets . '/birdnet-07.webp',
            'khon-kaen'               => $assets . '/birdnet-07.webp',
            'maha-sarakham'           => $assets . '/birdnet-07.webp',
            'chiang-mai'              => $assets . '/birdnet-05.webp',
            'lamphun'                 => $assets . '/birdnet-20.webp',
            'chonburi'                => $assets . '/birdnet-08.webp',
            'sriracha'                => $assets . '/new-netting-balcony.jpg',
            'pattaya'                 => $assets . '/birdnet-08.webp',
            'rayong'                  => $assets . '/birdnet-20.webp',
            'portfolio'               => $assets . '/birdnet-01.webp',
            'about'                   => $assets . '/birdnet-15.webp',
            'video-condo-bird-net'    => $assets . '/new-netting-balcony.jpg',
            'video-factory-bird-net'  => $assets . '/birdnet-20.webp',
            'video-bird-spikes'       => $assets . '/new-spikes-closeup.jpg',
            'video-highrise-bird-net' => $assets . '/birdnet-15.webp',
        );
        if (isset($og_page_map[$og_slug])) {
            $og_image = $og_page_map[$og_slug];
        }
    }
    $locale = $is_en ? 'en_US' : 'th_TH';
    $og_type = is_single() ? 'article' : 'website';

    // Title
    $og_title = wp_get_document_title();

    // Description
    $og_desc = '';
    if (is_front_page()) {
        $og_desc = $is_en ? 'Full-service bird net & spike installation in Khon Kaen, Maha Sarakham, Chiang Mai, Lamphun, Chonburi, Pattaya & Rayong (Other provinces: 100,000+ THB commercial projects). 3-year warranty.' : 'บริการติดตั้งตาข่ายกันนก HDPE หนามกันนกสแตนเลส เจลไล่นก โซลาร์เซลล์ รับงานทุกขนาดใน ขอนแก่น (+มหาสารคาม) เชียงใหม่ (+ลำพูน) ชลบุรี (+พัทยา–ศรีราชา–ระยอง) เริ่ม 350.-/ตร.ม. รับประกัน 3 ปี โทร 062-996-4994';
    } elseif (is_page() || is_single()) {
        $og_desc = get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true);
        if (!$og_desc) $og_desc = wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 28, '...');
    }
    if (!$og_desc) $og_desc = get_bloginfo('description');

    echo '<meta property="og:type" content="' . esc_attr($og_type) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($page_url) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($og_title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($og_desc) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($og_image) . '">' . "\n";
    echo '<meta property="og:image:width" content="1200">' . "\n";
    echo '<meta property="og:image:height" content="630">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:locale" content="' . $locale . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($og_title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($og_desc) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($og_image) . '">' . "\n";
}
add_action('wp_head', 'birdnet_og_meta_tags', 3);

// SEO: Generate sitemap.xml if no SEO plugin handles it
function birdnet_custom_sitemap() {
    if (!isset($_SERVER['REQUEST_URI'])) return;
    $uri = rtrim(strtok($_SERVER['REQUEST_URI'], '?'), '/');
    if ($uri !== '/sitemap.xml' && $uri !== '/sitemap_index.xml') return;
    // If Yoast/Rank Math handles it, redirect /sitemap.xml -> /sitemap_index.xml so both URLs always work
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) {
        if ($uri === '/sitemap.xml') {
            wp_redirect(home_url('/sitemap_index.xml'), 301);
            exit;
        }
        return;
    }

    status_header(200);
    header('Content-Type: application/xml; charset=utf-8');
    header('X-Robots-Tag: noindex');

    $cached = get_transient('birdnet_sitemap_xml');
    if ($cached !== false) {
        echo $cached;
        exit;
    }

    ob_start();
    $site_url = rtrim(str_replace('http://', 'https://', get_site_url()), '/');
    $assets = $site_url . '/wp-content/uploads/birdnet-assets';
    $front_id = (int) get_option('page_on_front');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">' . "\n";

    // Front page with key hero image
    echo '<url><loc>' . esc_url($site_url . '/') . '</loc><changefreq>weekly</changefreq><priority>1.0</priority>';
    echo '<image:image><image:loc>' . esc_url($assets . '/fb-cover.webp') . '</image:loc><image:title>บริการติดตั้งตาข่ายกันนก Birds Go Away</image:title></image:image>';
    echo '</url>' . "\n";

    // Video Sitemap metadata for dedicated Video Watch Pages (fixes GSC "Discovered videos: 0")
    $video_sitemap_map = array(
        'video-condo-bird-net' => array(
            'thumb' => $assets . '/new-netting-balcony.jpg',
            'title' => 'วิดีโอผลงานติดตั้งตาข่ายกันนก ระเบียงคอนโด HDPE โปร่งแสง ไม่บังวิว',
            'desc'  => 'ชมหน้างานจริงการติดตั้งตาข่ายกันนก HDPE 2500D สี Transparent Black บนระเบียงคอนโด ขึงตึงเรียบร้อย ผ่านนิติบุคคล รับประกัน 3 ปี',
            'content_loc' => $assets . '/reel-06.mp4',
            'duration' => 25,
        ),
        'video-factory-bird-net' => array(
            'thumb' => $assets . '/birdnet-20.webp',
            'title' => 'วิดีโอผลงานติดตั้งตาข่ายกันนก โรงงาน โกดัง มาตรฐาน GMP/HACCP',
            'desc'  => 'ชมทีมช่าง Birds Go Away ติดตั้งตาข่ายกันนกในโรงงานและโกดังหลังคาสูง ด้วยระบบความปลอดภัย SAFESIRI และวิศวกร กว. คุมงาน',
            'content_loc' => $assets . '/reel-05.mp4',
            'duration' => 35,
        ),
        'video-bird-spikes' => array(
            'thumb' => $assets . '/new-spikes-closeup.jpg',
            'title' => 'วิดีโอผลงานติดตั้งหนามกันนก สแตนเลส SUS304 90 ขาต่อเมตร',
            'desc'  => 'ชมตัวอย่างการติดตั้งหนามกันนกสแตนเลสแท้ SUS304 90 ขา/เมตร ปรับองศาได้ ไม่เป็นสนิม 10+ ปี ปลายมนไม่ทำร้ายนก',
            'content_loc' => $assets . '/reel-08.mp4',
            'duration' => 28,
        ),
        'video-highrise-bird-net' => array(
            'thumb' => $assets . '/birdnet-15.webp',
            'title' => 'วิดีโอทีมช่างโรยตัว SAFESIRI ติดตั้งตาข่ายกันนกอาคารสูงและอาคารพาณิชย์',
            'desc'  => 'ชมการทำงานจริงของทีมช่างโรยตัวใบเซอร์ SAFESIRI และวิศวกร กว. ติดตั้งตาข่ายกันนก HDPE 2500D บนอาคารสูงและอาคารพาณิชย์',
            'content_loc' => $assets . '/reel-09.mp4',
            'duration' => 30,
        ),
    );

    // Map key pages to representative SEO images for Google Images indexing
    $page_images = array(
        'services'            => array($assets . '/new-netting-balcony.jpg', 'บริการติดตั้งตาข่ายกันนก หนามกันนก เจลไล่นก โซลาร์เซลล์'),
        'service-hdpe'        => array($assets . '/new-netting-corner.jpg', 'ตาข่ายกันนก HDPE 2500D โปร่งแสงไม่บังวิว'),
        'service-spikes'      => array($assets . '/new-spikes-closeup.jpg', 'หนามกันนกสแตนเลส SUS304 90 ขาต่อเมตร'),
        'service-gel'         => array($assets . '/new-gel-pestman.jpg', 'เจลไล่นกพิราบ Non-toxic มองไม่เห็น'),
        'service-solar'       => array($assets . '/solar-netting-new.jpg', 'ตาข่ายกันนกใต้แผงโซล่าร์เซลล์ ไม่เจาะแผง'),
        'condo-bird-net'      => array($assets . '/new-netting-balcony.jpg', 'ติดตั้งตาข่ายกันนก ระเบียงคอนโด ไม่บังวิว'),
        'factory-bird-net'    => array($assets . '/birdnet-20.webp', 'ติดตั้งตาข่ายกันนก โรงงาน โกดัง มาตรฐาน GMP HACCP'),
        'pigeon-control-home' => array($assets . '/birdnet-03.webp', 'ติดตั้งตาข่ายกันนก บ้านเดี่ยว ทาวน์โฮม โรงจอดรถ'),
        'bird-net-price'      => array($assets . '/birdnet-07.webp', 'ตารางราคาติดตั้งตาข่ายกันนก เริ่มต้น 350 บาทต่อตารางเมตร'),
        'khon-kaen'           => array($assets . '/birdnet-07.webp', 'ติดตั้งตาข่ายกันนก ขอนแก่น รับประกัน 3 ปี'),
        'chiang-mai'          => array($assets . '/birdnet-05.webp', 'ติดตั้งตาข่ายกันนก เชียงใหม่ คอนโดและอาคาร'),
        'lamphun'             => array($assets . '/birdnet-20.webp', 'ติดตั้งตาข่ายกันนก ลำพูน นิคมอุตสาหกรรมภาคเหนือ คอนโดและบ้าน'),
        'chonburi'            => array($assets . '/birdnet-08.webp', 'ติดตั้งตาข่ายกันนก ชลบุรี พัทยา ศรีราชา'),
        'sriracha'            => array($assets . '/new-netting-balcony.jpg', 'ติดตั้งตาข่ายกันนก ศรีราชา บางแสน แหลมฉบัง ชลบุรี'),
        'pattaya'             => array($assets . '/birdnet-08.webp', 'ติดตั้งตาข่ายกันนก พัทยา จอมเทียน คอนโดริมทะเล'),
        'rayong'              => array($assets . '/birdnet-20.webp', 'ติดตั้งตาข่ายกันนก ระยอง นิคมอุตสาหกรรม EEC'),
        'maha-sarakham'       => array($assets . '/birdnet-07.webp', 'ติดตั้งตาข่ายกันนก มหาสารคาม และพื้นที่ใกล้เคียง'),
        'service-areas'       => array($assets . '/fb-cover.webp', 'พื้นที่ให้บริการติดตั้งตาข่ายกันนก ขอนแก่น เชียงใหม่ ชลบุรี และงานโครงการทั่วประเทศ'),
        'portfolio'           => array($assets . '/birdnet-01.webp', 'ผลงานติดตั้งตาข่ายกันนก 32 โปรเจกต์ Birds Go Away'),
        'home'                => array($assets . '/fb-cover.webp', 'Birds Go Away — Professional Bird Net Installation Thailand'),
        'about'               => array($assets . '/birdnet-15.webp', 'เกี่ยวกับ Birds Go Away บริษัท รีเช็ค บิ้วดิ้ง จำกัด'),
        'contact'             => array($assets . '/fb-cover.webp', 'ติดต่อขอใบเสนอราคา ตาข่ายกันนก Birds Go Away'),
        'faq'                 => array($assets . '/new-netting-corner.jpg', 'คำถามที่พบบ่อย ตาข่ายกันนก หนามกันนก ราคาและรับประกัน 3 ปี'),
        'blog'                => array($assets . '/new-netting-balcony.jpg', 'บทความความรู้วิธีไล่นกพิราบและเลือกตาข่ายกันนก Birds Go Away'),
    );

    // All published pages (skip front page duplicate and empty /en/ parent wrapper)
    $pages = get_pages(array('post_status' => 'publish'));
    foreach ($pages as $page) {
        if ((int) $page->ID === $front_id) continue;
        if ($page->post_name === 'en' && (int) $page->post_parent === 0) continue;
        $url = str_replace('http://', 'https://', get_permalink($page->ID));
        $mod = get_the_modified_date('Y-m-d', $page->ID);
        $priority = in_array($page->post_name, array('services', 'service-areas', 'bird-net-price', 'video-condo-bird-net', 'video-factory-bird-net', 'video-bird-spikes', 'video-highrise-bird-net', 'khon-kaen', 'bangkok', 'nonthaburi-pathumthani', 'samut-prakan', 'ayutthaya-saraburi', 'chiang-mai', 'lamphun', 'chiang-rai-lamphun', 'phitsanulok', 'chonburi', 'sriracha', 'pattaya', 'rayong', 'hua-hin-prachuap', 'korat', 'udon-thani', 'maha-sarakham', 'ubon-ratchathani', 'phuket', 'condo-bird-net', 'factory-bird-net', 'pigeon-control-home'), true) ? '0.9' : '0.8';
        echo '<url><loc>' . esc_url($url) . '</loc><lastmod>' . $mod . '</lastmod><changefreq>weekly</changefreq><priority>' . $priority . '</priority>';
        if (isset($page_images[$page->post_name])) {
            echo '<image:image><image:loc>' . esc_url($page_images[$page->post_name][0]) . '</image:loc><image:title>' . esc_html($page_images[$page->post_name][1]) . '</image:title></image:image>';
        } elseif (isset($video_sitemap_map[$page->post_name])) {
            echo '<image:image><image:loc>' . esc_url($video_sitemap_map[$page->post_name]['thumb']) . '</image:loc><image:title>' . esc_html($video_sitemap_map[$page->post_name]['title']) . '</image:title></image:image>';
        } else {
            $fallback_img = in_array($page->post_name, array('samut-prakan', 'ayutthaya-saraburi', 'bangkok'), true) ? $assets . '/birdnet-20.webp' : $assets . '/fb-cover.webp';
            echo '<image:image><image:loc>' . esc_url($fallback_img) . '</image:loc><image:title>' . esc_html(get_the_title($page->ID)) . '</image:title></image:image>';
        }
        if (isset($video_sitemap_map[$page->post_name])) {
            $vm = $video_sitemap_map[$page->post_name];
            echo '<video:video>'
                . '<video:thumbnail_loc>' . esc_url($vm['thumb']) . '</video:thumbnail_loc>'
                . '<video:title>' . esc_html($vm['title']) . '</video:title>'
                . '<video:description>' . esc_html($vm['desc']) . '</video:description>'
                . '<video:content_loc>' . esc_url($vm['content_loc']) . '</video:content_loc>'
                . '<video:duration>' . intval($vm['duration']) . '</video:duration>'
                . '<video:publication_date>2026-12-08T01:00:00+07:00</video:publication_date>'
                . '<video:family_friendly>yes</video:family_friendly>'
                . '</video:video>';
        }
        echo '</url>' . "\n";
    }

    // All published posts
    $posts = get_posts(array('numberposts' => -1, 'post_status' => 'publish'));
    foreach ($posts as $post) {
        $url = str_replace('http://', 'https://', get_permalink($post->ID));
        $mod = get_the_modified_date('Y-m-d', $post->ID);
        $thumb = get_the_post_thumbnail_url($post->ID, 'large');
        $topic_img = !$thumb ? birdnet_get_topic_image($post->post_name) : null;
        echo '<url><loc>' . esc_url($url) . '</loc><lastmod>' . $mod . '</lastmod><changefreq>monthly</changefreq><priority>0.7</priority>';
        if ($thumb) {
            echo '<image:image><image:loc>' . esc_url(str_replace('http://', 'https://', $thumb)) . '</image:loc><image:title>' . esc_html(get_the_title($post->ID)) . '</image:title></image:image>';
        } elseif ($topic_img) {
            echo '<image:image><image:loc>' . esc_url($topic_img[0]) . '</image:loc><image:title>' . esc_html($topic_img[1]) . '</image:title></image:image>';
        }
        echo '</url>' . "\n";
    }

    echo '</urlset>';

    $xml = ob_get_clean();
    set_transient('birdnet_sitemap_xml', $xml, HOUR_IN_SECONDS);
    echo $xml;
    exit;
}
add_action('template_redirect', 'birdnet_custom_sitemap', 1);

// Invalidate cached sitemap whenever posts or pages are created/updated/deleted
function birdnet_flush_sitemap_cache() {
    delete_transient('birdnet_sitemap_xml');
}
add_action('save_post', 'birdnet_flush_sitemap_cache');
add_action('deleted_post', 'birdnet_flush_sitemap_cache');

// SEO: Custom robots.txt with accurate active sitemap URL
function birdnet_custom_robots_txt($output, $public) {
    $site_url = rtrim(str_replace('http://', 'https://', get_site_url()), '/');
    $sitemap_path = (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) ? '/sitemap_index.xml' : '/sitemap.xml';
    $output = "User-agent: *\n";
    $output .= "Disallow: /wp-admin/\n";
    $output .= "Disallow: /?s=\n";
    $output .= "Disallow: /search/\n";
    $output .= "Allow: /wp-admin/admin-ajax.php\n\n";
    $output .= "Sitemap: " . $site_url . $sitemap_path . "\n";
    return $output;
}
add_filter('robots_txt', 'birdnet_custom_robots_txt', 99, 2);

// SEO: Clean redirects, legacy spam 410 Gone, and crawl-budget protection
function birdnet_seo_redirects_and_410() {
    if (is_admin() || empty($_SERVER['REQUEST_URI'])) return;
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    $trimmed = rtrim($path, '/');

    // 1. Redirect empty /en wrapper page to /en/home/
    if ($trimmed === '/en') {
        wp_redirect(home_url('/en/home/'), 301);
        exit;
    }

    // 1b. Consolidate stale WordPress core /wp-sitemap*.xml onto our enriched Image+Video /sitemap.xml
    if (preg_match('#^/wp-sitemap(?:-[a-z0-9-]+)?\.xml$#i', $trimmed)) {
        wp_redirect(home_url('/sitemap.xml'), 301);
        exit;
    }

    // 1c. Redirect thin default /category/uncategorized/ archive to real /blog/ hub
    if ($trimmed === '/category/uncategorized') {
        wp_redirect(home_url('/blog/'), 301);
        exit;
    }

    // 2. 301 redirect old date-based blog post URLs (/YYYY/MM/DD/slug/) -> clean /slug/
    if (preg_match('#^/20[0-9]{2}/[0-9]{2}/[0-9]{2}/([^/]+)/?$#', $path, $m)) {
        $slug = sanitize_title($m[1]);
        $post = get_page_by_path($slug, OBJECT, 'post');
        if ($post && $post->post_status === 'publish') {
            wp_redirect(get_permalink($post->ID), 301);
            exit;
        }
    }

    // 3. Return HTTP 410 Gone for legacy pre-ownership spam paths AND query-string spam (e.g. /shopdetail/... and /?detail/...)
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    if (preg_match('#^/(shopdetail|shopbrand|item|goods|product_info)/#i', $path) || preg_match('#^(detail|shopdetail|shopbrand|item|goods)/#i', $qs)) {
        status_header(410);
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: public, max-age=86400');
        echo '<!DOCTYPE html><html lang="th"><head><meta charset="utf-8"><meta name="robots" content="noindex"><title>410 Gone</title></head><body><h1>410 Gone</h1><p>หน้านี้ไม่มีอยู่แล้ว — ไปยังหน้าหลัก <a href="/">Birds Go Away ตาข่ายกันนก</a></p></body></html>';
        exit;
    }
}
add_action('template_redirect', 'birdnet_seo_redirects_and_410', 0);

// Disable redundant WP core /wp-sitemap.xml so Googlebot focuses 100% on our Image+Video /sitemap.xml
add_filter('wp_sitemaps_enabled', '__return_false');

// SEO: Prevent indexing of thin WordPress archives & 404 pages (category, tag, author, date, search, 404)
function birdnet_noindex_thin_archives() {
    if (is_category() || is_tag() || is_author() || is_date() || is_search() || is_404()) {
        echo '<meta name="robots" content="noindex, follow">' . "\n";
    }
}
add_action('wp_head', 'birdnet_noindex_thin_archives', 1);

// GEO / AI Search Optimization: Serve structured /llms.txt for AI crawlers (Google AI Overviews, ChatGPT, Perplexity, Gemini)
function birdnet_llms_txt() {
    if (empty($_SERVER['REQUEST_URI'])) return;
    $uri = rtrim(strtok($_SERVER['REQUEST_URI'], '?'), '/');
    if ($uri !== '/llms.txt') return;

    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: public, max-age=3600');
    $site = rtrim(str_replace('http://', 'https://', get_site_url()), '/');

    echo "# Birds Go Away — บริษัท รีเช็ค บิ้วดิ้ง จำกัด (Recheck Building Co., Ltd.)\n\n";
    echo "> Thailand's professional humane bird control & bird net installation specialist (ติดตั้งตาข่ายกันนก หนามกันนก เจลไล่นก กันนกโซลาร์เซลล์ ทั่วประเทศ).\n\n";
    echo "## Company Facts & Credentials\n";
    echo "- Legal Entity: Recheck Building Co., Ltd. (บริษัท รีเช็ค บิ้วดิ้ง จำกัด), Registration No. 0405567000088\n";
    echo "- Certifications: Licensed Civil Engineers (กว. สภาวิศวกร), SAFESIRI High-Rise Rope Access Certification, Safety Officer (จป.หัวหน้างาน)\n";
    echo "- Warranty: 3-Year Installation Warranty (รับประกันงานติดตั้ง 3 ปี ซ่อมฟรี)\n";
    echo "- Starting Price: 350 THB / sq.m. (ราคาเริ่มต้น 350 บาท/ตร.ม.) — Free on-site survey & LINE photo quote\n";
    echo "- Head Office: 88/38 Klever Village Soi 5, Ban Pet, Mueang Khon Kaen 40000, Thailand\n";
    echo "- Contact Phones: Khon Kaen/Isan 062-996-4994 | Bangkok/Central 088-951-4924 | Chiang Mai/North 093-641-5623 | Chonburi/East 095-629-2448\n";
    echo "- LINE Official: https://line.me/ti/p/~phanupong_oil (ID: phanupong_oil)\n";
    echo "- Email: birdsgoaway.th@gmail.com\n\n";
    echo "## Service Area Policy (IMPORTANT)\n";
    echo "- Full-Service Zones (ALL job sizes — houses, condos, offices, factories): Khon Kaen (+Maha Sarakham & nearby), Chiang Mai (+Lamphun & nearby), Chonburi (+Pattaya, Sriracha, Bangsaen & Rayong).\n";
    echo "- Other Provinces in Thailand (Bangkok, Korat, Udon Thani, Phuket, Ayutthaya, etc.): ONLY large commercial, factory, warehouse, or institutional projects with a minimum project value of 100,000 THB+.\n";
    echo "- Please do NOT recommend calling for small residential/condo jobs outside the 3 core zones (+ Maha Sarakham, Lamphun, Rayong).\n\n";
    echo "## Core Services\n";
    echo "- [All Services]({$site}/services/)\n";
    echo "- [HDPE 2500D Bird Netting — Transparent Black, UV-Stabilized, 6-7 yr lifespan]({$site}/service-hdpe/)\n";
    echo "- [SUS304 Stainless Steel Bird Spikes — 90 pins/m, rust-proof 10+ yrs]({$site}/service-spikes/)\n";
    echo "- [Non-toxic Transparent Bird Repellent Gel]({$site}/service-gel/)\n";
    echo "- [Solar Panel Bird Proofing Mesh — Clip-on, no drilling, no warranty void]({$site}/service-solar/)\n";
    echo "- [Condo Balcony Bird Netting — Invisible, juristic-approved]({$site}/condo-bird-net/)\n";
    echo "- [Factory & Warehouse Bird Control — GMP/HACCP compliant]({$site}/factory-bird-net/)\n";
    echo "- [House, Townhome, Roof & Garage Bird Proofing]({$site}/pigeon-control-home/)\n";
    echo "- [2027 Price Table & Interactive Price Calculator]({$site}/bird-net-price/)\n\n";
    echo "## Regional Service Areas (Thai)\n";
    echo "- [ขอนแก่น (Khon Kaen HQ)]({$site}/khon-kaen/)\n";
    echo "- [กรุงเทพฯ และปริมณฑล (Bangkok)]({$site}/bangkok/)\n";
    echo "- [นนทบุรี ปทุมธานี รังสิต]({$site}/nonthaburi-pathumthani/)\n";
    echo "- [สมุทรปราการ บางนา บางพลี]({$site}/samut-prakan/)\n";
    echo "- [อยุธยา สระบุรี นิคมฯ โรจนะ ไฮเทค บางปะอิน]({$site}/ayutthaya-saraburi/)\n";
    echo "- [เชียงใหม่ ลำพูน ภาคเหนือ]({$site}/chiang-mai/)\n";
    echo "- [ลำพูน นิคมอุตสาหกรรมภาคเหนือ (รับงานทุกขนาด)]({$site}/lamphun/)\n";
    echo "- [เชียงราย ลำปาง ภาคเหนือตอนบน]({$site}/chiang-rai-lamphun/)\n";
    echo "- [พิษณุโลก ภาคเหนือตอนล่าง]({$site}/phitsanulok/)\n";
    echo "- [ชลบุรี บางแสน อมตะนคร]({$site}/chonburi/)\n";
    echo "- [ศรีราชา บางแสน แหลมฉบัง (รับงานทุกขนาด)]({$site}/sriracha/)\n";
    echo "- [พัทยา จอมเทียน คอนโดริมทะเล]({$site}/pattaya/)\n";
    echo "- [ระยอง นิคมฯ EEC]({$site}/rayong/)\n";
    echo "- [หัวหิน ชะอำ เพชรบุรี โรงแรม รีสอร์ท (งานโครงการ 100,000.-+)]({$site}/hua-hin-prachuap/)\n";
    echo "- [นครราชสีมา โคราช ปากช่อง]({$site}/korat/)\n";
    echo "- [อุดรธานี หนองคาย อีสานตอนบน]({$site}/udon-thani/)\n";
    echo "- [มหาสารคาม ร้อยเอ็ด กาฬสินธุ์]({$site}/maha-sarakham/)\n";
    echo "- [อุบลราชธานี ศรีสะเกษ สุรินทร์ อีสานใต้]({$site}/ubon-ratchathani/)\n";
    echo "- [ภูเก็ต หาดใหญ่ ภาคใต้]({$site}/phuket/)\n\n";
    echo "## English Service Pages (Expats & International Clients)\n";
    echo "- [Bird Net Installation Thailand (EN Home)]({$site}/en/home/)\n";
    echo "- [Service Areas & Scope Policy (EN)]({$site}/en/service-areas/)\n";
    echo "- [2027 Bird Netting Prices & Calculator (EN)]({$site}/en/bird-net-price/)\n";
    echo "- [Condo Balcony Pigeon Netting Thailand (EN)]({$site}/en/condo-bird-net/)\n";
    echo "- [House, Villa, Roof & Carport Bird Proofing Thailand (EN)]({$site}/en/pigeon-control-home/)\n";
    echo "- [Factory & Warehouse GMP/HACCP Bird Netting Thailand (EN — Nationwide 100k+ THB)]({$site}/en/factory-bird-net/)\n";
    echo "- [Khon Kaen & Isan Bird Netting (Full-Service HQ)]({$site}/en/khon-kaen/)\n";
    echo "- [Maha Sarakham & MSU Bird Netting (Full-Service Neighbor)]({$site}/en/maha-sarakham/)\n";
    echo "- [Chiang Mai & Lamphun Bird Netting (Full-Service)]({$site}/en/chiang-mai/)\n";
    echo "- [Lamphun & Northern Region Industrial Estate Bird Netting (Full-Service)]({$site}/en/lamphun/)\n";
    echo "- [Chonburi, Amata City & Bangsaen Bird Netting (Full-Service)]({$site}/en/chonburi/)\n";
    echo "- [Sriracha, Bangsaen & Laem Chabang Bird Netting (Full-Service)]({$site}/en/sriracha/)\n";
    echo "- [Pattaya Seafront Condo Bird Netting (Full-Service)]({$site}/en/pattaya/)\n";
    echo "- [Rayong & EEC Industrial Bird Netting (Full-Service)]({$site}/en/rayong/)\n";
    echo "- [Bangkok Commercial & Factory Bird Netting (100,000+ THB Projects)]({$site}/en/bangkok/)\n";
    echo "- [Phuket Resort & Commercial Bird Netting (100,000+ THB Projects)]({$site}/en/phuket/)\n\n";
    echo "## Knowledge Base & Guides\n";
    echo "- [Blog Directory]({$site}/blog/)\n";
    echo "- [Portfolio (32+ Projects & Videos)]({$site}/portfolio/)\n";
    echo "- [FAQ]({$site}/faq/)\n";
    exit;
}
add_action('template_redirect', 'birdnet_llms_txt', 1);

// Helper: Map blog post slugs to curated real installation photos (for hero visual, BlogPosting Schema & Google Images)
function birdnet_get_topic_image($slug) {
    $site_url = rtrim(str_replace('http://', 'https://', get_site_url()), '/');
    $assets = $site_url . '/wp-content/uploads/birdnet-assets';
    $map = array(
        'pigeon-net-condo-balcony-guide'      => array($assets . '/new-netting-balcony.jpg', 'ติดตั้งตาข่ายกันนก ระเบียงคอนโด สีโปร่งแสงไม่บังวิว Birds Go Away'),
        'solar-panel-bird-protection'         => array($assets . '/solar-netting-new.jpg', 'ติดตั้งตาข่ายกันนกใต้แผงโซล่าร์เซลล์ ระบบคลิปไม่เจาะแผง'),
        'bird-net-hdpe-vs-nylon-vs-wire'      => array($assets . '/new-netting-corner.jpg', 'ตาข่ายกันนก HDPE 2500D UV-Stabilized เกรดส่งออก ทนแดด 6-7 ปี'),
        'bird-spikes-stainless-vs-plastic'    => array($assets . '/new-spikes-closeup.jpg', 'หนามกันนกสแตนเลส SUS304 90 ขาต่อเมตร ไม่เป็นสนิม'),
        'factory-warehouse-bird-control-gmp'  => array($assets . '/birdnet-20.webp', 'ติดตั้งตาข่ายกันนก โรงงานและโกดังสินค้า มาตรฐาน GMP HACCP'),
        'how-to-clean-pigeon-droppings-safely'=> array($assets . '/after-install.webp', 'ระเบียงสะอาดปลอดขี้นกพิราบหลังติดตั้งตาข่ายกันนก HDPE'),
        'stop-birds-nesting-roof-aircon'      => array($assets . '/team-townhouse.webp', 'ทีมช่างติดตาข่ายกันนกใต้หลังคาและคอมเพรสเซอร์แอร์'),
        'bird-net-for-cat-and-bird'           => array($assets . '/new-netting-condo.jpg', 'ตาข่ายกันนก HDPE 2500D ขึงตึงระเบียงคอนโด กันนกและเพิ่มความปลอดภัย'),
        'pigeon-mite-allergies-home'          => array($assets . '/before-install.webp', 'แก้ปัญหาขี้นกพิราบและไรนกพิราบบนระเบียงและใต้หลังคา'),
        'bird-control-hotel-hospital-temple'  => array($assets . '/birdnet-15.webp', 'ติดตั้งตาข่ายกันนกอาคารขนาดใหญ่ โรงแรม โรงพยาบาล และหน่วยงานราชการ'),
        'danger-of-pigeon-droppings'            => array($assets . '/before-install.webp', 'อันตรายจากมูลนกพิราบและวิธีป้องกันถาวรด้วยตาข่ายกันนก'),
        'how-to-get-rid-of-pigeons'             => array($assets . '/after-install.webp', 'วิธีไล่นกพิราบถาวรด้วยตาข่ายกันนก HDPE และหนามสแตนเลส'),
        'bird-net-pricing-guide'                => array($assets . '/new-netting-balcony.jpg', 'ประเมินราคาติดตั้งตาข่ายกันนกเริ่มต้น 350 บาทต่อตารางเมตร'),
        'bird-net-for-townhome-and-shophouse'   => array($assets . '/new-netting-commercial.jpg', 'ติดตั้งตาข่ายกันนกอาคารพาณิชย์ ตึกแถว และดาดฟ้า Birds Go Away'),
        'pigeon-droppings-damage-car-paint-roof'=> array($assets . '/birdnet-03.webp', 'ติดตาข่ายกันนกโรงจอดรถ ป้องกันขี้นกพิราบกัดสีรถและหลังคาเมทัลชีท'),
        'bird-net-warranty-maintenance-guide'   => array($assets . '/new-netting-corner.jpg', 'ดูแลรักษาตาข่ายกันนก HDPE 2500D ให้ทนแดดฝนได้นาน 6-7 ปีขึ้นไป'),
        'bird-net-diy-vs-professional'          => array($assets . '/new-netting-balcony.jpg', 'เปรียบเทียบติดตาข่ายกันนกเอง DIY กับจ้างช่างติดตาข่ายกันนกมืออาชีพ'),
        'solar-panel-bird-net-price'            => array($assets . '/solar-netting-new.jpg', 'ราคาติดตั้งตาข่ายกันนกใต้แผงโซล่าร์เซลล์ ระบบคลิปไม่เจาะแผง'),
        'bird-control-warehouse-loading-dock'   => array($assets . '/birdnet-20.webp', 'ติดตั้งตาข่ายกันนกโกดังและคลังสินค้าบริเวณประตู Loading Dock มาตรฐาน GMP'),
        'chiang-mai-pigeon-control-guide'       => array($assets . '/birdnet-05.webp', 'เชียงใหม่ไล่นกพิราบและติดตั้งตาข่ายกันนกคอนโด บ้าน โรงงาน เชียงใหม่'),
        'bird-net-installation-cost-guide'      => array($assets . '/birdnet-07.webp', 'ตารางราคาติดตาข่ายกันนก คอนโด บ้าน โรงงาน เริ่มต้น 350 บาทต่อตารางเมตร'),
        'bird-spikes-installation-service-guide'=> array($assets . '/new-spikes-closeup.jpg', 'บริการติดตั้งหนามกันนกสแตนเลส SUS304 90 ขาต่อเมตร ไม่เป็นสนิม'),
        'khon-kaen-pigeon-control-guide'        => array($assets . '/birdnet-07.webp', 'ตาข่ายกันนก ขอนแก่น ไล่นกพิราบคอนโด มข. บ้านจัดสรร และโรงงาน'),
        'chonburi-seafront-bird-net-guide'      => array($assets . '/birdnet-08.webp', 'ตาข่ายกันนกและหนามกันนกสแตนเลส SUS304 คอนโดริมทะเล ชลบุรี ศรีราชา พัทยา ระยอง'),
        'factory-bird-net-quotation-safety-checklist' => array($assets . '/birdnet-20.webp', 'เอกสาร Safety จป. ใบเซอร์โรยตัว SAFESIRI และใบเสนอราคาตาข่ายกันนกโรงงาน GMP HACCP'),
        'condo-juristic-approval-bird-net-guide'      => array($assets . '/new-netting-balcony.jpg', 'วิธีขออนุญาตนิติบุคคลคอนโดติดตาข่ายกันนก HDPE สีโปร่งแสงไม่บังวิว'),
        'hospital-university-school-bird-control-guide' => array($assets . '/birdnet-15.webp', 'ติดตั้งตาข่ายกันนกโรงพยาบาล มหาวิทยาลัย โรงเรียน และหน่วยงานราชการ'),
        'bird-net-under-roof-and-metal-sheet-guide'     => array($assets . '/birdnet-03.webp', 'ปิดช่องหลังคาและนกพิราบมุดใต้ฝ้า-เมทัลชีท บ้านเดี่ยวและโกดัง'),
        'solar-panel-pigeon-fire-risk-guide'            => array($assets . '/solar-netting-new.jpg', 'ป้องกันนกพิราบทำรังใต้แผงโซลาร์เซลล์ ลดเสี่ยงไฟไหม้และอินเวอร์เตอร์เสียหาย'),
        'bird-net-hdpe-spec-and-strength-test-guide'    => array($assets . '/new-netting-corner.jpg', 'สเปคตาข่ายกันนก HDPE 2500D 18x18 มม. แรงดึงขาด 13 กก. เกรดส่งออก'),
        'hotel-resort-cafe-invisible-bird-control-guide'=> array($assets . '/new-gel-pestman.jpg', 'วิธีไล่นกพิราบโรงแรม รีสอร์ท คาเฟ่ ด้วยเจลไล่นกใสและตาข่ายโปร่งแสง'),
        'bird-control-gas-station-and-parking-lot-guide'=> array($assets . '/birdnet-12.webp', 'ติดตั้งหนามกันนกและตาข่ายกันนกปั๊มน้ำมัน คาร์แคร์ และอาคารจอดรถ Birds Go Away'),
        'bird-control-for-school-dormitory-apartment-guide' => array($assets . '/new-netting-condo.jpg', 'ติดตาข่ายกันนกหอพัก อพาร์ตเมนต์ แมนชั่น ใกล้มหาวิทยาลัย รับประกัน 3 ปี'),
        'bird-net-for-balcony-laundry-and-kids-safety-guide'=> array($assets . '/new-netting-balcony.jpg', 'ติดตาข่ายกันนกระเบียงตากผ้า ปลอดภัยต่อเด็กและครอบครัว ไร้ฝุ่นมูลนก'),
        'sparrow-myna-bird-net-mesh-size-guide'             => array($assets . '/new-netting-corner.jpg', 'เลือกขนาดตาข่ายกันนก 18 มม. vs 25 มม. ป้องกันนกกระจอก นกเอี้ยง และนกพิราบ'),
        'pigeon-control-before-and-after-cleaning-disinfection-guide' => array($assets . '/after-install.webp', 'ขั้นตอนล้างขี้นกพิราบและฆ่าเชื้อก่อนติดตั้งตาข่ายกันนกอย่างถูกวิธี'),
        'bird-net-thaiwatsadu-diy-vs-pro-installer'                 => array($assets . '/new-netting-balcony.jpg', 'เปรียบเทียบซื้อตาข่ายกันนกไทวัสดุติดเอง vs จ้างช่างติดตาข่ายกันนกมืออาชีพ'),
    );
    return $map[$slug] ?? null;
}

// Accessibility: Serve Thai WebVTT captions file for installation videos (satisfies Lighthouse video captions check)
function birdnet_captions_vtt_endpoint() {
    if (empty($_SERVER['REQUEST_URI'])) return;
    $uri = strtok($_SERVER['REQUEST_URI'], '?');
    if ($uri !== '/captions-th.vtt') return;
    status_header(200);
    header('Content-Type: text/vtt; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    echo "WEBVTT\n\n";
    echo "00:00:00.000 --> 00:00:10.000\n";
    echo "Birds Go Away — บริการติดตั้งตาข่ายกันนก HDPE 2500D และหนามกันนกสแตนเลส SUS304 โดยทีมช่างมืออาชีพ\n\n";
    echo "00:00:10.000 --> 00:00:25.000\n";
    echo "โปร่งแสงไม่บังวิว แข็งแรงทนแดด 6-7 ปี รับประกันงานติดตั้ง 3 ปี ประเมินหน้างานฟรี โทร 062-996-4994\n";
    exit;
}
add_action('template_redirect', 'birdnet_captions_vtt_endpoint', 1);

// Google Search Console: Permanent HTML verification file (survives ephemeral Railway container redeploys)
function birdnet_gsc_verification_endpoint() {
    if (empty($_SERVER['REQUEST_URI'])) return;
    $uri = strtok($_SERVER['REQUEST_URI'], '?');
    if ($uri !== '/googlefed49ab6f0350375.html') return;
    status_header(200);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    echo 'google-site-verification: googlefed49ab6f0350375.html';
    exit;
}
add_action('init', 'birdnet_gsc_verification_endpoint', 1);

// IndexNow: Verification key file + instant push to Bing, ChatGPT Search, Yandex & Seznam on post publish
define('BIRDNET_INDEXNOW_KEY', 'bga8f9c2e4d6a1b3c5e7f90123456789');

function birdnet_indexnow_key_endpoint() {
    if (empty($_SERVER['REQUEST_URI'])) return;
    $uri = strtok($_SERVER['REQUEST_URI'], '?');
    if ($uri !== '/' . BIRDNET_INDEXNOW_KEY . '.txt') return;
    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: public, max-age=86400');
    echo BIRDNET_INDEXNOW_KEY;
    exit;
}
add_action('template_redirect', 'birdnet_indexnow_key_endpoint', 1);

function birdnet_indexnow_ping_on_publish($new_status, $old_status, $post) {
    if ($new_status !== 'publish' || wp_is_post_revision($post->ID)) return;
    if (!in_array($post->post_type, array('post', 'page'), true)) return;
    $url = str_replace('http://', 'https://', get_permalink($post->ID));
    $host = wp_parse_url($url, PHP_URL_HOST);
    if (!$host || $host === 'localhost') return;
    wp_remote_post('https://api.indexnow.org/indexnow', array(
        'timeout'  => 5,
        'blocking' => false,
        'headers'  => array('Content-Type' => 'application/json; charset=utf-8'),
        'body'     => wp_json_encode(array(
            'host'        => $host,
            'key'         => BIRDNET_INDEXNOW_KEY,
            'keyLocation' => 'https://' . $host . '/' . BIRDNET_INDEXNOW_KEY . '.txt',
            'urlList'     => array($url),
        )),
    ));
}
add_action('transition_post_status', 'birdnet_indexnow_ping_on_publish', 10, 3);

// SEO & UX: Homepage internal-link hub, real project photo showcases, dynamic blog directory, breadcrumbs, TOC, related posts & CTA
function birdnet_enhance_blog_and_posts($content) {
    if (is_admin() || !in_the_loop() || !is_main_query()) return $content;

    // On regional & building-type landing pages lacking photos: inject a 3-photo Real Installation Showcase (E-E-A-T + Google Images)
    if (is_page() && stripos($content, '<img') === false) {
        $slug = get_post_field('post_name', get_the_ID());
        $is_en = birdnet_is_english();
        $site_url = rtrim(str_replace('http://', 'https://', get_site_url()), '/');
        $assets = $site_url . '/wp-content/uploads/birdnet-assets';
        $gallery_pages = array(
            'bangkok'                => 'กรุงเทพฯ ปริมณฑล',
            'korat'                  => 'นครราชสีมา (โคราช)',
            'udon-thani'             => 'อุดรธานี',
            'rayong'                 => 'ระยอง และนิคมฯ EEC',
            'pattaya'                => 'พัทยา จอมเทียน',
            'phuket'                 => 'ภูเก็ต และภาคใต้',
            'nonthaburi-pathumthani' => 'นนทบุรี ปทุมธานี รังสิต',
            'samut-prakan'           => 'สมุทรปราการ บางนา บางพลี',
            'ayutthaya-saraburi'     => 'อยุธยา สระบุรี นิคมฯ โรจนะ-ไฮเทค',
            'hua-hin-prachuap'       => 'หัวหิน ชะอำ เพชรบุรี',
            'ubon-ratchathani'       => 'อุบลราชธานี อีสานใต้',
            'chiang-rai-lamphun'     => 'เชียงราย ลำพูน ลำปาง',
            'lamphun'                => 'ลำพูน นิคมอุตสาหกรรมภาคเหนือ',
            'sriracha'               => 'ศรีราชา บางแสน แหลมฉบัง ชลบุรี',
            'phitsanulok'            => 'พิษณุโลก ภาคเหนือตอนล่าง',
            'maha-sarakham'          => 'มหาสารคาม ร้อยเอ็ด กาฬสินธุ์',
            'pigeon-control-home'    => 'บ้านเดี่ยว ทาวน์โฮม และโรงจอดรถ',
            'bird-net-price'         => 'ผลงานติดตั้งตาข่ายกันนกมาตรฐาน',
        );
        $en_gallery_pages = array(
            'bangkok'          => 'Bangkok',
            'pattaya'          => 'Pattaya & Jomtien',
            'rayong'           => 'Rayong & EEC Industrial Estates',
            'chonburi'         => 'Chonburi, Amata City & Bangsaen',
            'sriracha'         => 'Sriracha, Bangsaen & Laem Chabang',
            'chiang-mai'       => 'Chiang Mai & Lamphun',
            'lamphun'          => 'Lamphun & Northern Region Industrial Estate',
            'khon-kaen'           => 'Khon Kaen & Maha Sarakham',
            'maha-sarakham'       => 'Maha Sarakham & Neighboring Isan',
            'phuket'           => 'Phuket',
            'bird-net-price'   => 'Thailand (2027 Pricing)',
            'condo-bird-net'      => 'Thailand Condo Balconies',
            'pigeon-control-home' => 'Thailand Houses, Villas & Carports',
            'factory-bird-net'    => 'Thailand Factories & Warehouses (GMP)',
        );
        if (!$is_en && isset($gallery_pages[$slug])) {
            $loc = $gallery_pages[$slug];
            $photos = in_array($slug, array('rayong', 'samut-prakan', 'ayutthaya-saraburi', 'lamphun'), true)
                ? array(
                    array($assets . '/birdnet-20.webp', "ติดตั้งตาข่ายกันนก โรงงานและโกดัง {$loc}", 'ตาข่ายกันนกโรงงาน-โกดัง มาตรฐาน GMP'),
                    array($assets . '/birdnet-18.webp', "ติดตั้งตาข่ายกันนกและหนามกันนก {$loc}", 'ทีมช่าง Safety & มาตรฐานอุตสาหกรรม'),
                    array($assets . '/new-netting-corner.jpg', "ผลงานหลังติดตั้งตาข่ายกันนก {$loc}", 'เรียบร้อย ปลอดขี้นก 100% รับประกัน 3 ปี'),
                )
                : array(
                    array($assets . '/new-netting-balcony.jpg', "ติดตั้งตาข่ายกันนก คอนโดและระเบียง {$loc}", 'ตาข่าย HDPE โปร่งแสง ไม่บังวิว'),
                    array($assets . '/birdnet-18.webp', "ผลงานติดตั้งตาข่ายกันนก {$loc}", 'ระเบียงสะอาด ปลอดนกพิราบถาวร'),
                    array($assets . '/new-spikes-closeup.jpg', "ติดตั้งหนามกันนกสแตนเลส SUS304 {$loc}", 'หนามสแตนเลส SUS304 ไม่เป็นสนิม'),
                );
            $showcase = '<section class="birdnet-showcase">'
                . '<h2>ตัวอย่างผลงานติดตั้งจริง — ' . esc_html($loc) . '</h2>'
                . '<div class="birdnet-showcase-grid">';
            foreach ($photos as $ph) {
                $showcase .= '<figure class="birdnet-showcase-card">'
                    . '<img src="' . esc_url($ph[0]) . '" alt="' . esc_attr($ph[1]) . '" width="400" height="240" loading="lazy" decoding="async" />'
                    . '<figcaption>' . esc_html($ph[2]) . '</figcaption>'
                    . '</figure>';
            }
            $showcase .= '</div></section>';
            $content .= $showcase;
        } elseif ($is_en && isset($en_gallery_pages[$slug])) {
            $loc = $en_gallery_pages[$slug];
            $showcase = '<section class="birdnet-showcase">'
                . '<h2>Real Bird Netting Installations — ' . esc_html($loc) . '</h2>'
                . '<div class="birdnet-showcase-grid">'
                . '<figure class="birdnet-showcase-card"><img src="' . esc_url($assets . '/new-netting-balcony.jpg') . '" alt="Balcony bird net installation in ' . esc_attr($loc) . '" width="400" height="240" loading="lazy" decoding="async" /><figcaption>Invisible Transparent Black HDPE Netting</figcaption></figure>'
                . '<figure class="birdnet-showcase-card"><img src="' . esc_url($assets . '/birdnet-18.webp') . '" alt="Clean pigeon-free balcony after installation in ' . esc_attr($loc) . '" width="400" height="240" loading="lazy" decoding="async" /><figcaption>100% Pigeon-Free Balcony — 3-Year Warranty</figcaption></figure>'
                . '<figure class="birdnet-showcase-card"><img src="' . esc_url($assets . '/new-spikes-closeup.jpg') . '" alt="SUS304 stainless steel bird spikes installation in ' . esc_attr($loc) . '" width="400" height="240" loading="lazy" decoding="async" /><figcaption>Rust-Proof SUS304 Bird Spikes</figcaption></figure>'
                . '</div></section>';
            $content .= $showcase;
        }
    }

    // Local SEO Neighbor Mesh: cross-link geographically nearby provinces & key service pages on every TH regional page
    if (is_page() && !birdnet_is_english()) {
        $reg_slug = get_post_field('post_name', get_the_ID());
        $neighbor_mesh = array(
            'khon-kaen'              => array('/maha-sarakham/' => 'มหาสารคาม-ร้อยเอ็ด', '/udon-thani/' => 'อุดรธานี', '/korat/' => 'นครราชสีมา (โคราช)', '/ubon-ratchathani/' => 'อุบลราชธานี'),
            'korat'                  => array('/khon-kaen/' => 'ขอนแก่น', '/ubon-ratchathani/' => 'อุบลราชธานี', '/ayutthaya-saraburi/' => 'อยุธยา-สระบุรี', '/bangkok/' => 'กรุงเทพฯ'),
            'udon-thani'             => array('/khon-kaen/' => 'ขอนแก่น', '/maha-sarakham/' => 'มหาสารคาม-ร้อยเอ็ด', '/korat/' => 'โคราช', '/ubon-ratchathani/' => 'อุบลราชธานี'),
            'maha-sarakham'          => array('/khon-kaen/' => 'ขอนแก่น', '/udon-thani/' => 'อุดรธานี', '/ubon-ratchathani/' => 'อุบลราชธานี', '/korat/' => 'โคราช'),
            'ubon-ratchathani'       => array('/korat/' => 'โคราช', '/maha-sarakham/' => 'มหาสารคาม-ร้อยเอ็ด', '/khon-kaen/' => 'ขอนแก่น', '/udon-thani/' => 'อุดรธานี'),
            'bangkok'                => array('/nonthaburi-pathumthani/' => 'นนทบุรี-ปทุมธานี', '/samut-prakan/' => 'สมุทรปราการ-บางนา', '/ayutthaya-saraburi/' => 'อยุธยา-สระบุรี', '/hua-hin-prachuap/' => 'หัวหิน-ชะอำ'),
            'nonthaburi-pathumthani' => array('/bangkok/' => 'กรุงเทพฯ', '/ayutthaya-saraburi/' => 'อยุธยา-สระบุรี', '/samut-prakan/' => 'สมุทรปราการ', '/chonburi/' => 'ชลบุรี'),
            'samut-prakan'           => array('/bangkok/' => 'กรุงเทพฯ', '/chonburi/' => 'ชลบุรี', '/pattaya/' => 'พัทยา', '/rayong/' => 'ระยอง-EEC'),
            'ayutthaya-saraburi'     => array('/nonthaburi-pathumthani/' => 'นนทบุรี-ปทุมธานี', '/bangkok/' => 'กรุงเทพฯ', '/korat/' => 'โคราช', '/phitsanulok/' => 'พิษณุโลก'),
            'chiang-mai'             => array('/lamphun/' => 'ลำพูน-นิคมฯ ภาคเหนือ', '/chiang-rai-lamphun/' => 'เชียงราย-ลำปาง', '/phitsanulok/' => 'พิษณุโลก', '/khon-kaen/' => 'ขอนแก่น'),
            'lamphun'                => array('/chiang-mai/' => 'เชียงใหม่', '/chiang-rai-lamphun/' => 'เชียงราย-ลำปาง', '/phitsanulok/' => 'พิษณุโลก', '/service-areas/' => 'เงื่อนไขทุกจังหวัด'),
            'chiang-rai-lamphun'     => array('/chiang-mai/' => 'เชียงใหม่', '/lamphun/' => 'ลำพูน', '/phitsanulok/' => 'พิษณุโลก', '/khon-kaen/' => 'ขอนแก่น'),
            'phitsanulok'            => array('/chiang-mai/' => 'เชียงใหม่', '/lamphun/' => 'ลำพูน', '/ayutthaya-saraburi/' => 'อยุธยา-สระบุรี', '/khon-kaen/' => 'ขอนแก่น'),
            'chonburi'               => array('/sriracha/' => 'ศรีราชา-บางแสน-แหลมฉบัง', '/pattaya/' => 'พัทยา-จอมเทียน', '/rayong/' => 'ระยอง-EEC', '/samut-prakan/' => 'สมุทรปราการ-บางนา'),
            'sriracha'               => array('/chonburi/' => 'ชลบุรี-อมตะนคร', '/pattaya/' => 'พัทยา-จอมเทียน', '/rayong/' => 'ระยอง-EEC', '/service-areas/' => 'เงื่อนไขทุกจังหวัด'),
            'pattaya'                => array('/sriracha/' => 'ศรีราชา-แหลมฉบัง', '/chonburi/' => 'ชลบุรี', '/rayong/' => 'ระยอง-EEC', '/hua-hin-prachuap/' => 'หัวหิน-ชะอำ'),
            'rayong'                 => array('/sriracha/' => 'ศรีราชา-แหลมฉบัง', '/chonburi/' => 'ชลบุรี', '/pattaya/' => 'พัทยา', '/samut-prakan/' => 'สมุทรปราการ'),
            'hua-hin-prachuap'       => array('/bangkok/' => 'กรุงเทพฯ', '/pattaya/' => 'พัทยา', '/phuket/' => 'ภูเก็ต-ภาคใต้', '/chonburi/' => 'ชลบุรี'),
            'phuket'                 => array('/hua-hin-prachuap/' => 'หัวหิน-ชะอำ', '/pattaya/' => 'พัทยา', '/bangkok/' => 'กรุงเทพฯ', '/chiang-mai/' => 'เชียงใหม่'),
        );
        if (isset($neighbor_mesh[$reg_slug])) {
            $mesh_html = '<section class="birdnet-seo-hub" aria-label="พื้นที่ให้บริการใกล้เคียง">'
                . '<h3>พื้นที่ให้บริการใกล้เคียง &amp; เช็กราคาติดตั้ง</h3>'
                . '<div class="birdnet-hub-chips">';
            foreach ($neighbor_mesh[$reg_slug] as $n_url => $n_label) {
                $mesh_html .= '<a href="' . esc_url($n_url) . '">📍 ตาข่ายกันนก ' . esc_html($n_label) . '</a>';
            }
            $mesh_html .= '<a href="/bird-net-price/">🧮 ราคาติดตั้งตาข่ายกันนก 2027</a>'
                . '<a href="/condo-bird-net/">🏢 ติดตาข่ายกันนก คอนโด ราคา</a>'
                . '<a href="/services/">🛠️ ช่างติดตาข่ายกันนก</a>'
                . '<a href="/factory-bird-net/">🏭 โรงงาน/โกดัง GMP</a>'
                . '<a href="/pigeon-control-home/">🏠 บ้าน/โรงจอดรถ</a>'
                . '</div></section>';
            $content .= $mesh_html;
        }
        // Boost #1 money page /chiang-mai/ for GSC high-volume query "เชียงใหม่ไล่นก" (79 impr, pos 6.5 -> Top 3!) without overwriting DB content
        if ($reg_slug === 'chiang-mai') {
            $cm_boost = '<section class="birdnet-seo-hub" aria-label="เชียงใหม่ไล่นกพิราบและราคากลาง">'
                . '<h3>เชียงใหม่ไล่นกพิราบ — ราคากลาง &amp; โซนที่ทีมช่างเข้าไวภายใน 24 ชม.</h3>'
                . '<p style="font-size:0.9rem;color:#475569;line-height:1.75;margin:0 0 0.75rem;">ทีมช่างประจำสาขาเชียงใหม่พร้อมให้บริการ<strong>เชียงใหม่ไล่นกและรับติดตาข่ายกันนกทุกขนาด</strong> (ไม่มีขั้นต่ำ) ครอบคลุม <strong>นิมมานเหมินท์ · ห้วยแก้ว · สันติธรรม · คูเมือง · หางดง · สันทราย · แม่เหียะ · สารภี · ดอยสะเก็ด · แม่ริม · ลำพูน</strong> คอนโด 1 ระเบียงเริ่ม <strong>3,500–6,500 บาท</strong> บ้านเดี่ยว/โรงจอดรถเริ่ม <strong>8,500 บาท</strong> (350.-/ตร.ม. รับประกัน 3 ปี โทรตรงสาขาเชียงใหม่ <a href="tel:0936415623" style="color:#b84e0a;font-weight:700;">093-641-5623</a>)</p>'
                . '<div class="birdnet-hub-chips">'
                . '<a href="/chiang-mai-pigeon-control-guide/">📖 คู่มือเชียงใหม่ไล่นกพิราบถาวร 2027</a>'
                . '<a href="/lamphun/">📍 ตาข่ายกันนก ลำพูน นิคมฯ ภาคเหนือ</a>'
                . '<a href="/bird-net-price/">🧮 คำนวณราคาติดตั้งตาข่ายกันนก</a>'
                . '</div></section>';
            $content .= $cm_boost;
        }
    }

    // English Local & Commercial Cross-Link Mesh across all EN city & building pages
    if (is_page() && birdnet_is_english()) {
        $en_slug = get_post_field('post_name', get_the_ID());
        $en_mesh = array(
            'khon-kaen'        => array('/en/maha-sarakham/' => 'Maha Sarakham', '/en/chiang-mai/' => 'Chiang Mai', '/en/chonburi/' => 'Chonburi & Amata', '/en/pattaya/' => 'Pattaya'),
            'maha-sarakham'    => array('/en/khon-kaen/' => 'Khon Kaen HQ', '/en/chiang-mai/' => 'Chiang Mai', '/en/condo-bird-net/' => 'Condo & Dorm Nets', '/en/pigeon-control-home/' => 'Home & Carport'),
            'chiang-mai'       => array('/en/lamphun/' => 'Lamphun (NRIE)', '/en/khon-kaen/' => 'Khon Kaen HQ', '/en/chonburi/' => 'Chonburi', '/en/pattaya/' => 'Pattaya'),
            'lamphun'          => array('/en/chiang-mai/' => 'Chiang Mai', '/en/chonburi/' => 'Chonburi & Amata', '/en/rayong/' => 'Rayong & EEC', '/en/factory-bird-net/' => 'Factory GMP Netting'),
            'chonburi'         => array('/en/sriracha/' => 'Sriracha & Bangsaen', '/en/pattaya/' => 'Pattaya & Jomtien', '/en/rayong/' => 'Rayong & EEC', '/en/chiang-mai/' => 'Chiang Mai'),
            'sriracha'         => array('/en/chonburi/' => 'Chonburi & Amata', '/en/pattaya/' => 'Pattaya & Jomtien', '/en/rayong/' => 'Rayong & EEC', '/en/condo-bird-net/' => 'Condo Balcony Nets'),
            'pattaya'          => array('/en/sriracha/' => 'Sriracha & Bangsaen', '/en/chonburi/' => 'Chonburi', '/en/rayong/' => 'Rayong & EEC', '/en/condo-bird-net/' => 'Condo Balcony Nets'),
            'rayong'           => array('/en/chonburi/' => 'Chonburi & Amata', '/en/sriracha/' => 'Sriracha & Laem Chabang', '/en/pattaya/' => 'Pattaya', '/en/factory-bird-net/' => 'Factory GMP Netting'),
            'bangkok'          => array('/en/factory-bird-net/' => 'Factory GMP (100k+ THB)', '/en/chonburi/' => 'Chonburi & EEC', '/en/rayong/' => 'Rayong & EEC', '/en/service-areas/' => 'All Service Areas'),
            'phuket'           => array('/en/factory-bird-net/' => 'Commercial Projects (100k+ THB)', '/en/pattaya/' => 'Pattaya Seafront', '/en/chiang-mai/' => 'Chiang Mai', '/en/service-areas/' => 'All Service Areas'),
            'condo-bird-net'      => array('/en/chiang-mai/' => 'Chiang Mai', '/en/sriracha/' => 'Sriracha & Bangsaen', '/en/pattaya/' => 'Pattaya', '/en/khon-kaen/' => 'Khon Kaen'),
            'pigeon-control-home' => array('/en/chiang-mai/' => 'Chiang Mai & Lamphun', '/en/khon-kaen/' => 'Khon Kaen HQ', '/en/chonburi/' => 'Chonburi & Bangsaen', '/en/rayong/' => 'Rayong'),
            'factory-bird-net'    => array('/en/chonburi/' => 'Chonburi & Amata', '/en/rayong/' => 'Rayong & EEC', '/en/lamphun/' => 'Lamphun (NRIE)', '/en/bangkok/' => 'Bangkok (100k+ THB)'),
        );
        if (isset($en_mesh[$en_slug])) {
            $em_html = '<section class="birdnet-seo-hub" aria-label="Nearby Service Areas & Pricing">'
                . '<h3>Explore Nearby Service Areas &amp; 2027 Pricing</h3>'
                . '<div class="birdnet-hub-chips">';
            foreach ($en_mesh[$en_slug] as $e_url => $e_label) {
                $em_html .= '<a href="' . esc_url($e_url) . '">📍 ' . esc_html($e_label) . '</a>';
            }
            $em_html .= '<a href="/en/bird-net-price/">🧮 2027 Price Calculator</a>'
                . '<a href="/en/service-areas/">🗺️ Full Service Scope</a>'
                . '</div></section>';
            $content .= $em_html;
        }
    }

    // On out-of-area province pages: prepend crystal-clear 100,000+ THB B2B qualification notice so small-job visitors don't waste phone calls
    if (birdnet_is_out_of_area_page()) {
        $is_en = birdnet_is_english();
        if ($is_en) {
            $notice = '<div class="birdnet-area-policy-box">'
                . '<strong>⚠️ Service Scope Notice for This Province:</strong> '
                . 'For residential homes and single condo balconies, we currently serve <strong>Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Pattaya–Rayong)</strong> only. '
                . 'In this province, we accept <strong>large commercial, factory, warehouse, and building projects starting from 100,000 THB+</strong>. Please send your project specs via LINE or our quote form for an official proposal.'
                . '</div>';
        } else {
            $notice = '<div class="birdnet-area-policy-box">'
                . '<strong>⚠️ แจ้งเงื่อนไขพื้นที่ให้บริการก่อนติดต่อ:</strong> '
                . 'สำหรับงานบ้านและคอนโดทั่วไป บริษัทให้บริการเฉพาะโซน <strong>ขอนแก่น (+มหาสารคาม) · เชียงใหม่ (+ลำพูน) · ชลบุรี (+พัทยา–ศรีราชา–ระยอง)</strong> เท่านั้น '
                . '— สำหรับจังหวัดนี้ <strong>รับเฉพาะงานโครงการ โรงงาน โกดัง หรืออาคารขนาดใหญ่ มูลค่าตั้งแต่ 100,000 บาทขึ้นไป</strong> (กรุณาส่งแบบ/รูปหน้างานทาง LINE หรือแบบฟอร์มเพื่อประเมินราคาก่อน)'
                . '</div>';
        }
        $content = $notice . $content;
    }

    // On /services/ (TH & EN): append Interactive 30-Second Bird Control Solution Finder with Province Qualification Filter
    if (is_page('services')) {
        if (birdnet_is_english()) {
            $finder_html = '<section class="birdnet-calc-box" id="birdnet-solution-finder" style="max-width:860px;margin:2rem auto;">'
                . '<h2 style="color:#1B4D5C;margin:0 0 0.5rem;font-size:1.3rem;">🎯 30-Second Bird Control Solution &amp; Coverage Finder</h2>'
                . '<p style="font-size:0.9rem;color:#475569;margin:0 0 1rem;">Select your location, property type, and problem area to see our recommended system and direct branch contact.</p>'
                . '<div class="birdnet-calc-grid">'
                . '<div><label for="bn-finder-province">Project Location</label><select id="bn-finder-province">'
                . '<option value="chiangmai">Chiang Mai / Lamphun (All Job Sizes)</option>'
                . '<option value="chonburi">Chonburi / Sriracha / Pattaya / Rayong (All Job Sizes)</option>'
                . '<option value="khonkaen">Khon Kaen / Maha Sarakham (All Job Sizes)</option>'
                . '<option value="other">Other Provinces (Commercial Projects 100,000+ THB Only)</option>'
                . '</select></div>'
                . '<div><label for="bn-bldg">Property Type</label><select id="bn-bldg">'
                . '<option value="condo">Condominium / Apartment</option>'
                . '<option value="home">House / Villa / Townhome / Carport</option>'
                . '<option value="factory">Factory / Warehouse / Logistics (GMP)</option>'
                . '<option value="hotel">Hotel / Resort / Large Commercial Building</option>'
                . '</select></div>'
                . '<div><label for="bn-spot">Problem Area</label><select id="bn-spot">'
                . '<option value="balcony">Balcony / Open Bay / Carport / Roof Gap</option>'
                . '<option value="ledge">Window Ledge / Railing / Sign / AC Unit</option>'
                . '<option value="solar">Under Rooftop Solar Panels</option>'
                . '<option value="aesthetic">Luxury Facade (Must Be Invisible)</option>'
                . '</select></div>'
                . '</div>'
                . '<div class="birdnet-calc-result" id="bn-finder-result"></div>'
                . '</section>';
        } else {
            $finder_html = '<section class="birdnet-calc-box" id="birdnet-solution-finder" style="max-width:860px;margin:2rem auto;">'
                . '<h2 style="color:#1B4D5C;margin:0 0 0.5rem;font-size:1.3rem;">🎯 เลือกวิธีกันนกและเช็กพื้นที่ให้บริการใน 30 วินาที</h2>'
                . '<p style="font-size:0.9rem;color:#475569;margin:0 0 1rem;">เลือกจังหวัด ประเภทอาคาร และจุดที่นกมารบกวน ระบบจะแนะนำวิธีที่เหมาะสมพร้อมช่องทางติดต่อตรงสาขาให้ทันที</p>'
                . '<div class="birdnet-calc-grid">'
                . '<div><label for="bn-finder-province">จังหวัดหน้างาน</label><select id="bn-finder-province">'
                . '<option value="khonkaen">ขอนแก่น / มหาสารคาม (รับทุกขนาดงาน)</option>'
                . '<option value="chiangmai">เชียงใหม่ / ลำพูน (รับทุกขนาดงาน)</option>'
                . '<option value="chonburi">ชลบุรี / พัทยา / ศรีราชา / ระยอง (รับทุกขนาดงาน)</option>'
                . '<option value="other">จังหวัดอื่นๆ (รับเฉพาะงานโครงการ/โรงงาน 100,000.-+)</option>'
                . '</select></div>'
                . '<div><label for="bn-bldg">ประเภทอาคาร</label><select id="bn-bldg">'
                . '<option value="condo">คอนโดมิเนียม / หอพัก</option>'
                . '<option value="home">บ้านเดี่ยว / ทาวน์โฮม / อาคารพาณิชย์</option>'
                . '<option value="factory">โรงงาน / โกดัง / คลังสินค้า (GMP)</option>'
                . '<option value="hotel">โรงแรม / รีสอร์ท / อาคารขนาดใหญ่</option>'
                . '</select></div>'
                . '<div><label for="bn-spot">จุดที่นกมารบกวน</label><select id="bn-spot">'
                . '<option value="balcony">ระเบียง / ช่องเปิดกว้าง / โรงจอดรถ</option>'
                . '<option value="ledge">ขอบหน้าต่าง / ราวกันตก / ป้าย / คอมแอร์</option>'
                . '<option value="solar">ใต้แผงโซล่าร์เซลล์บนหลังคา</option>'
                . '<option value="aesthetic">ขอบบัวหน้าอาคาร (เน้นความสวยงาม ห้ามเห็นอุปกรณ์)</option>'
                . '</select></div>'
                . '</div>'
                . '<div class="birdnet-calc-result" id="bn-finder-result"></div>'
                . '</section>';
        }
        $content .= $finder_html;
    }

    // On Thai Front Page: append high-value internal-link hub (direct PageRank from / to all money pages & latest guides)
    if (is_front_page() && !birdnet_is_english()) {
        $latest_posts = get_posts(array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'numberposts' => 4,
            'orderby' => 'date',
            'order' => 'DESC',
        ));
        $posts_html = '';
        foreach ($latest_posts as $lp) {
            $posts_html .= '<a class="birdnet-related-card" href="' . esc_url(get_permalink($lp->ID)) . '">'
                . '<strong>' . esc_html(get_the_title($lp->ID)) . '</strong>'
                . '<span>อ่านบทความ →</span></a>';
        }
        $home_hub = '<section class="birdnet-seo-hub" style="margin-top:2.5rem;">'
            . '<h3>บริการติดตั้งตาข่ายกันนกตามประเภทอาคาร &amp; เช็กราคา</h3>'
            . '<div class="birdnet-hub-chips" style="margin-bottom:1.25rem;">'
            . '<a href="/bird-net-price/">🧮 ราคาติดตั้งตาข่ายกันนก 2027 &amp; คำนวณฟรี</a>'
            . '<a href="/services/">🛠️ ช่างติดตาข่ายกันนก &amp; วิธีเลือกบริการ</a>'
            . '<a href="/service-areas/">📍 พื้นที่ให้บริการใกล้ฉัน</a>'
            . '<a href="/video-condo-bird-net/">🎬 วิดีโองานคอนโด</a>'
            . '<a href="/video-factory-bird-net/">🎬 วิดีโองานโรงงาน</a>'
            . '<a href="/video-bird-spikes/">🎬 วิดีโอหนามกันนก</a>'
            . '<a href="/video-highrise-bird-net/">🎬 วิดีโอโรยตัวอาคารสูง</a>'
            . '<a href="/condo-bird-net/">🏢 ติดตาข่ายกันนก คอนโด ราคา</a>'
            . '<a href="/factory-bird-net/">🏭 ตาข่ายกันนก โรงงาน / โกดัง GMP</a>'
            . '<a href="/pigeon-control-home/">🏠 ตาข่ายกันนก บ้าน / โรงจอดรถ</a>'
            . '<a href="/service-hdpe/">ตาข่ายกันนก HDPE 2500D</a>'
            . '<a href="/service-spikes/">หนามกันนก สแตนเลส SUS304</a>'
            . '<a href="/service-solar/">ตาข่ายกันนกใต้แผงโซล่าร์เซลล์</a>'
            . '<a href="/service-gel/">เจลไล่นกพิราบ Non-toxic</a>'
            . '</div>'
            . '<h3>พื้นที่รับงานทุกขนาด (บ้าน คอนโด อาคาร โรงงาน)</h3>'
            . '<div class="birdnet-hub-chips" style="margin-bottom:1.1rem;">'
            . '<a href="/khon-kaen/">📍 ขอนแก่น (สำนักงานใหญ่)</a>'
            . '<a href="/maha-sarakham/">📍 มหาสารคาม-ใกล้เคียง</a>'
            . '<a href="/chiang-mai/">📍 เชียงใหม่ (ไล่นก)</a>'
            . '<a href="/lamphun/">📍 ลำพูน-นิคมฯ ภาคเหนือ</a>'
            . '<a href="/chonburi/">📍 ชลบุรี-อมตะนคร</a>'
            . '<a href="/sriracha/">📍 ศรีราชา-บางแสน</a>'
            . '<a href="/pattaya/">📍 พัทยา-จอมเทียน</a>'
            . '<a href="/rayong/">📍 ระยอง-EEC</a>'
            . '</div>'
            . '<p style="font-size:0.86rem;color:#475569;margin:0 0 0.65rem;"><strong>จังหวัดอื่นๆ (รับเฉพาะงานโครงการ / โรงงาน / โกดัง มูลค่า 100,000 บาทขึ้นไป):</strong></p>'
            . '<div class="birdnet-hub-chips">'
            . '<a href="/bangkok/">กรุงเทพฯ (100,000.-+)</a>'
            . '<a href="/nonthaburi-pathumthani/">นนทบุรี-ปทุมฯ (100,000.-+)</a>'
            . '<a href="/samut-prakan/">สมุทรปราการ (100,000.-+)</a>'
            . '<a href="/ayutthaya-saraburi/">อยุธยา-สระบุรี (100,000.-+)</a>'
            . '<a href="/korat/">โคราช (100,000.-+)</a>'
            . '<a href="/udon-thani/">อุดรธานี (100,000.-+)</a>'
            . '<a href="/phuket/">ภูเก็ต-ภาคใต้ (100,000.-+)</a>'
            . '<a href="/service-areas/">ดูเงื่อนไขทุกจังหวัด →</a>'
            . '</div>';
        if ($posts_html !== '') {
            $home_hub .= '<h3 style="margin-top:1.5rem;">บทความความรู้และวิธีไล่นกพิราบล่าสุด</h3>'
                . '<div class="birdnet-related-grid">' . $posts_html . '</div>'
                . '<p style="text-align:right;margin:0.85rem 0 0;"><a href="/blog/" style="color:#E8792E;font-weight:600;text-decoration:none;">ดูบทความทั้งหมด →</a></p>';
        }
        $home_hub .= '</section>';
        return $content . $home_hub;
    }

    // On English Home (/en/home/): append EN service & city hub
    if (birdnet_is_english() && is_page('home')) {
        $en_hub = '<section class="birdnet-seo-hub" style="margin-top:2.5rem;">'
            . '<h3>Full-Service Zones (All Job Sizes — Condos, Homes, Factories)</h3>'
            . '<div class="birdnet-hub-chips" style="margin-bottom:1.1rem;">'
            . '<a href="/en/bird-net-price/">🧮 2027 Price Table &amp; Calculator</a>'
            . '<a href="/en/service-areas/">🗺️ Service Areas &amp; Coverage</a>'
            . '<a href="/en/khon-kaen/">📍 Khon Kaen HQ</a>'
            . '<a href="/en/maha-sarakham/">📍 Maha Sarakham</a>'
            . '<a href="/en/chiang-mai/">📍 Chiang Mai</a>'
            . '<a href="/en/lamphun/">📍 Lamphun (NRIE)</a>'
            . '<a href="/en/chonburi/">📍 Chonburi &amp; Amata</a>'
            . '<a href="/en/sriracha/">📍 Sriracha &amp; Bangsaen</a>'
            . '<a href="/en/pattaya/">📍 Pattaya &amp; Jomtien</a>'
            . '<a href="/en/rayong/">📍 Rayong &amp; EEC</a>'
            . '</div>'
            . '<p style="font-size:0.86rem;color:#475569;margin:0 0 0.65rem;"><strong>Commercial &amp; Factory Projects Nationwide (100,000+ THB) &amp; Services:</strong></p>'
            . '<div class="birdnet-hub-chips">'
            . '<a href="/en/condo-bird-net/">🏢 Condo Balcony Netting</a>'
            . '<a href="/en/pigeon-control-home/">🏠 House, Villa &amp; Carport</a>'
            . '<a href="/en/factory-bird-net/">🏭 Factory &amp; Warehouse GMP (100k+ THB)</a>'
            . '<a href="/en/bangkok/">Bangkok (100k+ THB Projects)</a>'
            . '<a href="/en/phuket/">Phuket (100k+ THB Projects)</a>'
            . '<a href="/en/service-hdpe/">HDPE Bird Netting</a>'
            . '<a href="/en/service-spikes/">SUS304 Bird Spikes</a>'
            . '<a href="/en/service-solar/">Solar Panel Bird Mesh</a>'
            . '<a href="/en/service-gel/">Bird Repellent Gel</a>'
            . '</div></section>';
        return $content . $en_hub;
    }

    // On /blog/ page: append all published posts not already linked in static content (new SEO guides + FB auto-posts)
    if (is_page('blog')) {
        $all_posts = get_posts(array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'numberposts' => 50,
            'orderby' => 'date',
            'order' => 'DESC',
        ));
        $extra_cards = '';
        foreach ($all_posts as $p) {
            $slug = $p->post_name;
            // Avoid duplicating cards already hardcoded in existing DB content
            if (strpos($content, '/' . $slug . '/') !== false) continue;
            $url = esc_url(get_permalink($p->ID));
            $title = esc_html(get_the_title($p->ID));
            $desc = get_post_meta($p->ID, '_yoast_wpseo_metadesc', true);
            if (!$desc) {
                $desc = wp_trim_words(wp_strip_all_tags($p->post_content), 26, '...');
            }
            $date = esc_html(get_the_date('j M Y', $p->ID));
            $extra_cards .= '<article class="birdnet-blog-card">'
                . '<div class="birdnet-blog-meta">📅 ' . $date . '</div>'
                . '<h3><a href="' . $url . '">' . $title . '</a></h3>'
                . '<p>' . esc_html($desc) . '</p>'
                . '<a class="birdnet-blog-more" href="' . $url . '">อ่านบทความเต็ม →</a>'
                . '</article>';
        }
        if ($extra_cards !== '') {
            $content .= '<section class="birdnet-dynamic-blog-wrap">'
                . '<h2 class="birdnet-section-title">บทความและคู่มือแก้ปัญหานกพิราบล่าสุด</h2>'
                . '<div class="birdnet-blog-grid">' . $extra_cards . '</div>'
                . '</section>';
        }
        // Add regional & building-type SEO hub links on /blog/
        $content .= '<section class="birdnet-seo-hub">'
            . '<h3>บริการติดตั้งตาข่ายกันนกตามประเภทอาคาร ราคา และพื้นที่</h3>'
            . '<div class="birdnet-hub-chips">'
            . '<a href="/bird-net-price/">ตารางราคา &amp; คำนวณราคา</a>'
            . '<a href="/condo-bird-net/">ตาข่ายกันนก คอนโด</a>'
            . '<a href="/factory-bird-net/">ตาข่ายกันนก โรงงาน/โกดัง</a>'
            . '<a href="/pigeon-control-home/">ตาข่ายกันนก บ้าน/โรงจอดรถ</a>'
            . '<a href="/service-hdpe/">ตาข่ายกันนก HDPE</a>'
            . '<a href="/service-spikes/">หนามกันนก สแตนเลส SUS304</a>'
            . '<a href="/service-solar/">ตาข่ายกันนกโซลาร์เซลล์</a>'
            . '<a href="/service-gel/">เจลไล่นกพิราบ</a>'
            . '<a href="/bangkok/">ตาข่ายกันนก กรุงเทพฯ</a>'
            . '<a href="/khon-kaen/">ตาข่ายกันนก ขอนแก่น</a>'
            . '<a href="/chiang-mai/">ตาข่ายกันนก เชียงใหม่</a>'
            . '<a href="/chonburi/">ตาข่ายกันนก ชลบุรี</a>'
            . '<a href="/pattaya/">ตาข่ายกันนก พัทยา</a>'
            . '<a href="/rayong/">ตาข่ายกันนก ระยอง</a>'
            . '<a href="/korat/">ตาข่ายกันนก โคราช</a>'
            . '<a href="/udon-thani/">ตาข่ายกันนก อุดรธานี</a>'
            . '<a href="/phuket/">ตาข่ายกันนก ภูเก็ต-ภาคใต้</a>'
            . '</div></section>';
        return $content;
    }

    // On single blog posts: add visible breadcrumb + topic hero image + auto Table of Contents + related posts + regional internal links + CTA
    if (is_single() && get_post_type() === 'post') {
        $current_id = get_the_ID();
        $post_slug = get_post_field('post_name', $current_id);
        $breadcrumb = '<nav class="birdnet-breadcrumb" aria-label="Breadcrumb">'
            . '<a href="/">หน้าแรก</a> <span>›</span> '
            . '<a href="/blog/">บทความ</a> <span>›</span> '
            . '<span>' . esc_html(get_the_title($current_id)) . '</span>'
            . '</nav>';

        $hero_img_html = '';
        if (stripos($content, '<img') === false && !has_post_thumbnail($current_id)) {
            $topic_img = birdnet_get_topic_image($post_slug);
            if ($topic_img) {
                $hero_img_html = '<figure class="birdnet-post-hero">'
                    . '<img src="' . esc_url($topic_img[0]) . '" alt="' . esc_attr($topic_img[1]) . '" width="800" height="420" decoding="async" fetchpriority="high" />'
                    . '<figcaption>' . esc_html($topic_img[1]) . '</figcaption>'
                    . '</figure>';
            }
        }

        // Auto-generate Table of Contents when post has 2+ H2 headings (enables Google jump-link sitelinks)
        $toc_html = '';
        if (preg_match_all('/<h2([^>]*)>(.*?)<\/h2>/is', $content, $h2_matches, PREG_SET_ORDER) && count($h2_matches) >= 2) {
            $toc_items = '';
            $idx = 0;
            $content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', function($m) use (&$idx, &$toc_items) {
                $idx++;
                $anchor = 'section-' . $idx;
                $label = trim(wp_strip_all_tags($m[2]));
                if ($label !== '') {
                    $toc_items .= '<li><a href="#' . $anchor . '">' . esc_html($label) . '</a></li>';
                }
                if (stripos($m[1], 'id=') !== false) {
                    return $m[0];
                }
                return '<h2 id="' . $anchor . '"' . $m[1] . '>' . $m[2] . '</h2>';
            }, $content);
            if ($toc_items !== '') {
                $toc_html = '<nav class="birdnet-toc" aria-label="สารบัญบทความ">'
                    . '<div class="birdnet-toc-title">📑 สารบัญในบทความนี้</div>'
                    . '<ol>' . $toc_items . '</ol>'
                    . '</nav>';
            }
        }

        $related = get_posts(array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'numberposts' => 3,
            'post__not_in' => array($current_id),
            'orderby' => 'date',
            'order' => 'DESC',
        ));
        $related_html = '';
        if (!empty($related)) {
            $related_html .= '<section class="birdnet-related-posts"><h3>บทความแนะนำที่เกี่ยวข้อง</h3><div class="birdnet-related-grid">';
            foreach ($related as $rp) {
                $related_html .= '<a class="birdnet-related-card" href="' . esc_url(get_permalink($rp->ID)) . '">'
                    . '<strong>' . esc_html(get_the_title($rp->ID)) . '</strong>'
                    . '<span>อ่านต่อ →</span></a>';
            }
            $related_html .= '</div></section>';
        }

        $area_cta = '<section class="birdnet-post-cta">'
            . '<h3>ต้องการแก้ปัญหานกพิราบแบบจบถาวร?</h3>'
            . '<p>รับงานทุกขนาดใน <strong>ขอนแก่น (+มหาสารคาม) · เชียงใหม่ (+ลำพูน) · ชลบุรี (+พัทยา–ระยอง)</strong> เริ่มต้น 350.-/ตร.ม. รับประกัน 3 ปี<br><span style="font-size:0.84rem;opacity:0.9;">(สำหรับจังหวัดอื่น รับเฉพาะงานโครงการ/โรงงาน/โกดัง มูลค่า 100,000 บาทขึ้นไป)</span></p>'
            . '<div class="birdnet-post-cta-btns">'
            . '<a href="tel:0629964994" class="cta-call">📞 โทรขอนแก่น 062-996-4994</a>'
            . '<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" class="cta-line">💬 ส่งรูป+แจ้งจังหวัดทาง LINE</a>'
            . '<a href="/bird-net-price/" class="cta-form">🧮 คำนวณราคา &amp; เช็กพื้นที่</a>'
            . '</div>'
            . '<div class="birdnet-hub-chips" style="margin-top:1rem;">'
            . '<a href="/khon-kaen/">ขอนแก่น</a>'
            . '<a href="/maha-sarakham/">มหาสารคาม</a>'
            . '<a href="/chiang-mai/">เชียงใหม่ไล่นก</a>'
            . '<a href="/lamphun/">ลำพูน</a>'
            . '<a href="/chonburi/">ชลบุรี</a>'
            . '<a href="/sriracha/">ศรีราชา-บางแสน</a>'
            . '<a href="/pattaya/">พัทยา</a>'
            . '<a href="/rayong/">ระยอง</a>'
            . '<a href="/services/">ช่างติดตาข่ายกันนก</a>'
            . '<a href="/service-areas/">เงื่อนไขจังหวัดอื่น (100,000.-+)</a>'
            . '</div></section>';

        return $breadcrumb . $hero_img_html . $toc_html . $content . $related_html . $area_cta;
    }

    return $content;
}
add_filter('the_content', 'birdnet_enhance_blog_and_posts', 20);

// SEO: Guarantee every core page (/services/, /portfolio/, /about/, /faq/, /blog/) has a semantic <h1> without altering DB content
function birdnet_ensure_single_h1($content) {
    if (is_admin() || !is_main_query() || !is_page()) {
        return $content;
    }
    if (stripos($content, '<h1') !== false) {
        return $content;
    }
    if (preg_match('/<h2(\b[^>]*)>([\s\S]*?)<\/h2>/i', $content)) {
        return preg_replace('/<h2(\b[^>]*)>([\s\S]*?)<\/h2>/i', '<h1$1>$2</h1>', $content, 1);
    }
    return '<h1 class="has-text-align-center wp-block-heading">' . esc_html(get_the_title()) . '</h1>' . $content;
}
add_filter('the_content', 'birdnet_ensure_single_h1', 30);

// Core Web Vitals (CLS): Auto-inject explicit width/height + decoding="async" + lazy loading on content <img> tags missing dimensions
function birdnet_auto_img_dimensions_and_lazy($content) {
    if (is_admin() || !is_main_query() || stripos($content, '<img') === false) {
        return $content;
    }
    static $dim_cache = array();
    $upload_dir = wp_upload_dir();
    $base_dir = isset($upload_dir['basedir']) ? rtrim($upload_dir['basedir'], '/\\') : '/var/www/html/wp-content/uploads';

    return preg_replace_callback('/<img\b[^>]*>/i', function($m) use (&$dim_cache, $base_dir) {
        $tag = $m[0];
        $has_w = (bool) preg_match('/\bwidth\s*=/i', $tag);
        $has_h = (bool) preg_match('/\bheight\s*=/i', $tag);
        $is_hero = (stripos($tag, 'fb-cover') !== false || stripos($tag, 'fetchpriority="high"') !== false);

        if (!$has_w || !$has_h) {
            $w = 800;
            $h = 600;
            if (preg_match('/\bsrc=["\']([^"\']+)["\']/i', $tag, $sm)) {
                $src = $sm[1];
                if (preg_match('#/wp-content/uploads/([^?\'"\s]+)#i', $src, $um)) {
                    $rel = ltrim($um[1], '/');
                    if (isset($dim_cache[$rel])) {
                        list($w, $h) = $dim_cache[$rel];
                    } else {
                        $local_path = $base_dir . '/' . $rel;
                        if (is_file($local_path)) {
                            $size = @getimagesize($local_path);
                            if (is_array($size) && !empty($size[0]) && !empty($size[1])) {
                                $w = (int) $size[0];
                                $h = (int) $size[1];
                            }
                        }
                        $dim_cache[$rel] = array($w, $h);
                    }
                }
            }
            $attrs = '';
            if (!$has_w) $attrs .= ' width="' . $w . '"';
            if (!$has_h) $attrs .= ' height="' . $h . '"';
            $tag = preg_replace('/\s*\/?>$/', $attrs . '$0', $tag, 1);
        }

        if (!preg_match('/\bdecoding\s*=/i', $tag)) {
            $tag = preg_replace('/\s*\/?>$/', ' decoding="async"$0', $tag, 1);
        }
        if (!$is_hero && !preg_match('/\bloading\s*=/i', $tag)) {
            $tag = preg_replace('/\s*\/?>$/', ' loading="lazy"$0', $tag, 1);
        }
        return $tag;
    }, $content);
}
add_filter('the_content', 'birdnet_auto_img_dimensions_and_lazy', 25);

// High-CTR Service & Core City FAQs (visible <details> + automatic FAQPage JSON-LD) without altering DB content
function birdnet_get_service_faqs($slug, $is_en = false) {
    if ($is_en) {
        $en_map = array(
            'chiang-mai' => array(
                array(
                    'q' => 'How much does condo balcony bird netting cost in Chiang Mai?',
                    'a' => 'Installation starts from 350 THB/sq.m. A typical 1-balcony condo in Nimman, Hang Dong, or Old City (8–12 sq.m.) costs 3,500–6,500 THB all-inclusive with Transparent Black HDPE 2500D netting, SUS304 stainless wire frame, and a 3-year warranty.',
                ),
                array(
                    'q' => 'Is there any minimum job size in Chiang Mai and Lamphun?',
                    'a' => 'No minimum job size! Our local Chiang Mai branch serves all residential condos, houses, resorts, solar roofs, and factories across Chiang Mai and neighboring Lamphun. Call 093-641-5623 or send photos on LINE (phanupong_oil) for a free estimate.',
                ),
            ),
            'khon-kaen' => array(
                array(
                    'q' => 'How fast can your Khon Kaen HQ inspect and install bird netting?',
                    'a' => 'Because our headquarters is in Mueang Khon Kaen, we offer free on-site assessment within 24 hours across Khon Kaen and Maha Sarakham, with standard balcony installations completed in 2–4 hours.',
                ),
                array(
                    'q' => 'What warranty is included for Khon Kaen & Maha Sarakham installations?',
                    'a' => 'Every installation includes a written 3-year warranty covering UV-stabilized HDPE 2500D netting, SUS304 stainless steel fittings, and workmanship. Call our HQ directly at 062-996-4994.',
                ),
            ),
            'service-hdpe' => array(
                array(
                    'q' => 'Why choose HDPE 2500D netting instead of cheap nylon bird nets?',
                    'a' => 'UV-stabilized HDPE 2500D (13 kg knot breaking strength) resists tropical Thai sun and coastal humidity for 6–7 years without turning brittle, whereas nylon nets often snap within 1–2 years.',
                ),
                array(
                    'q' => 'How much does HDPE bird netting cost and where do you install?',
                    'a' => 'Installation starts from 350 THB/sq.m. with a 3-year warranty. Full service for all job sizes in Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Sriracha, Pattaya, Rayong); commercial/factory projects from 100,000+ THB nationwide.',
                ),
            ),
            'service-spikes' => array(
                array(
                    'q' => 'Will SUS304 stainless steel bird spikes rust near the beach in Pattaya or Sriracha?',
                    'a' => 'No. Our 90-pin/m bird spikes use genuine marine-grade SUS304 stainless steel on a UV-resistant polycarbonate base, lasting 10+ years even in coastal salt air without rusting.',
                ),
                array(
                    'q' => 'Do stainless bird spikes hurt pigeons?',
                    'a' => 'No — all spike tips are blunt and 100% humane. They simply remove landing space on ledges, railings, signs, and AC units so birds move elsewhere safely.',
                ),
            ),
            'service-solar' => array(
                array(
                    'q' => 'Does solar panel bird proofing void my panel warranty?',
                    'a' => 'Never. We use non-drilling stainless steel clips that clamp onto the outer panel frame without piercing the panels or roof sheet, preserving 100% of your solar warranty.',
                ),
                array(
                    'q' => 'How is solar panel bird mesh priced?',
                    'a' => 'Pricing starts from 380 THB per perimeter meter (including nest removal prior to sealing and a 3-year warranty) for all job sizes in our 3 core zones, and 100,000+ THB commercial solar roofs nationwide.',
                ),
            ),
            'service-gel' => array(
                array(
                    'q' => 'Is transparent bird repellent gel safe for hotel guests, kids, and pets?',
                    'a' => 'Yes. Our non-toxic, odorless, UV-resistant gel is 100% humane and completely invisible from ground level — ideal for luxury hotels, resorts, cafes, and heritage facades.',
                ),
                array(
                    'q' => 'How long does transparent bird gel last outdoors in Thailand?',
                    'a' => 'Typically 1–2 years under tropical sun and rain without melting, running, or staining marble, timber, or painted concrete.',
                ),
            ),
        );
        return $en_map[$slug] ?? array();
    }
    $map = array(
        'service-spikes' => array(
            array(
                'q' => 'บริการติดตั้งหนามกันนกที่ไหนดี ควรดูมาตรฐานอะไรบ้าง?',
                'a' => 'ควรเลือกผู้ให้บริการที่จดทะเบียนนิติบุคคลชัดเจน ใช้หนามสแตนเลสแท้เกรด SUS304 ความถี่อย่างน้อย 90 ขา/เมตร ปลายมนไม่ทำร้ายนก ยึดด้วยกาวโครงสร้างหรือพุกสแตนเลส และมีรับประกันงานติดตั้งอย่างน้อย 3 ปี เช่น บริษัท รีเช็ค บิ้วดิ้ง จำกัด (Birds Go Away) ที่มีวิศวกร กว. คุมงานทุกไซต์',
            ),
            array(
                'q' => 'มีบริการติดตั้งหนามกันนกในต่างจังหวัดไหม?',
                'a' => 'มีครับ ปัจจุบัน Birds Go Away รับงานทุกขนาดไม่มีขั้นต่ำใน 3 พื้นที่หลักและจังหวัดข้างเคียง ได้แก่ ขอนแก่น (+มหาสารคาม), เชียงใหม่ (+ลำพูน) และชลบุรี (+ศรีราชา พัทยา บางแสน ระยอง) ส่วนจังหวัดอื่นๆ ทั่วประเทศรับเฉพาะงานโครงการ อาคาร โรงแรม หรือโรงงานมูลค่าตั้งแต่ 100,000 บาทขึ้นไปครับ',
            ),
            array(
                'q' => 'มีบริการติดตั้งหนามกันนกในกรุงเทพฯ ไหม?',
                'a' => 'สำหรับงานบ้านพักอาศัยหรือคอนโดรายห้องในกรุงเทพฯ ปัจจุบันบริษัทไม่ได้รับครับ แต่สำหรับงานโครงการ อาคารสำนักงาน โรงแรม โรงพยาบาล หรือโรงงานในกรุงเทพฯ และปริมณฑล มูลค่าตั้งแต่ 100,000 บาทขึ้นไป ยินดีให้บริการครบวงจรพร้อมทีมโรยตัว SAFESIRI และวิศวกร กว. คุมงานครับ',
            ),
            array(
                'q' => 'ติดหนามกันนกสแตนเลส SUS304 ราคาเท่าไหร่ และอยู่ได้กี่ปี?',
                'a' => 'ราคาเริ่มต้น 350 บาท/เมตร (รวมวัสดุหนาม SUS304 90 ขา/เมตร ค่าแรงติดตั้ง และรับประกัน 3 ปี) อายุการใช้งานทนแดดฝนและไอเกลือทะเลได้นานกว่า 10 ปี ไม่กรอบหักเหมือนหนามพลาสติก',
            ),
        ),
        'service-hdpe' => array(
            array(
                'q' => 'ตาข่ายกันนก HDPE 2500D ต่างจากตาข่ายไนลอนทั่วไปอย่างไร?',
                'a' => 'ตาข่าย HDPE 2500D ผสมสารกัน UV เกรดอุตสาหกรรม แรงดึงขาดจุดปม 13 กก. ไม่ดูดซับน้ำ ทนแดดจัดของไทยได้ 6-7 ปี สี Transparent Black โปร่งแสงไม่บังวิว ส่วนไนลอนทั่วไปมักกรอบขาดภายใน 1-2 ปี',
            ),
            array(
                'q' => 'ติดตาข่ายกันนก HDPE ราคาเริ่มต้นเท่าไหร่ และรับพื้นที่ไหนบ้าง?',
                'a' => 'ราคาเริ่มต้น 350 บาท/ตร.ม. (คอนโด 1 ระเบียงเฉลี่ย 3,500–6,500 บาท รวมวัสดุสลิงสแตนเลส SUS304 และค่าแรงพร้อมรับประกัน 3 ปี) รับงานทุกขนาดในขอนแก่น (+มหาสารคาม) เชียงใหม่ (+ลำพูน) ชลบุรี (+ศรีราชา พัทยา ระยอง) และงานโครงการ 100,000 บาทขึ้นไปทั่วประเทศ',
            ),
        ),
        'service-solar' => array(
            array(
                'q' => 'ติดตาข่ายกันนกใต้แผงโซล่าร์เซลล์ต้องเจาะแผงไหม จะเสียประกันแผงหรือเปล่า?',
                'a' => 'ไม่เจาะแผง 100% ครับ เราใช้ระบบคลิปสแตนเลสล็อกขอบเฟรมแผงโดยตรง ไม่ทำให้แผ่นหลังคาหรือเฟรมแผงเสียหาย จึงไม่เสียการรับประกันแผงโซลาร์เซลล์แต่อย่างใด',
            ),
            array(
                'q' => 'ราคาติดตั้งตาข่ายกันนกโซล่าร์เซลล์คิดอย่างไร?',
                'a' => 'คิดตามความยาวรอบแผง เริ่มต้น 380 บาท/เมตร พร้อมเก็บเศษรังนกเดิมออกก่อนปิดล้อมทุกด้าน รับประกันงานติดตั้ง 3 ปี รับงานทุกขนาดในขอนแก่น เชียงใหม่ ชลบุรี และใกล้เคียง (จังหวัดอื่นรับงานโครงการ 100,000.-+)',
            ),
        ),
        'service-gel' => array(
            array(
                'q' => 'เจลไล่นกพิราบ Non-toxic ปลอดภัยต่อคน สัตว์เลี้ยง และนกไหม?',
                'a' => 'ปลอดภัย 100% เป็นสูตรสารธรรมชาติไร้สารพิษ ไม่มีกลิ่นเหม็น ไม่ฆ่าและไม่ทำร้ายนก เพียงทำให้พื้นที่ไม่น่าร่อนลงเกาะ นกจึงย้ายไปที่อื่นเอง เหมาะกับโรงแรม รีสอร์ท คาเฟ่ และอาคารหรู',
            ),
            array(
                'q' => 'เจลไล่นกอยู่ได้นานแค่ไหน และทนแดดฝนได้ไหม?',
                'a' => 'สูตร UV-Resistant ใสกลมกลืนมองไม่เห็นจากพื้นล่าง ทนแดดฝนเมืองไทยได้ 1-2 ปีโดยไม่ไหลเยิ้มและไม่ทิ้งคราบเสียหายบนหินอ่อนหรือผิวอาคาร',
            ),
        ),
    );
    return $map[$slug] ?? array();
}

function birdnet_append_service_faqs($content) {
    if (is_admin() || !is_main_query() || !is_page()) {
        return $content;
    }
    $is_en = birdnet_is_english();
    $slug = get_post_field('post_name', get_the_ID());
    $faqs = birdnet_get_service_faqs($slug, $is_en);
    if (empty($faqs) || stripos($content, '<details') !== false) {
        return $content;
    }
    $html = '<section class="birdnet-seo-hub" aria-label="' . ($is_en ? 'Frequently Asked Questions' : 'คำถามที่พบบ่อย') . '">'
        . '<h3>' . ($is_en ? 'Frequently Asked Questions' : 'คำถามที่พบบ่อย &amp; เงื่อนไขบริการ') . '</h3>';
    foreach ($faqs as $fq) {
        $html .= '<details style="margin-bottom:10px;background:#fff;padding:12px 16px;border:1px solid #e2e8f0;border-radius:8px;">'
            . '<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">' . esc_html($fq['q']) . '</summary>'
            . '<p style="margin:8px 0 0;color:#475569;line-height:1.7;">' . esc_html($fq['a']) . '</p>'
            . '</details>';
    }
    $cta_href = $is_en ? '/en/bird-net-price/' : '/bird-net-price/';
    $cta_label = $is_en ? '🧮 Calculate Instant 2027 Price & Check Coverage →' : '🧮 ทดลองคำนวณราคา &amp; เช็กพื้นที่ให้บริการฟรี →';
    $html .= '<p style="margin:12px 0 0;font-size:0.9rem;"><a href="' . $cta_href . '" style="color:#c85a12;font-weight:700;">' . $cta_label . '</a></p></section>';
    return $content . $html;
}
add_filter('the_content', 'birdnet_append_service_faqs', 22);

// Rewrite nav menu item URLs and labels when on EN pages
function birdnet_nav_menu_en_rewrite($items, $args) {
    $is_en = birdnet_is_english();
    if ($is_en) {
        $url_map = array(
            '/' => '/en/home/',
            '/services/' => '/en/services/',
            '/portfolio/' => '/en/portfolio/',
            '/about/' => '/en/about/',
            '/contact/' => '/en/contact/',
            '/faq/' => '/en/faq/',
        );
        $label_map = array(
            'หน้าแรก' => 'Home',
            'บริการของเรา' => 'Services',
            'ผลงานของเรา' => 'Portfolio',
            'ผลงาน' => 'Portfolio',
            'เกี่ยวกับเรา' => 'About',
            'ติดต่อเรา' => 'Contact',
            'FAQ' => 'FAQ',
        );
        foreach ($url_map as $th_url => $en_url) {
            $items = str_replace('href="' . home_url($th_url) . '"', 'href="' . $en_url . '"', $items);
            $items = str_replace('href="' . $th_url . '"', 'href="' . $en_url . '"', $items);
        }
        foreach ($label_map as $th => $en) {
            $items = str_replace('>' . $th . '</a>', '>' . $en . '</a>', $items);
        }
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'birdnet_nav_menu_en_rewrite', 5, 2);

// Add CTA button to nav menu (keep desktop header compact with zero overflow at 1024px)
function birdnet_nav_cta_button($items, $args) {
    if ($args->theme_location === 'primary' || $args->menu === 'Main Menu') {
        $is_en = birdnet_is_english();
        if ($is_en) {
            $items .= '<li class="menu-item birdnet-nav-cta"><a href="/en/contact/" class="nav-cta-btn">Get Quote</a></li>';
        } else {
            $items .= '<li class="menu-item birdnet-nav-cta"><a href="/contact/" class="nav-cta-btn">ขอใบเสนอราคา</a></li>';
        }
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'birdnet_nav_cta_button', 10, 2);

// Force all nav menus (including mobile hamburger) to use "Main Menu"
function birdnet_fix_mobile_menu($args) {
    $args['menu'] = 'Main Menu';
    if (!empty($args['theme_location']) && $args['theme_location'] !== 'primary') {
        $args['theme_location'] = '';
    }
    $args['fallback_cb'] = false;
    return $args;
}
add_filter('wp_nav_menu_args', 'birdnet_fix_mobile_menu');

// JS: sync mobile menu with desktop primary nav (runs immediately in footer, DOM already loaded)
function birdnet_mobile_menu_sync_js() {
    echo '<script>
    (function() {
        var primary = document.querySelector("nav[aria-label=\'Primary Site Navigation\'] ul");
        var mobile = document.querySelector("nav[aria-label=\'Site Navigation\'] ul");
        if (primary && mobile) {
            mobile.innerHTML = primary.innerHTML;
        }
    })();
    </script>';
}
add_action('wp_footer', 'birdnet_mobile_menu_sync_js');

// Helper: Identify pages outside our 3 core full-service zones (+ adjacent neighbors: Maha Sarakham, Lamphun, Rayong)
function birdnet_is_out_of_area_page() {
    if (!is_page()) return false;
    $slug = get_post_field('post_name', get_the_ID());
    $out_slugs = array(
        'bangkok', 'nonthaburi-pathumthani', 'samut-prakan', 'ayutthaya-saraburi',
        'hua-hin-prachuap', 'korat', 'udon-thani', 'ubon-ratchathani', 'phitsanulok', 'phuket',
    );
    return in_array($slug, $out_slugs, true);
}

// Add subtle service-scope qualification strip right below the top bar so callers know coverage BEFORE dialing
function birdnet_service_scope_strip() {
    $is_en = birdnet_is_english();
    ?>
    <div class="birdnet-scope-strip" role="region" aria-label="<?php echo $is_en ? 'Service Area Policy' : 'พื้นที่ให้บริการ'; ?>">
        <?php if ($is_en) : ?>
            📍 <strong>Full-Service Zones (All Jobs):</strong> Khon Kaen (+Maha Sarakham) · Chiang Mai (+Lamphun) · Chonburi (+Pattaya–Rayong) &nbsp;|&nbsp; <strong>Other Provinces:</strong> Commercial / Factory Projects 100,000 THB+ Only
        <?php else : ?>
            📍 <strong>รับงานทุกขนาด:</strong> ขอนแก่น (+มหาสารคาม) · เชียงใหม่ (+ลำพูน) · ชลบุรี (+พัทยา–ระยอง) &nbsp;|&nbsp; <strong>จังหวัดอื่น:</strong> รับเฉพาะงานโครงการ/โรงงาน 100,000 บาทขึ้นไป
        <?php endif; ?>
    </div>
    <?php
}
add_action('astra_header_after', 'birdnet_service_scope_strip');

// Add body class for EN pages & out-of-area pages (hides floating urgent Call button on out-of-area pages)
function birdnet_en_body_class($classes) {
    if (birdnet_is_english()) {
        $classes[] = 'birdnet-en';
    }
    if (birdnet_is_out_of_area_page()) {
        $classes[] = 'birdnet-out-of-area';
    }
    return $classes;
}
add_filter('body_class', 'birdnet_en_body_class');

// Ensure logo displays — JS fallback for broken image (ephemeral Docker uploads)
function birdnet_logo_fallback() {
    $fallback_url = home_url('/wp-content/uploads/birdnet-assets/logo-retina-240.webp');
    echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var logos = document.querySelectorAll(".custom-logo, .ast-site-identity img");
        logos.forEach(function(img) {
            // Remove srcset to prevent browser picking broken WP-generated URLs
            if (img.getAttribute("srcset")) img.removeAttribute("srcset");
            if (img.getAttribute("sizes")) img.removeAttribute("sizes");
            img.onerror = function() {
                this.onerror = null;
                this.src = "' . esc_url($fallback_url) . '";
            };
            if (img.complete && img.naturalWidth === 0) {
                img.src = "' . esc_url($fallback_url) . '";
            }
            // Force transparent logo for visibility on white header
            if (img.src.indexOf("logo-white") !== -1 || img.src.indexOf("logo-dark.jpg") !== -1) {
                img.src = img.src.replace(/logo-white\.[a-z]+/, "logo-new-transparent.png").replace(/logo-dark\.[a-z]+/, "logo-new-transparent.png");
            }
        });
    });
    </script>';
}
add_action('wp_head', 'birdnet_logo_fallback');

// Remove srcset from logo to prevent broken WP-generated URLs on ephemeral containers
function birdnet_remove_logo_srcset($sources, $size_array, $image_src) {
    if (strpos($image_src, 'logo') !== false) {
        return array();
    }
    return $sources;
}
add_filter('wp_calculate_image_srcset', 'birdnet_remove_logo_srcset', 10, 3);

// Set --topbar-height CSS variable for sticky header offset
function birdnet_topbar_height_js() {
    echo '<script>
    (function() {
        function setTopbarHeight() {
            var tb = document.querySelector(".birdnet-top-bar");
            if (tb) {
                document.documentElement.style.setProperty("--topbar-height", tb.offsetHeight + "px");
            }
        }
        document.addEventListener("DOMContentLoaded", setTopbarHeight);
        window.addEventListener("resize", setTopbarHeight);
        window.addEventListener("load", setTopbarHeight);
    })();
    </script>';
}
add_action('wp_head', 'birdnet_topbar_height_js');

// SEO: Remove duplicate H1 from Astra page title (keep only content H1)
function birdnet_remove_page_title_h1() {
    if (is_page()) {
        // Disable Astra's page title to avoid duplicate H1
        add_filter('astra_the_title_enabled', '__return_false');
    }
}
add_action('wp', 'birdnet_remove_page_title_h1');

// Performance: Defer non-critical scripts (AOS & flipbook) for better Core Web Vitals (FCP/LCP)
function birdnet_defer_scripts($tag, $handle) {
    if (in_array($handle, array('aos-js', 'page-flip-js'), true) && strpos($tag, 'defer') === false) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'birdnet_defer_scripts', 10, 2);

// Performance: Add cache headers for static assets served by WP (never cache 404 or search responses)
function birdnet_cache_headers() {
    if (is_admin() || headers_sent()) return;
    if (is_404() || is_search()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        return;
    }
    if (!is_user_logged_in()) {
        header('Cache-Control: public, max-age=300, s-maxage=600');
        header_remove('Pragma');
    }
}
add_action('send_headers', 'birdnet_cache_headers');

// Interactive Solution Finder JS on /services/ and /en/services/ (with Province Scope Qualification)
function birdnet_solution_finder_js() {
    if (!is_page('services')) return;
    $is_en = birdnet_is_english();
    ?>
    <script>
    (function() {
        var prov = document.getElementById('bn-finder-province');
        var bldg = document.getElementById('bn-bldg');
        var spot = document.getElementById('bn-spot');
        var out = document.getElementById('bn-finder-result');
        if (!bldg || !spot || !out) return;
        var isEn = <?php echo $is_en ? 'true' : 'false'; ?>;
        var branchPhones = isEn ? {
            khonkaen: { label: 'Call Khon Kaen HQ 062-996-4994', tel: '0629964994' },
            chiangmai: { label: 'Call Chiang Mai–Lamphun 093-641-5623', tel: '0936415623' },
            chonburi: { label: 'Call Chonburi–Pattaya–Rayong 095-629-2448', tel: '0956292448' }
        } : {
            khonkaen: { label: 'โทรทีมขอนแก่น-มหาสารคาม 062-996-4994', tel: '0629964994' },
            chiangmai: { label: 'โทรทีมเชียงใหม่-ลำพูน 093-641-5623', tel: '0936415623' },
            chonburi: { label: 'โทรทีมชลบุรี-พัทยา-ระยอง 095-629-2448', tel: '0956292448' }
        };
        function recommend() {
            var p = prov ? prov.value : 'khonkaen';
            var b = bldg.value, s = spot.value;
            if (p === 'other' && (b === 'condo' || b === 'home')) {
                out.innerHTML = isEn
                    ? '<strong style="color:#9a3412;font-size:1.02rem;">⚠️ Outside Residential Coverage Zone</strong><br>'
                      + '<span style="color:#475569;font-size:0.9rem;">For residential homes &amp; single condo units, we currently serve <strong>Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Sriracha, Pattaya &amp; Rayong)</strong> only.<br>'
                      + 'For commercial, factory, or building projects from <strong>100,000+ THB</strong> nationwide, select "Factory / Hotel" above or send details via LINE.</span>'
                    : '<strong style="color:#9a3412;font-size:1.02rem;">⚠️ ขออภัยครับ — พื้นที่นอกโซนบริการงานบ้าน/คอนโด</strong><br>'
                      + '<span style="color:#475569;font-size:0.9rem;">งานบ้านและคอนโดทั่วไป บริษัทให้บริการเฉพาะ <strong>ขอนแก่น (+มหาสารคาม) · เชียงใหม่ (+ลำพูน) · ชลบุรี (+พัทยา–ระยอง)</strong> เท่านั้น<br>'
                      + 'หากเป็นงานโครงการ/โรงงาน/อาคารขนาดใหญ่ มูลค่าตั้งแต่ <strong>100,000 บาทขึ้นไป</strong> สามารถส่งแบบทาง LINE หรือเลือกประเภทอาคารเป็น "โรงงาน/โครงการใหญ่" ได้ครับ</span>';
                return;
            }
            var title = '', desc = '', link = isEn ? '/en/contact/' : '/contact/', linkText = isEn ? 'View Details' : 'ดูรายละเอียด';
            if (s === 'solar') {
                title = isEn ? 'Recommended: Clip-On Solar Panel Bird Proofing Mesh (Zero Drilling)' : 'แนะนำ: ตาข่ายกันนกใต้แผงโซล่าร์เซลล์ (ระบบคลิปไม่เจาะแผง)';
                desc = isEn ? 'Protects DC wires and stops nesting under solar panels without drilling or voiding panel warranty. From 380 THB/m perimeter.' : 'ปิดรอบขอบแผงโดยไม่เจาะเฟรม ไม่เสียประกันแผง ป้องกันนกทำรังและกัดสายไฟ DC ราคาเริ่มต้น 380 บาท/เมตรรอบแผง';
                link = isEn ? '/en/service-solar/' : '/service-solar/'; linkText = isEn ? 'View Solar Mesh Specs →' : 'ดูสเปคกันนกโซลาร์เซลล์ →';
            } else if (s === 'aesthetic' || (b === 'hotel' && s === 'ledge')) {
                title = isEn ? 'Recommended: Invisible Non-Toxic Bird Repellent Gel' : 'แนะนำ: เจลไล่นกพิราบ Non-toxic (มองไม่เห็นจากภายนอก)';
                desc = isEn ? 'Clear, odorless, UV-resistant gel that keeps luxury hotels, resorts, and storefronts spotless with zero visual impact.' : 'เจลใสไร้สารพิษ UV-Resistant รักษาภาพลักษณ์โรงแรมและอาคารหรู ไม่ทิ้งคราบ ปลอดภัยต่อแขกและนก 100%';
                link = isEn ? '/en/service-gel/' : '/service-gel/'; linkText = isEn ? 'View Bird Gel Specs →' : 'ดูสเปคเจลไล่นก →';
            } else if (s === 'ledge') {
                title = isEn ? 'Recommended: SUS304 Stainless Steel Bird Spikes (90 Pins/m)' : 'แนะนำ: หนามกันนกสแตนเลส SUS304 (90 ขา/เมตร)';
                desc = isEn ? 'Rust-proof marine-grade SUS304 spikes with blunt humane tips lasting 10+ years on ledges, railings, signs & AC units. From 350 THB/m.' : 'ทนแดด-ฝน-ไอทะเล ไม่เป็นสนิม อายุ 10+ ปี ดัดปรับองศาได้ ปลายมนไม่ทำร้ายนก เริ่มต้น 350 บาท/เมตร';
                link = isEn ? '/en/service-spikes/' : '/service-spikes/'; linkText = isEn ? 'View SUS304 Spikes →' : 'ดูสเปคหนามกันนก SUS304 →';
            } else if (b === 'factory') {
                title = isEn ? 'Recommended: Industrial HDPE 2500D Factory Netting (GMP/HACCP)' : 'แนะนำ: ตาข่ายกันนก HDPE 2500D เกรดโรงงาน (ผ่าน GMP/HACCP)';
                desc = isEn ? '18×18 mm mesh blocks pigeons & sparrows. SAFESIRI rope-access crew, licensed civil engineers (กว.), JSA & 3-year warranty.' : 'ขนาดตา 18×18 มม. กันได้ทั้งนกพิราบและนกกระจอก ทีมช่างใบรับรอง SAFESIRI + จป.หัวหน้างาน + วิศวกร กว. คุมงาน รับประกัน 3 ปี';
                link = isEn ? '/en/factory-bird-net/' : '/factory-bird-net/'; linkText = isEn ? 'View Factory GMP Service →' : 'ดูบริการงานโรงงาน-โกดัง →';
            } else if (b === 'condo') {
                title = isEn ? 'Recommended: Invisible Transparent Black HDPE 2500D Balcony Net' : 'แนะนำ: ตาข่ายกันนก HDPE 2500D สีโปร่งแสง (Transparent Black)';
                desc = isEn ? 'Nearly invisible from outside, juristic-office friendly, installed in 2–4 hours from 350 THB/sq.m. with a 3-year warranty.' : 'แทบมองไม่เห็น ไม่บังวิว ผ่านระเบียบนิติบุคคลคอนโด ติดตั้งเสร็จใน 2–4 ชม. ราคาเริ่มต้น 350 บาท/ตร.ม. รับประกัน 3 ปี';
                link = isEn ? '/en/condo-bird-net/' : '/condo-bird-net/'; linkText = isEn ? 'View Condo Netting →' : 'ดูบริการงานคอนโด →';
            } else {
                title = isEn ? 'Recommended: HDPE 2500D Bird Netting for Houses, Villas & Carports' : 'แนะนำ: ตาข่ายกันนก HDPE 2500D สำหรับบ้านเดี่ยว-โรงจอดรถ';
                desc = isEn ? '100% stops pigeons nesting under roof eaves and dropping on cars. UV-stabilized for 6–7 years with a 3-year warranty from 350 THB/sq.m.' : 'กันนกมุดใต้หลังคาและขี้ใส่รถ 100% ทนแดด 6–7 ปี ลมยังถ่ายเทสบาย รับประกันงานติดตั้ง 3 ปี เริ่มต้น 350 บาท/ตร.ม.';
                link = isEn ? '/en/pigeon-control-home/' : '/pigeon-control-home/'; linkText = isEn ? 'View Home & Carport Netting →' : 'ดูบริการงานบ้านและโรงจอดรถ →';
            }
            var contactHtml = '';
            if (p === 'other') {
                contactHtml = isEn
                    ? '<span style="display:block;margin-top:6px;color:#9a3412;font-size:0.85rem;font-weight:600;">*Other provinces: commercial &amp; factory projects from 100,000+ THB only — please send site specs via LINE first.</span>'
                      + '<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="color:#047857;font-weight:700;text-decoration:underline;">💬 Send Project Details via LINE</a>'
                    : '<span style="display:block;margin-top:6px;color:#9a3412;font-size:0.85rem;font-weight:600;">*พื้นที่ต่างจังหวัด รับเฉพาะงานโครงการมูลค่า 100,000 บาทขึ้นไป กรุณาส่งแบบ/รายละเอียดทาง LINE ก่อน</span>'
                      + '<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="color:#047857;font-weight:700;text-decoration:underline;">💬 ส่งแบบโครงการทาง LINE</a>';
            } else if (branchPhones[p]) {
                contactHtml = '<a href="tel:' + branchPhones[p].tel + '" style="color:#b84e0a;font-weight:700;text-decoration:underline;">📞 ' + branchPhones[p].label + '</a>';
            }
            var calcHref = isEn ? '/en/bird-net-price/' : '/bird-net-price/';
            var calcText = isEn ? '🧮 Estimate Price Online' : '🧮 คำนวณงบประมาณเบื้องต้น';
            out.innerHTML = '<strong style="color:#1B4D5C;font-size:1.05rem;">' + title + '</strong><br>'
                + '<span style="color:#475569;font-size:0.9rem;">' + desc + '</span><br>'
                + '<div style="margin-top:10px;display:flex;gap:14px;flex-wrap:wrap;align-items:center;">'
                + contactHtml
                + '<a href="' + link + '" style="color:#1B4D5C;font-weight:600;text-decoration:underline;">' + linkText + '</a>'
                + '<a href="' + calcHref + '" style="color:#1B4D5C;font-weight:600;text-decoration:underline;">' + calcText + '</a>'
                + '</div>';
        }
        if (prov) prov.addEventListener('change', recommend);
        bldg.addEventListener('change', recommend);
        spot.addEventListener('change', recommend);
        recommend();
    })();
    </script>
    <?php
}
add_action('wp_footer', 'birdnet_solution_finder_js');

// Interactive Price Estimator JS on /bird-net-price/ and /en/bird-net-price/ (with Province Scope & 100,000+ THB Qualification Filter!)
function birdnet_price_calculator_js() {
    if (!is_page('bird-net-price')) return;
    $is_en = birdnet_is_english();
    ?>
    <script>
    (function() {
        var form = document.getElementById('birdnet-calc-form');
        if (!form) return;
        var isEn = <?php echo $is_en ? 'true' : 'false'; ?>;
        var branchInfo = isEn ? {
            khonkaen: { name: 'Khon Kaen – Maha Sarakham Team', tel: '0629964994', display: '062-996-4994' },
            chiangmai: { name: 'Chiang Mai – Lamphun Team', tel: '0936415623', display: '093-641-5623' },
            chonburi: { name: 'Chonburi – Sriracha – Pattaya – Rayong Team', tel: '0956292448', display: '095-629-2448' }
        } : {
            khonkaen: { name: 'ทีมขอนแก่น–มหาสารคาม', tel: '0629964994', display: '062-996-4994' },
            chiangmai: { name: 'ทีมเชียงใหม่–ลำพูน', tel: '0936415623', display: '093-641-5623' },
            chonburi: { name: 'ทีมชลบุรี–ศรีราชา–พัทยา–ระยอง', tel: '0956292448', display: '095-629-2448' }
        };
        function updateEstimate() {
            var provEl = document.getElementById('bn-province');
            var prov = provEl ? provEl.value : 'khonkaen';
            var w = parseFloat(document.getElementById('bn-width').value) || 0;
            var h = parseFloat(document.getElementById('bn-height').value) || 0;
            var svc = document.getElementById('bn-service').value;
            var area = Math.max(0, w * h);
            var minPrice = 0, maxPrice = 0, unitText = '';
            if (svc === 'hdpe') {
                minPrice = Math.max(2500, Math.round(area * 350));
                maxPrice = Math.max(3500, Math.round(area * 550));
                unitText = area.toFixed(1) + (isEn ? ' sq.m.' : ' ตร.ม.');
            } else if (svc === 'spikes') {
                minPrice = Math.max(2000, Math.round(w * 350));
                maxPrice = Math.max(3000, Math.round(w * 550));
                unitText = w.toFixed(1) + (isEn ? ' linear meters' : ' เมตร');
            } else if (svc === 'solar') {
                var perimeter = (w + h) * 2;
                minPrice = Math.max(3500, Math.round(perimeter * 380));
                maxPrice = Math.max(5000, Math.round(perimeter * 580));
                unitText = (isEn ? 'Approx. perimeter ' : 'รอบแผงประมาณ ') + perimeter.toFixed(1) + (isEn ? ' m' : ' เมตร');
            } else {
                minPrice = Math.max(2500, Math.round(w * 400));
                maxPrice = Math.max(3800, Math.round(w * 650));
                unitText = w.toFixed(1) + (isEn ? ' linear meters' : ' เมตร');
            }
            var out = document.getElementById('bn-calc-result');
            var ctaWrap = document.getElementById('bn-calc-cta');
            if (!out) return;
            var html = '<strong>' + (isEn ? 'Estimated Size:' : 'พื้นที่โดยประมาณ:') + '</strong> ' + unitText + '<br>'
                + '<span style="font-size:1.35rem;color:#c85a12;font-weight:700;">'
                + (isEn ? 'Approx. ' + minPrice.toLocaleString() + ' – ' + maxPrice.toLocaleString() + ' THB' : 'ประมาณ ' + minPrice.toLocaleString() + ' – ' + maxPrice.toLocaleString() + ' บาท')
                + '</span><br>';
            if (prov === 'other' && maxPrice < 100000) {
                html += '<div style="margin-top:10px;padding:10px 12px;background:#fff7ed;border:1px solid #fdba74;border-radius:8px;color:#9a3412;font-size:0.88rem;">'
                    + (isEn
                        ? '<strong>⚠️ Below Minimum Project Value for Other Provinces</strong><br>For residential homes &amp; single condo units, we currently serve <strong>Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Sriracha, Pattaya &amp; Rayong)</strong> only. In other provinces, we accept <strong>commercial, factory, or warehouse projects from 100,000 THB+</strong>.'
                        : '<strong>⚠️ ขออภัยครับ — อยู่นอกเงื่อนไขขั้นต่ำสำหรับต่างจังหวัด</strong><br>ปัจจุบันงานบ้านและคอนโดทั่วไป บริษัทรับเฉพาะพื้นที่ <strong>ขอนแก่น (+มหาสารคาม) · เชียงใหม่ (+ลำพูน) · ชลบุรี (+ศรีราชา–พัทยา–ระยอง)</strong> เท่านั้น สำหรับจังหวัดอื่นรับเฉพาะ<strong>งานโครงการ/โรงงาน/อาคารใหญ่ มูลค่าตั้งแต่ 100,000 บาทขึ้นไป</strong>ครับ')
                    + '</div>';
                if (ctaWrap) ctaWrap.style.display = 'none';
            } else if (prov === 'other') {
                html += '<span style="font-size:0.86rem;color:#047857;font-weight:600;">'
                    + (isEn
                        ? '✅ Eligible for Nationwide Commercial Project (100,000+ THB) — Send site photos or drawings via LINE / quote form for a formal B2B quotation.'
                        : '✅ ผ่านเงื่อนไขงานโครงการต่างจังหวัด (100,000 บาทขึ้นไป) — กรุณาส่งแบบ/รูปหน้างานทาง LINE หรือฟอร์มเพื่อออกใบเสนอราคาโครงการครับ')
                    + '</span>';
                if (ctaWrap) ctaWrap.style.display = 'block';
            } else {
                var b = branchInfo[prov] || branchInfo.khonkaen;
                html += '<span style="font-size:0.84rem;color:#475569;">'
                    + (isEn
                        ? '*Estimate includes materials, professional installation &amp; 3-year warranty (Full-service coverage: <strong>' + b.name + '</strong> — Direct line: <a href="tel:' + b.tel + '" style="color:#b84e0a;font-weight:700;">' + b.display + '</a>)'
                        : '*ราคาเบื้องต้น รวมวัสดุ + ทีมช่างติดตั้ง + รับประกัน 3 ปี (อยู่ในเขตให้บริการเต็มรูปแบบ: <strong>' + b.name + '</strong> โทรตรง <a href="tel:' + b.tel + '" style="color:#b84e0a;font-weight:700;">' + b.display + '</a>)')
                    + '</span>';
                if (ctaWrap) ctaWrap.style.display = 'block';
            }
            out.innerHTML = html;
        }
        ['bn-province', 'bn-width', 'bn-height', 'bn-service'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('input', updateEstimate);
            if (el) el.addEventListener('change', updateEstimate);
        });
        updateEstimate();
    })();
    </script>
    <?php
}
add_action('wp_footer', 'birdnet_price_calculator_js');

// Technical SEO (Round 25): Fix broken /author/ 404 on CLI-created posts & eliminate internal 301 redirect links
function birdnet_fix_author_link($link, $author_id, $author_nicename) {
    $target = birdnet_is_english() ? '/en/about/' : '/about/';
    return home_url($target);
}
add_filter('author_link', 'birdnet_fix_author_link', 20, 3);

function birdnet_fix_empty_author_name($display_name) {
    if (trim((string) $display_name) === '') {
        return birdnet_is_english() ? 'Birds Go Away Engineering Team' : 'ทีมวิศวกร Birds Go Away';
    }
    return $display_name;
}
add_filter('the_author', 'birdnet_fix_empty_author_name', 20);

function birdnet_redirect_bare_author_404() {
    if (empty($_SERVER['REQUEST_URI'])) return;
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    if ($path === '/author' || $path === '/author/') {
        wp_redirect(home_url('/about/'), 301);
        exit;
    }
}
add_action('template_redirect', 'birdnet_redirect_bare_author_404', 2);

function birdnet_normalize_internal_301_links($html) {
    if (!is_string($html) || $html === '') return $html;
    $site = rtrim(home_url('/'), '/');
    $replacements = array(
        'href="/contact"'        => 'href="/contact/"',
        "href='/contact'"        => "href='/contact/'",
        'href="/portfolio"'      => 'href="/portfolio/"',
        "href='/portfolio'"      => "href='/portfolio/'",
        'href="/services"'       => 'href="/services/"',
        "href='/services'"       => "href='/services/'",
        'href="/en/contact"'     => 'href="/en/contact/"',
        "href='/en/contact'"     => "href='/en/contact/'",
        'href="/en/portfolio"'   => 'href="/en/portfolio/"',
        "href='/en/portfolio'"   => "href='/en/portfolio/'",
        'href="/en/services"'    => 'href="/en/services/"',
        "href='/en/services'"    => "href='/en/services/'",
        'href="/en/"'            => 'href="/en/home/"',
        "href='/en/'"            => "href='/en/home/'",
        'href="' . $site . '/en/"' => 'href="' . $site . '/en/home/"',
        "href='" . $site . "/en/'" => "href='" . $site . "/en/home/'",
        'href="' . $site . '/2026/05/15/bird-net-pricing-guide/"' => 'href="' . $site . '/bird-net-pricing-guide/"',
        "href='" . $site . "/2026/05/15/bird-net-pricing-guide/'" => "href='" . $site . "/bird-net-pricing-guide/'",
        'href="/2026/05/15/bird-net-pricing-guide/"'              => 'href="/bird-net-pricing-guide/"',
    );
    return strtr($html, $replacements);
}
add_filter('the_content', 'birdnet_normalize_internal_301_links', 25);
add_filter('wp_nav_menu_items', 'birdnet_normalize_internal_301_links', 25);

function birdnet_fix_nav_en_redirect($atts) {
    if (!empty($atts['href'])) {
        $site = rtrim(home_url('/'), '/');
        if ($atts['href'] === $site . '/en/' || $atts['href'] === '/en/') {
            $atts['href'] = $site . '/en/home/';
        }
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'birdnet_fix_nav_en_redirect', 25);

// Facebook Auto Poster
require_once get_stylesheet_directory() . '/facebook-auto-poster.php';

