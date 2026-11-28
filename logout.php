<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: checklist-cuidadora.php');
exit;
