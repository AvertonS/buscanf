<?php
require_once __DIR__ . '/../app/bootstrap.php';
$pdo = db();
requer_login();

$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM xmls WHERE id = ?');
$stmt->execute([$id]);
$xml = $stmt->fetch();
if (!$xml) {
    flash_set('err', 'XML não encontrado.');
    header('Location: xmls.php');
    exit;
}

ob_start();
?>
<div class="bg-neutral-900 rounded-lg shadow-lg border border-neutral-800 p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-white">XML: <?= e($xml['nome_arquivo']) ?></h2>
        <a href="xmls.php" class="px-3 py-1 rounded bg-neutral-800 hover:bg-neutral-700 text-sm">← Voltar</a>
    </div>
    <pre class="bg-neutral-800 p-4 rounded overflow-auto text-xs text-gray-300" style="max-height: 600px;"><?= e($xml['conteudo_xml']) ?></pre>
</div>
<?php
$content = ob_get_clean();
$title = 'XML: ' . e($xml['nome_arquivo']);
require __DIR__ . '/../app/layout.php';