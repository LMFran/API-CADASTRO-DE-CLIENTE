PROJETO API DE CADASTRO DE CLIENTES COM INTERFACE GRÁFICA

Tema:
Sistema de cadastro e gerenciamento de clientes.

Tecnologias utilizadas:
- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP
- phpMyAdmin
- Insomnia

Objetivo:
Desenvolver um sistema simples para cadastro de clientes, utilizando uma interface gráfica integrada a uma API em PHP e banco de dados MySQL.

Funcionalidades:
- Cadastrar clientes
- Listar clientes cadastrados
- Buscar cliente por ID pela API
- Atualizar dados de clientes
- Excluir clientes
- Armazenar os dados no banco MySQL

Campos da tabela clientes:
- id
- nome
- email
- telefone
- cidade
- criado_em

Estrutura do projeto:
projeto-api-clientes/
│
├── api/
│   ├── conexao.php
│   ├── listar.php
│   ├── buscar.php
│   ├── cadastrar.php
│   ├── atualizar.php
│   └── excluir.php
│
├── database/
│   └── banco.sql
│
├── index.html
├── style.css
├── script.js
└── README.txt

Como executar o projeto:

1. Copie a pasta "projeto-api-clientes" para dentro da pasta htdocs do XAMPP.

Exemplo:
C:\xampp\htdocs\projeto-api-clientes

2. Abra o XAMPP e inicie:
- Apache
- MySQL

3. Acesse o phpMyAdmin:
http://localhost/phpmyadmin

4. Importe o arquivo:
database/banco.sql

5. Acesse a interface gráfica no navegador:
http://localhost/projeto-api-clientes/

6. Também é possível testar as rotas da API no Insomnia:

LISTAR CLIENTES
Método: GET
URL: http://localhost/projeto-api-clientes/api/listar.php

BUSCAR CLIENTE POR ID
Método: GET
URL: http://localhost/projeto-api-clientes/api/buscar.php?id=1

CADASTRAR CLIENTE
Método: POST
URL: http://localhost/projeto-api-clientes/api/cadastrar.php
Body JSON:
{
  "nome": "Ana Souza",
  "email": "ana.souza@gmail.com",
  "telefone": "(11) 97777-3333",
  "cidade": "Guarulhos"
}

ATUALIZAR CLIENTE
Método: PUT
URL: http://localhost/projeto-api-clientes/api/atualizar.php?id=1
Body JSON:
{
  "nome": "Ana Souza Atualizada",
  "email": "ana.souza.atualizada@gmail.com",
  "telefone": "(11) 96666-4444",
  "cidade": "São Paulo"
}

EXCLUIR CLIENTE
Método: DELETE
URL: http://localhost/projeto-api-clientes/api/excluir.php?id=1

Resultado esperado:
O sistema permite gerenciar clientes por meio de uma interface gráfica simples e funcional, realizando as operações de cadastro, consulta, atualização e exclusão de dados. As informações são armazenadas em um banco de dados MySQL e manipuladas por uma API desenvolvida em PHP.
