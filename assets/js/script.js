/* 
 * AxG AI Site Assistant - Frontend Script
 * Handles stateful chat proxies and floating window toggles
 * Enforces a strict 50 requests per day limit persistently (localStorage)
 */

let axSid = 'sess_' + Math.random().toString(36).substring(2, 10);

function axAdjustViewport() {
    const box = document.getElementById('ax-chat-box');
    if (box && box.style.display === 'flex' && window.innerWidth <= 480) {
        const vv = window.visualViewport;
        box.style.height = vv.height + 'px';
        box.style.top = vv.offsetTop + 'px';
        
        const logs = document.getElementById('ax-chat-logs');
        if (logs) {
            logs.scrollTop = logs.scrollHeight;
        }
    }
}

function axToggleChat() {
    const box = document.getElementById('ax-chat-box');
    const wrapper = document.getElementById('ax-chat-wrapper');
    const isOpening = box.style.display === 'none' || box.style.display === '';
    
    if (isOpening) {
        box.style.display = 'flex';
        if (window.innerWidth <= 480) {
            document.body.classList.add('ax-no-scroll');
            if (wrapper) wrapper.classList.add('ax-active');
            setTimeout(() => {
                const input = document.getElementById('ax-chat-input');
                if (input) input.focus();
                if (window.visualViewport) {
                    axAdjustViewport();
                }
            }, 100);
        } else {
            const input = document.getElementById('ax-chat-input');
            if (input) input.focus();
        }
    } else {
        box.style.display = 'none';
        if (window.innerWidth <= 480) {
            document.body.classList.remove('ax-no-scroll');
            if (wrapper) wrapper.classList.remove('ax-active');
            box.style.height = '';
            box.style.top = '';
        }
    }
}

function axSendQuickQuestion(btn) {
    const questionText = btn.textContent || btn.innerText;
    const input = document.getElementById('ax-chat-input');
    if (input) {
        input.value = questionText;
        axSendProxyMessage();
    }
}

function axParseMarkdown(text) {
    if (!text) return '';
    
    // Escape standard HTML tags for security
    let html = text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
        
    // 1. Bold: **text** -> <strong>text</strong>
    html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
    
    // 2. Italic: *text* -> <em>text</em>
    html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
    
    // 3. Links: [text](url) -> anchor tags
    html = html.replace(/\[(.*?)\]\((https?:\/\/.*?)\)/g, '<a href="$2" target="_blank" class="ax-chat-link" style="color: #06b6d4; text-decoration: underline; font-weight: bold;" rel="noopener noreferrer">$1</a>');
    
    // 4. Raw URLs -> clickable links (Safari-compatible masking logic, avoiding lookbehind)
    var tempLinks = [];
    html = html.replace(/<a [^>]*>.*?<\/a>/g, function(match) {
        tempLinks.push(match);
        return '___AX_LINK_PLACEHOLDER_' + (tempLinks.length - 1) + '___';
    });
    
    var urlRegex = /(https?:\/\/[^\s<]+)/g;
    html = html.replace(urlRegex, '<a href="$1" target="_blank" class="ax-chat-link" style="color: #06b6d4; text-decoration: underline; font-weight: bold;" rel="noopener noreferrer">$1</a>');
    
    html = html.replace(/___AX_LINK_PLACEHOLDER_(\d+)___/g, function(match, id) {
        return tempLinks[parseInt(id)];
    });
    
    // 5. Bullet lists
    html = html.replace(/^\s*\*\s+(.*?)$/gm, '• $1');
    
    // 6. Line breaks
    html = html.replace(/\n/g, '<br>');
    
    return html;
}

function axAppend(text, sender) {
    const logs = document.getElementById('ax-chat-logs');
    const div = document.createElement('div');
    div.className = 'ax-msg ax-' + sender;
    if (sender === 'user') {
        div.style.backgroundColor = axgai_settings.color_theme;
    }
    div.innerHTML = axParseMarkdown(text);
    logs.appendChild(div);
    logs.scrollTop = logs.scrollHeight;
}

async function axSendProxyMessage() {
    const input = document.getElementById('ax-chat-input');
    const msg = input.value.trim();
    if (!msg) return;
    
    // 50 REQUESTS PER DAY SECURE COST CONTROL (localStorage)
    const todayStr = new Date().toISOString().split('T')[0]; // Format: YYYY-MM-DD
    let lastDate = localStorage.getItem('ax_budget_date') || todayStr;
    let budget = parseInt(localStorage.getItem('ax_msg_budget') || '0');
    
    if (lastDate !== todayStr) {
        // New day! Reset budget
        budget = 0;
        localStorage.setItem('ax_budget_date', todayStr);
        localStorage.setItem('ax_msg_budget', '0');
    }
    
    if (budget >= 50) {
        let budget_error = "Du har nått gränsen på 50 testmeddelanden för idag för denna gratis-demo. Välkommen åter imorgon eller kontakta oss för att låsa upp fullversionen!";
        if (axgai_settings.language === 'en') {
            budget_error = "You have reached the daily limit of 50 messages for this demo bot. Please come back tomorrow or contact us to unlock the unlimited version!";
        } else if (axgai_settings.language === 'de') {
            budget_error = "Sie haben das tägliche Limit von 50 Nachrichten für diesen Demo-Bot erreicht. Bitte kommen Sie morgen wieder oder kontaktieren Sie uns!";
        }
        axAppend(budget_error, "bot");
        return;
    }
    
    axAppend(msg, 'user');
    input.value = '';
    localStorage.setItem('ax_msg_budget', (budget + 1).toString());
    
    const loader = document.createElement('div');
    loader.className = 'ax-msg ax-bot';
    loader.id = 'ax-loading';
    loader.textContent = '...';
    document.getElementById('ax-chat-logs').appendChild(loader);
    
    try {
        const response = await fetch('https://europe-west3-wp-vertex-chatbot.cloudfunctions.net/generate_demo_chatbot', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'chat-proxy',
                agent_id: axgai_settings.agent_id,
                message: msg,
                session_id: axSid,
                language: axgai_settings.language,
                slug: axgai_settings.slug,
                contact_email: axgai_settings.contact_email, // Safely pass custom contact email live!
                contact_info: axgai_settings.contact_info, // Dynamically pass contact info!
                opening_hours: axgai_settings.opening_hours // Dynamically pass opening hours!
            })
        });
        const data = await response.json();
        document.getElementById('ax-loading').remove();
        axAppend(data.reply || 'Inget svar.', 'bot');
    } catch (e) {
        document.getElementById('ax-loading').remove();
        axAppend('Anslutningsfel.', 'bot');
    }
}

