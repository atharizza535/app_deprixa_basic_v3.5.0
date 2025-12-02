<?php




require_once('helpers/querys.php');



$userData = $user->cdp_getUserData();

if (isset($_GET['id'])) {
    $data = cdp_getCourierPrint($_GET['id']);
}

if (!isset($_GET['id']) or $data['rowCount'] != 1) {
    cdp_redirect_to("courier_list.php");
}

if (isset($_GET['id_notification'])) {
    # code...

    $user_log = $_SESSION['userid'];
    $id_notification = $_GET['id_notification'];

    cdp_updateNotificationRead($user_log, $id_notification);
}




$row_order = $data['data'];
$db->cdp_query("SELECT * FROM cdb_styles where id= '" . $row_order->status_courier . "'");
$status_courier = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_users where id= '" . $row_order->sender_id . "'");
$sender_data = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_styles where id= '13'");
$status_style_consolidate = $db->cdp_registro();


$db->cdp_query("SELECT * FROM cdb_users where id= '" . $row_order->receiver_id . "'");
$receiver_data = $db->cdp_registro();


$db->cdp_query("SELECT * FROM cdb_address_shipments where order_track='" . $row_order->order_prefix . $row_order->order_no . "'");
$address_order = $db->cdp_registro();


$db->cdp_query("SELECT * FROM cdb_courier_com where id= '" . $row_order->order_courier . "'");
$courier_com = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_met_payment where id= '" . $row_order->order_pay_mode . "'");
$met_payment = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_category where id= '" . $row_order->order_item_category . "'");
$category = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_shipping_mode where id= '" . $row_order->order_service_options . "'");
$order_service_options = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_packaging where id= '" . $row_order->order_package . "'");
$packaging = $db->cdp_registro();


$db->cdp_query("SELECT * FROM cdb_delivery_time where id= '" . $row_order->order_deli_time . "'");
$delivery_time = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_branchoffices where id= '" . $row_order->agency . "'");
$branchoffices = $db->cdp_registro();

$db->cdp_query("SELECT * FROM cdb_offices where id= '" . $row_order->origin_off . "'");
$offices = $db->cdp_registro();


$db->cdp_query("SELECT * FROM cdb_add_order_item WHERE order_id='" . $_GET['id'] . "'");
$order_items = $db->cdp_registros();


$dias_ = array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday");
$meses_ = array('01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Aug', '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dec');


$fecha = strtotime($row_order->order_datetime);
$anio = date("Y", $fecha);
$mes = date("m", $fecha);
$dia = date("d", $fecha);

if ($row_order->status_invoice == 1) {

    $text_status = $lang['invoice_paid'];
    $label_class = "badge bg-light-success text-success fw-normal";
} else if ($row_order->status_invoice == 2) {

    $text_status = $lang['invoice_pending'];
    $label_class = "badge bg-light-warning text-warning fw-normal";
} else if ($row_order->status_invoice == 3) {
    $text_status = $lang['verify_payment'];
    $label_class = "badge bg-light-danger text-danger fw-normal";
}


