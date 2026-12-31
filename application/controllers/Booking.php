<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Booking extends CI_Controller
{

    public function __construct()
    {
        // Call the Model constructor
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Dashboard_model');
        $this->load->model('Constant_model');
        $this->load->library('form_validation');
        $this->load->helper('form');
        $this->load->helper('url');
    }

    public function index()
    {
        $this->load->view('booking');
    }

	 public function call_customer()
    {
        $book_data = array('book_status' => 1);
		$this->Constant_model->updateData("booking", $book_data, $this -> input -> get('id') );
		redirect('booking');
    }	
}
