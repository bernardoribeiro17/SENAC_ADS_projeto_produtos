<?php include 'database.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastrar Novo Produto</h1>
    <form action="salvar.php" method="post" onsubmit="formatarPrecoParaEnvio()">
        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Categoria:</label>
        <select name="categoria" required>
            <option value="">Selecione</option>
            <option value="Eletrônicos">Eletrônicos</option>
            <option value="Roupas">Roupas</option>
            <option value="Livros">Livros</option>
        </select>

        <label>Preço:</label>
        <input type="text" id="preco" name="preco" required placeholder="R$ 0,00">

        <label>Estoque:</label>
        <input type="number" name="estoque" min="0" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="ativo">Ativo</option>
            <option value="inativo">Inativo</option>
        </select>

        <label>Descrição (opcional):</label>
        <textarea name="descricao" maxlength="500"></textarea>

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
            if (this.value === '') {
                this.value = 'R$ ';
            }
        });
    </script>
</body>
</html>