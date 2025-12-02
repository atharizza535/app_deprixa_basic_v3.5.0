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


require_once('helpers/querys.php');

if (isset($_GET['id'])) {
    $data = cdp_getPackagingEdit($_GET['id']);
}

if (!isset($_GET['id']) or $data['rowCount'] != 1) {
    cdp_redirect_to("packaging_list.php");
}

$row_pack = $data['data'];

?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="Courier DEPRIXA-Integral Web System" />
    <meta name="author" content="Jaomweb">

    <title><?php echo $lang['tools-config61'] ?> | <?php echo $core->site_name ?></title>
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
                                <h4><?php echo $lang['tools-config61'] ?> | <?php echo $lang['tools-packaging10'] ?></h4>

                                <span><i data-feather="chevrons-right" class="feather-sm fill-white me-2"></i><?php echo $lang['tools-packaging2'] ?><span><?php echo $lang['tools-packaging6'] ?> <b><?php echo $row_pack->name_pack; ?></b></span>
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

                    <div class="card">
                        <div class="card-body">

                            <div id="msgholder"></div>
                            <form class="form-horizontal form-material" id="update_data" name="update_data" method="post">

                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="control-label col-form-label"><?php echo $lang['tools-packaging1'] ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1">
                                                <i data-feather="package" class="feather-sm"></i>
                                            </span>
                                            <input type="text" class="form-control" name="name_pack" id="name_pack" value="<?php echo $row_pack->name_pack; ?>" placeholder="<?php echo $lang['tools-packaging1'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="control-label col-form-label"><?php echo $lang['tools-packaging3'] ?></label>
                                        <div class="input-group">
                                            <span class="input-group-text" id="basic-addon1">
                                                <i data-feather="box" class="feather-sm"></i>
                                            </span>
                                            <textarea class="form-control" rows="2" type="text" name="detail_pack" id="detail_pack" placeholder="<?php echo $lang['tools-packaging3'] ?>"><?php echo $row_pack->detail_pack; ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button class="btn btn-primary btn-confirmation" name="dosubmit" type="submit"><?php echo $lang['tools-packaging4'] ?> <i class="icon-ok"></i></button>
                                        <a href="packaging_list.php" class="btn btn-secondary btn-confirmation"><i class="ti-share-alt"></i> <?php echo $lang['tools-packaging5'] ?></a>
                                    </div>
                                </div>
                                <input name="id" type="hidden" value="<?php echo $_GET['id']; ?>" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'views/inc/footer.php'; ?>
    </div>

    <script src="dataJs/packaging.js"></script>
</body>

</html>