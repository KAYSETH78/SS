<?php 
session_start();
include("../../config/db.php");

if(!isset($_SESSION['user'])) die("Connexion requise");

if(isset($_POST['submit'])){
    $titre = htmlspecialchars($_POST['titre']);
    $desc = htmlspecialchars($_POST['description']);
    $prix = $_POST['prix'];

    $img = $_FILES['image']['name'];
    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));

    $allowed = ['jpg','png','jpeg'];

    if(!in_array($ext, $allowed)) die("Image invalide");

    move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/".$img);

    $stmt = $pdo->prepare("INSERT INTO articles(titre,description,prix,image,user_id) VALUES(?,?,?,?,?)");
    $stmt->execute([$titre,$desc,$prix,$img,$_SESSION['user']['id']]);
}
?>

<form method="POST" enctype="multipart/form-data">
<input name="titre" placeholder="Titre"><br>
<textarea name="description"></textarea><br>
<input name="prix" placeholder="Prix"><br>
<input type="file" name="image"><br>
<button name="submit">Publier</button>
</form>