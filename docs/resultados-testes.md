# Resultados dos Testes – Versão Final

## 1. Testes executados

| ID | Funcionalidade | Resultado | Status |
|---|---|---|---|
| CT01 | Visualização do catálogo | Produtos exibidos corretamente | Aprovado |
| CT02 | Busca por nome | Pesquisa realizada corretamente | Aprovado |
| CT03 | Filtro por categoria | Produtos filtrados corretamente | Aprovado |
| CT04 | Cadastro de produtos | Produto cadastrado e exibido na lista | Aprovado |
| CT05 | Edição de produtos | Alterações salvas corretamente | Aprovado |
| CT06 | Exclusão de produtos | Produto removido corretamente | Aprovado |
| CT07 | Login administrativo | Acesso permitido com credenciais válidas | Aprovado |
| CT08 | Login inválido | Acesso negado e mensagem de erro exibida | Aprovado
| CT09 | Acesso restrito | Acesso sem autenticação bloqueado | Aprovado |
| CT10 | Logout | Sessão encerrada corretamente | Aprovado |
| CT11 | Proteção CSRF | Solicitação sem token CSRF bloqueada | Aprovado|

## 2. Observações

Os testes funcionais de cadastro, edição, exclusão, pesquisa e filtragem foram realizados no navegador.

Também foram verificados o login, logout e bloqueio de acesso às páginas administrativas.

A sintaxe do arquivo excluir.php foi verificada com o comando PHP e não apresentou erros.

## 3. Evidências

As capturas de tela dos testes serão armazenadas na pasta `docs/evidencias`.


