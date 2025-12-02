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
    <title><?php echo $lang['langs_010112'] ?> | <?php echo $core->site_name; ?></title>
    <link rel="icon" type="image/png" sizes="16x16" href="assets/<?php echo $core->favicon ?>">

    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="dist/css/input-css/intlTelInput.css">
    <link rel="stylesheet" type="text/css" href="assets/libs/select2/dist/css/select2.min.css">
    <link href="assets/dist/css/screen.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/dist/css/cards.min.css">
    <link rel="stylesheet" type="text/css" href="assets/extra-libs/prism/prism.css">
    <script src="assets/moment.min.js"></script>


</head>

<body class="page-template page-signup">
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
                            <?php echo $lang['left136'] ?>
                        </h1>
                        <div class="members-description text-center">
                            <?php echo $lang['left137'] ?>
                        </div>

                        <?php if (!$core->reg_allowed) : ?>

                            <div class="alert alert-warning" id="success-alert">
                                <p><span class="icon-exclamation-sign"></span><i class="close icon-remove-circle"></i>

                                    <?php echo $lang['langs_010133']; ?>
                                </p>
                            </div>


                        <?php else : ?>
                            <div id="resultados_ajax"></div>
                            <div><br></div>

                            <form class="members-form text-left js-member-form" id="save_user" name="save_user" method="post">

                                <div class="form-field-wrap">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['left138'] ?> <span class="text-danger">*</span></label>
                                                <i class="mdi mdi-account ml-3 icons"></i>
                                                <input type="text" class="username form-field" placeholder="<?php echo $lang['left139'] ?>" name="fname" id="fname" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['left140'] ?> <span class="text-danger">*</span></label>
                                                <i class="mdi mdi-account ml-3 icons"></i>
                                                <input type="text" class="username form-field" placeholder="<?php echo $lang['left141'] ?>" name="lname" id="lname" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['left142'] ?> <span class="text-danger">*</span></label>
                                                <i class="mdi mdi-mail-ru ml-3 icons"></i>
                                                <input type="email" class="username form-field" placeholder="<?php echo $lang['left143'] ?>" name="email" id="email" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['lphone'] ?> <span class="text-danger">*</span></label>

                                                <input type="text" class="username form-field" name="phone_custom" id="phone_custom" placeholder="<?php echo $lang['user_manage9'] ?>">

                                                <span id="valid-msg" class="hide text-primary"></span>
                                                <span id="error-msg" class="hide text-danger"></span>
                                                <div><br></div>
                                                <input type="hidden" name="phone" id="phone" />
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['user_manage10'] ?> <span class="text-danger">*</span></label>

                                                <input type="text" class="username form-field" placeholder="<?php echo $lang['user_manage10'] ?>" name="address" id="address" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['user_manage12'] ?> <span class="text-danger">*</span></label>

                                                <input type="text" class="username form-field" placeholder="<?php echo $lang['user_manage12'] ?>" name="country" id="country" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['user_manage13'] ?> <span class="text-danger">*</span></label>

                                                <input type="text" class="username form-field" placeholder="<?php echo $lang['user_manage13'] ?>" name="city" id="city" required>
                                            </div>
                                        </div>


                                        <div class="col-md-12">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['left144'] ?> <span class="text-danger">*</span></label>
                                                <i class="mdi mdi-account ml-3 icons"></i>
                                                <input type="text" class="username form-field" placeholder="<?php echo $lang['left145'] ?>" name="username" id="username" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['left146'] ?> <span class="text-danger">*</span></label>
                                                <i class="mdi mdi-key ml-3 icons"></i>
                                                <input type="password" class="username form-field" placeholder="<?php echo $lang['left147'] ?>" name="pass" id="pass">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group position-relative">
                                                <label class="sr-only"><?php echo $lang['left148'] ?> <span class="text-danger">*</span></label>
                                                <i class="mdi mdi-key ml-3 icons"></i>
                                                <input type="password" class="username form-field" name="pass2" id="pass2" placeholder="<?php echo $lang['left149'] ?>">
                                            </div>
                                        </div>


                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="terms" name="terms" value="yes" required>
                                                    <label class="custom-control-label" for="terms"><?php echo $lang['left164'] ?> <a href="#" class="text-primary"> <?php echo $lang['left165'] ?></a></label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>


                                    <button type="submit" class="btn btn-block form-field" id="save_data" name="save_data"><span><?php echo $lang['left166'] ?></span></button>

                                    <input name="locker" type="hidden" id="locker" value="<?php echo cdp_generarCodigo(6); ?>" />
                                </div>

                            </form>

                        <?php endif; ?>

                        <div class="alternate-option text-center">
                            <small><?php echo $lang['left167'] ?> <a href="view.php"> <?php echo $lang['left168'] ?></a></small>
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
    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="dist/js/input-js/intlTelInput.js"></script>
    <script src="dataJs/sign-up.js"></script>
</body>


</html>