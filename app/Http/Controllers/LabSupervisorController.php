<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LabRequest;
use App\Models\LabResult;

class LabSupervisorController extends Controller
{
    public function index(){
        $labRequests = LabRequest::where('status', 'pending')->with('patient', 'doctor', 'appointment')->orderBy('id', 'desc')->get();
        return view('lab.dashboard', compact('labRequests'));
    }
}
