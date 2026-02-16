<?php
// app/bootstrap.php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

// Função de conexão com o banco (chamada via db())
function db() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }
    return $pdo;
}

// Função para verificar login (opcional)
function usuario_logado() {
    return isset($_SESSION['usuario_id']);
}

function requer_login() {
    if (!usuario_logado()) {
        header('Location: ' . BASE_URL . '/public/login.php');
        exit;
    }
}