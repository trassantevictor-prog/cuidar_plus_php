<?php
// mapa-do-site.php — índice de todas as telas (apoio durante o desenvolvimento)
$pags = [
  'Acesso' => [
    'checklist-cuidadora.php' => 'Login da cuidadora',
    'cadastro-cuidadora.php' => 'Criar conta',
    'index.php' => 'Início atual',
  ],
  'Dia a dia' => [
    'painel-inicio-mobile.php' => 'Painel inicial',
    'rotina-diaria-mobile.php' => 'Rotina diária',
    'rotina-tempo-real-mobile.php' => 'Rotina em tempo real',
    'agenda-semanal-mobile.php' => 'Agenda semanal (mobile)',
    'agenda-semanal-desktop.php' => 'Agenda semanal (desktop)',
    'novo-compromisso-desktop.php' => 'Novo compromisso',
  ],
  'Crianças' => [
    'lista-criancas-mobile.php' => 'Lista de crianças',
    'perfil-crianca-detalhe.php' => 'Perfil da criança (detalhe)',
    'perfil-crianca.php' => 'Perfil da criança (ficha)',
    'cadastro-crianca-desktop.php' => 'Cadastrar criança',
  ],
  'Saúde e vacinas' => [
    'carteirinha-mobile.php' => 'Carteirinha de vacinas',
    'registro-vacina.php' => 'Registrar vacina',
    'registrar-dose-desktop.php' => 'Registrar dose (desktop)',
    'comprovante-dose.php' => 'Comprovante de dose',
    'comprovante-vacinacao.php' => 'Comprovante de vacinação',
    'afericao-temperatura.php' => 'Aferir temperatura',
    'prescricao-conduta.php' => 'Prescrição e conduta',
  ],
];
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mapa do site — Cuidar+</title>
<style>body{font-family:sans-serif;background:#fff8f4;margin:0;padding:24px}h1{color:#006a6a}h2{color:#7b5800;margin-top:28px}li{margin:6px 0}a{color:#006a6a;font-weight:600;text-decoration:none}a:hover{text-decoration:underline}small{color:#6d7979}</style>
</head>
<body>
<h1>🗺️ Mapa do site — Cuidar+</h1>
<small>Página de apoio durante o desenvolvimento. Cada tela abaixo está publicada no Render.</small>
<?php foreach ($pags as $grupo => $itens): ?>
  <h2><?= $grupo ?></h2>
  <ul>
  <?php foreach ($itens as $arq => $desc): ?>
    <li><a href="<​?= $arq ?>"><?= $desc ?></a> <small>(<?= $arq ?>)</small></li>
  <?php endforeach; ?>
  </ul>
<?php endforeach; ?>
</body>
</html>
