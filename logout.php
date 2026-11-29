<?php
// logout.php — encerra a sessao e volta para o login
require __DIR__ . '/includes/auth.php';

$_SESSION = [];
session_destroy();

header('Location: checklist-cuidadora.php');
exit;
