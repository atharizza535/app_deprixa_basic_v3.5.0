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
require_once ("../../../helpers/querys.php");

$errors= array();  

if (empty($_POST['inco_name']))

$errors['inco_name'] = 'Please Enter New Incoterms';

if (cdp_incoExists($_POST['inco_name'],$_POST['id']))

    $errors['inco_name'] = 'The new Incoterms is already in use.. <b>"'.$_POST['inco_name'].'"</b>';

if (empty($_POST['detail']))
$errors['detail'] = 'Please Enter New Observations';
  
  
  if (empty($errors)) {
      
     $data = array(
          'inco_name' => trim($_POST['inco_name']), 
          'id' => trim($_POST['id']), 
          'detail' => trim($_POST['detail']) 
      );
    
    $insert= cdp_updateIncoterms($data);

    if ($insert) {

        $messages[] = "New Incoterms updated successfully!";

    }else {

        $errors['critical_error'] = "the insert was not completed";
    }

  }


    if (!empty($errors)){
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

	if (isset($messages)){
		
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