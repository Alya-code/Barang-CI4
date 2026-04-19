<?php

namespace App\Models;
use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_brg', 'nama_brg', 'stok'];

    protected $validationRules = [
        'kode_brg' => 'required',
        'nama_brg' => 'required',
        'stok' => 'required'
    ];

    protected $validationMessages = [
        'kode_brg' => ['required' => 'Kode wajib diisi'],
        'nama_brg' => ['required' => 'Nama wajib diisi'],
        'stok' => ['required' => 'Jumlah Stock wajib diisi']
    ];
}
