<?php
require_once "../includes/functions.php";

if(isset($_POST['add_emprestimo'])) {
    $id_livro = $_POST['id_livro'];
    $id_leitor = $_POST['id_leitor'];
    $data_emprestimo = $_POST['data_emprestimo'];
    
    $result = addEmprestimo($id_livro, $id_leitor, $data_emprestimo);
    if($result === true) {
        $message = "Empréstimo realizado com sucesso!";
    } else {
        $message = $result;
    }
    header("Location: emprestimos.php?message=" . urlencode($message));
    exit();
}

if(isset($_POST['devolver'])) {
    $id_emprestimo = $_POST['id_emprestimo'];
    $data_devolucao = $_POST['data_devolucao'];
    
    devolverLivro($id_emprestimo, $data_devolucao);
    header("Location: emprestimos.php?message=Devolução realizada com sucesso!");
    exit();
}

global $conn;
$livros = mysqli_query($conn, "SELECT * FROM livros");
$livros_data = [];
while ($row = mysqli_fetch_assoc($livros)) {
    $livros_data[] = $row;
}

$leitores = getLeitores();

$emprestimos_query = mysqli_query($conn, "
    SELECT e.*, l.titulo, le.nome as leitor_nome 
    FROM emprestimos e 
    JOIN livros l ON e.id_livro = l.id_livro 
    JOIN leitores le ON e.id_leitor = le.id_leitor 
    ORDER BY e.data_emprestimo DESC
");
$emprestimos = [];
while ($row = mysqli_fetch_assoc($emprestimos_query)) {
    $emprestimos[] = $row;
}

$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empréstimos - Sistema de Biblioteca</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciamento de Empréstimos</h1>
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

        <div class="form-section">
            <h2>Novo Empréstimo</h2>
            <form method="POST">
                <select name="id_livro" required>
                    <option value="">Selecione um Livro</option>
                    <?php foreach($livros_data as $livro): 
                        $disponivel = livroDisponivel($livro['id_livro']);
                    ?>
                    <option value="<?= $livro['id_livro'] ?>" <?= !$disponivel ? 'disabled' : '' ?>>
                        <?= htmlspecialchars($livro['titulo']) ?> 
                        <?= !$disponivel ? '(Indisponível)' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                
                <select name="id_leitor" required>
                    <option value="">Selecione um Leitor</option>
                    <?php foreach($leitores as $leitor): 
                        $emprestimos_ativos = emprestimosAtivos($leitor['id_leitor']);
                    ?>
                    <option value="<?= $leitor['id_leitor'] ?>" <?= $emprestimos_ativos >= 3 ? 'disabled' : '' ?>>
                        <?= htmlspecialchars($leitor['nome']) ?> 
                        <?= $emprestimos_ativos >= 3 ? '(Limite atingido)' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                
                <input type="date" name="data_emprestimo" value="<?= date('Y-m-d') ?>" required>
                <button type="submit" name="add_emprestimo">Registrar Empréstimo</button>
            </form>
        </div>

        <div class="form-section">
            <h2>Registrar Devolução</h2>
            <form method="POST">
                <select name="id_emprestimo" required>
                    <option value="">Selecione um Empréstimo</option>
                    <?php foreach($emprestimos as $emprestimo): 
                        if($emprestimo['data_devolucao'] === null): ?>
                    <option value="<?= $emprestimo['id_emprestimo'] ?>">
                        <?= htmlspecialchars($emprestimo['titulo']) ?> - 
                        <?= htmlspecialchars($emprestimo['leitor_nome']) ?> - 
                        <?= $emprestimo['data_emprestimo'] ?>
                    </option>
                    <?php endif; endforeach; ?>
                </select>
                
                <input type="date" name="data_devolucao" value="<?= date('Y-m-d') ?>" required>
                <button type="submit" name="devolver">Registrar Devolução</button>
            </form>
        </div>

        <div class="list-section">
            <h2>Histórico de Empréstimos</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Livro</th>
                        <th>Leitor</th>
                        <th>Data Empréstimo</th>
                        <th>Data Devolução</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($emprestimos as $emprestimo): ?>
                    <tr>
                        <td><?= $emprestimo['id_emprestimo'] ?></td>
                        <td><?= htmlspecialchars($emprestimo['titulo']) ?></td>
                        <td><?= htmlspecialchars($emprestimo['leitor_nome']) ?></td>
                        <td><?= $emprestimo['data_emprestimo'] ?></td>
                        <td><?= $emprestimo['data_devolucao'] ?? 'Pendente' ?></td>
                        <td><?= $emprestimo['data_devolucao'] === null ? 'Ativo' : 'Devolvido' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
