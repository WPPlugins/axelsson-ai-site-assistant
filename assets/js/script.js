/* 
 * AxG AI Site Assistant - Frontend Script
 * Handles stateful chat proxies and floating window toggles
 * Enforces a strict 50 requests per day limit persistently (localStorage)
 */

let axSid = 'sess_' + Math.random().toString(36).substring(2, 10);

function axToggleChat() {
    const box = document.getElementById('ax-chat-box');
    box.style.display = box.style.display === 'none' ? 'flex' : 'none';
    
    // Focus input on open
    if (box.style.display === 'flex') {
        document.getElementById('ax-chat-input').focus();
    }
}

function axAppend(text, sender) {
    const logs = document.getElementById('ax-chat-logs');
    const div = document.createElement('div');
    div.className = 'ax-msg ax-' + sender;
    if (sender === 'user') {
        div.style.backgroundColor = axgai_settings.color_theme;
    }
    div.textContent = text;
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
                contact_email: axgai_settings.contact_email // Safely pass custom contact email live!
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
