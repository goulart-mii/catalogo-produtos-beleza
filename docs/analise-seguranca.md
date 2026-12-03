# Análise Básica de Segurança – Catálogo de Produtos de Beleza

## 1. Dados sensíveis

O sistema não armazena dados pessoais de clientes. Os dados de autenticação do administrador são armazenados no banco de dados, com a senha protegida por hash.

## 2. Autenticação

O acesso à área administrativa exige login e senha. O sistema utiliza verificação de senha por hash e controle de sessão.

## 3. Autorização

As páginas e operações administrativas exigem uma sessão autenticada. Usuários sem autorização são redirecionados para a tela de login.

## 4. Validação de entradas

Os dados enviados pelos formulários são validados antes de serem processados. Consultas preparadas são utilizadas para reduzir o risco de injeção de SQL.

## 5. Proteção CSRF

São utilizados tokens CSRF para proteger operações administrativas contra solicitações não autorizadas.

## 6. Segredos e credenciais

As credenciais de acesso ao banco de dados e as senhas administrativas não devem ser publicadas no repositório. Arquivos temporários utilizados para gerar hashes também devem ser removidos antes do envio ao GitHub.

## 7. Dependências

O projeto utiliza PHP, MySQL/MariaDB e XAMPP. É importante manter essas ferramentas atualizadas e utilizar versões compatíveis.

## 8. Riscos residuais

- Ausência de implantação em servidor com HTTPS.
- Necessidade de utilizar senhas administrativas fortes.
- Ausência de mecanismo de recuperação de senha.
- Necessidade de atualizações e manutenção periódicas.

## 9. Conclusão

Foram implementadas medidas básicas para proteger o acesso administrativo e os dados manipulados pelo sistema. Por ser um projeto acadêmico executado localmente, ainda existem melhorias necessárias antes de uma implantação em produção.