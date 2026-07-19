<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\FeedbackModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $articleModel  = new ArticleModel();
        $feedbackModel = new FeedbackModel();

        $data = [
            'title'          => 'Dashboard',
            'total_artikel'  => $articleModel->countAll(),
            'total_feedback' => $feedbackModel->countAll(),
            'artikel_draft'  => $articleModel->where('status', 'draft')->countAllResults(),
            'artikel_publish'=> $articleModel->where('status', 'publish')->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }
}
