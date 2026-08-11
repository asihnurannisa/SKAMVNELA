<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Survei_model');
        $this->load->library('session');
    }

    // DASHBOARD
    public function index()
    {
        $data['active'] = 'dashboard';
        $data['total_survei'] = $this->Survei_model->count_all();
        $data['list_survei'] = $this->Survei_model->get_all();
        $data['unique_comments'] = $this->Survei_model->get_unique_comments();
        $data['chart'] = $this->Survei_model->get_chart_data();

        $this->load->view('admin/Dashboard', $data);
    }

    // REKAP LAPORAN
    public function rekap()
    {
        $data['active'] = 'rekap';
        $data['list_survei'] = $this->Survei_model->get_all();

        $this->load->view('admin/Rekap', $data);
    }

    // GRAFIK
    public function grafik()
{
    $data['active'] = 'grafik';
    $data['chart'] = $this->Survei_model->get_chart_data();
    $data['total_survei'] = $this->Survei_model->count_all();

    $data['unique_comments'] = $this->Survei_model->get_unique_comments();
    $data['aspek_sorted'] = $this->Survei_model->get_aspek_sorted();

    $this->load->view('admin/Grafik', $data);
}


}
