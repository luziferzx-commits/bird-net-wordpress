#!/usr/bin/env php
<?php
/**
 * English content for Birds Go Away website.
 * Creates /en/ parent page + English child pages.
 * Run via: php /tmp/update-content-en.php (after update-content.php)
 */

// Load WordPress
$wp_load = '/var/www/html/wp-load.php';
if (!file_exists($wp_load)) {
    echo "WordPress not found at $wp_load\n";
    exit(1);
}
require_once $wp_load;

$site_url = get_site_url();
$site_url = str_replace('http://', 'https://', $site_url);
$assets_base = $site_url . '/wp-content/uploads/birdnet-assets';

// Helper functions
function en_img($num) {
    global $assets_base;
    $padded = str_pad($num, 2, '0', STR_PAD_LEFT);
    return $assets_base . '/birdnet-' . $padded . '.webp';
}

function en_vid($num) {
    global $assets_base;
    $padded = str_pad($num, 2, '0', STR_PAD_LEFT);
    return $assets_base . '/reel-' . $padded . '.mp4?v=h264';
}

function en_project_img($page, $num = 1) {
    global $assets_base;
    return $assets_base . '/project-p' . str_pad($page, 2, '0', STR_PAD_LEFT) . '-' . $num . '.webp';
}

$unsplash = array(
    'hero'    => $assets_base . '/fb-cover.webp',
    'hdpe'    => $assets_base . '/new-netting-balcony.jpg',
    'solar'   => $assets_base . '/solar-netting-new.jpg?v=newF',
    'spikes'  => $assets_base . '/new-spikes-gable.jpg?v=newE',
    'gel'     => $assets_base . '/new-gel-pestman.jpg',
);

// ===== ENGLISH HOME PAGE =====
$en_home_content = '
<!-- wp:columns -->
<div class="wp-block-columns hero-section">
<!-- wp:column -->
<div class="wp-block-column" style="background:transparent !important;border:none !important;">

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Permanent Pigeon Control<br>Professional Installation &amp; Guaranteed Results</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size">Bird net installation across Thailand — Khon Kaen, Chiang Mai, Chonburi. HDPE nets, stainless steel spikes, bird gel. Licensed engineers supervise every project. Safety-certified technicians.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><strong>Free On-Site Survey | 3-Year Warranty | Nationwide Service</strong></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"vivid-green-cyan","className":"hero-cta-primary"} -->
<div class="wp-block-button hero-cta-primary"><a class="wp-block-button__link has-vivid-green-cyan-background-color has-background" href="/en/contact">Get a Free Quote</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"hero-cta-phone"} -->
<div class="wp-block-button hero-cta-phone"><a class="wp-block-button__link" href="tel:0629964994">Call Now 062-996-4994</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:html -->
<p style="font-size:0.8rem;color:#888;margin-top:8px;">Free on-site assessment — no charges, no obligations</p>
<!-- /wp:html -->

<!-- wp:html -->
<div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:16px;">
<div style="display:flex;align-items:center;gap:6px;background:#f0f7fa;padding:6px 14px;border-radius:20px;">
<span style="font-size:1.2rem;">&#x1F3E0;</span><span style="font-size:0.8rem;color:#1B4D5C;font-weight:600;">Residential</span>
</div>
<div style="display:flex;align-items:center;gap:6px;background:#f0f7fa;padding:6px 14px;border-radius:20px;">
<span style="font-size:1.2rem;">&#x1F3E2;</span><span style="font-size:0.8rem;color:#1B4D5C;font-weight:600;">Condo / Building</span>
</div>
<div style="display:flex;align-items:center;gap:6px;background:#f0f7fa;padding:6px 14px;border-radius:20px;">
<span style="font-size:1.2rem;">&#x1F3ED;</span><span style="font-size:0.8rem;color:#1B4D5C;font-weight:600;">Factory / Warehouse</span>
</div>
<div style="display:flex;align-items:center;gap:6px;background:#f0f7fa;padding:6px 14px;border-radius:20px;">
<span style="font-size:1.2rem;">&#x2600;&#xFE0F;</span><span style="font-size:0.8rem;color:#1B4D5C;font-weight:600;">Solar Panels</span>
</div>
</div>
<!-- /wp:html -->

</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="background:transparent !important;border:none !important;">
<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="' . $unsplash['hero'] . '" alt="Bird net installation by Birds Go Away" style="border-radius:16px;width:100%;max-width:100%;height:auto;object-fit:contain;"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:html -->
<div style="background:#f8f9fa;padding:1.5rem 1rem;text-align:center;">
<p style="font-size:0.8rem;color:#888;margin:0 0 12px;text-transform:uppercase;letter-spacing:2px;font-weight:600;">Trusted By</p>
<div style="display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:20px 32px;max-width:900px;margin:0 auto;">
<span style="font-size:0.85rem;color:#555;font-weight:600;white-space:nowrap;">&#x1F3DB;&#xFE0F; NACC Region 4</span>
<span style="font-size:0.85rem;color:#555;font-weight:600;white-space:nowrap;">&#x1F393; Khon Kaen University</span>
<span style="font-size:0.85rem;color:#555;font-weight:600;white-space:nowrap;">&#x1F3E5; Sirindhorn College</span>
<span style="font-size:0.85rem;color:#555;font-weight:600;white-space:nowrap;">&#x1F3E5; Sirindhorn Hospital</span>
<span style="font-size:0.85rem;color:#555;font-weight:600;white-space:nowrap;">&#x2693; Royal Thai Navy Dockyard</span>
<span style="font-size:0.85rem;color:#555;font-weight:600;white-space:nowrap;">&#x1F3E2; Metro Condo Khon Kaen</span>
</div>
<p style="font-size:0.75rem;color:#aaa;margin:10px 0 0;">Over 31+ projects for both government and private sectors</p>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<div style="background:#fff;padding:3rem 1rem;" data-aos="fade-up">
<div style="max-width:900px;margin:0 auto;text-align:center;">
<h2 style="color:#1B4D5C;font-size:1.8rem;margin:0 0 0.5rem;">Common Problems Our Clients Face</h2>
<p style="color:#888;font-size:0.9rem;margin:0 0 2rem;">Experiencing any of these issues? We can help.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;text-align:left;">

<div style="background:#fef2f2;border-radius:12px;padding:1.5rem;border-left:5px solid #dc2626;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F4A9;</div>
<h3 style="color:#dc2626;margin:0 0 8px;font-size:1rem;">Bird Droppings Everywhere</h3>
<p style="margin:0;font-size:0.88rem;color:#555;line-height:1.6;">Balconies, ledges, and walkways covered in bird droppings. Unpleasant odor, health hazards, and impossible to keep clean no matter how often you try.</p>
</div>

<div style="background:#fffbeb;border-radius:12px;padding:1.5rem;border-left:5px solid #d97706;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F3DA;&#xFE0F;</div>
<h3 style="color:#d97706;margin:0 0 8px;font-size:1rem;">Birds Nesting in Your Building</h3>
<p style="margin:0;font-size:0.88rem;color:#555;line-height:1.6;">Pigeons nesting under roofs, in AC units, and building gaps. Noise disturbance, feathers floating around, and clogged drainage.</p>
</div>

<div style="background:#f0fdf4;border-radius:12px;padding:1.5rem;border-left:5px solid #16a34a;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F3ED;</div>
<h3 style="color:#16a34a;margin:0 0 8px;font-size:1rem;">Contaminating Products &amp; Equipment</h3>
<p style="margin:0;font-size:0.88rem;color:#555;line-height:1.6;">Factories, warehouses — bird droppings contaminating products and machinery. Failing GMP/HACCP standards, customer complaints.</p>
</div>

</div>
<div style="margin-top:2rem;">
<a href="/en/contact" style="display:inline-block;background:#E8792E;color:#fff;padding:14px 36px;border-radius:8px;font-weight:600;text-decoration:none;font-size:0.95rem;box-shadow:0 4px 15px rgba(232,121,46,0.3);">&#x1F4F8; Send Photos for Free Assessment</a>
<p style="font-size:0.78rem;color:#999;margin-top:8px;">Send photos via LINE — get a preliminary quote instantly</p>
</div>
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Why Choose Us?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Recheck Building Co., Ltd. — Thailand\'s bird control specialists | Permanent pigeon solutions nationwide</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;padding:0 1rem;">

<div style="background:#f8f9fa;border-radius:12px;padding:1.2rem;border-left:4px solid #E8792E;">
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">&#x1F6E1;&#xFE0F; Premium HDPE Material</h3>
<p style="margin:0;font-size:0.88rem;color:#555;">Industry-standard materials, weather-resistant, UV-protected. 5-7 year lifespan.</p>
</div>

<div style="background:#f8f9fa;border-radius:12px;padding:1.2rem;border-left:4px solid #E8792E;">
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">&#x1F9BA; Safety-Certified Team</h3>
<p style="margin:0;font-size:0.88rem;color:#555;">All technicians are height-work certified (SAFESIRI). Licensed engineers supervise every site.</p>
</div>

<div style="background:#f8f9fa;border-radius:12px;padding:1.2rem;border-left:4px solid #E8792E;">
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">&#x1F4CB; Free On-Site Assessment</h3>
<p style="margin:0;font-size:0.88rem;color:#555;">Our engineers visit your site for free. We measure, analyze, and provide a quote within 1-2 days. No hidden fees.</p>
</div>

<div style="background:#f8f9fa;border-radius:12px;padding:1.2rem;border-left:4px solid #E8792E;">
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">&#x1F54A;&#xFE0F; 100% Humane — No Harm to Birds</h3>
<p style="margin:0;font-size:0.88rem;color:#555;">Peaceful deterrent methods only. We simply prevent birds from entering the area. Safe for humans, pets, and wildlife.</p>
</div>

<div style="background:#f8f9fa;border-radius:12px;padding:1.2rem;border-left:4px solid #E8792E;">
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">&#x1F6E1;&#xFE0F; 3-Year Warranty with Free Repairs</h3>
<p style="margin:0;font-size:0.88rem;color:#555;">Quality guaranteed for 3 years. If any issues arise, our team fixes them for free throughout the warranty period.</p>
</div>

<div style="background:#f8f9fa;border-radius:12px;padding:1.2rem;border-left:4px solid #E8792E;">
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">&#x26A1; Fast Installation, Minimal Disruption</h3>
<p style="margin:0;font-size:0.88rem;color:#555;">Condo balconies done in 2-4 hours. Large factories completed in 1-3 days. Clean-up included after every job.</p>
</div>

</div>
<!-- /wp:html -->

<!-- wp:html -->
<div style="max-width:700px;margin:2rem auto;display:flex;justify-content:center;gap:24px;flex-wrap:wrap;padding:0 1rem;">
<div style="text-align:center;flex:1;min-width:140px;">
<div style="font-size:2.5rem;margin-bottom:4px;">&#x1F6E1;&#xFE0F;</div>
<p style="font-weight:700;color:#1B4D5C;margin:0;font-size:0.95rem;">3-Year Warranty</p>
<p style="color:#666;font-size:0.78rem;margin:2px 0 0;">Free repairs throughout</p>
</div>
<div style="text-align:center;flex:1;min-width:140px;">
<div style="font-size:2.5rem;margin-bottom:4px;">&#x1F9BA;</div>
<p style="font-weight:700;color:#1B4D5C;margin:0;font-size:0.95rem;">Safety Certified</p>
<p style="color:#666;font-size:0.78rem;margin:2px 0 0;">SAFESIRI Height-Work License</p>
</div>
<div style="text-align:center;flex:1;min-width:140px;">
<div style="font-size:2.5rem;margin-bottom:4px;">&#x1F4CB;</div>
<p style="font-weight:700;color:#1B4D5C;margin:0;font-size:0.95rem;">Free Assessment</p>
<p style="color:#666;font-size:0.78rem;margin:2px 0 0;">No hidden charges</p>
</div>
<div style="text-align:center;flex:1;min-width:140px;">
<div style="font-size:2.5rem;margin-bottom:4px;">&#x1F3D7;&#xFE0F;</div>
<p style="font-weight:700;color:#1B4D5C;margin:0;font-size:0.95rem;">Licensed Engineers</p>
<p style="color:#666;font-size:0.78rem;margin:2px 0 0;">On-site supervision</p>
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:html -->
<div style="background:linear-gradient(135deg,#1B4D5C,#2a6a7c);padding:3rem 1rem;text-align:center;" data-aos="fade-up">
<div style="max-width:900px;margin:0 auto;">
<h2 style="color:#fff;font-size:1.8rem;margin:0 0 0.5rem;">&#x26A0;&#xFE0F; High-Risk Work — Leave It to the Pros</h2>
<p style="color:#e0e0e0;font-size:0.95rem;margin:0 0 2rem;">Bird net installation requires expertise, safety equipment, and experience — don\'t risk doing it yourself.</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;text-align:left;">
<div style="background:rgba(255,255,255,0.1);border-radius:12px;padding:1.5rem;border:1px solid rgba(255,255,255,0.15);">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F6A8;</div>
<h3 style="color:#fff;margin:0 0 8px;font-size:1rem;">Dangerous Heights — Life-Threatening</h3>
<p style="margin:0;font-size:0.85rem;color:#d0d0d0;line-height:1.6;">Installing nets on high-rise buildings requires full safety equipment — harnesses, scaffolding, boom lifts. Our team is fully trained with SAFESIRI rope access certification.</p>
</div>
<div style="background:rgba(255,255,255,0.1);border-radius:12px;padding:1.5rem;border:1px solid rgba(255,255,255,0.15);">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F9F0;</div>
<h3 style="color:#fff;margin:0 0 8px;font-size:1rem;">DIY Installation Doesn\'t Work</h3>
<p style="margin:0;font-size:0.85rem;color:#d0d0d0;line-height:1.6;">Nets that aren\'t tight enough still let birds in. Spikes with wrong spacing don\'t deter perching. Professional techniques, engineer design, and precise measurement are needed for 100% effectiveness.</p>
</div>
<div style="background:rgba(255,255,255,0.1);border-radius:12px;padding:1.5rem;border:1px solid rgba(255,255,255,0.15);">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F4B0;</div>
<h3 style="color:#fff;margin:0 0 8px;font-size:1rem;">Hiring Amateurs Costs More</h3>
<p style="margin:0;font-size:0.85rem;color:#d0d0d0;line-height:1.6;">Inexperienced contractors use cheap materials and wrong methods. Nets fall off, birds return, you pay again. Hire professionals once — save money with our 3-year warranty.</p>
</div>
</div>
<div style="margin-top:2rem;">
<a href="/en/contact" style="display:inline-block;background:#E8792E;color:#fff;padding:14px 36px;border-radius:8px;font-weight:700;text-decoration:none;font-size:1rem;box-shadow:0 4px 15px rgba(232,121,46,0.4);">&#x1F4DE; Free Consultation — Let the Experts Handle It</a>
</div>
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Which Solution Is Right for You?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Different problems require different solutions — let us help you choose.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;padding:0 1rem;">

<div style="background:#fff8f3;border-radius:12px;padding:1.2rem;border:2px solid #E8792E;text-align:center;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F426;</div>
<h4 style="color:#E8792E;margin:0 0 6px;font-size:1rem;">Birds on Railings / Ledges</h4>
<p style="margin:0 0 8px;font-size:0.85rem;color:#555;">Recommended: <strong>Stainless Steel Bird Spikes</strong></p>
<p style="margin:0;font-size:0.78rem;color:#888;">Easy to install, affordable, lasts a lifetime</p>
</div>

