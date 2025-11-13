<?php include "views/layout/header_footer.php"; ?>

<h2>Lista de Produtos</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Categoria</th>
        <th>Ações</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nome'] ?></td>
            <td>R$ <?= number_format($row['preco'], 2, ',', '.') ?></td>
            <td><?= $row['categoria'] ?></td>
            <td>
                <a href="index.php?acao=editar&id=<?= $row['id'] ?>">Editar</a> |
                <a href="index.php?acao=excluir&id=<?= $row['id'] ?>" onclick="return confirm('Excluir este produto?')">Excluir</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

    </main>
    <footer>
        <p>Atividade MVC - Curso Técnico</p>
    </footer>
</body>
</html>

