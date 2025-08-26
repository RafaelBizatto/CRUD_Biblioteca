# Sistema de Biblioteca CRUD

Sistema de gestão de biblioteca desenvolvido em PHP utilizando MySQLi para operações CRUD com interface moderna e responsiva.

## Estrutura do Projeto

```
CRUD_Biblioteca/
│
├── db/
│   └── db.sql          # Script do banco de dados com dados de exemplo
│
├── public/
│   ├── index.php       # Página inicial com navegação
│   ├── autores.php     # CRUD de autores
│   ├── livros.php      # CRUD de livros com pesquisa
│   ├── leitores.php    # CRUD de leitores
│   └── emprestimos.php # CRUD de empréstimos com validações
│
├── includes/
│   ├── config.php      # Configuração da conexão MySQLi
│   └── functions.php   # Funções de CRUD e validações
│
├── css/
│   └── style.css       # Estilos CSS modernos e responsivos
│
└── README.md
```

## Funcionalidades

### Autores
- Cadastro de autores com nome, nacionalidade e ano de nascimento
- Listagem de todos os autores cadastrados
- Interface moderna com gradientes e animações

### Livros
- Cadastro de livros com título, gênero, ano de publicação e autor
- Pesquisa avançada de livros por título ou autor
- Validação de ano de publicação (1500 até ano atual)
- Interface responsiva com grid layout

### Leitores
- Cadastro de leitores com nome, email e telefone
- Listagem de todos os leitores cadastrados
- Design moderno com hover effects

### Empréstimos
- Registro de empréstimos com validações inteligentes:
  - Livro não pode estar emprestado
  - Leitor não pode ter mais de 3 empréstimos ativos
- Registro de devoluções
- Histórico completo de empréstimos
- Interface intuitiva com feedback visual

## Tecnologias Utilizadas

- **PHP 7+** com MySQLi para acesso seguro ao banco de dados
- **MySQL** como banco de dados relacional
- **HTML5** e **CSS3** com design moderno
- **MySQLi** com prepared statements para segurança
- **CSS Grid** e **Flexbox** para layout responsivo
- **Gradientes CSS** e **Animações** para interface atrativa

## Interface e Design

O sistema possui uma interface moderna com:
- Gradientes coloridos e sombras
- Animações suaves de entrada
- Design totalmente responsivo para mobile
- Hover effects interativos
- Feedback visual para ações do usuário
- Paleta de cores profissional

## Instalação

1. Clone ou baixe o projeto para o diretório do seu servidor web (XAMPP/htdocs/)
2. Configure o banco de dados MySQL:
   ```sql
   mysql -u root -p < db/db.sql
   ```
3. Configure as credenciais do banco no arquivo `includes/config.php`:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "root";        # Altere conforme sua configuração
   $dbname = "biblioteca";
   ```
4. Acesse o sistema através do navegador:
   ```
   http://localhost/CRUD_Biblioteca/public/index.php
   ```

## Configuração do Banco de Dados

O arquivo `includes/config.php` deve conter:

```php
$host = "localhost";
$user = "root";          # Seu usuário MySQL
$pass = "root";          # Sua senha MySQL
$dbname = "biblioteca";  # Nome do banco de dados
```

## Funcionalidades de Segurança

- Uso de MySQLi com prepared statements para prevenir SQL injection
- Validação completa de dados de entrada
- Sanitização de saída com `htmlspecialchars()`
- Validação de anos e limites de empréstimos
- Proteção contra cross-site scripting (XSS)

## Estrutura do Banco de Dados

O sistema utiliza 4 tabelas principais com relacionamentos:

1. **autores** - Informações dos autores (id_autor, nome, nacionalidade, ano_nascimento)
2. **livros** - Informações dos livros com chave estrangeira para autores (id_livro, titulo, genero, ano_publicacao, id_autor)
3. **leitores** - Informações dos leitores (id_leitor, nome, email, telefone)
4. **emprestimos** - Registro de empréstimos com chaves estrangeiras para livros e leitores (id_emprestimo, id_livro, id_leitor, data_emprestimo, data_devolucao)

## Dados de Exemplo

O sistema inclui dados de exemplo para teste:
- 5 autores famosos (Machado de Assis, Clarice Lispector, etc.)
- 6 livros clássicos
- 3 leitores cadastrados

## Recursos de Interface

- **Design Responsivo**: Adapta-se perfeitamente a dispositivos móveis
- **Animações**: Efeitos suaves de entrada e hover
- **Gradientes**: Cores modernas com gradientes CSS
- **Grid Layout**: Formulários organizados em grid responsivo
- **Feedback Visual**: Mensagens de sucesso/erro bem destacadas

## Requisitos do Sistema

- Servidor web com PHP 7.0 ou superior
- MySQL 5.6 ou superior
- Extensão MySQLi habilitada no PHP
- Navegador moderno com suporte a CSS3

## Licença

Este projeto é de uso livre para fins educacionais e pode ser modificado conforme necessário.

## Características Técnicas

- **Backend**: PHP puro com arquitetura MVC simplificada
- **Frontend**: HTML5 semântico com CSS3 moderno
- **Banco**: MySQL com relacionamentos e chaves estrangeiras
- **Segurança**: Prepared statements e validação de entrada
- **Performance**: Consultas otimizadas e interface responsiva

## Personalização

O sistema pode ser facilmente personalizado:
- Modifique as cores no arquivo `css/style.css`
- Adicione novas funcionalidades nas páginas PHP
- Estenda o banco de dados modificando `db/db.sql`
- Adapte as validações no arquivo `includes/functions.php`
