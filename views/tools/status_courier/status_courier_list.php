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



if (!$user->cdp_is_Admin())
    cdp_redirect_to("login.php");

$userData = $user->cdp_getUserData();

?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="Courier DEPRIXA-Integral Web System" />
    <meta name="author" content="Jaomweb">

    <title><?php echo $lang['filter61'] ?> | <?php echo $core->site_name ?></title>
    <link href="assets/libs/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

    <?php include 'views/inc/head_scripts.php'; ?>
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->


    <?php include 'views/inc/preloader.php'; ?>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->

        <?php include 'views/inc/topbar.php'; ?>

        <!-- End Topbar header -->


        <!-- Left Sidebar - style you can find in sidebar.scss  -->

        <?php include 'views/inc/left_sidebar.php'; ?>


        <!-- End Left Sidebar - style you can find in sidebar.scss  -->

        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">

            <!-- ============================================================== -->
            <!-- Start Page Content -->
            <!-- ============================================================== -->
            <div class="email-app">
                <!-- ============================================================== -->
                <!-- Left Part menu -->
                <!-- ============================================================== -->

                <?php include 'views/inc/left_part_menu_miscellaneous.php'; ?>

                <!-- ============================================================== -->
                <!-- Right Part contents-->
                <!-- ============================================================== -->
                <div class="right-part mail-list bg-white overflow-auto">

                    <!-- Action part -->
                    <div class="p-4 border-bottom">
                        <div class="d-flex align-items-center">
                            <div>
                                <h4><?php echo $lang['tools-config61'] ?> | <?php echo $lang['tools-statuscourier12']; ?></h4>
                                <span><i data-feather="chevrons-right" class="feather-sm fill-white me-2"></i> <b><?php echo $lang['tools-statuscourier12']; ?></b></span>
                            </div>
                        </div>
                    </div>

                    <!-- Button group part -->
                    <div class="bg-light p-15">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-12">
                                        <div id="resultados_ajax"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget-content searchable-container list">
                        <div class="card card-body">

                            <div class="row">
                                <div class="col-md-6 col-xl-2">
                                    <form>
                                        <input type="text" name="search" id="search" class="form-control product-search" placeholder="<?php echo $lang['leftorder236'] ?>..." onkeyup="cdp_load(1);">
                                    </form>
                                </div>
                                <div class="col-md-6 col-xl-10 text-end d-flex justify-content-md-end justify-content-center mt-3 mt-md-0">

                                    <a href="status_courier_add.php" id="btn-add-contact" class="btn btn-primary">
                                        <i data-feather="plus" class="feather-sm fill-white me-1"> </i>
                                        <?php echo $lang['tools-statuscourier17'] ?></a>
                                </div>
                            </div>
                        </div>

                        <div class="card card-body">

                            <div class="outer_div"></div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'views/inc/footer.php'; ?>
    </div>

    <script src="assets/libs/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script src="dataJs/status_courier.js"></script>
</body>

</html>