<?php

namespace App\Http\Controllers;
use App\Models\Visitors;
use Illuminate\Http\Request;

class ReportController extends Controller
{   public function index()
    {   

        $all_visitor = Visitors::paginate(20);
        return view('visitors',compact('all_visitor'));
    } 
    public function show()
    {   

        $presnt = Visitors::where('status', 'present')->paginate(20);
        return view('report',compact('presnt'));
    }
    public function showabsent()
    {   

        $absent = Visitors::where('status', 'absent')->paginate(20);
        return view('absent',compact('absent'));
    }
}
