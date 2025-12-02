<?php
// *************************************************************************
// *                                                                       *
// * DEPRIXA PRO -  Integrated Web Shipping System                         *
// * Copyright (c) JAOMWEB. All Rights Reserved                            *
// *                                                                       *
// *************************************************************************
// *                                                                       *
// * Email: support@jaom.info                                              *
// * Website: http://www.jaom.info                                         *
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



require_once("../../loader.php");
require_once("../../helpers/querys.php");

$id = $_REQUEST['id'];

$errors = array();

if (empty($errors)) {

    $verifyExistsShipment = cdp_verifyReferentialIntegrity('cdb_add_order', 'receiver_address_id', $id);
    $verifyExistsConsolidate = cdp_verifyReferentialIntegrity('cdb_consolidate', 'receiver_address_id', $id);

    if ($verifyExistsShipment || $verifyExistsConsolidate) {
        $errors['constrains'] = $lang['validate_field_ajax133'];
    } else {

        $delete = cdp_deleteCustomerAddress($id);
        if ($delete) {
            $messages[] = $lang['message_ajax_success_delete'];
        } else {
            $errors['critical_error'] = $lang['message_ajax_error1'];
        }
    }
}





if (!empty($errors)) {

    echo json_encode([
        'success' => false,
        'errors' => $errors
    ]);
} else {

    echo json_encode([
        'success' => true,
        'messages' => $messages
    ]);
}
