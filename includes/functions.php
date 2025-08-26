<?php
require_once "config.php";

function getAutores() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM autores");
    $autores = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $autores[] = $row;
    }
    return $autores;
}

function addAutor($nome, $nacionalidade, $ano_nascimento) {
    global $conn;
    $stmt = mysqli_prepare($conn, "INSERT INTO autores (nome, nacionalidade, ano_nascimento) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssi", $nome, $nacionalidade, $ano_nascimento);
    mysqli_stmt_execute($stmt);
}

function getLivros($filtro = '') {
    global $conn;
    $sql = "SELECT l.*, a.nome AS autor_nome FROM livros l 
            JOIN autores a ON l.id_autor = a.id_autor 
            WHERE l.titulo LIKE ? OR a.nome LIKE ?";
    $stmt = mysqli_prepare($conn, $sql);
    $like_filter = "%$filtro%";
    mysqli_stmt_bind_param($stmt, "ss", $like_filter, $like_filter);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $livros = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $livros[] = $row;
    }
    return $livros;
}

function addLivro($titulo, $genero, $ano, $id_autor) {
    global $conn;
    if($ano > 1500 && $ano <= date('Y')) {
        $stmt = mysqli_prepare($conn, "INSERT INTO livros (titulo, genero, ano_publicacao, id_autor) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssii", $titulo, $genero, $ano, $id_autor);
        mysqli_stmt_execute($stmt);
        return true;
    }
    return false;
}

function getLeitores() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM leitores");
    $leitores = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $leitores[] = $row;
    }
    return $leitores;
}

function addLeitor($nome, $email, $telefone) {
    global $conn;
    $stmt = mysqli_prepare($conn, "INSERT INTO leitores (nome, email, telefone) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $telefone);
    mysqli_stmt_execute($stmt);
}

function livroDisponivel($id_livro) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM emprestimos WHERE id_livro = ? AND data_devolucao IS NULL");
    mysqli_stmt_bind_param($stmt, "i", $id_livro);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) === 0;
}

function emprestimosAtivos($id_leitor) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM emprestimos WHERE id_leitor = ? AND data_devolucao IS NULL");
    mysqli_stmt_bind_param($stmt, "i", $id_leitor);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result);
}

function addEmprestimo($id_livro, $id_leitor, $data_emprestimo) {
    global $conn;
    if(!livroDisponivel($id_livro)) return "Livro já emprestado!";
    if(emprestimosAtivos($id_leitor) >= 3) return "Leitor já tem 3 empréstimos ativos!";
    
    $stmt = mysqli_prepare($conn, "INSERT INTO emprestimos (id_livro, id_leitor, data_emprestimo) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iis", $id_livro, $id_leitor, $data_emprestimo);
    mysqli_stmt_execute($stmt);
    return true;
}

function devolverLivro($id_emprestimo, $data_devolucao) {
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE emprestimos SET data_devolucao = ? WHERE id_emprestimo = ?");
    mysqli_stmt_bind_param($stmt, "si", $data_devolucao, $id_emprestimo);
    mysqli_stmt_execute($stmt);
}
