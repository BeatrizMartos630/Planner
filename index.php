<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Planner</title>
</head>
<body>
    <div class="header">
        <h1 class="titulo">Planner</h1>
        <div class="actions">

        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Usuário logado -->
            <p>Bem-vindo(a), <?= $_SESSION['user_nome'] ?>!</p>
            <a href="logout.php"><button class="logout">Sair</button></a>
        <?php else: ?>
            <!-- Usuário não logado -->
            <a href="login.php"><button class="login">Entrar</button></a>
            <a href="cadastre-se.php"><button class="cadastre-se">Cadastrar-se</button></a>
        <?php endif; ?>

        </div>
    </div>

    <h2 class="boas-vindas">Olá! Seja bem-vindo(a) ao Planner!!</h2>
    <p class="apresentacao">O planner visa manter a organização através de anotações.</p>

    <h2 class="boas-vindas">O que deseja?</h2>
    <div class="planner">
        <a href="criar_planner.php"><button class="criar">Criar planner</button></a>
        <a href="meus_planners.php"><button class="editar">Editar planner</button></a>
    </div>
</body>
</html>