<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['judul', 'isi', 'status'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $validationRules = [
        'judul'  => 'required|min_length[5]|max_length[255]',
        'isi'    => 'required|min_length[10]',
        'status' => 'required|in_list[draft,publish]',
    ];

    protected $validationMessages = [
        'judul' => [
            'required'   => 'Judul artikel wajib diisi.',
            'min_length' => 'Judul minimal 5 karakter.',
            'max_length' => 'Judul maksimal 255 karakter.',
        ],
        'isi' => [
            'required'   => 'Isi artikel wajib diisi.',
            'min_length' => 'Isi artikel minimal 10 karakter.',
        ],
        'status' => [
            'required' => 'Status artikel wajib dipilih.',
            'in_list'  => 'Status hanya boleh draft atau publish.',
        ],
    ];

    protected $skipValidation = false;
}
