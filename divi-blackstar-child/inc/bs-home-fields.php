<?php
/**
 * Editable fields for the Blackstar custom homepage template.
 */

if (!defined('ABSPATH')) {
    exit;
}

function bs_home_default_fields() {
    $theme_uri = get_stylesheet_directory_uri();

    return array(
        'logo_url' => 'https://www.blackstarservice.it/wp-content/uploads/2026/05/black-star-service-srl-logo-reverse-rgb.png',
        'hero_image' => $theme_uri . '/assets/img/home/hero-stage.svg',
        'hero_image_mobile' => $theme_uri . '/assets/img/home/hero-mobile.svg',
        'hero_label' => 'Audio, video, luci e LED wall per eventi professionali',
        'hero_title' => 'Audio, video, luci e LED wall per eventi professionali',
        'hero_text' => 'Noleggio, vendita e installazione per fiere, aziende, spettacoli ed eventi su misura.',
        'primary_cta_label' => 'Esplora il catalogo',
        'primary_cta_url' => 'https://blackstarservice.com/',
        'secondary_cta_label' => 'Scegli il tuo noleggio',
        'secondary_cta_url' => 'https://blackstarservice.com/',
        'whatsapp_number' => '393201169791',
        'services' => "Audio|https://blackstarservice.com/\nVideo|https://blackstarservice.com/\nLuci|https://blackstarservice.com/\nLED Wall|https://blackstarservice.com/\nStrutture|https://blackstarservice.com/\nEffetti speciali|https://blackstarservice.com/",
        'value_cards' => "Noleggio attrezzature|Ampio parco macchine delle migliori marche, sempre aggiornato e pronto per ogni esigenza.|https://blackstarservice.com/\nService tecnico eventi|Personale qualificato e soluzioni tecniche su misura per eventi sicuri e impeccabili.|/servizi/\nVendita e installazione|Soluzioni professionali su misura e installazioni chiavi in mano per ogni tipo di progetto.|/contatti/",
        'led_label' => 'In evidenza',
        'led_title' => 'LED wall per eventi e fiere',
        'led_text' => 'Immagini ad alto impatto, massima luminosita, moduli ad alta risoluzione e soluzioni flessibili per interni ed esterni.',
        'led_bullets' => "Pixel pitch da 1.9 a 4.8 mm\nInstallazioni rapide e modulari\nIdeali per palco, fiere e corporate\nContenuti dinamici e personalizzati",
        'led_cta_label' => 'Scopri di piu',
        'led_cta_url' => 'https://blackstarservice.com/',
        'led_image' => $theme_uri . '/assets/img/home/led-wall.svg',
        'process_title' => 'Come lavoriamo',
        'process_steps' => "Ascoltiamo le tue esigenze|Analizziamo gli obiettivi del tuo evento per proporti la soluzione ideale.\nProgettiamo la soluzione|Progettazione tecnica e scelta delle attrezzature piu adatte.\nAllestiamo l'evento|Installazione, configurazione e prove per un risultato impeccabile.\nTi supportiamo sempre|Assistenza tecnica durante l'evento e supporto post evento.",
        'gallery_title' => 'I nostri ultimi eventi',
        'gallery_url' => '/gallery/',
        'gallery_images' => $theme_uri . "/assets/img/home/project-1.svg\n" . $theme_uri . "/assets/img/home/project-2.svg\n" . $theme_uri . "/assets/img/home/project-3.svg\n" . $theme_uri . "/assets/img/home/project-4.svg",
        'final_title' => 'Hai un evento in programma?',
        'final_text' => 'Esplora il catalogo noleggio e scegli le soluzioni piu adatte al tuo evento. Poi ci sentiamo per costruire insieme la configurazione giusta.',
        'footer_address' => 'Via dell\'Industria, 15 - 20090 Assago (MI)',
        'footer_phone' => '+39 320 116 9791',
        'footer_email' => 'info@blackstarservice.it',
        'footer_vat' => '12345678901',
        'instagram_url' => 'https://www.instagram.com/blackstarservice/',
        'facebook_url' => 'https://www.facebook.com/p/Black-Star-Service-SRL-100063782299915/',
    );
}

function bs_home_field_keys() {
    return array_keys(bs_home_default_fields());
}

function bs_home_get_field($key, $post_id = null) {
    $defaults = bs_home_default_fields();
    $post_id = $post_id ? $post_id : get_queried_object_id();
    $value = $post_id ? get_post_meta($post_id, '_bs_home_' . $key, true) : '';

    if ($value === '' && isset($defaults[$key])) {
        return $defaults[$key];
    }

    return $value;
}

function bs_home_parse_lines($value, $columns = 1) {
    $items = array();
    $lines = preg_split('/\r\n|\r|\n/', (string) $value);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '') {
            continue;
        }

        if ($columns === 1) {
            $items[] = $line;
            continue;
        }

        $parts = array_map('trim', explode('|', $line));
        $items[] = array_pad($parts, $columns, '');
    }

    return $items;
}

