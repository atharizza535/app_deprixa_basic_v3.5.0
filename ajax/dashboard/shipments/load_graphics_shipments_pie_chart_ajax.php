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



	require_once ("../../../loader.php");

	$db = new Conexion;
	$user = new User;
	$core = new Core;
	$userData = $user->cdp_getUserData();


    $sql = "
		SELECT status_invoice, count(*) as TotalS 
		FROM cdb_add_order 
		GROUP BY status_invoice
		";

		$db->cdp_query($sql); 
        $result= $db->cdp_registro();

		$data = array();

		foreach($result as $row)
		{	
			$data[] = array(
				'status_invoice'		=>	$row["status_invoice"],
				'total'			=>	$row["TotalS"]
			);
		}

		echo json_encode($data);




