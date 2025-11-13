<?php include "views/layout/header_footer.php"; ?>

<h2>Editar Produto</h2>

<form action="index.php?acao=atualizar" method="POST">
    <input type="hidden" name="id" value="<?= $dados['id'] ?>">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= $dados['nome'] ?>" required><br><br>

    <label>Preço:</label><br>
    <input type="number" step="0.01" name="preco" value="<?= $dados['preco'] ?>" required><br><br>

    <label>Categoria:</label><br>
    <input type="text" name="categoria" value="<?= $dados['categoria'] ?>" required><br><br>

    <input type="submit" value="Atualizar">
</form>


    </main>
    <footer>
        <p>Atividade MVC - Curso Técnico</p>
    </footer>
</body>
</html>
