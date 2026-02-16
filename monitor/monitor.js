const chokidar = require('chokidar');
const axios = require('axios');
const FormData = require('form-data');
const fs = require('fs');
const path = require('path');

// Configurações
const PASTA_MONITORAR = 'C:\\XMLs_ERP';          // pasta onde o ERP salva os XMLs
const URL_API = 'http://localhost/buscanf/api/receber.php';
const TOKEN = '4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b'; // mesmo token do config.php
const ORIGEM = 'ERP_LOJA_X';                      // identificador do cliente

// Cria pasta de backup se não existir
const pastaEnviados = path.join(PASTA_MONITORAR, 'enviados');
const pastaErro = path.join(PASTA_MONITORAR, 'erro');
if (!fs.existsSync(pastaEnviados)) fs.mkdirSync(pastaEnviados);
if (!fs.existsSync(pastaErro)) fs.mkdirSync(pastaErro);

// Inicia watcher
const watcher = chokidar.watch(`${PASTA_MONITORAR}\\*.xml`, {
    persistent: true,
    ignoreInitial: true
});

watcher.on('add', filePath => {
    console.log(`[${new Date().toLocaleString()}] Novo XML detectado: ${filePath}`);
    enviarArquivo(filePath);
});

function enviarArquivo(filePath) {
    const form = new FormData();
    form.append('xml_file', fs.createReadStream(filePath));

    axios.post(URL_API, form, {
        headers: {
            ...form.getHeaders(),
            'Authorization': `Bearer ${TOKEN}`,
            'X-Origem': ORIGEM
        },
        maxContentLength: Infinity,
        maxBodyLength: Infinity
    })
    .then(response => {
        console.log(`✅ Sucesso: ${path.basename(filePath)} - ${response.data}`);
        // Move para enviados
        const destino = path.join(pastaEnviados, path.basename(filePath));
        fs.renameSync(filePath, destino);
    })
    .catch(error => {
        console.error(`❌ Erro ao enviar ${path.basename(filePath)}:`, error.response?.data || error.message);
        // Move para erro
        const destino = path.join(pastaErro, path.basename(filePath));
        fs.renameSync(filePath, destino);
    });
}

console.log(`Monitorando pasta: ${PASTA_MONITORAR}`);