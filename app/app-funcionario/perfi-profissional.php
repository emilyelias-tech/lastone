<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beauty Schedule - Perfil Profissional</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #F4F2EA;
      color: #2B3324;
    }
    .font-serif-title {
      font-family: 'Playfair Display', serif;
    }
  </style>
</head>
<body class="flex min-h-screen antialiased">

  <!-- Sidebar Esquerda -->
  <aside class="w-64 bg-[#262E1D] text-[#E6E4DC] flex flex-col justify-between shrink-0">
    <div>
      <!-- Logo -->
      <div class="p-6 flex items-center gap-3">
        <div class="w-10 h-10 rounded-full border border-[#E6E4DC]/40 flex items-center justify-center font-serif-title italic text-sm tracking-wider text-white">
          BS
        </div>
        <div class="leading-tight">
          <div class="font-serif-title text-sm tracking-widest text-white font-semibold">BEAUTY</div>
          <div class="text-[10px] tracking-[0.2em] text-[#A8B09E] uppercase">Schedule</div>
        </div>
      </div>

      <!-- Navegação -->
      <nav class="mt-6 px-3 space-y-1.5 text-sm">
        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#C2C7BA] hover:bg-white/5 transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V10.5z"/>
          </svg>
          Início
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#C2C7BA] hover:bg-white/5 transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          Agenda
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#C2C7BA] hover:bg-white/5 transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
          </svg>
          Clientes
        </a>
        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#C2C7BA] hover:bg-white/5 transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/>
          </svg>
          Serviços
        </a>
        <!-- Item Ativo -->
        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#EAE6D7] text-[#262E1D] font-medium ring-2 ring-[#EAE6D7] ring-offset-2 ring-offset-[#262E1D]">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
          Perfil
        </a>
      </nav>
    </div>

    <!-- Rodapé Sidebar -->
    <div class="p-4 border-t border-white/10">
      <div class="flex items-center gap-3">
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=100&q=80" alt="Marina Lopes" class="w-9 h-9 rounded-full object-cover">
        <div>
          <div class="text-xs font-medium text-white">Marina Lopes</div>
          <div class="text-[11px] text-[#9CA394]">Administradora</div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Área Principal -->
  <div class="flex-1 flex flex-col">
    
    <!-- Barra Superior -->
    <header class="h-20 px-10 border-b border-[#E3DFD3] flex items-center justify-between bg-[#F6F4EC]">
      <!-- Toggle Cliente / Funcionário -->
      <div class="inline-flex items-center bg-[#ECE8DA] p-1 rounded-full border border-[#DFDACC]">
        <button class="px-4 py-1.5 rounded-full text-xs font-medium tracking-wider text-[#6D7365] hover:text-[#262E1D] transition">
          CLIENTE
        </button>
        <button class="px-4 py-1.5 rounded-full text-xs font-medium tracking-wider bg-[#3A432E] text-white shadow-sm">
          FUNCIONÁRIO
        </button>
      </div>

      <!-- Ações Direita -->
      <div class="flex items-center gap-4">
        <span class="text-[11px] tracking-wider text-[#6D7365] uppercase font-medium">Login Administrativo</span>
        <button class="w-9 h-9 rounded-full border border-[#DCD7C7] bg-white/60 flex items-center justify-center text-[#3A432E] hover:bg-white transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/>
          </svg>
        </button>
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=100&q=80" alt="Marina Lopes" class="w-9 h-9 rounded-full object-cover border border-[#DCD7C7]">
      </div>
    </header>

    <!-- Conteúdo -->
    <main class="flex-1 px-10 py-10 max-w-6xl w-full">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
          <span class="text-[11px] font-semibold tracking-[0.15em] text-[#7A8270] uppercase">Minha Conta</span>
          <h1 class="font-serif-title text-4xl text-[#262E1D] mt-1">Perfil profissional</h1>
          <p class="text-sm text-[#6D7365] mt-1.5">Atualize suas informações e preferências.</p>
        </div>
        <button type="submit" form="perfil-form" class="bg-[#3B442E] hover:bg-[#2E3623] text-white text-sm font-medium px-6 py-3 rounded-full transition shadow-sm self-start sm:self-auto">
          Salvar alterações
        </button>
      </div>

      <div class="bg-[#3B442E] rounded-2xl p-8 flex flex-col sm:flex-row items-center sm:items-center gap-6 mb-6 shadow-sm">
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=250&q=80" alt="Marina Lopes" class="w-24 h-24 rounded-full object-cover border-2 border-white/20 shrink-0">
        <div class="text-center sm:text-left">
          <h2 class="font-serif-title text-2xl text-white">Marina Lopes</h2>
          <p class="text-xs text-[#C8CFC0] mt-1">Esteticista · CRBM 00000</p>
          <button type="button" class="mt-4 px-5 py-2 rounded-full border border-white/30 text-xs text-white hover:bg-white/10 transition">
            Alterar foto
          </button>
        </div>
      </div>
      <form id="perfil-form" onsubmit="event.preventDefault(); alert('Alterações salvas!');" class="bg-[#FAF9F5] border border-[#E5E1D5] rounded-2xl p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <div>
            <label class="block text-xs font-medium text-[#5A6152] mb-2">Nome profissional</label>
            <input type="text" value="Marina Lopes" class="w-full px-4 py-3 rounded-xl border border-[#DFDACC] bg-[#F7F5EE] text-sm text-[#262E1D] focus:outline-none focus:border-[#3B442E]">
          </div>

          <!-- Especialidade -->
          <div>
            <label class="block text-xs font-medium text-[#5A6152] mb-2">Especialidade</label>
            <input type="text" value="Estética facial e corporal" class="w-full px-4 py-3 rounded-xl border border-[#DFDACC] bg-[#F7F5EE] text-sm text-[#262E1D] focus:outline-none focus:border-[#3B442E]">
          </div>

          <!-- Biografia -->
          <div>
            <label class="block text-xs font-medium text-[#5A6152] mb-2">Biografia</label>
            <textarea rows="4" class="w-full px-4 py-3 rounded-xl border border-[#DFDACC] bg-[#F7F5EE] text-sm text-[#262E1D] focus:outline-none focus:border-[#3B442E] resize-none">Especialista em cuidados personalizados e bem-estar.</textarea>
          </div>

          <!-- Horário de atendimento -->
          <div>
            <label class="block text-xs font-medium text-[#5A6152] mb-2">Horário de atendimento</label>
            <input type="text" value="Terça a sábado · 09h às 18h" class="w-full px-4 py-3 rounded-xl border border-[#DFDACC] bg-[#F7F5EE] text-sm text-[#262E1D] focus:outline-none focus:border-[#3B442E]">
          </div>

        </div>
      </form>
    </main>
  </div>

  <button class="fixed bottom-5 right-5 w-9 h-9 rounded-full bg-white border border-[#DCD7C7] shadow-md flex items-center justify-center text-[#3B442E] text-sm font-medium hover:bg-[#F4F2EA] transition">
    ?
  </button>

</body>
</html>