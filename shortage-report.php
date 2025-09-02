<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$Usertype=$_SESSION['USERTYPE'];


$select_invoice=mysqli_query($conn,"select * from order_payment where 1=1 and is_shortage=1"); 
$num_rows = mysqli_num_rows($select_invoice);


$sel_total_shortage=mysqli_query($conn,"select count(id) as Noofinvoice,coalesce(sum(paid_amount),0) as TotalShortageAmount from order_payment where 1=1 and is_shortage=1"); 
$row_shortage = mysqli_fetch_array($sel_total_shortage);
?>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-3 text-dark">Shortage Report</h5>
</div>
<?  
if($num_rows>>0){ 
?>
<div class="pb-3 d-flex gap-4"><h5>Total: <small class="text-danger ">₹ <? echo $row_shortage['TotalShortageAmount'];?> </small></h5>  <h5>No of Invoice: <small class="text-danger "><?=$row_shortage['Noofinvoice'];?></small></h5></div>
<div class="card srch-top">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="d-none">SNo</th>
<th>Created Details</th>
<th>Customer Details</th>
<th>No. of Item</th>
<th>Shortage Amount</th>
<th>Taxable</th>
<th>GST Amount</th>
<th>Net Amount</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_invoice=mysqli_fetch_array($select_invoice))
{ 
$SNo = $SNo + 1; 
$id=$row_invoice['id'];
$OrderID=$row_invoice['order_id'];
$ShortageAmount=$row_invoice['paid_amount'];
$sel_order = mysqli_query($conn,"select * from order_confirmation where id='$OrderID'");
$Row_orders = mysqli_fetch_array($sel_order);
$customer_name=$Row_orders['customer_name'];
$company_name=$Row_orders['company_name'];
$quotation_id=$Row_orders['quotation_id'];
$mobile=$Row_orders['mobile'];
$customer_type=$Row_orders['customer_type'];
$products_count=$Row_orders['products_count'];
$brand_name=$Row_orders['brand_name'];
$product_amount=$Row_orders['product_amount'];
$gst_amount=$Row_orders['gst_amount'];
$warehouse_id=$Row_orders['warehouse_id'];
$total_order_amount=$Row_orders['total_order_amount'];
$created_datetime=$Row_orders['created_datetime'];
?>
<tr>
<td class="d-none"><?=$SNo; ?></td>
<td><?=date("d-m-Y", strtotime($created_datetime));?></td>
<td><?if($company_name!='')echo "<b>".$company_name."&nbsp;</b><br>"; ?><?=$customer_name; ?>&nbsp;<br><?=$mobile; ?>&nbsp;<br><?=$customer_type; ?></td>
<td><?=$products_count;?> <?if($products_count>>'1')echo "Items"; else echo "Item"; ?></td>
<td>₹<?=$ShortageAmount;?></td>
<td>₹<?=$product_amount;?></td>
<td>₹<?if($gst_amount!='')echo $gst_amount; else echo "0"; ?></td>
<td>₹<?=$total_order_amount; ?></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else{ echo "No Records Found";  } ?>
<?php
}
include 'template.php';
?>