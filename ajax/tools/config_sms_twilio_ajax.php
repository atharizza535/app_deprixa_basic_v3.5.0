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

if (empty($_POST['twilio_sms_sid']))
    $errors['twilio_sms_sid'] = 'Please Enter twilio sms ACCOUNT SID';

if (empty($_POST['twilio_sms_token']))
    $errors['twilio_sms_token'] = 'Please Enter twilio sms AUTH TOKEN';

if (empty($_POST['twilio_sms_number']))
    $errors['twilio_sms_number'] = 'Please Enter twilio sms NUMBER';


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
            'twilio_sms_sid' => cdp_sanitize($_POST['twilio_sms_sid']),
            'twilio_sms_token' => cdp_sanitize($_POST['twilio_sms_token']),
            'twilio_sms_number' => cdp_sanitize($_POST['twilio_sms_number']),
        );

        $insert = cdp_updateTwiliosmsConfig($data);

        if ($insert) {

            $messages[] = "Twilio sms settings updated successfully!";
        } else {

            $errors['critical_error'] = "the insert was not completed";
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
    ?>

<?php
}
?>