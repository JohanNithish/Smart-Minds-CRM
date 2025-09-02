<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('Y-m-d');
$product_name = addslashes($product_name);
$Usertype=$_SESSION['USERTYPE'];
if($_SESSION['USERTYPE']!=0){header('location:home.php');}

if($fromDate !='' && $endDate !='')
{
$subqry .=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."') ";
}
else{
$fromDate=date("Y-m-d", strtotime("-1 Month", strtotime($currentDate)));
$endDate= $currentDate;
$subqry .=" and (date(created_datetime) BETWEEN '".$fromDate."' and '".$endDate."')  ";
}
?>



<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Stock Transfer</h5>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="transfer-stock.php" class="btn btn-primary">Transfer Stock</a>
<!-- Modal -->
</div>
</div>
</div>
<hr/>
<form action="list-transfer-stock.php" class="" method="post">
<div class="d-flex gap-2">
<div class="col-md-2 mb-20">
<label class="form-label">From Date</label>
<input type="date" class="result form-control" value="<?=$fromDate; ?>" id="fromDate" name="fromDate" required>

</div>
<div class="col-md-2 mb-20">
<label class="form-label">To Date</label>
<input type="date" class="result form-control" value="<?=$endDate; ?>" id="endDate"  name="endDate" required>

</div>

<div class="col-md-3 mb-20 align-self-end">
<input type="submit" class="btn btn-primary px-3" name="Submit" value="Submit">

</div>
</div> 
</form>
<?  $select_stock=mysqli_query($conn,"select * from order_stock where type='OUT' and user_type='$Usertype' and from_id='".$_SESSION['UID']."' $subqry order by id desc "); 

if(mysqli_num_rows($select_stock)>>0){ 
?>
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none" >SNo</th>
<th>Date</th>
<th>Warehouse Name</th>
<th>No. of Products</th>
<th>Delivery Challan Number</th>
<th>Other Details</th>
<th>View</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_stock=mysqli_fetch_array($select_stock))
{ 
$SNo = $SNo + 1; 
$id=$row_stock['id'];
$warehouse_name=$row_stock['warehouse_name'];
$num_products=$row_stock['num_products'];
$ref_num=$row_stock['ref_num'];
$other_details=$row_stock['other_details'];
if($other_details==''){
$other_details="-";
}
$status=$row_stock['status'];
$created_datetime=$row_stock['created_datetime'];   
?>
<tr>

<td class="d-none" ><?=$SNo; ?></td>
<td><?=date("d-m-Y", strtotime($created_datetime));?></td>
<td><?=$warehouse_name; ?></td>
<td><?=$num_products; ?></td>
<td><?=$ref_num; ?></td>
<td><?=$other_details; ?></td>
<td><div class="d-flex order-actions">
<a href="export-stock.php?id=<?=$id; ?>" target="_blank" class="btn btn-add btn-sm" tooltip="View" ><i class="lni lni-eye ps-1"></i></a></div></td>
</tr>
<? } ?>
</tbody>
</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">

<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
</div>



<script>

function getproduct(val){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "category_name="+val+"&act=stock",
success: function(result){
$("#result").html(result);
}});
}


</script> 
<?php
}
include 'template.php';
?>