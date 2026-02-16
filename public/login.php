<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (usuario_logado()) {
    header('Location: xmls.php');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Exemplo simples: usuário=admin, senha=123456
    if ($_POST['usuario'] === 'admin' && $_POST['senha'] === '123456') {
        $_SESSION['usuario_id'] = 1;
        $_SESSION['usuario_nome'] = 'Administrador';
        header('Location: xmls.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BuscaNF</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-neutral-900 p-8 rounded-lg shadow-lg w-96 border border-neutral-800">
            <h1 class="text-2xl font-bold text-center mb-6">BuscaNF</h1>
            <?php if ($erro): ?>
                <div class="bg-red-900/30 border border-red-700 text-red-200 p-2 rounded mb-4"><?= $erro ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-4">
                    <label class="block text-sm mb-1">Usuário</label>
                    <input type="text" name="usuario" class="w-full bg-neutral-800 border border-neutral-700 rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm mb-1">Senha</label>
                    <input type="password" name="senha" class="w-full bg-neutral-800 border border-neutral-700 rounded px-3 py-2">
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 rounded transition">Entrar</button>
            </form>
        </div>
    </div>
</body>
</html>