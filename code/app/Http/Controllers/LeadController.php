<?php

namespace App\Http\Controllers;

class LeadController extends Controller
{
    public function leadslist() {
        return view('leads-static');
    }
}
