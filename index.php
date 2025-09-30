<?php include 'database.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Gerenciar Produtos</h1>
    <a href="cadastrar.php" class="btn btn-edit">+ Novo Produto</a>

    <?php
    
    // Configuração da paginação
    $itensPorPagina = 5;
    $paginaAtual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $offset = ($paginaAtual - 1) * $itensPorPagina;

    // Contar total de produtos
    $stmtTotal = $pdo->query("SELECT COUNT(*) as total FROM products");
    $totalProdutos = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPaginas = ceil($totalProdutos / $itensPorPagina);

    // Buscar produtos com limite e offset
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $itensPorPagina, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['nome']) . "</td>
                    <td>{$row['categoria']}</td>
                    <td>R$ " . number_format($row['preco'], 2, ',', '.') . "</td>
                    <td>{$row['estoque']}</td>
                    <td>{$row['status']}</td>
                    <td>
                        <a href='editar.php?id={$row['id']}' class='btn btn-edit'>Editar</a>
                        <a href='excluir.php?id={$row['id']}' class='btn btn-delete' onclick='return confirm(\"Tem certeza que deseja excluir este produto?\")'>Excluir</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

    <div style="margin: 15px 0;">
        <strong>Total de produtos: <?= $totalProdutos ?></strong>
    </div>

    <?php if ($totalPaginas > 1): ?>
    <div class="paginacao">
        <?php if ($paginaAtual > 1): ?>
            <a href="?pagina=<?= $paginaAtual - 1 ?>" class="btn">← Anterior</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <?php if ($i == $paginaAtual): ?>
                <span class="pagina-atual"><?= $i ?></span>
            <?php else: ?>
                <a href="?pagina=<?= $i ?>" class="btn"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($paginaAtual < $totalPaginas): ?>
            <a href="?pagina=<?= $paginaAtual + 1 ?>" class="btn">Próxima →</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</body>
</html>