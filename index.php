<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$itens = [
  ['icone' => '🏠', 'titulo' => 'Painel inicial',      'desc' => 'Visão geral do dia',             'url' => 'painel-inicio-mobile.php'],
  ['icone' => '👶', 'titulo' => 'Lista de crianças',   'desc' => 'Ver perfis das crianças',        'url' => 'lista-criancas-mobile.php'],
  ['icone' => '📋', 'titulo' => 'Rotina diária',       'desc' => 'Atividades e rotinas de hoje',   'url' => 'rotina-diaria-mobile.php'],
  ['icone' => '📅', 'titulo' => 'Agenda semanal',      'desc' => 'Compromissos da semana',         'url' => 'agenda-semanal-mobile.php'],
  ['icone' => '➕', 'titulo' => 'Cadastrar criança',   'desc' => 'Adicionar novo perfil',          'url' => 'cadastro-crianca-desktop.php'],
  ['icone' => '👩‍💼', 'titulo' => 'Cadastrar funcionária', 'desc' => 'Criar acesso de cuidadora',    'url' => 'cadastro-cuidadora.php'],
  ['icone' => '🔐', 'titulo' => 'Entrar (login)',      'desc' => 'Acesso da cuidadora',            'url' => 'checklist-cuidadora.php'],
  ['icone' => '🗺️', 'titulo' => 'Mapa do site',        'desc' => 'Todas as páginas do projeto',    'url' => 'mapa-do-site.php'],
];
?><!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cuidar+ | Início</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Nunito Sans',sans-serif;background:#fff8f4;min-height:100vh;padding:24px 16px}
  .topo{text-align:center;margin-bottom:24px}
  .topo img{height:56px;object-fit:contain}
  .topo h1{color:#006a6a;font-size:26px;margin-top:8px}
  .topo p{color:#6d7979;font-size:14px;margin-top:4px}
  .grade{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px;max-width:760px;margin:0 auto}
  a.cartao{display:flex;gap:14px;align-items:center;background:#fff;border:1px solid #f0e4d8;border-radius:16px;
    padding:16px;text-decoration:none;transition:transform .15s,box-shadow .15s}
  a.cartao:hover{transform:translateY(-2px);box-shadow:0 6px 16px rgba(89,77,66,.12)}
  .icone{font-size:28px;width:52px;height:52px;border-radius:14px;background:#e6f4f4;display:flex;
    align-items:center;justify-content:center;flex-shrink:0}
  .titulo{color:#231a11;font-weight:800;font-size:15px}
  .desc{color:#6d7979;font-size:13px;margin-top:2px}
</style>
<link rel="icon" type="image/png" href="assets/logo-cuidar-mais.png">
</head>
<body>
<div style="max-width:760px;margin:0 auto 14px;display:flex;justify-content:flex-end;align-items:center;gap:10px">
  <span style="color:#6d7979;font-size:13px">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? ''); ?></span>
  <a href="logout.php" style="color:#006a6a;font-weight:700;font-size:13px;text-decoration:none;border:1px solid #e0dcd6;border-radius:999px;padding:6px 14px">Sair</a>
</div>

  <div class="topo">
    <img src="assets/logo-cuidar-mais.png" alt="Cuidar+">
    <h1>Bem-vinda ao Cuidar+</h1>
    <p>Escolha uma área para começar</p>
  </div>
  <nav class="grade">
  <?php foreach ($itens as $i): ?>
    <a class="cartao" href="<?php echo htmlspecialchars($i['url']); ?>">
      <span class="icone"><?php echo $i['icone']; ?></span>
      <span>
        <span class="titulo"><?php echo htmlspecialchars($i['titulo']); ?></span>
        <span class="desc" style="display:block"><?php echo htmlspecialchars($i['desc']); ?></span>
      </span>
    </a>
  <?php endforeach; ?>
  </nav>
</body>
</html>
