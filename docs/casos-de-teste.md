# Casos de Teste – Catálogo de Produtos de Beleza

| ID | Funcionalidade | Procedimento | Resultado esperado |
|---|---|---|---|
| CT01 | Visualizar catálogo | Acessar a página inicial | Exibir os produtos cadastrados |
| CT02 | Buscar produto | Pesquisar pelo nome de um produto | Exibir os produtos correspondentes |
| CT03 | Filtrar categoria | Selecionar uma categoria | Exibir produtos da categoria escolhida |
| CT04 | Cadastrar produto | Preencher o formulário e salvar | Cadastrar e exibir o novo produto |
| CT05 | Editar produto | Alterar os dados de um produto | Salvar e exibir os dados atualizados |
| CT06 | Excluir produto | Solicitar a exclusão de um produto | Remover o produto do catálogo |
| CT07 | Login administrativo | Informar usuário e senha válidos | Permitir acesso à área administrativa |
| CT08 | Login inválido | Informar credenciais incorretas | Impedir o acesso e exibir mensagem |
| CT09 | Acesso restrito | Tentar acessar a administração sem login | Redirecionar para a tela de login |
| CT10 | Logout | Encerrar a sessão administrativa | Finalizar a sessão e bloquear novo acesso |
| CT11 | Proteção CSRF | Enviar uma operação administrativa sem token válido | Bloquear a solicitação |

## Classificação dos testes

- **Sistema:** CT01 a CT06.
- **Integração:** CT04, CT05, CT06 e CT07.
- **Aceitação:** CT01 a CT10.
- **Unitário:** métodos individuais das classes, quando aplicável.