<div style="background:#f3f9ff;border-radius:12px;padding:1.2rem;border:2px solid #1B4D5C;text-align:center;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F3E2;</div>
<h4 style="color:#1B4D5C;margin:0 0 6px;font-size:1rem;">Nesting Under Roofs / Balconies</h4>
<p style="margin:0 0 8px;font-size:0.85rem;color:#555;">Recommended: <strong>HDPE Bird Net</strong></p>
<p style="margin:0;font-size:0.78rem;color:#888;">Covers large areas, nearly invisible, 5-7 year lifespan</p>
</div>

<div style="background:#f9fff3;border-radius:12px;padding:1.2rem;border:2px solid #06C755;text-align:center;">
<div style="font-size:2rem;margin-bottom:8px;">&#x2728;</div>
<h4 style="color:#06C755;margin:0 0 6px;font-size:1rem;">Aesthetic-Sensitive Areas</h4>
<p style="margin:0 0 8px;font-size:0.85rem;color:#555;">Recommended: <strong>Bird Repellent Gel</strong></p>
<p style="margin:0;font-size:0.78rem;color:#888;">Invisible from outside, preserves aesthetics, 100% safe</p>
</div>

</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Our Services</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">We offer 4 comprehensive bird control solutions to suit every situation.</p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;">
<!-- wp:image {"sizeSlug":"medium"} -->
<figure class="wp-block-image size-medium"><img src="' . $unsplash['hdpe'] . '" alt="HDPE Bird Net" style="border-radius:12px;object-fit:cover;aspect-ratio:4/3;width:100%;height:200px;" loading="lazy"/></figure>
<!-- /wp:image -->
<h3 class="wp-block-heading">HDPE Bird Net</h3>
<p>High-quality HDPE netting with 5-7 year lifespan. Strong, durable, resistant to pulling force, impact, and chemicals. Suitable for all areas.</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;">
<!-- wp:image {"sizeSlug":"medium"} -->
<figure class="wp-block-image size-medium"><img src="' . $unsplash['solar'] . '" alt="Solar Panel Bird Net" style="border-radius:12px;object-fit:cover;aspect-ratio:4/3;width:100%;height:200px;" loading="lazy"/></figure>
<!-- /wp:image -->
<h3 class="wp-block-heading">Solar Panel Bird Net</h3>
<p>No-drill clip system extends solar panel lifespan. Eliminates bird nesting, dirt buildup under panels, and wire damage.</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;">
<!-- wp:image {"sizeSlug":"medium"} -->
<figure class="wp-block-image size-medium"><img src="' . $unsplash['spikes'] . '" alt="Stainless Steel Bird Spikes" style="border-radius:12px;object-fit:cover;aspect-ratio:4/3;width:100%;height:200px;" loading="lazy"/></figure>
<!-- /wp:image -->
<h3 class="wp-block-heading">Bird Spikes</h3>
<p>Stainless steel bird spikes prevent perching. Weather-resistant, easy to install, affordable. Ideal for window ledges and railings.</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;">
<!-- wp:image {"sizeSlug":"medium"} -->
<figure class="wp-block-image size-medium"><img src="' . $unsplash['gel'] . '" alt="Bird Repellent Gel" style="border-radius:12px;object-fit:cover;aspect-ratio:4/3;width:100%;height:200px;" loading="lazy"/></figure>
<!-- /wp:image -->
<h3 class="wp-block-heading">Bird Repellent Gel</h3>
<p>Special formula gel, non-toxic, safe for humans and animals. Works on all surfaces, leaves no residue.</p>
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link" href="/en/services">View All Services &rarr;</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">How We Work</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%;text-align:center;">
<h3 class="wp-block-heading">1. Site Survey</h3>
<p>Our engineer visits your site, analyzes the problem, measures the area, and recommends the best solution.</p>
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%;text-align:center;">
<h3 class="wp-block-heading">2. Quotation</h3>
<p>We provide a detailed quote specifying materials, pricing, and timeline. Free consultation included.</p>
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%;text-align:center;">
<h3 class="wp-block-heading">3. Installation</h3>
<p>Our professional team installs with complete equipment. Fast, clean, and neat workmanship.</p>
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%;text-align:center;">
<h3 class="wp-block-heading">4. Handover</h3>
<p>Quality inspection, handover with 3-year warranty certificate. After-sales service included.</p>
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Before vs After Installation</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Real results from our projects — from bird nuisance to clean and orderly spaces.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:0 auto;padding:0 1rem;">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:1.5rem;">
<div style="text-align:center;">
<div style="background:#fef2f2;border-radius:12px;overflow:hidden;border:2px solid #ef4444;">
<h4 style="color:#dc2626;margin:0;padding:8px;font-size:0.95rem;background:#fef2f2;">&#x274C; Before Installation</h4>
<img src="' . $assets_base . '/before-install.webp" alt="Condo balcony before bird net installation - covered in bird droppings" style="width:100%;height:220px;object-fit:cover;" loading="lazy">
<p style="font-size:0.8rem;color:#555;margin:0;padding:8px;">Balcony covered in bird droppings, foul odor, health hazard</p>
</div>
</div>
<div style="text-align:center;">
<div style="background:#f0fdf4;border-radius:12px;overflow:hidden;border:2px solid #22c55e;">
<h4 style="color:#16a34a;margin:0;padding:8px;font-size:0.95rem;background:#f0fdf4;">&#x2705; After Installation</h4>
<img src="' . $assets_base . '/after-install.webp" alt="Condo balcony after bird net installation - clean and bird-free" style="width:100%;height:220px;object-fit:cover;" loading="lazy">
<p style="font-size:0.8rem;color:#555;margin:0;padding:8px;">Clean, bird-free, hygienic. 3 years later — still no birds.</p>
</div>
</div>
</div>
<div style="text-align:center;margin-top:1rem;">
<a href="/en/portfolio" style="color:#E8792E;font-weight:600;text-decoration:none;font-size:0.95rem;">View All 31+ Projects &rarr;</a>
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Installation Warranty</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">We stand behind our work — every project is warranted. If birds return during warranty, we fix it for free.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;padding:0 1rem;">
<div style="background:#f0fdf4;border-radius:12px;padding:1.5rem;text-align:center;border:2px solid #22c55e;">
<div style="font-size:2.5rem;">&#x1F6E1;&#xFE0F;</div>
<h4 style="color:#166534;margin:8px 0 4px;font-size:1rem;">Installation Warranty</h4>
<p style="font-size:2rem;font-weight:800;color:#22c55e;margin:0;">3 Years</p>
<p style="font-size:0.8rem;color:#555;margin:4px 0 0;">Loose, torn, or damaged?<br>We fix it for free.</p>
</div>
<div style="background:#eff6ff;border-radius:12px;padding:1.5rem;text-align:center;border:2px solid #3b82f6;">
<div style="font-size:2.5rem;">&#x1F527;</div>
<h4 style="color:#1e40af;margin:8px 0 4px;font-size:1rem;">Rust-Free Materials</h4>
<p style="font-size:2rem;font-weight:800;color:#3b82f6;margin:0;">5+ Years</p>
<p style="font-size:0.8rem;color:#555;margin:4px 0 0;">SUS304 Stainless Steel + HDPE<br>All-weather resistant</p>
</div>
<div style="background:#fef9f0;border-radius:12px;padding:1.5rem;text-align:center;border:2px solid #E8792E;">
<div style="font-size:2.5rem;">&#x1F426;</div>
<h4 style="color:#9a3412;margin:8px 0 4px;font-size:1rem;">Birds Return?</h4>
<p style="font-size:2rem;font-weight:800;color:#E8792E;margin:0;">Free Fix</p>
<p style="font-size:0.8rem;color:#555;margin:4px 0 0;">We inspect and repair<br>at no additional cost</p>
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">FAQ</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="faq-item">
<h4>How long does HDPE bird netting last?</h4>
<p>Our HDPE bird nets have a lifespan of approximately 5-7 years depending on environmental conditions. They are UV-resistant, strong, and durable.</p>
</div>
<div class="faq-item">
<h4>How long does installation take?</h4>
<p>Duration depends on the area size. Typically, a single condo balcony takes about 2-4 hours. Larger factory or building projects take 1-3 days.</p>
</div>
<div class="faq-item">
<h4>How much does bird net installation cost?</h4>
<p>Pricing depends on area size, height, and complexity. Starting from 350 THB/sq.m. You can request a free quote with no obligation.</p>
</div>
<div class="faq-item">
<h4>Is there a warranty after installation?</h4>
<p>Yes, we provide a 3-year installation warranty. If any issues arise, our team fixes them for free under warranty terms.</p>
</div>
<div class="faq-item">
<h4>Will birds be harmed?</h4>
<p>Absolutely not. Our methods are 100% humane — we simply prevent birds from entering the area. No killing, no harm. Safe for birds, humans, and pets.</p>
</div>
<div class="faq-item">
<h4>What areas do you serve?</h4>
<p>We serve all of Thailand, especially Isan region: Khon Kaen, Udon Thani, Nakhon Ratchasima, Maha Sarakham / Chiang Mai / Chonburi and Bangkok metropolitan area. Headquarters in Khon Kaen.</p>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Customer Reviews</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Thank you to all our valued customers who trust Birds Go Away</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="testimonial-carousel" style="max-width:800px;margin:0 auto;padding:0 1rem;position:relative;overflow:hidden;">
<div class="testimonial-track" style="display:flex;transition:transform 0.5s ease;">

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x1F3E2;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"Very professional team. Clean and neat installation. The net is nearly invisible but birds never came back. Warranty included. Very impressed!"</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Mr. Somchai</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">X10 Condo Srinakarin, Khon Kaen</p>
</div>
</div>

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x1F3E0;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"Had pigeon problems for years. Tried many methods with no success. After Birds Go Away installed the net, problem solved permanently. Reasonable price. Highly recommended!"</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Ms. Nida</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Sivalee Village, Khon Kaen</p>
</div>
</div>

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x1F3ED;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"Hired them for our warehouse — huge area. Team completed everything neatly in 2 days. Engineer supervised the work. Very reliable."</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Mr. Wichai</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Warehouse, Chiang Mai</p>
</div>
</div>

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x26FD;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"Birds were nesting under the gas station roof, making it filthy. Customers complained constantly. After installing the net, it looks so much better. Thank you team!"</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Branch Manager</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Gas Station, Chonburi</p>
</div>
</div>

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x1F3D7;&#xFE0F;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"Bird net on a 4-story building. Team came with full scaffolding equipment. Fast work, neat finish, done in just 2 days. No more birds at all. Very happy!"</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Mr. Prasert</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Commercial Building, Udon Thani</p>
</div>
</div>

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x1F3E5;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"We hired them to install bird nets around the patient building. Pigeons completely gone. Patients no longer deal with droppings and germs. Thank you so much!"</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Facilities Department</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Government Hospital, Nakhon Ratchasima</p>
</div>
</div>

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x2600;&#xFE0F;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"Installed bird net under solar panels at our factory. Birds used to nest there and damage wires. Now it is perfectly clean and solar panels run at full efficiency. Great value!"</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Mr. Thana</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Factory, Maha Sarakham</p>
</div>
</div>

<div class="testimonial-slide" style="min-width:100%;padding:0 8px;">
<div style="background:#fff;padding:2rem;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);text-align:center;max-width:600px;margin:0 auto;">
<div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#E8792E,#F4944E);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.8rem;color:#fff;">&#x1F3EB;</div>
<p style="color:#E8792E;margin:0 0 12px;font-size:1.1rem;">&#x2B50;&#x2B50;&#x2B50;&#x2B50;&#x2B50;</p>
<p style="font-style:italic;margin:0 0 16px;font-size:1rem;color:#333;line-height:1.7;">"Installed bird nets on 3 school buildings. No more birds nesting. Students don\'t have to dodge droppings anymore. Parents praised the improvement. Thank you!"</p>
<p style="color:#1B4D5C;font-weight:700;margin:0;font-size:0.95rem;">Teacher Supha</p>
<p style="color:#888;font-size:0.8rem;margin:4px 0 0;">Private School, Khon Kaen</p>
</div>
</div>

</div>
<div style="display:flex;justify-content:center;gap:8px;margin-top:16px;">
<button onclick="moveTestimonial(-1)" aria-label="Previous review" style="width:40px;height:40px;border-radius:50%;border:2px solid #E8792E;background:#fff;color:#E8792E;font-size:1.2rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;">&#x276E;</button>
<button onclick="moveTestimonial(1)" aria-label="Next review" style="width:40px;height:40px;border-radius:50%;border:2px solid #E8792E;background:#fff;color:#E8792E;font-size:1.2rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;">&#x276F;</button>
</div>
<div class="testimonial-dots" style="display:flex;justify-content:center;gap:8px;margin-top:12px;"></div>
</div>

