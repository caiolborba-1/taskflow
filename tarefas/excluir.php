<?php require '../config/database.php';
$id = (int) ($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare('DELETE FROM tarefas WHERE id=?')->execute([$id]);
}

header('Location: index.php');
exit;
