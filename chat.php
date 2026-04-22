<div id="chat"></div>

<form id="form">
<input id="msg">
<button>Envoyer</button>
</form>

<script>
let from = 1;
let to = 2;

function load(){
 fetch(`messages.php?from=${from}&to=${to}`)
 .then(res => res.json())
 .then(data=>{
   let html="";
   data.forEach(m=>{
     html += "<p>"+m.message+"</p>";
   });
   document.getElementById("chat").innerHTML = html;
 });
}

setInterval(load,1000);

document.getElementById("form").onsubmit = e=>{
 e.preventDefault();

 fetch("send.php",{
  method:"POST",
  headers:{"Content-Type":"application/x-www-form-urlencoded"},
  body:`from=${from}&to=${to}&message=${msg.value}`
 });
 msg.value="";
}
</script>
🛡️ 8. ADMIN (BLOQUER UTILISATEUR)
<?php include("../config/db.php");

if($_SESSION['user']['role'] !== 'admin') die("Accès refusé");

$res = $pdo->query("SELECT * FROM users");

foreach($res as $u){
 echo $u['nom']." ".$u['statut'];
 echo "<a href='?block=".$u['id']."'>Bloquer</a><br>";
}

if(isset($_GET['block'])){
 $stmt = $pdo->prepare("UPDATE users SET statut='bloqué' WHERE id=?");
 $stmt->execute([$_GET['block']]);
}
?>