<!-- /wp:html -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Additional Information</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="max-width:1000px;margin:0 auto;padding:0 1rem;">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;">
<div style="border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.10);">
<img src="' . $assets_base . '/promo-review-line.jpg?v=newF" alt="Real customer reviews — over 300 projects in Khon Kaen and Chiang Mai" style="width:100%;height:auto;" loading="lazy">
</div>
<div style="border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.10);">
<img src="' . $assets_base . '/promo-before-after.jpg?v=newF" alt="End bird nuisance permanently — clean spaces by BIRDS GO AWAY" style="width:100%;height:auto;" loading="lazy">
</div>
<div style="border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.10);">
<img src="' . $assets_base . '/promo-hdpe-warehouse.jpg?v=newF" alt="From contaminated warehouse to quality-controlled space — HDPE Netting" style="width:100%;height:auto;" loading="lazy">
</div>
<div style="border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.10);">
<img src="' . $assets_base . '/promo-full-service.jpg?v=newF" alt="Not just installation — full cleaning service included" style="width:100%;height:auto;" loading="lazy">
</div>
<div style="border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.10);">
<img src="' . $assets_base . '/promo-expert-team.jpg?v=newF" alt="Choose a team that understands building structures — 3-year warranty" style="width:100%;height:auto;" loading="lazy">
</div>
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Service Areas</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;border:1px solid rgba(255,255,255,0.06);">
<h3 class="wp-block-heading">Khon Kaen (HQ)</h3>
<p><a href="tel:0629964994"><strong>062-996-4994</strong></a> — K. Oil</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;border:1px solid rgba(255,255,255,0.06);">
<h3 class="wp-block-heading">Central Region</h3>
<p><a href="tel:0889514924"><strong>088-951-4924</strong></a> — K. Vivi</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;border:1px solid rgba(255,255,255,0.06);">
<h3 class="wp-block-heading">Chiang Mai</h3>
<p><a href="tel:0936415623"><strong>093-641-5623</strong></a> — K. Ta</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;border:1px solid rgba(255,255,255,0.06);">
<h3 class="wp-block-heading">Chonburi</h3>
<p><a href="tel:0956292448"><strong>095-629-2448</strong></a> — K. Mac</p>
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:html -->
<div style="background:#f5f5f5;padding:2.5rem 1rem;" data-aos="fade-up">
<div style="max-width:500px;margin:0 auto;text-align:center;">
<h2 style="color:#1B4D5C;font-size:1.5rem;margin:0 0 0.3rem;">Get a Free Quote</h2>
<p style="color:#888;font-size:0.85rem;margin:0 0 1.2rem;">Fill out the form below — we will get back to you within 24 hours.</p>
<form action="https://formsubmit.co/birdsgoaway.th@gmail.com" method="POST" style="text-align:left;background:#fff;padding:1.5rem;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.08);">
<input type="hidden" name="_subject" value="Quote Request — from Birds Go Away EN">
<input type="hidden" name="_captcha" value="false">
<input type="hidden" name="_next" value="https://birdsgoaway.com/en/contact/">
<div style="margin-bottom:12px;">
<label style="color:#333;font-size:0.85rem;font-weight:600;display:block;margin-bottom:4px;">Full Name *</label>
<input type="text" name="name" required placeholder="Your full name" style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:0.9rem;background:#fff;color:#333;outline:none;">
</div>
<div style="margin-bottom:12px;">
<label style="color:#333;font-size:0.85rem;font-weight:600;display:block;margin-bottom:4px;">Phone Number *</label>
<input type="tel" name="phone" required placeholder="0XX-XXX-XXXX" style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:0.9rem;background:#fff;color:#333;outline:none;">
</div>
<div style="margin-bottom:12px;">
<label style="color:#333;font-size:0.85rem;font-weight:600;display:block;margin-bottom:4px;">Service Interested In</label>
<select name="service" style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:0.9rem;background:#fff;color:#333;outline:none;">
<option value="">-- Select Service --</option>
<option value="HDPE Bird Net">HDPE Bird Net</option>
<option value="Stainless Steel Spikes">Stainless Steel Spikes</option>
<option value="Bird Repellent Gel">Bird Repellent Gel</option>
<option value="Solar Panel Bird Net">Solar Panel Bird Net</option>
<option value="Not Sure - Need Advice">Not Sure — Need Advice</option>
</select>
</div>
<div style="margin-bottom:14px;">
<label style="color:#333;font-size:0.85rem;font-weight:600;display:block;margin-bottom:4px;">Additional Details</label>
<textarea name="message" rows="3" placeholder="Describe the problem or area for installation..." style="width:100%;padding:10px 14px;border:1px solid #ddd;border-radius:8px;font-size:0.9rem;background:#fff;color:#333;outline:none;resize:vertical;"></textarea>
</div>
<button type="submit" style="width:100%;padding:12px;background:#E8792E;color:#fff;border:none;border-radius:8px;font-size:0.95rem;font-weight:700;cursor:pointer;transition:background 0.2s;">&#x1F4E9; Submit — Get a Free Quote</button>
<p style="font-size:0.72rem;color:#999;margin:10px 0 0;text-align:center;">&#x1F512; Your information is protected under Thailand\'s Personal Data Protection Act (PDPA) B.E. 2562</p>
</form>
</div>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<div style="max-width:600px;margin:1.5rem auto;background:linear-gradient(135deg,#1B4D5C,#2a6a7c);border-radius:12px;padding:1.2rem 1.5rem;text-align:center;color:white;">
<p style="margin:0;font-size:1.3rem;font-weight:700;">&#x1F4B0; Starting from just 350 THB/sq.m.</p>
<p style="margin:6px 0 0;font-size:0.95rem;color:#e0e0e0;">Free on-site assessment and cost estimation — no charges</p>
</div>
<!-- /wp:html -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><strong>Free consultation! Contact us today for a quote</strong></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"vivid-green-cyan"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-vivid-green-cyan-background-color has-background" href="/en/contact">&#x1F680; Free Assessment Within 24 Hours — Click Now</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
';

// ===== ENGLISH SERVICES PAGE =====
$en_services_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Our Bird Control Services</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Birds Go Away offers comprehensive bird control solutions for residential, commercial, and industrial properties across Thailand. Our solutions are humane, effective, and backed by a 3-year warranty.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">1. HDPE Bird Net</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;margin-bottom:2rem;">
<div>
<p>Our premium HDPE (High-Density Polyethylene) netting is the most popular solution for large areas — balconies, parking structures, warehouses, and building facades. Nearly invisible from a distance.</p>
<h4 style="color:#1B4D5C;">Specifications</h4>
<ul>
<li><strong>Material:</strong> UV-stabilized HDPE, export-grade quality</li>
<li><strong>Lifespan:</strong> 5-7 years depending on conditions</li>
<li><strong>Visibility:</strong> Nearly invisible — blends with the building</li>
<li><strong>Applications:</strong> Balconies, parking, warehouses, factories, facades</li>
<li><strong>Strength:</strong> Resistant to pulling force, impact, and chemicals</li>
</ul>
<p><strong>Starting from 350 THB/sq.m.</strong> — incl. materials, installation, and 3-year warranty.</p>
<p><a href="/en/service-hdpe/" style="color:#E8792E;font-weight:700;">&#x2192; View HDPE Details</a></p>
</div>
<div>
<img src="' . $unsplash['hdpe'] . '" alt="HDPE Bird Net Installation" style="border-radius:12px;width:100%;height:auto;object-fit:cover;" loading="lazy">
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">2. Stainless Steel Bird Spikes</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;margin-bottom:2rem;">
<div>
<p>Stainless steel bird spikes are ideal for ledges, railings, and narrow surfaces where birds perch. Quick installation with minimal disruption. Humane — birds simply avoid the area.</p>
<h4 style="color:#1B4D5C;">Specifications</h4>
<ul>
<li><strong>Material:</strong> SUS304 Stainless Steel — rust-proof</li>
<li><strong>Lifespan:</strong> 5+ years, weather-resistant</li>
<li><strong>Installation:</strong> Quick and easy, minimal disruption</li>
<li><strong>Applications:</strong> Window ledges, railings, signage, AC units, edges</li>
<li><strong>Humane:</strong> Birds simply avoid the area — no harm caused</li>
</ul>
<p><a href="/en/service-spikes/" style="color:#E8792E;font-weight:700;">&#x2192; View Bird Spikes Details</a></p>
</div>
<div>
<img src="' . $unsplash['spikes'] . '" alt="Stainless Steel Bird Spikes Installation" style="border-radius:12px;width:100%;height:auto;object-fit:cover;" loading="lazy">
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">3. Bird Repellent Gel</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;margin-bottom:2rem;">
<div>
<p>Invisible bird repellent gel is perfect for areas where aesthetics matter most — luxury condos, heritage buildings, shopfronts. Completely invisible, non-toxic, safe for humans and pets.</p>
<h4 style="color:#1B4D5C;">Specifications</h4>
<ul>
<li><strong>Material:</strong> Polycarbonate-based gel, non-toxic formula</li>
<li><strong>Visibility:</strong> Completely invisible — preserves aesthetics</li>
<li><strong>Lifespan:</strong> 1-2 years depending on weather conditions</li>
<li><strong>Applications:</strong> Heritage buildings, luxury condos, shopfronts, signage</li>
<li><strong>Safety:</strong> Safe for humans, pets, and birds</li>
</ul>
<p><a href="/en/service-gel/" style="color:#E8792E;font-weight:700;">&#x2192; View Bird Gel Details</a></p>
</div>
<div>
<img src="' . $unsplash['gel'] . '" alt="Bird Repellent Gel Application" style="border-radius:12px;width:100%;height:auto;object-fit:cover;" loading="lazy">
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">4. Solar Panel Bird Net</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;margin-bottom:2rem;">
<div>
<p>Protect your solar investment from bird damage. Our clip-on guard system requires no drilling into panels — no warranty voiding. Prevents nesting, droppings, and wire chewing.</p>
<h4 style="color:#1B4D5C;">Specifications</h4>
<ul>
<li><strong>System:</strong> Clip-on design — no drilling, no warranty void</li>
<li><strong>Protection:</strong> Prevents nesting, droppings, wire damage</li>
<li><strong>Performance:</strong> Does not affect solar panel efficiency</li>
<li><strong>Lifespan:</strong> Durable materials, 5+ years</li>
<li><strong>Safety:</strong> Prevents fire hazards from nesting materials</li>
</ul>
<p><a href="/en/service-solar/" style="color:#E8792E;font-weight:700;">&#x2192; View Solar Panel Net Details</a></p>
</div>
<div>
<img src="' . $unsplash['solar'] . '" alt="Solar Panel Bird Net Installation" style="border-radius:12px;width:100%;height:auto;object-fit:cover;" loading="lazy">
</div>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="has-text-align-center wp-block-heading">Service Comparison</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="overflow-x:auto;margin:1rem 0 2rem;">
<table style="width:100%;border-collapse:collapse;text-align:center;font-size:0.9rem;">
<thead>
<tr style="background:#1B4D5C;color:#fff;">
<th style="padding:10px 12px;text-align:left;">Feature</th>
<th style="padding:10px 12px;">HDPE Net</th>
<th style="padding:10px 12px;">Spikes</th>
<th style="padding:10px 12px;">Gel</th>
<th style="padding:10px 12px;">Solar Net</th>
</tr>
</thead>
<tbody>
<tr style="background:#f9f9f9;">
<td style="padding:8px 12px;text-align:left;font-weight:600;">Coverage area</td>
<td style="padding:8px 12px;">Large</td>
<td style="padding:8px 12px;">Narrow ledges</td>
<td style="padding:8px 12px;">Small spots</td>
<td style="padding:8px 12px;">Under panels</td>
</tr>
<tr>
<td style="padding:8px 12px;text-align:left;font-weight:600;">Lifespan</td>
<td style="padding:8px 12px;">5-7 years</td>
<td style="padding:8px 12px;">5+ years</td>
<td style="padding:8px 12px;">1-2 years</td>
<td style="padding:8px 12px;">5+ years</td>
</tr>
<tr style="background:#f9f9f9;">
<td style="padding:8px 12px;text-align:left;font-weight:600;">Visibility</td>
<td style="padding:8px 12px;">Nearly invisible</td>
<td style="padding:8px 12px;">Visible</td>
<td style="padding:8px 12px;">Invisible</td>
<td style="padding:8px 12px;">Minimal</td>
</tr>
<tr>
<td style="padding:8px 12px;text-align:left;font-weight:600;">Best for</td>
<td style="padding:8px 12px;">Buildings, factories</td>
<td style="padding:8px 12px;">Ledges, edges</td>
<td style="padding:8px 12px;">Luxury buildings</td>
<td style="padding:8px 12px;">Solar installations</td>
</tr>
<tr style="background:#f9f9f9;">
<td style="padding:8px 12px;text-align:left;font-weight:600;">Warranty</td>
<td style="padding:8px 12px;">3 years</td>
<td style="padding:8px 12px;">3 years</td>
<td style="padding:8px 12px;">1 year</td>
<td style="padding:8px 12px;">3 years</td>
</tr>
</tbody>
</table>
</div>
<!-- /wp:html -->

<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><strong>Interested? Get a free consultation!</strong></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"vivid-green-cyan"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-vivid-green-cyan-background-color has-background" href="/en/contact">Get a Free Quote</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
';

// ===== ENGLISH ABOUT PAGE =====
$en_about_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">About Birds Go Away</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Recheck Building Co., Ltd.</strong> (operating as <strong>Birds Go Away</strong>) is Thailand\'s professional bird control company specializing in humane bird deterrent solutions for residential, commercial, and industrial properties.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>With over 31 completed projects across Thailand, we serve both government agencies and private sector clients. Our headquarters is in Khon Kaen, with operations covering Chiang Mai, Chonburi, and nationwide.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Our Expertise</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><strong>Licensed Engineers:</strong> Every project supervised by a registered engineer</li>
<li><strong>Safety Certified:</strong> All technicians hold SAFESIRI height-work certification</li>
<li><strong>Complete Equipment:</strong> Scaffolding, boom lifts, safety harnesses, and professional tools</li>
<li><strong>3-Year Warranty:</strong> Quality guaranteed on every installation</li>
<li><strong>100% Humane:</strong> We never harm birds — peaceful deterrent methods only</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Trusted Clients</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We are proud to serve leading organizations including:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul>
<li>National Anti-Corruption Commission (NACC) Region 4</li>
<li>Khon Kaen University</li>
<li>Sirindhorn College of Public Health</li>
<li>Sirindhorn Hospital</li>
<li>Royal Thai Navy Dockyard Department</li>
<li>Metro Condo Khon Kaen</li>
<li>ESCENT Condo Khon Kaen</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Company Information</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="max-width:600px;background:#f8f9fa;border-radius:12px;padding:1.5rem;margin:1rem 0;">
<p style="margin:0 0 8px;"><strong>Company:</strong> Recheck Building Co., Ltd.</p>
<p style="margin:0 0 8px;"><strong>Brand:</strong> Birds Go Away</p>
<p style="margin:0 0 8px;"><strong>Service:</strong> Bird control solutions — nets, spikes, gel, solar guards</p>
<p style="margin:0 0 8px;"><strong>Headquarters:</strong> Khon Kaen, Thailand</p>
<p style="margin:0 0 8px;"><strong>Email:</strong> <a href="mailto:birdsgoaway.th@gmail.com">birdsgoaway.th@gmail.com</a></p>
<p style="margin:0;"><strong>Phone:</strong> <a href="tel:0629964994">062-996-4994</a> (Khon Kaen) | <a href="tel:0936415623">093-641-5623</a> (Chiang Mai) | <a href="tel:0956292448">095-629-2448</a> (Chonburi)</p>
</div>
<!-- /wp:html -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link" href="/en/contact">Contact Us &rarr;</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
';

// ===== ENGLISH CONTACT PAGE =====
$en_contact_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Contact Us</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Ready to solve your bird problem? Contact us for a free on-site assessment and quotation.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Our Offices</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;">
<h3 class="wp-block-heading">Khon Kaen (HQ)</h3>
<p><a href="tel:0629964994"><strong>062-996-4994</strong></a></p>
<p style="font-size:0.85rem;color:#666;">Mon-Sat 08:00-18:00</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;">
<h3 class="wp-block-heading">Chiang Mai</h3>
<p><a href="tel:0936415623"><strong>093-641-5623</strong></a></p>
<p style="font-size:0.85rem;color:#666;">Mon-Sat 08:00-18:00</p>
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column" style="text-align:center;">
<h3 class="wp-block-heading">Chonburi</h3>
<p><a href="tel:0956292448"><strong>095-629-2448</strong></a></p>
<p style="font-size:0.85rem;color:#666;">Mon-Sat 08:00-18:00</p>
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Quick Contact</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="max-width:400px;margin:1rem auto;display:flex;flex-direction:column;gap:12px;text-align:center;">
<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="display:block;background:#06C755;color:#fff;padding:14px 20px;border-radius:8px;text-decoration:none;font-weight:700;font-size:1rem;">LINE: @phanupong_oil</a>
<a href="mailto:birdsgoaway.th@gmail.com" style="display:block;background:#E8792E;color:#fff;padding:14px 20px;border-radius:8px;text-decoration:none;font-weight:700;font-size:1rem;">Email: birdsgoaway.th@gmail.com</a>
<a href="https://www.facebook.com/birdsgoaway" target="_blank" rel="noopener" style="display:block;background:#1877f2;color:#fff;padding:14px 20px;border-radius:8px;text-decoration:none;font-weight:700;font-size:1rem;">Facebook: Birds Go Away</a>
</div>
<!-- /wp:html -->

