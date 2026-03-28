<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Planner</title>
    <link rel="stylesheet" href="criar_planner.css">
</head>
<body>
<div class="planner">
    <h1>Crie seu Planner</h1>

    <form action="salvar_planner.php" method="post">
        <label for="rotina">Digite suas anotações/rotina:</label><br>
        <textarea name="rotina" id="rotina" rows="10" cols="50" placeholder="Escreva aqui seu planner..." required></textarea>
        <br><br>
        <button type="submit">Salvar Planner</button>
    </form>

    <br>
    <a href="index.php"><button>Voltar</button></a>
</div>
</body>
</html>