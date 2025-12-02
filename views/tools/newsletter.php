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



require_once('helpers/querys.php');
$userData = $user->cdp_getUserData();

if (isset($_GET['email'])) {

    $email_template = cdp_getEmailTemplates(12);
} else {

    $email_template = cdp_getEmailTemplates(4);
}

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
    <link rel="stylesheet" type="text/css" href="assets/extra-libs/summernote/summernote-lite.min.css">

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

            <div class="page-breadcrumb ">
                <div class="row">
                    <div class="col-5 align-self-center">
                        <h4 class="page-title">
                            <?php echo $lang['tools-config61'] ?> | <?php echo $lang['tools-template9'] ?></h4>

                    </div>
                </div>
            </div>


            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-secondary">
                                <h4 class="card-title text-white"><i class="mdi mdi-mail" style="color:#36bea6"></i> <?php echo $lang['tools-template9'] ?></h4>
                            </div>
                            <div id="resultados_ajax"></div>
                            <div class="card-body">
                                <form class="form-horizontal form-material" id="send_email" name="send_email" method="post">
                                    <section>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <input class="form-control" name="title" type="text" disabled="disabled" value="<?php echo $core->site_email; ?>" placeholder="<?php echo $lang['send-news3'] ?>" readonly="readonly">
                                                    <div class="note"><?php echo $lang['send-news3'] ?></div>
                                                </div>

                                            </div>


                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <?php
                                                    if (isset($_GET['email'])) {
                                                    ?>

                                                        <input class="form-control" name="recipient" type="text" value="<?php if (isset($_GET['email'])) {
                                                                                                                            echo $_GET['email'];
                                                                                                                        } ?>" placeholder="<?php echo $lang['send-news4'] ?>" readonly>
                                                    <?php
                                                    } else {

                                                    ?>
                                                        <select name="recipient" class="form-select">
                                                            <option value="all"><?php echo $lang['send-news5'] ?></option>
                                                            <option value="newsletter"><?php echo $lang['send-news6'] ?></option>
                                                        </select>

                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                                <div class="note"><?php echo $lang['send-news4'] ?></div>
                                            </div>



                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">

                                                    <input class="form-control" type="text" name="subject" value="<?php echo $email_template->subject; ?>" placeholder="<?php echo $lang['send-news7'] ?>">
                                                    <div class="note note-error"><?php echo $lang['send-news7'] ?></div>

                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <div id="editor">
                                                    <textarea name="body" id="summernote" style="margin-top: 30px;" placeholder="Type some text">
    													<?php echo $email_template->body; ?>
    												</textarea>
                                                    <div class="label2 label-important">
                                                        <span class="badge font-medium bg-light-danger text-white"><?php echo $lang['tools-template6'] ?> [ ]</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                    <br><br>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <button class="btn btn-outline-primary btn-confirmation" name="dosubmit" type="submit"><?php echo $lang['send-news9'] ?> <span><i class="icon-ok"></i></span></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <?php include 'views/inc/footer.php'; ?>

    </div>
    <script src="assets/extra-libs/summernote/summernote-lite.min.js"></script>

    <script src="dataJs/newsletter.js"></script>

</body>

</html>