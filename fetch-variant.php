<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
session_start();
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$product_name = $_POST['product'];
$warehouse = $_POST['warehouse'];
if($warehouse=='Admin' || $warehouse==''){
$subquery=" and user_type='0' and from_id='1001'";
}else{
$subquery=" and user_type='1' and from_id='".$warehouse."'";
}
$Usertype=$_SESSION['USERTYPE'];
if($product_name!='') {

$select_variant=mysqli_query($conn,"select variant from product where id='$product_name' "); 
$row_variant=mysqli_fetch_array($select_variant);

$sel_stock=mysqli_query($conn,"select balance_stock from stock where product_id='$product_name' $subquery order by id desc limit 1"); 
$row_stock=mysqli_fetch_array($sel_stock);
if($row_stock['balance_stock']==''){
$total_stock=0;
}else{
$total_stock=$row_stock['balance_stock'];
}
$data=[$total_stock,$row_variant['variant']];
echo json_encode($data);
}
?>