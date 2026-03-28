<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login">
    <h1>Login</h1>

    <?php
    if (!empty($_SESSION['erro_login'])) {
        echo '<div class="mensagem-erro">' . htmlspecialchars($_SESSION['erro_login']) . '</div>';
        unset($_SESSION['erro_login']);
    }
    ?>

    <form action="verificar_login.php" method="post">
        <input type="email" name="email" placeholder="Digite seu email" required><br><br>
        <input type="password" name="senha" placeholder="Digite sua senha" required><br><br>
        <button type="submit" class="enviar">Entrar</button>
    </form>
    <br>
    <a href="cadastre-se.php" class="link-cadastro">Ainda não sou cadastrado</a>
</div>

</body>
</html>