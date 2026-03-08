```php
<?php

$mensaje="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$usuario=$_POST["usuario"];
$password=$_POST["password"];

/* usuario de prueba */

if($usuario=="admin" && $password=="1234"){

header("Location: panel.php");
exit();

}else{

$mensaje="Usuario o contraseña incorrectos";

}

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Login - Hotel Eclipse</title>

<style>

body{
font-family:Arial;
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;

/* imagen de fondo */

background-image:url("https://images.unsplash.com/photo-1566073771259-6a8506099945");
background-size:cover;
background-position:center;
}

.overlay{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.7);
z-index:0;
}

.login-box{
position:relative;
z-index:1;
background:#16181d;
padding:40px;
border-radius:10px;
width:320px;
box-shadow:0 5px 20px rgba(0,0,0,0.8);
}

.logo{
text-align:center;
color:#f1c40f;
font-size:28px;
margin-bottom:10px;
font-weight:bold;
}

h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:10px;
margin-top:10px;
border:none;
border-radius:6px;
}

button{
width:100%;
padding:10px;
margin-top:15px;
background:#f1c40f;
border:none;
border-radius:6px;
font-weight:bold;
cursor:pointer;
}

button:hover{
background:#d4ac0d;
}

.registro-btn{
display:block;
text-align:center;
background:#2ecc71;
padding:10px;
margin-top:10px;
border-radius:6px;
text-decoration:none;
color:black;
font-weight:bold;
}

.registro-btn:hover{
background:#27ae60;
}

.error{
background:#c0392b;
padding:10px;
border-radius:5px;
margin-bottom:10px;
text-align:center;
}

.volver{
text-align:center;
margin-top:15px;
}

.volver a{
color:#ccc;
text-decoration:none;
}

.volver a:hover{
color:white;
}

</style>

</head>

<body>

<div class="overlay"></div>

<div class="login-box">

<div class="logo">Hotel Eclipse</div>

<h2>Iniciar Sesión</h2>

<?php
if($mensaje!=""){
echo "<div class='error'>$mensaje</div>";
}
?>

<form method="POST">

<label>Usuario</label>
<input type="text" name="usuario" required>

<label>Contraseña</label>
<input type="password" name="password" required>

<button type="submit">Entrar</button>

<a href="registro.php" class="registro-btn">Registrarte</a>

</form>

<div class="volver">
<a href="index.html">Volver al inicio</a>
</div>

</div>

</body>
</html>
```
