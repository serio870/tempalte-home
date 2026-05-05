<?php
/**
 * Template Name: Blackstar Homepage Custom
 * Template Post Type: page
 *
 * Homepage custom leggera per Black Star Service.
 */

if (!defined('ABSPATH')) {
    exit;
}

$post_id = get_queried_object_id();
$theme_uri = get_stylesheet_directory_uri();

$logo_url = bs_home_get_field('logo_url', $post_id);
$hero_image = bs_home_get_field('hero_image', $post_id);
$hero_image_mobile = bs_home_get_field('hero_image_mobile', $post_id);
$whatsapp_url = bs_home_whatsapp_url(
    bs_home_get_field('whatsapp_number', $post_id),
    'Ciao Black Star Service, ho visto la pagina "' . get_the_title($post_id) . '" e vorrei maggiori informazioni.'
);

$services = bs_home_parse_lines(bs_home_get_field('services', $post_id), 2);
$value_cards = bs_home_parse_lines(bs_home_get_field('value_cards', $post_id), 3);
$led_bullets = bs_home_parse_lines(bs_home_get_field('led_bullets', $post_id), 1);
$process_steps = bs_home_parse_lines(bs_home_get_field('process_steps', $post_id), 2);
$gallery_images = bs_home_parse_lines(bs_home_get_field('gallery_images', $post_id), 1);

