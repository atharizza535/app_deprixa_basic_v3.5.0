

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
		                <small class="grey-text text-lighten-1 db"> <?php echo $lang['leftorder85'] ?></small>
		                <li class="list-group-item">
							<a href="taxesadnfees.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['left29'] ?></a>
						</li>

						<li class="list-group-item">
		                    <hr>
		                </li>
		                <small class="grey-text text-lighten-1 db"> <?php echo $lang['leftorder86'] ?></small>
		                <li class="list-group-item">
							<a href="track_invoice.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['left600'] ?></a>
						</li>

						<li class="list-group-item">
		                    <hr>
		                </li>

		                <small class="grey-text text-lighten-1 db"> <?php echo $lang['leftorder87'] ?></small>
		                <li class="list-group-item">
							<a href="info_ship_default.php" class="list-group-item-action d-flex align-items-center"><i data-feather="check" class="feather-sm fill-white" style="color:#975EF7"></i>&nbsp; <?php echo $lang['leftorder88'] ?></a>
						</li>
		                
		            </ul>
		        </nav>

            <?php } ?>
        </div>
    </div>
    <!-- -------------------------------------------------------------- -->
    <!-- Right Part -->
    <!-- -------------------------------------------------------------- -->