?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="Courier DEPRIXA-Integral Web System" />
    <meta name="author" content="Jaomweb">

    <title> <?php echo $lang['leftorder30'] ?> #<?php echo $row_order->order_prefix . $row_order->order_no; ?> | <?php echo $core->site_name ?></title>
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


            <div class="container-fluid">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card" style=" padding-bottom: 40px">
                            <div class="card-body">

                                <div class="mb-3" id="resultados_ajax_cancel"></div>
                                <div class="mb-3" id="resultados_ajax"></div>


                                <div class="row">


                                    <div class="col-md-6">
                                        <h2 class=" pull-left"><b class="text-danger"><?php echo $lang['inv-shipping9'] ?></b> <span>#<?php echo $row_order->order_prefix . $row_order->order_no; ?></span></h2>

                                    </div>

                                    <?php if ($row_order->status_courier != 14) { ?>

                                        <div class="col-md-6  pull-right d-flex justify-content-end">
                                            <div class="btn-group pull-right d-flex justify-content-end">
                                                <button type="button" class="btn btn-default dropdown-toggle" data-bs-toggle="dropdown" data-flip="false">
                                                    <?php echo $lang['leftorder31'] ?>
                                                </button>
                                                <div class="dropdown-menu scrollable-menu">

                                                    <?php if ($row_order->status_invoice == 2) { ?>
                                                        <?php if ($userData->userlevel == 1) { ?>

                                                            <a class="dropdown-item" href="add_payment_gateways_courier.php?id_order=<?php echo $row_order->order_id; ?>">
                                                                <i style="color:#343a40" class="fas fa-dollar-sign"></i>&nbsp;<?php echo $lang['leftorder32'] ?></a>



                                                        <?php } ?>
                                                    <?php } ?>


                                                    <?php if ($row_order->status_invoice == 3) { ?>
                                                        <?php if ($userData->userlevel != 1) { ?>


                                                            <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#detail_payment_packages" data-id="<?php echo $row_order->order_id; ?>" data-customer="<?php echo $row_order->sender_id; ?>"><i style="color:#343a40" class="fas fa-dollar-sign"></i>&nbsp; <?php echo $lang['leftorder33'] ?></a>


                                                        <?php } ?>

                                                    <?php } ?>


                                                    <?php if ($row_order->order_incomplete == 0) { ?>
                                                        <?php if ($row_order->is_pickup == 0) { ?>

                                                            <?php if ($userData->userlevel != 1) { ?>

                                                                <a class="dropdown-item" href="courier_accept.php?id=<?php echo $row_order->order_id; ?>" title="<?php echo $lang['tooledit'] ?>"><i style="color:#343a40" class="ti-pencil"></i>&nbsp; <?php echo $lang['leftorder34'] ?></a>
                                                            <?php } ?>

                                                            <a class="dropdown-item" href="print_label_ship.php?id=<?php echo $row_order->order_id; ?>" target="_blank"> <i style="color:#343a40" class="mdi mdi-printer"></i>&nbsp;<?php echo $lang['toollabel'] ?> </a>
                                                        <?php } ?>
                                                    <?php } ?>


                                                    <?php if ($row_order->order_incomplete == 1) { ?>

                                                        <?php if ($row_order->is_consolidate == 0) { ?>

                                                            <?php if ($row_order->status_courier != 8) { ?>

                                                                <?php if ($userData->userlevel == 9 || $userData->userlevel == 2) { ?>

                                                                    <a class="dropdown-item" href="courier_edit.php?id=<?php echo $_GET['id']; ?>" title="<?php echo $lang['tooledit'] ?>"><i style="color:#343a40" class="mdi mdi-pencil-box-outline"></i>&nbsp;<?php echo $lang['tooledit'] ?></a>

                                                                <?php } ?>
                                                            <?php } ?>
                                                        <?php } ?>


                                                        <?php if ($userData->userlevel == 9 || $userData->userlevel == 2) { ?>

                                                            <?php if ($row_order->status_courier!=21) { ?>

                                                             <?php if ($row_order->status_courier!=12) { ?>

                                                                <?php if ($row_order->status_invoice != 1) { ?>

                                                                    <?php if ($row_order->is_consolidate == 0) { ?>


                                                                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#charges_list" data-id="<?php echo $row_order->order_id; ?>"><i style="color:#343a40" class="fas fa-dollar-sign"></i>&nbsp;<?php echo $lang['leftorder35'] ?></a>

                                                                    <?php } ?>
                                                                    <?php } ?>
                                                                <?php } ?>
                                                            <?php } ?>
                                                        <?php } ?>


                                                        <?php if ($userData->userlevel == 9 || $userData->userlevel == 3 || $userData->userlevel == 2) { ?>

                                                            <?php if ($row_order->status_courier != 8) { ?>
                                                                <?php if ($row_order->status_courier != 21) { ?>
                                                                    <?php if ($row_order->status_courier != 12) { ?>
                                                                        <?php if ($row_order->is_consolidate == 0) { ?>

                                                                        <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalDriver" data-id_shipment="<?php echo $row_order->order_id; ?>"><i style="color:#ff0000" class="fas fa-car"></i>&nbsp; <?php echo $lang['left208'] ?></a>
                                                                        <?php } ?>
                                                                    <?php } ?>
                                                                <?php } ?>
                                                            <?php } ?>
                                                        <?php } ?>



                                                        <?php if ($row_order->status_courier != 21) { ?>
                                                            <?php if ($row_order->status_courier != 12) { ?>



                                                                <a class="dropdown-item" target="blank" href="print_inv_ship.php?id=<?php echo $_GET['id']; ?>"> <i style="color:#343a40" class="mdi mdi-printer"></i>&nbsp;<?php echo $lang['toolprint'] ?></a>

                                                                <a class="dropdown-item" href="print_label_ship.php?id=<?php echo $_GET['id']; ?>" target="_blank"> <i style="color:#343a40" class="mdi mdi-printer"></i>&nbsp;<?php echo $lang['toollabel'] ?> </a>


                                                                <?php if ($userData->userlevel == 9 || $userData->userlevel == 3 || $userData->userlevel == 2) { ?>

                                                                    <?php if ($row_order->is_consolidate == 0) { ?>

                                                                        <?php if ($row_order->status_courier != 8) { ?>
                                                                            <?php if ($row_order->status_courier != 21) { ?>
                                                                                <?php if ($row_order->status_courier != 12) { ?>


                                                                                    <a class="dropdown-item" href="courier_shipment_tracking.php?id=<?php echo $_GET['id']; ?>" title="<?php echo $lang['toolupdate'] ?>"><i style="color:#20c997" class="mdi mdi-map-marker-radius">&nbsp;</i><?php echo $lang['toolupdate'] ?></a>

                                                                                    <a class="dropdown-item" href="courier_deliver_shipment.php?id=<?php echo $row_order->order_id; ?>" title="<?php echo $lang['tooldeliver'] ?>"><i style="color:#2962FF" class="mdi mdi-package-up"></i>&nbsp;<?php echo $lang['tooldeliver'] ?></a>
                                                                                <?php } ?>
                                                                            <?php } ?>
                                                                        <?php } ?>
                                                                    <?php } ?>
                                                                <?php } ?>


                                                                <?php if ($userData->userlevel == 9 || $userData->userlevel == 3 || $userData->userlevel == 2) { ?>

                                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-id="<?php echo $row_order->order_id; ?>" data-email="<?php echo $sender_data->email; ?>" data-order="<?php echo $row_order->order_prefix . $row_order->order_no; ?>" data-bs-target="#myModal"><i class="fas fa-envelope"></i>&nbsp;<?php echo $lang['leftorder36'] ?></a>

                                                                <?php } ?>

                                                            <?php } ?>

                                                        <?php } ?>

                                                    <?php } ?>

                                                </div>
                                            </div>

                                        </div>
                                    <?php } else { ?>

                                        <div class="col-md-6  pull-right">
                                            <div class="btn-group pull-right">
                                                <button type="button" class="btn btn-default dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <?php echo $lang['leftorder31'] ?>
                                                </button>
                                                <div class="dropdown-menu">


                                                    <?php if ($userData->userlevel == 9 || $userData->userlevel == 3 || $userData->userlevel == 2) { ?>




                                                        <?php if ($row_order->status_courier == 14) { ?>

                                                            <a class="dropdown-item" href="pickup_accept.php?id=<?php echo $row_order->order_id; ?>"> <i style="color:#36bea6" class="fas fa-check-circle"></i>&nbsp;Acecpt pickup</a>

                                                        <?php
                                                        }
                                                        ?>

                                                        <a class="dropdown-item" data-id="<?php echo $row_order->order_id; ?>" href="#" data-bs-toggle="modal" data-bs-target="#myModalCancel"><i style="color:#f62d51" class="fas fa-times-circle"></i>&nbsp;Cancel pickup</a>

                                                    <?php
                                                    }
                                                    ?>



                                                </div>
                                            </div>

                                        </div>

                                    <?php

                                    } ?>

                                </div>

                                <div class="row d-flex ">


                                    <div class="col-md-2 mt-1">
                                        <b class="">Package status</b>
                                        <span class="badge  fw-normal" style="background-color: <?php echo $status_courier->color; ?>">
                                            <?php echo $status_courier->mod_style; ?>
                                        </span>


                                        <?php
                                        if ($row_order->is_consolidate == true) { ?>
                                            <b class="">Consolidate status</b>
                                            <span style="background: <?php echo $status_style_consolidate->color; ?>;" class="badge  fw-normal"><?php echo $status_style_consolidate->mod_style; ?></span>
                                        <?php
                                        }
                                        ?>
                                    </div>

                                    <div class="col-md-2 mt-1">
                                        <b class="">Invoice Status</b>
                                        <span class=" <?php echo $label_class; ?>">
                                            <?php echo $text_status; ?>
                                        </span>
                                        
                                    </div>



                                </div>
                                <br>


                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left324'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php if ($branchoffices != null) {
                                                                                echo $branchoffices->name_branch;
                                                                            } ?></p>


                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left423'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php if ($offices != null) {
                                                                                echo $offices->name_off;
                                                                            } ?></p>
                                        </div>

                                    </div>


                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['leftorder29'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $category->name_item; ?></p>
                                        </div>

                                    </div>

                                </div>


                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['track-shipment18'] ?> </b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $meses_[$mes] . ' ' . $dia . ', ' . $anio; ?></p>

                                            <h5> &nbsp;<b><?php echo $lang['track-shipment19'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php if ($delivery_time != null) {
                                                                                echo $delivery_time->delitime;
                                                                            } ?></p>
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['leftorder37'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $packaging->name_pack; ?></p>

                                            <h5> &nbsp;<b><?php echo $lang['edit-booking16'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo  $met_payment->met_payment; ?></p>
                                        </div>

                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['add-title18'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php if ($courier_com != null) {
                                                                                echo $courier_com->name_com;
                                                                            } ?></p>

                                            <h5> &nbsp;<b><?php echo $lang['add-title22'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php if ($order_service_options != null) {
                                                                                echo $order_service_options->ship_mode;
                                                                            } ?></p>
                                        </div>

                                    </div>

                                    <?php if ($row_order->status_courier == 21) { ?>
                                        <?php if ($row_order->reason_cancel != null) { ?>

                                            <div class="col-md-12 pt-4">
                                                <div class="pull-left">
                                                    <h5> &nbsp;<b><?php echo $lang['leftorder38'] ?></b></h5>
                                                    <b class="text-danger  m-l-5"><?php if ($row_order->reason_cancel != null) {
                                                                                        echo $row_order->reason_cancel;
                                                                                    } ?></b>


                                                </div>

                                            </div>

                                    <?php

                                        }
                                    }

                                    ?>


                                </div>

                                <?php
                                $track_c = $row_order->order_prefix . $row_order->order_no;


                                $db->cdp_query("SELECT * FROM cdb_payments_gateway  where order_track ='" . $track_c . "'");

                                $order_ = $db->cdp_registro();

                                if ($order_) {

                                    if ($order_->status === 'COMPLETED' || $order_->status === 'succeeded' || $order_->status === 'success') {
                                        $text_status_payment = 'Completed';
                                        $label_class_payment = "badge bg-light-success text-success fw-normal";
                                    } else {

                                        $text_status_payment = $order_->status;
                                        $label_class_payment = "badge bg-light-warning text-warning fw-normal";
                                    }
                                ?>

                                    <div class="row">

                                        <div class="col-md-12">
                                            <br>
                                            <br>

                                            <h4 class=" pull-left"><span><b><?php echo $lang['leftorder39'] ?></b></span></h4>
                                            <br>
                                            <br>
                                        </div>



                                        <div class="col-md-4">

                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder40'] ?></b></h5>
                                                <p class="text-muted  m-l-5"><?php echo date('Y-m-d h:i A', strtotime($order_->date_payment)); ?></p>
                                            </div>

                                        </div>



                                        <div class="col-md-4">

                                            <div class="pull-left">

                                                <h5> &nbsp;<b><?php echo $lang['leftorder41'] ?></b></h5>
                                                <p class="text-muted  m-l-5"><?php echo $order_->gateway; ?></p>
                                            </div>

                                        </div>




                                        <div class="col-md-4">

                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder42'] ?> </b></h5>
                                                <b class="text-muted  m-l-5"><?php echo $order_->payment_transaction; ?></b>


                                            </div>

                                        </div>

                                        <div class="col-md-4">

                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder43'] ?> </b></h5>
                                                <b class="text-muted  m-l-5"><?php echo $order_->amount; ?></b>


                                            </div>

                                        </div>

                                        <div class="col-md-4">

                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder44'] ?> </b></h5>
                                                <b class="text-muted  m-l-5"><?php echo $order_->currency; ?></b>


                                            </div>

                                        </div>

                                        <div class="col-md-4">

                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder45'] ?> </b></h5>

                                                <span class="badge  fw-normal <?php echo $label_class_payment; ?>"><?php echo $text_status_payment; ?>
                                                </span>


                                            </div>

                                        </div>
                                    </div>

                                <?php

                                }

                                ?>

                                <?php

                                if ($row_order->url_payment_attach != null || $row_order->status_invoice == 3) { ?>



                                    <div class="row">

                                        <div class="col-md-12">
                                            <br>
                                            <br>

                                            <h5 class=" pull-left"><span><?php echo $lang['leftorder46'] ?></span></h5>
                                        </div>

                                        <div class="col-md-12">
                                            <a href="assets/<?php echo $row_order->url_payment_attach; ?>" target="blank" class="btn btn-info text- btn-sm">
                                                <?php echo $lang['leftorder47'] ?>
                                            </a>
                                        </div>


                                        <div class="col-md-4">
                                            <br>
                                            <br>
                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder40'] ?>Payment date</b></h5>
                                                <p class="text-muted  m-l-5"><?php echo date('Y-m-d h:i A', strtotime($row_order->payment_date)); ?></p>
                                            </div>

                                        </div>

                                        <div class="col-md-4">
                                            <br>
                                            <br>
                                            <div class="pull-left">

                                                <h5> &nbsp;<b><?php echo $lang['leftorder48'] ?></b></h5>
                                                <p class="text-muted  m-l-5"><?php echo $met_payment->met_payment; ?></p>
                                            </div>

                                        </div>

                                        <div class="col-md-4">
                                            <br>
                                            <br>

                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder49'] ?></b></h5>
                                                <b class="text-muted  m-l-5"><?php if ($row_order->notes != null) {
                                                                                    echo $row_order->notes;
                                                                                } ?></b>


                                            </div>

                                        </div>
                                    </div>

                                <?php

                                }
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Row -->
                <?php
                if ($row_order->status_courier == 8) {


                    $db->cdp_query("SELECT * FROM cdb_courier_track where order_track='" . $row_order->order_prefix . $row_order->order_no . "' and status_courier=8");
                    $courier_track = $db->cdp_registro();

                    $fecha_delivered = strtotime($courier_track->t_date);
                    $anio_delivered = date("Y", $fecha_delivered);
                    $mes_delivered = date("m", $fecha_delivered);
                    $dia_delivered = date("d", $fecha_delivered);
                    $time_delivered = date("h:i A", $fecha_delivered);

                    $db->cdp_query("SELECT * FROM cdb_users where id='" . $courier_track->user_id . "'");
                    $user_delivered = $db->cdp_registro();

                ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $lang['leftorder50'] ?></h5>
                                    <hr>

                                    <!-- <hr> -->
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder51'] ?></b></h5>
                                                <p class="text-muted  m-l-5"><?php echo $meses_[$mes_delivered] . ' ' . $dia_delivered . ', ' . $anio_delivered . ' ' . $time_delivered; ?></p>

                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder52'] ?></b></h5>
                                                <p class="text-muted  m-l-5"><?php echo $user_delivered->fname . ' ' . $user_delivered->lname; ?></p>

                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="pull-left">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder53'] ?></b></h5>
                                                <p class="text-muted  m-l-5"><?php echo $row_order->person_receives; ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                    $dir = 'doc_signs/' . $row_order->order_id . '.png';

                                    ?>


                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5> &nbsp;<b><?php echo $lang['leftorder54'] ?></b></h5>

                                            <img src="doc_signs/<?php echo $row_order->order_id; ?>.png" style="max-width:100%;width:auto;height:auto;">
                                        </div>
                                        <?php

                                        if (!empty($row_order->photo_delivered)) { ?>

                                            <div class="col-md-6">
                                                <h5> &nbsp;<b><?php echo $lang['leftorder55'] ?></b></h5>

                                                <img src="<?php echo $row_order->photo_delivered; ?>" width="400" height="250" style="max-width:100%;width:auto;height:auto;">
                                            </div>
                                        <?php
                                        } ?>

                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>

                <?php

                $db->cdp_query("SELECT * FROM cdb_order_files where order_id='" . $_GET['id'] . "' ORDER BY date_file");
                $files_order = $db->cdp_registros();
                $numrows = $db->cdp_rowCount();


                if ($numrows > 0) {
                ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa fa-paperclip"></i> <?php echo $lang['leftorder56'] ?></h5>
                                    <hr>

                                    <div class="table-responsive">
                                        <table id="zero_config" class="table table-striped">
                                            <thead class="bg-inverse text-white">
                                                <tr>
                                                    <th>Nº</th>
                                                    <th><?php echo $lang['leftorder57'] ?></th>
                                                    <th><?php echo $lang['leftorder58'] ?></th>
                                                </tr>
                                            </thead>
                                            <tbody id="projects-tbl">

                                                <?php
                                                $count = 0;
                                                foreach ($files_order as $file) {

                                                    $date_add = date("Y-m-d h:i A", strtotime($file->date_file));



                                                    $count++;
                                                ?>

                                                    <tr class="card-hover">
                                                        <td><?php echo $count; ?></td>
                                                        <td> <a style="color:#7460ee;" target="_blank" href="<?php echo $file->url; ?>" class=""><?php echo $file->name; ?> </a></td>
                                                        <td><?php echo $date_add; ?></td>

                                                    </tr>
                                                <?php
                                                } ?>


                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                } ?>


                <?php

                $db->cdp_query("SELECT * FROM cdb_order_files where order_id='" . $_GET['id'] . "' ORDER BY date_file");
                $files_order = $db->cdp_registros();
                $numrows = $db->cdp_rowCount();


                if ($numrows > 0) {
                ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa fa-paperclip"></i> <?php echo $lang['leftorder59'] ?></h5>
                                    <hr>
                                    <div class="col-md-12 row">

                                        <?php
                                        $count = 0;
                                        foreach ($files_order as $file) {

                                            $date_add = date("Y-m-d h:i A", strtotime($file->date_file));

                                            $src = 'assets/images/no-preview.jpeg';

                                            if (
                                                $file->file_type == 'jpg' ||
                                                $file->file_type == 'jpeg' ||
                                                $file->file_type == 'png' ||
                                                $file->file_type == 'ico'
                                            ) {

                                                $src = $file->url;
                                            }

                                            $count++;
                                        ?>

                                            <div class="col-md-3">

                                                <img style="width: 180px; height: 180px;" class="img-thumbnail" src="<?php echo $src; ?>">

                                                <div class="row ">
                                                    <div class=" col-md-12 mb-2 mt-2">
                                                        <p class="text-justify"><a style="color:#7460ee;" target="_blank" href="<?php echo $file->url; ?>" class=""><?php echo $file->name; ?> </a></p>

                                                    </div>

                                                </div>
                                            </div>
                                        <?php
                                        } ?>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                } ?>


                <?php

                $db->cdp_query("SELECT * FROM cdb_courier_track where order_track='" . $row_order->order_prefix . $row_order->order_no . "' ORDER BY t_date");
                $courier_track_items = $db->cdp_registros();
                $numrows = $db->cdp_rowCount();


                if ($numrows > 0) {
                ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"> <?php echo $lang['left502'] ?></h5>
                                    <hr>

                                    <div class="table-responsive">
                                        <table id="zero_config" class="table table-striped">
                                            <thead class="bg-inverse text-white">
                                                <tr>
                                                    <th><?php echo $lang['left503'] ?></th>
                                                    <th><?php echo $lang['left504'] ?></th>
                                                    <th><?php echo $lang['left505'] ?></th>
                                                    <th><?php echo $lang['left506'] ?></th>
                                                    <th><?php echo $lang['left507'] ?></th>
                                                </tr>
                                            </thead>
                                            <tbody id="projects-tbl">

                                                <?php
                                                foreach ($courier_track_items as $track_item) {

                                                    $date_update = date("Y-m-d", strtotime($track_item->t_date));
                                                    $time_update = date("h:i A", strtotime($track_item->t_date));

                                                    $db->cdp_query("SELECT * FROM cdb_styles where id= '" . $track_item->status_courier . "'");
                                                    $status_courier_item = $db->cdp_registro();

                                                ?>

                                                    <tr class="card-hover">
                                                        <td><?php echo $date_update; ?></td>
                                                        <td><?php echo $time_update; ?></td>
                                                        <td><?php echo $track_item->t_dest; ?> /<br>
                                                            <?php echo $track_item->t_city; ?></td>
                                                        <td>
                                                            <span class="badge  fw-normal" style="background-color: <?php echo $status_courier_item->color; ?>"><?php echo $status_courier_item->mod_style; ?>
                                                            </span>
                                                        </td>
                                                        <td><?php echo $track_item->comments; ?></td>

                                                    </tr>
                                                <?php
                                                } ?>

                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                } ?>





                <?php
                if ($user->cdp_is_Admin()) {

                    $db->cdp_query("SELECT * FROM cdb_order_user_history where order_id='" . $_GET['id'] . "' ORDER BY history_id");
                    $order_user_history = $db->cdp_registros();
                    $numrows = $db->cdp_rowCount();


                    if ($numrows > 0) {
                ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <th></th>
                                        <h5 class="card-title"> <?php echo $lang['leftorder60'] ?></h5>
                                        <hr>

                                        <div class="table-responsive">
                                            <table id="zero_config" class="table table-striped">
                                                <thead class="bg-inverse text-white">
                                                    <tr>
                                                        <th><?php echo $lang['left503'] ?></th>
                                                        <th><?php echo $lang['left504'] ?></th>
                                                        <th><?php echo $lang['leftorder61'] ?></th>
                                                        <th><?php echo $lang['leftorder62'] ?></th>
                                                        <th><?php echo $lang['left329'] ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="projects-tbl">

                                                    <?php
                                                    foreach ($order_user_history as $track_item) {

                                                        $date_update = date("Y-m-d", strtotime($track_item->date_history));
                                                        $time_update = date("h:i A", strtotime($track_item->date_history));


                                                        $db->cdp_query("SELECT * FROM cdb_users where id= '" . $track_item->user_id . "'");
                                                        $sender_data2 = $db->cdp_registro();


                                                        $role = '';

                                                        switch ($sender_data2->userlevel) {
                                                            case '1':
                                                                $role = 'Customer';
                                                                break;

                                                            case '2':

                                                                $role = 'Manager';

                                                                break;

                                                            case '3':

                                                                $role = 'Driver';

                                                                break;

                                                            case '9':

                                                                $role = 'Super Admin';

                                                                break;

                                                            default:
                                                                # code...
                                                                break;
                                                        }




                                                    ?>

                                                        <tr class="card-hover">
                                                            <td><?php echo $date_update; ?></td>
                                                            <td><?php echo $time_update; ?></td>
                                                            <td><?php echo $sender_data2->fname . ' ' . $sender_data2->lname; ?></td>
                                                            <td><?php echo $role; ?></td>
                                                            <td><?php echo $track_item->action; ?></td>

                                                        </tr>
                                                    <?php
                                                    } ?>


                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                } ?>


                <!-- Row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $lang['leftorder63'] ?></h5>
                                <hr>

                                <div class="table-responsive">
                                    <table class="table table-hover" id="tabla">
                                        <thead class="bg-inverse text-white">
                                            <tr>
                                                <th><b><?php echo $lang['left214'] ?></b></th>
                                                <th><b><?php echo $lang['left213'] ?></b></th>
                                                <th><b></b></th>
                                                <th><b><?php echo $lang['left215'] ?></b></th>
                                                <th><b><?php echo $lang['left216'] ?></b></th>
                                                <th><b><?php echo $lang['left217'] ?></b></th>
                                                <th><b><?php echo $lang['left218'] ?></b></th>
                                                <th><b><?php echo $lang['leftorder64'] ?></b></th>
                                                <th><b><?php echo $lang['leftorder65'] ?></b></th>
                                                <th><b><?php echo $lang['leftorder66'] ?></b></th>
                                                <th></th>

                                            </tr>
                                        </thead>
                                        <tbody id="projects-tbl">
                                            <?php
                                            if ($order_items) {

                                                $sumador_total = 0;
                                                $sumador_valor_declarado = 0;
                                                $sumador_fixed_charge = 0;
                                                $max_fixed_charge = 0;
                                                $sumador_libras = 0;
                                                $sumador_volumetric = 0;
                                                $precio_total = 0;
                                                $total_impuesto = 0;
                                                $total_seguro = 0;
                                                $total_peso = 0;
                                                $total_descuento = 0;
                                                $total_impuesto_aduanero = 0;
                                                $count_item = 0;

                                                $total_valor_declarado = 0;

                                                foreach ($order_items as $row_order_item) {


                                                    $description_item = $row_order_item->order_item_description;
                                                    $weight_item = $row_order_item->order_item_weight;
                                                    $total_metric = $row_order_item->order_item_length * $row_order_item->order_item_width * $row_order_item->order_item_height / $row_order->volumetric_percentage;

                                                    // calculate weight x price
                                                    if ($weight_item > $total_metric) {
                                                        $calculate_weight = $weight_item;
                                                        $sumador_libras += $weight_item; //Sumador

                                                    } else {
                                                        $calculate_weight = $total_metric;
                                                        $sumador_volumetric += $total_metric; //Sumador
                                                    }

                                                    $precio_total = $calculate_weight * $row_order->value_weight;
                                                    $precio_total = number_format($precio_total, 2, '.', ''); //Precio total formateado

                                                    $sumador_total += $precio_total;
                                                    $sumador_valor_declarado += $row_order_item->order_item_declared_value;
                                                    $sumador_fixed_charge += $row_order_item->order_item_fixed_value;
                                                    $max_fixed_charge += $row_order_item->order_item_fixed_value;
                                            ?>

                                                    <tr class="card-hover">
                                                        <td><?php echo $row_order_item->order_item_quantity; ?></td>
                                                        <td><?php echo $description_item; ?></td>
                                                        <td></td>
                                                        <td><?php echo $weight_item; ?></td>
                                                        <td><?php echo $row_order_item->order_item_length; ?></td>
                                                        <td><?php echo $row_order_item->order_item_width; ?></td>
                                                        <td><?php echo $row_order_item->order_item_height; ?></td>
                                                        <td><?php echo $total_metric; ?></td>
                                                        <td class="text-center"><?php echo $row_order_item->order_item_fixed_value; ?></td>
                                                        <td class="text-center"><?php echo $row_order_item->order_item_declared_value; ?></td>
                                                        <td></td>
                                                    </tr>
                                                <?php

                                                    if ($sumador_total > $core->min_cost_tax) {

                                                        $total_impuesto = $sumador_total * $row_order->tax_value / 100;
                                                    }

                                                    if ($sumador_valor_declarado > $core->min_cost_declared_tax) {

                                                        $total_valor_declarado = $sumador_valor_declarado * $row_order->declared_value / 100;
                                                    }

                                                    $total_descuento = $sumador_total * $row_order->tax_discount / 100;
                                                    $total_peso = $sumador_libras + $sumador_volumetric;

                                                    $total_seguro = $row_order->tax_insurance_value * $row_order->total_insured_value / 100;

                                                    $total_impuesto_aduanero = $total_peso * $row_order->tax_custom_tariffis_value;

                                                    $total_envio = ($sumador_total - $total_descuento) + $total_impuesto + $total_seguro + $total_impuesto_aduanero + $total_valor_declarado + $max_fixed_charge + $row_order->total_reexp;

                                                    $sumador_total = number_format($sumador_total, 2, '.', '');
                                                    $sumador_libras = number_format($sumador_libras, 2, '.', '');
                                                    $sumador_volumetric = number_format($sumador_volumetric, 2, '.', '');
                                                    $total_envio = number_format($total_envio, 2, '.', '');
                                                    $total_seguro = number_format($total_seguro, 2, '.', '');
                                                    $total_peso = number_format($total_peso, 2, '.', '');
                                                    $total_impuesto_aduanero = number_format($total_impuesto_aduanero, 2, '.', '');
                                                    $total_impuesto = number_format($total_impuesto, 2, '.', '');
                                                    $total_descuento = number_format($total_descuento, 2, '.', '');
                                                    $sumador_valor_declarado = number_format($sumador_valor_declarado, 2, '.', '');
                                                    $sumador_fixed_charge = number_format($sumador_fixed_charge, 2, '.', '');
                                                    $total_valor_declarado = number_format($total_valor_declarado, 2, '.', '');
                                                }


                                                ?>
                                        </tbody>

                                        <?php if ($row_order->order_incomplete == 1) { ?>
                                            <thead class="table-light">
                                                <tr class="card-hover">
                                                    <td colspan="3"></td>

                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td colspan="2" class="text-right"><b><?php echo $lang['left240'] ?></b></td>
                                                    <td class="text-center"><?php echo $sumador_total; ?></td>
                                                    <td></td>
                                                </tr>
                                            </thead>


                                            <tr class="card-hover">
                                                <td colspan="3"><b><?php echo $lang['leftorder20'] ?>:</b> <?php echo $row_order->value_weight; ?></td>

                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td colspan="2" class="text-right"><b><?php echo $lang['leftorder21'] ?> <?php echo $row_order->tax_discount; ?> % </b></td>
                                                <td class="text-center"><?php echo $total_descuento; ?></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td colspan="3"><b><?php echo $lang['left232'] ?>:</b> <span id="total_libras"><?php echo $sumador_libras; ?></span></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>

                                                <td></td>
                                                <td colspan="2" class="text-right"><b><?php echo $lang['leftorder24'] ?> <?php echo $row_order->tax_insurance_value; ?> % </b></td>
                                                <td class="text-center" id="insurance"><?php echo $total_seguro; ?></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td colspan="3"><b><?php echo $lang['left234'] ?>:</b> <span id="total_volumetrico"><?php echo $sumador_volumetric; ?></span></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td colspan="2" class="text-right"> <b><?php echo $lang['leftorder25'] ?> <?php echo $row_order->tax_custom_tariffis_value; ?> %</b></td>
                                                <td class="text-center" id="total_impuesto_aduanero"><?php echo $total_impuesto_aduanero; ?></td>
                                                <td></td>

                                            </tr>

                                            <tr>
                                                <td colspan="3"><b><?php echo $lang['left236'] ?></b>: <span id="total_peso"><?php echo $total_peso; ?></span></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td colspan="2" class="text-right"><b><?php echo $lang['leftorder67'] ?> <?php echo $row_order->tax_value; ?> % </b></td>
                                                <td class="text-center" id="impuesto"><?php echo $total_impuesto; ?></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td colspan="3"><b><?php echo $lang['leftorder23'] ?>:</b> <span><?php echo $sumador_valor_declarado; ?></span></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td colspan="2" class="text-right"><b><?php echo $lang['leftorder26'] ?> <?php echo $row_order->declared_value; ?> % </b></td>
                                                <td class="text-center" id="impuesto"><?php echo $total_valor_declarado; ?></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td colspan="3"></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td colspan="2" class="text-right"><b><?php echo $lang['leftorder68'] ?>: </b></td>
                                                <td class="text-center" id="reexp"><?php echo $sumador_fixed_charge; ?></td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td colspan="3"></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td colspan="2" class="text-right"><b><?php echo $lang['leftorder27'] ?> </b></td>
                                                <td class="text-center" id="reexp"><?php echo $row_order->total_reexp; ?></td>
                                                <td></td>
                                            </tr>



                                            <thead class="table-light">
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td colspan="2" class="text-right"><b><?php echo $lang['add-title44'] ?> &nbsp; <?php echo $core->currency; ?></b></td>
                                                    <td class="text-center" id="total_envio"><?php echo $total_envio; ?></td>
                                                    <td></td>
                                                </tr>
                                            </thead>
                                        <?php
                                                } ?> <?php
                                                    } ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Row -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $lang['leftorder69'] ?></h5>
                                <hr>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left323'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $sender_data->fname . ' ' . $sender_data->lname; ?></p>
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left1029'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $sender_data->email; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left1062'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $sender_data->phone; ?></p>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left1063'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $address_order->sender_address; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['tools-config11'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $address_order->sender_country; ?></p>
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['tools-config12'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $address_order->sender_city; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $lang['leftorder70'] ?></h5>
                                <hr>
                                <!-- <hr> -->
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left323'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $receiver_data->fname . ' ' . $receiver_data->lname; ?></p>
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left1029'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $receiver_data->email; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left1062'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $receiver_data->phone; ?></p>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['left1063'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $address_order->recipient_address; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['tools-config11'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $address_order->recipient_country; ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="pull-left">
                                            <h5> &nbsp;<b><?php echo $lang['tools-config12'] ?></b></h5>
                                            <p class="text-muted  m-l-5"><?php echo $address_order->recipient_city; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Row -->


            </div>
            <?php include('views/modals/modal_send_email.php'); ?>
            <?php include('views/modals/modal_update_driver.php'); ?>
            <?php include('views/modals/modal_verify_payment_packages.php'); ?>


        </div>
        <?php include 'views/inc/footer.php'; ?>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <?php include('views/modals/modal_cancel_pickup.php'); ?>

    <?php include('views/modals/modal_charges_list.php'); ?>
    <?php include('views/modals/modal_charges_add.php'); ?>
    <?php include('views/modals/modal_charges_edit.php'); ?>


    <script src="dataJs/courier_view.js"></script>
</body>

</html>