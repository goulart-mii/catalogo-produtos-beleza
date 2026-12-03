# Documentação Final – Catálogo de Produtos de Beleza

## 1. Descrição do projeto

O sistema foi desenvolvido para facilitar a visualização e a localização de produtos de beleza, permitindo também o gerenciamento dos produtos por um administrador.

## 2. Funcionalidades

### Catálogo público
- Visualização dos produtos cadastrados.
- Pesquisa por nome.
- Filtro por categoria.
- Exibição de informações e disponibilidade dos produtos.

### Área administrativa
- Login e logout do administrador.
- Cadastro de produtos.
- Edição de produtos.
- Exclusão de produtos.
- Restrição de acesso às páginas administrativas.

## 3. Tecnologias utilizadas

- PHP: processamento das funcionalidades.
- HTML: estrutura das páginas.
- CSS: apresentação visual.
- MySQL/MariaDB: armazenamento dos dados.
- XAMPP: ambiente de desenvolvimento local.
- Git e GitHub: controle de versão.

## 4. Estrutura principal

- `index.php`: página inicial e catálogo.
- `admin.php`: área administrativa.
- `login.php`: autenticação do administrador.
- `logout.php`: encerramento da sessão.
- `editar.php`: edição de produtos.
- `excluir.php`: exclusão de produtos.
- `classes/`: classes responsáveis pelas operações do sistema.
- `config/`: conexão com o banco e autenticação.
- `database/`: script SQL do banco de dados.
- `assets/`: arquivos de estilo.
- `docs/`: documentação e registros do projeto.

## 5. Segurança

O sistema utiliza autenticação administrativa, controle de sessão, armazenamento de senhas com hash, consultas preparadas, validação de dados e proteção CSRF nas operações administrativas.

## 6. Testes

Foram realizados testes de visualização, pesquisa, filtragem, cadastro, edição, exclusão, autenticação e acesso restrito. Os resultados estão registrados nos arquivos de testes.

## 7. Limitações

O sistema foi desenvolvido para execução em ambiente local e como projeto acadêmico. Não contempla compras, pagamentos, cadastro de clientes ou implantação em servidor de produção.

