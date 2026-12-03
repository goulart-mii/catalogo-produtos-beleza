
<?php

require_once __DIR__ . '/config/auth.php';
exigirAdministrador();

require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/classes/Categoria.php';
require_once __DIR__ . '/classes/Produto.php';
require_once __DIR__ . '/classes/Catalogo.php';

$catalogo = new Catalogo($pdo);
$categorias = $catalogo->listarCategorias();
$produtos = $catalogo->listarProdutos();

$erros = [];
$dados = [
    'nome' => '',
    'preco' => '',
    'descricao' => '',
    'estoque' => '',
    'imagem' => '',
    'categoria_id' => '',
];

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

    if (filter_var($dados['estoque'], FILTER_VALIDATE_INT) === false
        || (int) $dados['estoque'] < 0) {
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
            $catalogo->cadastrarProduto([
                'nome' => $dados['nome'],
                'preco' => (float) $dados['preco'],
                'descricao' => $dados['descricao'],
                'estoque' => (int) $dados['estoque'],
                'imagem' => $dados['imagem'],
                'categoria_id' => (int) $dados['categoria_id'],
            ]);

            header('Location: admin.php?sucesso=1');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = 'Não foi possível cadastrar o produto. Tente novamente.';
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
    <title>Cadastro de Produtos</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="topo">

    <a href="logout.php" class="botao-sair">Sair</a>

    <div class="container">
        <p class="marca">Catálogo de Beleza</p>
        <h1>Cadastro de Produtos</h1>
        <p class="subtitulo">Área de gerenciamento do administrador.</p>
    </div>

</header>

<main class="container conteudo">
        <?php if (isset($_GET['excluido'])): ?>
        <p class="mensagem-sucesso">Produto excluído com sucesso!</p>
    <?php endif; ?>

    <?php if (isset($_GET['atualizado'])): ?>
        <p class="mensagem-sucesso">Produto atualizado com sucesso!</p>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <p class="mensagem-erro">Não foi possível concluir a operação.</p>
    <?php endif; ?>

    <section class="filtros">
        <h2>Novo produto</h2>

        <?php if (isset($_GET['sucesso'])): ?>
            <p>Produto cadastrado com sucesso!</p>
        <?php endif; ?>

        <?php foreach ($erros as $erro): ?>
            <p><?= escapar($erro) ?></p>
        <?php endforeach; ?>

        <form action="admin.php" method="POST" class="form-admin">
            <input type="hidden" name="token_csrf"
                value="<?= escapar(gerarTokenCSRF()) ?>">

    <div class="campo">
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
                    value="<?= escapar($dados['preco']) ?>">
            </div>

            <div class="campo">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao"><?= escapar($dados['descricao']) ?></textarea>
            </div>

            <div class="campo">
                <label for="estoque">Quantidade em estoque</label>
                <input type="number" id="estoque" name="estoque"
                    min="0" step="1" required
                    value="<?= escapar($dados['estoque']) ?>">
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

            <button type="submit" class="botao">Cadastrar produto</button>
        </form>

        <a href="index.php" class="link-voltar">Voltar ao catálogo</a>
    </section>
    <section class="filtros">
    <h2>Produtos cadastrados</h2>

    <?php if (empty($produtos)): ?>
        <p>Nenhum produto cadastrado.</p>
    <?php else: ?>
        <div class="tabela-responsiva">
            <table class="tabela-produtos">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Categoria</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($produtos as $produto): ?>
                        <?php $detalhes = $produto->consultarDetalhes(); ?>

                        <tr>
                            <td><?= escapar($detalhes['nome']) ?></td>
                            <td>R$ <?= number_format($detalhes['preco'], 2, ',', '.') ?></td>
                            <td><?= (int) $detalhes['estoque'] ?></td>
                            <td><?= escapar($detalhes['categoria']) ?></td>
                            <td class="acoes">
                                <a href="editar.php?id=<?= (int) $detalhes['id'] ?>"
                                   class="botao-editar">Editar</a>

                                    <form action="excluir.php" method="POST"
                                        onsubmit="return confirm('Tem certeza de que deseja excluir este produto?');">

                                        <input type="hidden" name="token_csrf"
                                            value="<?= escapar(gerarTokenCSRF()) ?>">

                                        <input type="hidden" name="id"
                                            value="<?= (int) $detalhes['id'] ?>">

                                        <button type="submit" class="botao-excluir">
                                            Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

</main>

<footer class="rodape">
    <div class="container">
        <p>Sistema de Catálogo de Produtos de Beleza · Projeto Integrador</p>
    </div>
</footer>

</body>
</html>