// --- Section: Proactive Sales Triggers ---
function axTriggerProactive(message) {
    const box = document.getElementById('ax-chat-box');
    const wrapper = document.getElementById('ax-chat-wrapper');
    if (!box) return;
    
    // Check if chat is already open to avoid interrupting
    if (box.style.display === 'flex') return;

    // Check if logs already have user messages to avoid interrupting
    const logs = document.getElementById('ax-chat-logs');
    if (logs && logs.children.length > 1) return; // Standard has 1 default greeting msg

    // Open chat box
    box.style.display = 'flex';
    if (window.innerWidth <= 480) {
        document.body.classList.add('ax-no-scroll');
        if (wrapper) wrapper.classList.add('ax-active');
        if (window.visualViewport) {
            axAdjustViewport();
        }
    }
    const input = document.getElementById('ax-chat-input');
    if (input) input.focus();

    // Append the proactive greeting
    axAppend(message, 'bot');
}

document.addEventListener('DOMContentLoaded', () => {
    // Register Visual Viewport resize handlers for mobile virtual keyboards
    if (window.visualViewport) {
        window.visualViewport.addEventListener('resize', axAdjustViewport);
        window.visualViewport.addEventListener('scroll', axAdjustViewport);
    }

    // Check and initialize Proactive Sales Triggers
    const lang = axgai_settings.language || 'en';

    // A. Inactivity Trigger (45 seconds)
    if (parseInt(axgai_settings.trigger_inactivity, 10) === 1) {
        let inactivityTimer;
        let inactivity_greeting = "Hello! Do you need help finding anything today? Feel free to ask!";
        if (lang === 'sv') {
            inactivity_greeting = "Hej! Behöver du hjälp med att hitta något idag? Fråga mig gärna!";
        } else if (lang === 'de') {
            inactivity_greeting = "Hallo! Brauchen Sie Hilfe beim Finden von etwas heute? Fragen Sie mich gerne!";
        }

        const resetInactivityTimer = () => {
            clearTimeout(inactivityTimer);
            inactivityTimer = setTimeout(() => {
                axTriggerProactive(inactivity_greeting);
            }, 45000); // 45 seconds
        };

        // Reset on any user activity
        window.addEventListener('mousemove', resetInactivityTimer);
        window.addEventListener('keypress', resetInactivityTimer);
        window.addEventListener('scroll', resetInactivityTimer);
        window.addEventListener('click', resetInactivityTimer);
        resetInactivityTimer(); // Start the timer
    }

    // B. Deep Scroll Trigger (>75%)
    if (parseInt(axgai_settings.trigger_scroll, 10) === 1) {
        let scroll_greeting = "It looks like you're reading up! Let me know if you have any questions about our products, shipping, or returns.";
        if (lang === 'sv') {
            scroll_greeting = "Det ser ut som att du läser på! Säg till om du har några funderingar kring våra produkter, frakt eller villkor.";
        } else if (lang === 'de') {
            scroll_greeting = "Es sieht so aus, als ob Sie aufmerksam lesen! Lassen Sie mich wissen, wenn Sie Fragen zu unseren Produkten, dem Versand oder den Rücksendungen haben.";
        }

        const handleScrollTrigger = () => {
            const scrollPercent = (window.scrollY + window.innerHeight) / document.documentElement.scrollHeight;
            if (scrollPercent > 0.75) {
                axTriggerProactive(scroll_greeting);
                window.removeEventListener('scroll', handleScrollTrigger); // Trigger once per load
            }
        };
        window.addEventListener('scroll', handleScrollTrigger);
    }

    // C. Exit Intent Trigger
    if (parseInt(axgai_settings.trigger_exit, 10) === 1) {
        let exit_greeting = "Wait! Did you know you can get 10% off your first order? Ask me for a discount code and I'll hook you up!";
        if (lang === 'sv') {
            exit_greeting = "Vänta lite! Visste du att du kan få 10% rabatt på din beställning? Fråga mig om en rabattkod så fixar jag det!";
        } else if (lang === 'de') {
            exit_greeting = "Warten Sie mal! Wussten Sie, dass Sie 10% Rabatt auf Ihre Bestellung erhalten können? Fragen Sie mich nach einem Rabattcode!";
        }

        const handleExitIntent = (e) => {
            if (e.clientY < 10) { // Mouse leaves at the top boundary
                axTriggerProactive(exit_greeting);
                document.removeEventListener('mouseleave', handleExitIntent); // Trigger once per load
            }
        };
        document.addEventListener('mouseleave', handleExitIntent);
    }
});
