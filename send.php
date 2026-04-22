<?php
include("../config/db.php");

$stmt = $pdo->prepare("INSERT INTO messages(expediteur_id,recepteur_id,message) VALUES(?,?,?)");
$stmt->execute([$_POST['from'], $_POST['to'], $_POST['message']]);
?>
