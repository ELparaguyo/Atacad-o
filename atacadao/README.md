
# ATACADÃO — Loja Virtual

## Sobre o projeto

O Atacadão é um sistema de e-commerce desenvolvido como projeto final de curso, com o objetivo de simular o funcionamento de uma loja virtual.

O sistema permite que os clientes visualizem produtos, realizem pesquisas, adicionem itens ao carrinho e finalizem compras. Também possui um painel administrativo para gerenciamento dos produtos e acompanhamento dos pedidos.

## Funcionalidades

### Cliente
- Cadastro de usuários.
- Login e logout.
- Visualização dos produtos.
- Pesquisa e filtragem por categoria.
- Página de detalhes dos produtos.
- Adição de produtos ao carrinho sem sair da página.
- Atualização automática da quantidade de itens no carrinho.
- Alteração da quantidade de produtos.
- Remoção de itens do carrinho.
- Finalização de compras.
- Escolha da forma de pagamento: PIX, boleto ou cartão.

### Administrador
- Acesso restrito ao painel administrativo.
- Cadastro de produtos.
- Edição de produtos.
- Exclusão de produtos.
- Visualização dos pedidos realizados.
- Controle de estoque.

## Tecnologias utilizadas

- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- PHP
- MySQL
- XAMPP

## Como executar o projeto

1. Instale o XAMPP.
2. Copie a pasta `atacadao` para `C:\xampp\htdocs`.
3. Abra o XAMPP e inicie o Apache e o MySQL.
4. Acesse `http://localhost/phpmyadmin`.
5. Crie um banco de dados chamado `atacadao`.
6. Importe o arquivo SQL do banco de dados.
7. Confira as configurações em `config/conexao.php`.
8. Acesse o projeto pelo navegador:

http://localhost/atacadao/

## Banco de dados

O sistema utiliza as seguintes tabelas:

- usuarios
- produtos
- categorias
- pedidos
- itens_pedido

## Área administrativa

O painel administrativo permite gerenciar os produtos e visualizar os pedidos.

O acesso é permitido somente aos usuários cadastrados com o tipo de conta `admin`.

## Projeto acadêmico

**Projeto:** Atacadão — Loja Virtual

**Objetivo:** Aplicar conhecimentos de desenvolvimento web, programação PHP, banco de dados e criação de sistemas.

**Status:** Concluído.
