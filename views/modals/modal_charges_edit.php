	<!-- Modal -->

	<div class="modal fade" id="charges_edit" tabindex="-1" aria-labelledby="bs-example-modal-lg" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center">
                    <h4 class="modal-title" id="myLargeModalLabel"><?php echo $lang['leftorder197'] ?></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
					<form class="form-horizontal" method="post" id="edit_charges" name="edit_charges">
					<div class="resultados_ajax_add_modal_edit"></div>
					  
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger text-danger font-medium" data-bs-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-success" id="guardar_datos"><?php echo $lang['left1103'] ?></button>
				</div>
				</form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>