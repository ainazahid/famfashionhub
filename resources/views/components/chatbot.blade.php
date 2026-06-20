<!-- FAM Fashion Hub AI Chatbot Widget -->
<div id="fam-chatbot-container">
    <!-- Floating Toggle Button -->
    <button id="fam-chatbot-toggle" onclick="toggleChatbot()" aria-label="Open chat support">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <span class="chatbot-badge" id="unread-badge">1</span>
    </button>

    <!-- Chat Window -->
    <div id="fam-chatbot-window" class="chatbot-hidden">
        <!-- Header -->
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"></path>
                        <path d="M19 10v2a7 7 0 0 1-14 0v-2"></path>
                        <line x1="12" y1="19" x2="12" y2="22"></line>
                        <line x1="8" y1="22" x2="16" y2="22"></line>
                    </svg>
                </div>
                <div>
                    <h3>FAM StyleBot</h3>
                    <span class="status-dot"></span>
                    <small>AI Assistant • Online</small>
                </div>
            </div>
            <button class="chatbot-close" onclick="toggleChatbot()">✕</button>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" class="chatbot-messages">
            <div class="message bot-message">
                <div class="message-bubble">
                    <p>Assalam-o-Alaikum! 👋 Welcome to <strong>FAM Fashion Hub</strong></p>
                    <p>I'm your AI style assistant. I can help you with:</p>
                    <ul style="margin: 8px 0; padding-left: 18px;">
                        <li>🔍 Finding the perfect outfit</li>
                        <li>📏 Sizing guidance</li>
                        <li>💰 Budget-friendly picks</li>
                        <li>🚚 Order & delivery questions</li>
                        <li>✨ Styling advice</li>
                    </ul>
                </div>
                <span class="message-time">Just now</span>
            </div>

            <!-- Quick Action Chips -->
            <div class="quick-chips">
                <button class="chip" onclick="sendQuickMessage('Show me trending kurtas')">🔥 Trending Kurtas</button>
                <button class="chip" onclick="sendQuickMessage('What size should I order?')">📏 Size Guide</button>
                <button class="chip" onclick="sendQuickMessage('Track my order')">🚚 Track Order</button>
                <button class="chip" onclick="sendQuickMessage('Return policy')">🔄 Returns</button>
            </div>
        </div>

        <!-- Input Area -->
        <div class="chatbot-input-area">
            <div class="chatbot-input-wrapper">
                <input 
                    type="text" 
                    id="chatbot-input" 
                    placeholder="Ask about products, sizing, orders..." 
                    autocomplete="off"
                    onkeypress="handleKeyPress(event)"
                >
                <button id="chatbot-send" onclick="sendMessage()" disabled>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                </button>
            </div>
            <small class="chatbot-footer-text">Powered by AI • +92 12345 6789 for urgent help</small>
        </div>
    </div>
</div>

<style>
/* ============================================
   FAM Fashion Hub Chatbot Styles
   Colors matched to your screenshot:
   - Primary Yellow: #FDE68A / #FEF3C7
   - Magenta/Pink: #DB2777 / #BE185D
   - Dark Text: #1F2937
   - Cream Background: #FFFBEB
   ============================================ */

#fam-chatbot-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
}

/* Toggle Button */
#fam-chatbot-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #DB2777 0%, #BE185D 100%);
    color: white;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 20px rgba(219, 39, 119, 0.4);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

#fam-chatbot-toggle:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 30px rgba(219, 39, 119, 0.5);
}

.chatbot-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #F59E0B;
    color: white;
    font-size: 11px;
    font-weight: 700;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

/* Chat Window */
#fam-chatbot-window {
    width: 380px;
    height: 550px;
    background: #FFFBEB;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(251, 191, 36, 0.1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    position: absolute;
    bottom: 80px;
    right: 0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    transform-origin: bottom right;
}

.chatbot-hidden {
    opacity: 0;
    transform: scale(0.9) translateY(20px);
    pointer-events: none;
}

