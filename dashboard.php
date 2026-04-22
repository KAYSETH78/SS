<?php 
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])) header("Location: index.php");

$res = $pdo->query("SELECT * FROM articles");
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background:#0f172a;
    color:white;
}
.container {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    padding:20px;
}
.card {
    background:#1e293b;
    padding:15px;
    border-radius:10px;
    text-align:center;
}
img {
    width:100%;
    border-radius:10px;
}
</style>
</head>

<body>

<h2 style="text-align:center;">Dashboard</h2>

<div class="container">
<?php foreach($res as $row): ?>
<div class="card">
    <h3><?= htmlspecialchars($row['titre']) ?></h3>
    <p><?= $row['prix'] ?> $</p>
    <img src="../uploads/<?= $row['image'] ?>">
</div>
<?php endforeach; ?>
</div>

</body>
</html>