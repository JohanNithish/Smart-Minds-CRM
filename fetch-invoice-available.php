<?php
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');

$warehouse_id = $_POST['warehouse_id'];
$products = json_decode($_POST['products'], true);
$response = ['success' => false, 'stock_data' => []];
if ($warehouse_id == 'Admin' || $warehouse_id=='') {
$subquery = " and user_type='0' and from_id='1001'";
} else {
$subquery = " and user_type='1' and from_id='$warehouse_id'";
}

if ($warehouse_id!='' && $products!='') {
foreach ($products as $product) {
$product_id = $product['id'];
$index = $product['index'];

$sel_balance_stock = mysqli_query($conn, "select balance_stock from stock where product_id='$product_id' $subquery order by id desc limit 1");

// if (!$result) {
// die(json_encode(['success' => false, 'error' => mysqli_error($conn)])); // Debugging
// }

$stock_row = mysqli_fetch_array($sel_balance_stock);
if ($stock_row) {
    $total_stock = $stock_row['balance_stock'];
} else {
    $total_stock = 0;
}

$response['stock_data'][] = ['index' => $index, 'total_stock' => $total_stock];
}

$response['success'] = true;
}

echo json_encode($response);
?>
