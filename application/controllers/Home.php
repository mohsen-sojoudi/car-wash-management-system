<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

    public function __construct()
    {
        // Call the Model constructor
        parent::__construct();
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper('form');
        $this->load->helper('url');
    }

    public function index()
    {
            $this->load->view('home');
    }
	
	 public function newBook()
    {
       // echo $this->sdate->toGregorian( $this -> input -> post('book_date'));
	   
		$book_data = array(
		'book_name' => $this -> input -> post('book_name'),
		'book_tel' => $this -> input -> post('book_tel'),
		'book_car' => $this -> input -> post('book_car'),
		'book_car_model' => $this -> input -> post('book_car_model'),
		'book_color' => $this -> input -> post('book_color'),
		'book_type' => $this -> input -> post('book_type'),
		'book_date' => $this->sdate->toGregorian( $this -> input -> post('book_date'))
		);

		if ($this->Constant_model->insertData("booking", $book_data)) {
                    $this->session->set_flashdata('alert_msg', array('success', 'ثبت وقت', "دوست گرامی '".$this -> input -> post('book_name')."'	 وقت شما در سیستم ثبت گردید! "));
                  redirect(base_url());
         }else{
		 $this->session->set_flashdata('alert_msg', array('failure', 'ثبت وقت', "خطایی در ثبت رخ داد!"));
                redirect(base_url());
		 }
		
    }

  
}
