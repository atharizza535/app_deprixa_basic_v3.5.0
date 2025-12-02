	<!-- Modal -->
	<div class="modal fade" id="detail_payment_packages" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	  <div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
		  	<div class="modal-header modal-colored-header bg-secondary text-white">
				<h4 class="modal-title" id="primary-header-modalLabel"><i class='glyphicon glyphicon-envelope'></i><?php echo $lang['leftorder39'] ?></h4>
		  		 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
		  <div class="modal-body">
			<form class="form-horizontal" method="post" id="send_payment" name="send_payment">
	
			<div class="resultados_ajax_payment_data"></div>	
				<input type="hidden" name="order_id_confirm_payment" id="order_id_confirm_payment">
				<input type="hidden" name="customer_id_confirm_payment" id="customer_id_confirm_payment">
	  
			 
			<div class="resultados_ajax_charges_add_results"></div>	
		
		  </div>
		  <div class="modal-footer">
			<button type="submit" class="btn btn-success" id="save_payment"><?php echo $lang['leftorder203'] ?></button>
			<button type="button" class="btn btn-light-danger text-danger font-medium" data-bs-dismiss="modal">Close</button>

		  </div>
		  </form>
		</div>
	  </div>
	</div>