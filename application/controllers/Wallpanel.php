<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class wallpanel extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'wallpanel';
		$data['websitepagename'] = 'wallpanel';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
 
}
