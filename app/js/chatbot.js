(() => {
 const toggle=document.getElementById('bsChatToggle');
 const close=document.getElementById('bsChatClose');
 const win=document.getElementById('bsChatWindow');
 const form=document.getElementById('bsChatForm');
 const input=document.getElementById('bsChatInput');
 const messages=document.getElementById('bsChatMessages');
 if(!toggle||!win||!form||!input||!messages)return;
 const open=()=>{win.classList.add('bs-open');input.focus()};
 toggle.addEventListener('click',()=>win.classList.toggle('bs-open'));
 close.addEventListener('click',()=>win.classList.remove('bs-open'));
 function addMessage(text,who='bot',html=false){
   const el=document.createElement('div');el.className='bs-chat-message '+who;
   if(html)el.innerHTML=text;else el.textContent=text;
   messages.appendChild(el);messages.scrollTop=messages.scrollHeight;
 }
 function normalize(s){return s.toLocaleLowerCase('pt-BR').normalize('NFD').replace(/[\\u0300-\\u036f]/g,'')}
 async function answer(message){
   const m=normalize(message);
   if(/procedimento|servico|tratamento|preco|valor/.test(m)){
     try{
       const r=await fetch('/app/chatbot-resposta.php?tipo=procedimentos');
       const data=await r.json();
       if(data.ok&&data.items.length){
         const lines=data.items.slice(0,8).map(x=>'• '+x.nome+' — R$ '+Number(x.valor).toFixed(2).replace('.',',')).join('<br>');
         addMessage('Estes são alguns dos nossos procedimentos:<br>'+lines+'<br><br><a href="/app/app-cliente/procedimentos.php">Ver todos os procedimentos</a>', 'bot', true);
       }else addMessage('No momento não consegui carregar a lista de procedimentos. Você pode consultar a página de procedimentos.');
     }catch(e){addMessage('Não consegui consultar os procedimentos agora. Tente novamente em instantes.');}
   }else if(/agend|marcar|horario|reserv/.test(m)){
     addMessage('Para agendar, acesse a página de agendamento, escolha o procedimento, o profissional e um horário disponível. 🌿<br><a href="/app/app-cliente/agendar-procedimento.php">Ir para agendamento</a>','bot',true);
   }else if(/meus horario|meu agend|consulta|cancel/.test(m)){
     addMessage('Você pode consultar seus horários e acompanhar seus agendamentos na área de consulta. <br><a href="/app/app-cliente/consulta.php">Consultar agendamentos</a>','bot',true);
   }else if(/produto|carrinho|compr/.test(m)){
     addMessage('Você pode conferir nossos produtos e adicioná-los ao carrinho pela página de produtos. <br><a href="/app/app-cliente/produtos.php">Ver produtos</a>','bot',true);
   }else if(/contato|telefone|email|e-mail|suporte|endereco|localizacao/.test(m)){
     addMessage('Você pode falar com nossa equipe pelo telefone (11) 4436-2020 ou pelo e-mail BeautyScheduli@gmail.com. Também temos um <a href="/app/app-cliente/formulario.php">formulário de contato</a>.','bot',true);
   }else if(/oi|ola|bom dia|boa tarde|boa noite| tudo bem/.test(m)){
     addMessage('Olá! 💚 Estou aqui para ajudar com procedimentos, agendamentos, produtos e contato. O que você gostaria de saber?');
   }else if(/obrigad|valeu/.test(m)){
     addMessage('Por nada! 💚 Sempre que precisar, é só chamar.');
   }else{
     addMessage('Ainda não entendi muito bem. Posso ajudar com procedimentos, preços, agendamentos, consulta de horários, produtos ou contato. Tente me perguntar sobre um desses assuntos. 😊');
   }
 }
 async function send(value){
   const msg=value.trim();if(!msg)return;
   addMessage(msg,'user');input.value='';await answer(msg);
 }
 form.addEventListener('submit',e=>{e.preventDefault();send(input.value)});
 messages.addEventListener('click',e=>{const b=e.target.closest('[data-question]');if(b)send(b.dataset.question)});
 document.querySelectorAll('.bs-chat-quick [data-question]').forEach(b=>b.addEventListener('click',()=>send(b.dataset.question)));
})();