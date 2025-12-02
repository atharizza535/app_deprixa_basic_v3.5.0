

<!-- dark Header Modal -->
<div id="charges_list" class="modal fade" tabindex="-1" 
    aria-labelledby="dark-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-dark text-white">
                <h4 class="modal-title" id="dark-header-modalLabel"><?php echo $lang['leftorder198'] ?>
                </h4>
                <div class="pull-right">
					<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#charges_add" data-id="1752"><i class="fa fa-plus"></i> <div class="hidden-xs" style="display:inline-block"><?php echo $lang['leftorder77'] ?></div></button>
				</div>
            </div>
            <div class="modal-body">
                <div class="resultados_ajax_charges_list"></div>	
					<input type="hidden" name="order_id" id="order_id" value="0">
	  
			 
				<div class="resultados_ajax_charges_add_results"></div>	
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->