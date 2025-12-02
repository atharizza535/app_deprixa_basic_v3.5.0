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
$user = new User;
$core = new Core;
$errors = array();


if (empty($_POST['site_name']))

    $errors['site_name'] = 'Please enter Website Name!';

if (empty($_POST['site_url']))

    $errors['site_url'] = 'Please enter Website Url!';

if (empty($_POST['thumb_w']))

    $errors['thumb_w'] = 'Please enter Thumbnail Width!';

if (empty($_POST['thumb_h']))

    $errors['thumb_h'] = 'Please enter Thumbnail height!';

if (empty($_POST['thumb_web']))

    $errors['thumb_web'] = 'Please enter Thumbnail web Width!';

if (empty($_POST['thumb_hweb']))

    $errors['thumb_hweb'] = 'Please enter Thumbnail web height!';

$data = array(
    'site_name' => cdp_sanitize($_POST['site_name']),
    'site_url' => cdp_sanitize($_POST['site_url']),
    'c_nit' => cdp_sanitize($_POST['c_nit']),
    'c_phone' => cdp_sanitize($_POST['c_phone']),
    'cell_phone' => cdp_sanitize($_POST['cell_phone']),
    'c_address' => cdp_sanitize($_POST['c_address']),
    'locker_address' => cdp_sanitize($_POST['locker_address']),
    'c_country' => cdp_sanitize($_POST['c_country']),
    'c_city' => cdp_sanitize($_POST['c_city']),
    'c_postal' => cdp_sanitize($_POST['c_postal']),
    'site_email' => cdp_sanitize($_POST['site_email']),
    'reg_allowed' => intval($_POST['reg_allowed']),
    'reg_verify' => intval($_POST['reg_verify']),
    'notify_admin' => intval($_POST['notify_admin']),
    'auto_verify' => intval($_POST['auto_verify']),
    'thumb_w' => intval($_POST['thumb_w']),
    'thumb_h' => intval($_POST['thumb_h']),
    'thumb_web' => intval($_POST['thumb_web']),
    'thumb_hweb' => intval($_POST['thumb_hweb'])
);



if (!empty($_FILES['favicon']['name'])) {

    $target_dir = "../../assets/uploads/";
    $image_name = time() . "_" . basename($_FILES["favicon"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
    $imageFileZise = $_FILES["favicon"]["size"];

    if (($imageFileType != "jpg" && $imageFileType != "png")) {

        $errors['favicon'] = "<p>Illegal file type. Only jpg and png file types are allowed..</p>";
    } else if (empty(getimagesize($_FILES['favicon']['tmp_name']))) { //1048576 byte=1MB

        $errors['favicon'] = "<p>Illegal file type. Only jpg and png file types are allowed.";
    } else {

        move_uploaded_file($_FILES["favicon"]["tmp_name"], $target_file);
        $imagen = basename($_FILES["favicon"]["name"]);
        $data['favicon'] = 'uploads/' . $image_name;
    }
} else {

    $data['favicon'] = $core->favicon;
}


if (!empty($_FILES['logo']['name'])) {

    $target_dir = "../../assets/uploads/";
    $image_name = time() . "_" . basename($_FILES["logo"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
    $imageFileZise = $_FILES["logo"]["size"];

    if (($imageFileType != "jpg" && $imageFileType != "png")) {

        $errors['logo'] = "<p>Illegal file type. Only jpg and png file types are allowed..</p>";
    } else if (empty(getimagesize($_FILES['logo']['tmp_name']))) { //1048576 byte=1MB

        $errors['logo'] = "<p>Illegal file type. Only jpg and png file types are allowed.";
    } else {

        move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file);
        $imagen = basename($_FILES["logo"]["name"]);
        $data['logo'] = 'uploads/' . $image_name;
    }
} else {

    $data['logo'] = $core->logo;
}


if (!empty($_FILES['logo_web']['name'])) {

    $target_dir = "../../assets/uploads/";
    $image_name = time() . "_" . basename($_FILES["logo_web"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
    $imageFileZise = $_FILES["logo_web"]["size"];

    if (($imageFileType != "jpg" && $imageFileType != "png")) {

        $errors['logo_web'] = "<p>Illegal file type. Only jpg and png file types are allowed..</p>";
    } else if (empty(getimagesize($_FILES['logo_web']['tmp_name']))) { //1048576 byte=1MB

        $errors['logo_web'] = "<p>Illegal file type. Only jpg and png file types are allowed.";
    } else {

        move_uploaded_file($_FILES["logo_web"]["tmp_name"], $target_file);
        $imagen = basename($_FILES["logo_web"]["name"]);
        $data['logo_web'] = 'uploads/' . $image_name;
    }
} else {

    $data['logo_web'] = $core->logo_web;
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

        $insert = cdp_updateConfigSystem($data);

        if ($insert) {

            $messages[] = "System Configuration updated successfully!";
        } else {

            $errors['critical_error'] = "the updated was not completed";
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