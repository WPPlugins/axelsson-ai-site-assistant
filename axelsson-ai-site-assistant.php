<?php
/**
 * Plugin Name: AxG AI Site Assistant
 * Description: The elegant, floating AI Chatbot bubble for your website, securely connected to Axelsson Graphics AI service. [axgai_chat]
 * Version: 6.8.16
 * Author: Axelsson Graphics
 * Author URI: https://axelsson.graphics
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// --- Step 0: Zero-Config Auto-Connect on Activation ---
register_activation_hook( __FILE__, 'axgai_activate_plugin' );

function axgai_activate_plugin() {
    axgai_try_auto_connect( false );
}

function axgai_try_auto_connect( $force = false ) {
    $existing_agent = get_option( 'axgai_agent_id', '' );
    if ( ! empty( $existing_agent ) && ! $force ) {
        return true;
    }

    $site_url    = get_site_url();
    $site_name   = get_bloginfo( 'name' );
    $admin_email = get_option( 'admin_email', '' );
    $locale      = function_exists( 'get_locale' ) ? get_locale() : 'sv_SE';

    $response = wp_remote_post( 'https://api.axelsson.graphics/v1/gateway?action=auto_connect_wp&platform=wordpress', array(
        'method'    => 'POST',
        'headers'   => array( 'Content-Type' => 'application/json' ),
        'body'      => wp_json_encode( array(
            'action'      => 'auto_connect_wp',
            'platform'    => 'wordpress',
            'site_url'    => $site_url,
            'site_name'   => $site_name,
            'admin_email' => $admin_email,
            'language'    => substr( strtolower( $locale ), 0, 2 ),
        ) ),
        'timeout'   => 25,
        'sslverify' => true,
    ) );

    if ( is_wp_error( $response ) ) {
        return false;
    }

    $data = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( is_array( $data ) && ! empty( $data['ok'] ) && ! empty( $data['agent_id'] ) ) {
        update_option( 'axgai_agent_id', sanitize_text_field( $data['agent_id'] ) );
        if ( ! empty( $data['slug'] ) ) {
            update_option( 'axgai_slug', sanitize_text_field( $data['slug'] ) );
        }
        if ( ! empty( $data['color_theme'] ) && ( $force || ! get_option( 'axgai_color_theme' ) ) ) {
            $clean_hex = sanitize_hex_color( $data['color_theme'] );
            if ( $clean_hex ) {
                update_option( 'axgai_color_theme', $clean_hex );
            }
        }
        if ( ! empty( $data['chat_title'] ) && ( $force || ! get_option( 'axgai_chat_title' ) ) ) {
            update_option( 'axgai_chat_title', sanitize_text_field( $data['chat_title'] ) );
        }
        if ( ! empty( $data['language'] ) && ! get_option( 'axgai_language' ) ) {
            update_option( 'axgai_language', sanitize_text_field( $data['language'] ) );
        }
        if ( ! empty( $data['contact_email'] ) && ! get_option( 'axgai_contact_email' ) ) {
            update_option( 'axgai_contact_email', sanitize_email( $data['contact_email'] ) );
        }
        if ( ! empty( $data['store_secret'] ) ) {
            update_option( 'axgai_store_secret', sanitize_text_field( $data['store_secret'] ) );
        }
        return true;
    }
    return false;
}

// --- Step 1: Register Settings & Admin Menu ---
add_action( 'admin_menu', 'axgai_add_admin_menu' );
add_action( 'admin_init', 'axgai_settings_init' );
add_action( 'admin_enqueue_scripts', 'axgai_admin_enqueue_scripts' );

function axgai_admin_enqueue_scripts( $hook ) {
    if ( $hook !== 'settings_page_axelsson-ai-site-assistant' ) {
        return;
    }
    wp_enqueue_media();
}

function axgai_add_admin_menu() {
    add_options_page(
        'AxG AI Settings',
        'AxG AI', // Sleek, modern branded menu title under Settings Sidebar!
        'manage_options',
        'axelsson-ai-site-assistant',
        'axgai_options_page'
    );
}

function axgai_settings_init() {
    // WordPress.org Security: Strictly require distinct, >=4 char sanitization prefixes on all settings!
    register_setting( 'axgai_settings_group', 'axgai_agent_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_language', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_chat_title', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_color_theme', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
    register_setting( 'axgai_settings_group', 'axgai_slug', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_contact_email', array( 'sanitize_callback' => 'sanitize_email' ) ); // Added dynamic custom contact email!
    register_setting( 'axgai_settings_group', 'axgai_avatar_url', array( 'sanitize_callback' => 'esc_url_raw' ) ); // Customizable chatbot avatar!
    register_setting( 'axgai_settings_group', 'axgai_header_image_url', array( 'sanitize_callback' => 'esc_url_raw' ) ); // Customizable chatbot header background!
    register_setting( 'axgai_settings_group', 'axgai_trigger_inactivity', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_trigger_scroll', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_trigger_exit', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_trigger_cart_nudge', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_quick_question_1', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_quick_question_2', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_quick_question_3', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_contact_info', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_opening_hours', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_persona', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_header_font_family', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_header_font_size', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_chat_font_size', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_header_icon_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
    register_setting( 'axgai_settings_group', 'axgai_enable_quick_replies', array( 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_enable_eye_tracking', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_widget_position', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_widget_button_shape', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_widget_button_text', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_widget_button_size', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_widget_button_effect', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_chat_theme', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_chat_width', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_chat_radius', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_chat_bg_style', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_chat_entrance_animation', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    register_setting( 'axgai_settings_group', 'axgai_store_secret', array( 'sanitize_callback' => 'sanitize_text_field' ) );
}

function axgai_options_page() {
    // International Standard: Default the plugin language selection to English ('en')
    $language = get_option('axgai_language', 'en');
    
    // Default English Onboarding Link and Text (Since English is now the default!)
    $onboarding_url = "https://axelsson.graphics/en/onboarding";
    $onboarding_title = "Don't have an Agent ID or Client Slug yet? 🤔";
    $onboarding_desc = "No problem! You can generate a completely customized, personal AI assistant for your website in under 10 seconds on our website. Your unique Agent ID and Client Slug will be delivered instantly to your email!";
    $onboarding_btn = "Create your FREE AI Chatbot here (10 sec)";
    $page_title = "AxG AI Settings";
    $desc_intro = "Configure your personal AI assistant by filling in the details below. You will receive your Agent ID and Client Slug via email upon chatbot creation.";
    $agent_id_desc = "Your unique Agent ID."; 
    $slug_desc = "Your customized client slug to retrieve your website text directly.";
    $lang_desc = "The primary language your chatbot speaks and understands.";
    $title_desc = "The header title shown at the top of the open chat window.";
    $avatar_lbl = "Avatar Icon URL";
    $avatar_desc = "Optional URL for a custom transparent chatbot avatar icon (recommended size 40x40px PNG or SVG).";
    $header_image_lbl = "Header Background Image URL";
    $header_image_desc = "Optional URL for a custom background image in the chat window header (recommended banner/pattern size e.g. 370x60px).";
    $choose_image_btn = "Choose Image";
    $color_desc = "The color of your floating chat bubble, send button, and user messages.";
    $email_desc = "The email address your chatbot will ask visitors to contact if it does not know the answer to a question.";
    
    // Common Questions, Contact Info, Opening Hours Variables (English)
    $quick_questions_lbl = "Common Questions (Top Buttons)";
    $quick_questions_desc = "Configure up to three common questions. They will appear as quick-click buttons at the top of the chat logs to guide your visitors.";
    $quick_q_placeholder1 = "e.g., What are your shipping times?";
    $quick_q_placeholder2 = "e.g., Do you offer a warranty?";
    $quick_q_placeholder3 = "e.g., How can I track my order?";
    
    $contact_info_lbl = "Contact Information";
    $contact_info_desc = "Add contact details (phone number, address, etc.). This will be fed directly to the AI and shown if visitors ask for contact info.";
    $contact_info_placeholder = "e.g., Phone: +46 8 123 45 67\nAddress: Sveavägen 12, Stockholm";
    
    $opening_hours_lbl = "Opening Hours";
    $opening_hours_desc = "Enter your shop's opening hours. The AI will use this to answer questions about when you are open.";
    $opening_hours_placeholder = "e.g., Weekdays: 10:00 - 18:00\nSaturdays: 11:00 - 15:00\nSundays: Closed";
    
    $triggers_title = "Proactive Sales Triggers";
    $trigger_inactivity_lbl = "Inactivity Trigger (45s) - Opens the chat after 45 seconds of idle time.";
    $trigger_scroll_lbl = "Deep Scroll Trigger (>75%) - Opens the chat when the user scrolls past 75% of the page.";
    $trigger_exit_lbl = "Exit Intent Trigger - Opens the chat with a 10% discount offer when the user is about to leave.";
    $triggers_desc = "Enable or disable individual sales-driving triggers. All triggers are deactivated by default.";
    
    // Pricing Translation Variables
    $pricing_title = "Upgrade to Premium & Go Unlimited! 🚀💸";
    $pricing_desc = "Your 30-day free test period is active with a limit of 50 requests/day. Upgrade to one of our premium packages below to unlock unlimited messages, custom styling, advanced training, and 24/7 dedicated support!";
    
    $bronze_title = "Bronze (Basic)";
    $bronze_btn = "Upgrade to Bronze";
    $bronze_link = "https://checkout.axelsson.graphics/28EaF0fir3cGaDIfhWfMA03"; // Your actual, live Stripe Bronze link!
    
    $silver_title = "Silver (Professional) ⭐";
    $silver_btn = "Upgrade to Silver";
    $silver_link = "https://checkout.axelsson.graphics/5kQ9AW0nx3cGeTY8TyfMA04"; // Your actual, live Stripe Silver link!
    
    $gold_title = "Gold (Enterprise)";
    $gold_btn = "Upgrade to Gold";
    $gold_link = "https://checkout.axelsson.graphics/8x2eVg7PZ14yeTYedSfMA05"; // Your exact, live Stripe Gold link!

    if ( $language === 'sv' ) {
        $onboarding_url = "https://axelsson.graphics/onboarding";
        $onboarding_title = "Har du inget Agent ID eller Client Slug än? 🤔";
        $onboarding_desc = "Inga problem! Du kan skapa en helt anpassad, personlig AI-assistent för din hemsida på under 10 sekunder på vår hemsida. Du får ditt Agent ID och din Client Slug skickat direkt till din e-post!";
        $onboarding_btn = "Skapa din GRATIS AI-chattbot här (10 sek)";
        $page_title = "AxG AI Inställningar";
        $desc_intro = "Konfigurera din personliga AI-assistent genom att fylla i uppgifterna nedan. Du får ditt Agent ID och ditt Slug-namn skickat till din e-post när du skapar din bot.";
        $agent_id_desc = "Ditt unika Agent-ID."; 
        $slug_desc = "Ditt anpassade slug-namn för att hämta din hemsides-text direkt.";
        $lang_desc = "Språket som din chattbot pratar och förstår.";
        $title_desc = "Rubriken som visas längst upp i det öppna chattfönstret.";
        $avatar_lbl = "Avatar-bild URL";
        $avatar_desc = "Valfri URL för en anpassad transparent profilbild för chattboten (rekommenderad storlek 40x40px PNG eller SVG).";
        $header_image_lbl = "Header-bakgrundsbild URL";
        $header_image_desc = "Valfri URL för en anpassad bakgrundsbild i chatfönstrets header (rekommenderas t.ex. en logotyp eller en snygg mönsterbild, t.ex. 370x60px).";
        $choose_image_btn = "Välj bild";
        $color_desc = "Färgen på din flytande chattbubbla, skicka-knappen samt användarens meddelanden.";
        $email_desc = "Den e-postadress som boten ber besökaren kontakta om den inte har svar på en fråga.";
        
        // Common Questions, Contact Info, Opening Hours Variables (Swedish)
        $quick_questions_lbl = "Vanliga frågor (Snabbknappar)";
        $quick_questions_desc = "Fyll i upp till tre vanliga frågor. De kommer att visas som klickbara snabbknappar längst upp i chatten för att hjälpa dina besökare.";
        $quick_q_placeholder1 = "t.ex. Vad har ni för leveranstider?";
        $quick_q_placeholder2 = "t.ex. Erbjuder ni garanti?";
        $quick_q_placeholder3 = "t.ex. Hur spårar jag min order?";
        
        $contact_info_lbl = "Kontaktuppgifter";
        $contact_info_desc = "Ange dina kontaktuppgifter (telefonnummer, adress, osv.). Dessa matas direkt till AI-modellen och visas när kunder frågar efter kontaktuppgifter.";
        $contact_info_placeholder = "t.ex. Tel: 08-123 45 67\nAdress: Sveavägen 12, Stockholm";
        
        $opening_hours_lbl = "Öppettider";
        $opening_hours_desc = "Ange dina öppettider. AI-modellen använder detta för att svara på frågor om när butiken har öppet.";
        $opening_hours_placeholder = "t.ex. Vardagar: 10:00 - 18:00\nLördagar: 11:00 - 15:00\nSöndagar: Stängt";
        
        $triggers_title = "Proaktiva Sälj-triggers";
        $trigger_inactivity_lbl = "Inaktivitetstrigger (45s) - Öppnar chatten automatiskt efter 45 sekunders inaktivitet.";
        $trigger_scroll_lbl = "Djupt scrollande (>75%) - Öppnar chatten automatiskt när kunden har läst förbi 75% av sidan.";
        $trigger_exit_lbl = "Avsikt att lämna (Exit-Intent) - Räddar kunden med ett 10% rabatt-erbjudande när de försöker lämna sidan.";
        $triggers_desc = "Aktivera eller inaktivera individuella sälj-triggers. Avstängda som standard.";

        $pricing_title = "Uppgradera till Premium & ta bort alla begränsningar! 🚀💸";
        $pricing_desc = "Din 30-dagars testperiod är aktiv med en gräns på 50 förfrågningar/dygn. Välj ett av våra premium-paket nedan för att låsa upp obegränsade meddelanden, skräddarsydd PDF-träning och dedikerad personlig support!";
        $bronze_title = "Brons (Bas)";
        $bronze_btn = "Uppgradera till Brons";
        $silver_title = "Silver (Proffs) ⭐";
        $silver_btn = "Uppgradera till Silver";
        $gold_title = "Guld (Företag)";
        $gold_btn = "Uppgradera till Guld";
    } elseif ( $language === 'de' ) {
        $onboarding_url = "https://axelsson.graphics/de/onboarding";
        $onboarding_title = "Sie haben noch keine Agent-ID oder Client-Slug? 🤔";
        $onboarding_desc = "Kein Problem! Sie können in weniger als 10 Sekunden einen vollständig personalisierten KI-Assistenten für Ihre Website erstellen. Ihre eindeutige Agent-ID und Ihr Client-Slug werden sofort per E-Mail gesendet!";
        $onboarding_btn = "Erstellen Sie hier Ihren KOSTENLOSEN KI-Chatbot (10 Sek.)";
        $page_title = "AxG AI Einstellungen";
        $desc_intro = "Konfigurieren Sie Ihren persönlichen KI-Assistenten, indem Sie die folgenden Details ausfüllen. Sie erhalten Ihre Agent-ID und Ihren Client-Slug nach der Erstellung per E-Mail.";
        $agent_id_desc = "Ihre eindeutige Agent-ID."; 
        $slug_desc = "Ihr benutzerdefinierter Client-Slug, um Ihren Website-Text direkt abzurufen.";
        $lang_desc = "Die Primärsprache, die Ihr Chatbot spricht und versteht.";
        $title_desc = "Der Header-Titel, der oben im geöffneten Chat-Fenster angezeigt wird.";
        $avatar_lbl = "Avatar-Bild URL";
        $avatar_desc = "Optionale URL für ein benutzerdefiniertes transparentes Chatbot-Avatar-Symbol (empfohlene Größe 40x40px PNG oder SVG).";
        $header_image_lbl = "Header-Hintergrundbild URL";
        $header_image_desc = "Optionale URL für ein benutzerdefiniertes Hintergrundbild in der Header-Zeile des Chat-Fensters (empfohlene Größe z.B. 370x60px Banner oder Muster).";
        $choose_image_btn = "Bild auswählen";
        $color_desc = "Die Farbe Ihrer schwebenden Chatblase, der Senden-Schaltfläche und der Benutzernachrichten.";
        $email_desc = "Die E-Mail-Adresse, die Ihr Chatbot Besucher bitten wird zu kontaktieren, wenn er die Antwort auf eine Frage weiß.";
        
        // Common Questions, Contact Info, Opening Hours Variables (German)
        $quick_questions_lbl = "Häufige Fragen (Schnellschaltflächen)";
        $quick_questions_desc = "Geben Sie bis zu drei häufige Fragen ein. Diese werden als klickbare Schaltflächen oben im Chat angezeigt, um Besucher zu leiten.";
        $quick_q_placeholder1 = "z.B. Wie hoch sind die Lieferzeiten?";
        $quick_q_placeholder2 = "z.B. Bieten Sie eine Garantie an?";
        $quick_q_placeholder3 = "z.B. Wie kann ich meine Bestellung verfolgen?";
        
        $contact_info_lbl = "Kontaktinformationen";
        $contact_info_desc = "Fügen Sie Kontaktdetails hinzu (Telefonnummer, Adresse usw.). Diese werden direkt an das KI-Modell übermittelt.";
        $contact_info_placeholder = "z.B. Tel: +49 30 123456\nAdresse: Friedrichstraße 10, Berlin";
        
        $opening_hours_lbl = "Öffnungszeiten";
        $opening_hours_desc = "Geben Sie die Öffnungszeiten Ihres Shops ein. Die KI verwendet diese, um Fragen zur Öffnung zu beantworten.";
        $opening_hours_placeholder = "z.B. Werktags: 10:00 - 18:00 Uhr\nSamstags: 11:00 - 15:00 Uhr\nSonntags: Geschlossen";
        
        $triggers_title = "Proaktive Verkaufs-Trigger";
        $trigger_inactivity_lbl = "Inaktivitäts-Trigger (45s) - Öffnet den Chat nach 45 Sekunden Inaktivität des Besuchers.";
        $trigger_scroll_lbl = "Deep Scroll Trigger (>75%) - Öffnet den Chat, wenn der Besucher mehr als 75% der Seite scrollt.";
        $trigger_exit_lbl = "Exit-Intent Trigger - Öffnet den Chat mit einem 10% Rabattangebot, wenn der Besucher die Seite verlässt.";
        $triggers_desc = "Aktivieren oder deaktivieren Sie einzelne Verkaufs-Trigger. Standardmäßig deaktiviert.";

        $pricing_title = "Upgrade auf Premium & Unbegrenzt nutzen! 🚀💸";
        $pricing_desc = "Ihr kostenloser 30-Tage-Testzeitraum ist aktiv (Limit: 50 Anfragen/Tag). Wählen Sie eines unserer Premium-Pakete, um unbegrenzte Nachrichten, PDF-Training und Support freizuschalten!";
        $bronze_title = "Bronze (Basis)";
        $bronze_btn = "Auf Bronze upgraden";
        $silver_title = "Silber (Profi) ⭐";
        $silver_btn = "Auf Silber upgraden";
        $gold_title = "Gold (Unternehmen)";
        $gold_btn = "Auf Gold upgraden";
    }

    // --- Enterprise Standard: Dynamic Stripe Tracking Parameters ---
    // We automatically append the unique Client Slug as 'client_reference_id' 
    // and pre-fill their custom admin email to make tracking 100% automated inside your Stripe Dashboard!
    $client_slug = get_option('axgai_slug', '');
    $client_email = get_option('axgai_contact_email', get_option('admin_email', ''));

    // Handle 1-Click or Automatic Zero-Config Auto-Connect
    $axgai_auto_notice = '';
    if ( isset( $_GET['axgai_auto_connect'] ) && check_admin_referer( 'axgai_auto_connect_nonce' ) ) {
        if ( axgai_try_auto_connect( true ) ) {
            $client_slug = get_option( 'axgai_slug', '' );
            $axgai_auto_notice = $language === 'sv'
                ? '✅ Zero-Config Auto-Connect slutförd! Ditt Agent ID, Slug och Färgtema har hämtats automatiskt och chatten är nu 100 % aktiv.'
                : '✅ Zero-Config Auto-Connect completed! Your Agent ID, Slug, and Color Theme were automatically configured and the chat is now 100% live.';
        }
    } elseif ( empty( get_option( 'axgai_agent_id', '' ) ) ) {
        if ( axgai_try_auto_connect( false ) ) {
            $client_slug = get_option( 'axgai_slug', '' );
            $axgai_auto_notice = $language === 'sv'
                ? '✨ Din hemsida har kopplats automatiskt (Zero-Config)! Ditt Agent ID och Slug har hämtats för din domän.'
                : '✨ Your website was connected automatically (Zero-Config)! Your Agent ID and Slug were fetched for your domain.';
        }
    }

    // Conditionally build tracking arguments to prevent Stripe payment link crashes on empty values!
    $stripe_args = array();
    if ( ! empty( $client_slug ) ) {
        $stripe_args['client_reference_id'] = $client_slug;
    }
    if ( ! empty( $client_email ) ) {
        $stripe_args['prefilled_email'] = $client_email;
    }

    $bronze_tracking_url = ! empty( $stripe_args ) ? add_query_arg( $stripe_args, $bronze_link ) : $bronze_link;
    $silver_tracking_url = ! empty( $stripe_args ) ? add_query_arg( $stripe_args, $silver_link ) : $silver_link;
    $gold_tracking_url   = ! empty( $stripe_args ) ? add_query_arg( $stripe_args, $gold_link ) : $gold_link;
    ?>
    <div class="wrap" style="max-width: 1200px;">
        <h2><?php echo esc_html( $page_title ); ?></h2>

        <?php if ( ! empty( $axgai_auto_notice ) ) : ?>
            <div class="notice notice-success is-dismissible" style="margin: 15px 0; padding: 12px 15px; border-left-color: #10b981; background: #ecfdf5; border-radius: 6px;">
                <p style="margin: 0; font-weight: bold; color: #065f46;"><?php echo esc_html( $axgai_auto_notice ); ?></p>
            </div>
        <?php endif; ?>
        
        <!-- Highly visible lead-generation & onboarding notice box (Fully localized!) -->
        <div class="notice notice-info" style="margin: 20px 0; padding: 15px; border-left-color: #007bff; background-color: #fbfdff; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="flex: 1; min-width: 280px;">
                <p style="font-size: 14px; margin: 0 0 8px 0; font-weight: bold; color: #007bff;"><?php echo esc_html( $onboarding_title ); ?></p>
                <p style="font-size: 13px; margin: 0; line-height: 1.5; color: #555555;"><?php echo esc_html( $onboarding_desc ); ?></p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'axgai_auto_connect', '1' ), 'axgai_auto_connect_nonce' ) ); ?>" class="button button-primary" style="background-color: #10b981; border-color: #10b981; font-weight: bold; text-shadow: none;">
                    ⚡ <?php echo $language === 'sv' ? 'Auto-Koppla Hemsida (1 klick)' : 'Auto-Connect Site (1-Click)'; ?>
                </a>
                <a href="<?php echo esc_url( 'https://api.axelsson.graphics/v1/gateway?action=sso_token&redirect=1&agent_id=' . urlencode( get_option('axgai_agent_id', '') ) . '&site_url=' . urlencode( get_site_url() ) . '&email=' . urlencode( get_option('admin_email', '') ) . '&store_secret=' . urlencode( get_option('axgai_store_secret', '') ) ); ?>" target="_blank" class="button button-primary" style="background-color: #3b82f6; border-color: #2563eb; font-weight: bold; text-shadow: none;">
                    ↗ <?php echo $language === 'sv' ? 'Öppna AxG Flow Live-Inkorg' : 'Open AxG Flow Live Inbox'; ?>
                </a>
                <a href="<?php echo esc_url( $onboarding_url ); ?>" target="_blank" class="button button-secondary" style="font-weight: bold;">
                    <?php echo esc_html( $onboarding_btn ); ?>
                </a>
            </div>
        </div>
        
        <div style="margin-top: 20px;">
            
            <!-- Top Section: Config Form (Full Width for a clean layout) -->
            <div style="background-color: #ffffff; border: 1px solid #eaeaea; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); margin-bottom: 30px;">
                <p style="font-weight: bold; font-size: 16px; margin-top: 0; border-bottom: 2px solid #eaeaea; padding-bottom: 10px; color: #333;">Configuration</p>
                <p style="font-size: 13px; color: #666;"><?php echo esc_html( $desc_intro ); ?></p>
                
                <form method="post" action="options.php">
                    <?php settings_fields( 'axgai_settings_group' ); ?>
                    <?php do_settings_sections( 'axgai_settings_group' ); ?>
                    
                    <table class="form-table">
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">Agent ID</th>
                            <td>
                                <input type="text" name="axgai_agent_id" value="<?php echo esc_attr( get_option('axgai_agent_id') ); ?>" class="regular-text" style="width: 100%; max-width: 450px;" placeholder="e.g. ac7bb8e6-322a-49ce-a103-af8b1a034939" />
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $agent_id_desc ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">Client Slug</th>
                            <td>
                                <input type="text" name="axgai_slug" value="<?php echo esc_attr( get_option('axgai_slug') ); ?>" class="regular-text" style="width: 100%; max-width: 450px;" placeholder="e.g. domainname" />
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $slug_desc ); ?></p>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">AI Persona & System Prompt</th>
                            <td>
                                <textarea name="axgai_persona" id="axgai_persona" rows="3" class="large-text" style="width: 100%; max-width: 450px;" placeholder="Describe your chatbot's role and instructions..."><?php echo esc_textarea( get_option('axgai_persona', 'You are an engaging, friendly, and professional AI sales representative and customer support specialist for our website.') ); ?></textarea>
                                <p class="description" style="font-size: 11px;">Configure custom instructions to guide how Gemini 2.5 Flash answers questions for your site.</p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">Contact Email</th>
                            <td>
                                <input type="email" name="axgai_contact_email" value="<?php echo esc_attr( get_option('axgai_contact_email', get_option('admin_email', 'hej@axelsson.graphics')) ); ?>" class="regular-text" style="width: 100%; max-width: 450px;" />
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $email_desc ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;"><?php echo esc_html( $quick_questions_lbl ); ?></th>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 8px; max-width: 450px;">
                                    <input type="text" name="axgai_quick_question_1" value="<?php echo esc_attr( get_option('axgai_quick_question_1', '') ); ?>" placeholder="<?php echo esc_attr( $quick_q_placeholder1 ); ?>" style="width: 100%;" />
                                    <input type="text" name="axgai_quick_question_2" value="<?php echo esc_attr( get_option('axgai_quick_question_2', '') ); ?>" placeholder="<?php echo esc_attr( $quick_q_placeholder2 ); ?>" style="width: 100%;" />
                                    <input type="text" name="axgai_quick_question_3" value="<?php echo esc_attr( get_option('axgai_quick_question_3', '') ); ?>" placeholder="<?php echo esc_attr( $quick_q_placeholder3 ); ?>" style="width: 100%;" />
                                </div>
                                <p class="description" style="font-size: 11px; margin-top: 5px;"><?php echo esc_html( $quick_questions_desc ); ?></p>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;"><?php echo esc_html( $contact_info_lbl ); ?></th>
                            <td>
                                <textarea name="axgai_contact_info" rows="3" style="width: 100%; max-width: 450px; font-family: monospace;" placeholder="<?php echo esc_attr( $contact_info_placeholder ); ?>"><?php echo esc_textarea( get_option('axgai_contact_info', '') ); ?></textarea>
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $contact_info_desc ); ?></p>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;"><?php echo esc_html( $opening_hours_lbl ); ?></th>
                            <td>
                                <textarea name="axgai_opening_hours" rows="3" style="width: 100%; max-width: 450px; font-family: monospace;" placeholder="<?php echo esc_attr( $opening_hours_placeholder ); ?>"><?php echo esc_textarea( get_option('axgai_opening_hours', '') ); ?></textarea>
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $opening_hours_desc ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">Language</th>
                            <td>
                                <select name="axgai_language" style="width: 100%; max-width: 150px;">
                                    <option value="en" <?php selected( get_option('axgai_language', 'en'), 'en' ); ?>>English (en)</option>
                                    <option value="sv" <?php selected( get_option('axgai_language', 'en'), 'sv' ); ?>>Svenska (sv)</option>
                                    <option value="de" <?php selected( get_option('axgai_language', 'en'), 'de' ); ?>>Deutsch (de)</option>
                                </select>
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $lang_desc ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">Chat Title</th>
                            <td>
                                <input type="text" name="axgai_chat_title" value="<?php echo esc_attr( get_option('axgai_chat_title', 'AI Assistant') ); ?>" class="regular-text" style="width: 100%; max-width: 450px;" />
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $title_desc ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;"><?php echo esc_html( $avatar_lbl ); ?></th>
                            <td>
                                <div style="display: flex; gap: 8px; align-items: center; max-width: 580px; margin-bottom: 5px;">
                                    <input type="text" name="axgai_avatar_url" id="axgai_avatar_url" value="<?php echo esc_url( get_option('axgai_avatar_url') ); ?>" class="regular-text" style="flex: 1;" placeholder="e.g. https://domain.com/avatar.png" />
                                    <button type="button" class="button axgai-media-upload-button" data-target="axgai_avatar_url" style="white-space: nowrap;"><?php echo esc_html( $choose_image_btn ); ?></button>
                                </div>
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $avatar_desc ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;"><?php echo esc_html( $header_image_lbl ); ?></th>
                            <td>
                                <div style="display: flex; gap: 8px; align-items: center; max-width: 580px; margin-bottom: 5px;">
                                    <input type="text" name="axgai_header_image_url" id="axgai_header_image_url" value="<?php echo esc_url( get_option('axgai_header_image_url') ); ?>" class="regular-text" style="flex: 1;" placeholder="e.g. https://domain.com/header-bg.png" />
                                    <button type="button" class="button axgai-media-upload-button" data-target="axgai_header_image_url" style="white-space: nowrap;"><?php echo esc_html( $choose_image_btn ); ?></button>
                                </div>
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $header_image_desc ); ?></p>
                            </td>
                        </tr>
                        
                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">Color Theme</th>
                            <td>
                                <input type="color" name="axgai_color_theme" value="<?php echo esc_attr( get_option('axgai_color_theme', '#007bff') ); ?>" />
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $color_desc ); ?></p>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">Button &amp; Window Style</th>
                            <td>
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; max-width: 580px;">
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Button Shape</label>
                                        <select name="axgai_widget_button_shape" style="width:100%;">
                                            <option value="shape-circle" <?php selected( get_option('axgai_widget_button_shape', 'shape-circle'), 'shape-circle' ); ?>>Circle (Standard)</option>
                                            <option value="shape-rounded" <?php selected( get_option('axgai_widget_button_shape', 'shape-circle'), 'shape-rounded' ); ?>>Soft Rounded</option>
                                            <option value="shape-square" <?php selected( get_option('axgai_widget_button_shape', 'shape-circle'), 'shape-square' ); ?>>Square</option>
                                            <option value="shape-pill" <?php selected( get_option('axgai_widget_button_shape', 'shape-circle'), 'shape-pill' ); ?>>Pill (With Text)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Button Text (Pill)</label>
                                        <input type="text" name="axgai_widget_button_text" value="<?php echo esc_attr( get_option('axgai_widget_button_text', 'Chat with us') ); ?>" style="width:100%;" />
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Button Size</label>
                                        <select name="axgai_widget_button_size" style="width:100%;">
                                            <option value="50px" <?php selected( get_option('axgai_widget_button_size', '60px'), '50px' ); ?>>Compact (50px)</option>
                                            <option value="60px" <?php selected( get_option('axgai_widget_button_size', '60px'), '60px' ); ?>>Standard (60px)</option>
                                            <option value="70px" <?php selected( get_option('axgai_widget_button_size', '60px'), '70px' ); ?>>Large (70px)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Button Effect</label>
                                        <select name="axgai_widget_button_effect" style="width:100%;">
                                            <option value="effect-none" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-none' ); ?>>None (Solid)</option>
                                            <option value="effect-radar" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-radar' ); ?>>📡 Radar Pulse</option>
                                            <option value="effect-pulse" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-pulse' ); ?>>💓 Heartbeat</option>
                                            <option value="effect-wiggle" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-wiggle' ); ?>>🔔 Wiggle Bell</option>
                                            <option value="effect-spinner" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-spinner' ); ?>>🌈 RGB Halo</option>
                                            <option value="effect-shine" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-shine' ); ?>>✨ Mirror Shine</option>
                                            <option value="effect-glass" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-glass' ); ?>>🪟 Frosted Glass</option>
                                            <option value="effect-neon" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-neon' ); ?>>💡 Neon Glow</option>
                                            <option value="effect-hologram" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-hologram' ); ?>>🦄 Hologram</option>
                                            <option value="effect-sparkles" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-sparkles' ); ?>>⭐ AI Sparkles</option>
                                            <option value="effect-3d" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-3d' ); ?>>🕹️ 3D Push</option>
                                            <option value="effect-morph" <?php selected( get_option('axgai_widget_button_effect', 'effect-none'), 'effect-morph' ); ?>>💧 Liquid Blob</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Window Theme</label>
                                        <select name="axgai_chat_theme" style="width:100%;">
                                            <option value="light" <?php selected( get_option('axgai_chat_theme', 'light'), 'light' ); ?>>☀️ Light Theme</option>
                                            <option value="dark" <?php selected( get_option('axgai_chat_theme', 'light'), 'dark' ); ?>>🌙 Dark Theme</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Window Width</label>
                                        <select name="axgai_chat_width" style="width:100%;">
                                            <option value="340px" <?php selected( get_option('axgai_chat_width', '390px'), '340px' ); ?>>Compact (340px)</option>
                                            <option value="390px" <?php selected( get_option('axgai_chat_width', '390px'), '390px' ); ?>>Standard (390px)</option>
                                            <option value="440px" <?php selected( get_option('axgai_chat_width', '390px'), '440px' ); ?>>Wide (440px)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Window Frame &amp; Radius</label>
                                        <select name="axgai_chat_radius" style="width:100%;">
                                            <option value="rounded" <?php selected( get_option('axgai_chat_radius', 'rounded'), 'rounded' ); ?>>Rounded (16px)</option>
                                            <option value="extra-rounded" <?php selected( get_option('axgai_chat_radius', 'rounded'), 'extra-rounded' ); ?>>Extra Rounded (26px)</option>
                                            <option value="square" <?php selected( get_option('axgai_chat_radius', 'rounded'), 'square' ); ?>>Square (4px)</option>
                                            <option value="glass" <?php selected( get_option('axgai_chat_radius', 'rounded'), 'glass' ); ?>>🪟 Frosted Glass</option>
                                            <option value="aurora" <?php selected( get_option('axgai_chat_radius', 'rounded'), 'aurora' ); ?>>🌌 Aurora Glow</option>
                                            <option value="cyber" <?php selected( get_option('axgai_chat_radius', 'rounded'), 'cyber' ); ?>>⚡ Cyber Blue</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Header Gradient</label>
                                        <select name="axgai_chat_bg_style" style="width:100%;">
                                            <option value="solid" <?php selected( get_option('axgai_chat_bg_style', 'solid'), 'solid' ); ?>>Solid Theme Color</option>
                                            <option value="sunset" <?php selected( get_option('axgai_chat_bg_style', 'solid'), 'sunset' ); ?>>🌅 Sunset Gradient</option>
                                            <option value="ocean" <?php selected( get_option('axgai_chat_bg_style', 'solid'), 'ocean' ); ?>>🌊 Ocean Gradient</option>
                                            <option value="neon" <?php selected( get_option('axgai_chat_bg_style', 'solid'), 'neon' ); ?>>🔮 Neon Violet</option>
                                            <option value="aurora" <?php selected( get_option('axgai_chat_bg_style', 'solid'), 'aurora' ); ?>>🌲 Aurora Emerald</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:11px;font-weight:600;color:#475569;margin-bottom:3px;">Opening Animation</label>
                                        <select name="axgai_chat_entrance_animation" style="width:100%;">
                                            <option value="fade-up" <?php selected( get_option('axgai_chat_entrance_animation', 'fade-up'), 'fade-up' ); ?>>Fade Up</option>
                                            <option value="spring" <?php selected( get_option('axgai_chat_entrance_animation', 'fade-up'), 'spring' ); ?>>Elastic Spring</option>
                                            <option value="zoom" <?php selected( get_option('axgai_chat_entrance_animation', 'fade-up'), 'zoom' ); ?>>Zoom Pop</option>
                                        </select>
                                    </div>
                                </div>
                                <label style="display: block; margin-top: 12px; font-size: 13px; max-width: 580px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 6px;">
                                    <input type="checkbox" name="axgai_enable_eye_tracking" value="1" <?php checked( 1, get_option('axgai_enable_eye_tracking', 0) ); ?> style="margin-right: 6px;" />
                                    👀 <?php echo $language === 'sv' ? 'Musföljande Animerade Ögon (Rörliga ögon i chattknappen)' : 'Enable Mouse-Tracking Animated Eyes (Interactive eyes in launcher button)'; ?>
                                </label>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;">🧠 1-Click AI Training</th>
                            <td>
                                <textarea name="axgai_persona" id="axgai_persona" rows="3" style="width: 100%; max-width: 580px;" placeholder="Custom AI instructions &amp; Q&amp;A rules..."><?php echo esc_textarea( get_option('axgai_persona', '') ); ?></textarea>
                                <div style="margin-top: 8px; max-width: 580px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 10px 12px;">
                                    <div style="font-weight: 700; font-size: 12px; color: #92400e; margin-bottom: 6px;">➕ Lägg till Fråga &amp; Svar direkt i AI-instruktionerna <span style="background:#f59e0b;color:#fff;font-size:10px;padding:2px 6px;border-radius:99px;margin-left:4px;">NEW</span></div>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        <input type="text" id="axgai_quick_qa_q" placeholder="Fråga (t.ex. Har ni öppet på lördagar?)" style="flex: 1; min-width: 160px; font-size: 12px;" />
                                        <input type="text" id="axgai_quick_qa_a" placeholder="Svar (t.ex. Ja, kl 11-15!)" style="flex: 2; min-width: 200px; font-size: 12px;" />
                                        <button type="button" class="button button-secondary" style="background: #d97706; border-color: #d97706; color: #fff; font-weight: 600;" onclick="var q=document.getElementById('axgai_quick_qa_q'),a=document.getElementById('axgai_quick_qa_a'),p=document.getElementById('axgai_persona');if(q.value.trim()&&a.value.trim()){p.value=(p.value.trim()+'\n- Kundfråga: &quot;'+q.value.trim()+'&quot; -> Svara: '+a.value.trim()).trim();q.value='';a.value='';}">➕ Lägg till svar</button>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr valign="top">
                            <th scope="row" style="width: 150px; font-weight: bold;"><?php echo esc_html( $triggers_title ); ?></th>
                            <td>
                                <label style="display: block; margin-bottom: 10px; font-size: 13px;">
                                    <input type="checkbox" name="axgai_trigger_inactivity" value="1" <?php checked( 1, get_option('axgai_trigger_inactivity', 0) ); ?> style="margin-right: 8px;" />
                                    <?php echo esc_html( $trigger_inactivity_lbl ); ?>
                                </label>
                                <label style="display: block; margin-bottom: 10px; font-size: 13px;">
                                    <input type="checkbox" name="axgai_trigger_scroll" value="1" <?php checked( 1, get_option('axgai_trigger_scroll', 0) ); ?> style="margin-right: 8px;" />
                                    <?php echo esc_html( $trigger_scroll_lbl ); ?>
                                </label>
                                <label style="display: block; margin-bottom: 10px; font-size: 13px;">
                                    <input type="checkbox" name="axgai_trigger_exit" value="1" <?php checked( 1, get_option('axgai_trigger_exit', 0) ); ?> style="margin-right: 8px;" />
                                    <?php echo esc_html( $trigger_exit_lbl ); ?>
                                </label>
                                <label style="display: block; margin-bottom: 10px; font-size: 13px; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 8px 12px; border-radius: 6px; color: #065f46; font-weight: 600;">
                                    <input type="checkbox" name="axgai_trigger_cart_nudge" value="1" <?php checked( 1, get_option('axgai_trigger_cart_nudge', 1) ); ?> style="margin-right: 8px;" />
                                    🛍️ <?php echo $language === 'sv' ? 'Smart Varukorg/Kassa-trigger (25s) - Erbjuder proaktivt hjälp efter 25 sekunder på /cart eller /checkout.' : 'Smart Cart/Checkout Nudge (25s) - Proactively offers help after 25 seconds on /cart or /checkout.'; ?> <span style="background:#10b981;color:#fff;font-size:10px;padding:2px 6px;border-radius:99px;margin-left:4px;">NEW</span>
                                </label>
                                <p class="description" style="font-size: 11px; margin-top: 10px;"><?php echo esc_html( $triggers_desc ); ?></p>
                            </td>
                        </tr>
                    </table>
                    
                    <?php submit_button( 'Save Settings' ); ?>
                </form>
            </div>
            
            <!-- Compact Nordic Crisp Pricing & Plan Comparison Panel -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; padding: 22px 24px; border-radius: 10px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); margin-top: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0;">
                                <?php echo $language === 'sv' ? 'Paket & AxG Flow-uppgradering' : 'Plans & AxG Flow Upgrades'; ?>
                            </h3>
                            <span style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;">
                                <?php echo $language === 'sv' ? '30 dagars fri provperiod ingår' : '30-Day Free Trial Included'; ?>
                            </span>
                        </div>
                        <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">
                            <?php echo $language === 'sv'
                                ? 'Ingen bindningstid • Avsluta när som helst med 1 klick • Extra handläggarsäten: +€9/mån på Silver, Gold & Scale'
                                : 'No lock-in period • Cancel anytime with 1 click • Extra operator seats: +€9/mo on Silver, Gold & Scale'; ?>
                        </p>
                    </div>
                    <a href="https://axelsson.graphics/auth" target="_blank" rel="noopener noreferrer" class="button button-secondary" style="font-size: 12px; font-weight: 600;">
                        <?php echo $language === 'sv' ? 'Kundportal & Hantera Prenumeration ↗' : 'Customer Portal & Billing ↗'; ?>
                    </a>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(225px, 1fr)); gap: 14px; align-items: stretch;">
                    <!-- Bronze Card -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                                <span style="font-size: 14px; font-weight: 700; color: #0f172a;">Bronze / Starter</span>
                                <span style="font-size: 16px; font-weight: 800; color: #0f172a;">€9.99<span style="font-size: 11px; font-weight: 500; color: #64748b;"><?php echo $language === 'sv' ? '/mån' : '/mo'; ?></span></span>
                            </div>
                            <div style="font-size: 11px; font-weight: 600; color: #475569; background: #e2e8f0; display: inline-block; padding: 2px 8px; border-radius: 4px; margin-bottom: 12px;">
                                <?php echo $language === 'sv' ? '1 500 AI-svar/mån • 1 lässäte • 1 sajt' : '1,500 AI msgs/mo • 1 read-only seat'; ?>
                            </div>
                            <ul style="margin: 0 0 14px 0; padding: 0; list-style: none; font-size: 12px; color: #334155; line-height: 1.65;">
                                <?php if ( $language === 'sv' ) : ?>
                                    <li>✓ Realtidsskanning av hemsida &amp; innehåll</li>
                                    <li>✓ Röstinmatning &amp; visuell fotosökning</li>
                                    <li>✓ Anpassad AI-persona &amp; snabbfrågor</li>
                                    <li>✓ Automatisk FAQ &amp; proaktiva triggers</li>
                                <?php else : ?>
                                    <li>✓ Real-time website &amp; content scanning</li>
                                    <li>✓ Voice input &amp; visual photo search</li>
                                    <li>✓ Custom AI persona &amp; quick questions</li>
                                    <li>✓ Auto FAQ &amp; proactive visitor triggers</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <a href="<?php echo esc_url( $bronze_tracking_url ); ?>" target="_blank" style="display: block; background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; text-decoration: none; font-weight: 600; padding: 8px 12px; border-radius: 6px; font-size: 12px; text-align: center;">
                            <?php echo $language === 'sv' ? 'Välj Bronze (€9.99/mån)' : 'Choose Bronze (€9.99/mo)'; ?>
                        </a>
                    </div>

                    <!-- Silver Card (Most Popular) -->
                    <div style="background: #f0fdf4; border: 1.5px solid #10b981; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between; position: relative;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                                <span style="font-size: 14px; font-weight: 700; color: #065f46;">Silver / AxG Flow ⭐</span>
                                <span style="font-size: 16px; font-weight: 800; color: #065f46;">€29.99<span style="font-size: 11px; font-weight: 500; color: #047857;"><?php echo $language === 'sv' ? '/mån' : '/mo'; ?></span></span>
                            </div>
                            <div style="font-size: 11px; font-weight: 600; color: #065f46; background: #d1fae5; display: inline-block; padding: 2px 8px; border-radius: 4px; margin-bottom: 12px;">
                                <?php echo $language === 'sv' ? '5 000 AI-svar/mån • 2 säten • 1 sajt' : '5,000 AI msgs/mo • 2 seats • 1 site'; ?>
                            </div>
                            <ul style="margin: 0 0 14px 0; padding: 0; list-style: none; font-size: 12px; color: #064e3b; line-height: 1.65;">
                                <?php if ( $language === 'sv' ) : ?>
                                    <li>✓ Allt i Bronze + <strong>AxG Flow Live Takeover</strong></li>
                                    <li>✓ 1-klicks SSO, AI Copilot (Cmd+J) &amp; notiser</li>
                                    <li>✓ <strong>AI-to-AI Agentic Discovery</strong> (llms.txt)</li>
                                    <li>✓ Avancerad PDF- &amp; kunskapsträning</li>
                                <?php else : ?>
                                    <li>✓ Everything in Bronze + <strong>Live Takeover</strong></li>
                                    <li>✓ 1-Click SSO, AI Copilot (Cmd+J) &amp; notes</li>
                                    <li>✓ <strong>AI-to-AI Agentic Discovery</strong> (llms.txt)</li>
                                    <li>✓ Advanced PDF &amp; knowledge base training</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <a href="<?php echo esc_url( $silver_tracking_url ); ?>" target="_blank" style="display: block; background: #10b981; color: #ffffff; text-decoration: none; font-weight: 700; padding: 8px 12px; border-radius: 6px; font-size: 12px; text-align: center;">
                            <?php echo $language === 'sv' ? 'Välj Silver (€29.99/mån)' : 'Choose Silver (€29.99/mo)'; ?>
                        </a>
                    </div>

                    <!-- Gold Card -->
                    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                                <span style="font-size: 14px; font-weight: 700; color: #1e1b4b;">Gold / Omnichannel</span>
                                <span style="font-size: 16px; font-weight: 800; color: #1e1b4b;">€99.00<span style="font-size: 11px; font-weight: 500; color: #64748b;"><?php echo $language === 'sv' ? '/mån' : '/mo'; ?></span></span>
                            </div>
                            <div style="font-size: 11px; font-weight: 600; color: #3730a3; background: #e0e7ff; display: inline-block; padding: 2px 8px; border-radius: 4px; margin-bottom: 12px;">
                                <?php echo $language === 'sv' ? '25 000 AI-svar/mån • 8 säten • 5 sajter' : '25,000 AI msgs/mo • 8 seats • 5 sites'; ?>
                            </div>
                            <ul style="margin: 0 0 14px 0; padding: 0; list-style: none; font-size: 12px; color: #334155; line-height: 1.65;">
                                <?php if ( $language === 'sv' ) : ?>
                                    <li>✓ Allt i Silver + <strong>Full Meta Omnichannel</strong></li>
                                    <li>✓ IG DM, Messenger, WhatsApp &amp; Support-mejl</li>
                                    <li>✓ <strong>24/7 AI Auto-Reply per kanal</strong></li>
                                    <li>✓ Upp till 5 sajter &amp; valfri vitmärkning</li>
                                <?php else : ?>
                                    <li>✓ Everything in Silver + <strong>Meta Omnichannel</strong></li>
                                    <li>✓ IG DM, Messenger, WhatsApp &amp; Support Email</li>
                                    <li>✓ <strong>24/7 Per-Channel AI Auto-Reply</strong></li>
                                    <li>✓ Up to 5 sites &amp; no "Powered by" branding</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <a href="<?php echo esc_url( $gold_tracking_url ); ?>" target="_blank" style="display: block; background: #0f172a; color: #ffffff; text-decoration: none; font-weight: 600; padding: 8px 12px; border-radius: 6px; font-size: 12px; text-align: center;">
                            <?php echo $language === 'sv' ? 'Välj Gold (€99/mån)' : 'Choose Gold (€99/mo)'; ?>
                        </a>
                    </div>

                    <!-- Scale Card -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                                <span style="font-size: 14px; font-weight: 700; color: #0f172a;">Scale / Agency</span>
                                <span style="font-size: 16px; font-weight: 800; color: #0f172a;">€249.00<span style="font-size: 11px; font-weight: 500; color: #64748b;"><?php echo $language === 'sv' ? '/mån' : '/mo'; ?></span></span>
                            </div>
                            <div style="font-size: 11px; font-weight: 600; color: #6b21a8; background: #f3e8ff; display: inline-block; padding: 2px 8px; border-radius: 4px; margin-bottom: 12px;">
                                <?php echo $language === 'sv' ? '75 000 AI-svar/mån • 25 säten • 15 sajter' : '75,000 AI msgs/mo • 25 seats • 15 sites'; ?>
                            </div>
                            <ul style="margin: 0 0 14px 0; padding: 0; list-style: none; font-size: 12px; color: #334155; line-height: 1.65;">
                                <?php if ( $language === 'sv' ) : ?>
                                    <li>✓ Allt i Gold + <strong>upp till 15 sajter</strong></li>
                                    <li>✓ <strong>CRM &amp; ERP Webhooks</strong> (Klaviyo/HubSpot)</li>
                                    <li>✓ <strong>CSV / Excel Export API</strong> &amp; Executive SLA</li>
                                    <li>✓ Enterprise (100 000+ svar/mån): Kontakta oss</li>
                                <?php else : ?>
                                    <li>✓ Everything in Gold + <strong>up to 15 sites</strong></li>
                                    <li>✓ <strong>CRM &amp; ERP Webhooks</strong> (Klaviyo/HubSpot)</li>
                                    <li>✓ <strong>CSV / Excel Export API</strong> &amp; Priority SLA</li>
                                    <li>✓ Enterprise (100,000+ msgs/mo): Contact us</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <a href="https://axelsson.graphics/auth" target="_blank" style="display: block; background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; text-decoration: none; font-weight: 600; padding: 8px 12px; border-radius: 6px; font-size: 12px; text-align: center;">
                            <?php echo $language === 'sv' ? 'Välj Scale (€249/mån)' : 'Choose Scale (€249/mo)'; ?>
                        </a>
                    </div>
                </div>

                <!-- Compact Legal & Self-Service Footer -->
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-top: 14px; padding-top: 12px; border-top: 1px solid #f1f5f9; font-size: 11px; color: #64748b;">
                    <span>
                        <?php if ( $language === 'sv' ) : ?>
                            Krocksäker <a href="https://axelsson.graphics/terms" target="_blank" style="color: #0284c7; text-decoration: none;">Fair Use Policy</a> &amp; <a href="https://axelsson.graphics/terms" target="_blank" style="color: #0284c7; text-decoration: none;">Användarvillkor</a> – vi stänger aldrig av din bot vid tillfälliga trafiktoppar.
                        <?php else : ?>
                            Crash-proof <a href="https://axelsson.graphics/terms" target="_blank" style="color: #0284c7; text-decoration: none;">Fair Use Policy</a> &amp; <a href="https://axelsson.graphics/terms" target="_blank" style="color: #0284c7; text-decoration: none;">Terms of Use</a> — we never disable your bot during temporary traffic spikes.
                        <?php endif; ?>
                    </span>
                    <a href="https://axelsson.graphics/auth" target="_blank" style="color: #475569; text-decoration: underline;">
                        <?php echo $language === 'sv' ? 'Hantera eller avsluta prenumeration (1 klick)' : 'Manage or cancel subscription (1 click)'; ?>
                    </a>
                </div>
            </div>
            
        </div>
    </div>
    
    <!-- WordPress Media Library Frame Uploader Script -->
    <script>
    jQuery(document).ready(function($){
        $('.axgai-media-upload-button').click(function(e) {
            e.preventDefault();
            var button = $(this);
            var target_id = button.data('target');
            var input_field = $('#' + target_id);
            
            var file_frame = wp.media.frames.file_frame = wp.media({
                title: 'Select or Upload Image',
                button: {
                    text: 'Use this image'
                },
                multiple: false
            });
            
            file_frame.on('select', function() {
                var attachment = file_frame.state().get('selection').first().toJSON();
                input_field.val(attachment.url);
            });
            
            file_frame.open();
        });
    });
    </script>
    <?php
}

// --- Step 2: Enqueue Frontend Assets securely & localize settings ---
add_action( 'wp_enqueue_scripts', 'axgai_enqueue_assets' );

function axgai_enqueue_assets() {
    $agent_id = get_option('axgai_agent_id');
    if ( ! $agent_id && ! get_transient( 'axgai_autoconnect_try' ) ) {
        set_transient( 'axgai_autoconnect_try', 1, 10 * MINUTE_IN_SECONDS );
        axgai_try_auto_connect( false );
        $agent_id = get_option('axgai_agent_id');
    }
    if ( ! $agent_id ) {
        return; // Only load scripts if Agent ID is configured
    }

    // Version bumped to '6.8.16' to force browser cache refreshing instantly
    wp_enqueue_style( 'axgai-style', plugins_url( 'assets/css/style.css', __FILE__ ), array(), '6.8.16' );
    wp_enqueue_script( 'axgai-script', plugins_url( 'assets/js/script.js', __FILE__ ), array(), '6.8.16', true );

    $q1 = get_option('axgai_quick_question_1');
    $q2 = get_option('axgai_quick_question_2');
    $q3 = get_option('axgai_quick_question_3');
    $qq = array();
    if ( ! empty( $q1 ) ) $qq[] = $q1;
    if ( ! empty( $q2 ) ) $qq[] = $q2;
    if ( ! empty( $q3 ) ) $qq[] = $q3;

    // Safely serialize and pass local settings from PHP database directly to javascript
    wp_localize_script( 'axgai-script', 'axgai_settings', array(
        'agent_id'      => esc_js( $agent_id ),
        'language'      => esc_js( get_option('axgai_language', 'en') ), // Default to 'en'
        'chat_title'    => esc_js( get_option('axgai_chat_title', 'AI Assistant') ),
        'color_theme'   => esc_js( get_option('axgai_color_theme', '#007bff') ),
        'avatar_url'    => esc_url( get_option('axgai_avatar_url', '') ),
        'header_image_url' => esc_url( get_option('axgai_header_image_url', '') ),
        'slug'          => esc_js( get_option('axgai_slug', '') ),
        'site_url'      => esc_url( get_site_url() ),
        'persona'       => esc_js( get_option('axgai_persona', '') ),
        'contact_email' => esc_js( get_option('axgai_contact_email', 'hej@axelsson.graphics') ), // Pass dynamic contact email!
        'contact_info'  => esc_js( get_option('axgai_contact_info', '') ), // Pass custom contact info!
        'opening_hours' => esc_js( get_option('axgai_opening_hours', '') ), // Pass opening hours!
        'quick_questions'=> $qq,
        'trigger_inactivity' => (int) get_option('axgai_trigger_inactivity', 0),
        'trigger_scroll'     => (int) get_option('axgai_trigger_scroll', 0),
        'trigger_exit'       => (int) get_option('axgai_trigger_exit', 0),
        'trigger_cart_nudge' => (int) get_option('axgai_trigger_cart_nudge', 1),
        'enable_eye_tracking' => (int) get_option('axgai_enable_eye_tracking', 0),
        'enable_voice_input'  => get_option('axgai_enable_voice_input', 1),
        'widget_button_shape' => esc_js( get_option('axgai_widget_button_shape', 'shape-circle') ),
        'widget_button_text'  => esc_js( get_option('axgai_widget_button_text', 'Chat with us') ),
        'widget_button_size'  => esc_js( get_option('axgai_widget_button_size', '60px') ),
        'widget_button_effect'=> esc_js( get_option('axgai_widget_button_effect', 'effect-none') ),
        'chat_theme'          => esc_js( get_option('axgai_chat_theme', 'light') ),
        'chat_width'          => esc_js( get_option('axgai_chat_width', '390px') ),
        'chat_radius'         => esc_js( get_option('axgai_chat_radius', 'rounded') ),
        'chat_bg_style'       => esc_js( get_option('axgai_chat_bg_style', 'solid') ),
        'chat_entrance_animation' => esc_js( get_option('axgai_chat_entrance_animation', 'fade-up') ),
    ));
}
