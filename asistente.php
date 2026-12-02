<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistente Clínico Periodontal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #64748b;
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --text-light: #f8fafc;
            --text-gray: #cbd5e1;
            --accent: #38bdf8;
            --success: #22c55e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Header */
        header {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 10;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--accent);
        }

        .logo i {
            font-size: 1.5rem;
        }

        .status-badge {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--success);
        }

        /* Main Chat Area */
        main {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            scroll-behavior: smooth;
        }

        .message {
            max-width: 92%; /* Aumentado de 80% */
            display: flex;
            gap: 1rem;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.user {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.25rem;
        }

        .bot-avatar {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            box-shadow: 0 0 15px rgba(37, 99, 235, 0.3);
        }

        .user-avatar {
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-gray);
        }

        .message-content {
            padding: 1.25rem;
            border-radius: 1rem;
            background: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.05);
            line-height: 1.6;
            color: var(--text-gray);
            position: relative;
        }

        .user .message-content {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            border: none;
        }

        .user .message-content::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: -8px;
            width: 16px;
            height: 16px;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            clip-path: polygon(0 0, 0 100%, 100% 100%);
            border-radius: 0 0 0 4px;
        }

        .bot .message-content::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: -8px;
            width: 16px;
            height: 16px;
            background: var(--bg-card);
            clip-path: polygon(100% 0, 0 100%, 100% 100%);
            border-radius: 0 0 4px 0;
        }

        /* Markdown Styles in Chat */
        .message-content strong {
            color: var(--accent);
            font-weight: 600;
        }

        .user .message-content strong {
            color: white;
        }

        .message-content h3 {
            color: var(--text-light);
            margin: 1rem 0 0.5rem 0;
            font-size: 1.1rem;
        }

        .message-content ul {
            margin-left: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .message-content li {
            margin-bottom: 0.25rem;
        }

        /* Radiography Grid Styles */
        .radiografias-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .radiografia-card {
            background: rgba(15, 23, 42, 0.6);
            border-radius: 0.5rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.2s;
        }

        .radiografia-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent);
        }

        .radiografia-card-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            cursor: pointer;
        }

        .radiografia-card-body {
            padding: 0.75rem;
        }

        .radiografia-card-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .boton-accion {
            flex: 1;
            text-align: center;
            padding: 0.4rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            text-decoration: none;
            color: white;
            transition: opacity 0.2s;
        }

        .boton-ampliar { background: var(--primary); }
        .boton-descargar { background: var(--secondary); }
        .boton-accion:hover { opacity: 0.9; }

        /* Input Area */
        .input-area {
            padding: 1.5rem 2rem;
            background: var(--bg-card);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .input-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            background: var(--bg-dark);
            border-radius: 1rem;
            padding: 0.25rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: flex-end;
            transition: border-color 0.2s;
        }

        .input-container:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }

        textarea {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--text-light);
            padding: 1rem;
            min-height: 24px;
            max-height: 150px;
            resize: none;
            outline: none;
            font-size: 1rem;
            line-height: 1.5;
        }

        textarea::placeholder {
            color: var(--secondary);
        }

        button.send-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 0.75rem;
            margin: 0.25rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        button.send-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.05);
        }

        button.send-btn:disabled {
            background: var(--secondary);
            cursor: not-allowed;
            transform: none;
        }

        /* Loading Indicator */
        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 4px 8px;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: var(--text-gray);
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }

        @keyframes bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--bg-card);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <i class="fas fa-tooth"></i>
            <span>Periodontal AI Assistant</span>
        </div>
        <div class="status-badge">
            <div class="status-dot"></div>
            Base de Datos Conectada
        </div>
    </header>

    <main id="chat-messages">
        <!-- Mensaje de bienvenida -->
        <div class="message bot">
            <div class="avatar bot-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="message-content">
                <strong>¡Hola, Doctor! 👋</strong>
                <p>Soy tu asistente clínico inteligente. Estoy conectado a la base de datos de la clínica y listo para ayudarte.</p>
                <br>
                <p>Puedes preguntarme sobre:</p>
                <ul>
                    <li>Información de pacientes y expedientes</li>
                    <li>Historiales médicos y diagnósticos</li>
                    <li>Radiografías y estudios de imagen</li>
                    <li>Estadísticas de la clínica</li>
                </ul>
                <br>
                <p>¿En qué puedo asistirte hoy?</p>
            </div>
        </div>
    </main>

    <div class="input-area">
        <div class="input-container">
            <textarea id="user-input" placeholder="Escribe tu consulta sobre pacientes, diagnósticos o radiografías..." rows="1"></textarea>
            <button id="send-btn" class="send-btn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script>
        const chatMessages = document.getElementById('chat-messages');
        const userInput = document.getElementById('user-input');
        const sendBtn = document.getElementById('send-btn');

        // Auto-resize textarea
        userInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
            if (this.value === '') this.style.height = 'auto';
        });

        // Send on Enter (Shift+Enter for new line)
        userInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });

        sendBtn.addEventListener('click', sendMessage);

        async function sendMessage() {
            const question = userInput.value.trim();
            if (!question) return;

            // Add User Message
            addMessage(question, 'user');
            userInput.value = '';
            userInput.style.height = 'auto';
            userInput.disabled = true;
            sendBtn.disabled = true;

            // Show Loading
            const loadingId = addLoading();

            try {
                const response = await fetch('chatbot.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ question: question })
                });

                const data = await response.json();
                
                // Remove Loading
                document.getElementById(loadingId).remove();

                if (data.success) {
                    addMessage(data.response, 'bot', true);
                } else {
                    addMessage('❌ Lo siento, hubo un error al procesar tu consulta: ' + (data.message || 'Error desconocido'), 'bot');
                }

            } catch (error) {
                document.getElementById(loadingId).remove();
                addMessage('❌ Error de conexión. Por favor verifica que el servidor esté activo.', 'bot');
                console.error('Error:', error);
            }

            userInput.disabled = false;
            sendBtn.disabled = false;
            userInput.focus();
        }

        function addMessage(content, type, isHtml = false) {
            const msgDiv = document.createElement('div');
            msgDiv.className = `message ${type}`;
            
            const icon = type === 'user' ? '<i class="fas fa-user"></i>' : '<i class="fas fa-robot"></i>';
            const avatarClass = type === 'user' ? 'user-avatar' : 'bot-avatar';

            let msgContent = '';
            if (isHtml) {
                msgContent = content;
            } else {
                msgContent = content.replace(/\n/g, '<br>');
            }

            msgDiv.innerHTML = `
                <div class="avatar ${avatarClass}">
                    ${icon}
                </div>
                <div class="message-content">
                    ${msgContent}
                </div>
            `;

            chatMessages.appendChild(msgDiv);
            scrollToBottom();
        }

        function addLoading() {
            const id = 'loading-' + Date.now();
            const msgDiv = document.createElement('div');
            msgDiv.id = id;
            msgDiv.className = 'message bot';
            msgDiv.innerHTML = `
                <div class="avatar bot-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <div class="typing-indicator">
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                    </div>
                </div>
            `;
            chatMessages.appendChild(msgDiv);
            scrollToBottom();
            return id;
        }

        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    </script>
</body>
</html>
