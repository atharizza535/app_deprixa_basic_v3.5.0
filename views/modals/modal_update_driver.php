	<!-- Modal -->

	<?php $driverrow = $user->cdp_userAllDriver(); ?>

	<div class="modal fade" id="modalDriver" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header modal-colored-header bg-secondary text-white">
					<h4 class="modal-title" id="primary-header-modalLabel"><?php echo $lang['leftorder201'] ?></h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<form class="form-horizontal" method="post" id="driver_update" name="driver_update">

						<div class="resultados_ajax_mail text-center"></div>

						<div class="row">
							<div class="col-sm-12 mb-3">
								<label for="sendto" class="control-label"><?php echo $lang['left208'] ?></label>

								<div class="input-group">

									<input type="hidden" name="id_shipment" id="id_shipment">
									<input type="hidden" name="id_senderclient_driver_update" id="id_senderclient_driver_update">
									<select class="form-select" id="driver_id" name="driver_id" required>

										<option value="0">--<?php echo $lang['left209'] ?>--</option>
										<?php foreach ($driverrow as $row) : ?>
											<option value="<?php echo $row->id; ?>"><?php echo $row->fname . ' ' . $row->lname; ?></option>

										<?php endforeach; ?>
									</select>
								</div>

							</div>
						</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger text-danger font-medium" data-bs-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-success" id="update_driver"><?php echo $lang['conlist-title78'] ?></button>
				</div>
				</form>
			</div>
		</div>
	</div>