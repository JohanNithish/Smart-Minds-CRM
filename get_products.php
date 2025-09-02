<?php
include 'dilg/cnt/join.php';

echo '<option value="">Select Product</option>';
$sql_product = mysqli_query($conn, "SELECT * FROM product WHERE status='1' ORDER BY product_name ASC");
while($row_product = mysqli_fetch_array($sql_product)) {
  echo '<option value="'.$row_product['id'].'">'.$row_product['product_name'].'</option>';
}
?>