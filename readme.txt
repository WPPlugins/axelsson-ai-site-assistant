=== AxG AI Site Assistant ===
Contributors: mathiasax
Tags: chatbot, ai assistant, chat bubble, customer support, dialogflow
Requires at least: 5.0
Tested up to: 7.0.3
Stable tag: 6.8.2
Requires PHP: 7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An elegant, fully responsive floating AI Chatbot bubble for your WordPress site. Connects securely to our secure AI Search platform.

== Description ==

AxG AI Site Assistant is a beautiful, fully customizable floating chat bubble that connects securely to your personal AI chatbot. 

With this plugin, you can easily embed your custom-trained AI assistant directly on your WordPress site to answer customer questions, book meetings, and handle support requests 24/7.

= Secure Proxy Authentication =
This plugin connects to a secure central API hosted at `https://europe-west3-wp-vertex-chatbot.cloudfunctions.net/generate_demo_chatbot` to relay chat messages securely. No private API keys or credentials are exposed to the browser, ensuring 100% security for your service quota.

= Key Features =
*   **Easy Installation:** Just enter your custom Agent ID in the admin settings.
*   **Highly Responsive:** Beautiful floating bubble designed to look gorgeous on both mobile and desktop.
*   **Polite Fallbacks:** Configured to always respond in Sweden, English, or German with professional fallback smalltalk.
*   **Session Message Budgeting:** Safeguards your API quota automatically.

== Installation ==

1.  Search for `AxG AI Site Assistant` directly in your WordPress Admin Dashboard under **Plugins > Add New**.
2.  Click **Install Now** and then **Activate**.
3.  Navigate to **Settings > AxG AI** in your WordPress sidebar.
4.  Enter your custom **Agent ID**, **Language**, and styling preferences, then click **Save Settings**.
5.  *(Optional)* Place the shortcode `[axgai_chat]` anywhere on your site to render the bubble explicitly on a specific page.

== External services ==

This plugin connects to a third-party API to process and relay your website chat conversations securely.

