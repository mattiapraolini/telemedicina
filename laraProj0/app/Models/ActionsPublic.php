<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Resources\Faq;
use Illuminate\Support\Facades\Log;

class ActionsPublic extends Model
{
    public function getAllFAQ() {
        $FAQs = Faq::all();
        Log::info('faq: \n'. $FAQs);
        return $FAQs;
    }
}
