```php
<?php

$habitacion = $_GET["habitacion"];
$entrada = $_GET["entrada"];
$salida = $_GET["salida"];

$precio = 0;

if($habitacion >= 100 && $habitacion < 200){
$precio = 500;
}

if($habitacion >= 200 && $habitacion < 300){
$precio = 800;
}

if($habitacion >= 300){
$precio = 1200;
}

$fecha1 = new DateTime($entrada);
$fecha2 = new DateTime($salida);
$noches = $fecha1->diff($fecha2)->days;

$total = $noches * $precio;

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Pago - Hotel Eclipse</title>

<style>

body{
margin:0;
font-family:Arial;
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
}

.caja{

position:relative;
z-index:2;

background:#16181d;
padding:40px;
border-radius:12px;
width:380px;

box-shadow:0 8px 25px rgba(0,0,0,0.8);

color:white;

}

h2{
text-align:center;
color:#f1c40f;
margin-bottom:20px;
}

.resumen{

background:#222;
padding:15px;
border-radius:8px;
margin-bottom:25px;

}

.resumen p{
margin:6px 0;
}

.total{
font-size:20px;
color:#2ecc71;
font-weight:bold;
}

.mercadopago{

display:block;
text-align:center;

background:#009ee3;
color:white;

padding:12px;
border-radius:6px;

margin-top:15px;

text-decoration:none;
font-weight:bold;

}

.mercadopago:hover{
background:#0084c2;
}

</style>

</head>

<body>

<div class="overlay"></div>

<div class="caja">

<h2>Pago de Reserva</h2>

<div class="resumen">

<p><b>Habitación:</b> <?php echo $habitacion; ?></p>
<p><b>Entrada:</b> <?php echo $entrada; ?></p>
<p><b>Salida:</b> <?php echo $salida; ?></p>
<p><b>Noches:</b> <?php echo $noches; ?></p>

<p class="total">Total: $<?php echo $total; ?></p>

</div>

<!-- BOTON PAYPAL -->

<div id="paypal-button-container"></div>

<script src="https://www.paypal.com/sdk/js?client-id=sb&currency=USD"></script>

<script>

paypal.Buttons({

createOrder: function(data, actions) {

return actions.order.create({

purchase_units: [{
amount: {
value: "<?php echo $total; ?>"
}
}]

});

},

onApprove: function(data, actions) {

return actions.order.capture().then(function(details) {

alert("Pago completado por " + details.payer.name.given_name);

window.location.href="confirmacion.php";

});

}

}).render('#paypal-button-container');

</script>

<!-- BOTON MERCADO PAGO -->

<a class="mercadopago"
href="https://www.mercadopago.com/"
target="_blank">

Pagar con Mercado Pago

</a>

</div>

</body>
</html>
```

