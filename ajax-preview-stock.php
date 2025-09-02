<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');
$form_data = $_POST['form_data'];
$Usertype=$_SESSION['USERTYPE'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
$warehouse_id = $_POST['warehouse_id'];
$category_name = $_POST['category_name'];
$other_details = $_POST['other_details'];
$stock = $_POST['stock'];
$product_id=$_POST['product_id'];
$product_name=$_POST['product_name'];

$num_products = count(array_filter($stock));
$sel_warehouse_name=mysqli_query($conn,"select * from warehouse where id='$warehouse_id' "); 
$row_warehouse_name=mysqli_fetch_array($sel_warehouse_name);
$warehouse_name=$row_warehouse_name['warehouse_name'];
$location=$row_warehouse_name['location'];
$incharge_name=$row_warehouse_name['incharge_name'];
$incharge_mobile=$row_warehouse_name['incharge_mobile'];

$sel_max_id = mysqli_query($conn, "select max(id) as max_id from order_stock"); 
$row_max_id = mysqli_fetch_array($sel_max_id); 
$max_id = $row_max_id['max_id'];

 
$htmlData   .=  '<style>
.preview-design .fw-500{
  font-weight: bold;
}
.preview-design .tr-head {
background-color:#fff;
color:#000;

}
.preview-design .head{
background-color:#066f37;
color:#fff;
}
.preview-design .tb-row{
padding:30px;
margin-bottom:20px;
}
.preview-design .adds-titl{
line-height: 10px !important;
font-size: 12px;
color:#000;

}
.preview-design th, .preview-design td {
  padding: 8px;
  border: 0.5px solid #000;
  font-size:8px;
}
.preview-design .no-bdr td, .preview-design .no-bdr tr .no-bdr th{
  border: none;
  padding: 0px;
}
.preview-design .li-line li{
  line-height:1.3;
}
</style>';


$htmlData   .=  '<table style="padding:5px 5px;width: 100%;"><tr style="vertical-align: middle;"><td style="width:30%;" >
 <img src="assets/images/Our/logo.png" class="logo-icon width-100 pad-10" alt="logo icon" width="180px"></td><td width="70%" style="border:1px solid #000;"><p style="text-align:left;font-size:12px;line-height:1.5;font-weight:normal;margin-bottom:0px;">&nbsp;&nbsp;<b>Smartmind Industrial Products, </b><br>&nbsp;&nbsp;9/11,Kovai Thirunagar, Civil Aerodrome Post,
 <br>&nbsp;&nbsp;Coimbatore, Tamil Nadu - 641014<br>&nbsp;&nbsp;Phone: +91 9965633799, +91 8220999739<br>&nbsp;&nbsp;E-mail: sibscbe@gmail.com, smartmindcbe@gmail.com<br>&nbsp;&nbsp;GSTIN/UIN: 33ALGPP3463M1ZS</p></td></tr></table>';
if($other_details!=''){
$Other_details='<br><b style="font-size:12px;">Other Details: &nbsp;</b>&nbsp;'.$other_details;
}


 
 $htmlData   .=  '<table style="padding:5px 5px;width:100%;"><tr style="background-color:#066f37;color:#fff"><td style="width:100%;" ><h1 style="text-align:center;font-size:20px;color:#fff;margin-bottom:0px;">Delivery Challan</h1></td></tr></table><table style="padding:5px 5px;width:100%;"><tr><td style="width:50%;" ><p  style="line-height:1.4;font-size:13px;margin-bottom:0;" ><b>DL No: DL'.$max_id.'</b><br><b>No of Items: '.$num_products.'</b><br><b>Delivery Challan Number: '.$delivery_challan.'</b></p></td><td style="width:50%;" ><p style="font-size:11px;line-height:1.5;margin-bottom:0;" ><b style="font-size:13px;">Date: </b>'.date('d-m-Y', strtotime($currentDate)).'<br><b style="font-size:13px;">Time: </b>'.date('h:i A', strtotime($currentTime)).$Other_details.'</p></td></tr></table>
               ';

 $htmlData   .=  '<table style="padding:5px 5px;width:100%;"><tr><td style="width:100%;" ><p style="font-size:13px;line-height:1.5;margin-bottom:0;" ><b style="font-size:13px;">To: </b><br>'.$incharge_name.',<br>'.$warehouse_name.',<br>'.$location.'<br>Phone:  '.$incharge_mobile.'</p></td></tr></table>';

$htmlData   .=  '<table cellpadding="3px" style="border-collapse: collapse;
width: 100%;border: 0px solid #ddd;padding:10px 7px;text-align:center;">

<tr class="tr-head" style="background-color:#066f37;color:#fff">
<th style="width:4.5%; font-weight: 600;font-size:14px;line-height:1.5;border: 1px solid #000;border-bottom: 1px solid #000;">#</th>  

<th style="width:82.5%; font-weight: 600;font-size:14px;line-height:1.5;border: 1px solid #000;border-bottom: 1px solid #000;">Item Details </th> 

<th style="width:13%; font-weight: 600;text-align:center;font-size:14px;line-height:1.5;border: 1px solid #000;border-bottom: 1px solid #000;">Stock</th> 
 


</tr>'; 
$SNo=0;

$stock_count=count($stock);
for($i=0; $i<=$stock_count; $i++)
{
if($stock[$i] != "")
{ 
$SNo=$SNo+1;
$htmlData .= '<tr class="tr-head" style="color:#000">
<td style="text-align:center;width:4.5%;font-size:13px;border: 1px solid #000;line-height:2;border-bottom: 1px solid #000;">'.$SNo.'</td> 
<td style="text-align:center;width:82.5%;font-size:13px;border: 1px solid #000;line-height:2;border-bottom: 1px solid #000;">'.$product_name[$i].'</td> 
<td style="text-align:center;width:13%;font-size:13px;border: 1px solid #000;line-height:2;border-bottom: 1px solid #000;">'.$stock[$i].'</td> 
</tr>';
}
}   

$htmlData .= '</table>';

}
?>

<div class="row justify-content-center" id="form-design">
<div class="col-xl-12">
<div class="card bg-theme border-top border-0 border-4 border-primary wow fadeInUp">
<div class="card-body p-5">
  <div class="d-flex justify-space-between align-items-center">
  <h5 class="text-uppercase mb-0">Preview</h5>
 <a href="javascript:void(0);" onclick="backbtn();" class="btn btn-danger">Back</a>
  </div>
<hr>
<div class="card-title g-3 wid-800">

<?=$htmlData; ?>

<div class="col-12 mt-3">
<button type="submit" name="Submit" class="btn btn-success px-5" value="Add" >Generate Delivery Challan</button>
</div>
</div>


</div>
</div></div></div>
