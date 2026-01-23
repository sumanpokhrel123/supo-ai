<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supo AI Chat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --success: #4cc9f0;
            --error: #f72585;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            height: 85vh;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
            border-radius: var(--radius);
            overflow: hidden;
            background-color: white;
        }

        .header {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            font-size: 28px;
            color: var(--success);
        }

        .logo-text h1 {
            font-size: 22px;
            font-weight: 700;
        }

        .logo-text p {
            font-size: 13px;
            opacity: 0.9;
            margin-top: 3px;
        }

        .status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            background-color: rgba(255, 255, 255, 0.15);
            padding: 8px 15px;
            border-radius: 50px;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            background-color: #4ade80;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .chat-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-messages {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
            background-color: #fafafa;
        }

        .message {
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .user-message {
            flex-direction: row-reverse;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .user-avatar {
            background-color: var(--primary);
            color: white;
        }

        .bot-avatar {
            background-color: var(--secondary);
            color: white;
        }

        .message-content {
            max-width: 70%;
            padding: 15px 20px;
            border-radius: var(--radius);
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .user-message .message-content {
            background-color: var(--primary);
            color: white;
            border-top-right-radius: 4px;
        }

        .bot-message .message-content {
            background-color: white;
            color: var(--dark);
            border-top-left-radius: 4px;
            border: 1px solid var(--light-gray);
        }

        .message-content p {
            line-height: 1.5;
        }

        .message-time {
            font-size: 11px;
            margin-top: 8px;
            opacity: 0.7;
        }

        .user-message .message-time {
            text-align: right;
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 15px 20px;
            background-color: white;
            border-radius: var(--radius);
            border: 1px solid var(--light-gray);
            width: fit-content;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background-color: var(--gray);
            border-radius: 50%;
            animation: typingAnimation 1.5s infinite ease-in-out;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingAnimation {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-8px); }
        }

        .input-container {
            border-top: 1px solid var(--light-gray);
            padding: 20px;
            background-color: white;
        }

        .input-form {
            display: flex;
            gap: 15px;
        }

        .message-input {
            flex: 1;
            padding: 15px 20px;
            border: 1px solid var(--light-gray);
            border-radius: 50px;
            font-size: 16px;
            outline: none;
            transition: var(--transition);
        }

        .message-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .send-button {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 20px;
        }

        .send-button:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .send-button:disabled {
            background-color: var(--gray);
            cursor: not-allowed;
            transform: none;
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .control-btn {
            background-color: var(--light-gray);
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .control-btn:hover {
            background-color: #ddd;
        }

        .welcome-message {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray);
        }

        .welcome-message i {
            font-size: 48px;
            margin-bottom: 20px;
            color: var(--primary);
            opacity: 0.7;
        }

        .welcome-message h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .welcome-message p {
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto 20px;
            line-height: 1.6;
        }

        .example-prompts {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .prompt-btn {
            background-color: white;
            border: 1px solid var(--light-gray);
            border-radius: 50px;
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
        }

        .prompt-btn:hover {
            background-color: var(--light-gray);
            transform: translateY(-2px);
        }

        .footer {
            text-align: center;
            padding: 15px;
            font-size: 13px;
            color: var(--gray);
            border-top: 1px solid var(--light-gray);
            background-color: white;
        }

        .error-message {
            background-color: rgba(247, 37, 133, 0.1) !important;
            border: 1px solid rgba(247, 37, 133, 0.3) !important;
        }

        @media (max-width: 768px) {
            .container {
                height: 95vh;
            }
            
            .header {
                padding: 15px 20px;
            }
            
            .logo-text h1 {
                font-size: 18px;
            }
            
            .chat-messages {
                padding: 15px;
            }
            
            .message-content {
                max-width: 85%;
            }
            
            .example-prompts {
                flex-direction: column;
                align-items: center;
            }
        }

        @media (max-width: 480px) {
            .message-input {
                font-size: 14px;
                padding: 12px 15px;
            }
            
            .send-button {
                width: 50px;
                height: 50px;
            }
            
            .input-container {
                padding: 15px;
            }
            
            .message-content {
                max-width: 90%;
                padding: 12px 15px;
            }
            
            .controls {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="logo-text">
                    <h1>Supo AI</h1>
                    <p>Powered by advanced AI language model</p>
                </div>
            </div>
            <div class="status">
                <div class="status-dot"></div>
                <span>Online & Ready</span>
            </div>
        </div>
        
        <div class="chat-container">
            <div class="chat-messages" id="chatMessages">
                <div class="welcome-message">
                    <i class="fas fa-comments"></i>
                    <h2>Welcome to Supo AI Chat</h2>
                    <p>This interface connects to your chat.php backend. You can ask questions, get help with coding, brainstorm ideas, or just have a conversation.</p>
                    <p>Try one of these example prompts or type your own message:</p>
                    
                    <div class="example-prompts">
                        <button class="prompt-btn" data-prompt="Explain quantum computing in simple terms">Explain quantum computing</button>
                        <button class="prompt-btn" data-prompt="Write a Python function to calculate Fibonacci numbers">Fibonacci in Python</button>
                        <button class="prompt-btn" data-prompt="What are the benefits of renewable energy?">Renewable energy benefits</button>
                        <button class="prompt-btn" data-prompt="Create a simple HTML form with validation">HTML form with validation</button>
                    </div>
                </div>
            </div>
            
            <div class="input-container">
                <form class="input-form" id="messageForm">
                    <input type="text" class="message-input" id="messageInput" placeholder="Type your message here..." autocomplete="off" required>
                    <button type="submit" class="send-button" id="sendButton">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
                
                <div class="controls">
                    <button class="control-btn" id="clearChat">
                        <i class="fas fa-trash"></i> Clear Chat
                    </button>
                    <button class="control-btn" id="copyChat">
                        <i class="fas fa-copy"></i> Copy Chat
                    </button>
                    <button class="control-btn" id="darkModeToggle">
                        <i class="fas fa-moon"></i> Dark Mode
                    </button>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Supo AI Chat Interface | Messages are processed by PHP backend</p>
        </div>
    </div>

    <script>
        // DOM Elements
        const chatMessages = document.getElementById('chatMessages');
        const messageForm = document.getElementById('messageForm');
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const clearChatBtn = document.getElementById('clearChat');
        const copyChatBtn = document.getElementById('copyChat');
        const darkModeToggle = document.getElementById('darkModeToggle');
        const promptButtons = document.querySelectorAll('.prompt-btn');
        
        // State
        let isDarkMode = false;
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadChatHistory();
            messageInput.focus();
            
            // Reattach event listeners to any existing prompt buttons
            document.querySelectorAll('.prompt-btn').forEach(button => {
                button.addEventListener('click', function() {
                    messageInput.value = this.getAttribute('data-prompt');
                    messageInput.focus();
                });
            });
        });
        
        // Send message
        messageForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const message = messageInput.value.trim();
            if (!message) return;
            
            addMessageToChat(message, 'user');
            messageInput.value = '';
            sendButton.disabled = true;
            showTypingIndicator();
            
            try {
                // Send to API endpoint - IMPORTANT: Changed from '/api/chat.php' to 'chat.php'
                const response = await fetch('chat.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ message: message })
                });
                
                const data = await response.json();
                removeTypingIndicator();
                
                if (data.status === 'error') {
                    addMessageToChat(`Error: ${data.message}`, 'bot', true);
                } else {
                    // Try to get response from various possible fields
                    const botResponse = data.response || data.message || data.content || 
                                      data.choices?.[0]?.message?.content || 
                                      data.choices?.[0]?.text || 
                                      JSON.stringify(data);
                    addMessageToChat(botResponse, 'bot');
                }
            } catch (error) {
                removeTypingIndicator();
                addMessageToChat(`Sorry, there was an error: ${error.message}`, 'bot', true);
                console.error('Error:', error);
            }
            
            sendButton.disabled = false;
            saveChatHistory();
        });
        
        // Add message to chat
        function addMessageToChat(message, sender, isError = false) {
            const welcomeMessage = document.querySelector('.welcome-message');
            if (welcomeMessage && sender === 'user') {
                welcomeMessage.remove();
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}-message`;
            
            const avatarDiv = document.createElement('div');
            avatarDiv.className = `avatar ${sender}-avatar`;
            
            const avatarIcon = document.createElement('i');
            avatarIcon.className = sender === 'user' ? 'fas fa-user' : 'fas fa-robot';
            avatarDiv.appendChild(avatarIcon);
            
            const contentDiv = document.createElement('div');
            contentDiv.className = 'message-content';
            
            if (isError) {
                contentDiv.classList.add('error-message');
            }
            
            const messageText = document.createElement('p');
            messageText.textContent = message;
            
            const messageTime = document.createElement('div');
            messageTime.className = 'message-time';
            messageTime.textContent = getCurrentTime();
            
            contentDiv.appendChild(messageText);
            contentDiv.appendChild(messageTime);
            
            if (sender === 'user') {
                messageDiv.appendChild(contentDiv);
                messageDiv.appendChild(avatarDiv);
            } else {
                messageDiv.appendChild(avatarDiv);
                messageDiv.appendChild(contentDiv);
            }
            
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        // Show typing indicator
        function showTypingIndicator() {
            const typingDiv = document.createElement('div');
            typingDiv.className = 'message bot-message';
            typingDiv.id = 'typingIndicator';
            
            const avatarDiv = document.createElement('div');
            avatarDiv.className = 'avatar bot-avatar';
            
            const avatarIcon = document.createElement('i');
            avatarIcon.className = 'fas fa-robot';
            avatarDiv.appendChild(avatarIcon);
            
            const contentDiv = document.createElement('div');
            contentDiv.className = 'typing-indicator';
            
            for (let i = 0; i < 3; i++) {
                const dot = document.createElement('div');
                dot.className = 'typing-dot';
                contentDiv.appendChild(dot);
            }
            
            typingDiv.appendChild(avatarDiv);
            typingDiv.appendChild(contentDiv);
            
            chatMessages.appendChild(typingDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        // Remove typing indicator
        function removeTypingIndicator() {
            const typingIndicator = document.getElementById('typingIndicator');
            if (typingIndicator) {
                typingIndicator.remove();
            }
        }
        
        // Get current time
        function getCurrentTime() {
            const now = new Date();
            return `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;
        }
        
        // Clear chat
        clearChatBtn.addEventListener('click', function() {
            if (chatMessages.children.length > 0 && confirm('Are you sure you want to clear the chat?')) {
                chatMessages.innerHTML = '';
                
                const welcomeMessageHTML = `
                    <div class="welcome-message">
                        <i class="fas fa-comments"></i>
                        <h2>Welcome to Supo AI Chat</h2>
                        <p>This interface connects to your chat.php backend. You can ask questions, get help with coding, brainstorm ideas, or just have a conversation.</p>
                        <p>Try one of these example prompts or type your own message:</p>
                        
                        <div class="example-prompts">
                            <button class="prompt-btn" data-prompt="Explain quantum computing in simple terms">Explain quantum computing</button>
                            <button class="prompt-btn" data-prompt="Write a Python function to calculate Fibonacci numbers">Fibonacci in Python</button>
                            <button class="prompt-btn" data-prompt="What are the benefits of renewable energy?">Renewable energy benefits</button>
                            <button class="prompt-btn" data-prompt="Create a simple HTML form with validation">HTML form with validation</button>
                        </div>
                    </div>
                `;
                
                chatMessages.innerHTML = welcomeMessageHTML;
                
                document.querySelectorAll('.prompt-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        messageInput.value = this.getAttribute('data-prompt');
                        messageInput.focus();
                    });
                });
                
                localStorage.removeItem('supoai_chat_history');
            }
        });
        
        // Copy chat to clipboard
        copyChatBtn.addEventListener('click', function() {
            const messages = chatMessages.querySelectorAll('.message');
            if (messages.length === 0) {
                alert('No messages to copy!');
                return;
            }
            
            let chatText = 'Supo AI Chat History\n\n';
            
            messages.forEach(message => {
                if (message.id === 'typingIndicator') return;
                
                const sender = message.classList.contains('user-message') ? 'User' : 'AI';
                const content = message.querySelector('.message-content p').textContent;
                const time = message.querySelector('.message-time').textContent;
                
                chatText += `${sender} (${time}): ${content}\n\n`;
            });
            
            navigator.clipboard.writeText(chatText)
                .then(() => {
                    const originalText = copyChatBtn.innerHTML;
                    copyChatBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                    
                    setTimeout(() => {
                        copyChatBtn.innerHTML = originalText;
                    }, 2000);
                })
                .catch(err => {
                    console.error('Failed to copy: ', err);
                    alert('Failed to copy chat to clipboard.');
                });
        });
        
        // Dark mode toggle
        darkModeToggle.addEventListener('click', function() {
            isDarkMode = !isDarkMode;
            
            if (isDarkMode) {
                document.body.style.background = 'linear-gradient(135deg, #1a1a2e 0%, #16213e 100%)';
                document.querySelector('.container').style.backgroundColor = '#0f3460';
                document.querySelector('.chat-messages').style.backgroundColor = '#1a1a2e';
                document.querySelector('.chat-messages').style.color = '#e6e6e6';
                
                // Update all existing bot messages
                document.querySelectorAll('.bot-message .message-content').forEach(el => {
                    el.style.backgroundColor = '#16213e';
                    el.style.color = '#e6e6e6';
                    el.style.borderColor = '#1e3a5f';
                });
                
                darkModeToggle.innerHTML = '<i class="fas fa-sun"></i> Light Mode';
            } else {
                document.body.style.background = 'linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%)';
                document.querySelector('.container').style.backgroundColor = 'white';
                document.querySelector('.chat-messages').style.backgroundColor = '#fafafa';
                document.querySelector('.chat-messages').style.color = 'inherit';
                
                // Reset all existing bot messages
                document.querySelectorAll('.bot-message .message-content').forEach(el => {
                    el.style.backgroundColor = 'white';
                    el.style.color = 'var(--dark)';
                    el.style.borderColor = 'var(--light-gray)';
                });
                
                darkModeToggle.innerHTML = '<i class="fas fa-moon"></i> Dark Mode';
            }
        });
        
        // Example prompt buttons
        promptButtons.forEach(button => {
            button.addEventListener('click', function() {
                messageInput.value = this.getAttribute('data-prompt');
                messageInput.focus();
            });
        });
        
        // Save chat history
        function saveChatHistory() {
            const messages = [];
            const messageElements = chatMessages.querySelectorAll('.message');
            
            messageElements.forEach(element => {
                if (element.id === 'typingIndicator') return;
                
                const isUser = element.classList.contains('user-message');
                const content = element.querySelector('.message-content p').textContent;
                const time = element.querySelector('.message-time').textContent;
                
                messages.push({
                    sender: isUser ? 'user' : 'bot',
                    content: content,
                    time: time
                });
            });
            
            localStorage.setItem('supoai_chat_history', JSON.stringify(messages));
        }
        
        // Load chat history
        function loadChatHistory() {
            const savedChat = localStorage.getItem('supoai_chat_history');
            
            if (savedChat) {
                const messages = JSON.parse(savedChat);
                
                const welcomeMessage = document.querySelector('.welcome-message');
                if (welcomeMessage && messages.length > 0) {
                    welcomeMessage.remove();
                }
                
                messages.forEach(msg => {
                    addMessageToChat(msg.content, msg.sender);
                });
                
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }
    </script>
</body>
</html>