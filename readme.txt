=== AxG AI Site Assistant ===
Contributors: mathiasax
Tags: chatbot, ai assistant, chat bubble, customer support, dialogflow
Requires at least: 5.0
Tested up to: 7.0.3
Stable tag: 6.8.16
Requires PHP: 7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An elegant, responsive floating AI Sales & Support Chatbot for WordPress + AxG Flow Omnichannel Helpdesk. Real-time website scanning, Live Human Takeover, Meta Omnichannel (IG DM, Messenger, WhatsApp, Email) with 24/7 AI Auto-Reply, Voice Input, and 1-Click AI Training!

== Description ==

**AxG AI Site Assistant** is a modern, customizable floating AI concierge and omnichannel support inbox for WordPress websites, powered by **Gemini 2.5 Flash**.

Embed your custom-trained AI assistant in seconds to answer visitor questions, guide customers to the right pages or services, and manage all your customer conversations in one place 24/7.

= AxG Flow Live Takeover & Meta Omnichannel Helpdesk =
Jump directly from your WordPress Admin into **AxG Flow** with **1-Click Passwordless SSO** ("Open AxG Flow Live Inbox"):
*   **Live Human Takeover (0-Token AI Pause):** Take over any active website chat in real time. The AI pauses immediately while your human reply streams directly into the visitor's chat window.
*   **Full Meta Omnichannel & Support Email:** Manage **Web Chat, Instagram DM, Facebook Messenger, WhatsApp Cloud API, and Support Email (IMAP/SMTP)** in one unified, domain-isolated inbox.
*   **24/7 Per-Channel AI Auto-Reply Pilot:** Choose per channel (Instagram DM, Facebook Messenger, WhatsApp Cloud API, Support Email) whether your AI Assistant should automatically reply to incoming messages using your site's knowledge base — and auto-pause whenever a human takes over.

= Key Features =
*   **Zero-Config 1-Click Auto-Connect:** Automatically links your website domain to your Agent ID, Client Slug, and brand theme color on activation.
*   **1-Click Custom Q&A AI Training:** Add custom question-and-answer rules directly from your WordPress settings page to train your AI instantly.
*   **Voice Input & Visual Photo Search:** Built-in Web Speech microphone input and multimodal image understanding.
*   **AI-to-AI Agentic Discovery (`llms.txt`):** Makes your website's core services and FAQs machine-readable for external AI agents (ChatGPT, Perplexity, Claude, Google AI).
*   **12 Launcher Button Effects & Mouse-Tracking Animated Eyes:** Choose from Circle or Pill buttons, 12 visual effects (Radar, Pulse, Neon, Frosted Glass, Aurora, etc.), Light/Dark chat themes, and interactive mouse-tracking eyes.
*   **Proactive Visitor Triggers:** Smart 25s Cart/Checkout Nudge, Exit-Intent, Deep Scroll (>75%), and 45s Inactivity triggers.
*   **Secure Proxy Architecture & 13+ Languages:** All communication is routed securely via `https://api.axelsson.graphics/v1/gateway` with zero exposed API keys.

= Plans & 30-Day Free Trial =
Every site starts with a **30-day free trial** (no lock-in, cancel anytime with 1 click):
*   **Bronze / Starter (€9.99/mo):** 1,500 AI msgs/mo, 1 read-only inbox seat, 1 site, real-time website scanning, voice input, custom persona & proactive triggers.
*   **Silver / AxG Flow (€29.99/mo — Most Popular):** 5,000 AI msgs/mo, 2 operator seats, 1 site, AxG Flow Live Takeover Inbox (1-Click SSO, AI Copilot `Cmd+J`), and AI-to-AI Agentic Discovery (`llms.txt`).
*   **Gold / Omnichannel Pro (€99.00/mo):** 25,000 AI msgs/mo, 8 operator seats, up to 5 sites, Full Meta Omnichannel (Instagram DM, Messenger, WhatsApp Cloud API & Support Email), **24/7 Per-Channel AI Auto-Reply** & optional white-label.
*   **Scale / Agency (€249.00/mo):** 75,000 AI msgs/mo, 25 operator seats, up to 15 sites, outbound CRM/ERP Webhooks, CSV/Excel Export API & Priority SLA. (+€9/mo per extra seat on Silver/Gold/Scale).

== Installation ==

1.  Search for `AxG AI Site Assistant` directly in your WordPress Admin Dashboard under **Plugins > Add New**.
2.  Click **Install Now** and then **Activate**.
3.  Navigate to **Settings > AxG AI** in your WordPress sidebar.
4.  Enter your custom **Agent ID**, **Language**, and styling preferences, then click **Save Settings**.
5.  *(Optional)* Place the shortcode `[axgai_chat]` anywhere on your site to render the bubble explicitly on a specific page.

== External services ==

This plugin connects to a third-party API to process and relay your website chat conversations securely.

- **Service Name:** Axelsson Graphics AI Platform
- **Endpoint URL:** `https://api.axelsson.graphics/v1/gateway`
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

