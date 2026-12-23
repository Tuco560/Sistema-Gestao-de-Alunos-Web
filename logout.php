
<?php

session_start();

// DESTRUIR A SESSÃO
$_SESSION = [];

session_destroy();

// VOLTAR PARA O LOGIN
header("Location: index.php");
exit;
