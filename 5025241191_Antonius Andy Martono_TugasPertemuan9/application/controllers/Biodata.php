<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Biodata extends CI_Controller
{
    public function index()
    {
        $this->load->helper(['url', 'form']);
        $this->load->view('biodata', [
            'nama' => 'Antonius Andy Martono',
            'nrp' => '5025241191',
            'kelas' => 'PBKK-C',
        ]);
    }
}