<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Request a Quote</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div style="max-width:500px;margin:0 auto;background:#f8f9fa;border-radius:12px;padding:2rem;text-align:center;">
<p style="font-size:1.1rem;color:#1B4D5C;font-weight:600;margin:0 0 8px;">Send us photos of your site</p>
<p style="font-size:0.9rem;color:#555;margin:0 0 16px;">Take a photo of the bird problem area and send it via LINE. We will provide a preliminary quote within 30 minutes.</p>
<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="display:inline-block;background:#06C755;color:#fff;padding:14px 32px;border-radius:8px;text-decoration:none;font-weight:700;font-size:1rem;">Send Photos via LINE</a>
<p style="font-size:0.75rem;color:#888;margin:12px 0 0;">Response within 30 minutes, daily 08:00-20:00</p>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<p style="font-size:0.78rem;color:#aaa;margin-top:1.5rem;text-align:center;">&#x1F512; Your personal information is protected under Thailand\'s Personal Data Protection Act (PDPA) B.E. 2562. We do not share or sell your data to third parties.</p>
<!-- /wp:html -->
';

// ===== ENGLISH FAQ PAGE =====
$en_faq_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Frequently Asked Questions</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Find answers to common questions about our bird control services.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="faq-item">
<h4>How long does HDPE bird netting last?</h4>
<p>Our HDPE bird nets have a lifespan of approximately 5-7 years depending on environmental conditions. The material is UV-resistant, strong, and withstands all weather conditions.</p>
</div>

<div class="faq-item">
<h4>How long does installation take?</h4>
<p>Duration depends on the area size. A single condo balcony typically takes 2-4 hours. Larger factory or building projects take 1-3 days. We clean up after every job.</p>
</div>

<div class="faq-item">
<h4>How much does bird net installation cost?</h4>
<p>Pricing starts from 350 THB/sq.m. and depends on area size, height, and complexity. You can request a free on-site assessment and quotation with no obligation.</p>
</div>

<div class="faq-item">
<h4>Is there a warranty?</h4>
<p>Yes, we provide a 3-year installation warranty. If any issues arise (loose, torn, or damaged nets), our team fixes them for free under warranty terms.</p>
</div>

<div class="faq-item">
<h4>Will birds be harmed?</h4>
<p>Absolutely not. All our methods are 100% humane. We simply prevent birds from entering the area. No killing, no harm. Safe for birds, humans, and pets.</p>
</div>

<div class="faq-item">
<h4>What areas do you serve?</h4>
<p>We serve all of Thailand, especially the Isan region (Khon Kaen, Udon Thani, Nakhon Ratchasima, Maha Sarakham), Chiang Mai, Chonburi, and the Bangkok metropolitan area. Our headquarters is in Khon Kaen.</p>
</div>

<div class="faq-item">
<h4>What types of birds do you handle?</h4>
<p>We primarily deal with pigeons, mynas, and sparrows — the most common pest birds in Thailand. Our solutions are effective against all species without causing harm.</p>
</div>

<div class="faq-item">
<h4>Can bird nets be installed on high-rise buildings?</h4>
<p>Yes! Our team is fully certified for height work (SAFESIRI rope access certification). We have scaffolding, boom lifts, and all required safety equipment for high-rise installations.</p>
</div>

<div class="faq-item">
<h4>Do the nets block sunlight or airflow?</h4>
<p>No. Our HDPE nets are nearly invisible and do not significantly block sunlight or airflow. They are designed to blend with the building aesthetics.</p>
</div>

<div class="faq-item">
<h4>What payment methods do you accept?</h4>
<p>We accept bank transfer and cash. A 50% deposit is required before installation, with the remainder due upon completion and inspection.</p>
</div>

<div class="faq-item">
<h4>Can I see your previous work?</h4>
<p>Yes! Visit our <a href="/en/portfolio">Portfolio page</a> to see 31+ completed projects. We also share project updates on our <a href="https://www.facebook.com/birdsgoaway" target="_blank" rel="noopener">Facebook page</a>.</p>
</div>
<!-- /wp:html -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link" href="/en/contact">Still Have Questions? Contact Us &rarr;</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
';

// ===== ENGLISH PORTFOLIO PAGE (Flipbook) =====
$en_projects = array(
    // Government Buildings
    array('name' => 'NACC Region 4 Office', 'location' => 'Khon Kaen', 'page' => 7, 'cat' => 'Government', 'desc' => 'HDPE bird net installation on 5-story government building — solved pigeon droppings on balconies'),
    array('name' => 'Royal Thai Navy Dockyard', 'location' => 'Chonburi', 'page' => 9, 'cat' => 'Government', 'desc' => 'Bird net for military building — rope access team with full safety equipment'),
    array('name' => 'KKU Male Dormitory 7', 'location' => 'Khon Kaen', 'page' => 10, 'cat' => 'Government', 'desc' => 'HDPE bird net on 6-story dormitory balconies — permanent nesting prevention'),
    array('name' => 'KKU Male Dormitory 8', 'location' => 'Khon Kaen', 'page' => 11, 'cat' => 'Government', 'desc' => 'Bird net on balconies and light wells — blocked bird entry points'),
    array('name' => 'KKU Dormitory 21-23', 'location' => 'Khon Kaen', 'page' => 12, 'cat' => 'Government', 'desc' => 'Bird net across 3 buildings — over 300 sqm total coverage'),
    array('name' => 'Sirindhorn College (10 floors)', 'location' => 'Khon Kaen', 'page' => 13, 'cat' => 'Government', 'desc' => 'Bird net on 10-story building — professional rope access team'),
    array('name' => 'Khon Kaen Hospital Staff Housing', 'location' => 'Khon Kaen', 'page' => 16, 'cat' => 'Government', 'desc' => 'HDPE bird net on medical staff dormitory — hygiene & sanitation priority'),
    array('name' => 'Siripak Building, Treasury Office', 'location' => 'Khon Kaen', 'page' => 18, 'cat' => 'Government', 'desc' => 'Stainless steel 304 bird spikes on window ledges'),
    array('name' => 'Khon Kaen Hospital Nurse Dorm', 'location' => 'Khon Kaen', 'page' => 19, 'cat' => 'Government', 'desc' => 'Bird net on balconies — protecting healthcare facility hygiene'),
    array('name' => 'Sirindhorn Hospital Nurse Dorm', 'location' => 'Khon Kaen', 'page' => 20, 'cat' => 'Government', 'desc' => 'Full-coverage HDPE bird net — 100% bird prevention'),
    array('name' => 'KKU Medical Staff Housing', 'location' => 'Khon Kaen', 'page' => 21, 'cat' => 'Government', 'desc' => 'Bird net on high-rise balconies — engineer-supervised installation'),
    // Factories & Warehouses
    array('name' => 'DOS Factory', 'location' => 'Khon Kaen', 'page' => 15, 'cat' => 'Factory', 'desc' => 'Industrial bird net for large factory — high ceiling, wide coverage area'),
    array('name' => 'Inventivo Cosmetic Warehouse', 'location' => 'Maha Sarakham', 'page' => 24, 'cat' => 'Factory', 'desc' => 'Warehouse bird net — preventing droppings on stored products'),
    array('name' => 'Warehouse A6', 'location' => 'Chiang Mai', 'page' => 25, 'cat' => 'Factory', 'desc' => 'Rental warehouse bird net — stopped nesting under roof'),
    array('name' => 'Saraphi Warehouse', 'location' => 'Chiang Mai', 'page' => 28, 'cat' => 'Factory', 'desc' => 'Large warehouse bird net — completed in 2 days'),
    // Condominiums
    array('name' => 'Triple T Residence KKU', 'location' => 'Khon Kaen', 'page' => 30, 'cat' => 'Condo', 'desc' => 'HDPE bird net on student housing balconies — multiple rooms'),
    array('name' => 'Chatpetch Condo, Non Muang', 'location' => 'Khon Kaen', 'page' => 34, 'cat' => 'Condo', 'desc' => 'Nearly invisible condo balcony bird net — clean finish'),
    array('name' => 'Metro Condo', 'location' => 'Khon Kaen', 'page' => 35, 'cat' => 'Condo', 'desc' => 'Condo bird net — blocks balcony & bedroom entry'),
    array('name' => 'X10 Condo Srinakarin', 'location' => 'Khon Kaen', 'page' => 40, 'cat' => 'Condo', 'desc' => 'Premium HDPE bird net — completed in 3 hours'),
    array('name' => 'The Destiny Exclusive Condo', 'location' => 'Khon Kaen', 'page' => 42, 'cat' => 'Condo', 'desc' => 'Luxury condo bird net — precision detail work'),
    array('name' => 'Chalisa Condo', 'location' => 'Khon Kaen', 'page' => 43, 'cat' => 'Condo', 'desc' => 'Virtually invisible condo balcony bird net'),
    array('name' => 'ESCENT Condo', 'location' => 'Khon Kaen', 'page' => 45, 'cat' => 'Condo', 'desc' => 'High-rise HDPE bird net — professional rope access'),
    array('name' => 'AP Boulevard Condo', 'location' => 'Khon Kaen', 'page' => 46, 'cat' => 'Condo', 'desc' => 'Condo balcony bird net — 100% pigeon solution'),
    array('name' => 'The Base Heights Mittraphap', 'location' => 'Khon Kaen', 'page' => 49, 'cat' => 'Condo', 'desc' => 'High-rise condo bird net on Mittraphap Road'),
    array('name' => 'Kanlapaphruek Lakeview Condo', 'location' => 'Khon Kaen', 'page' => 50, 'cat' => 'Condo', 'desc' => 'Lake-view balcony bird net — unobstructed view'),
    // Residential
    array('name' => 'Chief Prosecutor Residence', 'location' => 'Khon Kaen', 'page' => 22, 'cat' => 'Residential', 'desc' => 'Executive home bird net — under roof & eaves'),
    array('name' => 'Sivalee Village', 'location' => 'Khon Kaen', 'page' => 33, 'cat' => 'Residential', 'desc' => 'Housing estate bird net — stopped nesting under roof'),
    array('name' => 'Urban Nara Airport Bypass', 'location' => 'Khon Kaen', 'page' => 36, 'cat' => 'Residential', 'desc' => 'Residential bird net — protected laundry area'),
    array('name' => 'Klever Tyme Village', 'location' => 'Khon Kaen', 'page' => 39, 'cat' => 'Residential', 'desc' => 'Housing estate bird net — eaves protection'),
    // Commercial
    array('name' => 'Tang Hong Lee Commercial Bldg', 'location' => 'Khon Kaen', 'page' => 27, 'cat' => 'Commercial', 'desc' => '4-story commercial building bird net — storefront protection'),
    array('name' => 'Refreshy Physiotherapy Clinic', 'location' => 'Khon Kaen', 'page' => 29, 'cat' => 'Commercial', 'desc' => 'Clinic bird net — healthcare sanitation area'),
);

$en_multi_photo_pages = array(7, 9, 10, 13, 20, 22, 35, 45);

$en_categories = array();
foreach ($en_projects as $p) {
    $c = $p['cat'];
    if (!isset($en_categories[$c])) $en_categories[$c] = array();
    $en_categories[$c][] = $p;
}

$en_cat_icons = array(
    'Government' => '🏛️', 'Factory' => '🏭', 'Condo' => '🏢',
    'Residential' => '🏠', 'Commercial' => '🏪',
);

// Build EN flipbook
$en_portfolio_content = '
<!-- wp:html -->
<div class="flipbook-wrapper">

<div class="flipbook-toc">';

$en_page_num = 1;
$en_cat_page_map = array();
foreach ($en_categories as $cn => $cp) {
    $en_cat_page_map[$cn] = $en_page_num;
    $en_page_num++;
    $en_page_num += count($cp);
}
foreach ($en_cat_page_map as $cn => $pg) {
    $ic = isset($en_cat_icons[$cn]) ? $en_cat_icons[$cn] . ' ' : '';
    $en_portfolio_content .= '<button data-fb-page="' . $pg . '">' . $ic . $cn . '</button>';
}

$en_portfolio_content .= '
</div>

<div id="flipbook-container">';

// Cover
$en_portfolio_content .= '
<div class="fb-page fb-cover" data-density="hard">
  <div class="fb-cover-logo">BIRDS GO AWAY</div>
  <div class="fb-cover-divider"></div>
  <h2>E-Brochure Portfolio</h2>
  <p>Over <strong>40+ completed projects</strong> across Thailand</p>
  <p>Government · Condos · Factories · Residences</p>
  <p style="margin-top:12px;font-size:0.75rem;opacity:0.6;">Swipe or click to flip pages →</p>
</div>';

foreach ($en_categories as $cn => $cp) {
    $ic = isset($en_cat_icons[$cn]) ? $en_cat_icons[$cn] : '📋';
    $cnt = count($cp);
    $en_portfolio_content .= '
<div class="fb-page fb-cat-divider">
  <div class="fb-cat-icon">' . $ic . '</div>
  <h3>' . $cn . '</h3>
  <div class="fb-cat-count">' . $cnt . ' projects</div>
</div>';

    foreach ($cp as $p) {
        $hm = in_array($p['page'], $en_multi_photo_pages);
        $alt = 'Bird net installation at ' . $p['name'] . ', ' . $p['location'];
        $gal = '';
        if ($hm) {
            $gal = '<div class="fb-proj-gallery">
<img src="' . en_project_img($p['page'], 2) . '" alt="' . $p['name'] . ' #2" loading="lazy"/>
<img src="' . en_project_img($p['page'], 3) . '" alt="' . $p['name'] . ' #3" loading="lazy"/>
</div>';
        }
        $en_portfolio_content .= '
<div class="fb-page fb-project">
  <img src="' . en_project_img($p['page']) . '" alt="' . $alt . '" loading="lazy"/>
  <div class="fb-proj-name">' . $p['name'] . '</div>
  <div class="fb-proj-loc">' . $p['location'] . '</div>
  <div class="fb-proj-desc">' . $p['desc'] . '</div>
  ' . $gal . '
</div>';
    }
}

// Back cover
$en_portfolio_content .= '
<div class="fb-page fb-back" data-density="hard">
  <h3>Interested in Our Service?</h3>
  <p>Free on-site assessment — no obligation</p>
  <p>📞 062-996-4994</p>
  <p>💬 LINE: phanupong_oil</p>
  <a href="/en/contact" class="fb-back-cta">Get a Free Quote</a>
</div>';

$en_portfolio_content .= '
</div>

<div class="fb-nav">
  <button id="fb-prev" aria-label="Previous page">&#9664;</button>
  <span class="fb-page-info"><span id="fb-page-num">1</span> / <span id="fb-page-total"></span></span>
  <button id="fb-next" aria-label="Next page">&#9654;</button>
</div>
<p class="fb-hint">Swipe or click the page edge to flip</p>

</div>
<!-- /wp:html -->
';


// ===== ENGLISH SERVICE DETAIL PAGES =====
$en_service_hdpe_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">HDPE Bird Net — Premium Bird Netting Solution</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p class="has-medium-font-size">The most popular and effective bird control solution for large areas. Our premium HDPE (High-Density Polyethylene) netting is UV-stabilized, nearly invisible, and built to last 5-7 years.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:2rem auto;">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:2rem;">
<div style="background:#f0f7fa;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #1B4D5C;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F9F5;</div>
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">UV-Stabilized HDPE</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Export-grade quality, withstands intense sunlight and tropical weather conditions year after year.</p>
</div>
<div style="background:#fff8f3;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #E8792E;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F441;&#xFE0F;</div>
<h3 style="color:#E8792E;margin:0 0 8px;font-size:1rem;">Nearly Invisible</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Blends seamlessly with building facades. Visible only at close range — preserves building aesthetics.</p>
</div>
<div style="background:#f0fdf4;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #22c55e;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F4AA;</div>
<h3 style="color:#16a34a;margin:0 0 8px;font-size:1rem;">High Tensile Strength</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Resistant to pulling, impact, and chemicals. Withstands strong winds and harsh weather.</p>
</div>
</div>

