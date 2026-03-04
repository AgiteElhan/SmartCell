<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class model_user extends CI_Model {

    public function register($data)
    {
        return $this->db->insert('operator', $data);
    }

    public function getByUsername($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('operator')
            ->row();
    }

    public function update_password($username, $password)
    {
        $this->db->where('username', $username);
        $user = $this->db->get('operator')->row();

        if($user) {
            $this->db->where('username', $username);
            return $this->db->update('operator', ['password' => $password]);
        } else {
            return false;
        }
    }
}
