<?php
session_start();

if(!isset($_SESSION['last_receipt'])){
    header("Location:index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>

<meta charset="UTF-8">

<title>Чек</title>

<style>

body{

background:#111;
color:white;
font-family:Arial;
display:flex;
justify-content:center;
padding:40px;

}

.receipt{

width:420px;

background:#fff;

color:#000;

padding:30px;

border-radius:12px;

}

h2{

text-align:center;

}

.item{

display:flex;

justify-content:space-between;

padding:8px 0;

border-bottom:1px dashed #ccc;

}

.total{

margin-top:20px;

font-size:24px;

font-weight:bold;

text-align:right;

}

.success{

text-align:center;

font-size:30px;

color:green;

margin-bottom:20px;

}

button{

margin-top:25px;

width:100%;

padding:15px;

background:#28a745;

color:white;

border:none;

font-size:18px;

cursor:pointer;

}

</style>

</head>

<body>

<div class="receipt">

<div class="success">
✔ ОПЛАТА ПРОШЛА
</div>

<h2>КАССОВЫЙ ЧЕК</h2>

<hr>

<p>

Чек:

<b><?= $_SESSION['last_receipt']?></b>

</p>

<p>

Дата:

<?=date("d.m.Y H:i:s")?>

</p>

<hr>

<?php

foreach($_SESSION['last_items'] as $item){

?>

<div class="item">

<div>

<?=$item['name']?>

</div>

<div>

<?=$item['qty']?> × <?=$item['price']?> ₽

</div>

</div>

<?php } ?>

<div class="total">

ИТОГО:

<?=number_format($_SESSION['last_total'],2,'.',' ')?> ₽

</div>

<form action="index.php">

<button>

НОВАЯ ПРОДАЖА

</button>

</form>

</div>

</body>

</html>
