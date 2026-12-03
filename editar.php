<?php

require_once __DIR__ . '/config/auth.php';
exigirAdministrador();

require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/classes/Categoria.php';
require_once __DIR__ . '/classes/Produto.php';
require_once __DIR__ . '/classes/Catalogo.php';

$catalogo = new Catalogo($pdo);
$categorias = $catalogo->listarCategorias();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: admin.php');
    exit;
}

$produto = $catalogo->buscarPorId($id);

if ($produto === null) {
    header('Location: admin.php?erro=produto_nao_encontrado');
    exit;
}

$detalhes = $produto->consultarDetalhes();

$dados = [
    'nome' => $detalhes['nome'],
    'preco' => $detalhes['preco'],
    'descricao' => $detalhes['descricao'] ?? '',
    'estoque' => $detalhes['estoque'],
    'imagem' => $detalhes['imagem'] ?? '',
    'categoria_id' => '',
];

foreach ($categorias as $categoria) {
    if ($categoria->getNome() === $detalhes['categoria']) {
        $dados['categoria_id'] = $categoria->getId();
        break;
    }
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!validarTokenCSRF()) {
        die('Solicitação inválida. Atualize a página e tente novamente.');
    }

    foreach ($dados as $campo => $valor) {
        $dados[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }

    if ($dados['nome'] === '' || strlen($dados['nome']) > 150) {
        $erros[] = 'Informe um nome válido de até 150 caracteres.';
    }

    if (!is_numeric($dados['preco']) || (float) $dados['preco'] < 0) {
        $erros[] = 'Informe um preço válido.';
    }

    if (
        filter_var($dados['estoque'], FILTER_VALIDATE_INT) === false
        || (int) $dados['estoque'] < 0
    ) {
        $erros[] = 'Informe uma quantidade de estoque válida.';
    }

    if (strlen($dados['imagem']) > 255) {
        $erros[] = 'O caminho da imagem deve ter até 255 caracteres.';
    }

    $categoriaValida = false;

    foreach ($categorias as $categoria) {
        if ($categoria->getId() === (int) $dados['categoria_id']) {
            $categoriaValida = true;
            break;
        }
    }

    if (!$categoriaValida) {
        $erros[] = 'Selecione uma categoria válida.';
    }

    if (empty($erros)) {
        try {
            $catalogo->atualizarProduto($id, [
                'nome' => $dados['nome'],
                'preco' => (float) $dados['preco'],
                'descricao' => $dados['descricao'],
                'estoque' => (int) $dados['estoque'],
                'imagem' => $dados['imagem'],
                'categoria_id' => (int) $dados['categoria_id'],
            ]);

            header('Location: admin.php?atualizado=1');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = 'Não foi possível atualizar o produto.';
        }
    }
}

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="topo">
    <div class="container">
        <p class="marca">Catálogo de Beleza</p>
        <h1>Editar Produto</h1>
        <p class="subtitulo">Atualize as informações do produto.</p>
    </div>
</header>

<main class="container conteudo">
    <section class="filtros">
        <h2>Dados do produto</h2>

        <?php foreach ($erros as $erro): ?>
            <p class="mensagem-erro"><?= escapar($erro) ?></p>
        <?php endforeach; ?>

        <form action="editar.php?id=<?= $id ?>" method="POST" class="form-admin">
            <input type="hidden" name="token_csrf"
                value="<?= escapar(gerarTokenCSRF()) ?>">

            <div class="campo">
                <label for="nome">Nome do produto</label>
                <input type="text" id="nome" name="nome"
                    maxlength="150" required
                    value="<?= escapar($dados['nome']) ?>">
            </div>

            <div class="campo">
                <label for="preco">Preço (R$)</label>
                <input type="number" id="preco" name="preco"
                    min="0" step="0.01" required
                    value="<?= escapar((string) $dados['preco']) ?>">
            </div>

            <div class="campo">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao"><?= escapar($dados['descricao']) ?></textarea>
            </div>

            <div class="campo">
                <label for="estoque">Quantidade em estoque</label>
                <input type="number" id="estoque" name="estoque"
                    min="0" step="1" required
                    value="<?= escapar((string) $dados['estoque']) ?>">
            </div>

            <div class="campo">
                <label for="imagem">Imagem (URL ou caminho, opcional)</label>
                <input type="text" id="imagem" name="imagem"
                    maxlength="255"
                    value="<?= escapar($dados['imagem']) ?>">
            </div>

            <div class="campo">
                <label for="categoria_id">Categoria</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecione uma categoria</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= $categoria->getId() ?>"
                            <?= (int) $dados['categoria_id'] === $categoria->getId() ? 'selected' : '' ?>>
                            <?= escapar($categoria->getNome()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="botao">Salvar alterações</button>
        </form>

        <a href="admin.php" class="link-voltar">Voltar ao gerenciamento</a>
    </section>
</main>

<footer class="rodape">
    <div class="container">
        <p>Sistema de Catálogo de Produtos de Beleza · Projeto Integrador</p>
    </div>
</footer>

</body>
</html>