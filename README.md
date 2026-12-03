# Sistema de Catálogo de Produtos de Beleza

Projeto acadêmico desenvolvido individualmente no curso de Análise e Desenvolvimento de Sistemas (ADS).

O sistema permite consultar produtos de beleza e oferece uma área administrativa para gerenciar os produtos cadastrados.

## Funcionalidades

### Catálogo público
- Visualização dos produtos.
- Pesquisa por nome.
- Filtro por categoria.
- Consulta de preços, descrições e disponibilidade.

### Área administrativa
- Login e logout do administrador.
- Cadastro de produtos.
- Edição de produtos.
- Exclusão de produtos.
- Acesso restrito por autenticação.

## Tecnologias utilizadas

- PHP
- HTML
- CSS
- MySQL/MariaDB
- XAMPP
- Visual Studio Code
- Git e GitHub

## Requisitos para execução

- Windows.
- XAMPP instalado, com Apache e MySQL.
- Navegador atualizado.

## Instalação e execução

1. Baixe ou clone este repositório.
2. Coloque a pasta do projeto em `C:\xampp\htdocs\`.
3. Abra o XAMPP e inicie os serviços Apache e MySQL.
4. Acesse o phpMyAdmin pelo navegador: `http://localhost/phpmyadmin`.
5. Importe o arquivo `database/catalogo_beleza.sql`.
6. Confira as configurações de conexão com o banco no arquivo `config/conexao.php`.
7. Acesse o sistema pelo endereço: `http://localhost/catalogo-produtos-beleza/`.

## Acesso administrativo

O acesso à área administrativa exige usuário e senha cadastrados na tabela `administradores` do banco de dados.

Na primeira instalação, é necessário cadastrar um administrador. A senha deve ser armazenada utilizando o recurso `password_hash()` do PHP, compatível com a verificação realizada por `password_verify()`.

Não compartilhe credenciais nem inclua senhas reais no repositório.

## Estrutura do projeto

- `index.php`: página inicial e catálogo.
- `admin.php`: gerenciamento dos produtos.
- `login.php`: autenticação administrativa.
- `logout.php`: encerramento da sessão.
- `editar.php`: edição de produtos.
- `excluir.php`: exclusão de produtos.
- `classes/`: classes e regras do sistema.
- `config/`: conexão com o banco e autenticação.
- `database/`: script de criação do banco de dados.
- `assets/`: arquivos CSS.
- `docs/`: documentação, diagramas e registros de testes.

## Documentação

A pasta `docs/` contém os diagramas, o plano do projeto, os casos de teste, os resultados dos testes, o relatório de ajustes e a análise de segurança.

## Limitações

O sistema é um projeto acadêmico executado em ambiente local. Não possui funcionalidades de compra, pagamento ou cadastro de clientes e não está preparado para implantação em produção.

## Desenvolvimento

Projeto individual desenvolvido por Camily Vitória de Souza Goulart.