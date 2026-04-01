<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class Mahasiswa extends RestController
{

    function __construct()
    {
        // Construct the parent class
        parent::__construct();
        $this->load->model('M_mahasiswa', 'mahasiswa');
    }

    public function index_get()
    {
        $id =$this->get('id');

        $data_mahasiswa = $this->mahasiswa->getData($id);

        if ($data_mahasiswa) {
            $this->response([
                'status' => true,
                'message' => 'Berhasil mendapatkan data mahasiswa',
                'result' => $data_mahasiswa
            ], self::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Data mahasiswa tidak ditemukan',
            ], self::HTTP_NOT_FOUND);
        }
    }

    public function index_post()
    {
        $data_mahasiswa = [
            'nama' => $this->post('nama'),
            'nrp' => $this->post('nrp'),
            'email' => $this->post('email'),
            'jurusan' => $this->post('jurusan')
        ];

        $saved = $this->mahasiswa->insertData($data_mahasiswa);
        if ($saved > 0) {
            $this->response([
                'status' => true,
                'message' => 'Berhasil menambahkan data mahasiswa'
            ], self::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal menambahkan data mahasiswa'
            ], self::HTTP_BAD_REQUEST);
        }
    }
}
