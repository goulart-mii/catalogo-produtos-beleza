<?php

require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/config/auth.php';

if (!empty($_SESSION['administrador_id'])) {
    header('Location: admin.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT id, usuario, senha
            FROM administradores
            WHERE usuario = :usuario
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['usuario' => $usuario]);

    $administrador = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($administrador && password_verify($senha, $administrador['senha'])) {
        session_regenerate_id(true);

        $_SESSION['administrador_id'] = (int) $administrador['id'];
        $_SESSION['administrador_usuario'] = $administrador['usuario'];

        header('Location: admin.php');
        exit;
    }

    $erro = 'Usuário ou senha inválidos.';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <main class="login-container">
        <h1>Área Administrativa</h1>
        <p>Entre com suas credenciais para continuar.</p>

        <?php if ($erro !== ''): ?>
            <p class="mensagem-erro">
                <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="usuario">Usuário</label>
            <input
                type="text"
                id="usuario"
                name="usuario"
                required
            >

            <label for="senha">Senha</label>
            <input
                type="password"
                id="senha"
                name="senha"
                required
            >

            <button type="submit">Entrar</button>
        </form>

        <a href="index.php">Voltar ao catálogo</a>
    </main>

</body>
</html>