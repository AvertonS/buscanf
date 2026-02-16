<?php
require_once __DIR__ . '/../app/bootstrap.php';
$pdo = db();
requer_login();

$pdo = db();
$xmls = $pdo->query("SELECT * FROM xmls ORDER BY data_recebimento DESC")->fetchAll();

ob_start();
?>
<div class="bg-neutral-900 rounded-lg shadow-lg border border-neutral-800 p-6">
    <h2 class="text-xl font-bold text-white mb-4">XMLs Recebidos</h2>
    <table class="min-w-full divide-y divide-neutral-800">
        <thead class="bg-neutral-800">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">ID</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Arquivo</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Chave</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Número</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Data Emissão</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Valor</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Origem</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Recebido em</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-neutral-400">Ações</th>
            </tr>
        </thead>
        <tbody class="bg-neutral-900 divide-y divide-neutral-800">
            <?php foreach ($xmls as $x): ?>
            <tr>
                <td class="px-4 py-2 text-sm"><?= $x['id'] ?></td>
                <td class="px-4 py-2 text-sm truncate max-w-xs"><?= e($x['nome_arquivo']) ?></td>
                <td class="px-4 py-2 text-sm font-mono"><?= e($x['chave_acesso'] ?: '-') ?></td>
                <td class="px-4 py-2 text-sm"><?= e($x['numero_nota'] ?: '-') ?></td>
                <td class="px-4 py-2 text-sm"><?= $x['data_emissao'] ? date('d/m/Y', strtotime($x['data_emissao'])) : '-' ?></td>
                <td class="px-4 py-2 text-sm">R$ <?= number_format($x['valor_total'], 2, ',', '.') ?></td>
                <td class="px-4 py-2 text-sm"><?= e($x['origem']) ?></td>
                <td class="px-4 py-2 text-sm"><?= date('d/m/Y H:i', strtotime($x['data_recebimento'])) ?></td>
                <td class="px-4 py-2 text-sm">
                    <a href="xml_ver.php?id=<?= $x['id'] ?>" class="text-red-400 hover:text-red-300">Ver</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
$content = ob_get_clean();
$title = 'XMLs Recebidos';
require __DIR__ . '/../app/layout.php';