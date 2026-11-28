<?php require __DIR__ . '/includes/auth.php'; exigir_admin(); ?>
<?php
$pageTitle = 'Criar conta — Cuidar+';
$bodyAttrs = 'class="bg-background text-on-surface font-body antialiased flex flex-col min-h-screen"';
include __DIR__ . '/includes/header.php';
?>
<main class="flex-1 flex items-center justify-center px-4 py-10">
  <div class="w-full max-w-md bg-white rounded-2xl shadow p-6 flex flex-col gap-4">
    <div class="flex flex-col items-center gap-2 text-center">
      <img src="assets/logo-cuidar-mais.png" alt="Cuidar+" class="h-12 w-auto"/>
      <h1 class="text-2xl font-extrabold text-on-surface">Criar conta de cuidadora</h1>
      <p class="text-sm text-on-surface-variant">Cadastre o acesso para gerenciar a rotina das crianças.</p>
    </div>
    <form id="signupForm" class="flex flex-col gap-4" onsubmit="event.preventDefault(); handleSignupSubmit();">
      <div class="flex flex-col gap-1">
        <label class="text-sm font-semibold text-on-surface" for="nomeInput">Nome completo</label>
        <input id="nomeInput" type="text" required class="w-full h-12 px-4 rounded-[14px] border border-gray-200 bg-surface text-on-surface outline-none focus:shadow-[0_0_0_2px_#2BA5A5]" placeholder="Ex: Claudia Souza"/>
      </div>
      <div class="flex flex-col gap-1">
        <label class="text-sm font-semibold text-on-surface" for="emailInput">E-mail</label>
        <input id="emailInput" type="email" required class="w-full h-12 px-4 rounded-[14px] border border-gray-200 bg-surface text-on-surface outline-none focus:shadow-[0_0_0_2px_#2BA5A5]" placeholder="voce@email.com"/>
      </div>
      <div class="flex flex-col gap-1">
        <label class="text-sm font-semibold text-on-surface" for="passwordInput">Senha (mínimo 6 caracteres)</label>
        <input id="passwordInput" type="password" required minlength="6" class="w-full h-12 px-4 rounded-[14px] border border-gray-200 bg-surface text-on-surface outline-none focus:shadow-[0_0_0_2px_#2BA5A5]" placeholder="••••••••"/>
      </div>
      <div class="flex flex-col gap-1">
        <label class="text-sm font-semibold text-on-surface" for="tipoSelect">Tipo de acesso</label>
        <select id="tipoSelect" class="w-full h-12 px-3 rounded-[14px] border border-gray-200 bg-surface text-on-surface outline-none focus:shadow-[0_0_0_2px_#2BA5A5]">
          <option value="cuidadora">Cuidadora</option>
          <option value="responsavel">Responsável</option>
        </select>
      </div>
      <button id="submitButton" type="submit" class="h-12 rounded-2xl bg-primary text-white font-bold active:scale-[0.98] transition-all">Criar meu acesso</button>
      <a href="checklist-cuidadora.php" class="text-center text-sm font-semibold text-primary py-1">Já tenho conta — Entrar</a>
      <p id="feedbackMsg" class="hidden text-sm text-center"></p>
    </form>
  </div>
</main>
<script>
  async function handleSignupSubmit() {
    const btn = document.getElementById('submitButton');
    const msg = document.getElementById('feedbackMsg');
    const original = btn.innerHTML;
    btn.innerHTML = 'Criando conta...';
    btn.setAttribute('disabled', 'true');
    try {
      const resp = await fetch('api/criar-usuario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          nome: document.getElementById('nomeInput').value.trim(),
          email: document.getElementById('emailInput').value.trim(),
          password: document.getElementById('passwordInput').value,
          tipo: document.getElementById('tipoSelect').value
        })
      });
      const data = await resp.json();
      if (resp.ok && data.ok) {
        msg.textContent = 'Conta criada! Redirecionando para o login...';
        msg.classList.remove('hidden');
        msg.classList.add('text-primary');
        setTimeout(() => { window.location.href = 'checklist-cuidadora.php'; }, 1200);
      } else {
        btn.innerHTML = original;
        btn.removeAttribute('disabled');
        msg.textContent = data.erro || 'Nao foi possivel criar a conta.';
        msg.classList.remove('hidden');
        msg.classList.add('text-error');
      }
    } catch (e) {
      btn.innerHTML = original;
      btn.removeAttribute('disabled');
      msg.textContent = 'Falha de conexao. Tente novamente.';
      msg.classList.remove('hidden');
      msg.classList.add('text-error');
    }
  }
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
