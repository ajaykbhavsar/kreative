<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class officefurniture extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'officefurniture';
		$data['websitepagename'] = 'officefurniture';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
 
}
