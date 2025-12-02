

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
		                    <a href="tools.php?list=config_general" class="active list-group-item-action d-flex align-items-center"><i data-feather="settings" class="feather-sm fill-white"></i>&nbsp; <?php echo $lang['left601'] ?> </a>
		                </li>

		                <li class="list-group-item">
							<a href="tools.php?list=config" class="list-group-item-action d-flex align-items-center"><i data-feather="briefcase" class="feather-sm fill-white"></i>&nbsp; <?php echo $lang['setcompany'] ?></a>
						</li>
						<li class="list-group-item">
		                    <hr>
		                </li>
		                <small class="grey-text text-lighten-1 db"> <?php echo $lang['leftemail'] ?></small>
		                <li class="list-group-item">
							<a href="templates_email.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['template'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="tools.php?list=config_email" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftemail'] ?></a>
						</li>
						<li class="list-group-item">
		                    <hr>
		                </li>
		                <small class="grey-text text-lighten-1 db"> <?php echo $lang['apis01'] ?></small>
		                <li class="list-group-item">
							<a href="activate_payment_gateways.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['apis02'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="config_paypal.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftorder186'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="config_stripe.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftorder187'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="config_paystack.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftorder188'] ?></a>
						</li>
						<li class="list-group-item">
		                    <hr>
		                </li>
		                <small class="grey-text text-lighten-1 db"> <?php echo $lang['leftorder189'] ?></small>

		                <li class="list-group-item">
							<a href="activate_sms.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftorder190'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="config_sms.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftorder191'] ?></a>
						</li>

						<li class="list-group-item">
							<a href="templates_sms.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftorder192'] ?></a>
						</li>

		           
		                <li class="list-group-item">
		                    <hr>
		                </li>

		                <li class="list-group-item">
							<a href="backup.php" class="list-group-item-action"> <i class="mdi mdi-backup-restore"></i>&nbsp; <?php echo $lang['restorbackup'] ?> </a>
						</li>
		          
		            </ul>
		        </nav>

            <?php } ?>
        </div>
    </div>
    <!-- -------------------------------------------------------------- -->
    <!-- Right Part -->
    <!-- -------------------------------------------------------------- -->