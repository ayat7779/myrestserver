<?php
class M_mahasiswa extends CI_Model {

    private $table = 'mahasiswa';

    public function getData($id = null)
    {
        if ($id === null)
        return $this->db->get($this->table)->result_array();
        else
        return $this->db->get_where($this->table, ['id' => $id])->result_array();
    }

    public function insertData($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->affected_rows();
    }
}