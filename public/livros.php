<?php
require_once "../includes/functions.php";

if(isset($_POST['add'])) {
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $ano = $_POST['ano_publicacao'];
    $id_autor = $_POST['id_autor'];
    
    if(addLivro($titulo, $genero, $ano, $id_autor)) {
        $message = "Livro adicionado com sucesso!";
    } else {
        $message = "Erro: Ano de publicação inválido!";
    }
    header("Location: livros.php?message=" . urlencode($message));
    exit();
}

$filtro = $_GET['filtro'] ?? '';
$livros = getLivros($filtro);
$autores = getAutores();
$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livros - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciamento de Livros</h1>
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="autores.php">Autores</a></li>
                <li><a href="livros.php">Livros</a></li>
                <li><a href="leitores.php">Leitores</a></li>
                <li><a href="emprestimos.php">Empréstimos</a></li>
            </ul>
        </nav>

        <?php if($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php endif; ?>

        <div class="search-section">
            <h2>Pesquisar Livros</h2>
            <form method="GET">
                <input type="text" name="filtro" placeholder="Pesquisar por título ou autor..." value="<?= htmlspecialchars($filtro) ?>">
                <button type="submit">Pesquisar</button>
                <a href="livros.php" class="button">Limpar</a>
            </form>
        </div>

        <div class="form-section">
            <h2>Adicionar Novo Livro</h2>
            <form method="POST">
                <input type="text" name="titulo" placeholder="Título do Livro" required>
                <input type="text" name="genero" placeholder="Gênero">
                <input type="number" name="ano_publicacao" placeholder="Ano de Publicação" min="1500" max="<?= date('Y') ?>" required>
                <select name="id_autor" required>
                    <option value="">Selecione um Autor</option>
                    <?php foreach($autores as $autor): ?>
                    <option value="<?= $autor['id_autor'] ?>"><?= htmlspecialchars($autor['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="add">Adicionar Livro</button>
            </form>
        </div>

        <div class="list-section">
            <h2>Lista de Livros</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Gênero</th>
                        <th>Ano</th>
                        <th>Autor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($livros as $livro): ?>
                    <tr>
                        <td><?= $livro['id_livro'] ?></td>
                        <td><?= htmlspecialchars($livro['titulo']) ?></td>
                        <td><?= htmlspecialchars($livro['genero']) ?></td>
                        <td><?= $livro['ano_publicacao'] ?></td>
                        <td><?= htmlspecialchars($livro['autor_nome']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
