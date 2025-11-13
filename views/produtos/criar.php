<?php include "views/layout/header_footer.php"; ?>

<h2>Adicionar Novo Produto</h2>

<form action="index.php?acao=criar" method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Preço:</label><br>
    <input type="number" step="0.01" name="preco" required><br><br>

    <label>Categoria:</label><br>
    <input type="text" name="categoria" required><br><br>

    <input type="submit" value="Salvar">
</form>

    </main>
    <footer>
        <p>Atividade MVC - Curso Técnico</p>
    </footer>
</body>
</html>

