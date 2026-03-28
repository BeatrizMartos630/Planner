<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="login">
    <h1>Cadastro</h1>

    <?php
    if (!empty($_SESSION['erro_cadastro'])) {
        echo '<div class="mensagem-erro">' . htmlspecialchars($_SESSION['erro_cadastro']) . '</div>';
        unset($_SESSION['erro_cadastro']);
    }
    ?>

    <form action="salvar_cadastro.php" method="post">
        <input type="text" name="nome" placeholder="Digite seu nome" required><br><br>
        <input type="email" name="email" placeholder="Digite seu email" required><br><br>
        <input type="password" name="senha" placeholder="Digite sua senha" required><br><br>
        <input type="password" name="confirma_senha" placeholder="Confirme sua senha" required><br><br>
        <button type="submit" class="enviar">Cadastrar</button>
    </form>
    <br>
    <a href="login.php">Já sou cadastrado(a)</a>
</div>
</body>
</html>