<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ActionsPublic;

class PublicController extends Controller
{
    protected $_publicModel;

    public function __construct(){
        $this->_publicModel = new ActionsPublic;
    }

    public function showFAQ(): View {
        $faqs = $this->_publicModel->getAllFAQ();

        return view('FAQ')
                ->with('faqs', $faqs);
    }
}
