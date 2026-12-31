<?php
    $alert_msg            = $this->session->flashdata('alert_msg');
    $settingResult        = $this->db->get_where('site_setting');
    $settingData        = $settingResult->row();

    $setting_logo        = $settingData->site_logo;
    $setting_site_name   = $settingData->site_name;
	$setting_address     = $settingData->address;
	$setting_telephone   = $settingData->telephone;
    $setting_timezone    = $settingData->timezone;
    $setting_pagination = $settingData->pagination;
    $setting_tax        = $settingData->tax;
    $setting_currency    = $settingData->currency;
    $setting_date        = $settingData->datetime_format;

    date_default_timezone_set("$setting_timezone");
?>

<!DOCTYPE html>
<html>
	<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="جیم واش, هیروواش, جینم نانو کارواش, کارواش سایر, کارواش نانو, کارواش, نانوشویی, نانوواش, کاوراش غرب, کارواش غرب تهران , carwash , nano wash, carwashe nano, carwash gharb tehran, nanowash, carwash sayyar, car wash sayyar, car wash nanoo , nano" />
<meta name="description" content="مجهزترین نانو کارواش غرب تهران , کارواش مدرن با وقت دهی آنلاین" />

		<title><?php echo $setting_site_name; ?></title>

		<link href="<?=base_url()?>assets/css/bootstrap.min.css" rel="stylesheet">
		<link href="<?=base_url()?>assets/css/bootstrap-rtl.min.css" rel="stylesheet">
		<link href="<?=base_url()?>assets/css/bootstrap-datepicker.css" rel="stylesheet">
		<link href="<?=base_url()?>assets/css/styles.css" rel="stylesheet">
		
		<!--[if lt IE 9]>
		<script src="<?=base_url()?>assets/js/html5shiv.js"></script>
		<script src="<?=base_url()?>assets/js/respond.min.js"></script>
		<![endif]-->

	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body>
<div class="container">
	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
			<div class="login-panel panel panel-default">
				<div class="row">
					<div class="col-lg-12">
					<img  class="img-responsive img-thumbnail" src="<?=base_url()?>assets/images/logo/banner.png" alt="نانوکارواش هیرو" longdesc="http://herowash.ir">
						<h5 class="text-center text-primary"><?php echo $setting_address; ?> | <?= $setting_telephone ?></h5>
				
					</div>
				</div>
				<div class="bg-primary" style="text-align: center; font-size: 22px;">تعیین وقت</div>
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
					
					<form action="<?=base_url()?>home/newBook" method="post">
						<fieldset>
							<div class="form-group">
								<input class="form-control" placeholder="نام شما" name="book_name" type="text" required autofocus autocomplete="off" />
							</div>
							<div class="form-group">
								<input class="form-control" placeholder="موبایل شما" name="book_tel" type="number" required autocomplete="off" />
							</div>
							
							<div class="form-group">
							<select name="book_car" class="add_car_make form-control" required>
										<option value="">انتخاب نوع خودرو</option>
									<?php
                                        $carMakeData    = $this->Constant_model->getDataAll("car_make", "name", "ASC");
                                        for ($c = 0; $c < count($carMakeData); $c++) {
                                            $car_make_id    = $carMakeData[$c]->id;
                                            $car_make_name    = $carMakeData[$c]->name; ?>
											<option value="<?php echo $car_make_id; ?>">
												<?php echo $car_make_name; ?>
											</option>
									<?php

                                        }
                                    ?>
									</select>
							</div>
							
							<div class="form-group">
								<input class="form-control" placeholder="مدل خودرو" name="book_car_model" type="text" required autofocus autocomplete="off" />
							</div>
							
						<div class="form-group">
							<select name="book_color" class="add_car_make form-control" required>
										<option value="">انتخاب رنگ خودرو</option>
										<option value="مشکی">مشکی</option>
										<option value="سفید">سفید</option>
										<option value="نقره ای">نقره ای</option>
										<option value="کرم">کرم</option>
										<option value="نوک مدادی">نوک مدادی</option>
										<option value="آبی">آبی</option>
										<option value="قرمز">قرمز</option>
										<option value="یشمی">یشمی</option>
										<option value="بادمجونی">بادمجونی</option>
										<option value="دودی">دودی</option>
										<option value="سایر">سایر</option>
							</select>
							</div>
							<div class="form-group">
							<h4 class="bg-primary text-primary text-center">انواع تیپ شستشو</h4>
							<h5 class="bg-info text-center">خودروهای تیپ ۱ | 30.000 تومان</h5>
							<p class="text-justify">پراید، ماتیز، رنو، پژو ۲۰۶، ام وی ام ۱۱۰، مزدا ۲، هیوندای i۲۰ و ماشین های مشابه</p>
							<h5 class="bg-info text-center">خودروهای تیپ 2 | 40.000 تومان</h5>
							<p class="text-justify">پژو پارس ، پژو ۴۰۵ ، ریو ، تیبا ، دوو ، سمند ، ورنا ، آوانته ، ام وی ام ۳۱۵ ، لیفان ، دنا ، رانا ، ال ۹۰ ، جک و خودروهای مشابه</p>
							
							<h5 class="bg-info text-center">خودروهای تیپ 3 | 50.000 تومان</h5>
							<p class="text-justify">ماکسیما ، تویوتا کمری ، آزرا ، سوناتا ، بنز ، بی ام و ، ام جی ، هوندا ، جنسیس ، نیسان تینا ، اپتیما و خودروهای مشابه</p>
							
							<h5 class="bg-info text-center">خودروهای تیپ 4 | 60.000 تومان</h5>
							<p class="text-justify">لند کروز ، پرادو ، پاترول ، سانتافه ، رونیز ، سوزوکی ، توسان ، اسپورتیج ، موهاوی و کلیه خودرو های SUV</p>
							</div>
							
							<div class="form-group">
							<select name="book_type" class="add_car_make form-control" required>
										<option value="">انتخاب تیپ شستشو</option>
										<option value="1">تیپ 1</option>
										<option value="2">تیپ 2</option>
										<option value="3">تیپ 3</option>
										<option value="4">تیپ 4</option>
							</select>
							</div>	
							
							<div class="form-group">
								<label>تاریخ مراجعه</label>
								<input class="form-control" name="book_date" placeholder="زمان مراجعه برای شستشو خودرو" required id="book_date"/>
							</div>

							<div class="form-group">
							<input type="submit" value="وقت خود را رزرو نمایید!" class="btn btn-success center-block" name="sp_login" style="padding: 6px 25px;" />
						</div>	
						</fieldset>
					</form>
					
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->	
	
	</div>
		
	<script src="<?=base_url()?>assets/js/jquery-1.11.1.min.js"></script>
    <script src="<?=base_url()?>assets/js/bootstrap-datepicker.min.js"></script>
    <script src="<?=base_url()?>assets/js/bootstrap-datepicker.fa.min.js"></script>

	<script type="text/javascript">
	$(document).ready(function() {
	    //$('#example').DataTable();
	    
	    $("#book_date").datepicker({
			altField: '#book_date',
        	altFormat: "yy/mm/dd"
		});
	});
</script>

	
</body>

</html>
