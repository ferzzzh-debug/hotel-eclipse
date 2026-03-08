```php
<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$habitacion = $_POST["habitacion"];
$entrada = $_POST["entrada"];
$salida = $_POST["salida"];

/* redirige a pagina de pago */

header("Location: pago.php?habitacion=$habitacion&entrada=$entrada&salida=$salida");
exit();

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reservas - Hotel Eclipse</title>

<style>

body{
font-family:Arial;
margin:0;
background:#0b0c10;
color:white;
}

header{
background:#111;
padding:20px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
color:#f1c40f;
font-size:24px;
font-weight:bold;
}

.container{
width:95%;
margin:auto;
margin-top:40px;
}

.habitaciones{
display:grid;
grid-template-columns:repeat(auto-fit, minmax(260px,1fr));
gap:20px;
}

.card{
background:#16181d;
border-radius:10px;
padding:15px;
width:260px;
box-shadow:0 4px 12px rgba(0,0,0,0.6);
}

.card img{
width:100%;
height:140px;
object-fit:cover;
border-radius:6px;
margin-bottom:8px;
}

.card h3{
color:#f1c40f;
font-size:18px;
margin:5px 0;
}

.card p{
margin:3px 0;
}

.hotel-map{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:6px;
margin-top:10px;
}

.room{
background:#2c2f36;
padding:8px;
text-align:center;
border-radius:4px;
font-size:13px;
cursor:pointer;
}

.room:hover{
background:#f1c40f;
color:black;
}

.selected{
background:#27ae60 !important;
}

input, button{
width:100%;
padding:8px;
margin-top:8px;
border-radius:5px;
border:none;
}

button{
background:#f1c40f;
font-weight:bold;
cursor:pointer;
}

button:hover{
background:#d4ac0d;
}

</style>

</head>

<body>

<header>

<div class="logo">Hotel Eclipse</div>

<a href="index.html" style="color:white;text-decoration:none;">
Inicio
</a>

</header>

<div class="container">

<h2>Selecciona tu habitación</h2>

<div class="habitaciones">

<!-- Habitacion Individual -->

<div class="card">

<img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a">

<h3>Habitación Individual</h3>
<p>$500 por noche</p>

<form method="POST">

<input type="hidden" name="habitacion" id="habitacion1">

<div class="hotel-map">

<div class="room" onclick="seleccionar('101','habitacion1',this)">101</div>
<div class="room" onclick="seleccionar('102','habitacion1',this)">102</div>
<div class="room" onclick="seleccionar('103','habitacion1',this)">103</div>
<div class="room" onclick="seleccionar('104','habitacion1',this)">104</div>

</div>

<label>Entrada</label>
<input type="date" name="entrada" required>

<label>Salida</label>
<input type="date" name="salida" required>

<button type="submit">Reservar</button>

</form>

</div>

<!-- Habitacion Doble -->

<div class="card">

<img src="https://images.unsplash.com/photo-1590490360182-c33d57733427">

<h3>Habitación Doble</h3>
<p>$800 por noche</p>

<form method="POST">

<input type="hidden" name="habitacion" id="habitacion2">

<div class="hotel-map">

<div class="room" onclick="seleccionar('201','habitacion2',this)">201</div>
<div class="room" onclick="seleccionar('202','habitacion2',this)">202</div>
<div class="room" onclick="seleccionar('203','habitacion2',this)">203</div>
<div class="room" onclick="seleccionar('204','habitacion2',this)">204</div>

</div>

<label>Entrada</label>
<input type="date" name="entrada" required>

<label>Salida</label>
<input type="date" name="salida" required>

<button type="submit">Reservar</button>

</form>

</div>

<!-- Suite -->

<div class="card">

<img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b">

<h3>Suite Eclipse</h3>
<p>$1200 por noche</p>

<form method="POST">

<input type="hidden" name="habitacion" id="habitacion3">

<div class="hotel-map">

<div class="room" onclick="seleccionar('301','habitacion3',this)">301</div>
<div class="room" onclick="seleccionar('302','habitacion3',this)">302</div>

</div>

<label>Entrada</label>
<input type="date" name="entrada" required>

<label>Salida</label>
<input type="date" name="salida" required>

<button type="submit">Reservar</button>

</form>

</div>

</div>

</div>

<script>

function seleccionar(num,id,elemento){

document.getElementById(id).value=num;

let rooms=elemento.parentElement.querySelectorAll(".room");

rooms.forEach(r=>{
r.classList.remove("selected");
});

elemento.classList.add("selected");

}

</script>

</body>
</html>
```
