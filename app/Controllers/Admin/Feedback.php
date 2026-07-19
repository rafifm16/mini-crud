<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FeedbackModel;

class Feedback extends BaseController
{
    protected $feedbackModel;

    public function __construct()
    {
        $this->feedbackModel = new FeedbackModel();
    }

    // GET /admin/feedback
    public function index()
    {
        $data = [
            'title'     => 'Feedback Pengguna',
            'feedbacks' => $this->feedbackModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/feedback/index', $data);
    }

    // POST /admin/feedback/hapus/{id}
    public function delete($id = null)
    {
        $feedback = $this->feedbackModel->find($id);

        if (! $feedback) {
            session()->setFlashdata('error', 'Feedback tidak ditemukan.');
            return redirect()->to('/admin/feedback');
        }

        $this->feedbackModel->delete($id);
        session()->setFlashdata('success', 'Feedback berhasil dihapus!');

        return redirect()->to('/admin/feedback');
    }
}
