<?php
/**
 * Plugin Name: AxG AI Site Assistant
 * Description: The elegant, floating AI Chatbot bubble for your website, securely connected to Axelsson Graphics AI service. [axgai_chat]
 * Version: 6.7.8
 * Author: Axelsson Graphics
 * Author URI: https://axelsson.graphics
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// --- Step 1: Register Settings & Admin Menu ---
add_action( 'admin_menu', 'axgai_add_admin_menu' );
add_action( 'admin_init', 'axgai_settings_init' );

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
    register_setting( 'axgai_settings_group', 'axgai_trigger_inactivity', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_trigger_scroll', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
    register_setting( 'axgai_settings_group', 'axgai_trigger_exit', array( 'type' => 'boolean', 'sanitize_callback' => 'absint' ) );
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
    $color_desc = "The color of your floating chat bubble, send button, and user messages.";
    $email_desc = "The email address your chatbot will ask visitors to contact if it does not know the answer to a question.";
    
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
    $bronze_link = "https://buy.stripe.com/fZuaF0dajdRk3bg1r6fMA00"; // Your actual, live Stripe Bronze link!
    
    $silver_title = "Silver (Professional) ⭐";
    $silver_btn = "Upgrade to Silver";
    $silver_link = "https://buy.stripe.com/dRm8wSdajfZs6nsedSfMA01"; // Your actual, live Stripe Silver link!
    
    $gold_title = "Gold (Enterprise)";
    $gold_btn = "Upgrade to Gold";
    $gold_link = "https://buy.stripe.com/cNi28u8U3cNg3bg4DifMA02"; // Your exact, live Stripe Gold link!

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
        $color_desc = "Färgen på din flytande chattbubbla, skicka-knappen samt användarens meddelanden.";
        $email_desc = "Den e-postadress som boten ber besökaren kontakta om den inte har svar på en fråga.";
        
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
        $color_desc = "Die Farbe Ihrer schwebenden Chatblase, der Senden-Schaltfläche und der Benutzernachrichten.";
        $email_desc = "Die E-Mail-Adresse, die Ihr Chatbot Besucher bitten wird zu kontaktieren, wenn er die Antwort auf eine Frage weiß.";
        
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

    $bronze_tracking_url = add_query_arg( array(
        'client_reference_id' => esc_attr( $client_slug ),
        'prefilled_email'     => esc_attr( $client_email )
    ), $bronze_link );

    $silver_tracking_url = add_query_arg( array(
        'client_reference_id' => esc_attr( $client_slug ),
        'prefilled_email'     => esc_attr( $client_email )
    ), $silver_link );

    $gold_tracking_url = add_query_arg( array(
        'client_reference_id' => esc_attr( $client_slug ),
        'prefilled_email'     => esc_attr( $client_email )
    ), $gold_link );
    ?>
    <div class="wrap" style="max-width: 1200px;">
        <h2><?php echo esc_html( $page_title ); ?></h2>
        
        <!-- Highly visible lead-generation & onboarding notice box (Fully localized!) -->
        <div class="notice notice-info" style="margin: 20px 0; padding: 15px; border-left-color: #007bff; background-color: #fbfdff; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
            <p style="font-size: 14px; margin: 0 0 10px 0; font-weight: bold; color: #007bff;"><?php echo esc_html( $onboarding_title ); ?></p>
            <p style="font-size: 13px; margin: 0 0 15px 0; line-height: 1.5; color: #555555;"><?php echo esc_html( $onboarding_desc ); ?></p>
            <a href="<?php echo esc_url( $onboarding_url ); ?>" target="_blank" class="button button-primary" style="background-color: #007bff; border-color: #007bff; font-weight: bold; text-shadow: none;"><?php echo esc_html( $onboarding_btn ); ?></a>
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
                            <th scope="row" style="width: 150px; font-weight: bold;">Contact Email</th>
                            <td>
                                <input type="email" name="axgai_contact_email" value="<?php echo esc_attr( get_option('axgai_contact_email', get_option('admin_email', 'hej@axelsson.graphics')) ); ?>" class="regular-text" style="width: 100%; max-width: 450px;" />
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $email_desc ); ?></p>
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
                            <th scope="row" style="width: 150px; font-weight: bold;">Color Theme</th>
                            <td>
                                <input type="color" name="axgai_color_theme" value="<?php echo esc_attr( get_option('axgai_color_theme', '#007bff') ); ?>" />
                                <p class="description" style="font-size: 11px;"><?php echo esc_html( $color_desc ); ?></p>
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
                                <p class="description" style="font-size: 11px; margin-top: 10px;"><?php echo esc_html( $triggers_desc ); ?></p>
                            </td>
                        </tr>
                    </table>
                    
                    <?php submit_button( 'Save Settings' ); ?>
                </form>
            </div>
            
            <!-- Bottom Section: Gorgeous Full-Width Premium Stripe Checkout Panel -->
            <div style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <h3 style="color: #38bdf8; font-size: 20px; font-weight: bold; margin-top: 0; margin-bottom: 10px; text-align: center;"><?php echo esc_html( $pricing_title ); ?></h3>
                <p style="font-size: 13px; line-height: 1.6; color: #cbd5e1; margin-bottom: 30px; text-align: center; max-width: 800px; margin-left: auto; margin-right: auto;"><?php echo esc_html( $pricing_desc ); ?></p>
                
                <!-- Layout all three cards side-by-side in a single row! -->
                <div style="display: flex; flex-direction: row; flex-wrap: wrap; gap: 20px; justify-content: center; align-items: stretch;">
                    
                    <!-- Bronze Card -->
                    <div style="flex: 1; min-width: 260px; max-width: 320px; background-color: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <h4 style="margin: 0 0 5px 0; color: #38bdf8; font-size: 15px; font-weight: bold;"><?php echo esc_html( $bronze_title ); ?></h4>
                            <ul style="margin: 0 0 15px 0; padding-left: 18px; font-size: 12px; color: #cbd5e1; line-height: 1.6;">
                                <?php if ($language === 'sv') : ?>
                                    <li>1 000 AI-svar / månad</li>
                                    <li>Standard AI-träning</li>
                                    <li>E-postsupport</li>
                                <?php elseif ($language === 'de') : ?>
                                    <li>1.000 KI-Antworten / Monat</li>
                                    <li>Standard KI-Training</li>
                                    <li>E-Mail-Support</li>
                                <?php else : ?>
                                    <li>1,000 AI answers / month</li>
                                    <li>Standard AI training</li>
                                    <li>Standard email support</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <!-- Native Premium Checkout Button for Bronze (With dynamic Stripe tracking!) -->
                        <a href="<?php echo esc_url( $bronze_tracking_url ); ?>" target="_blank" style="margin-top: 15px; display: block; background-color: #38bdf8; color: #0f172a; text-decoration: none; font-weight: bold; padding: 12px 15px; border-radius: 6px; font-size: 13px; text-align: center; box-shadow: 0 2px 5px rgba(56,189,248,0.1); transition: opacity 0.2s;"><?php echo esc_html( $bronze_btn ); ?></a>
                    </div>
                    
                    <!-- Silver Card (⭐ Clean border, in-row!) -->
                    <div style="flex: 1; min-width: 260px; max-width: 320px; background-color: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <h4 style="margin: 0 0 5px 0; color: #38bdf8; font-size: 15px; font-weight: bold;"><?php echo esc_html( $silver_title ); ?></h4>
                            <ul style="margin: 0 0 15px 0; padding-left: 18px; font-size: 12px; color: #cbd5e1; line-height: 1.6;">
                                <?php if ($language === 'sv') : ?>
                                    <li>5 000 AI-svar / månad</li>
                                    <li>Avancerad PDF- & hemsidesträning</li>
                                    <li>Prioriterad support & chatt</li>
                                <?php elseif ($language === 'de') : ?>
                                    <li>5.000 KI-Antworten / Monat</li>
                                    <li>Erweitertes PDF- & Website-Training</li>
                                    <li>Priorisierter Support</li>
                                <?php else : ?>
                                    <li>5,000 AI answers / month</li>
                                    <li>Advanced PDF/web training</li>
                                    <li>Priority email & chat support</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <!-- Native Premium Checkout Button for Silver (With dynamic Stripe tracking!) -->
                        <a href="<?php echo esc_url( $silver_tracking_url ); ?>" target="_blank" style="margin-top: 15px; display: block; background-color: #38bdf8; color: #0f172a; text-decoration: none; font-weight: bold; padding: 12px 15px; border-radius: 6px; font-size: 13px; text-align: center; box-shadow: 0 2px 5px rgba(56,189,248,0.1); transition: opacity 0.2s;"><?php echo esc_html( $silver_btn ); ?></a>
                    </div>
                    
                    <!-- Gold Card (Stripe Buy Button Integrated!) -->
                    <div style="flex: 1; min-width: 260px; max-width: 320px; background-color: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <h4 style="margin: 0 0 5px 0; color: #38bdf8; font-size: 15px; font-weight: bold;"><?php echo esc_html( $gold_title ); ?></h4>
                            <ul style="margin: 0 0 15px 0; padding-left: 18px; font-size: 12px; color: #cbd5e1; line-height: 1.6;">
                                <?php if ($language === 'sv') : ?>
                                    <li>Obegränsade AI-svar</li>
                                    <li>Anpassat varumärke & logotyp</li>
                                    <li>24/7 personlig kontaktperson</li>
                                <?php elseif ($language === 'de') : ?>
                                    <li>Unbegrenzte KI-Antworten</li>
                                    <li>Eigenes Branding & Logo</li>
                                    <li>24/7 persönlicher Ansprechpartner</li>
                                <?php else : ?>
                                    <li>Unlimited AI answers</li>
                                    <li>Custom branded design & avatar</li>
                                    <li>24/7 dedicated account manager</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <!-- Native Premium Checkout Button for Gold (With dynamic Stripe tracking!) -->
                        <a href="<?php echo esc_url( $gold_tracking_url ); ?>" target="_blank" style="margin-top: 15px; display: block; background-color: #38bdf8; color: #0f172a; text-decoration: none; font-weight: bold; padding: 12px 15px; border-radius: 6px; font-size: 13px; text-align: center; box-shadow: 0 2px 5px rgba(56,189,248,0.1); transition: opacity 0.2s;"><?php echo esc_html( $gold_btn ); ?></a>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
    <?php
}

// --- Step 2: Enqueue Frontend Assets securely & localize settings ---
add_action( 'wp_enqueue_scripts', 'axgai_enqueue_assets' );

function axgai_enqueue_assets() {
    $agent_id = get_option('axgai_agent_id');
    if ( ! $agent_id ) {
        return; // Only load scripts if Agent ID is configured
    }

    // Version bumped to '6.7.8' to force browser cash refreshing instantly
    wp_enqueue_style( 'axgai-style', plugins_url( 'assets/css/style.css', __FILE__ ), array(), '6.7.8' );
    wp_enqueue_script( 'axgai-script', plugins_url( 'assets/js/script.js', __FILE__ ), array(), '6.7.8', true );

    // Safely serialize and pass local settings from PHP database directly to javascript
    wp_localize_script( 'axgai-script', 'axgai_settings', array(
        'agent_id'      => esc_js( $agent_id ),
        'language'      => esc_js( get_option('axgai_language', 'en') ), // Default to 'en'
        'chat_title'    => esc_js( get_option('axgai_chat_title', 'AI Assistant') ),
        'color_theme'   => esc_js( get_option('axgai_color_theme', '#007bff') ),
        'slug'          => esc_js( get_option('axgai_slug', '') ),
        'contact_email' => esc_js( get_option('axgai_contact_email', 'hej@axelsson.graphics') ), // Pass dynamic contact email!
        'trigger_inactivity' => (int) get_option('axgai_trigger_inactivity', 0),
        'trigger_scroll'     => (int) get_option('axgai_trigger_scroll', 0),
        'trigger_exit'       => (int) get_option('axgai_trigger_exit', 0)
    ));
}

// --- Step 3: Inject Floating Chat Bubble directly on all pages ---
add_action( 'wp_footer', 'axgai_inject_chat_widget' );

// Auto-detect browser/WP locale if fallback is empty
function axgai_inject_chat_widget() {
    $agent_id = get_option('axgai_agent_id');
    if ( ! $agent_id ) {
        return; // Only inject widget if Agent ID is configured
    }

    $chat_title = esc_html( get_option('axgai_chat_title', 'AI Assistant') );
    $color_theme = esc_attr( get_option('axgai_color_theme', '#007bff') );
    $language = esc_attr( get_option('axgai_language', 'en') ); // Default to 'en'
    
    $greetings = "Hello! How can I help you today?";
    if ($language === 'sv') {
        $greetings = "Hej! Hur kan jag hjälpa dig idag?";
    } else if ($language === 'de') {
        $greetings = "Hallo! Wie kann ich Ihnen heute helfen?";
    }
    ?>
    <div id="ax-chat-wrapper">
        <div id="ax-chat-toggle" style="background-color: <?php echo esc_attr( $color_theme ); ?>;" onclick="axToggleChat()">
            <svg viewBox="0 0 24 24" width="28" height="28" fill="white">
                <path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm8 5H6v-2h8v2zm4-6H6V6h12v2z"/>
            </svg>
        </div>
        <div id="ax-chat-box">
            <div id="ax-chat-head" style="background-color: <?php echo esc_attr( $color_theme ); ?>;">
                <span><?php echo esc_html( $chat_title ); ?></span>
                <span id="ax-chat-close" onclick="axToggleChat()">&times;</span>
            </div>
            <div id="ax-chat-logs">
                <div class="ax-msg ax-bot"><?php echo esc_html( $greetings ); ?></div>
            </div>
            <div id="ax-chat-input-row">
                <input type="text" id="ax-chat-input" placeholder="Skriv här..." onkeypress="if(event.key==='Enter') axSendProxyMessage()">
                <button id="ax-chat-send" style="background-color: <?php echo esc_attr( $color_theme ); ?>;" onclick="axSendProxyMessage()">Skicka</button>
            </div>
        </div>
    </div>
    <?php
}

// --- Step 4: Fallback Shortcode [axgai_chat] support ---
add_shortcode( 'axgai_chat', 'axgai_chat_shortcode' );

function axgai_chat_shortcode() {
    return '';
}
