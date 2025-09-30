<?php
include 'database.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Produto</h1>
    <form action="salvar.php" method="post" onsubmit="formatarPrecoParaEnvio()">
        <input type="hidden" name="id" value="<?= $produto['id'] ?>">

        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

        <label>Categoria:</label>
        <select name="categoria" required>
            <option value="Eletrônicos" <?= $produto['categoria'] == 'Eletrônicos' ? 'selected' : '' ?>>Eletrônicos</option>
            <option value="Roupas" <?= $produto['categoria'] == 'Roupas' ? 'selected' : '' ?>>Roupas</option>
            <option value="Livros" <?= $produto['categoria'] == 'Livros' ? 'selected' : '' ?>>Livros</option>
        </select>

        <label>Preço:</label>
        <input type="text" id="preco" name="preco" value="R$ <?= number_format($produto['preco'], 2, ',', '.') ?>" required>

        <label>Estoque:</label>
        <input type="number" name="estoque" min="0" value="<?= $produto['estoque'] ?>" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="ativo" <?= $produto['status'] == 'ativo' ? 'selected' : '' ?>>Ativo</option>
            <option value="inativo" <?= $produto['status'] == 'inativo' ? 'selected' : '' ?>>Inativo</option>
        </select>

        <label>Descrição:</label>
        <textarea name="descricao" maxlength="500"><?= htmlspecialchars($produto['descricao']) ?></textarea>

        <button type="submit">Salvar</button>
    </form>
    <a href="index.php">Voltar</a>

    <script>
        const precoInput = document.getElementById('preco');
        
        precoInput.addEventListener('input', function(e) {
            let valor = e.target.value.replace(/\D/g, '');
            valor = (valor / 100).toFixed(2) + '';
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(?=(\d{3})+\,)/g, "$1.");
            e.target.value = valor ? 'R$ ' + valor : '';
        });

        function formatarPrecoParaEnvio() {
            let valor = precoInput.value.replace(/\D/g, '');
            valor = (valor / 100).toFixed(2);
            precoInput.value = valor;
        }

        precoInput.addEventListener('focus', function() {
            if (this.value === 'R$ 0,00') {
                this.value = 'R$ ';
            }
        });
    </script>
</body>
</html>