<h2 style="color:#1B4D5C;">Specifications</h2>
<ul>
<li><strong>Material:</strong> HDPE (High-Density Polyethylene), UV-stabilized, export-grade</li>
<li><strong>Color:</strong> Black (nearly invisible at distance)</li>
<li><strong>Lifespan:</strong> 5-7 years depending on environment</li>
<li><strong>Tensile Strength:</strong> High resistance to pulling, impact, and chemicals</li>
<li><strong>Installation:</strong> Stainless steel frame + professional rope access</li>
<li><strong>Warranty:</strong> 3 years on materials and installation</li>
</ul>

<h2 style="color:#1B4D5C;">Ideal Applications</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3E2;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Condominiums</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3ED;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Factories / Warehouses</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3DB;&#xFE0F;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Government Buildings</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x26FD;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Gas Stations</p></div>
</div>

<div style="text-align:center;margin-top:2rem;">
<a href="/en/contact" style="display:inline-block;background:#E8792E;color:#fff;padding:14px 36px;border-radius:8px;font-weight:700;text-decoration:none;font-size:1rem;">&#x1F4CB; Get a Free Quote</a>
<p style="font-size:0.8rem;color:#888;margin-top:8px;">Free on-site assessment — no charges</p>
</div>
</div>
<!-- /wp:html -->
';

$en_service_spikes_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Stainless Steel Bird Spikes — Durable Perch Prevention</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p class="has-medium-font-size">SUS304 stainless steel bird spikes are the ideal solution for ledges, window sills, railings, and narrow surfaces where birds love to perch. Rust-proof, humane, and long-lasting.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:2rem auto;">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:2rem;">
<div style="background:#f0f7fa;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #1B4D5C;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F9F1;</div>
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">SUS304 Stainless Steel</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Premium rust-proof stainless steel. Withstands rain, sun, and coastal salt air without corroding.</p>
</div>
<div style="background:#fff8f3;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #E8792E;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F54A;&#xFE0F;</div>
<h3 style="color:#E8792E;margin:0 0 8px;font-size:1rem;">100% Humane</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Birds simply avoid the area. No harm, no trapping, no killing. Safe for all bird species.</p>
</div>
<div style="background:#f0fdf4;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #22c55e;">
<div style="font-size:2rem;margin-bottom:8px;">&#x26A1;</div>
<h3 style="color:#16a34a;margin:0 0 8px;font-size:1rem;">Quick Installation</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Fast and easy to install with minimal disruption to your building or business operations.</p>
</div>
</div>

<h2 style="color:#1B4D5C;">Specifications</h2>
<ul>
<li><strong>Material:</strong> SUS304 Stainless Steel — rust-proof</li>
<li><strong>Lifespan:</strong> 5+ years, weather and UV resistant</li>
<li><strong>Installation:</strong> Adhesive or screw-mount on any surface</li>
<li><strong>Coverage:</strong> Multiple row configurations available</li>
<li><strong>Safety:</strong> Humane — birds avoid the area naturally</li>
<li><strong>Warranty:</strong> 3 years on materials and installation</li>
</ul>

<h2 style="color:#1B4D5C;">Ideal Applications</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1FA9F;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Window Ledges</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3E2;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Building Edges</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F4A8;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">AC Units / Signage</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3E8;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Hotels / Resorts</p></div>
</div>

<div style="text-align:center;margin-top:2rem;">
<a href="/en/contact" style="display:inline-block;background:#E8792E;color:#fff;padding:14px 36px;border-radius:8px;font-weight:700;text-decoration:none;font-size:1rem;">&#x1F4CB; Get a Free Quote</a>
<p style="font-size:0.8rem;color:#888;margin-top:8px;">Free on-site assessment — no charges</p>
</div>
</div>
<!-- /wp:html -->
';

$en_service_gel_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Bird Repellent Gel — Invisible Bird Deterrent</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p class="has-medium-font-size">The invisible solution for areas where aesthetics matter most. Our non-toxic polycarbonate-based gel creates an uncomfortable surface that birds avoid — completely invisible from the outside.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:2rem auto;">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:2rem;">
<div style="background:#f0f7fa;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #1B4D5C;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F441;&#xFE0F;</div>
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">Completely Invisible</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Cannot be seen from the outside. Perfect for luxury buildings, heritage structures, and shopfronts.</p>
</div>
<div style="background:#fff8f3;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #E8792E;">
<div style="font-size:2rem;margin-bottom:8px;">&#x2705;</div>
<h3 style="color:#E8792E;margin:0 0 8px;font-size:1rem;">Non-Toxic Formula</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Safe for humans, pets, and birds. No harmful chemicals. UV-resistant — does not melt in sunlight.</p>
</div>
<div style="background:#f0fdf4;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #22c55e;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F3E8;</div>
<h3 style="color:#16a34a;margin:0 0 8px;font-size:1rem;">Preserves Aesthetics</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">No stains, no damage, not visible from outside. Ideal for buildings where appearance is everything.</p>
</div>
</div>

<h2 style="color:#1B4D5C;">Specifications</h2>
<ul>
<li><strong>Material:</strong> Polycarbonate-based gel, non-toxic formula</li>
<li>UV-resistant — does not melt in sunlight</li>
<li>Safe for humans, pets, and all surfaces</li>
<li>No stains, no residue, invisible from outside</li>
<li><strong>Lifespan:</strong> 1-2 years depending on weather conditions</li>
</ul>

<h2 style="color:#1B4D5C;">Ideal Applications</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3E8;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Hotels / Resorts</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3E2;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Balcony Edges</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1FA9F;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Window Sills</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3DB;&#xFE0F;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Luxury Buildings / Showrooms</p></div>
</div>

<div style="text-align:center;margin-top:2rem;">
<a href="/en/contact" style="display:inline-block;background:#E8792E;color:#fff;padding:14px 36px;border-radius:8px;font-weight:700;text-decoration:none;font-size:1rem;">&#x1F4CB; Get a Free Quote</a>
<p style="font-size:0.8rem;color:#888;margin-top:8px;">Free on-site assessment — no charges</p>
</div>
</div>
<!-- /wp:html -->
';

$en_service_solar_content = '
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Solar Panel Bird Net — Protect Your Solar Investment</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p class="has-medium-font-size">Prevent birds from nesting under your solar panels. Our clip-on guard system requires no drilling — no warranty voiding. Extends panel lifespan, reduces fire risk from nesting materials.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div style="max-width:800px;margin:2rem auto;">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:2rem;">
<div style="background:#f0f7fa;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #1B4D5C;">
<div style="font-size:2rem;margin-bottom:8px;">&#x1F50C;</div>
<h3 style="color:#1B4D5C;margin:0 0 8px;font-size:1rem;">No-Drill System</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Clip-on design for solar panel edges. No drilling needed — your panel warranty stays intact.</p>
</div>
<div style="background:#fff8f3;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #E8792E;">
<div style="font-size:2rem;margin-bottom:8px;">&#x26A1;</div>
<h3 style="color:#E8792E;margin:0 0 8px;font-size:1rem;">Prevents Fire Risk</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Birds nesting under panels can chew wires causing short circuits. Our guards prevent this serious hazard.</p>
</div>
<div style="background:#f0fdf4;border-radius:12px;padding:1.5rem;text-align:center;border-top:4px solid #22c55e;">
<div style="font-size:2rem;margin-bottom:8px;">&#x2600;&#xFE0F;</div>
<h3 style="color:#16a34a;margin:0 0 8px;font-size:1rem;">Full Solar Efficiency</h3>
<p style="margin:0;font-size:0.85rem;color:#555;">Our guards do not block sunlight. Solar panels continue to operate at full capacity after installation.</p>
</div>
</div>

<h2 style="color:#1B4D5C;">Specifications</h2>
<ul>
<li>Clip-on system — no drilling, no warranty void</li>
<li>Extends solar panel lifespan</li>
<li>Prevents birds from nesting and leaving droppings</li>
<li>Reduces fire risk from wire damage</li>
<li>No impact on solar panel efficiency</li>
<li>Durable materials — 5+ years lifespan</li>
</ul>

<h2 style="color:#1B4D5C;">Ideal Applications</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3E0;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Residential Rooftops</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3ED;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Factories / Warehouses</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3E2;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Commercial Buildings</p></div>
<div style="background:#f8f9fa;padding:1rem;border-radius:8px;text-align:center;"><span style="font-size:1.5rem;">&#x1F3DB;&#xFE0F;</span><p style="margin:8px 0 0;font-weight:600;color:#1B4D5C;">Government Buildings</p></div>
</div>

<div style="text-align:center;margin-top:2rem;">
<a href="/en/contact" style="display:inline-block;background:#E8792E;color:#fff;padding:14px 36px;border-radius:8px;font-weight:700;text-decoration:none;font-size:1rem;">&#x1F4CB; Get a Free Quote</a>
<p style="font-size:0.8rem;color:#888;margin-top:8px;">Free on-site assessment — no charges</p>
</div>
</div>
<!-- /wp:html -->
';

// ===== CREATE/UPDATE ENGLISH PAGES =====
echo "=== Creating English Pages ===\n";

// First, create the parent "en" page
$en_parent = get_page_by_path('en');
$en_parent_id = 0;
if ($en_parent) {
    $en_parent_id = $en_parent->ID;
    echo "Found existing EN parent page (ID: {$en_parent_id})\n";
} else {
    $en_parent_id = wp_insert_post(array(
        'post_title'   => 'English',
        'post_name'    => 'en',
        'post_content' => '<!-- wp:paragraph --><p>Welcome to Birds Go Away — Thailand\'s professional bird control service.</p><!-- /wp:paragraph -->',
        'post_status'  => 'publish',
        'post_type'    => 'page',
    ));
    echo "Created EN parent page (ID: {$en_parent_id})\n";
}

// English Local SEO Landing Pages (Expats, Condos, Hotels & Factories in Thailand)
$en_bangkok_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Bangkok — Condo Balcony, Villa &amp; Factory Pigeon Control</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Professional humane pigeon net installation across Bangkok, Nonthaburi, Pathum Thani, and Samut Prakan. Nearly invisible Transparent Black HDPE 2500D netting approved by condo juristic offices, SUS304 stainless steel spikes, and solar panel bird mesh. Starting from 350 THB/sq.m. with a 3-year warranty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Why Bangkok Condo Owners &amp; Businesses Choose Birds Go Away</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Invisible HDPE 2500D Netting:</strong> Transparent Black UV-stabilized mesh preserves your Bangkok skyline view and meets strict condo juristic regulations.</li>
<li><strong>Fast 2–4 Hour Balcony Installation:</strong> Clean, quiet service across Sukhumvit, Asok, Thonglor, Phrom Phong, Sathorn, Silom, Rama 9, Bangna, and Ari.</li>
<li><strong>Factory &amp; Warehouse GMP/HACCP Bird Proofing:</strong> Licensed civil engineers &amp; SAFESIRI rope-access certified crew for Pathum Thani, Samut Prakan, and Bangplee industrial estates.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">How much does balcony bird net installation cost in Bangkok?</summary>
<p style="margin:8px 0 0;color:#555;">Installation starts from 350 THB/sq.m. including HDPE 2500D net, stainless steel wire frame, labor, and a 3-year warranty. Send balcony photos via LINE (phanupong_oil) for a free instant quote.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Get a Free Bangkok Bird Netting Quote</h3>
<a href="tel:0889514924" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 088-951-4924</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#06C755;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/contact/" style="color:#fff;">📋 Request Free Quote</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_pattaya_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Pattaya &amp; Jomtien — Seafront Condo &amp; Hotel Pigeon Control</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Salt-resistant HDPE 2500D bird netting and SUS304 stainless steel bird spikes for seafront condos, hotels, pool villas, and resorts across Pattaya, Jomtien, Pratumnak, Wongamat, Naklua, and Sriracha. Zero sea-view obstruction and 3-year warranty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Built for Pattaya Coastal Winds &amp; Salt Air</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Zero View Obstruction:</strong> Ultra-thin Transparent Black HDPE blends into the background so your ocean view remains crystal clear.</li>
<li><strong>Marine-Grade SUS304 Hardware:</strong> Rust-proof stainless steel cables, anchors, and bird spikes withstand coastal humidity and sea breeze.</li>
<li><strong>Remote Owner Support:</strong> Live abroad? We coordinate directly with your condo juristic office or property agent and send detailed before/after photos.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Can you install bird netting on high-floor beachfront condos in Pattaya?</summary>
<p style="margin:8px 0 0;color:#555;">Yes. Our certified high-rise team uses tensioned stainless steel perimeter cables and 13 kg knot-strength HDPE nets engineered for high coastal winds.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free Quote — Pattaya &amp; Chonburi Bird Control</h3>
<a href="tel:0956292448" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 095-629-2448</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#06C755;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/contact/" style="color:#fff;">📋 Request Free Quote</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_chiangmai_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Chiang Mai — Condos, Villas &amp; Hotels Pigeon Control</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Local Chiang Mai bird control team serving Nimman, Old City, Hang Dong, Sansai, San Kamphaeng, Mae Rim, and Lamphun. Humane HDPE balcony netting, SUS304 bird spikes, transparent hotel bird gel, and solar panel guards with a 3-year warranty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Trusted by Chiang Mai Homeowners, Condos &amp; Resorts</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Local Chiang Mai Technicians:</strong> Fast on-site assessment and installation without waiting for Bangkok crews.</li>
<li><strong>100% Humane Bird Proofing:</strong> Keeps pigeons off balconies, roofs, AC units, and solar panels without harming birds or pets.</li>
<li><strong>Starting from 350 THB/sq.m.:</strong> Free photo estimate via LINE or free on-site survey.</li>
</ul>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free Quote — Chiang Mai Bird Netting</h3>
<a href="tel:0936415623" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 093-641-5623</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#06C755;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/contact/" style="color:#fff;">📋 Request Free Quote</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_phuket_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Phuket — Pool Villas, Resorts &amp; Seafront Condos</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Marine-grade, rust-proof bird control solutions for Phuket luxury villas, resorts, condos, and commercial buildings across Patong, Kamala, Bang Tao, Cherng Talay, Kata, Karon, Rawai, and Phuket Town. UV-stabilized HDPE nets, SUS304 spikes, and invisible bird gel backed by a 3-year warranty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Humane, Aesthetic Bird Proofing for Phuket Properties</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Designed for Tropical Monsoon &amp; Salt Air:</strong> SUS304 stainless steel fittings and UV-treated HDPE 2500D mesh last 6–7+ years outdoors.</li>
<li><strong>Invisible Options for 5-Star Resorts:</strong> Choose non-toxic clear bird gel or nearly invisible Transparent Black netting to protect architecture and views.</li>
<li><strong>Solar Roof Protection:</strong> Clip-on solar panel bird mesh prevents nesting and DC cable damage without voiding panel warranties.</li>
</ul>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Request a Free Phuket Bird Control Quote</h3>
<a href="tel:0889514924" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 088-951-4924</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#06C755;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/contact/" style="color:#fff;">📋 Request Free Quote</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_price_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Prices 2027 — Starting From 350 THB / sq.m.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Transparent 2027 pricing for HDPE 2500D balcony pigeon netting, SUS304 stainless steel bird spikes, solar panel bird mesh, and invisible bird gel. Full service for ALL job sizes in <strong>Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Sriracha, Pattaya &amp; Rayong)</strong>. Commercial &amp; factory projects from 100,000+ THB nationwide.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:1.75rem auto;">
<div class="birdnet-calc-box" id="birdnet-calc-form">
<h2 style="color:#1B4D5C;margin:0 0 0.75rem;font-size:1.25rem;">🧮 Instant Bird Netting Price &amp; Coverage Calculator</h2>
<p style="font-size:0.88rem;color:#475569;margin:0 0 1rem;">Select your province, service type, and approximate dimensions to see an instant budget range and eligibility.</p>
<div class="birdnet-calc-grid">
<div>
<label for="bn-province">Project Location</label>
<select id="bn-province">
<option value="chiangmai">Chiang Mai / Lamphun (All Job Sizes)</option>
<option value="chonburi">Chonburi / Sriracha / Pattaya / Rayong (All Job Sizes)</option>
<option value="khonkaen">Khon Kaen / Maha Sarakham (All Job Sizes)</option>
<option value="other">Other Provinces (Commercial Projects 100,000+ THB Only)</option>
</select>
</div>
<div>
<label for="bn-service">Service Type</label>
<select id="bn-service">
<option value="hdpe">HDPE 2500D Balcony / Building Bird Net (per sq.m.)</option>
<option value="spikes">SUS304 Stainless Steel Bird Spikes (per linear m)</option>
<option value="solar">Solar Panel Bird Proofing Mesh (per perimeter m)</option>
<option value="gel">Invisible Non-Toxic Bird Gel (per linear m)</option>
</select>
</div>
<div>
<label for="bn-width">Width / Length (meters)</label>
<input type="number" id="bn-width" value="4" min="1" max="500" step="0.5">
</div>
<div>
<label for="bn-height">Height / Depth (meters)</label>
<input type="number" id="bn-height" value="2.5" min="0.5" max="100" step="0.5">
</div>
</div>
<div class="birdnet-calc-result" id="bn-calc-result">Enter your dimensions above for an instant estimate.</div>
<div id="bn-calc-cta" style="margin-top:1rem;text-align:center;">
<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="display:inline-block;background:#047857;color:#fff;padding:12px 26px;border-radius:8px;text-decoration:none;font-weight:600;">💬 Send Balcony / Site Photos on LINE for Exact Quote</a>
</div>
</div>

