<?php
$title = "Stock Report - Finish Good";
date_default_timezone_set("Asia/Colombo");
$baseurl = base_url();

$html = '
<table border=0>
	<tr><td style="font-size:28px; color:#030a82; text-align:left; border-bottom:#fff; font-size:28px;">'.$company[0]->name.'</td></tr>
	<tr><td style="border-bottom:#fff; font-size:14px;">'.$company[0]->address.'</td></tr>
	<tr><td style="border-bottom:#fff; font-size:14px;">Telephone: '.$company[0]->telephone.' | Mobile: '.$company[0]->mobile.' | Fax: '.$company[0]->fax.'</td></tr>
	<tr><td style="border-bottom:#fff; font-size:14px;">'.$company[0]->email.'</td></tr>
	<tr><td style="font-size:20px; text-align:left; margin-left:20px; border-bottom:#fff;">'.$title.'</td></tr>
</table>
<hr>

<br><br>

<style>
	table {
		border-collapse: collapse;
		width: 100%;
	}

	th, td {
		padding: 5px;
		text-align: left;
		border-bottom: 0.5px solid #ddd;
	}
</style>

<table border=0 style="width:100%;">
	<tr>
		<th style="text-align:left; 12px; width:2%;">No</th>
		<th style="text-align:left; 12px; width:14%;  text-align:center;">Code</th>
		<th style="text-align:left; 12px; width:14%;">Product</th>
		<th style="text-align:left; 12px; width:14%;">Last Affected Date</th>
		<th style="text-align:center; 12px; width:14%;">On-hand Qty</th>
		<th style="text-align:right; 12px; width:14%;">Cost Price</th>
	</tr>
	
	';
	
	if(count($reportData) < 1){
		echo '<br><b>Sorry, No records found.</b><br><br>';
		echo '<a href="" onclick= "window.close();"><u>Go back</u></a>';
	}else{
		
		$count = 1;
		$total_invoice = 0;
		foreach($reportData as $data){
			if($data->stock_qty > 0){
				//if($data->grn_no == ''){$pending = 'style="background-color:#f7f7f7;"';}else{$pending = '';}
				$html = $html .  '<tr>';
					
					$html = $html .  '<td style="color:#707070; font-size:12px;">'. $count . '</td>';
					$html = $html .  '<td style="font-size:12px; text-align:center;">'. $data->Item_code . '</td>';
					$html = $html .  '<td style="font-size:12px;">'. $data->item_name . '</td>';
					$html = $html .  '<td style="font-size:12px;">'. $data->last_modified . '</td>';
					$html = $html .  '<td style="font-size:12px; text-align:center;">'. $data->stock_qty . '</td>';
					$html = $html .  '<td style="font-size:12px; text-align:right;">'. $data->price . '</td>';
					
				//}
			$html = $html .  '</tr>';	
			$count++;
			}
		}
		
		$html = $html . '</table>';	


	//==============================================================
	$this->load->library('pdf');
	//$html = 'testing pdf testing pdf';
	$dompdf = new PDF();
	$dompdf->load_html($html);
	$dompdf->render();
	$output = $dompdf->output();
	//file_put_contents('test.pdf', $output);
	$dompdf->stream('FinishGoodStockReport.pdf', array('Attachment'=>1));

	//echo $html;
	//==============================================================
		

	}
	
?>