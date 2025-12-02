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



require_once("../../loader.php");
require_once("../../helpers/querys.php");

$errors = array();

if (empty($_POST['interms']))

  $errors['interms'] = "Please enter Terms!";

if (empty($_POST['prefix']))

  $errors['prefix'] = "Please enter prefix!";

if (empty($_POST['track_digit']))

  $errors['track_digit'] = "Please enter track Digit!";

if (intval($_POST['track_digit']) > 10 || intval($_POST['track_digit']) < 1)

  $errors['track_digit_length'] = "digits to track shipments requires a number between 1 and 10";


if (empty($_POST['digit_random']))

  $errors['digit_random'] = $lang['validate_field_ajax26'];


if (intval($_POST['digit_random']) > 10 || intval($_POST['digit_random']) < 1)

  $errors['track_digit_length'] = $lang['validate_field_ajax27'];


if (empty($_POST['prefix_consolidate']))

  $errors['prefix_consolidate'] = "Please enter prefix Consolidate!";

if (empty($_POST['track_consolidate']))

  $errors['track_consolidate'] = "Please enter tracking Consolidate!";

if (intval($_POST['track_consolidate']) > 10 || intval($_POST['track_consolidate']) < 1)

  $errors['track_digit_length_consolidate'] = "digits to track consolidated requires a number between 1 and 10";


if (!isset($_POST['active_tax1'])) {

  $active_tax1 = 0;
} else {

  $active_tax1 = $_POST['active_tax1'];
}

if (!isset($_POST['active_tax2'])) {

  $active_tax2 = 0;
} else {

  $active_tax2 = $_POST['active_tax2'];
}

if (!isset($_POST['active_tax3'])) {

  $active_tax3 = 0;
} else {

  $active_tax3 = $_POST['active_tax3'];
}

if (!isset($_POST['active_tax4'])) {

  $active_tax4 = 0;
} else {

  $active_tax4 = $_POST['active_tax4'];
}

if (!isset($_POST['active_tax5'])) {

  $active_tax5 = 0;
} else {

  $active_tax5 = $_POST['active_tax5'];
}

if (!isset($_POST['active_tax6'])) {

  $active_tax6 = 0;
} else {

  $active_tax6 = $_POST['active_tax6'];
}

if (!isset($_POST['active_tax7'])) {

  $active_tax7 = 0;
} else {

  $active_tax7 = $_POST['active_tax7'];
}

if (CDP_APP_MODE_DEMO === true) {
?>

  <div class="alert alert-warning" id="success-alert">
    <p><span class="icon-minus-sign"></span><i class="close icon-remove-circle"></i>
      <span>Error! </span> There was an error processing the request
    <ul class="error">

      <li>
        <i class="icon-double-angle-right"></i>
        This is a demo version, this action is not allowed, <a class="btn waves-effect waves-light btn-xs btn-success" href="https://codecanyon.net/item/courier-deprixa-logistics-worldwide-v25/12646929?s_rank=2 target=" _blank">Buy DEPRIXA BASIC</a> the full version and enjoy all the functions...

      </li>


    </ul>
    </p>
  </div>
  <?php
} else {

  if (empty($errors)) {

    $data = array(
      'interms' => cdp_sanitize($_POST['interms']),
      'active_tax1' => $active_tax1,
      'active_tax2' => $active_tax2,
      'active_tax3' => $active_tax3,
      'active_tax4' => $active_tax4,
      'active_tax5' => $active_tax5,
      'active_tax6' => $active_tax6,
      'active_tax7' => $active_tax7,
      'prefix' => cdp_sanitize($_POST['prefix']),
      'track_digit' => cdp_sanitize($_POST['track_digit']),
      'code_number' => intval($_POST['code_number']),
      'digit_random' => cdp_sanitize($_POST['digit_random']),
      'prefix_consolidate' => cdp_sanitize($_POST['prefix_consolidate']),
      'track_consolidate' => cdp_sanitize($_POST['track_consolidate'])

    );


    $insert = cdp_updateConfigTrackInvoice($data);

    if ($insert) {

      $messages[] = "Configuration updated successfully!";
    } else {

      $errors['critical_error'] = "the update was not completed";
    }
  }


  if (!empty($errors)) {
  ?>
    <div class="alert customize-alert alert-dismissible alert-light-danger text-danger fade show" role="alert" id="success-alert">
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
        <i data-feather="x" class="fill-white text-danger feather-sm"></i>
      </button>
      <div class="d-flex align-items-center font-medium me-3 me-md-0">
        <i class="bi-exclamation-diamond text-danger me-2"></i>
        <?php
        foreach ($errors as $error) { ?>

          <?php
          echo " -> " . "" . $error . "" . " </br> ";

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
}
?>