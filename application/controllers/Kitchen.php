<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class kitchen extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'kitchen';
		$data['websitepagename'] = 'kitchen';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
 
}
