<?php

require_once __DIR__ . '/config/auth.php';
exigirAdministrador();

require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/classes/Categoria.php';
require_once __DIR__ . '/classes/Produto.php';
require_once __DIR__ . '/classes/Catalogo.php';

$catalogo = new Catalogo($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: admin.php');
    exit;
}

if (!validarTokenCSRF()) {
    die('Solicitação inválida. Atualize a página e tente novamente.');
}

try {
    $catalogo->excluirProduto($id);

    header('Location: admin.php?excluido=1');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    header('Location: admin.php?erro=exclusao');
    exit;
}