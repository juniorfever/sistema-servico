<?php
// Defina a senha que você quer usar
$senhaEmTextoPlano = '96862503';

/**
 * Gera o hash.
 * PASSWORD_DEFAULT usa o algoritmo mais forte e moderno 
 * que a sua versão do PHP suporta (atualmente, 'bcrypt').
 * Ele também gera um "salt" aleatório, por isso o hash
 * será diferente toda vez, o que é uma boa prática.
 */
$hash = password_hash($senhaEmTextoPlano, PASSWORD_DEFAULT);

echo "Seu hash seguro é:<br><br>";
echo '<textarea rows="3" cols="70" readonly>' . $hash . '</textarea>';
echo "<br><br><strong>Instrução:</strong> Copie esta string (começa com '$2y$...') e siga para a Etapa 2.";

?>