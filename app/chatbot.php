<link rel="stylesheet" href="/app/css/chatbot.css">
<div class="bs-chatbot" id="bsChatbot">
    <button class="bs-chat-toggle" id="bsChatToggle" type="button" aria-label="Abrir assistente virtual">
        <span class="bs-chat-toggle-icon">✿</span>
        <span class="bs-chat-toggle-text">Precisa de ajuda?</span>
    </button>
    <section class="bs-chat-window" id="bsChatWindow" aria-label="Assistente Beauty">
        <header class="bs-chat-header">
            <div class="bs-chat-avatar">✿</div>
            <div class="bs-chat-heading">
                <strong>Assistente Beauty</strong>
                <small>Beauty Schedule · online</small>
            </div>
            <button class="bs-chat-close" id="bsChatClose" type="button" aria-label="Fechar chat">×</button>
        </header>
        <div class="bs-chat-messages" id="bsChatMessages" aria-live="polite">
            <div class="bs-chat-message bot">Olá! 🌿 Sou a assistente virtual do Beauty Schedule. Como posso ajudar você hoje?</div>
            <div class="bs-chat-quick">
                <button type="button" data-question="Quais procedimentos vocês oferecem?">Procedimentos</button>
                <button type="button" data-question="Como faço um agendamento?">Agendamento</button>
                <button type="button" data-question="Como vejo meus agendamentos?">Meus horários</button>
                <button type="button" data-question="Como entro em contato?">Contato</button>
            </div>
        </div>
        <form class="bs-chat-form" id="bsChatForm">
            <input id="bsChatInput" type="text" maxlength="300" placeholder="Digite sua mensagem..." autocomplete="off" aria-label="Sua mensagem">
            <button type="submit" aria-label="Enviar mensagem">➤</button>
        </form>
        <div class="bs-chat-footer">Assistente virtual · Respostas automáticas</div>
    </section>
</div>
<script src="/app/js/chatbot.js" defer></script>
