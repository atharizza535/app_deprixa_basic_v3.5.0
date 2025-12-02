	<!-- Modal -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	  <div class="modal-dialog" role="document">
		<div class="modal-content">
		  <div class="modal-header modal-colored-header bg-secondary text-white">
				<h4 class="modal-title" id="primary-header-modalLabel"><i class='glyphicon glyphicon-envelope'></i> <?php echo $lang['send-news9'] ?></h4>
		  		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
		  <div class="modal-body">
			<form class="form-horizontal" method="post" id="send_email" name="send_email">
			<div class="resultados_ajax_mail text-center"></div>
			  
			  <div class="row">
				<div class="col-sm-12 mb-3">
				<label for="sendto" class="control-label"><?php echo $lang['leftorder176'] ?></label>
				
				  <input type="email" class="form-control" id="sendto" name="sendto" placeholder="" required>
				  <input type="hidden" class="form-control" id="id" name="id" placeholder="" required>
				</div>
			  </div>			  	

			  <div class="row">
				<div class="col-sm-12 mb-3">
					<label for="subject" class="control-label"><?php echo $lang['leftorder199'] ?></label>
				
				  <input type="text" class="form-control" id="subject" name="subject" placeholder="" required>
				</div>
			  </div>
			  <div class="row">
				<div class="col-sm-12 mb-3">
					<label for="message" class="control-label"><?php echo $lang['status-ship8'] ?></label>
				
					<textarea class="form-control" id="message" name="message" rows="4" required><?php echo $lang['leftorder200'] ?></textarea>
				</div>
			  </div>
			  
		
		  </div>
		  <div class="modal-footer">
			<button type="button" class="btn btn-light-danger text-danger font-medium" data-bs-dismiss="modal">Close</button>
			<button type="submit" class="btn btn-success" id="guardar_datos"><?php echo $lang['left1103'] ?></button>
		  </div>
		  </form>
		</div>
	  </div>
	</div>