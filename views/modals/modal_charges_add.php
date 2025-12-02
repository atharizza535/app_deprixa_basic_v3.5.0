	<!-- Modal -->
	<div class="modal fade" id="charges_add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	  <div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header modal-colored-header bg-secondary text-white">
	            <h4 class="modal-title" id="primary-header-modalLabel"><?php echo $lang['leftorder77'] ?>
	            </h4>
	            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	       </div>
		  <div class="modal-body">
			<form class="form-horizontal" method="post" id="add_charges" name="add_charges">
				<div class="resultados_ajax_add_modal"></div>
		
			  </div>
			  <div class="modal-footer">
				<button type="button" class="btn btn-light-danger text-danger font-medium" data-bs-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-success" id="guardar_datos"><?php echo $lang['left1103'] ?></button>
			  </div>
		  	</form>
		</div>
	  </div>
	</div>