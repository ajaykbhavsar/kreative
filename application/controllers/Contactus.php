<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class contactus extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'contactus';
		$data['websitepagename'] = 'contactus';
	

		if (isset($_GET['status'])) {
			$data['message'] = $_GET['status'] === 'success' ? 'Thanks for your contact. We will get back to you soon.' : 'Something went wrong. Please try again later!';
		}
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	 
	}

	function sendmail()
{
   
   if( $this->input->post('field_name') == "" ) //If something is in the 'email' field, it has propbably been filled by a bot, because regular users can't see the field.
		{
			$url = "https://www.google.com/recaptcha/api/siteverify";
			$data = [
			  'secret' => "6LcbLsEqAAAAAFzH9C3_o5wpslW5ko1q463oQTMS",
			  'response' => $_POST['recaptchaResponse'],
			  // 'remoteip' => $_SERVER['REMOTE_ADDR']
			];
			$options = array(
				'http' => array(
				  'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
				  'method'  => 'POST',
				  'content' => http_build_query($data)
				)
			  );
			  $context  = stream_context_create($options);
			  $response = file_get_contents($url, false, $context);
			  // print_r($response); exit;
			  $res = json_decode($response, true);
		}
		else
		{
			$data['error'] = 'Something went wrong. Please try again.';
			$this->session->set_flashdata('error','Something went wrong. Please try again.');
			redirect(base_url().'index.php/signup','refresh');
		}
		
   
    if (isset($_POST['txtemail']) && $_POST['txtemail'] != '') {
        // Handle null or empty values safely
        $firstName = isset($_POST['txtfname']) && !empty($_POST['txtfname']) ? ucfirst($_POST['txtfname']) : 'Unknown';
        $lastName = isset($_POST['txtlname']) && !empty($_POST['txtlname']) ? ucfirst($_POST['txtlname']) : 'Unknown';
        
        $name = $firstName . ' ' . $lastName;
        $from = $_POST['txtemail'];
        $to = $this->config->item('toemailaddress');
        $subject = "Contact Detail from Website";
        $body = $this->load->view('email_templates/contact', $_POST, true);
        
        $flag = $this->Utilities_m->sendMail($from, $name, $to, '', $subject, $body, "");

        if ($flag) {
            redirect('Contactus?status=success');
        } else {
            redirect('Contactus?status=error');
        }
    }
}

	// function checkcaptchacode()
	// {	
	// 	$key = substr($this->session->userdata('ResultStr'),0,8);
	// 	$captchacode = $_POST['code'];

	// 	if($captchacode!=$key)
	// 	{ 
	// 		$value= "false";
	// 		echo $value;
	// 	}
	// 	else
	// 	{
	// 		$value= "true";
	// 		echo $value;
	// 	}
	// }
}
