
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Kreative Design</title>
<!-- Stylesheets -->
<link href="<? echo site_url('assets/css/bootstrap.css')?>" rel="stylesheet">
    <!--slick slider CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" rel="stylesheet" crossorigin="anonymous">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" rel="stylesheet" crossorigin="anonymous">
	<link href="<? echo site_url('assets/css/style.css')?>" rel="stylesheet">
<link href="<? echo site_url('assets/css/custom.css')?>" rel="stylesheet">




<link rel="shortcut icon" href="<? echo site_url('assets/images/favicon.png')?>" type="image/x-icon">
<link rel="icon" href="<? echo site_url('assets/images/favicon.ico')?>" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<script src="<? echo site_url('assets/js/jquery.js')?>"></script>
 
 </head>

<body>
	<body>
	
	<div class="page-wrapper">	
		<div class="bodytoppart">
			<?php $this->load->view('includes/header.php');?> 
			<?php $this->load->view('includes/innerbanner.php');?>
		</div>
		<?php $this->load->view($main);?>
		<?php $this->load->view('includes/footer.php');?>
	</div>

		
		


		
	

<script src="<? echo site_url('assets/js/popper.min.js')?>"></script>
<script src="<? echo site_url('assets/js/bootstrap.min.js')?>"></script>

 <!-- Jquery Slick-->
<script src='https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js'></script> 
<script src='https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js'></script> 

<script src="<? echo site_url('assets/js/custom.js')?>"></script> 

	</body>
</html>