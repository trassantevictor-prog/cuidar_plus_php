<?php
$pageTitle = $pageTitle ?? 'Cuidar+';
$bodyAttrs = $bodyAttrs ?? 'class="bg-background text-on-background font-body"';
$pageHead  = $pageHead ?? '';
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<link rel="icon" type="image/png" href="assets/logo-cuidar-mais.png"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script>
/* Tema base Cuidar+ "Nurture Routine" — cada página pode sobrescrever via $pageHead */
tailwind.config = {
  darkMode: "class",
  theme: { extend: {
    colors: {
      "primary": "#006a6a", "on-primary": "#ffffff", "primary-container": "#2aa198",
      "background": "#fff8f4", "on-background": "#231a14", "surface": "#fff8f4",
      "on-surface": "#231a14", "error": "#ba1a1a", "error-container": "#ffdad6"
    },
    fontFamily: { "body": ["Nunito Sans"], "headline": ["Nunito Sans"], "label": ["Nunito Sans"] }
  } }
};
</script>
<?php echo $pageHead; ?>
</head>
<body <?php echo $bodyAttrs; ?>>
