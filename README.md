# Sistema de Biblioteca CRUD

Sistema de gestão de biblioteca desenvolvido em PHP utilizando PDO (PHP Data Objects) para operações CRUD.

## Estrutura do Projeto

```
biblioteca_crud/
│
├── db/
│   └── db.sql          # Script do banco de dados
│
├── public/
│   ├── index.php       # Página inicial
│   ├── autores.php     # CRUD de autores
│   ├── livros.php      # CRUD de livros
│   ├── leitores.php    # CRUD de leitores
│   └── emprestimos.php # CRUD de empréstimos
│
├── includes/
│   ├── config.php      # Configuração da conexão PDO
│   └── functions.php   # Funções de CRUD
│
├── css/
│   └── style.css       # Estilos CSS
│
└── README.md
```

## Funcionalidades

### Autores
- Cadastro de autores com nome, nacionalidade e ano de nascimento
- Listagem de todos os autores cadastrados

### Livros
- Cadastro de livros com título, gênero, ano de publicação e autor
- Pesquisa de livros por título ou autor
- Validação de ano de publicação (1500 até ano atual)

### Leitores
- Cadastro de leitores com nome, email e telefone
- Listagem de todos os leitores cadastrados

### Empréstimos
- Registro de empréstimos com validações:
  - Livro não pode estar emprestado
  - Leitor não pode ter mais de 3 empréstimos ativos
- Registro de devoluções
- Histórico completo de empréstimos

## Tecnologias Utilizadas

- **PHP 7+** com PDO para acesso ao banco de dados
- **MySQL** como banco de dados
- **HTML5** e **CSS3** para interface
- **PDO** para operações seguras com banco de dados

## Instalação

1. Clone ou baixe o projeto para o diretório do seu servidor web
2. Configure o banco de dados MySQL:
   ```sql
   mysql -u root -p < db/db.sql
   ```
3. Configure as credenciais do banco no arquivo `includes/config.php`
4. Acesse o sistema através do navegador:
   ```
   http://localhost/biblioteca_crud/public/index.php
   ```

## Configuração do Banco de Dados

Edite o arquivo `includes/config.php` com suas credenciais:

```php
$host = "localhost";
$db   = "biblioteca";
$user = "root";
$pass = "";
$charset = "utf8mb4";
```

## Funcionalidades de Segurança

- Uso de PDO com prepared statements para prevenir SQL injection
- Validação de dados de entrada
- Sanitização de saída com `htmlspecialchars()`
- Validação de anos e limites de empréstimos

## Estrutura do Banco de Dados

O sistema utiliza 4 tabelas principais:

1. **autores** - Informações dos autores
2. **livros** - Informações dos livros com chave estrangeira para autores
3. **leitores** - Informações dos leitores
4. **emprestimos** - Registro de empréstimos com chaves estrangeiras para livros e leitores

## Requisitos do Sistema

- Servidor web com PHP 7.0 ou superior
- MySQL 5.6 ou superior
- Extensão PDO habilitada no PHP

## Licença

Este projeto é de uso livre para fins educacionais.
