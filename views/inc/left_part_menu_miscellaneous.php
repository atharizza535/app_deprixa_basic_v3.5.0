

    <!-- -------------------------------------------------------------- -->
    <!-- Left Part -->
    <!-- -------------------------------------------------------------- -->
    <div class="left-part">
        <a class="ri-menu-fill ri-close-fill btn btn-success show-left-part d-block d-md-none" href="javascript:void(0)"></a>
        <div class="scrollable" style="height:100%;">
            <div class="p-3">
                <a id="compose_mail" class="waves-effect waves-light btn btn-secondary d-block" href=""><?php echo $lang['apis04'] ?></a>
            </div>
            <div class="divider"></div>
            <?php if ($userData->userlevel == 9) { ?>
            	<nav class="sidebar-nav">
					<ul class="list-group" id="sidebarnav"> 
  
		                <li class="list-group-item">
		                    <hr>
		                </li>
		                <li class="list-group-item">
		                    <a href="offices_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['officegroup'] ?> </a>
		                </li> 

		                <li class="list-group-item">
							<a href="branchoffices_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['left30'] ?></a>
						</li>

		                <li class="list-group-item">
							<a href="courier_company_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['left31'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="delivery_time_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['left609'] ?></a>
						</li>

		                <li class="list-group-item">
							<a href="shipping_mode_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['shipmode'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="status_courier_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['stylestatus'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="payment_mode_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['paymode'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="packaging_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['packatype'] ?></a>
						</li>

		                <li class="list-group-item">
							<a href="category_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['itemlogistics'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="payment_methods_list.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['payment_methods'] ?></a>
						</li>

						<li class="list-group-item">
		                    <hr>
		                </li>
		          
		            </ul>
		        </nav>

            <?php } ?>
        </div>
    </div>
    <!-- -------------------------------------------------------------- -->
    <!-- Right Part -->
    <!-- -------------------------------------------------------------- -->