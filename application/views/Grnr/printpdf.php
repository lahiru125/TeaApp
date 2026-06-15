<?php

//$html = '<span style="color:red;">Lahiru Madushan</span>';

if($original == 'F'){$original = "COPY";}else{$original = "ORIGINAL";}
$title = "Good Return Note";
// date_default_timezone_set("Asia/Colombo");
$baseurl = base_url();


//<tr><td rowspan="6" style="width:25%; border-bottom:#fff;"><img style="margin-left:10px;" src="'.$baseurl.'theme/images/logo.png" /></td></tr>
$html = '
<table border=0>
	<tr><td style="font-size:28px; color:#030a82; text-align:left; border-bottom:#fff; font-size:28px;">'.$company[0]->name.'</td></tr>
	<tr><td style="border-bottom:#fff; font-size:14px;">'.$company[0]->address.'</td></tr>
	<tr><td style="border-bottom:#fff; font-size:14px;">Telephone: '.$company[0]->telephone.' | Mobile: '.$company[0]->mobile.' | Fax: '.$company[0]->fax.'</td></tr>
	<tr><td style="border-bottom:#fff; font-size:14px;">'.$company[0]->email.'</td></tr>
	<tr><td style="font-size:20px; text-align:left; margin-left:20px; border-bottom:#fff;">'.$title.'</td></tr>
</table>

<p style="text-align:right; color:#ff6344; margin-top:-10px;">'.$original.'<p>
<hr style="margin-top:-30px;">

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


<table style="width:60%;">
	<tr>
		<td style="border-bottom:#fff;">GRNR No</td>
		<td style="border-bottom:#fff;">:</td>
		<td style="border-bottom:#fff;">'.$PrintHeaderData[0]->refno.'</td>
	</tr>
	<tr>
		<td style="border-bottom:#fff;">GRN No</td>
		<td style="border-bottom:#fff;">:</td>
		<td style="border-bottom:#fff;">'.$PrintHeaderData[0]->refno1.'</td>
	</tr>
	<tr>
		<td style="border-bottom:#fff;">GRNR Date</td>
		<td style="border-bottom:#fff;">:</td>
		<td style="border-bottom:#fff;">'.$PrintHeaderData[0]->date.'</td>
	</tr>
	<tr>
		<td style="border-bottom:#fff;">Supplier</td>
		<td style="border-bottom:#fff;">:</td>
		<td style="border-bottom:#fff;">'.$PrintHeaderData[0]->sup_name.'</td>
	</tr>
	


</table>
<br><br>




<table border=0 style="width:100%;">
	<tr style="background-color:#404096;">
		
		<th style="text-align:left; color:#ffffff;">No</th>
		<th style="text-align:center; color:#ffffff;">Product Code</th>
		<th style="text-align:right; color:#ffffff;">Qty</th>
		<th style="text-align:right; color:#ffffff;">Price</th>
		<th style="text-align:right; text-align:right; color:#ffffff;">Discount</th>
		<th style="text-align:right; color:#ffffff;">Value</th>
	</tr>
	
	';
	
	
	if((count($PrintGridData) < 1)){
		echo '<br><b>Sorry, No records found.</b><br><br>';
		echo '<a href="" onclick= "window.close();"><u>Go back</u></a>';
	}else{
		
		$count = 1;
		foreach($PrintGridData as $data){
			if($count % 2 != 1){$tableStyle="";}else{$tableStyle="background-color:#edeef2;";}
			$html = $html . '<tr style="'.$tableStyle.'">';
			$value = 0;
			
				$html = $html .  '<td style="font-size:11px; color:#878787;">'. $count . '</td>';
				$html = $html .  '<td style="font-size:12px; text-align:center;">'. $data->item_code . '</td>';
				$html = $html .  '<td style="font-size:12px; text-align:right;">'. $data->qty . '</td>';
				$html = $html .  '<td style="font-size:12px; text-align:right;">'. $data->price . '</td>';
				$html = $html .  '<td style="text-align:right; font-size:12px;">'. $data->discount . '</td>';
				$html = $html .  '<td style="text-align:right; font-size:12px;">'. number_format($data->value, 2, '.', '') . '</td>';
				
		$html = $html .  '</tr>';	
		$count++;
		}
		
		
		$html = $html . '</table>';

		
		
		
		$html = $html . '<br><br><hr>
		<table style="width:100%; background-color:#edeef2; border: 0.1px solid #d3d3ff;" align="right">
			<tr>
				<td style="border-bottom:#fff;">&nbsp;</td>
				<td style="border-bottom:#fff;">&nbsp;</td>
			</tr>
			
			
			<tr>
				<td style="text-align:right; margin-top:-100px; border-bottom:#fff; font-weight:bold;">Total GRN Return Value : &nbsp;&nbsp;&nbsp;&nbsp;</td>
				<td style="text-align:right; margin-top:-100px; border-bottom:#fff; font-weight:bold; width:150px;">'.number_format($PrintHeaderData[0]->total_value, 2, '.', '').'</td>
			</tr>
			<tr>
				<td style="border-bottom:#fff;">&nbsp;</td>
				<td style="border-bottom:#fff;">&nbsp;</td>
			</tr>
		</table>
		
		
		';
	}



//==============================================================
$this->load->library('pdf');
//$html = 'testing pdf testing pdf';
$dompdf = new PDF();
$dompdf->load_html($html);
$dompdf->render();
$output = $dompdf->output();
//file_put_contents('test.pdf', $output);
$dompdf->stream('grnr.pdf', array('Attachment'=>1));

// echo $html;
//==============================================================
	
?>