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


require_once("loader.php");

$login = new User;
$core = new Core;


?>

<!DOCTYPE html>
<html lang="en" data-theme="system">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="keywords" content="Courier DEPRIXA-Integral Web System">
    <meta name="author" content="Jaomweb">
    <meta name="description" content="">
    <title><?php echo $lang['langs_010106'] ?> | <?php echo $core->site_name ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/dist/css/input-css/intlTelInput.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/libs/select2/dist/css/select2.min.css">
    <link href="assets/dist/css/screen.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/dist/css/cards.min.css">
    <link rel="stylesheet" type="text/css" href="assets/extra-libs/prism/prism.css">
    <script type="text/javascript" src="assets/js/jquery.js"></script>
    <script type="text/javascript" src="assets/js/jquery-ui.js"></script>
    <script src="assets/moment.min.js"></script>

</head>

<body class="page-template page-signin">
    <div class="site-wrap">
        <div class="main">
            <div class="members-page-wrap">
                <div class="members-content-wrap">
                    <a class="back-home-link" href="index.php"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M22.5 10.5H4.703l5.449-6.54a1.499 1.499 0 10-2.304-1.92l-7.5 9c-.058.07-.088.153-.132.23-.036.064-.08.118-.106.187a1.478 1.478 0 00-.108.537L0 12l.002.006c0 .183.04.364.107.537.028.069.071.123.107.186.044.078.073.16.132.23l7.5 9a1.498 1.498 0 002.112.193c.636-.53.723-1.476.192-2.112l-5.45-6.54H22.5a1.5 1.5 0 000-3" />
                        </svg> <?php echo $lang['left111'] ?></a>
                    <div class="">
                        <?php echo ($core->logo_web) ? '<img src="assets/' . $core->logo_web . '" alt="' . $core->site_name . '" width="' . $core->thumb_web . '" height="' . $core->thumb_hweb . '"/>' : $core->site_name; ?>
                    </div>
                    <div><br></div>
                    <div class="members-wrap">
                        <h1 class="members-title h3 text-center">
                            <?php echo $lang['left172'] ?>
                        </h1>
                        <div class="members-description text-center">

                        </div>
                        <div id="resultados_ajax"></div>
                        <div id="loader" style="display:none"></div>
                        <div id="msgholder2">
                            <?php
                            // print Filter::$showMsg;
                            ?>

                        </div>

                        <form class="login-form" name="forgotPassword" id="forgotPassword" method="post">

                            <div class="members-form-box">
                                <div class="form-field-wrap">

                                    <label for="email" class="sr-only"><?php echo $lang['left175'] ?> <span class="text-danger">*</span></label>
                                    <input type="email" class="username form-field" placeholder="<?php echo $lang['left176'] ?>" id="email" name="email" required="">


                                    <button type="submit" name="dosubmit" class="btn btn-block form-field"><span><?php echo $lang['langs_010108'] ?></span></button>
                                </div>
                            </div>

                        </form>
                        <div class="alternate-option text-center">
                            <small><?php echo $lang['langs_010109'] ?> </br><?php if ($core->reg_allowed) : ?><a href="sign-up.php" class="text-primary"><?php echo $lang['langs_010110'] ?></a><?php endif; ?> | <a href="view.php" class="text-primary"><?php echo $lang['langs_010111'] ?></a></small>
                        </div>
                    </div>
                </div>
                <div class="cover-wrap">
                    <img class="cover-image" loading="lazy" srcset="assets/images/content_web/logistic_login.jpg" sizes="(max-width: 1000px)" src="assets/images/content_web/logistic_login.jpg" alt="Sign in">
                </div>
            </div>
        </div>
    </div>

    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/dist/js/app.bundle.min.js"></script>
    <script src="assets/dist/js/plugin/prism.js"></script>
    <script src="assets/css_main_deprixa/main_deprixa/js/jquery.min.js"></script>
    <script src="assets/js/input-js/intlTelInput.js"></script>
    <script src="dataJs/forgot_password.js"></script>
</body>


</html>