<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class services extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'services';
		$data['websitepagename'] = 'services';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
 
	
}