<h2 style="color:#1B4D5C;margin-top:2rem;">Typical 2027 Installation Budget Guide</h2>
<div style="overflow-x:auto;margin:1rem 0;">
<table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
<thead>
<tr style="background:#1B4D5C;color:#fff;">
<th style="padding:11px;text-align:left;border:1px solid #cbd5e1;">Property Type</th>
<th style="padding:11px;text-align:left;border:1px solid #cbd5e1;">Typical Size</th>
<th style="padding:11px;text-align:left;border:1px solid #cbd5e1;">Estimated Budget</th>
<th style="padding:11px;text-align:left;border:1px solid #cbd5e1;">Install Time</th>
</tr>
</thead>
<tbody>
<tr>
<td style="padding:11px;border:1px solid #cbd5e1;"><strong>1 Condo Balcony (HDPE 2500D)</strong></td>
<td style="padding:11px;border:1px solid #cbd5e1;">8 – 12 sq.m.</td>
<td style="padding:11px;border:1px solid #cbd5e1;">3,500 – 6,500 THB</td>
<td style="padding:11px;border:1px solid #cbd5e1;">2 – 3 hours</td>
</tr>
<tr style="background:#f8fafc;">
<td style="padding:11px;border:1px solid #cbd5e1;"><strong>Corner Condo / 2 Balconies + AC</strong></td>
<td style="padding:11px;border:1px solid #cbd5e1;">15 – 25 sq.m.</td>
<td style="padding:11px;border:1px solid #cbd5e1;">6,500 – 12,500 THB</td>
<td style="padding:11px;border:1px solid #cbd5e1;">3 – 4 hours</td>
</tr>
<tr>
<td style="padding:11px;border:1px solid #cbd5e1;"><strong>House / Townhome / Carport</strong></td>
<td style="padding:11px;border:1px solid #cbd5e1;">20 – 50 sq.m.</td>
<td style="padding:11px;border:1px solid #cbd5e1;">8,500 – 22,000 THB</td>
<td style="padding:11px;border:1px solid #cbd5e1;">Half – 1 day</td>
</tr>
<tr style="background:#f8fafc;">
<td style="padding:11px;border:1px solid #cbd5e1;"><strong>Factory / Warehouse (Nationwide GMP)</strong></td>
<td style="padding:11px;border:1px solid #cbd5e1;">300+ sq.m.</td>
<td style="padding:11px;border:1px solid #cbd5e1;">100,000+ THB (B2B)</td>
<td style="padding:11px;border:1px solid #cbd5e1;">Scheduled</td>
</tr>
</tbody>
</table>
</div>

<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Does the quoted price include materials, stainless wire frame, labor, and warranty?</summary>
<p style="margin:8px 0 0;color:#555;">Yes. Every quote is all-inclusive: UV-stabilized HDPE 2500D netting (or SUS304 spikes), stainless steel perimeter cables &amp; anchors, professional installation, and a 3-year written warranty with zero hidden charges.</p>
</details>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Which provinces do you serve for residential balconies and houses?</summary>
<p style="margin:8px 0 0;color:#555;">We serve all job sizes (including single condo balconies) in <a href="/en/khon-kaen/">Khon Kaen (+Maha Sarakham)</a>, <a href="/en/chiang-mai/">Chiang Mai (+Lamphun)</a>, and <a href="/en/pattaya/">Chonburi / Sriracha / Pattaya / Rayong</a>. For Bangkok, Phuket, and other provinces, we accept commercial &amp; factory projects from 100,000+ THB.</p>
</details>
</div>
<!-- /wp:html -->';

$en_sriracha_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Sriracha, Bangsaen &amp; Laem Chabang — Condo &amp; Factory Pigeon Control</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Local Chonburi branch serving ALL job sizes in <strong>Sriracha, Bangsaen, Laem Chabang, Pinthong &amp; Saha Group Industrial Park</strong>. Invisible sea-air-resistant HDPE 2500D balcony netting and rust-proof SUS304 stainless steel bird spikes backed by a 3-year warranty. Starting from 350 THB/sq.m.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Trusted by Sriracha Expats, Seafront Condos &amp; EEC Factories</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>All Job Sizes Accepted (No Minimum):</strong> Single condo balconies near Robinson Sriracha, J-Park, Koh Loi, Assumption Sriracha, and Bangsaen Beach — installed cleanly in 2–4 hours.</li>
<li><strong>Marine-Grade SUS304 Hardware:</strong> Rust-proof stainless steel cables, anchors, and bird spikes built to withstand coastal salt air and high-floor winds.</li>
<li><strong>EEC Industrial &amp; Warehouse GMP/HACCP:</strong> Full safety documentation (JSA, SAFESIRI rope-access certificates, licensed civil engineers, VAT tax invoice) for Pinthong, Laem Chabang, and Bowin factories.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Do you install balcony pigeon netting for serviced apartments and condos in Sriracha?</summary>
<p style="margin:8px 0 0;color:#555;">Yes! Our Transparent Black HDPE 2500D netting is nearly invisible from the street, juristic-office friendly, and includes a 3-year warranty. Check your estimated cost on our <a href="/en/bird-net-price/">2027 Price Calculator</a>.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free Quote — Sriracha, Bangsaen &amp; Chonburi</h3>
<a href="tel:0956292448" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 095-629-2448</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#4ade80;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/bird-net-price/" style="color:#fff;">🧮 Instant Price Calculator</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_khonkaen_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Khon Kaen &amp; Maha Sarakham — HQ Full-Service Team</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Headquartered in Khon Kaen, Birds Go Away (Recheck Building Co., Ltd.) provides fast, humane pigeon netting, SUS304 bird spikes, solar panel bird mesh, and invisible bird gel for ALL job sizes across <strong>Khon Kaen and Maha Sarakham</strong>. Licensed civil engineers on every project, starting from 350 THB/sq.m. with a 3-year warranty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Fast Local Service Across Khon Kaen &amp; Neighboring Maha Sarakham</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Condos, Houses &amp; Rooftop Solar:</strong> Serving KKU / Kang Sadan, Bueng Kaen Nakhon, Mittraphap Rd., Central Khon Kaen, and Maha Sarakham with 24-hour free on-site assessment.</li>
<li><strong>Proven Government &amp; Commercial Track Record:</strong> Trusted by Khon Kaen University, Sirindhorn Hospital, NACC Region 4, Metro Condo, and ESCENT Condo Khon Kaen.</li>
<li><strong>100% Humane &amp; Weather-Tested:</strong> UV-stabilized HDPE 2500D netting lasts 6–7 years under Isan heat and storms without obstructing airflow or balcony views.</li>
</ul>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free On-Site Survey — Khon Kaen HQ</h3>
<a href="tel:0629964994" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 062-996-4994</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#4ade80;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/bird-net-price/" style="color:#fff;">🧮 Instant Price Calculator</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_condo_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Condo Balcony Pigeon Netting Thailand — Invisible HDPE Net From 350 THB/m²</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Keep pigeons permanently off your condo balcony and AC compressor without blocking your view. Ultra-thin Transparent Black HDPE 2500D netting is nearly invisible from outside, juristic-office friendly, installed in 2–4 hours, and backed by a 3-year warranty. Full residential balcony service in <strong>Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Sriracha, Pattaya &amp; Rayong)</strong>.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Why Expat &amp; Thai Condo Owners Choose Transparent Black HDPE 2500D</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Virtually Invisible &amp; Juristic-Approved:</strong> Thin matte-black fibers absorb sunlight rather than reflecting glare, making the net nearly undetectable from street level.</li>
<li><strong>Rust-Proof SUS304 Perimeter Cables:</strong> Tensioned stainless steel wire frame and anchors resist coastal humidity in <a href="/en/sriracha/">Sriracha</a> and <a href="/en/pattaya/">Pattaya</a> with zero rust stains.</li>
<li><strong>100% Humane &amp; Child/Pet Friendly:</strong> Physical barrier blocks pigeons without harming birds, people, or pets.</li>
<li><strong>Transparent Pricing:</strong> Typical 1-balcony installation (8–12 sq.m.) costs 3,500–6,500 THB all-inclusive. Check your estimate instantly on our <a href="/en/bird-net-price/">2027 Price Calculator</a>.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Will my condo juristic office approve Transparent Black HDPE bird netting?</summary>
<p style="margin:8px 0 0;color:#555;">Over 95% of condo buildings approve our Transparent Black HDPE netting because it does not alter the facade or obstruct exterior aesthetics. We provide material specs and before/after photos to submit with your juristic request form.</p>
</details>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">How fast can you install balcony pigeon netting?</summary>
<p style="margin:8px 0 0;color:#555;">A standard condo balcony takes just 2–4 hours with minimal noise and complete cleanup. Available for all single-unit balconies across Khon Kaen, Chiang Mai, Lamphun, Chonburi, Sriracha, Pattaya, and Rayong.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Get an Instant Balcony Pigeon Netting Quote</h3>
<p style="color:#e2e8f0;margin:0 0 14px;font-size:0.9rem;">Khon Kaen: <a href="tel:0629964994" style="color:#fde68a;font-weight:600;">062-996-4994</a> | Chiang Mai: <a href="tel:0936415623" style="color:#fde68a;font-weight:600;">093-641-5623</a> | Chonburi–Pattaya–Sriracha: <a href="tel:0956292448" style="color:#fde68a;font-weight:600;">095-629-2448</a></p>
<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="display:inline-block;background:#047857;color:white;padding:13px 26px;border-radius:8px;text-decoration:none;font-weight:600;">💬 Send Balcony Photos on LINE</a>
</div>
</div>
<!-- /wp:html -->';

