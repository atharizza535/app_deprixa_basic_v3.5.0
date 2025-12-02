<?php
// *************************************************************************
// *                                                                       *
// * DEPRIXA BASIC -  Freight Forwarding & Shipping Software Solutions     *
// * Copyright (c) JAOMWEB. All Rights Reserved                            *
// *                                                                       *
// *************************************************************************
// *                                                                       *
// * Email: support@jaom.info                                              *
// * Website: https://deprixa.link/documentation/                          *
// *                                                                       *
// *************************************************************************
// *                                                                       *
// * This software is furnished under a license and may be used and copied *
// * only  in  accordance  with  the  terms  of such  license and with the *
// * inclusion of the above copyright notice.                              *
// * If you Purchased from Codecanyon, Please read the full License from   *
// * here- http://codecanyon.net/licenses/standard                         *
// *                                                                       *
// *************************************************************************



header('Content-Type: text/html; charset=UTF-8');
header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Report_shipment_cancel_general" . date('d-m-Y') . ".xls");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Cache-Control: private", false);



$db = new Conexion;
$user = new User;
$core = new Core;
$userData = $user->cdp_getUserData();

$status_courier = intval($_REQUEST['status_courier']);
$method = intval($_REQUEST['method']);
$agency = intval($_REQUEST['agency']);
$range = $_REQUEST['range'];
$customer_id = intval($_REQUEST['customer_id']);


$sWhere = "";


if ($status_courier > 0) {

	$sWhere .= " and  a.status_courier = '" . $status_courier . "'";
}

if ($customer_id > 0) {

	$sWhere .= " and a.sender_id = '" . $customer_id . "'";
}


if ($agency > 0) {

	$db->cdp_query("SELECT * FROM cdb_branchoffices where id= '" . $agency . "'");
	$agencys = $db->cdp_registro();

	$agencyFilter = $agencys->name_branch;

	$sWhere .= " and a.agency = '" . $agency . "'";
} else {

	$agencyFilter = 'All';
}

if ($method > 0) {

	$sWhere .= " and a.order_payment_method = '" . $method . "'";
}

if ($userData->userlevel == 3) {

	$sWhere .= " and  a.driver_id = '" . $_SESSION['userid'] . "'";
}



if (!empty($range)) {

	$fecha =  explode(" - ", $range);
	$fecha = str_replace('/', '-', $fecha);

	$fecha_inicio = date('Y-m-d', strtotime($fecha[0]));
	$fecha_fin = date('Y-m-d', strtotime($fecha[1]));


	$sWhere .= " and  a.order_date between '" . $fecha_inicio . "'  and '" . $fecha_fin . "'";
}

$sql = "SELECT a.total_declared_value, a.total_weight, a.total_tax_discount, a.sub_total, a.total_tax_insurance, a.total_tax_custom_tariffis, a.total_tax, a.status_invoice,  a.total_fixed_value,  a.is_consolidate, a.is_pickup,  a.total_order, a.order_id, a.order_prefix, a.order_no, a.order_date, a.sender_id, a.order_courier, a.status_courier,  b.mod_style, b.color FROM
	 cdb_add_order as a
	 INNER JOIN cdb_styles as b ON a.status_courier = b.id
	 $sWhere
	  and a.status_courier!=14
	  and a.status_courier=21  

	 order by order_id desc 
	 ";


$query_count = $db->cdp_query($sql);
$db->cdp_execute();
$numrows = $db->cdp_rowCount();


$db->cdp_query($sql);
$data = $db->cdp_registros();

$fecha = str_replace('-', '/', $fecha);

$html = '
	<html>
		<body>
		
		<h2>' . $core->site_name . '<br>
		' . $lang['leftorder286'] . ' <br>

		[' . $fecha[0] . ' - ' . $fecha[1] . ']
		<br>
		' . $lang['left324'] . ': ' . $agencyFilter . '

		</h2>


		<table border=1>
		<tbody>
			<tr style="background-color: #3e5569; color: white">				
				<th><b></b></th>
				<th><b>' . utf8_encode($lang['ltracking']) . '</b></th>
				<th><b>' . utf8_encode($lang['ddate']) . '</b></th>
				<th><b>' . utf8_encode($lang['left332']) . '</b></th>
				<th><b>' . utf8_encode($lang['lorigin']) . '</b></th>
				<th><b>' . utf8_encode($lang['lstatusshipment']) . '</b></th>
				<th><b>' . utf8_encode($lang['left4800']) . '</b></th>
				<th><b>' . utf8_encode($lang['leftorder18']) . '</b></th>
				<th><b>' . utf8_encode($lang['left240']) . '</b></th>
				<th><b>' . utf8_encode($lang['leftorder21']) . '</b></th>
				<th><b>' . utf8_encode($lang['add-title26']) . '</b></th>
				<th><b>' . utf8_encode($lang['langs_081']) . '</b></th>
				<th><b>' . utf8_encode($lang['leftorder67']) . '</b></th>
            	<th> <b>' . utf8_encode($lang['leftorder83']) . '</b></th>				
				<th><b>' . utf8_encode($lang['langs_062']) . '</b></th>
				<th><b></b></th>
			</tr>';

