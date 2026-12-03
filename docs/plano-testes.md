# Plano de Testes – Catálogo de Produtos de Beleza

## 1. Objetivo

Verificar se as principais funcionalidades do sistema funcionam corretamente e se os acessos administrativos estão protegidos.

## 2. Funcionalidades testadas

- Visualização do catálogo.
- Pesquisa de produtos por nome.
- Filtro por categoria.
- Cadastro de produtos.
- Edição de produtos.
- Exclusão de produtos.
- Login e logout do administrador.
- Restrição de acesso às páginas administrativas.
- Validação de proteção CSRF nas operações administrativas.

## 3. Tipos de teste

- **Teste unitário:** verificar métodos e operações individuais das classes.
- **Teste de integração:** verificar a comunicação entre PHP e banco de dados.
- **Teste de sistema:** verificar o funcionamento das funcionalidades no sistema completo.
- **Teste de aceitação:** verificar se o sistema atende aos requisitos definidos para o projeto.

## 4. Critérios de aprovação

Os testes serão considerados aprovados quando as operações apresentarem o resultado esperado, os dados forem corretamente armazenados ou atualizados e os acessos não autorizados forem bloqueados.

## 5. Ambiente de testes

- Sistema operacional: Windows.
- Servidor local: XAMPP.
- Linguagens: PHP, HTML e CSS.
- Banco de dados: MySQL/MariaDB.
- Navegador: Google Chrome.