$en_factory_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Factory &amp; Warehouse Bird Netting Thailand — GMP / HACCP Compliant (Nationwide B2B)</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Permanent industrial bird proofing for food factories, logistics warehouses, distribution centers, and manufacturing plants across Thailand. Full compliance with <strong>GMP, HACCP &amp; BRC audits</strong> — supervised by licensed civil engineers (กว.) and SAFESIRI certified rope-access teams. Available for <strong>all project sizes in EEC (Chonburi/Rayong), Lamphun &amp; Khon Kaen, and nationwide commercial projects from 100,000+ THB</strong>.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Complete Industrial Safety &amp; Audit Documentation</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>GMP / HACCP / BRC Audit Ready:</strong> Horizontal under-truss 18×18 mm HDPE 2500D netting blocks both pigeons and sparrows from roosting above production lines, packaging zones, and pallet racks.</li>
<li><strong>Full Safety Compliance Package:</strong> SAFESIRI high-rise rope access certificates, Safety Officer (จป.), licensed civil engineer sign-off, Job Safety Analysis (JSA), Work Permit forms, and official VAT tax invoice (Recheck Building Co., Ltd., Reg. 0405567000088).</li>
<li><strong>Zero Production Downtime:</strong> Installations scheduled on weekends, holidays, or planned shutdowns across Amata City, Pinthong, Laem Chabang, Map Ta Phut, Northern Region Industrial Estate (Lamphun), Rojana, Navanakorn, Bangpoo, and nationwide.</li>
<li><strong>3-Year Commercial Warranty:</strong> UV-stabilized HDPE lasts 6–7+ years under hot metal-sheet roofs with SUS304 stainless clamps &amp; perimeter cables.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Do you handle industrial bird control projects outside Chonburi, Chiang Mai, and Khon Kaen?</summary>
<p style="margin:8px 0 0;color:#555;">Yes. We execute factory, warehouse, hospital, university, and commercial bird proofing projects nationwide (Bangkok, Samut Prakan, Pathum Thani, Ayutthaya, Saraburi, Korat, Phuket, etc.) for contracts from 100,000 THB+.</p>
</details>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Can you prevent birds entering through open loading docks?</summary>
<p style="margin:8px 0 0;color:#555;">Yes. We combine under-truss horizontal netting across the ceiling bay with SUS304 stainless steel bird spikes above loading dock canopies and roll-up doors so birds have zero landing perches.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Request a B2B Site Survey &amp; Formal Quotation</h3>
<p style="color:#e2e8f0;margin:0 0 14px;font-size:0.9rem;">Send plant drawings or roof photos for a preliminary BOQ &amp; timeline — <a href="/en/bird-net-price/" style="color:#fde68a;font-weight:600;">Estimate Budget Online</a></p>
<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="display:inline-block;background:#047857;color:white;padding:13px 26px;border-radius:8px;text-decoration:none;font-weight:600;">💬 Send Site Details via LINE</a>
<p style="margin-top:12px;"><a href="/en/contact/" style="color:#fff;font-weight:600;">📋 Request Formal Quotation &amp; Safety Docs</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_rayong_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Rayong &amp; EEC — Factories, Warehouses, Houses &amp; Condos</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Full-service Eastern Seaboard bird control team serving <strong>ALL job sizes in Rayong</strong> — from Map Ta Phut, Amata City Rayong, Eastern Seaboard Industrial Estate, and WHA Pluak Daeng factories to residential homes, condos, and rooftop solar systems in Mueang Rayong and Ban Chang. Salt-air resistant HDPE 2500D &amp; SUS304 hardware backed by a 3-year warranty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Industrial EEC &amp; Residential Coverage Across Rayong</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>EEC Industrial Estates (GMP / HACCP Ready):</strong> Map Ta Phut, Eastern Seaboard Rayong, Amata City Rayong, WHA Pluak Daeng, Hemaraj, and RIL — complete with SAFESIRI rope-access certificates, JSA, licensed civil engineers (กว.), and VAT tax invoices.</li>
<li><strong>All Residential Sizes Welcome (No Minimum):</strong> Single condo balconies, townhouses, carports, and clip-on rooftop solar bird guards in Mueang Rayong, Ban Chang, Pluak Daeng, Nikhom Phatthana, and Klaeng.</li>
<li><strong>Marine-Grade SUS304 Protection:</strong> Rust-proof stainless steel cables, clamps, and 90-pin/m bird spikes engineered for coastal salt air and industrial heat.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Can your team install bird netting in Rayong factories during weekend shutdowns?</summary>
<p style="margin:8px 0 0;color:#555;">Yes. Our Chonburi–Rayong branch schedules factory and warehouse installations on weekends, public holidays, or planned line shutdowns with zero disruption to production.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free Site Survey &amp; Quote — Rayong &amp; EEC</h3>
<a href="tel:0956292448" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 095-629-2448</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#4ade80;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/bird-net-price/" style="color:#fff;">🧮 Instant Price Calculator</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_chonburi_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Chonburi, Amata City &amp; Bangsaen — Full-Service Branch</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Local Chonburi branch serving <strong>ALL job sizes (no minimum)</strong> across Mueang Chonburi, Amata City Chonburi, Bangsaen, Ang Sila, Phan Thong, and Ban Bueng. Marine-grade SUS304 stainless steel hardware and UV-stabilized HDPE 2500D netting for factories, warehouses, condos, houses, and rooftop solar systems. 3-year warranty, starting from 350 THB/sq.m.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Complete Bird Proofing Across Chonburi &amp; Amata Industrial Estate</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Amata City Chonburi Factories &amp; Logistics (GMP/HACCP):</strong> Horizontal under-truss 18×18 mm HDPE netting, loading dock bird spikes, SAFESIRI certified rope-access crew, licensed civil engineers (กว.), JSA, and official VAT invoice.</li>
<li><strong>Bangsaen Condos, Houses &amp; Rooftop Solar:</strong> Invisible Transparent Black balcony netting and clip-on solar guards installed cleanly in 2–4 hours with zero rust from coastal salt air.</li>
<li><strong>Fast Local East Coast Coverage:</strong> Direct local branch serving <a href="/en/chonburi/">Chonburi</a>, <a href="/en/sriracha/">Sriracha</a>, <a href="/en/pattaya/">Pattaya</a>, and <a href="/en/rayong/">Rayong</a>.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Do you handle both small Bangsaen condos and large Amata City Chonburi factories?</summary>
<p style="margin:8px 0 0;color:#555;">Yes! Chonburi is one of our 3 core full-service branches, so we accept every job size — from a single 10 sq.m. condo balcony to 10,000+ sq.m. Amata City industrial warehouses.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free On-Site Survey — Chonburi Branch</h3>
<a href="tel:0956292448" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 095-629-2448</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#4ade80;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/bird-net-price/" style="color:#fff;">🧮 Instant Price Calculator</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_lamphun_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Lamphun &amp; Northern Region Industrial Estate — Full-Service Team</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Our local Chiang Mai–Lamphun branch serves <strong>ALL job sizes in Lamphun</strong> — including electronics, food, and automotive plants in the <strong>Northern Region Industrial Estate (NRIE) &amp; Saha Group Industrial Park</strong> as well as residential homes, carports, and rooftop solar panels in Mueang Lamphun, Ban Klang, Ban Thi, and Pa Sang. 3-year warranty, starting from 350 THB/sq.m.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Trusted by NRIE Lamphun Factories &amp; Local Homeowners</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>NRIE &amp; Saha Group Industrial Standards:</strong> Dust-free GMP/HACCP compliant ceiling truss netting and loading dock bird spikes, complete with SAFESIRI rope-access certificates, Safety Officer (จป.), JSA, and VAT tax invoices.</li>
<li><strong>Residential Homes &amp; Solar Roofs (No Minimum):</strong> Fast dispatch from neighboring <a href="/en/chiang-mai/">Chiang Mai</a> with free photo or on-site estimation.</li>
<li><strong>6–7 Year UV-Stabilized HDPE 2500D:</strong> Engineered for Northern Thailand summer heat with SUS304 stainless cables and anchors.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Is there a minimum project budget for Lamphun?</summary>
<p style="margin:8px 0 0;color:#555;">No minimum budget! Lamphun is directly covered as a full-service zone by our Chiang Mai branch for residential houses, solar roofs, and industrial factories alike.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free Site Survey &amp; Quote — Chiang Mai &amp; Lamphun</h3>
<a href="tel:0936415623" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 093-641-5623</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#4ade80;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/bird-net-price/" style="color:#fff;">🧮 Instant Price Calculator</a></p>
</div>
</div>
<!-- /wp:html -->';

$en_service_areas_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Service Areas Thailand — Coverage &amp; Branch Contacts</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">To guarantee fast installation and responsive 3-year warranty support, Birds Go Away operates a transparent 2-tier coverage policy across Thailand:</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:900px;margin:1.5rem auto;">
<div style="background:#f0fdf4;border:2px solid #047857;border-radius:14px;padding:1.5rem;margin-bottom:1.75rem;">
<h2 style="color:#065f46;margin:0 0 8px;font-size:1.25rem;">✅ Tier 1: Full-Service Zones — ALL Job Sizes (No Minimum)</h2>
<p style="color:#334155;font-size:0.92rem;margin:0 0 1rem;">Single condo balconies, houses, townhomes, rooftop solar panels, offices, and industrial factories — starting from 350 THB/sq.m. with local technicians on standby:</p>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;">
<div style="background:#fff;border:1px solid #bbf7d0;border-radius:10px;padding:1rem;">
<h3 style="color:#1B4D5C;font-size:1rem;margin:0 0 6px;">📍 Khon Kaen HQ Zone</h3>
<p style="font-size:0.86rem;color:#475569;margin:0 0 8px;">Direct line: <a href="tel:0629964994"><strong>062-996-4994</strong></a></p>
<ul style="margin:0;padding-left:1.1rem;line-height:1.8;font-size:0.88rem;">
<li><a href="/en/khon-kaen/">Khon Kaen &amp; Maha Sarakham</a></li>
</ul>
</div>
<div style="background:#fff;border:1px solid #bbf7d0;border-radius:10px;padding:1rem;">
<h3 style="color:#1B4D5C;font-size:1rem;margin:0 0 6px;">📍 Chiang Mai &amp; North Zone</h3>
<p style="font-size:0.86rem;color:#475569;margin:0 0 8px;">Direct line: <a href="tel:0936415623"><strong>093-641-5623</strong></a></p>
<ul style="margin:0;padding-left:1.1rem;line-height:1.8;font-size:0.88rem;">
<li><a href="/en/chiang-mai/">Chiang Mai (Nimman, Hang Dong, Sansai)</a></li>
<li><a href="/en/lamphun/">Lamphun &amp; NRIE Industrial Estate</a></li>
</ul>
</div>
<div style="background:#fff;border:1px solid #bbf7d0;border-radius:10px;padding:1rem;">
<h3 style="color:#1B4D5C;font-size:1rem;margin:0 0 6px;">📍 Chonburi &amp; EEC East Coast</h3>
<p style="font-size:0.86rem;color:#475569;margin:0 0 8px;">Direct line: <a href="tel:0956292448"><strong>095-629-2448</strong></a></p>
<ul style="margin:0;padding-left:1.1rem;line-height:1.8;font-size:0.88rem;">
<li><a href="/en/chonburi/">Chonburi, Amata City &amp; Bangsaen</a></li>
<li><a href="/en/sriracha/">Sriracha, Laem Chabang &amp; Pinthong</a></li>
<li><a href="/en/pattaya/">Pattaya &amp; Jomtien</a></li>
<li><a href="/en/rayong/">Rayong, Map Ta Phut &amp; Pluak Daeng</a></li>
</ul>
</div>
</div>
</div>

<div style="background:#fff7ed;border:2px solid #f97316;border-radius:14px;padding:1.5rem;margin-bottom:1.75rem;">
<h2 style="color:#9a3412;margin:0 0 8px;font-size:1.25rem;">🏭 Tier 2: Other Provinces Nationwide — Commercial &amp; Factory Projects 100,000+ THB Only</h2>
<p style="color:#475569;font-size:0.92rem;margin:0 0 1rem;">Outside our 3 full-service zones above, we do not take small single-unit residential jobs. We gladly execute <strong>factories, warehouses, distribution centers, hotels, hospitals, universities, and large commercial buildings starting from 100,000 THB+</strong> (GMP/HACCP &amp; SAFESIRI certified).</p>
<div class="birdnet-hub-chips">
<a href="/en/bangkok/">Bangkok &amp; Metro (100k+ THB)</a>
<a href="/en/phuket/">Phuket &amp; South (100k+ THB)</a>
<a href="/en/factory-bird-net/">Nationwide Factory GMP Proofing</a>
<a href="/en/bird-net-price/">🧮 Check Eligibility &amp; Estimate Price</a>
</div>
</div>

<details style="margin-bottom:12px;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Can I check if my province and project size qualify before calling?</summary>
<p style="margin:8px 0 0;color:#475569;">Yes! Use our interactive <a href="/en/bird-net-price/">2027 Bird Netting Price &amp; Coverage Calculator</a> to get an instant budget estimate and branch contact.</p>
</details>
</div>
<!-- /wp:html -->';

$en_home_control_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">House, Villa, Roof &amp; Carport Bird Proofing Thailand — 3-Year Warranty</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Stop pigeons from nesting under roof eaves, dropping on cars in your carport, or roosting behind AC compressors permanently. Humane, UV-stabilized HDPE 2500D netting and SUS304 stainless steel bird spikes available for ALL residential sizes in <strong>Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), and Chonburi (+Sriracha, Pattaya &amp; Rayong)</strong> — starting from 350 THB/sq.m.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Complete Residential Bird Proofing Solutions</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Carport &amp; Metal-Sheet Roof Truss Netting:</strong> Horizontal HDPE 2500D mesh keeps pigeons out of steel rafters so bird droppings never damage car paint again.</li>
<li><strong>Roof Eaves, Soffits &amp; Attic Gaps:</strong> Safely remove old nests and seal entry points to eliminate morning cooing, odors, and bird mites.</li>
<li><strong>Rooftop Solar Panel Clip-On Guard:</strong> Zero-drilling stainless clips keep pigeons from nesting and chewing DC cables under solar arrays without voiding panel warranties.</li>
<li><strong>Safe for Kids &amp; Pets:</strong> 100% chemical-free physical barrier lasting 6–7 years outdoors.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">How much does bird netting for a house carport or roof eaves cost?</summary>
<p style="margin:8px 0 0;color:#555;">Typical residential house/carport projects (20–50 sq.m.) range from 8,500 to 22,000 THB all-inclusive with HDPE 2500D netting, SUS304 hardware, labor, and a 3-year warranty. Check your exact dimensions on our <a href="/en/bird-net-price/">2027 Price Calculator</a>.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free Home &amp; Villa Assessment in Our 3 Core Zones</h3>
<p style="color:#e2e8f0;margin:0 0 14px;font-size:0.9rem;">Khon Kaen: <a href="tel:0629964994" style="color:#fde68a;font-weight:600;">062-996-4994</a> | Chiang Mai–Lamphun: <a href="tel:0936415623" style="color:#fde68a;font-weight:600;">093-641-5623</a> | Chonburi–Pattaya–Rayong: <a href="tel:0956292448" style="color:#fde68a;font-weight:600;">095-629-2448</a></p>
<a href="https://line.me/ti/p/~phanupong_oil" target="_blank" rel="noopener" style="display:inline-block;background:#047857;color:white;padding:13px 26px;border-radius:8px;text-decoration:none;font-weight:600;">💬 Send Site Photos on LINE</a>
</div>
</div>
<!-- /wp:html -->';

$en_mahasarakham_content = '
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="has-text-align-center wp-block-heading">Bird Net Installation Maha Sarakham &amp; MSU — Full-Service Team From Khon Kaen HQ</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Served directly by our neighboring Khon Kaen headquarters, Birds Go Away accepts <strong>ALL job sizes (no minimum)</strong> across <strong>Maha Sarakham, Kham Riang (MSU), Kantharawichai, and Mueang Maha Sarakham</strong> — including student dormitories, apartments, condos, houses, rooftop solar panels, and university buildings. Starting from 350 THB/sq.m. with a 3-year warranty.</p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div style="max-width:860px;margin:2rem auto;">
<h2 style="color:#1B4D5C;">Fast Dispatch Across Maha Sarakham &amp; Mahasarakham University Area</h2>
<ul style="color:#555;line-height:1.9;">
<li><strong>Dormitories, Apartments &amp; Condos:</strong> Bulk pricing for multi-balcony buildings near MSU (Kham Riang &amp; Old Campus) using invisible Transparent Black HDPE 2500D netting.</li>
<li><strong>Houses, Carports &amp; Solar Roofs:</strong> Zero-drilling clip-on solar guards and under-roof netting to permanently stop pigeons and bird mites.</li>
<li><strong>Direct Khon Kaen HQ Warranty Support:</strong> Less than 1 hour from our head office for fast on-site assessment and 3-year warranty service.</li>
</ul>
<details style="margin:1.25rem 0;background:#f8f9fa;padding:12px 16px;border-radius:8px;">
<summary style="font-weight:600;color:#1B4D5C;cursor:pointer;">Is there a minimum budget or extra travel fee for Maha Sarakham?</summary>
<p style="margin:8px 0 0;color:#555;">No minimum budget! Maha Sarakham is an official core full-service neighbor of our Khon Kaen HQ. Send site photos via LINE (phanupong_oil) or call 062-996-4994 for a free estimate.</p>
</details>
<div style="margin:2rem 0;text-align:center;background:#1B4D5C;padding:2rem;border-radius:12px;">
<h3 style="color:white;margin:0 0 8px;">Free Quote — Maha Sarakham &amp; Khon Kaen HQ</h3>
<a href="tel:0629964994" style="display:inline-block;background:#E8792E;color:white;padding:14px 28px;border-radius:8px;text-decoration:none;font-weight:600;">📞 Call 062-996-4994</a>
<p style="margin-top:12px;"><a href="https://line.me/ti/p/~phanupong_oil" style="color:#4ade80;font-weight:600;">💬 LINE: phanupong_oil</a> | <a href="/en/bird-net-price/" style="color:#fff;">🧮 Instant Price Calculator</a></p>
</div>
</div>
<!-- /wp:html -->';

