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

$errors = array();



// var_dump($_FILES);
// var_dump($_POST);
// exit;



if (empty($_POST['branch_office']))

    $errors['branch_office'] = 'Enter the branches';

if (empty($_POST['fname']))

    $errors['fname'] = 'Please enter the name';
if (empty($_POST['lname']))

    $errors['lname'] = 'Please enter the last name';

if (empty($_POST['email']))

    $errors['email'] = 'Enter a valid email address';

if ($user->cdp_emailExists($_POST['email'], $_POST['id']))

    $errors[] = 'The email address you entered is already in use.';

if (!$user->cdp_isValidEmail($_POST['email']))

    $errors[] = 'The email address you entered is invalid.';



if (empty($_POST['phone']))

    $errors['phone'] = 'Please enter the phone';




if (!empty($_FILES['avatar']['name'])) {

    $target_dir = "../../assets/uploads/";
    $image_name = time() . "_" . basename($_FILES["avatar"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
    $imageFileZise = $_FILES["avatar"]["size"];

    if (($imageFileType != "jpg" && $imageFileType != "png")) {

        $errors['avatar'] = "<p>Illegal file type. Only jpg and png file types are allowed..</p>";
    } else if (empty(getimagesize($_FILES['avatar']['tmp_name']))) { //1048576 byte=1MB

        $errors['avatar'] = "<p>Illegal file type. Only jpg and png file types are allowed.";
    }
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


        if (isset($_POST['document_type'])) {

            $document_type = $_POST['document_type'];
        } else {

            $document_type = '';
        }

        if (isset($_POST['document_number'])) {

            $document_number = $_POST['document_number'];
        } else {

            $document_number = '';
        }

        $data = array(

            'email' => cdp_sanitize($_POST['email']),
            'lname' => cdp_sanitize($_POST['lname']),
            'fname' => cdp_sanitize($_POST['fname']),
            'newsletter' => intval($_POST['newsletter']),
            'notes' => cdp_sanitize($_POST['notes']),
            'phone' => cdp_sanitize($_POST['phone']),
            'gender' => cdp_sanitize($_POST['gender']),
            'document_number' => cdp_sanitize($document_number),
            'document_type' => cdp_sanitize($document_type),
            'active' => cdp_sanitize($_POST['active']),
            'id' => cdp_sanitize($_POST['id'])
        );



        $userDataEdit = cdp_getUserEdit($_POST['id']);



        if ($_POST['password'] != "") {

            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        } else {

            $data['password'] = $userDataEdit['data']->password;
        }


        if (isset($_POST['userlevel'])) {

            $data['userlevel'] = $_POST['userlevel'];
        } else {

            $data['userlevel'] = $userDataEdit['data']->userlevel;
        }




        if (!empty($_FILES['avatar']['name'])) {

            move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file);
            $imagen = basename($_FILES["avatar"]["name"]);
            $data['avatar'] = 'uploads/' . $image_name;
        } else {

            $data['avatar'] = $userDataEdit['data']->avatar;
        }


        if (!empty($_POST['branch_office'])) {

            $data['branch_office'] = $_POST['branch_office'];
        } else {

            $data['branch_office'] = $userDataEdit['data']->name_off;
        }


        $insert = cdp_updateUser($data);

        $db->cdp_query("DELETE FROM cdb_users_multiple_addresses WHERE user_id='" . $_POST['id'] . "'");
        $db->cdp_execute();


        for ($count = 0; $count < $_POST["total_address"]; $count++) {

            $db->cdp_query("
                  INSERT INTO cdb_users_multiple_addresses 
                  (
                  address,
                  country,
                  city,
                  zip_code,
                  user_id                                
                  )
                  VALUES 
                  (
                  :address,
                  :country,
                  :city, 
                  :zip_code,
                  :user_id                            
                  )
                ");


            $db->bind(':user_id',  $_POST['id']);
            $db->bind(':address',  cdp_sanitize($_POST["address"][$count]));
            $db->bind(':country',  cdp_sanitize($_POST["country"][$count]));
            $db->bind(':city',  cdp_sanitize($_POST["city"][$count]));
            $db->bind(':zip_code',  cdp_sanitize($_POST["postal"][$count]));

            $insert = $db->cdp_execute();
        }





        if (isset($_FILES['filesMultiple'])) {

            if (count($_FILES['filesMultiple']['name']) > 0 && $_FILES['filesMultiple']['tmp_name'][0] != '') {

                $target_dir = "../../driver_files/";

                $deleted_file_ids = array();

                if (isset($_POST['deleted_file_ids']) && !empty($_POST['deleted_file_ids'])) {

                    $deleted_file_ids = explode(",", $_POST['deleted_file_ids']);
                }


                foreach ($_FILES["filesMultiple"]['tmp_name'] as $key => $tmp_name) {


                    if (!in_array($key, $deleted_file_ids)) {

                        $image_name = time() . "_" . basename($_FILES["filesMultiple"]["name"][$key]);
                        $target_file = $target_dir . $image_name;
                        $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
                        $imageFileZise = $_FILES["filesMultiple"]["size"][$key];

                        $target_file_url = 'driver_files/' . $image_name;


                        if ($imageFileZise > 0) {

                            move_uploaded_file($_FILES["filesMultiple"]["tmp_name"][$key], $target_file);
                            $imagen = basename($_FILES["filesMultiple"]["name"][$key]);
                            $file = "image_path='img/usuarios/$image_name' ";
                        }

                        cdp_insertDriverFiles($_POST['id'], $target_file_url, $image_name, date("Y-m-d H:i:s"), $imageFileType);
                    }
                }
            }
        }




        if ($insert) {

            $messages[] = "User updated successfully!";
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
                    echo $error;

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