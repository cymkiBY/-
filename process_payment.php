<?php
session_start();

require_once "config.php";

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$terminal = "T100000001";
$paymentType = $_POST['payment_type'] ?? "card";

$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}

$receipt = date("YmdHis") . rand(1000,9999);

$stmt = $pdo->prepare("
INSERT INTO payments
(
terminal_id,
receipt,
payment_type,
amount,
status
)
VALUES
(
?,
?,
?,
?,
'success'
)
");

$stmt->execute([
    $terminal,
    $receipt,
    $paymentType,
    $total
]);

$paymentId = $pdo->lastInsertId();

$stmtItem = $pdo->prepare("
INSERT INTO payment_items
(
payment_id,
product_name,
qty,
price
)
VALUES
(
?,
?,
?,
?
)
");

foreach($_SESSION['cart'] as $item){

    $stmtItem->execute([
        $paymentId,
        $item['name'],
        $item['qty'],
        $item['price']
    ]);

}

$_SESSION['last_receipt']=$receipt;
$_SESSION['last_total']=$total;
$_SESSION['last_payment']=$paymentType;
$_SESSION['last_items']=$_SESSION['cart'];

$_SESSION['cart']=[];

header("Location: receipt.php");
exit;
