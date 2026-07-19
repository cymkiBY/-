<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add'])) {

    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $qty = intval($_POST['qty']);

    if ($name != "" && $price > 0 && $qty > 0) {

        $_SESSION['cart'][] = [
            'name'=>$name,
            'price'=>$price,
            'qty'=>$qty
        ];

    }

}

if(isset($_POST['clear'])){
    $_SESSION['cart']=[];
}

$total=0;

foreach($_SESSION['cart'] as $item){
    $total += $item['price']*$item['qty'];
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>

<meta charset="UTF-8">

<title>Terminal POS</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

background:#111;

color:#fff;

height:100vh;

display:flex;

justify-content:center;

align-items:center;

}

.container{

width:1200px;

height:700px;

background:#1b1b1b;

border-radius:20px;

display:flex;

overflow:hidden;

box-shadow:0 0 40px rgba(0,0,0,.5);

}

.left{

width:60%;

padding:40px;

}

.right{

width:40%;

background:#242424;

padding:30px;

overflow:auto;

}

h1{

font-size:34px;

margin-bottom:30px;

}

.total{

font-size:70px;

font-weight:bold;

margin:30px 0;

color:#00ff99;

}

input{

width:100%;

padding:15px;

font-size:18px;

margin-top:15px;

border:none;

border-radius:10px;

}

button{

margin-top:20px;

padding:18px;

width:100%;

border:none;

border-radius:12px;

font-size:20px;

cursor:pointer;

}

.add{

background:#007bff;

color:white;

}

.pay{

background:#00aa44;

color:white;

}

.clear{

background:#cc2222;

color:white;

}

.item{

display:flex;

justify-content:space-between;

padding:12px;

margin-top:10px;

background:#333;

border-radius:10px;

}

.payment{

display:grid;

grid-template-columns:1fr 1fr;

gap:15px;

margin-top:40px;

}

.paybtn{

height:90px;

font-size:25px;

}

</style>

</head>

<body>

<div class="container">

<div class="left">

<h1>💳 TERMINAL POS</h1>

<div class="total">

<?=number_format($total,2,'.',' ')?> ₽

</div>

<form method="post">

<input
type="text"
name="name"
placeholder="Название товара"
required>

<input
type="number"
step="0.01"
name="price"
placeholder="Цена">

<input
type="number"
name="qty"
value="1">

<button class="add" name="add">

Добавить товар

</button>

</form>

<div class="payment">

<button class="paybtn pay">

💳 Карта

</button>

<button class="paybtn">

📱 QR

</button>

<button class="paybtn">

💵 Наличные

</button>

<form method="post">

<button class="paybtn clear" name="clear">

Очистить

</button>

</form>

</div>

</div>

<div class="right">

<h2>

Корзина

</h2>

<br>

<?php

foreach($_SESSION['cart'] as $item){

echo "<div class='item'>";

echo "<div>".$item['name']."</div>";

echo "<div>".$item['qty']." × ".$item['price']."</div>";

echo "</div>";

}

?>

</div>

</div>

</body>

</html>
