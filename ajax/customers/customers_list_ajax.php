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



require_once("../../loader.php");

$db = new Conexion;
$user = new User;
$userData = $user->cdp_getUserData();

$search = cdp_sanitize($_REQUEST['search']);

$tables = "cdb_users";
$fields = "*,CONCAT(fname,' ', lname) as name,
                DATE_FORMAT(created, '%d. %b. %Y %H:%i') as cdate,
                DATE_FORMAT(lastlogin, '%d. %b. %Y %H:%i') as adate";

$sWhere = "userlevel=1 and create_user IS NULL";

if ($search != null) {

	$sWhere .= " and (username LIKE '%" . $search . "%' or fname LIKE '%" . $search . "%' or lname LIKE '%" . $search . "%' or locker LIKE '%" . $search . "%' or email LIKE '%" . $search . "%' or phone LIKE '%" . $search . "%')";
}

// // pagination variables
$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page'])) ? $_REQUEST['page'] : 1;
$per_page = 10; //how much records you want to show
$adjacents  = 4; //gap between pages after number of adjacents
$offset = ($page - 1) * $per_page;


$sql = "SELECT $fields FROM  $tables where $sWhere";
$query_count = $db->cdp_query($sql);
$db->cdp_execute();
$numrows = $db->cdp_rowCount();


$db->cdp_query($sql . " limit $offset, $per_page");
$data = $db->cdp_registros();

$total_pages = ceil($numrows / $per_page);


if ($numrows > 0) { ?>
	<div class="table-responsive">

		<table id="zero_config" class="table table-condensed table-hover table-striped" data-pagination="true" data-page-size="5">
			<thead class="header-item">
				<th><b><?php echo $lang['edit-clien38'] ?></b></th>
				<th class="text-center"><b><?php echo $lang['edit-clien39'] ?></b></th>
				<th class="text-center"><b><?php echo $lang['left2'] ?></b></th>
				<th class="text-center"><b><?php echo $lang['edit-clien40'] ?></b></th>
				<th class="text-center"><b><?php echo $lang['edit-clien41'] ?></b></th>
				<th class="text-center"><b><?php echo $lang['edit-clien42'] ?></b></th>
				<th class="text-center"><b><?php echo $lang['edit-clien43'] ?></b></th>
			</thead>

			<tbody>
				<?php if (!$data) { ?>
					<tr class="search-items">
						<td colspan="6">
							<?php echo "
				<i align='center' class='display-3 text-warning d-block'><img src='assets/images/alert/ohh_shipment.png' width='150' /></i>								
				", false; ?>
						</td>
					</tr>
				<?php } else { ?>
					<?php foreach ($data as $user) { ?>
						<tr class="search-items">

							<td><?php echo $user->fname; ?> <?php echo $user->lname; ?></td>
							<td><?php echo $user->email; ?></td>
							<td><?php echo $user->locker; ?></td>
							<td class="text-center"><?php echo cdp_userStatus($user->active, $user->id); ?></td>
							<td class="text-center"><?php echo cdp_isAdmin($user->userlevel); ?></td>
							<td class="text-center"><?php echo ($user->adate) ? $user->adate : "-/-"; ?></td>
							<td align='center'>

								<div class="action-btn">
									<a href="customers_edit.php?user=<?php echo $user->id; ?>" class="text-info edit" data-bs-toggle="tooltip" data-placement="top" title="<?php echo $lang['edit-clien46'] ?>"><i class="bi-eye"></i></a>
									<a href="newsletter.php?email=<?php echo $user->email; ?>" data-bs-toggle="tooltip" data-placement="top" title="<?php echo $lang['edit-clien45'] ?>"><i class="bi-envelope-fill"></i></a>
									<?php if ($user->id == 1) : ?>
										<a data-rel="<?php echo $user->username; ?>"><button type="button" data-bs-toggle="tooltip" data-original-title="Master Admin"><i class="bi-envelope"></i></button></a>
									<?php else : ?>
										<?php if ($userData->userlevel == 9) { ?>
											<a onclick="cdp_eliminar('<?php echo $user->id; ?>')" id="item_<?php echo $user->id; ?>" class="delete" data-bs-toggle="tooltip" data-placement="top" title="<?php echo $lang['edit-clien47'] ?>"><i class="bi-eraser"></i></a>
										<?php } ?>
									<?php endif; ?>
								</div>
							</td>
						</tr>
					<?php } ?>

				<?php } ?>
			</tbody>
		</table>
	</div>

	<div class="pull-right">
		<?php echo cdp_paginate($page, $total_pages, $adjacents);	?>
	</div>
	</div>
<?php } ?>