if ($numrows > 0) {

	$count = 0;
	$sumador_weight = 0;
	$sumador_subtotal = 0;
	$sumador_discount = 0;
	$sumador_insurance = 0;
	$sumador_c_tariff = 0;
	$sumador_tax = 0;
	$sumador_total = 0;
	$sumador_declared_tax = 0;
	$sumador_fixed_charge = 0;

	foreach ($data as $row) {

		$db->cdp_query("SELECT * FROM cdb_users where id= '" . $row->sender_id . "'");
		$sender_data = $db->cdp_registro();


		$db->cdp_query("SELECT * FROM cdb_courier_com where id= '" . $row->order_courier . "'");
		$courier_com = $db->cdp_registro();


		$db->cdp_query("SELECT * FROM cdb_styles where id= '14'");
		$status_style_pickup = $db->cdp_registro();

		$db->cdp_query("SELECT * FROM cdb_styles where id= '13'");
		$status_style_consolidate = $db->cdp_registro();

		$db->cdp_query("SELECT * FROM cdb_address_shipments where order_track='" . $row->order_prefix . $row->order_no . "'");
		$address_order = $db->cdp_registro();


		if ($row->status_invoice == 1) {

			$text_status = $lang['invoice_paid'];
			$label_class = "badge bg-light-success text-success fw-normal";
		} else if ($row->status_invoice == 2) {

			$text_status = $lang['invoice_pending'];
			$label_class = "badge bg-light-warning text-warning fw-normal";
		} else if ($row->status_invoice == 3) {
			$text_status = $lang['invoice_due'];
			$label_class = "badge bg-light-danger text-danger fw-normal";
		}



		$weight = number_format($row->total_weight, 2, '.', '');
		$sub_total = number_format($row->sub_total, 2, '.', '');
		$discount = number_format($row->total_tax_discount, 2, '.', '');
		$insurance = number_format($row->total_tax_insurance, 2, '.', '');
		$custom_c = number_format($row->total_tax_custom_tariffis, 2, '.', '');
		$tax = number_format($row->total_tax, 2, '.', '');
		$total_declared_tax = number_format($row->total_declared_value, 2, '.', '');
		$total_fixed_charge = number_format($row->total_fixed_value, 2, '.', '');

		$total = number_format($row->total_order, 2, '.', '');

		$sumador_weight += $weight;
		$sumador_subtotal += $sub_total;
		$sumador_discount += $discount;
		$sumador_insurance += $insurance;
		$sumador_c_tariff += $custom_c;
		$sumador_tax += $tax;
		$sumador_total += $total;
		$sumador_declared_tax += $total_declared_tax;
		$sumador_fixed_charge += $total_fixed_charge;

		$count++;


		$html .= '<tr>';
		$html .= '<td ><b>' . $count . '</b></td>';
		$html .= '<td>' . $row->order_prefix . $row->order_no . '</td>';
		$html .= '<td>' . $row->order_date . '</td>';
		$html .= '<td>' . $sender_data->fname . ' ' . $sender_data->lname . '</td>';
		$html .= '<td>' . $address_order->sender_country . '-' . $address_order->sender_city . '</td>';
		$html .= '<td>' . $row->mod_style . '</td>';
		$html .= '<td>' . number_format($row->total_weight, 2, '.', '') . '</td>';
		$html .= '<td>' . number_format($row->total_fixed_value, 2, '.', '') . '</td>';
		$html .= '<td>' . number_format($row->sub_total, 2, '.', '') . '</td>';
		$html .= '<td>' . number_format($row->total_tax_discount, 2, '.', '') . '</td>';
		$html .= '<td>' . number_format($row->total_tax_insurance, 2, '.', '') . '</td>';
		$html .= '<td>' . number_format($row->total_tax_custom_tariffis, 2, '.', '') . '</td>';
		$html .= '<td>' . number_format($row->total_tax, 2, '.', '') . '</td>';
		$html .= '<td>' . number_format($row->total_declared_value, 2, '.', '') . '</td>';

		$html .= '<td>' . number_format($row->total_order, 2, '.', '') . '</td>';
		$html .= '<td>' . $text_status . '</td>';
		$html .= '</tr>';
	}

	$html .= '<tr>';
	$html .= '<td><b>' . $lang['langs_062'] . '</td> </b>';
	$html .= '<td  colspan="5"></td>';
	$html .= '<td><b>' . number_format($sumador_weight, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_fixed_charge, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_subtotal, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_discount, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_insurance, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_c_tariff, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_tax, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_declared_tax, 2, '.', '') . ' </b></td>';
	$html .= '<td><b>' . number_format($sumador_total, 2, '.', '') . ' </b></td>';
	$html .= '<td></td>';
	$html .= '</tr>';
}

$html .= '</table></html>';
echo utf8_decode($html);
