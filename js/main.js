document.addEventListener('DOMContentLoaded', () => {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotContainer = document.getElementById('chatbot-container');
    const closeChatbot = document.getElementById('close-chatbot');
    const sendMsg = document.getElementById('send-msg');
    const chatInput = document.querySelector('#chatbot-input input');
    const chatMessages = document.getElementById('chatbot-messages');

    // Toggle Chatbot
    chatbotToggle.addEventListener('click', () => {
        chatbotContainer.style.display = 'flex';
        chatbotToggle.style.display = 'none';
    });

    closeChatbot.addEventListener('click', () => {
        chatbotContainer.style.display = 'none';
        chatbotToggle.style.display = 'flex';
    });

    // Chatbot Logic
    const faqs = [
        { q: 'registro', a: 'Puedes registrar tu anteproyecto en el módulo de Control de Proyecto una vez inicies sesión.' },
        { q: 'requisitos', a: 'Necesitas: Servicio Social liberado, Actividades Complementarias, 80% de créditos y no tener cursos especiales.' },
        { q: 'carta', a: 'La carta provisional se solicita en el Departamento de Gestión Tecnológica y Vinculación.' },
        { q: 'tramites', a: 'Los trámites principales son: registro de anteproyecto, asignación de asesor y entregas mensuales.' },
        { q: 'horas', a: 'Debes cumplir 500 horas en un periodo de 4 a 6 meses.' },
        { q: 'servicio social', a: 'Sí, es obligatorio tener el Servicio Social 100% liberado antes de iniciar tus Residencias Profesionales.' },
        { q: 'créditos', a: 'Debes tener al menos el 80% de tus créditos aprobados para poder solicitar las Residencias.' },
        { q: 'especiales', a: 'No debes tener ningún curso especial pendiente al momento de iniciar el trámite.' }
    ];

    function addMessage(text, sender) {
        const msgDiv = document.createElement('div');
        msgDiv.style.marginBottom = '10px';
        msgDiv.style.padding = '8px';
        msgDiv.style.borderRadius = '5px';
        msgDiv.style.maxWidth = '80%';
        
        if (sender === 'user') {
            msgDiv.style.backgroundColor = '#e2e2e2';
            msgDiv.style.marginLeft = 'auto';
            msgDiv.textContent = text;
        } else {
            msgDiv.style.backgroundColor = '#003366';
            msgDiv.style.color = 'white';
            msgDiv.textContent = text;
        }
        
        chatMessages.appendChild(msgDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function handleChat() {
        const text = chatInput.value.toLowerCase().trim();
        if (text === '') return;

        addMessage(chatInput.value, 'user');
        chatInput.value = '';

        setTimeout(() => {
            let found = false;
            for (const faq of faqs) {
                if (text.includes(faq.q)) {
                    addMessage(faq.a, 'bot');
                    found = true;
                    break;
                }
            }
            if (!found) {
                addMessage('Lo siento, no entiendo tu pregunta. Prueba con palabras clave como: registro, requisitos, carta, trámites o horas.', 'bot');
            }
        }, 500);
    }

    sendMsg.addEventListener('click', handleChat);
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') handleChat();
    });
});
