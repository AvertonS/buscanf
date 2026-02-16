<?php
// api/receber.php
require_once __DIR__ . '/../app/bootstrap.php';

$pdo = db();

// Apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Método não permitido.');
}

// Autenticação via token
$token_recebido = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (strpos($token_recebido, 'Bearer ') === 0) {
    $token_recebido = substr($token_recebido, 7);
}
if ($token_recebido !== API_TOKEN) {
    http_response_code(401);
    die('Acesso não autorizado.');
}

// Identificação da origem
$origem = $_SERVER['HTTP_X_ORIGEM'] ?? $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';

// Função para processar e salvar XML
function salvarXML($conteudo, $nome_arquivo, $origem, $pdo) {
    // Validação básica
    libxml_use_internal_errors(true);
    libxml_disable_entity_loader(true);
    $xml = simplexml_load_string($conteudo);
    if ($xml === false) {
        return ['erro' => 'XML inválido: ' . implode(', ', libxml_get_errors())];
    }

    // Cria diretório por data
    $dir = STORAGE_DIR . '/xmls/' . date('Y/m/d');
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $nome_seguro = preg_replace('/[^a-zA-Z0-9._-]/', '', $nome_arquivo);
    $nome_unico = uniqid() . '_' . $nome_seguro;
    $caminho_completo = $dir . '/' . $nome_unico;
    file_put_contents($caminho_completo, $conteudo);

    // Extrair dados da NF (opcional)
    $chave = '';
    $numero = '';
    $data_emissao = null;
    $valor = 0;
    if (isset($xml->NFe->infNFe)) {
        $infNFe = $xml->NFe->infNFe;
        $chave = (string)($infNFe->attributes()->Id ?? '');
        $chave = str_replace('NFe', '', $chave);
        $numero = (string)($infNFe->ide->nNF ?? '');
        if (isset($infNFe->ide->dhEmi)) {
            $data_emissao = date('Y-m-d', strtotime((string)$infNFe->ide->dhEmi));
        } elseif (isset($infNFe->ide->dEmi)) {
            $data_emissao = date('Y-m-d', strtotime((string)$infNFe->ide->dEmi));
        }
        $valor = (float)($infNFe->total->ICMSTot->vNF ?? 0);
    }

    // Inserir no banco
    $stmt = $pdo->prepare("
        INSERT INTO xmls (nome_arquivo, caminho_arquivo, conteudo_xml, tamanho, origem, chave_acesso, numero_nota, data_emissao, valor_total)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $nome_arquivo,
        $caminho_completo,
        $conteudo,
        strlen($conteudo),
        $origem,
        $chave,
        $numero,
        $data_emissao,
        $valor
    ]);

    return ['sucesso' => true, 'id' => $pdo->lastInsertId()];
}

// Processar upload via multipart
if (isset($_FILES['xml_file'])) {
    if ($_FILES['xml_file']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        die('Erro no upload: ' . $_FILES['xml_file']['error']);
    }
    $conteudo = file_get_contents($_FILES['xml_file']['tmp_name']);
    $nome = $_FILES['xml_file']['name'];
    $res = salvarXML($conteudo, $nome, $origem, $pdo);
    if (isset($res['erro'])) {
        http_response_code(400);
        die($res['erro']);
    }
    echo "XML recebido. ID: " . $res['id'];
    exit;
}

// Processar raw body
$conteudo = file_get_contents('php://input');
if (empty($conteudo)) {
    http_response_code(400);
    die('Nenhum dado enviado.');
}

$nome = 'xml_' . date('Ymd_His') . '.xml';
$disposition = $_SERVER['HTTP_CONTENT_DISPOSITION'] ?? '';
if (preg_match('/filename="?([^"]+)"?/', $disposition, $matches)) {
    $nome = $matches[1];
}

$res = salvarXML($conteudo, $nome, $origem, $pdo);
if (isset($res['erro'])) {
    http_response_code(400);
    die($res['erro']);
}
echo "XML recebido. ID: " . $res['id'];