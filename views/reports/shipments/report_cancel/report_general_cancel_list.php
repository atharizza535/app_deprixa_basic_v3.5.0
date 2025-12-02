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
$statusrow = $core->cdp_getStatus();
$paymethodrow = $core->cdp_getPaymentMethod();
$agencyrow = $core->cdp_getBranchoffices();

$paymethodrow = $core->cdp_getPaymentMethod();

?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="Courier DEPRIXA-Integral Web System" />
    <meta name="author" content="Jaomweb">

    <title><?php echo $lang['leftorder286'] ?> | <?php echo $core->site_name ?></title>
    <link rel="stylesheet" type="text/css" href="assets/libs/select2/dist/css/select2.min.css">
    <?php include 'views/inc/head_scripts.php'; ?>

    <link rel="stylesheet" href="assets/daterangepicker.css">
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <?php $agencyrow = $core->cdp_getBranchoffices(); ?>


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

            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-5 align-self-center">

                    </div>
                </div>
            </div>

            <!-- Action part -->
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
            <!-- Action part -->


            <div class="container-fluid">

                <div class="col-lg-12 col-xl-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex border-bottom title-part-padding align-items-center mb-2">
                                <div>
                                    <h4 class="card-title"> <?php echo $lang['leftorder286'] ?></h4>
                                    <h5 class="card-subtitle"><?php echo $lang['leftorder95'] ?></h5>
                                </div>
                                <div class="ms-auto flex-shrink-0">
                                    <div class="col-sm-12 col-md-12">
                                        <div class="btn-group pull-right">
                                            <button onclick="cdp_exportPrint();" class="btn waves-effect waves-light btn-secondary mr-2"><i class='fa fa-print'></i> <?php echo $lang['left452'] ?></button>

                                            <button onclick="cdp_exportExcel();" class="btn waves-effect waves-light btn-secondary"><i class=' fas fa-file-excel'></i> <?php echo $lang['leftorder90'] ?></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">

                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <span class="ri-calendar-2-line" style="color:#6610f2"></span>
                                        </span>
                                        <input type="text" name="daterange" id="daterange" class="form-control float-right">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <select class="select2 form-control   " style="width: 100%; height:36px;" id="customer_id" name="customer_id" onchange="cdp_load(1);">
                                    </select>
                                </div>

                                <div class="col-sm-12 col-md-2">
                                    <div class="input-group">
                                        <select onchange="cdp_load(1);" class="form-select " id="status_courier" name="status_courier">
                                            <option value="0">--<?php echo $lang['left210'] ?>--</option>
                                            <?php foreach ($statusrow as $row) : ?>
                                                <option value="<?php echo $row->id; ?>"><?php echo $row->mod_style; ?></option>

                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-2">
                                    <div class="input-group">
                                        <select onchange="cdp_load(1);" class="form-select " id="agency" name="agency">
                                            <option value="0"><?php echo $lang['left342'] ?></option>
                                            <?php foreach ($agencyrow as $row) : ?>
                                                <option value="<?php echo $row->id; ?>"><?php echo $row->name_branch; ?></option>

                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-2">
                                    <div class="input-group">
                                        <select onchange="cdp_load(1);" class="form-select " id="method" name="method">
                                            <option value="0"><?php echo $lang['leftorder91'] ?></option>
                                            <?php foreach ($paymethodrow as $row) : ?>
                                                <option value="<?php echo $row->id; ?>"><?php echo $row->label; ?></option>

                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="card card-outline" style="border-top: 3px solid #bbb">

                                <div class="outer_div"></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <?php include 'views/inc/footer.php'; ?>

    </div>
    <!-- ============================================================== -->
    <!-- End Page wrapper  -->
    <!-- ============================================================== -->
    <script src="assets/moment.min.js"></script>
    <script src="assets/daterangepicker.js"></script>
    <script src="assets/libs/select2/dist/js/select2.full.min.js"></script>
    <script src="assets/libs/select2/dist/js/select2.min.js"></script>
    <script src="dataJs/soloNumeros.js"></script>
    <script src="dataJs/report_cancel_general.js"></script>

</body>

</html>