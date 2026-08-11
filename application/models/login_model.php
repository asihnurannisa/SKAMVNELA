<?php
class Login_model extends CI_Model {

    public function check_login($username, $password)
    {
        return $this->db->where('username', $username)
                        ->where('password', $password) // simple login
                        ->get('tb_admin')
                        ->row();
    }
}
