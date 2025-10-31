<?php
// Inicia a sessão.
session_start();

// --- Configurações do Banco de Dados ---
$host = 'localhost';
$dbname = 'orcamento_db';
$username_db = 'root';
$password_db = '';
// -------------------------------------------------------------

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'Requisição inválida.'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username_form = $_POST['username'] ?? '';
    $password_form = $_POST['password'] ?? '';

    if (empty($username_form) || empty($password_form)) {
        $response['message'] = 'Usuário e senha são obrigatórios.';
        echo json_encode($response);
        exit;
    }

    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        $pdo = new PDO($dsn, $username_db, $password_db, $options);

        // --- LÓGICA DE VERIFICAÇÃO DE HASH ---
        
        // 1. Busca o usuário APENAS pelo username
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username_form]);
        $user = $stmt->fetch();

        // 2. Verifica se o usuário existe E se a senha digitada (password_form)
        //    bate com o hash salvo no banco de dados ($user['password']).
        if ($user && password_verify($password_form, $user['password'])) {
            
            // SUCESSO! Senha correta.
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            
            $response['success'] = true;
            $response['message'] = 'Login bem-sucedido!';
            
        } else {
            // FALHA! Usuário não encontrado ou senha não bateu.
            $response['message'] = 'Usuário ou senha inválidos.';
        }
        // --- FIM DA LÓGICA ---

    } catch (PDOException $e) {
        $response['message'] = 'Erro no servidor: ' . $e->getMessage();
    }

    // Envia a resposta de volta para o admin.html
    echo json_encode($response);

} else {
    $response['message'] = 'Método não permitido.';
    echo json_encode($response);
}
?>