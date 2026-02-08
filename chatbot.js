// Chatbot functionality
class Chatbot {
    constructor() {
        this.isOpen = false;
        this.init();
    }
    
    init() {
        this.createChatWindow();
        this.bindEvents();
    }
    
    createChatWindow() {
        const chatHTML = `
        <div id="chatbot-container" style="display: none;">
            <div class="card" style="width: 350px; height: 500px;">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-robot"></i> CargoConnect Assistant</h6>
                    <button class="btn btn-sm btn-light" onclick="chatbot.close()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="card-body p-0">
                    <div id="chat-messages" style="height: 350px; overflow-y: auto; padding: 15px;">
                        <div class="chat-bubble bot-msg">
                            Hello! I'm your CargoConnect assistant. How can I help you today?
                        </div>
                    </div>
                    <div class="card-footer p-0">
                        <div class="input-group">
                            <input type="text" id="chat-input" class="form-control border-0" 
                                   placeholder="Type your message..." onkeypress="if(event.keyCode==13) chatbot.sendMessage()">
                            <button class="btn btn-primary" onclick="chatbot.sendMessage()">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <button id="chatbot-toggle" class="btn btn-primary rounded-circle" 
                style="width: 60px; height: 60px; position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
            <i class="fas fa-robot fa-2x"></i>
        </button>
        `;
        
        document.body.insertAdjacentHTML('beforeend', chatHTML);
    }
    
    bindEvents() {
        document.getElementById('chatbot-toggle').addEventListener('click', () => this.toggle());
    }
    
    toggle() {
        this.isOpen = !this.isOpen;
        const container = document.getElementById('chatbot-container');
        const toggleBtn = document.getElementById('chatbot-toggle');
        
        if (this.isOpen) {
            container.style.display = 'block';
            toggleBtn.innerHTML = '<i class="fas fa-times fa-2x"></i>';
            document.getElementById('chat-input').focus();
        } else {
            container.style.display = 'none';
            toggleBtn.innerHTML = '<i class="fas fa-robot fa-2x"></i>';
        }
    }
    
    close() {
        this.isOpen = false;
        document.getElementById('chatbot-container').style.display = 'none';
        document.getElementById('chatbot-toggle').innerHTML = '<i class="fas fa-robot fa-2x"></i>';
    }
    
    sendMessage() {
        const input = document.getElementById('chat-input');
        const message = input.value.trim();
        
        if (!message) return;
        
        // Add user message
        this.addMessage(message, 'user');
        input.value = '';
        
        // Get bot response
        this.getBotResponse(message);
    }
    
    addMessage(text, sender) {
        const messagesDiv = document.getElementById('chat-messages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-bubble ${sender}-msg mb-2`;
        messageDiv.textContent = text;
        messagesDiv.appendChild(messageDiv);
        
        // Auto scroll to bottom
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }
    
    async getBotResponse(userMessage) {
        try {
            const response = await fetch('chatbot/chatbot.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'message=' + encodeURIComponent(userMessage)
            });
            
            const data = await response.json();
            setTimeout(() => {
                this.addMessage(data.response, 'bot');
            }, 500);
            
        } catch (error) {
            this.addMessage('Sorry, I encountered an error. Please try again.', 'bot');
        }
    }
}

// Initialize chatbot
const chatbot = new Chatbot();