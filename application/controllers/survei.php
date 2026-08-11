<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Survei extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['form_validation','session']);
        $this->load->helper(['url','form']);

        $this->load->model('Aspek_model');
        $this->load->model('Survei_model');
    }

    // TAMPILAN FORM SURVEI
    public function index()
    {
        $data['aspek'] = $this->Aspek_model->get_all(); // hanya aspek saja

        $this->load->view('survei_form', $data);
    }

    // SUBMIT SURVEI (AJAX)
    public function submit()
    {
        header('Content-Type: application/json'); // WAJIB untuk AJAX

        $rating   = $this->input->post('rating');
        $komentar = $this->input->post('komentar');

        if (!$rating) {
            echo json_encode([
                'status'  => false,
                'message' => 'Rating tidak boleh kosong!'
            ]);
            return;
        }

        // Simpan rating + komentar per aspek
        foreach ($rating as $id_aspek => $nilai) {

            $data = [
                'id_aspek' => $id_aspek,
                'rating'   => $nilai,
                'komentar' => $komentar,
                'tanggal'  => date('Y-m-d H:i:s')
            ];

            $this->db->insert('tb_survei', $data);
        }

        echo json_encode([
            'status'  => true,
            'message' => 'Survei berhasil dikirim!'
        ]);
    }
}
