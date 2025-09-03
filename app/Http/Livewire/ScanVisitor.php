<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Visitors;
class ScanVisitor extends Component
{   

    public $qrcode = '';
    public $visitor = null;
    public $error = null;
    public $total = 0;
    public $present = 0;
    public $absent = 0;
    public $view;
    public $alreadyPresent = false;

public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $this->total = Visitors::count();
       $this->present = Visitors::where('status', 'present')->count();
       $this->absent = Visitors::where('status', 'absent')->count();
    }

    public function checkQrcode()
    {
        if (empty($this->qrcode)) {
            $this->visitor = null;
            $this->error = null;
            return;
        }

        $this->visitor = Visitors::where('UniqueCode', $this->qrcode)->first();
        if ($this->visitor) {
            $this->error = null;
            
            // ✅ Mark as present if not already
            if ($this->visitor->status !== 'present') {
                $this->visitor->status = 'present';
               
                $this->visitor->Timestamp = now();
                $this->visitor->save();
                 $this->alreadyPresent = false;
                
            }
           else {
    // Already checked in before
    $this->alreadyPresent = true;
}

            // ✅ Refresh counts
            $this->loadStats();

             $this->qrcode = '';
        }
         else {
            $this->visitor = null;
            $this->error = 'Invalid QR Code';
        }
    }
public function clearInput()
{
    $this->qrcode = '';
    $this->visitor = null;
    $this->error = null;
    $this->status = null;
}
public function refreshStats()
    {
        $this->loadStats();
    }
    //public function updatedQrcode()
    //{
     //   $this->checkQrcode();
    //}

    public function render()
    {
        return view('livewire.scan-visitor');
    }
}
