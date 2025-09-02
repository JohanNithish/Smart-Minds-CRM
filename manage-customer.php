<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
if($_SESSION['USERTYPE']!=0){header('location:home.php');}
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Usertype=$_SESSION['USERTYPE'];
// if($Usertype!=0){
// $cusm_qry= " and created_by = '".$_SESSION['UID']."' ";
// }

if($Submit=='Add')
{
$check_select=mysqli_query($conn,"select * from customer where mobile='$mobile' "); 

  if(mysqli_num_rows($check_select)==0){

$insert_customer=mysqli_query($conn,"INSERT INTO customer set customer_name = '$customer_name', address = '$address', gst = '$gst', state = '$state', pin_code = '$pin_code', mobile = '$mobile', email = '$email', status = '$status', user_type =$Usertype, created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'");
if($insert_customer)
{
$msg = 'Customer Details Added Successfully';
header('Location:manage-customer.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
  header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
}else{
  $alert_msg = 'Mobile number already exists!!!';
    header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
}

if($Submit=='Update')
{
    $check_select=mysqli_query($conn,"select * from customer where mobile='$mobile' and id !='$MainId' "); 
  if(mysqli_num_rows($check_select)==0){
$update_customer=mysqli_query($conn,"update customer set customer_name = '$customer_name', address = '$address', state = '$state',  gst = '$gst', pin_code = '$pin_code', mobile = '$mobile', email = '$email', status = '$status', modified_by= ".$_SESSION['UID'].", modified_datetime ='$currentTime'  where id='$MainId' ");
if($update_customer)
{
$msg = 'Customer Details Updated Successfully';
header('Location:manage-customer.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
  header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
}else{
  $alert_msg = 'Mobile number already exists!!!';
    header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
}

if($act=='delete' && $ID>0) 
{
$customer_DeleteValues = mysqli_query($conn,"delete from customer where id ='$ID' ");
if($customer_DeleteValues)
{
$alert_msg = 'Customer Details Deleted Successfully';
header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:manage-customer.php?alert_msg='.$alert_msg);
}
}


if($_POST['act']=='ust')
{
   ob_clean();
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update customer set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from customer where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
   exit();
}
?>
<script language="javascript">
function chStatus(id,st){
$.ajax({
url:'manage-customer.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){  
drwStatus(id, st)
}        
});
}</script>
<script>
function drwStatus(id, St){
if(St=='1'){
document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
}  
else{
document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';
}
}
</script>
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<h5 class="mb-0 text-dark">Manage Customer</h5>
<div class="ms-auto">
<div class="col">
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add Customer</button>
</div>
</div>
</div>
<hr/>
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
<?  
if($_SESSION['USERTYPE']!=0){
  $subqury =" and created_by = '".$_SESSION['UID']."' ";
}
$select_customer=mysqli_query($conn,"select * from customer where 1=1 $subqury order by id desc "); 
if(mysqli_num_rows($select_customer)>>0){ 
?>
<div class="card">
<div class="card-body">
<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<!-- <th>Date</th> -->
<th class="d-none">SNo</th>
<th>Customer Name</th>
<th>Mobile</th>
<th>Email</th>
<th>GST</th>
<th>Address</th>
<th>Created By</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_customer=mysqli_fetch_array($select_customer))
{ 
$SNo = $SNo + 1; 
$id=$row_customer['id'];
$customer_name=$row_customer['customer_name'];
$address=$row_customer['address'];
$mobile=$row_customer['mobile'];
$email=$row_customer['email'];
$gst=$row_customer['gst'];
$state=$row_customer['state'];
$pin_code=$row_customer['pin_code'];
$created_datetime=$row_customer['created_datetime'];
$created_by=$row_customer['created_by'];
$user_type=$row_customer['user_type'];
if($user_type==1){
$select_name=mysqli_query($conn,"select * from warehouse where id='$created_by'");
$row_name=mysqli_fetch_array($select_name); 
$created_name =stripslashes($row_name['warehouse_name']);  
}else{
  $created_name ="Admin";
}
$status=$row_customer['status'];

if($pin_code!=''){
  $Pin_code=" - ".$pin_code;
}  
?>
<tr>

<td class="d-none"><?=$SNo; ?></td>
<td><?=$customer_name; ?></td>
<td><?=$mobile; ?></td>
<td><?=$email; ?></td>
<td><?=$gst; ?></td>
<td><?=wordwrap($address, 30, "<br/>\n").'<br/>'.$state.$Pin_code; ?></td>
<td><?=$created_name; ?></td>
<td><div id="spSt<?=$id?>"></div>
            <script>drwStatus('<?=$id?>', '<?=$status?>')</script></td>
<td>
<div class="d-flex order-actions">
<a href="#" class="btn btn-add btn-sm" tooltip="Edit" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$id; ?>)"><i class="bx bxs-edit"></i></a>
<a href="#" class="ms-3" data-toggle="modal" tooltip="Delete" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-customer.php?act=delete&id=<?=$id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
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
function getedit(val){
$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=customer",
success: function(result){
$("#output").html(result);
}});
}
</script>   
<?php
}
include 'template.php';
?>