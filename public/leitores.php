<?php
require_once "../includes/functions.php";

if(isset($_POST['add'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    
    addLeitor($nome, $email, $telefone);
    header("Location: leitores.php");
    exit();
}

$leitores = getLeitores();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitores - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciamento de Leitores</h1>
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
            <h2>Adicionar Novo Leitor</h2>
            <form method="POST">
                <input type="text" name="nome" placeholder="Nome do Leitor" required>
                <input type="email" name="email" placeholder="Email">
                <input type="tel" name="telefone" placeholder="Telefone">
                <button type="submit" name="add">Adicionar Leitor</button>
            </form>
        </div>

        <div class="list-section">
            <h2>Lista de Leitores</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($leitores as $leitor): ?>
                    <tr>
                        <td><?= $leitor['id_leitor'] ?></td>
                        <td><?= htmlspecialchars($leitor['nome']) ?></td>
                        <td><?= htmlspecialchars($leitor['email']) ?></td>
                        <td><?= htmlspecialchars($leitor['telefone']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