$quick_links = array(
    'servizi' => home_url('/servizi/'),
    'noleggio' => bs_home_get_field('primary_cta_url', $post_id),
    'eventi' => home_url('/eventi-aziendali/'),
    'gallery' => bs_home_get_field('gallery_url', $post_id),
    'contatti' => home_url('/contatti/'),
    'privacy' => home_url('/privacy-policy/'),
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="bs-home-skip" href="#bs-home-main"><?php esc_html_e('Vai al contenuto', 'divi-blackstar-child'); ?></a>

<header class="bs-home-header" data-bs-home-header>
    <div class="bs-home-shell bs-home-header__inner">
        <a class="bs-home-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr__('Black Star Service homepage', 'divi-blackstar-child'); ?>">
            <?php if ($logo_url) : ?>
                <img src="<?php echo esc_url($logo_url); ?>" alt="Black Star Service" loading="eager">
            <?php else : ?>
                <span class="bs-home-logo__fallback">Black Star Service</span>
            <?php endif; ?>
        </a>

        <button class="bs-home-menu-toggle" type="button" aria-expanded="false" aria-controls="bs-home-menu" data-bs-home-menu-toggle>
            <span class="bs-home-menu-toggle__line"></span>
            <span class="bs-home-menu-toggle__line"></span>
            <span class="bs-home-menu-toggle__line"></span>
            <span class="bs-home-screen-reader-text"><?php esc_html_e('Apri menu', 'divi-blackstar-child'); ?></span>
        </button>

        <nav class="bs-home-nav" id="bs-home-menu" aria-label="<?php echo esc_attr__('Menu principale Black Star', 'divi-blackstar-child'); ?>" data-bs-home-menu>
            <a href="#servizi">Servizi</a>
            <a href="<?php echo esc_url($quick_links['noleggio']); ?>">Noleggio</a>
            <a href="#eventi-aziendali">Eventi aziendali</a>
            <a href="#gallery">Gallery</a>
            <a href="<?php echo esc_url($quick_links['contatti']); ?>">Contatti</a>
            <a class="bs-home-nav__cta" href="<?php echo esc_url(bs_home_get_field('primary_cta_url', $post_id)); ?>">
                <?php echo esc_html(bs_home_get_field('primary_cta_label', $post_id)); ?>
            </a>
        </nav>
    </div>
</header>

<main id="bs-home-main" class="bs-home-main">
    <section class="bs-home-hero">
        <picture class="bs-home-hero__media" aria-hidden="true">
            <source media="(max-width: 700px)" srcset="<?php echo esc_url($hero_image_mobile); ?>">
            <img src="<?php echo esc_url($hero_image); ?>" alt="" fetchpriority="high">
        </picture>
        <div class="bs-home-hero__overlay"></div>
        <div class="bs-home-shell bs-home-hero__content">
            <div class="bs-home-hero__copy">
                <p class="bs-home-label bs-home-reveal"><?php echo esc_html(bs_home_get_field('hero_label', $post_id)); ?></p>
                <h1 class="bs-home-reveal"><?php echo esc_html(bs_home_get_field('hero_title', $post_id)); ?></h1>
                <p class="bs-home-hero__text bs-home-reveal"><?php echo esc_html(bs_home_get_field('hero_text', $post_id)); ?></p>
                <div class="bs-home-actions bs-home-reveal">
                    <a class="bs-home-button bs-home-button--primary" href="<?php echo esc_url(bs_home_get_field('primary_cta_url', $post_id)); ?>">
                        <?php echo esc_html(bs_home_get_field('primary_cta_label', $post_id)); ?>
                        <span aria-hidden="true">-></span>
                    </a>
                    <a class="bs-home-button bs-home-button--whatsapp ctc_chat" href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener">
                        WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="bs-home-section bs-home-section--after-hero" id="servizi">
        <div class="bs-home-shell">
            <div class="bs-home-service-grid">
                <?php foreach ($services as $index => $service) : ?>
                    <a class="bs-home-service-card bs-home-reveal" href="<?php echo esc_url($service[1] ? $service[1] : bs_home_get_field('primary_cta_url', $post_id)); ?>">
                        <span class="bs-home-service-card__icon bs-home-service-card__icon--<?php echo esc_attr(($index % 6) + 1); ?>" aria-hidden="true"></span>
                        <h2><?php echo esc_html($service[0]); ?></h2>
                        <span class="bs-home-card-arrow" aria-hidden="true">-></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="bs-home-value-grid">
                <?php foreach ($value_cards as $card) : ?>
                    <article class="bs-home-value-card bs-home-reveal">
                        <span class="bs-home-value-card__icon" aria-hidden="true"></span>
                        <div>
                            <h2><?php echo esc_html($card[0]); ?></h2>
                            <p><?php echo esc_html($card[1]); ?></p>
                            <a href="<?php echo esc_url($card[2] ? $card[2] : bs_home_get_field('primary_cta_url', $post_id)); ?>">Scopri di piu <span aria-hidden="true">-></span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bs-home-section bs-home-led" id="led-wall">
        <div class="bs-home-shell">
            <article class="bs-home-led-card bs-home-scan-card bs-home-reveal">
                <div class="bs-home-led-card__content">
                    <p class="bs-home-label"><?php echo esc_html(bs_home_get_field('led_label', $post_id)); ?></p>
                    <h2><?php echo esc_html(bs_home_get_field('led_title', $post_id)); ?></h2>
                    <p><?php echo esc_html(bs_home_get_field('led_text', $post_id)); ?></p>
                    <ul class="bs-home-check-list">
                        <?php foreach ($led_bullets as $bullet) : ?>
                            <li><?php echo esc_html($bullet); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="bs-home-button bs-home-button--primary" href="<?php echo esc_url(bs_home_get_field('led_cta_url', $post_id)); ?>">
                        <?php echo esc_html(bs_home_get_field('led_cta_label', $post_id)); ?>
                        <span aria-hidden="true">-></span>
                    </a>
                </div>
                <div class="bs-home-led-card__media">
                    <img src="<?php echo esc_url(bs_home_get_field('led_image', $post_id)); ?>" alt="LED wall Black Star Service" loading="lazy">
                </div>
            </article>
        </div>
    </section>

    <section class="bs-home-section" id="eventi-aziendali">
        <div class="bs-home-shell bs-home-corporate">
            <div class="bs-home-section__head bs-home-reveal">
                <p class="bs-home-label">Eventi aziendali / Stand e fiere</p>
                <h2>Dall'idea all'esperienza. Ci pensiamo noi.</h2>
                <p>Supportiamo aziende, agenzie e professionisti in ogni fase dell'evento: progettazione, fornitura, allestimento e gestione tecnica.</p>
            </div>
            <div class="bs-home-use-grid">
                <span>Convention e conferenze</span>
                <span>Lanci prodotto e presentazioni</span>
                <span>Feste aziendali e gala dinner</span>
                <span>Stand fieristici ed esposizioni</span>
            </div>
        </div>
    </section>

    <section class="bs-home-section bs-home-process">
        <div class="bs-home-shell">
            <div class="bs-home-section__head bs-home-section__head--center bs-home-reveal">
                <h2><?php echo esc_html(bs_home_get_field('process_title', $post_id)); ?></h2>
            </div>
            <div class="bs-home-process__grid">
                <?php foreach ($process_steps as $index => $step) : ?>
                    <article class="bs-home-step bs-home-reveal">
                        <span class="bs-home-step__number"><?php echo esc_html((string) ($index + 1)); ?></span>
                        <h3><?php echo esc_html($step[0]); ?></h3>
                        <p><?php echo esc_html($step[1]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bs-home-section bs-home-gallery" id="gallery">
        <div class="bs-home-shell">
            <div class="bs-home-section__head bs-home-section__head--row bs-home-reveal">
                <h2><?php echo esc_html(bs_home_get_field('gallery_title', $post_id)); ?></h2>
                <a href="<?php echo esc_url(bs_home_get_field('gallery_url', $post_id)); ?>">Vedi tutta la gallery <span aria-hidden="true">-></span></a>
            </div>
            <div class="bs-home-gallery-grid">
                <?php foreach ($gallery_images as $index => $image) : ?>
                    <article class="bs-home-gallery-card bs-home-scan-card bs-home-reveal">
                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr('Evento Black Star Service ' . ($index + 1)); ?>" loading="lazy">
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="bs-home-final-cta">
        <div class="bs-home-shell bs-home-final-cta__inner bs-home-reveal">
            <div>
                <h2><?php echo esc_html(bs_home_get_field('final_title', $post_id)); ?></h2>
                <p><?php echo esc_html(bs_home_get_field('final_text', $post_id)); ?></p>
            </div>
            <div class="bs-home-actions">
                <a class="bs-home-button bs-home-button--primary" href="<?php echo esc_url(bs_home_get_field('primary_cta_url', $post_id)); ?>">
                    <?php echo esc_html(bs_home_get_field('primary_cta_label', $post_id)); ?>
                    <span aria-hidden="true">-></span>
                </a>
                <a class="bs-home-button bs-home-button--whatsapp ctc_chat" href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener">WhatsApp</a>
            </div>
        </div>
    </section>
</main>

<footer class="bs-home-footer">
    <div class="bs-home-shell bs-home-footer__grid">
        <div class="bs-home-footer__brand">
            <a class="bs-home-logo" href="<?php echo esc_url(home_url('/')); ?>">
                <?php if ($logo_url) : ?>
                    <img src="<?php echo esc_url($logo_url); ?>" alt="Black Star Service" loading="lazy">
                <?php else : ?>
                    <span class="bs-home-logo__fallback">Black Star Service</span>
                <?php endif; ?>
            </a>
            <p>Soluzioni integrate per eventi professionali. Noleggio, vendita e installazione di impianti audio, video, luci e strutture.</p>
            <div class="bs-home-socials">
                <a href="<?php echo esc_url(bs_home_get_field('facebook_url', $post_id)); ?>" target="_blank" rel="noopener">Facebook</a>
                <a href="<?php echo esc_url(bs_home_get_field('instagram_url', $post_id)); ?>" target="_blank" rel="noopener">Instagram</a>
            </div>
        </div>
        <div>
            <h2>Contatti</h2>
            <a href="<?php echo esc_url('tel:' . preg_replace('/\D+/', '', bs_home_get_field('footer_phone', $post_id))); ?>"><?php echo esc_html(bs_home_get_field('footer_phone', $post_id)); ?></a>
            <a href="<?php echo esc_url('mailto:' . bs_home_get_field('footer_email', $post_id)); ?>"><?php echo esc_html(bs_home_get_field('footer_email', $post_id)); ?></a>
            <span><?php echo esc_html(bs_home_get_field('footer_address', $post_id)); ?></span>
            <span>P.IVA <?php echo esc_html(bs_home_get_field('footer_vat', $post_id)); ?></span>
        </div>
        <div>
            <h2>Link rapidi</h2>
            <a href="#servizi">Servizi</a>
            <a href="<?php echo esc_url($quick_links['noleggio']); ?>">Noleggio</a>
            <a href="#eventi-aziendali">Eventi aziendali</a>
            <a href="#gallery">Gallery</a>
            <a href="<?php echo esc_url($quick_links['contatti']); ?>">Contatti</a>
        </div>
        <div>
            <h2>Altri servizi</h2>
            <a href="<?php echo esc_url($quick_links['servizi']); ?>">Supporto tecnico</a>
            <a href="<?php echo esc_url($quick_links['servizi']); ?>">Streaming</a>
            <a href="<?php echo esc_url($quick_links['eventi']); ?>">Stand e fiere</a>
        </div>
    </div>
    <div class="bs-home-shell bs-home-footer__bottom">
        <span>&copy; <?php echo esc_html(date_i18n('Y')); ?> Black Star Service SRL - Tutti i diritti riservati</span>
        <a href="<?php echo esc_url($quick_links['privacy']); ?>">Privacy Policy</a>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
