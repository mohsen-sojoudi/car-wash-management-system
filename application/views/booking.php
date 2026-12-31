<?php
    require_once "includes/header.php";
?>
<script type="text/javascript">
	$(document).ready(function() {
	    $('#example').DataTable();
	});
</script>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header">وقت آنلاین</h1>
		</div>
	</div><!--/.row-->
	
	<div class="row">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-body">
					
					<?php
                        if (!empty($alert_msg)) {
                            $flash_status = $alert_msg[0];
                            $flash_header = $alert_msg[1];
                            $flash_desc = $alert_msg[2];

                            if ($flash_status == 'failure') {
                                ?>
							<div class="row" id="notificationWrp">
								<div class="col-md-12">
									<div class="alert bg-warning" role="alert">
										<i class="icono-exclamationCircle" style="color: #FFF;"></i> 
										<?php echo $flash_desc; ?> <i class="icono-cross" id="closeAlert" style="cursor: pointer; color: #FFF; float: left;"></i>
									</div>
								</div>
							</div>
					<?php	
                            }
                            if ($flash_status == 'success') {
                                ?>
							<div class="row" id="notificationWrp">
								<div class="col-md-12">
									<div class="alert bg-success" role="alert">
										<i class="icono-check" style="color: #FFF;"></i> 
										<?php echo $flash_desc; ?> <i class="icono-cross" id="closeAlert" style="cursor: pointer; color: #FFF; float: left;"></i>
									</div>
								</div>
							</div>
					<?php

                            }
                        }
                    ?>
										
					<div class="table-responsive">
					
						<table id="example" class="display" cellspacing="0" width="100%">
						    <thead>
						        <tr>
						            <th width="5%"><span>#</span></th>
						            <th width="15%"><span>نام مشتری</span></th>
							    	<th width="20%"><span>تلفن</span></th>
							    	<th width="10%"><span>نوع خودرو</span></th>
							    	<th width="10%"><span>مدل خودرو</span></th>
							    	<th width="10%"><span>رنگ</span></th>
							    	<th width="10%"><span>نوع خدمت</span></th>
							    	<th width="15%"><span>تاریخ رزرو</span></th>
							    	<th width="5%"><span>وضعیت</span></th>
						        </tr>
						    </thead>
							<tbody>
							<?php
                                if ($user_role == 1) {
                                    $userData        = $this->Constant_model->getDataAll("booking", "id", "DESC");
                                } else {
                                    $userData        = $this->Constant_model->getDataOneColumn("booking", "id", "$user_id");
                                }
                                
                                for ($i = 0; $i < count($userData); $i++) {
                                    $id        = $userData[$i]->id;
                                    $book_name   	= $userData[$i]->book_name;
                                    $book_tel       = $userData[$i]->book_tel;
                                    $book_car   	= $userData[$i]->book_car;
                                    $book_car_model = $userData[$i]->book_car_model;
                                    $book_color 	= $userData[$i]->book_color;
                                    $book_type 		= $userData[$i]->book_type;
                                    $book_date 		= $userData[$i]->book_date;
									$book_status 	= $userData[$i]->book_status;
                                    
                                     ?>
									<tr>
										<td>
											<?php echo $i+1; ?>
										</td>
										<td>
											<?php echo $book_name; ?>
										</td>
										<td>
											<?php 
                                                if (empty($book_tel)) {
                                                    echo "-";
                                                } else {
                                                    echo $book_tel;
                                                } ?>
										</td>
										<td>
											<?php echo $book_car; ?>
										</td>
										
																				<td>
											<?php echo $book_car_model; ?>
										</td>
																				<td>
											<?php echo $book_color; ?>
										</td>
																				<td>
											<?php echo $book_type; ?>
										</td>
																				<td>
											<?php echo 
											$this->sdate->jdate("y-m-d h:i A",strtotime($book_date)); ?>
										</td>
										<td>
										<?php if ($book_status ==0):?>
										<a href="<?=base_url()?>booking/call_customer?id=<?php echo $id; ?>" style="text-decoration: none;">
												<button type="button" class="btn btn-danger">تماس بگیرید!</button>
											</a>
										<?php else:?>
												<button type="button" class="btn btn-success">تماس گرفته شده</button>
										<?php endif;?>
											</td>
										
									</tr>
							<?php
                                    unset($book_id);
                                    unset($book_name);
                                    unset($book_tel);
                                    unset($book_car);	
                                    unset($book_car_model);
                                    unset($book_color);
                                    unset($book_type);
                                    unset($book_date);
									}
                            ?>
							</tbody>
						</table>
					
					</div><!-- End of Responsive DIV -->
					
				</div>
			</div>
		</div>
	</div>
</div>

<?php
    require_once "includes/footer.php";
?>