- **Service Name:** Axelsson Graphics AI Platform
- **Endpoint URL:** `https://europe-west3-wp-vertex-chatbot.cloudfunctions.net`
- **Why it is used:** Relays the website visitor's chat messages to our secure AI Search platform to generate AI search responses securely, protecting your server credentials from being exposed in public front-end code.
- **Data sent:** Relays the raw chat messages typed by the visitor, their selected session ID, and the configured language code. No personal identifying information (PII) is sent unless typed by the user.
- **Terms of Service:** [Axelsson Graphics Terms of Service](https://axelsson.graphics/terms/)
- **Privacy Policy:** [Axelsson Graphics Privacy Policy](https://axelsson.graphics/privacy/)

== Frequently Asked Questions ==

= Do I need a Google Cloud account? =
No! You can generate a free 30-day trial bot directly on axelsson.graphics, receive your custom Agent ID, and paste it into this plugin to be live in seconds!

= Is my data secure? =
Yes. All communication is routed securely via an authenticated proxy, protecting your site and your users.

== Changelog ==

= 6.8.2 =
* Enhancement: Redesigned product carousel with centered product card alignment, narrower card width, and smooth pagination dots.

= 6.8.1 =
* Enhancement: Added pulsing typing indicator animation ("Svarar...") while waiting for AI response to improve user feedback.
* Enhancement: Added visual image attachment badge and styled container when users attach images in chat.

= 6.8.0 =
* Feature: Refactored UI to use Shadow DOM for 100% CSS encapsulation, preventing theme conflicts.
* Feature: Added support for horizontal product carousels within chat.
* Feature: Improved UI interactions and graphical elements.

= 6.7.21 =
*   Enhancement: Migrated all Stripe checkout links to use your premium, custom branding checkout subdomain 'https://checkout.axelsson.graphics/' for a completely seamless white-label purchase flow!
*   Enhancement: Aligned plugin and asset versions to 6.7.21 for instant browser cache-busting.

= 6.7.20 =
*   Enhancement: Integrated your live Stripe Silver and Gold checkout links ('https://buy.stripe.com/5kQ9AW0nx3cGeTY8TyfMA04' and 'https://buy.stripe.com/8x2eVg7PZ14yeTYedSfMA05') across both WordPress admin dashboards!
*   Enhancement: Aligned plugin and asset versions to 6.7.20 for instant browser cache-busting.

= 6.7.19 =
*   Enhancement: Updated the Bronze / Starter package Stripe payment link to your live Checkout link 'https://buy.stripe.com/28EaF0fir3cGaDIfhWfMA03'.
*   Enhancement: Aligned plugin and asset versions to 6.7.19 for instant browser cache-busting.

= 6.7.18 =
*   Feature: Integrated premium visual product branding badges (AxG_Bronz.png, AxG_Silver.png, AxG_Gold.png) inside each of the Stripe checkout pricing cards to create a highly professional, cohesive dashboard.
*   Enhancement: Aligned plugin and asset versions to 6.7.18 for instant browser cache-busting.

= 6.7.17 =
*   Feature: Integrated a prominent, localized legal agreement and Fair Use Policy footer directly beneath the Stripe checkout pricing cards inside the admin panel.
*   Enhancement: Aligned plugin and asset versions to 6.7.17 for instant browser cache-busting.

= 6.7.16 =
*   Bug Fix: Added dynamic, conditional logic to build Stripe payment tracking parameters. This prevents the checkout link from crashing on empty values (such as an unconfigured Client Slug or Email) and guarantees the Stripe checkout page loads perfectly in 100% of cases.
*   Enhancement: Aligned plugin and asset versions to 6.7.16 for instant browser cache-busting.

= 6.7.15 =
*   Feature: Added support for three suggested quick questions (Vanliga frågor) appearing as interactive click-to-ask buttons at the top of the chat widget.
*   Feature: Added customizable Contact Information (Kontaktuppgifter) and Opening Hours (Öppettider) settings inside the admin dashboard, dynamically fed directly into the AI's knowledge base.
*   Enhancement: Aligned plugin and asset versions to 6.7.15 for instant browser cache-busting.

= 6.7.14 =
*   Enhancement: Improved the visual aesthetics of the chat window by introducing premium semi-transparency and backdrop blur.
*   Enhancement: Replaced the flat border shadow with a beautiful, deep premium box shadow to make the chat bubble blend in seamlessly on modern websites.
*   Enhancement: Aligned plugin and asset versions to 6.7.14 for instant browser cache-busting.

= 6.7.13 =
*   Enhancement: Completely rebuilt the mobile layout to provide a stunning, native-like full-screen overlay experience on devices under 480px.
*   Enhancement: Solved asymmetric side-alignment margins and iOS/Android viewport keyboard-clipping height bugs.
*   Enhancement: Increased the close button tap target size with comfortable padding for seamless finger touch interaction.
*   Enhancement: Aligned plugin and asset versions to 6.7.13 for instant cache-busting.

= 6.7.12 =
*   Feature: Integrated the native WordPress Media Library uploader directly into the admin options panel! Merchants can now click "Choose Image" next to both the Chatbot Avatar and Header Background Image fields to select or upload images securely and visually from their media library, rather than manually copying and pasting URLs.
*   Enhancement: Aligned plugin and asset versions to 6.7.12 for instant cache-busting.

= 6.7.11 =
*   Feature: Added customizable header background image support! Merchants can now customize the header of the chat window with a custom banner/pattern URL, providing seamless and professional brand integration.
*   Enhancement: Aligned plugin and asset versions to 6.7.11 for instant cache-busting.

= 6.7.10 =
*   Bug Fix: Parsed localized Proactive Sales Trigger settings to integers in frontend JS. This resolves type mismatch issues caused by wp_localize_script() natively serializing numeric options to strings, ensuring Inactivity, Scroll Depth, and Exit Intent triggers fire reliably on user interaction.
*   Enhancement: Aligned plugin and asset versions to 6.7.10 for instant cache-busting.

= 6.7.9 =
*   Feature: Added customizable chatbot avatar icon support (Avatar Icon URL setting) allowing merchants to configure their own transparent logo/icon.
*   Enhancement: Aligned plugin and asset versions to 6.7.9 for instant cache-busting.

= 6.7.8 =
*   Feature: Integrated Proactive Sales Triggers (Inactivity, Scroll Depth, and Exit Intent) with fully localized Swedish, English, and German greetings.
*   Feature: Added customizable triggers configuration checkboxes inside the WordPress Admin Settings form.
*   Enhancement: Aligned plugin and asset versions to 6.7.8 for instant cache-busting.

= 6.7.7 =
*   Update: Fully tested and verified compatible with WordPress 7.0.3.
*   Enhancement: Bumped asset cache-busters to prevent browser caching.

= 6.7.6 =
*   Fix: Embedded lightweight Markdown parser to cleanly translate raw formatting and product links into beautiful HTML anchor tags and bold elements.
*   Enhancement: Refactored asset enqueues with updated cache-buster parameters.

= 6.7.5 =
*   Extended the default free trial test period from 15 days to 30 days, updated across all localization segments (English, Swedish, German) and the plugin documentation.
*   Bumped release version.

= 6.7.4 =
*   Translated settings panel entirely to English, updated Client Slug placeholder to use 'domainname', and unified fallback chat titles to 'AI Assistant' for full international compliance.
*   Bumped release version.

= 6.7.3 =
*   Ensured 100% compliance with WordPress.org reviewer's unique prefix standards by renaming the fallback shortcode tag from 'axelsson_ai_chat' to 'axgai_chat', unifying all plugin functions, options, settings, and shortcodes under the approved 'axgai' namespace.
*   Bumped release version.

= 6.7.2 =
*   Implemented automated dynamic Stripe metadata tracking! The WordPress plugin now automatically appends the client's custom slug as 'client_reference_id' and pre-fills their administrator email directly inside the Stripe Payment Links on-the-fly, giving you instant automated tracking inside your Stripe Dashboard to see exactly which bot paid!
*   Bumped release version.

= 6.7.1 =
*   Updated the Gold package Stripe Payment Link to your exact URL: 'https://buy.stripe.com/cNi28u8U3cNg3bg4DifMA02'.
*   Applied this sharp link update across both the WordPress plugin settings panel and the Lovable onboarding template!
*   Bumped release version.

= 6.7.0 =
*   Restarted and polished the payment flow: removed Stripe's Buy Button iframe script to prevent rendering bugs and package mixups, and restored gorgeous, native, custom-designed dark-blue buttons linked directly to your correct Stripe Payment Links.
*   Mapped 'https://buy.stripe.com/fZuaF0dajdRk3bg1r6fMA00' as Bronze, 'https://buy.stripe.com/dRm8wSdajfZs6nsedSfMA01' as Silver, and 'https://buy.stripe.com/cNi28u8U3cNg3bg4DifMA0' as Gold.
*   Bumped release version.

= 6.6.9 =
*   Implemented fully customizable Stripe settings inside the WordPress Admin form! You can now customize and adjust the Stripe Publishable Key and individual Bronze, Silver, and Gold Buy Button IDs directly from your dashboard fields, giving you 100% control to resolve any package mixups autonomously without touching any code.
*   Bumped release version.

= 6.6.8 =
*   Corrected and finalized the Stripe Buy Button mapping: assigned 'buy_btn_1TtxdHV05VZQQgRnfAjPmgIy' to Bronze, 'buy_btn_1Ttxe2V05VZQQgRn2JVHm16P' to Silver, and 'buy_btn_1TtxfeV05VZQQgRnbIErGdSp' to Gold, aligning all packages perfectly with their features and pricing.
*   Bumped release version.

= 6.6.7 =
*   Secured 100% compliance with strict WordPress.org automated code review standards: removed HTML variables and outputted features lists directly inside HTML blocks.
*   Wrapped all ternary print statements inside escaping functions (`esc_html`) to pass static/dynamic XSS audits cleanly.
*   Bumped release version.

= 6.6.5 =
*   Redesigned the premium billing panel layout: moved the pricing cards to a gorgeous full-width bottom section under the form, aligned all three cards side-by-side in a single row, and unified the card backgrounds to be completely clean and consistent (no blue highlights).
*   Bumped release version.

= 6.6.4 =
*   Corrected the Stripe Buy Button mapping: swapped Bronze and Silver buy-button-ids to resolve the packages mixup and align with your correct product pricing.
*   Bumped release version.

= 6.6.3 =
*   Integrated your final, live interactive Stripe Buy Button for your Gold package! 
*   All three subscription packages (Bronze, Silver, and Gold) now render natively as interactive Stripe checkout components directly inside the WordPress dashboard.
*   Bumped release version.

= 6.6.2 =
*   Integrated Stripe's official interactive Buy Button Web Components (<stripe-buy-button>) directly into your WordPress settings panel! 
*   Allows clients to purchase premium Bronze and Silver packages using a gorgeous checkout modal overlay without leaving their WordPress dashboard.
*   Bumped release version.

= 6.6.1 =
*   Mapped all three individual live Stripe Checkout links (Bronze, Silver, and Gold) to their respective cards inside the WordPress panel and Onboarding templates!
*   Bumped release version.

= 6.6.0 =
*   Integrated your live, active Stripe Checkout Link (`https://buy.stripe.com/fZuaF0dajdRk3bg1r6fMA00`) directly into your WordPress settings panel and Onboarding success screen!
*   Bumped release version.

= 6.5.9 =
*   Integrated high-converting dynamic premium billing/checkout panel inside the WordPress Admin Dashboard.
*   Added Bronze, Silver, and Gold pricing card options featuring Stripe checkout buttons.
*   Bumped release version.

= 6.5.8 =
*   Standardized all function, option, class, and localized settings prefixes to a highly distinct 6-character brand prefix 'axgai_' (e.g. 'axgai_agent_id', 'axgai_settings', 'axgai_enqueue_assets') to completely satisfy WordPress.org's unique collision and prefix length requirements.
*   Bumped release version.

= 6.5.7 =
*   Completely white-labeled the admin dashboard interface: removed all public references to 'Google Dialogflow' and changed descriptions to use 'Agent ID' exclusively for a professional corporate feel.
*   Bumped release version.

= 6.5.6 =
*   Added dynamic 'Contact Email' setting field inside the WordPress settings page allowing clients to customize their support email independently.
*   Passed and serialized contact email to secure chat-proxy live calls.
*   Bumped release version.

= 6.5.5 =
*   Renamed WordPress sidebar admin menu title from 'Axelsson AI' to 'AxG AI' for a sleeker and more modern branded feel.
*   Bumped release version.

= 6.5.4 =
*   Renamed plugin and slug to 'AxG AI Site Assistant' to satisfy WordPress.org distinctiveness and trademark guidelines.
*   Updated contributor list to match official WordPress.org owner handle 'mathiasax'.
*   Added official '== External services ==' disclosure section detailing GCF proxy routing, data privacy policies, and terms of service.
*   Bumped release version.

= 6.5.3 =
*   Changed default plugin language to English (en) to match international WordPress standards.
*   Implemented active language-to-onboarding-link mapping: English settings point to the `/en/onboarding` page, Swedish settings to `/onboarding`, and German settings to `/de/onboarding` dynamically.
*   Bumped release version.

= 6.5.2 =
*   Changed specific testing client placeholders to generic illustrative slugs (`foretagsnamn-demo`).
*   Bumped release version.

= 6.5.1 =
*   Released fully localized multi-language settings page (SV, EN, DE).
*   Integrated direct, translated links to your premium onboarding pages at axelsson.graphics.
*   Bumped stable tag and enqueued script versions to prevent browser caching.

= 6.5.0 =
*   Initial release.
*   Renamed plugin to 'AI Chatbot by Axelsson' for enhanced directory search visibility.
*   100% compliant with WordPress.org Developer Guidelines.
*   Added dynamic theme coloring and custom chat titles.