// English pages with parent
$en_pages = array(
    'home'       => array('title' => 'Home',             'content' => $en_home_content),
    'services'   => array('title' => 'Our Services',     'content' => $en_services_content),
    'portfolio'  => array('title' => 'Portfolio',         'content' => $en_portfolio_content),
    'about'      => array('title' => 'About Us',         'content' => $en_about_content),
    'contact'    => array('title' => 'Contact Us',        'content' => $en_contact_content),
    'faq'        => array('title' => 'FAQ',               'content' => $en_faq_content),
    'service-hdpe'   => array('title' => 'HDPE Bird Net',             'content' => $en_service_hdpe_content),
    'service-spikes' => array('title' => 'Stainless Steel Bird Spikes', 'content' => $en_service_spikes_content),
    'service-gel'    => array('title' => 'Bird Repellent Gel',        'content' => $en_service_gel_content),
    'service-solar'  => array('title' => 'Solar Panel Bird Net',      'content' => $en_service_solar_content),
    'bangkok'        => array('title' => 'Bird Net Installation Bangkok',    'content' => $en_bangkok_content),
    'pattaya'        => array('title' => 'Bird Net Installation Pattaya',    'content' => $en_pattaya_content),
    'sriracha'       => array('title' => 'Bird Net Installation Sriracha',   'content' => $en_sriracha_content),
    'chiang-mai'     => array('title' => 'Bird Net Installation Chiang Mai', 'content' => $en_chiangmai_content),
    'khon-kaen'      => array('title' => 'Bird Net Installation Khon Kaen',  'content' => $en_khonkaen_content),
    'phuket'         => array('title' => 'Bird Net Installation Phuket',     'content' => $en_phuket_content),
    'bird-net-price' => array('title' => 'Bird Net Installation Prices 2027', 'content' => $en_price_content),
    'condo-bird-net' => array('title' => 'Condo Balcony Pigeon Netting Thailand', 'content' => $en_condo_content),
    'factory-bird-net' => array('title' => 'Factory & Warehouse Bird Netting Thailand (GMP/HACCP)', 'content' => $en_factory_content),
    'rayong'         => array('title' => 'Bird Net Installation Rayong & EEC', 'content' => $en_rayong_content),
    'chonburi'       => array('title' => 'Bird Net Installation Chonburi & Amata City', 'content' => $en_chonburi_content),
    'lamphun'        => array('title' => 'Bird Net Installation Lamphun & NRIE', 'content' => $en_lamphun_content),
    'service-areas'  => array('title' => 'Bird Net Installation Service Areas Thailand', 'content' => $en_service_areas_content),
    'pigeon-control-home' => array('title' => 'House, Villa & Carport Bird Proofing Thailand', 'content' => $en_home_control_content),
    'maha-sarakham'  => array('title' => 'Bird Net Installation Maha Sarakham', 'content' => $en_mahasarakham_content),
);

$sync_en_slugs = array('bird-net-price');
foreach ($en_pages as $slug => $page_data) {
    $full_path = 'en/' . $slug;
    $existing = get_page_by_path($full_path);
    if ($existing) {
        if (in_array($slug, $sync_en_slugs, true)) {
            wp_update_post(array(
                'ID'           => $existing->ID,
                'post_title'   => $page_data['title'],
                'post_content' => $page_data['content'],
            ));
            echo "Synced EN tool page: {$page_data['title']} (ID: {$existing->ID})\n";
        } else {
            echo "Skipped (already exists): {$page_data['title']} (ID: {$existing->ID}) — edit via wp-admin\n";
        }
    } else {
        $id = wp_insert_post(array(
            'post_title'   => $page_data['title'],
            'post_name'    => $slug,
            'post_content' => $page_data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_parent'  => $en_parent_id,
        ));
        echo "Created EN page: {$page_data['title']} (ID: {$id})\n";
    }
}

// Set EN home page SEO
$en_home = get_page_by_path('en/home');
if ($en_home) {
    update_post_meta($en_home->ID, '_yoast_wpseo_title', 'Bird Net Installation Thailand — From 350 THB/m² · 3-Yr Warranty | Birds Go Away');
    update_post_meta($en_home->ID, '_yoast_wpseo_metadesc', 'Humane balcony pigeon netting & SUS304 bird spikes from 350 THB/sq.m. Full service in Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun) & Chonburi (+Sriracha, Pattaya, Rayong). Commercial projects 100k+ THB nationwide.');
    update_post_meta($en_home->ID, '_yoast_wpseo_focuskw', 'bird net installation');
    echo "Set EN home SEO meta\n";
}

// SEO for EN pages
$en_seo = array(
    'en/services' => array(
        'title' => 'Bird Control Services Thailand — Netting, Spikes & Solar Guards | Birds Go Away',
        'desc'  => 'Complete humane pigeon control in Thailand: HDPE bird nets for condos & factories, SUS304 stainless steel spikes, invisible bird gel, solar panel bird mesh. 3-year warranty.',
        'focus' => 'bird control services Thailand',
    ),
    'en/portfolio' => array(
        'title' => 'Bird Netting Portfolio — 32+ Projects Across Thailand | Birds Go Away',
        'desc'  => 'Real bird control installations across Thailand: condo balconies, hotels, factories, warehouses, hospitals & universities in Bangkok, Pattaya, Chiang Mai, Khon Kaen.',
        'focus' => 'bird net portfolio Thailand',
    ),
    'en/about' => array(
        'title' => 'About Birds Go Away — Licensed Bird Control Company Thailand',
        'desc'  => 'Recheck Building Co., Ltd. — Registered bird netting specialists in Thailand. Licensed civil engineers, SAFESIRI rope-access certified technicians, 3-year warranty.',
        'focus' => 'bird control company Thailand',
    ),
    'en/contact' => array(
        'title' => 'Contact Birds Go Away — Free Bird Netting Quote Thailand',
        'desc'  => 'Free on-site assessment and quote across Thailand. Call 062-996-4994 / 088-951-4924 or send photos on LINE (phanupong_oil) for instant balcony or factory pricing.',
        'focus' => 'bird net quote Thailand',
    ),
    'en/faq' => array(
        'title' => 'Bird Net Installation FAQ — Pricing, Warranty & Materials | Birds Go Away',
        'desc'  => 'Answers about balcony bird netting prices (from 350 THB/sq.m.), HDPE UV lifespan, condo juristic approval, humane methods, and 3-year warranty in Thailand.',
        'focus' => 'bird net price Thailand',
    ),
    'en/service-hdpe' => array(
        'title' => 'HDPE Bird Netting Thailand — Condo Balcony & Factory Nets | Birds Go Away',
        'desc'  => 'UV-stabilized Transparent Black HDPE 2500D bird netting. Nearly invisible, 6-7 year lifespan, 3-year warranty. Ideal for Bangkok, Pattaya, Chiang Mai & Khon Kaen condos.',
        'focus' => 'HDPE bird net Thailand',
    ),
    'en/service-spikes' => array(
        'title' => 'Stainless Steel Bird Spikes SUS304 Thailand — Anti-Pigeon | Birds Go Away',
        'desc'  => 'Heavy-duty SUS304 stainless steel bird spikes (90 pins/m) for window ledges, railings, AC units & signs. Rust-proof for coastal Pattaya & nationwide. 10+ year lifespan.',
        'focus' => 'stainless steel bird spikes Thailand',
    ),
    'en/service-gel' => array(
        'title' => 'Bird Repellent Gel Thailand — Invisible Pigeon Deterrent | Birds Go Away',
        'desc'  => 'Non-toxic, UV-resistant transparent bird repellent gel for luxury hotels, resorts, showrooms & heritage buildings in Thailand. Zero visual impact.',
        'focus' => 'bird repellent gel Thailand',
    ),
    'en/service-solar' => array(
        'title' => 'Solar Panel Bird Proofing Mesh Thailand — Clip-On, No Drilling | Birds Go Away',
        'desc'  => 'Protect rooftop solar panels from pigeon nesting and wire damage with clip-on bird mesh. Zero drilling, preserves panel warranty. Residential & factory installations.',
        'focus' => 'solar panel bird proofing Thailand',
    ),
    'en/bangkok' => array(
        'title' => 'Commercial & Factory Bird Netting Bangkok (100,000+ THB Projects) | Birds Go Away',
        'desc'  => 'Industrial HDPE bird netting & GMP/HACCP bird control for factories, warehouses & large buildings in Bangkok (Commercial projects from 100,000 THB+ only). 3-year warranty.',
        'focus' => 'factory bird net Bangkok',
    ),
    'en/pattaya' => array(
        'title' => 'Bird Net Installation Pattaya & Jomtien — Seafront Condo Pigeon Net | Birds Go Away',
        'desc'  => 'Salt-resistant HDPE bird netting & SUS304 stainless steel spikes for Pattaya & Jomtien beachfront condos, hotels & villas. Zero view obstruction, 3-year warranty. Call 095-629-2448',
        'focus' => 'bird net Pattaya',
    ),
    'en/chiang-mai' => array(
        'title' => 'Bird Net Installation Chiang Mai — Condo, Villa & Hotel Pigeon Control | Birds Go Away',
        'desc'  => 'Local Chiang Mai bird netting specialists (Nimman, Old City, Hang Dong, Sansai & Lamphun). Invisible HDPE nets, SUS304 spikes & hotel bird gel. 3-year warranty. Call 093-641-5623',
        'focus' => 'bird net Chiang Mai',
    ),
    'en/phuket' => array(
        'title' => 'Hotel & Commercial Bird Netting Phuket (100,000+ THB Projects) | Birds Go Away',
        'desc'  => 'Marine-grade HDPE bird netting & rust-proof SUS304 spikes for Phuket hotels, resorts & large commercial projects (Projects from 100,000 THB+ only). 3-year warranty.',
        'focus' => 'commercial bird net Phuket',
    ),
    'en/bird-net-price' => array(
        'title' => 'Bird Net Installation Prices 2027 Thailand — From 350 THB/m² + Calculator | Birds Go Away',
        'desc'  => 'Check 2027 balcony pigeon netting & bird spike prices in Thailand from 350 THB/sq.m. with our instant calculator. Full service in Khon Kaen, Chiang Mai & Chonburi–Pattaya–Sriracha; 100k+ THB B2B nationwide.',
        'focus' => 'pigeon netting price Thailand',
    ),
    'en/sriracha' => array(
        'title' => 'Bird Net Installation Sriracha, Bangsaen & Laem Chabang — 3-Yr Warranty | Birds Go Away',
        'desc'  => 'Full-service balcony pigeon netting & SUS304 bird spikes in Sriracha, Bangsaen, Laem Chabang & Pinthong (all job sizes). Salt-air resistant, invisible HDPE net from 350 THB/sq.m. Call 095-629-2448',
        'focus' => 'bird net installation Sriracha',
    ),
    'en/khon-kaen' => array(
        'title' => 'Bird Net Installation Khon Kaen & Maha Sarakham — HQ Team From 350 THB | Birds Go Away',
        'desc'  => 'Local Khon Kaen HQ bird control specialists serving all job sizes in Khon Kaen & Maha Sarakham. Invisible HDPE balcony nets, SUS304 spikes & solar mesh with 3-year warranty. Call 062-996-4994',
        'focus' => 'bird net installation Khon Kaen',
    ),
    'en/condo-bird-net' => array(
        'title' => 'Bird Netting for Balcony Thailand — Invisible Pigeon Net From 350 THB/m² | Birds Go Away',
        'desc'  => 'Invisible Transparent Black HDPE bird netting for condo balconies in Khon Kaen, Chiang Mai, Chonburi, Sriracha & Pattaya (1 balcony 3,500–6,500 THB). Juristic-approved, 2-4 hr install, 3-yr warranty.',
        'focus' => 'bird netting for balcony',
    ),
    'en/factory-bird-net' => array(
        'title' => 'Factory & Warehouse Bird Netting Thailand — GMP / HACCP Compliant (100k+ THB B2B) | Birds Go Away',
        'desc'  => 'Industrial HDPE bird netting & loading dock bird proofing for factories and warehouses nationwide (100,000+ THB B2B & all sizes in EEC/Lamphun/Khon Kaen). SAFESIRI & licensed engineers.',
        'focus' => 'factory bird netting Thailand',
    ),
    'en/rayong' => array(
        'title' => 'Bird Net Installation Rayong & EEC — Map Ta Phut, Amata, Ban Chang | Birds Go Away',
        'desc'  => 'Full-service bird netting & SUS304 bird spikes in Rayong & EEC (all job sizes: factories, warehouses, houses, condos & solar roofs). GMP/HACCP compliant, 3-year warranty. Call 095-629-2448',
        'focus' => 'bird net installation Rayong',
    ),
    'en/chonburi' => array(
        'title' => 'Bird Net Installation Chonburi, Amata City & Bangsaen — From 350 THB | Birds Go Away',
        'desc'  => 'Local Chonburi branch serving all job sizes across Mueang Chonburi, Amata City & Bangsaen. Rust-proof SUS304 spikes & HDPE 2500D netting for factories, condos & homes. Call 095-629-2448',
        'focus' => 'bird net installation Chonburi',
    ),
    'en/lamphun' => array(
        'title' => 'Bird Net Installation Lamphun & Northern Region Industrial Estate | Birds Go Away',
        'desc'  => 'Full-service bird netting & GMP/HACCP bird control in Lamphun, NRIE & Saha Group Industrial Park (all job sizes: factories, homes & solar panels). 3-year warranty. Call 093-641-5623',
        'focus' => 'bird net installation Lamphun',
    ),
    'en/service-areas' => array(
        'title' => 'Bird Net Installation Service Areas Thailand — Khon Kaen, Chiang Mai, Chonburi & B2B | Birds Go Away',
        'desc'  => 'Check Birds Go Away Thailand coverage: Full service (all job sizes) in Khon Kaen (+Maha Sarakham), Chiang Mai (+Lamphun), Chonburi (+Sriracha, Pattaya, Rayong) & 100,000+ THB B2B nationwide.',
        'focus' => 'bird net installation near me Thailand',
    ),
    'en/pigeon-control-home' => array(
        'title' => 'House, Villa & Carport Pigeon Netting Thailand — From 350 THB/m² | Birds Go Away',
        'desc'  => 'Humane HDPE 2500D bird netting & SUS304 spikes for houses, villas, roof eaves, carports & solar roofs in Khon Kaen, Chiang Mai, Lamphun, Chonburi, Sriracha, Pattaya & Rayong. 3-year warranty.',
        'focus' => 'house roof pigeon netting Thailand',
    ),
    'en/maha-sarakham' => array(
        'title' => 'Bird Net Installation Maha Sarakham & MSU — Full-Service From 350 THB | Birds Go Away',
        'desc'  => 'Full-service bird netting & SUS304 spikes in Maha Sarakham & MSU area (all job sizes: dorms, condos, houses & solar panels) directly from Khon Kaen HQ. 3-year warranty. Call 062-996-4994',
        'focus' => 'bird net installation Maha Sarakham',
    ),
);

foreach ($en_seo as $path => $seo) {
    $page = get_page_by_path($path);
    if ($page) {
        update_post_meta($page->ID, '_yoast_wpseo_title', $seo['title']);
        update_post_meta($page->ID, '_yoast_wpseo_metadesc', $seo['desc']);
        if (!empty($seo['focus'])) {
            update_post_meta($page->ID, '_yoast_wpseo_focuskw', $seo['focus']);
        }
        update_post_meta($page->ID, '_yoast_wpseo_opengraph-title', $seo['title']);
        update_post_meta($page->ID, '_yoast_wpseo_opengraph-description', $seo['desc']);
        echo "Set SEO for: {$path}\n";
    }
}

delete_transient('birdnet_sitemap_xml');
echo "=== English pages completed ===\n";
