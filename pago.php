```php
<?php
session_start();

$total = 0;

if(isset($_SESSION['carrito'])){

foreach($_SESSION['carrito'] as $item){

if(is_array($item)){

$subtotal = $item['precio'] * $item['cantidad'];

$total += $subtotal;

}

}

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PayPal Checkout</title>

<!-- SDK REAL PAYPAL -->
<script src="https://www.paypal.com/sdk/js?client-id=test&currency=USD"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg, #ffe6f0, #fff0f5);
    font-family: 'Segoe UI', sans-serif;
}

.contenedor{
    width:450px;
    margin:auto;
    margin-top:50px;
    background:white;
    padding:35px;
    border-radius:25px;
    box-shadow:0px 8px 25px rgba(255, 182, 193, 0.4);
    border:2px solid #ffd6e7;
}

.logo{
    width:120px;
    display:block;
    margin:auto;
    margin-bottom:20px;
}

.total{
    text-align:center;
    background:#fff0f5;
    padding:15px;
    border-radius:15px;
    margin-bottom:25px;
    color:#d63384;
    font-weight:bold;
    border:1px solid #ffc2d6;
}

h1, h2, h3{
    color:#d63384;
    text-align:center;
}

input, select{
    width:100%;
    padding:12px;
    border:1px solid #ffc2d6;
    border-radius:12px;
    margin-bottom:15px;
    outline:none;
}

input:focus, select:focus{
    border-color:#ff69b4;
    box-shadow:0 0 8px rgba(255,105,180,0.3);
}

button{
    width:100%;
    padding:12px;
    background:#ff69b4;
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

button:hover{
    background:#e754a0;
    transform:scale(1.03);
}

</style>
</head>
<body>

<div class="contenedor">

<img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg"
class="logo">

<div class="total">

<h4>Total a pagar</h4>

<h2>
$<?php echo number_format($total,2); ?>
</h2>

</div>

<!-- BOTÓN REAL PAYPAL -->
<div id="paypal-button-container"></div>

</div>

<script>

paypal.Buttons({

style: {
layout: 'vertical',
color: 'gold',
shape: 'pill',
label: 'paypal'
},

createOrder: function(data, actions) {

return actions.order.create({

purchase_units: [{
amount: {
value: '<?php echo number_format($total,2); ?>'
}
}]

});

},

onApprove: function(data, actions) {

return actions.order.capture().then(function(details) {

window.location.href = "vaciar_carrito.php";

});

}

}).render('#paypal-button-container');

</script>

</body>
</html>
```