/* Header */
.chatbot-header {
    background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 2px solid #FCD34D;
}

.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chatbot-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #DB2777 0%, #BE185D 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    box-shadow: 0 2px 8px rgba(219, 39, 119, 0.3);
}

.chatbot-header-info h3 {
    color: #1F2937;
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
}

.chatbot-header-info small {
    color: #92400E;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #10B981;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 2px #FEF3C7, 0 0 0 4px rgba(16, 185, 129, 0.3);
    animation: blink 2s infinite;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}

.chatbot-close {
    background: rgba(255, 255, 255, 0.6);
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    color: #92400E;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.chatbot-close:hover {
    background: white;
    color: #DB2777;
    transform: rotate(90deg);
}

/* Messages Area */
.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    scroll-behavior: smooth;
}

.chatbot-messages::-webkit-scrollbar {
    width: 6px;
}

.chatbot-messages::-webkit-scrollbar-track {
    background: transparent;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: #FCD34D;
    border-radius: 3px;
}

/* Message Bubbles */
.message {
    display: flex;
    flex-direction: column;
    max-width: 85%;
    animation: messageSlide 0.3s ease;
}

@keyframes messageSlide {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.bot-message {
    align-self: flex-start;
}

.user-message {
    align-self: flex-end;
}

.message-bubble {
    padding: 12px 16px;
    border-radius: 18px;
    font-size: 14px;
    line-height: 1.5;
    color: #1F2937;
}

.bot-message .message-bubble {
    background: white;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 12px rgba(251, 191, 36, 0.15);
    border: 1px solid #FEF3C7;
}

.user-message .message-bubble {
    background: linear-gradient(135deg, #DB2777 0%, #BE185D 100%);
    color: white;
    border-bottom-right-radius: 4px;
    box-shadow: 0 2px 12px rgba(219, 39, 119, 0.25);
}

.message-time {
    font-size: 11px;
    color: #D97706;
    margin-top: 4px;
    padding: 0 4px;
}

.user-message .message-time {
    text-align: right;
    color: #F59E0B;
}

/* Quick Chips */
.quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 4px;
    padding: 0 4px;
}

.chip {
    background: white;
    border: 1.5px solid #FCD34D;
    color: #92400E;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
}

.chip:hover {
    background: linear-gradient(135deg, #DB2777 0%, #BE185D 100%);
    color: white;
    border-color: #BE185D;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(219, 39, 119, 0.2);
}

/* Typing Indicator */
.typing-indicator {
    display: flex;
    gap: 4px;
    padding: 16px;
    align-self: flex-start;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    background: #DB2777;
    border-radius: 50%;
    animation: typingBounce 1.4s infinite ease-in-out;
}

.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

@keyframes typingBounce {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
}

/* Input Area */
.chatbot-input-area {
    padding: 12px 16px 16px;
    background: white;
    border-top: 2px solid #FEF3C7;
}

.chatbot-input-wrapper {
    display: flex;
    gap: 10px;
    align-items: center;
    background: #FFFBEB;
    border: 2px solid #FDE68A;
    border-radius: 24px;
    padding: 4px 4px 4px 16px;
    transition: border-color 0.2s;
}

.chatbot-input-wrapper:focus-within {
    border-color: #DB2777;
    box-shadow: 0 0 0 3px rgba(219, 39, 119, 0.1);
}

#chatbot-input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 14px;
    color: #1F2937;
    outline: none;
    padding: 8px 0;
}

#chatbot-input::placeholder {
    color: #D97706;
}

#chatbot-send {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: #E5E7EB;
    color: #9CA3AF;
    cursor: not-allowed;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

#chatbot-send.active {
    background: linear-gradient(135deg, #DB2777 0%, #BE185D 100%);
    color: white;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(219, 39, 119, 0.3);
}

#chatbot-send.active:hover {
    transform: scale(1.1);
}

.chatbot-footer-text {
    display: block;
    text-align: center;
    color: #D97706;
    font-size: 11px;
    margin-top: 8px;
}

