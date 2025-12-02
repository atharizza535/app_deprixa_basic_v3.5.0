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



   require_once ("../../loader.php");
   require_once ("../../helpers/querys.php");

session_start();

$status = intval($_GET['status']);
$data = json_decode($_GET['checked_data']);

foreach ($data as $key) {

   cdp_updateStatusCourierMultiple($key, $status);


   $courier = cdp_getCourierMultiple($key);

   $receiver= $courier->receiver_id; 
   $prefix= $courier->order_prefix; 
   $office= $courier->origin_off; 

   $tracking= $prefix.$key;

   $comments='Update multiple';
   $user =$_SESSION['userid'];

   cdp_updateShipTrackingMultiple($tracking, $status, $comments, $office, $user); 

  $message[$key] = $key." It has been updated";
 
}


    if (!empty($message)){
      ?>
            <div class="alert customize-alert alert-dismissible alert-light-success text-success fade show"
            role="alert" id="success-alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <i data-feather="x" class="fill-white text-danger feather-sm"></i>
                </button>
                <div class="d-flex align-items-center font-medium me-3 me-md-0">
                    <i class="bi-exclamation-diamond text-success me-2"></i>
                     <?php
                            foreach ($message as $msj) {?>
                        <li>
                            <i class="icon-double-angle-right"></i>
                            <?php
                             echo "".$msj." <br> ";
                            
                            ?>

                        </li> 
                        <?php
                             
                        }
                        ?>

                </div>

            </div>

      <?php
      }        
		