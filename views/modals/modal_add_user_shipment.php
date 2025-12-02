	<!-- Modal -->
	<div class="modal fade" id="myModalAddUser" tabindex="-1" role="dialog" aria-labelledby="modal_add_user_title">
	  <div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
		  <div class="modal-header modal-colored-header bg-secondary text-white">
                <h4 class="modal-title" id="primary-header-modalLabel">Sender information / Recipient/Customer
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
           </div>
		  <div class="modal-body">
			<form class="form-horizontal" method="post" id="add_user_from_modal_shipments" name="add_user_from_modal_shipments">

            <input type="hidden" id="type_user" name="type_user">		  
	   
			 <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="emailAddress1"><?php echo $lang['user_manage6'] ?></label>
                            <input type="text" class="form-control" name="fname" id="fname" placeholder="<?php echo $lang['user_manage6'] ?>">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="phoneNumber1"><?php echo $lang['user_manage7'] ?></label>
                            <input type="text" class="form-control" name="lname" id="lname" placeholder="<?php echo $lang['user_manage7'] ?>">
                        </div>
                    </div>
                </div>
                
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="emailAddress1"><?php echo $lang['user_manage5'] ?></label>
                            <input type="text" class="form-control"id="email" name="email" placeholder="<?php echo $lang['user_manage5'] ?>">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="phoneNumber1"><?php echo $lang['user_manage9'] ?></label>
                            <br>
                            <input type="tel" class="form-control" name="phone_custom" id="phone_custom">

                            <span id="valid-msg" class="hide"></span>
                            <div id="error-msg" class="hide text-danger"></div>
                        </div>
                    </div>
                </div>
                                            
                
                <hr>
                <h4><?php echo $lang['laddress'] ?> </h4>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="phoneNumber1"><?php echo $lang['user_manage10'] ?></label>
                            <input type="text" class="form-control" name="address_modal_user"  id="address_modal_user"placeholder="<?php echo $lang['user_manage10'] ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="emailAddress1"><?php echo $lang['user_manage12'] ?></label>
                            <input type="text" class="form-control" name="country_modal_user"  id="country_modal_user" placeholder="<?php echo $lang['user_manage12'] ?>">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="phoneNumber1"><?php echo $lang['user_manage13'] ?></label>
                            <input type="text" class="form-control" id="city_modal_user" name="city_modal_user" placeholder="<?php echo $lang['user_manage13'] ?>">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="phoneNumber1"><?php echo $lang['user_manage14'] ?></label>
                            <input type="text" class="form-control" name="postal_modal_user" id="postal_modal_user" placeholder="<?php echo $lang['user_manage14'] ?>">
                        </div>
                    </div>
                </div>


                <input type="hidden" name="total_address" id="total_address" value="1" />
                <input type="hidden" name="phone" id="phone" />


               
		
		  </div>
		  <div class="modal-footer">
			<button type="submit" class="btn btn-success" id="save_data_user"><?php echo $lang['left1103'] ?></button>
			<button type="button" class="btn btn-light-danger text-danger font-medium" data-bs-dismiss="modal">Close</button>
		  </div>
		  </form>
		</div>
	  </div>
	</div>