/* Error State */
.error-bubble {
    background: #FEF2F2 !important;
    border-color: #FECACA !important;
    color: #991B1B !important;
}

/* Mobile Responsive */
@media (max-width: 480px) {
    #fam-chatbot-window {
        width: calc(100vw - 32px);
        height: 70vh;
        right: -12px;
        bottom: 70px;
    }
    
    #fam-chatbot-toggle {
        width: 56px;
        height: 56px;
    }
}

/* Markdown styling inside bubbles */
.message-bubble strong { color: #BE185D; }
.message-bubble ul { margin: 8px 0; }
.message-bubble li { margin: 4px 0; }
.user-message .message-bubble strong { color: #FDE68A; }
</style>

<script>
(function() {
    let conversationHistory = [];
    const messagesContainer = document.getElementById('chatbot-messages');
    const inputField = document.getElementById('chatbot-input');
    const sendBtn = document.getElementById('chatbot-send');
    const unreadBadge = document.getElementById('unread-badge');

    // Input handling
    inputField.addEventListener('input', function() {
        const hasText = this.value.trim().length > 0;
        sendBtn.disabled = !hasText;
        sendBtn.classList.toggle('active', hasText);
    });

    window.handleKeyPress = function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    };

    window.toggleChatbot = function() {
        const window = document.getElementById('fam-chatbot-window');
        window.classList.toggle('chatbot-hidden');
        
        if (!window.classList.contains('chatbot-hidden')) {
            unreadBadge.style.display = 'none';
            inputField.focus();
        }
    };

    window.sendQuickMessage = function(text) {
        inputField.value = text;
        sendBtn.disabled = false;
        sendBtn.classList.add('active');
        sendMessage();
    };

    function addMessage(text, isUser = false, isError = false) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `message ${isUser ? 'user-message' : 'bot-message'}`;
        
        const bubble = document.createElement('div');
        bubble.className = 'message-bubble';
        if (isError) bubble.classList.add('error-bubble');
        bubble.innerHTML = formatMarkdown(text);
        
        const time = document.createElement('span');
        time.className = 'message-time';
        time.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        msgDiv.appendChild(bubble);
        msgDiv.appendChild(time);
        messagesContainer.appendChild(msgDiv);
        scrollToBottom();
    }

    function showTyping() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'typing-indicator';
        typingDiv.id = 'typing-indicator';
        typingDiv.innerHTML = '<span></span><span></span><span></span>';
        messagesContainer.appendChild(typingDiv);
        scrollToBottom();
    }

    function hideTyping() {
        const typing = document.getElementById('typing-indicator');
        if (typing) typing.remove();
    }

    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function formatMarkdown(text) {
        // Simple markdown formatting
        return text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.*?)\*/g, '<em>$1</em>')
            .replace(/`(.*?)`/g, '<code style="background:#FEF3C7;padding:2px 6px;border-radius:4px;">$1</code>')
            .replace(/\n/g, '<br>');
    }

    window.sendMessage = async function() {
        const text = inputField.value.trim();
        if (!text) return;

        // Add user message
        addMessage(text, true);
        conversationHistory.push({ role: 'user', content: text });
        
        // Clear input
        inputField.value = '';
        sendBtn.disabled = true;
        sendBtn.classList.remove('active');

        // Show typing
        showTyping();

        try {
            const response = await fetch('/api/chatbot/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    message: text,
                    history: conversationHistory
                })
            });

            hideTyping();

            const data = await response.json();

            if (data.success) {
                addMessage(data.reply);
                conversationHistory.push({ role: 'assistant', content: data.reply });
                
                // Keep history manageable
                if (conversationHistory.length > 20) {
                    conversationHistory = conversationHistory.slice(-20);
                }
            } else {
                addMessage(data.reply, false, true);
            }

        } catch (error) {
            hideTyping();
            addMessage('Oops! I am having trouble connecting right now. 📞 Please call +92 12345 6789 for immediate assistance, or try again shortly.', false, true);
        }
    };
})();
</script>
</div>