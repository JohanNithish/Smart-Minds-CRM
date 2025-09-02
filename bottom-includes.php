<script src="assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="assets/plugins/chartjs/js/Chart.min.js"></script>
<script src="assets/plugins/chartjs/js/Chart.extension.js"></script>
<script src="assets/js/index.js"></script>
<!--app JS-->


<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script>


$(document).ready(function() {
$('#example').DataTable({
lengthChange: true,
paging: true,
pageLength: 25,
    });	
} );
$(document).ready(function() {
$('#example1').DataTable({
lengthChange: true,
paging: true,
pageLength: 25,
    });	
} );
</script>
	<script>
		$(document).ready(function() {
			var table = $('#example2').DataTable( {
				lengthChange: false,
				<?if( $Pagename=="customer-ledger.php"  || $Pagename=="vendor-ledger.php"){  
if($gst!=''){
	$GST="Gst: ".$gst;
}
if($starting_date!=''&& $transaction_date!=''){
   if($Pagename=="vendor-ledger.php"){ $LedgerTitle = "vendor-ledger"; } else { $LedgerTitle = "customer-ledger"; } 
	$pdf_title=$LedgerTitle.date('d-m-y', strtotime($starting_date)).' to '.date('d-m-y', strtotime($transaction_date));
}else{
	$pdf_title="Smart Minds";
}
					?>
pageLength: 150000, ordering: false,
        buttons: [
            'copy', 
            'excel', 
            {
        extend: 'pdfHtml5',
        exportOptions: {
                    columns: ':visible' // Export only visible columns
                },
        text: 'PDF',
        title: '<?=$pdf_title;?>',
        customize: function (doc) {
            doc.styles.title = {
                fontSize: 12, 
                bold: true,
                alignment: 'center'
            };
             doc.content[1].table.widths = ['40%', '17%', '25%', '18%'];
             let body = doc.content[1].table.body;
                    let lastRows = body.slice(-8); // Get last 8 rows
                    lastRows.forEach(row => row.forEach(cell => {
                        cell.bold = true;
                    }));
            doc.content.splice(0, 0, {
                margin: [0, 0, 0, 12], // Top margin
                table: {
                    widths: ['100%'], // Single full-width column
                    body: [
                        
                        [{ text: 'Company Details', style: 'header', alignment: 'left' }],
                        [{
                            text: "Smartmind Industrial Products\n9/11, Kovai Thirunagar,\nCivil Aerodrome Post,\nCoimbatore, Tamil Nadu - 641014.\nPhone: 9965633799, 8220999739\nEmail: sibscbe@gmail.com, smartmindcbe@gmail.com\nGSTIN/UIN: 33ALGPP3463M1ZS",
                            alignment: 'left'
                        }],[{ text: '<? if( $Pagename=="vendor-ledger.php"){ echo "Vendor"; }else { echo "Customer"; }  ?> Details', style: 'header', alignment: 'left' }],
                        [{
                            text: "<?=$customer_name;?>,\n<?=wordwrap($address, 50, '\n');?>,\n<?=$state.' - '.$pin_code;?>.\nMobile: <?=$mobile;?>\nEmail: <?=$email;?><? if($gst!=''){?>\nGST: <?=$gst; } ?>",
                            alignment: 'left'
                        }]
                    ]
                },
                layout: 'noBorders' // No table borders
            });
  
            // Adjust document styles
            doc.styles.header = { fontSize: 12, bold: true, margin: [0, 5, 0, 2] };
            doc.defaultStyle.fontSize = 10; // Adjust default font size
        }
    }, {
        extend: 'print',
        text: 'Print',
        title: '<?=$pdf_title;?>',
        customize: function (win) {
            $(win.document.body).prepend(`
                <h2>Company Details</h2>
                <p>Smartmind Industrial Products<br>
                9/11, Kovai Thirunagar, Civil Aerodrome Post,<br>
                Coimbatore, Tamil Nadu - 641014<br>
                Phone: 9965633799, 8220999739<br>
                Email: sibscbe@gmail.com, smartmindcbe@gmail.com<br>
                GSTIN/UIN: 33ALGPP3463M1ZS</p>
                <h2>Customer Details</h2>
                <p><?=$customer_name;?><br>
                <?=wordwrap($address, 50, '<br>');?><br>
                <?=$state.' - '.$pin_code;?><br>
                Mobile: <?=$mobile;?><br>
                Email: <?=$email.$GST;?></p>
            `);
        }
}
        ]
				<?}elseif($Pagename=="stock-ledger.php" || $Pagename=="stock-ledger.php" || $Pagename=="product-stock-ledger.php"){?> 
					pageLength: 150000,ordering: false,
				buttons: [ 'copy', 'excel', 'pdf', 'print'] <?}else{?> 
                    pageLength: 25,ordering: false,
                buttons: [ 'copy', 'excel', 'pdf', 'print'] <?}?>
				
			} );
		 
			table.buttons().container()
				.appendTo( '#example2_wrapper .col-md-6:eq(0)' );
		} );


	</script>


<script src="assets/plugins/select2/js/select2.min.js"></script>
<script>
$('.single-select1').select2({
    theme: 'bootstrap4',
    width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    placeholder: $(this).data('placeholder'),
	maximumSelectionLength: 1,
    allowClear: Boolean($(this).data('allow-clear')),
});
$('.single-select').select2({
    theme: 'bootstrap4',
    width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    placeholder: $(this).data('placeholder'),
    allowClear: Boolean($(this).data('allow-clear')),
});
$('.multiple-select').select2({
theme: 'bootstrap4',
width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
placeholder: $(this).data('placeholder'),
allowClear: Boolean($(this).data('allow-clear')),
});
</script>

	<script>
		$(function () {
			$('[data-bs-toggle="popover"]').popover();
			$('[data-bs-toggle="tooltip"]').tooltip();
		})

// $(function(){
// var products = [<?=$procts_listname; ?>];
// $("#autocomplete").autocomplete({
// source: products,
// select: function(event, ui) { 
// $("#autocomplete").val(ui.item.value); 
// }
// });

// });
</script>
	
<!--app JS-->
<script src="assets/js/app.js"></script>