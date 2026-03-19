<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer Support</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            padding: 20px;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
            padding: 50px 20px;
        }

        .main-content h1 {
            color: #495057;
            margin-bottom: 20px;
        }

        .main-content p {
            color: #6c757d;
            font-size: 1.1rem;
        }

        /* Chat Widget Styles */
        .chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }

        .chat-bubble {
            width: 60px;
            height: 60px;
            background: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
            transition: all 0.3s ease;
            margin-bottom: 10px;
        }

        .chat-bubble:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        .chat-bubble i {
            color: white;
            font-size: 24px;
        }

        .chat-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .chat-container {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 350px;
            height: 500px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: none;
            flex-direction: column;
            overflow: hidden;
            z-index: 9998;
        }

        .chat-container.show {
            display: flex;
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chat-header {
            background: #007bff;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .chat-header .status {
            display: flex;
            align-items: center;
            font-size: 12px;
            margin-top: 2px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #28a745;
            border-radius: 50%;
            margin-right: 5px;
        }

        .chat-controls {
            display: flex;
            gap: 10px;
        }

        .chat-controls button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.2s;
        }

        .chat-controls button:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            background: #f8f9fa;
        }

        .message {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .user-message {
            align-items: flex-end;
        }

        .assistant-message {
            align-items: flex-start;
        }

        .message-bubble {
            max-width: 80%;
            padding: 10px 14px;
            border-radius: 18px;
            word-wrap: break-word;
            font-size: 14px;
            line-height: 1.4;
        }

        .user-message .message-bubble {
            background: #007bff;
            color: white;
            border-bottom-right-radius: 4px;
        }

        .assistant-message .message-bubble {
            background: white;
            color: #495057;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .message-info {
            font-size: 11px;
            color: #6c757d;
            margin-top: 4px;
            padding: 0 5px;
        }

        .user-message .message-info {
            text-align: right;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 10px 14px;
            background: white;
            border-radius: 18px;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            width: fit-content;
        }

        .typing-indicator span {
            width: 6px;
            height: 6px;
            background: #6c757d;
            border-radius: 50%;
            animation: typing 1s infinite ease-in-out;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.4;
            }
            30% {
                transform: translateY(-8px);
                opacity: 1;
            }
        }

        .faq-match {
            background: #fff3cd;
            border-radius: 8px;
            padding: 6px 10px;
            margin-top: 6px;
            font-size: 11px;
            color: #856404;
            border-left: 2px solid #ffc107;
        }

        .chat-input-container {
            padding: 15px;
            background: white;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        #message-input {
            flex: 1;
            border: 1px solid #dee2e6;
            border-radius: 20px;
            padding: 8px 15px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        #message-input:focus {
            border-color: #007bff;
        }

        #send-button {
            background: #007bff;
            color: white;
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        #send-button:hover:not(:disabled) {
            background: #0056b3;
        }

        #send-button:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .chat-container {
                width: calc(100vw - 40px);
                right: 20px;
                left: 20px;
                height: 60vh;
            }
        }
    </style>
