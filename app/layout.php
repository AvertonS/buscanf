<?php
// app/layout.php
$usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' . APP_NAME : APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #000; color: #fff; }
    </style>
</head>
<body class="bg-black text-white antialiased">
    <div class="max-w-7xl mx-auto px-4 py-4">
        <nav class="bg-neutral-900 rounded-lg border border-neutral-800 p-3 mb-4 flex justify-between items-center">
            <span class="font-bold text-red-500"><?= APP_NAME ?></span>
            <div class="flex gap-3">
                <a href="<?= url('public/xmls.php') ?>" class="text-sm hover:text-red-400">XMLs</a>
                <a href="<?= url('public/logout.php') ?>" class="text-sm hover:text-red-400">Sair (<?= e($usuario) ?>)</a>
            </div>
        </nav>

        <?php if ($flash): ?>
            <div class="mb-4 p-3 rounded border <?= $flash['tipo'] === 'ok' ? 'bg-green-900/30 border-green-700 text-green-200' : 'bg-red-900/30 border-red-700 text-red-200' ?>">
                <?= e($flash['msg']) ?>
            </div>
        <?php endif; ?>

        <main>
            <?= $content ?>
        </main>
    </div>
</body>
</html>