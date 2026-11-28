<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$paginas = glob(__DIR__ . '/*.php');
sort($paginas);
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mapa do site - Cuidar+</title>
<style>body{font-family:sans-serif;background:#fff8f4;margin:0;padding:24px}h1{color:#006a6a}h2{color:#7b5800;margin-top:28px}li{margin:6px 0}a{color:#006a6a;font-weight:600;text-decoration:none}a:hover{text-decoration:underline}small{color:#6d7979}</style>
<link rel="icon" type="image/png" href="assets/logo-cuidar-mais.png">
</head>
<body>
<h1>Mapa do site — Cuidar+</h1>
<p><small>Página gerada automaticamente: lista todo arquivo .php da raiz do projeto. Página nova aparece sozinha aqui.</small></p>
<ul>
<?php foreach ($paginas as $caminho):
    $nome = basename($caminho);
    if ($nome === 'mapa-do-site.php') continue;
?>
  <li><a href="<?php echo htmlspecialchars($nome); ?>"><?php echo htmlspecialchars($nome); ?></a></li>
<?php endforeach; ?>
</ul>
<p><small><a href="painel-inicio-mobile.php">Voltar ao painel inicial</a></small></p>
</body>
</html>
