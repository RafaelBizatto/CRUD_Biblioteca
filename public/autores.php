<?php
require_once "../includes/functions.php";

if(isset($_POST['add'])) {
    $nome = $_POST['nome'];
    $nacionalidade = $_POST['nacionalidade'];
    $ano_nascimento = $_POST['ano_nascimento'];
    
    addAutor($nome, $nacionalidade, $ano_nascimento);
    header("Location: autores.php");
    exit();
}

$autores = getAutores();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autores - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciamento de Autores</h1>
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="autores.php">Autores</a></li>
                <li><a href="livros.php">Livros</a></li>
                <li><a href="leitores.php">Leitores</a></li>
                <li><a href="emprestimos.php">Empréstimos</a></li>
            </ul>
        </nav>

        <div class="form-section">
            <h2>Adicionar Novo Autor</h2>
            <form method="POST">
                <input type="text" name="nome" placeholder="Nome do Autor" required>
                <input type="text" name="nacionalidade" placeholder="Nacionalidade">
                <input type="number" name="ano_nascimento" placeholder="Ano de Nascimento">
                <button type="submit" name="add">Adicionar Autor</button>
            </form>
        </div>

        <div class="list-section">
            <h2>Lista de Autores</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Nacionalidade</th>
                        <th>Ano de Nascimento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($autores as $autor): ?>
                    <tr>
                        <td><?= $autor['id_autor'] ?></td>
                        <td><?= htmlspecialchars($autor['nome']) ?></td>
                        <td><?= htmlspecialchars($autor['nacionalidade']) ?></td>
                        <td><?= $autor['ano_nascimento'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
