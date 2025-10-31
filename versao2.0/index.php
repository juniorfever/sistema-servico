<?php
// Inicia a sessão. DEVE ser a primeira linha.
session_start();

// "SCRIPT DE GUARDA"
// Verifica se a variável 'loggedin' da sessão NÃO está definida ou é falsa.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Se não estiver logado, redireciona de volta para a página de login.
    header('Location: admin.html');
    exit;
}
// Se o script continuar, o usuário está logado.
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Painel de Orçamentos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.10.0/lucide.min.js" rel="stylesheet">
    <script src="https://unpkg.com/lucide-react@0.10.0/dist/umd/lucide-react.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex flex-col min-h-screen">
        <!-- Barra de Navegação -->
        <nav class="bg-white shadow-md w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo/Nome -->
                    <div class="flex-shrink-0 flex items-center">
                        <svg class="h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span class="font-bold text-xl ml-2 text-gray-800">Painel de Orçamentos</span>
                    </div>
                    
                    <!-- Informação do Usuário e Botão Sair -->
                    <div class="flex items-center">
                        <span class="text-sm text-gray-600 mr-4 hidden sm:block">
                            Logado como: <strong class="font-medium"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                        </span>
                        
                        <!-- ATUALIZADO: Botão Sair agora aponta para o script de logout -->
                        <a href="validacao/logout.php"
                           class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                            Sair
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Conteúdo Principal -->
        <main class="flex-grow p-4 sm:p-8">
            <div class="max-w-7xl mx-auto">
                
                <h1 class="text-3xl font-bold text-gray-900 mb-6">
                    Bem-vindo, <?php echo htmlspecialchars($_SESSION['username']); ?>!
                </h1>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- Card para Criar Orçamento -->
                    <a href="orcamento.html" 
                       class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center justify-center
                              border-2 border-transparent hover:border-blue-500 hover:shadow-xl 
                              transition duration-300 group">
                        
                        <!-- Ícone (Usando SVG inline) -->
                        <svg class="h-16 w-16 text-blue-500 mb-4 transition-transform duration-300 group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="12" y1="18" x2="12" y2="12"></line>
                            <line x1="9" y1="15" x2="15" y2="15"></line>
                        </svg>

                        <h2 class="text-xl font-semibold text-gray-800 mb-2">
                            Criar Novo Orçamento
                        </h2>
                        <p class="text-gray-600 text-center">
                            Clique aqui para preencher e gerar um novo orçamento para seu cliente.
                        </p>
                    </a>
                    
                    <!-- Você pode adicionar mais cards aqui -->
                    <!-- 
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-semibold text-gray-800">Outra Ação</h2>
                        <p class="text-gray-600">Descrição...</p>
                    </div> 
                    -->
                </div>
                
            </div>
        </main>
    </div>
</body>
</html>
