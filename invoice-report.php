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

if($warehouse_name!='' && $warehouse_name!='Admin'){
$subquery .="  and warehouse_id='$warehouse_name' and user_type='1'";
}elseif ($warehouse_name=='Admin') {
$subquery .="  and warehouse_id='1001' and user_type='0'" ;
}
if($fromDate =='' && $endDate ==''){
$fromDate=date("Y-m-01");
$endDate=date('Y-m-t');
}
if($Usertype!=0){
	$subquery .="  and created_by='".$_SESSION['UID']."'";
}
$select_invoice=mysqli_query($conn,"select * from order_confirmation where 1=1 and is_deleted=0 and is_pending=0 and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') $subquery order by id desc ");
$num_rows=mysqli_num_rows($select_invoice);
 
$select_tot=mysqli_query($conn,"select coalesce(sum(total_order_amount),0) as TotalAmount from order_confirmation where 1=1 and is_deleted=0 and is_pending=0 and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') $subquery");
$rows_total=mysqli_fetch_array($select_tot);
$Total_Amount=$rows_total['TotalAmount'];
?>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Invoice Report</h5>
</div>
<hr>


<form action="<?=$_SERVER['PHP_SELF'];?>" method="post">
<div class="row">
<?if($Usertype==0){?>
<div class="col-xl-3" >
<label for="inputLastName" class="form-label mt-20">Select Warehouse</label>
<select class="multiple-select" name="warehouse_name">
<option value="">All</option>
<option value="Admin" <? if($warehouse_name == "Admin") { ?>selected<? } ?>>Admin</option>
<? 
$sql_warehouse=mysqli_query($conn,"select * from  warehouse ORDER BY warehouse_name asc"); 
while($row_warehouse=mysqli_fetch_array($sql_warehouse))
{
?>
<option value="<?=$row_warehouse['id']?>" <? if($row_warehouse['id'] == $warehouse_name) { ?>selected<? } ?> ><?=$row_warehouse['warehouse_name'];?> (<?=$row_warehouse['incharge_name'];?>)</option>
<?
}
?>
</select>
</div><? } ?>

<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>" name="fromDate">

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>" name="endDate">

</div>
<div class="col-md-1 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>

<?  
if($num_rows>>0){ 
?>
<div class="pb-3 d-flex gap-4"><h5>Total: <small class="text-danger ">₹ <? if($Total_Amount>>0){echo round($Total_Amount, 2);}?></small></h5> <h5>No of Invoice: <small class="text-danger "><?=$num_rows;?></small></h5></div>
<div class="card srch-top">
<div class="card-body">
<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="d-none">SNo</th>
<th>Created Details</th>
<th>Converted<br>Time Period</th>
<th>Customer Details</th>
<th>No. of Item</th>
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
$customer_name=$row_invoice['customer_name'];
$company_name=$row_invoice['company_name'];
$quotation_id=$row_invoice['quotation_id'];
$mobile=$row_invoice['mobile'];
$customer_type=$row_invoice['customer_type'];
$products_count=$row_invoice['products_count'];
$brand_name=$row_invoice['brand_name'];
$product_amount=$row_invoice['product_amount'];
$gst_amount=$row_invoice['gst_amount'];
$warehouse_id=$row_invoice['warehouse_id'];
$total_order_amount=$row_invoice['total_order_amount'];
$created_datetime=$row_invoice['created_datetime'];
$select_timePeriod=mysqli_query($conn,"select created_datetime from quotation where id='$quotation_id' ");
$row_timePeriod=mysqli_fetch_array($select_timePeriod);
$quotation_createdDate=$row_timePeriod['created_datetime'];
$date1 = new DateTime(explode(" ", $quotation_createdDate)[0]);
$date2 = new DateTime(explode(" ", $created_datetime)[0]);
$interval = $date1->diff($date2);
$Converted_days = $interval->days;
if($Converted_days==0){
   $invoice_conv='Same Day';
}elseif($Converted_days==1){
   $invoice_conv=$Converted_days.' Day';
}else{
   $invoice_conv=$Converted_days.' Days';
}    
$created_by=$row_invoice['created_by'];
$user_type=$row_invoice['user_type'];
if($user_type!=0){
$select_name=mysqli_query($conn,"select * from warehouse where id='$warehouse_id'");
$row_name=mysqli_fetch_array($select_name); 
$warehouse_name ="<br> <b>".$row_invoice['warehouse_name']."</b> - ".$row_name['incharge_name'];
}else{
$warehouse_name ="<br><b>Admin</b>";  
}
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=date("d-m-Y", strtotime($created_datetime)).$warehouse_name;?></td>
<td><b><?=$invoice_conv; ?></b><br>
<?=date("d-m-Y", strtotime($quotation_createdDate))." to<br>".date("d-m-Y", strtotime($created_datetime)); ?></td>
<td><?if($company_name!='')echo "<b>".$company_name."&nbsp;</b><br>"; ?><?=$customer_name; ?>&nbsp;<br><?=$mobile; ?>&nbsp;<br><?=$customer_type; ?></td>
<td><?=$products_count;?> <?if($products_count>>'1')echo "Items"; else echo "Item"; ?></td>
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