<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Survei_model extends CI_Model {

    public function insert_survei($data)
    {
        return $this->db->insert('tb_survei', $data);
    }

    // Semua survei
    public function get_all()
    {
        return $this->db
            ->select('s.*, a.nama_aspek')
            ->from('tb_survei s')
            ->join('tb_aspek a', 'a.id_aspek = s.id_aspek', 'left')
            ->order_by('s.tanggal', 'DESC')
            ->get()
            ->result();
    }

    public function count_all()
    {
        return $this->db->count_all('tb_survei');
    }

    // Data untuk grafik
    public function get_chart_data()
    {
        return $this->db
            ->select('a.nama_aspek, ROUND(AVG(s.rating),1) AS rata')
            ->from('tb_survei s')
            ->join('tb_aspek a','a.id_aspek=s.id_aspek')
            ->group_by('s.id_aspek')
            ->get()
            ->result();
    }

    // KOMENTAR TERBANYAK
    public function get_unique_comments()
    {
        return $this->db->select('komentar, COUNT(*) as jumlah')
                        ->from('tb_survei')  // ✔ diperbaiki
                        ->where('komentar !=', '')
                        ->group_by('komentar')
                        ->order_by('jumlah', 'DESC')
                        ->get()
                        ->result();
    }

    // PERINGKAT ASPEK (TOP – BOTTOM)
    public function get_aspek_sorted()
    {
        return $this->db->select('a.nama_aspek, AVG(s.rating) as rata')
                        ->from('tb_survei s')       // ✔ tabel benar
                        ->join('tb_aspek a', 'a.id_aspek = s.id_aspek') // ✔ join benar
                        ->group_by('s.id_aspek')
                        ->order_by('rata', 'DESC')
                        ->get()
                        ->result();
    }

}
