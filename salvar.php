<?php
include 'database.php';

if ($_POST) {
    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];
    $status = $_POST['status'];
    $descricao = $_POST['descricao'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE products SET nome=?, categoria=?, preco=?, estoque=?, status=?, descricao=? WHERE id=?");
        $stmt->execute([$nome, $categoria, $preco, $estoque, $status, $descricao, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (nome, categoria, preco, estoque, status, descricao) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $categoria, $preco, $estoque, $status, $descricao]);
    }

    header('Location: index.php');
    exit;
}
?>