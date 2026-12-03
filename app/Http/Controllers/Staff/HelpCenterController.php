<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HelpCenterController extends Controller
{
    public function index(): View
    {
        return view('staff.help-center.index');
    }
}
