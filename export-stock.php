<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='' ) header('Location:index.php');
include 'dilg/cnt/join.php';
date_default_timezone_set("Asia/Kolkata");
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('d-m-Y');
extract($_REQUEST);
$Usertype=$_SESSION['USERTYPE'];
$ID = $_GET['id'];

$sel_rows=mysqli_query($conn,"select * from order_stock where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$sel_warehouse_name=mysqli_query($conn,"select * from warehouse where id='$to_id' "); 
$row_warehouse_name=mysqli_fetch_array($sel_warehouse_name);
$warehouse_name=$row_warehouse_name['warehouse_name'];
$location=$row_warehouse_name['location'];
$incharge_name=$row_warehouse_name['incharge_name'];
$incharge_mobile=$row_warehouse_name['incharge_mobile'];


require_once('tcpdf/tcpdf.php'); 

class MYPDF extends TCPDF { 
public function Header() {
}

public function Footer() {
// Position at 25 mm from bottom
$this->SetY(-15);
// Set font
$this->SetFont('helvetica', 'I', 8);

$this->Cell(0, 0, '9/11,Kovai Thirunagar, Civil Aerodrome Post, Coimbatore, Tamil Nadu - 641014.', 0, 0, 'C');


$this->Ln();
$this->Cell(0,0,'Phone:+91 9965633799, +91 8220999739  Email: sibscbe@gmail.com, smartmindcbe@gmail.com', 0, false, 'C', 0, '', 0, false, 'T', 'M');

// Page number
$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
}


}
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);

$pdf->SetTitle('Smartmind Industrial Products');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetMargins(PDF_MARGIN_LEFT-9, PDF_MARGIN_TOP-23, PDF_MARGIN_RIGHT-9);

$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->SetFont('helvetica', '', 15); 

$pdf->AddPage();


$htmlData   .=  '<style>
.fw-500{
  font-weight: bold;
}
.tr-head {
background-color:#fff;
color:#000;

}
.head{
background-color:#066f37;
color:#fff;
}
.tb-row{
padding:30px;
margin-bottom:20px;
}
.adds-titl{
line-height: 10px !important;
font-size: 12px;
color:#000;

}
th, td {
  padding: 15px;
  border: 0.5px solid #000;
  font-size:8px;
}
.no-bdr td, .no-bdr tr .no-bdr th{
  border: none;
  padding: 0px;
}
.li-line li{
  line-height:1.3;
}
</style>';


 $htmlData   .=  '<table style="padding:5px 5px;"><tr style="vertical-align: middle;"><td style="width:30%;text-align:center;" ><br><br><br><br><img src="assets/images/Our/logo.png" class="logo-icon width-100 pad-10" alt="logo icon" width="180px"></td><td width="70%" style="border:1px solid #000;"><p class="adds-titl" style="text-align:left;font-size:12px;line-height:15px;font-weight:normal;">&nbsp;&nbsp;<b>Smartmind Industrial Products, </b><br>&nbsp;&nbsp;9/11,Kovai Thirunagar, Civil Aerodrome Post,
 <br>&nbsp;&nbsp;Coimbatore, Tamil Nadu - 641014.<br>&nbsp;&nbsp;Phone: +91 9965633799, +91 8220999739<br>&nbsp;&nbsp;E-mail: sibscbe@gmail.com, smartmindcbe@gmail.com<br>&nbsp;&nbsp;GSTIN/UIN: 33ALGPP3463M1ZS</p></td></tr></table>';
if($other_details!=''){
$Other_details='<br><b style="font-size:12px;">Other Details: &nbsp;</b>&nbsp;'.$other_details;
}
 $htmlData   .=  '<table style="padding:5px 5px;"><tr style="background-color:#066f37;color:#fff"><td style="width:100%;" ><h1 style="text-align:center;font-size:18px;color:#fff;">Delivery Challan</h1></td></tr><tr><td style="width:50%;" ><p class="adds-titl" style="line-height:1.5;font-size:12px;" ><b>DL No: DL'.$ID.'</b><br><b>No of Items: '.$num_products.'</b><br><b>Delivery Challan Number: '.$ref_num.'</b></p></td><td style="width:50%;" ><p style="font-size:12px;line-height:1.5;" ><b style="font-size:13px;">Date: </b>'.date('d-m-Y', strtotime($created_datetime)).'<br><b style="font-size:12px;">Time: </b>'.date('h:i A', strtotime($created_datetime)).$Other_details.'</p></td></tr>
               ';

 $htmlData   .=  '<tr><td style="width:100%;" ><p style="font-size:11px;line-height:1.5;" ><b style="font-size:12px;">To: </b><br>'.$incharge_name.',<br>'.$warehouse_name.',<br>'.$location.'<br>Phone:  '.$incharge_mobile.'</p></td></tr>
                </table>';

$htmlData   .=  '<table cellpadding="3px" style="border-collapse: collapse;
width: 100%;border: 0px solid #ddd;padding:10px 7px;text-align:center;">

<tr class="tr-head" style="background-color:#066f37;color:#fff">
<th style="width:4.5%; font-weight: 600;font-size:13px;line-height:1.9;border: 1px solid #000;border-bottom: 1px solid #000;">#</th>  

<th style="width:82.5%; font-weight: 600;font-size:13px;line-height:1.9;border: 1px solid #000;border-bottom: 1px solid #000;">Item Details </th> 

<th style="width:13%; font-weight: 600;text-align:center;font-size:13px;line-height:1.9;border: 1px solid #000;border-bottom: 1px solid #000;">Stock</th> 
 


</tr>'; 
$SNo=0;

$SNo=0;
$select_stock=mysqli_query($conn,"select * from stock where transfer_id='$id' and user_type='$Usertype' and from_id='".$_SESSION['UID']."' and type='$type' and is_sales='0' order by id asc "); 
while($row_stock=mysqli_fetch_array($select_stock))
{ 
$SNo=$SNo+1;
$product_name=$row_stock['product_name'];
$stock=$row_stock['stock'];
$htmlData .= '<tr class="tr-head" style="color:#000">
<td style="text-align:center;width:4.5%;font-size:11px;border: 1px solid #000;line-height:2;border-bottom: 1px solid #000;">'.$SNo.'</td> 
<td style="text-align:center;width:82.5%;font-size:11px;border: 1px solid #000;line-height:2;border-bottom: 1px solid #000;">'.$product_name.'</td> 
<td style="text-align:center;width:13%;font-size:11px;border: 1px solid #000;line-height:2;border-bottom: 1px solid #000;">'.$stock.'</td> 
</tr>';
}
 
$pdfdate=date('d-m-Y', strtotime($created_datetime));





$htmlData   .=  '</table></body></html>';
$pdf->writeHTML($htmlData, true, false, true, false, '');

$pdf->lastPage();
if ($pdf->GetY() < PDF_MARGIN_BOTTOM) {
    $pdf->deletePage($pdf->getPage());
}
$pdf_file_name = "<?=$warehouse_name;?>-<?=$location;?>-<?=$pdfdate;?>.pdf";


$pdf->Output($pdf_file_name, 'I');