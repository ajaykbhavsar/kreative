<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class closets extends Front_Controller
{
	function __construct()
    {
        parent::__construct();	
    }

	function index()
	{
		$data['main'] = 'closets';
		$data['websitepagename'] = 'closets';
		$this->load->vars($data);
		$this->load->view('template/innermaster');
	}
 
}