= 6.8.16 =
* Enhancement: Redesigned the admin Plans & AxG Flow Upgrades section into a clean, compact 4-tier Nordic Crisp grid (Bronze €9.99/mo, Silver €29.99/mo, Gold €99.00/mo, Scale €249.00/mo) with updated message quotas, operator seats, and 24/7 Per-Channel AI Auto-Reply features.

= 6.8.15 =
* Feature: Added 1-Click SSO button ("Open AxG Flow Live Inbox") in WordPress Admin to jump directly into the AxG Flow Live Takeover & Omnichannel Helpdesk without passwords.
* Feature: Added real-time Human Live Takeover support (`bot_muted` & `operator_name` streaming) in the storefront chat widget so human operators can take over active conversations seamlessly.
* Enhancement: Added explicit toggle for Mouse-Tracking Animated Eyes in the launcher button settings.

= 6.8.14 =
* Feature: Added customizable chat button shapes (Circle, Rounded, Square, Pill with custom text), button sizes, and 12 visual effects (Radar, Pulse, Wiggle, RGB Halo, Mirror Shine, Frosted Glass, Neon, Hologram, Sparkles, 3D Push, Liquid Blob).
* Feature: Added chat window theme selector (Light / Dark mode), configurable window widths (340px / 390px / 440px), frame styles (Frosted Glass, Aurora, Cyber), header gradients (Sunset, Ocean, Neon, Aurora), and entrance animations directly in WP Admin.

= 6.8.13 =
* Enhancement: Routed API gateway and AI-to-AI Agentic Commerce discovery manifests through `https://api.axelsson.graphics/v1/`.

= 6.8.12 =
* Enhancement: Improved mobile viewport responsiveness, theme color rendering, and browser storage compatibility in strict privacy modes.

= 6.8.11 =
* Feature: Added persistent visit session state across page navigations and improved contextual awareness.
* Enhancement: Added automatic direct cloud connection fallback for instant, uninterrupted chat responses across all web hosts.

= 6.8.10 =
* Feature: Enhanced Zero-Config Auto-Connect with automatic storefront self-healing and live custom persona/Q&A forwarding.
* Enhancement: Improved domain isolation and cloud synchronization speed.

= 6.8.9 =
* Feature: Added direct admin setting toggle for the 25-second Smart Cart/Checkout Nudge under Proactive Sales Triggers.
* Feature: Added 1-Click Custom Q&A AI Training box directly inside the admin settings page.
* Enhancement: General admin UI clarity and performance improvements.

= 6.8.8 =
* Feature: Zero-Config Auto-Connect on activation — automatically connects your website domain to your customized AI Agent, Client Slug, and Brand Theme Color with 1 click.
* Feature: Smart Cart Abandonment Nudge and context-prefilled WhatsApp support handoff.
* Enhancement: General stability, conversion attribution, and performance improvements.

= 6.8.7 =
* Feature: Interactive Mouse-Tracking Animated Mascot Eyes with real-time cursor tracking.
* Feature: Web Speech API Voice Input microphone transcription button in chat input bar.
* Feature: Automatic toggle button fallback to classic circular theme button when mascot animation is disabled.
* Enhancement: General UI responsiveness, smooth pupil physics, and accessibility improvements.

= 6.8.6 =
* Feature: Refactored admin settings panel for clean, streamlined configuration.
* Enhancement: General UI stability, performance optimizations, and cache-buster asset enqueue updates.

= 6.8.5 =
* Feature: Refined AI Persona & System Prompt configuration interface for clean, lightweight website integration.
* Value: Seamlessly customize system instructions for Gemini 2.5 Flash on your WordPress site.

= 6.8.4 =
* Feature: Added AI Sales Persona & Custom System Prompt settings with 4 instant persona presets (Pro Sales, Customer Support, Luxury Concierge, Playful).
* Feature: Improved storefront chat responsiveness with smooth multimodal visual search and instant product recommendations.
* Feature: Updated admin settings interface for cleaner configuration across desktop and mobile views.

= 6.8.3 =
* Feature: Refactored UI with Shadow DOM for 100% CSS encapsulation and zero theme conflicts.
* Feature: Added support for horizontal product carousels and smooth visual pagination.
* Feature: Added typing indicator animation ("Svarar...") and image attachment previews.
* Enhancement: General UI responsiveness and layout stability improvements.

= 6.7.20 =
* Feature: Integrated seamless white-label checkout and premium subscription management.
* Feature: Added support for quick-ask questions, custom contact info, and opening hours.
* Enhancement: Redesigned mobile experience with full-screen overlay for touch devices.
* Enhancement: Integrated WordPress Media Library for easy avatar and header image selection.

= 6.7.0 =
* Feature: Added Proactive Sales Triggers (Inactivity, Scroll Depth, Exit Intent).
* Feature: Multi-language support for Swedish, English, and German.
* Enhancement: Direct integration with Stripe checkout and automated onboarding tracking.

= 6.5.0 =
* Feature: Initial release of AxG AI Site Assistant.
* Feature: Secure AI proxy integration, custom theme styling, and polite fallbacks.

