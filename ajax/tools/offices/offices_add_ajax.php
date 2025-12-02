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



require_once("../../../loader.php");
require_once("../../../helpers/querys.php");

$errors = array();

if (empty($_POST['name_off']))
  $errors['name_off'] = 'Please Enter New Offices';

if (cdp_officeExists($_POST['name_off']))
  $errors['name_off'] = 'The new office is already in use.. <b>"' . $_POST['name_off'] . '"</b>';

if (empty($_POST['code_off']))
  $errors['code_off'] = 'Please Enter New Code Offices';

if (cdp_codeofficeExists($_POST['code_off']))
  $errors['code_off'] = 'The new code office is already in use.. <b>"' . $_POST['code_off'] . '"</b>';

if (empty($_POST['address']))
  $errors['address'] = 'Please Enter New Address';

if (empty($_POST['city']))
  $errors['city'] = 'Please Enter New City';

if (empty($_POST['phone_off']))
  $errors['phone_off'] = 'Please Enter Phone';


if (empty($errors)) {

  $data = array(
    'name_off' => cdp_sanitize($_POST['name_off']),
    'code_off' => cdp_sanitize($_POST['code_off']),
    'address' => cdp_sanitize($_POST['address']),
    'city' => cdp_sanitize($_POST['city']),
    'phone_off' => cdp_sanitize($_POST['phone_off'])
  );

  $insert = cdp_insertOffices($data);

  if ($insert) {

    $messages[] = "New Office added successfully!";
  } else {

    $errors['critical_error'] = "the insert was not completed";
  }
}


if (!empty($errors)) {
?>
  <div class="alert customize-alert alert-dismissible alert-light-danger text-danger fade show"
            role="alert" id="success-alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <i data-feather="x" class="fill-white text-danger feather-sm"></i>
        </button>
        <div class="d-flex align-items-center font-medium me-3 me-md-0">
            <i class="bi-exclamation-diamond text-danger me-2"></i>
             <?php
            foreach ($errors as $error) { ?>

                    <?php
                    echo " -> ". "".$error."". " </br> ";

                    ?>

            <?php

            }
            ?>
        </div>

    </div>


<?php
}

if (isset($messages)) {

?>
  <div class="alert customize-alert alert-dismissible alert-light-info text-info fade show" role="alert" id="success-alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="d-flex align-items-center font-medium">
            <p>
            <i class="bi-check2-all text-info me-2"></i>
             <?php
            foreach ($messages as $message) {
                echo $message;
            }
            ?>

            </p>

        </div>
    </div>

<?php
}
?>