<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$conn = new mysqli("localhost", "root", "", "planner_db");
if ($conn->connect_error) die("Erro: " . $conn->connect_error);

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, descricao FROM rotinas WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="meus_planners.css">
    <title>Meus Planners</title>
</head>
<body>
    <h1>Meus Planners</h1>
    
<div class="planners">
    <ul>
        <?php while ($planner = $result->fetch_assoc()): ?>
            <li>
                <?= htmlspecialchars($planner['descricao']) ?>
                - <a href="editar_planner.php?id=<?= $planner['id'] ?>">Editar</a>
            </li>
        <?php endwhile; ?>
    </ul>
    </div>
    <br>
    <a href="index.php"><button>Voltar ao Início</button></a>
</body>
</html>