</head>
<body>
    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <h1>Welcome to Our Website</h1>
            <p class="lead">We're here to help! Click the chat bubble in the bottom right corner to get started.</p>
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="bi bi-clock-history text-primary" style="font-size: 2rem;"></i>
                            <h5 class="card-title mt-3">24/7 Support</h5>
                            <p class="card-text">Get help anytime with our AI-powered assistant.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="bi bi-lightning text-primary" style="font-size: 2rem;"></i>
                            <h5 class="card-title mt-3">Instant Responses</h5>
                            <p class="card-text">Quick answers to your frequently asked questions.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="bi bi-shield-check text-primary" style="font-size: 2rem;"></i>
                            <h5 class="card-title mt-3">Secure & Private</h5>
                            <p class="card-text">Your conversations are safe and confidential.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Widget -->
    <div class="chat-widget">
        <div class="chat-bubble" id="chat-toggle">
            <i class="bi bi-chat-text"></i>
            <span class="chat-notification" id="notification-badge" style="display: none;">1</span>
        </div>
    </div>
    
    <div class="chat-container" id="chat-container">
        <div class="chat-header">
            <div>
                <h5>FAQ Chat Assistant</h5>
                <div class="status">
                    <span class="status-dot"></span>
                    <span>Online</span>
                </div>
            </div>
            <div class="chat-controls">
                <button id="minimize-button">
                    <i class="bi bi-dash"></i>
                </button>
                <button id="close-button">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>

        <div class="chat-messages" id="chat-messages">
            <div class="message assistant-message">
                <div class="message-bubble">
                    Hello! I'm your FAQ assistant. You can ask me about our business hours, location, or how to contact support. What would you like to know?
                </div>
                <div class="message-info">Assistant • Just now</div>
            </div>
        </div>

        <div class="chat-input-container">
            <input 
                type="text" 
                id="message-input" 
                placeholder="Type your question here..."
            >
            <button id="send-button">
                <i class="bi bi-send"></i>
            </button>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const chatContainer = $('#chat-container');
            const chatToggle = $('#chat-toggle');
            const closeButton = $('#close-button');
            const minimizeButton = $('#minimize-button');
            const messageInput = $('#message-input');
            const sendButton = $('#send-button');
            const chatMessages = $('#chat-messages');
            const notificationBadge = $('#notification-badge');
            
            let isProcessing = false;
            let isFirstMessage = true;

            // Toggle chat widget
            chatToggle.on('click', function() {
                chatContainer.toggleClass('show');
                if (chatContainer.hasClass('show')) {
                    notificationBadge.hide();
                    messageInput.focus();
                }
            });

            // Close chat widget
            closeButton.on('click', function() {
                chatContainer.removeClass('show');
            });

            // Minimize chat widget
            minimizeButton.on('click', function() {
                chatContainer.removeClass('show');
                if (!isFirstMessage) {
                    notificationBadge.show();
                }
            });

            // Send message on Enter key
            messageInput.on('keypress', function(e) {
                if (e.which === 13 && !isProcessing) {
                    sendMessage();
                }
            });

            // Send message on button click
            sendButton.on('click', sendMessage);

            function sendMessage() {
                const message = messageInput.val().trim();
                
                if (!message || isProcessing) {
                    return;
                }
                
                // Add user message
                addMessage(message, true);
                messageInput.val('');
                
                // Show typing indicator
                isProcessing = true;
                sendButton.prop('disabled', true);
                showTypingIndicator();
                
                // Send to backend
                $.ajax({
                    url: '/api/chat',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        message: message
                    },
                    success: function(data) {
                        removeTypingIndicator();
                        
                        if (data.success) {
                            addMessage(
                                data.response, 
                                false,
                                data.matched_faq ? `📚 Matched FAQ: "${data.matched_faq}" (Similarity: ${(data.similarity * 100).toFixed(1)}%)` : null
                            );
                        } else {
                            addMessage('Sorry, something went wrong. Please try again.', false);
                            console.error('Error:', data.error);
                        }
                    },
                    error: function(xhr, status, error) {
                        removeTypingIndicator();
                        addMessage('Network error. Please check your connection.', false);
                        console.error('Error:', error);
                    },
                    complete: function() {
                        isProcessing = false;
                        sendButton.prop('disabled', false);
                        messageInput.focus();
                        isFirstMessage = false;
                    }
                });
            }

            function addMessage(message, isUser = false, debug = null) {
                const messageDiv = $('<div>').addClass(`message ${isUser ? 'user-message' : 'assistant-message'}`);
                
                const bubble = $('<div>').addClass('message-bubble').text(message);
                messageDiv.append(bubble);
                
                if (debug && !isUser) {
                    const debugDiv = $('<div>').addClass('faq-match').text(debug);
                    messageDiv.append(debugDiv);
                }
                
                const infoDiv = $('<div>').addClass('message-info').text(`${isUser ? 'You' : 'Assistant'} • ${new Date().toLocaleTimeString()}`);
                messageDiv.append(infoDiv);
                
                chatMessages.append(messageDiv);
                chatMessages.scrollTop(chatMessages[0].scrollHeight);
            }

            function showTypingIndicator() {
                const indicator = $('<div>').addClass('message assistant-message').attr('id', 'typing-indicator');
                const bubble = $('<div>').addClass('typing-indicator');
                
                for (let i = 0; i < 3; i++) {
                    bubble.append('<span></span>');
                }
                
                indicator.append(bubble);
                chatMessages.append(indicator);
                chatMessages.scrollTop(chatMessages[0].scrollHeight);
            }

            function removeTypingIndicator() {
                $('#typing-indicator').remove();
            }

            // Focus input when chat is opened
            chatContainer.on('shown', function() {
                messageInput.focus();
            });
        });
    </script>
</body>
</html>