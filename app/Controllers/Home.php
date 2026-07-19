<?php

namespace App\Controllers;

use App\Models\FeedbackModel;

class Home extends BaseController
{
    // GET /
    public function index()
    {
        return view('public/feedback_form', ['title' => 'Kirim Feedback']);
    }

    // POST /feedback/kirim
    public function submitFeedback()
    {
        $feedbackModel = new FeedbackModel();

        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
            'pesan' => 'required|min_length[5]',
        ];

        if (! $this->validate($rules)) {
            return view('public/feedback_form', [
                'title'      => 'Kirim Feedback',
                'validation' => $this->validator,
                'old'        => $this->request->getPost(),
            ]);
        }

        $feedbackModel->save([
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'pesan' => $this->request->getPost('pesan'),
        ]);

        session()->setFlashdata('success', 'Terima kasih! Feedback kamu berhasil dikirim.');

        return redirect()->to('/');
    }
}
