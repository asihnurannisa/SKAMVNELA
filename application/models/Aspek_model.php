<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aspek_model extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('nama_aspek','ASC')->get('tb_aspek')->result();
    }
}
