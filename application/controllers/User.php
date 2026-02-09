<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role_id') != 2) {
            redirect('auth/login');
        }
    }

    public function dashboard() {

    	// $data['username'] = $this->session->userdata('username');
     //    $data['role_id'] = $this->session->userdata('role_id');
        
     //    $this->load->view('templates/header');
     //    $this->load->view('templates/sidebar');
     //    $this->load->view('dashboard', $data);
     //    $this->load->view('templates/footer');
    }
}
