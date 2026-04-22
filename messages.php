

<?php
include("../config/db.php");

$stmt = $pdo->prepare("SELECT * FROM messages 
WHERE (expediteur_id=? AND recepteur_id=?) 
OR (expediteur_id=? AND recepteur_id=?) 
ORDER BY created_at ASC");

$stmt->execute([$_GET['from'],$_GET['to'],$_GET['to'],$_GET['from']]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>