function bs_home_whatsapp_url($number, $message = '') {
    $clean_number = preg_replace('/\D+/', '', (string) $number);
    $text = $message ? $message : 'Ciao Black Star Service, ho visto una cosa che mi interessa sul sito e vorrei maggiori informazioni.';

    return 'https://wa.me/' . $clean_number . '?text=' . rawurlencode($text);
}

function bs_home_url($url) {
    if (!$url) {
        return '#';
    }

    return esc_url($url);
}

function bs_home_add_meta_box() {
    add_meta_box(
        'bs-home-fields',
        'Blackstar Homepage',
        'bs_home_render_meta_box',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bs_home_add_meta_box');

function bs_home_render_meta_box($post) {
    wp_nonce_field('bs_home_save_fields', 'bs_home_fields_nonce');

    $fields = array(
        'Asset e link principali' => array(
            'logo_url' => 'Logo reverse URL',
            'hero_image' => 'Hero image desktop URL',
            'hero_image_mobile' => 'Hero image mobile URL',
            'primary_cta_label' => 'CTA primaria testo',
            'primary_cta_url' => 'CTA primaria URL',
            'secondary_cta_label' => 'CTA secondaria testo',
            'secondary_cta_url' => 'CTA secondaria URL',
            'whatsapp_number' => 'Numero WhatsApp con prefisso',
        ),
        'Hero' => array(
            'hero_label' => 'Label hero',
            'hero_title' => 'Titolo hero',
            'hero_text' => 'Testo hero',
        ),
        'Servizi e card' => array(
            'services' => 'Servizi: Nome|URL, una riga per voce',
            'value_cards' => 'Card valore: Titolo|Testo|URL, una riga per card',
        ),
        'LED wall' => array(
            'led_label' => 'Label LED',
            'led_title' => 'Titolo LED',
            'led_text' => 'Testo LED',
            'led_bullets' => 'Bullet LED, una riga per voce',
            'led_cta_label' => 'CTA LED testo',
            'led_cta_url' => 'CTA LED URL',
            'led_image' => 'Immagine LED URL',
        ),
        'Processo e gallery' => array(
            'process_title' => 'Titolo processo',
            'process_steps' => 'Step: Titolo|Testo, una riga per step',
            'gallery_title' => 'Titolo gallery',
            'gallery_url' => 'URL gallery',
            'gallery_images' => 'Immagini gallery URL, una riga per immagine',
        ),
        'Footer' => array(
            'final_title' => 'Titolo CTA finale',
            'final_text' => 'Testo CTA finale',
            'footer_address' => 'Indirizzo',
            'footer_phone' => 'Telefono',
            'footer_email' => 'Email',
            'footer_vat' => 'P.IVA',
            'instagram_url' => 'Instagram URL',
            'facebook_url' => 'Facebook URL',
        ),
    );

    echo '<p>Questi campi vengono usati solo dal template "Blackstar Homepage Custom". Lascia vuoto un campo per usare il valore di default.</p>';

    foreach ($fields as $section => $section_fields) {
        echo '<h3 style="margin-top:24px;">' . esc_html($section) . '</h3>';

        foreach ($section_fields as $key => $label) {
            $value = bs_home_get_field($key, $post->ID);
            $is_textarea = in_array($key, array('hero_text', 'services', 'value_cards', 'led_text', 'led_bullets', 'process_steps', 'gallery_images', 'final_text'), true);

            echo '<p style="margin:14px 0;">';
            echo '<label for="bs-home-' . esc_attr($key) . '" style="display:block;font-weight:600;margin-bottom:6px;">' . esc_html($label) . '</label>';

            if ($is_textarea) {
                echo '<textarea id="bs-home-' . esc_attr($key) . '" name="bs_home_fields[' . esc_attr($key) . ']" rows="4" style="width:100%;">' . esc_textarea($value) . '</textarea>';
            } else {
                echo '<input id="bs-home-' . esc_attr($key) . '" type="text" name="bs_home_fields[' . esc_attr($key) . ']" value="' . esc_attr($value) . '" style="width:100%;">';
            }

            echo '</p>';
        }
    }
}

function bs_home_save_meta_box($post_id) {
    if (!isset($_POST['bs_home_fields_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bs_home_fields_nonce'])), 'bs_home_save_fields')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $posted = isset($_POST['bs_home_fields']) && is_array($_POST['bs_home_fields']) ? wp_unslash($_POST['bs_home_fields']) : array();

    foreach (bs_home_field_keys() as $key) {
        if (!isset($posted[$key])) {
            continue;
        }

        $value = sanitize_textarea_field($posted[$key]);
        update_post_meta($post_id, '_bs_home_' . $key, $value);
    }
}
add_action('save_post_page', 'bs_home_save_meta_box');
