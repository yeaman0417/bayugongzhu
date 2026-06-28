<?php
require './auth.php';

$id = intval($_GET['id'] ?? 0);
if($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM article WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: index.php");
exit;
?>