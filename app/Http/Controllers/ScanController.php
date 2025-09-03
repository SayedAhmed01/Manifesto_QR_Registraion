<?php

namespace App\Http\Controllers;
use App\Http\Livewire\ScanVisitor;
use App\Models\Visitors;
use Illuminate\Http\Request;

class ScanController extends Controller
{
   public function index()
   {
    $total = Visitors::Count();
    return view('scan' ,compact('total'));
   }
}
