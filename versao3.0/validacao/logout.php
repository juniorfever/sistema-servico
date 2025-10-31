<?php
// Inicia a sessão (necessário para acessar e destruir a sessão)
session_start();

// Remove todas as variáveis da sessão
$_SESSION = array();

// Destrói a sessão
session_destroy();

// Redireciona o usuário de volta para a página de login (admin.html)
// '..' significa 'subir um nível de pasta' (de /validacao/ para /)
header("Location: ../admin.html");
exit;
?>