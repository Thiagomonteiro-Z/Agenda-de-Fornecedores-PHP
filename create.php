<?php

    include_once("templates/header.php");

?>

    <div class="container">
        <?php include_once("templates/backbtn.html"); ?>
        <h1 id="main-title">Criar Fornecedor</h1>
        <form id="create-form" action="config/process.php" method="POST">
            <input type="hidden" name="type" value="create">
            <div class="form-group">
                <label for="name">Nome do Fornecedor:</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Digite o nome do fornecedor" required>
            </div>
            <div class="form-group">
                <label for="phone">Telefone:</label>
                <input type="number" class="form-control" id="phone" name="phone" placeholder="Digite o telefone" required>
            </div>
            <div class="form-group">
                <label for="name">Email:</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Digite o email" required>
            </div>
            <div class="form-group">
                <label for="observations">Observações:</label>
                <textarea type="text" class="form-control" id="observations" name="observations" placeholder="Digite as observações" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Cadastrar</button>
        </form>
    </div>

<?php

    include_once("templates/footer.php");

?>