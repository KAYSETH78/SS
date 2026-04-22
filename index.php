<?php 
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        if($user['statut'] == 'bloqué') die("Compte bloqué");

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Connexion</title>
<style>
body {
    font-family: Arial;
    background: #0f172a;
    color: white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
form {
    background:#1e293b;
    padding:30px;
    border-radius:10px;
    width:300px;
}
input, button {
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:5px;
}
button {
    background:#3b82f6;
    color:white;
    cursor:pointer;
}
button:hover {
    background:#2563eb;
}
.error { color:red; }
</style>
</head>

<body>

<form method="POST">
<h2>Connexion</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Mot de passe" required>

<button name="login">Connexion</button>
</form>

</body>
</html>