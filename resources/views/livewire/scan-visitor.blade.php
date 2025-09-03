<div style="background: url('{{ asset('images/new.png') }}') 
             no-repeat center center fixed;
             background-size: cover; min-height: 100vh; padding: 40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

  <!-- Logo and Foundation Name -->
  <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px; justify-content: center;">
    <img src="{{ asset('images/ll.png') }}" alt="Logo" style="height: 100px;">
  </div>



  <!-- Flex Layout -->
  <div style="display: flex; justify-content: center; gap: 40px;margin-top: 40px; flex-wrap: wrap;">
    

    <!-- Left: QR Validation -->
    <div class="container"
         style="flex: 1; max-width: 500px;
                background-color: rgba(255, 255, 255, 0.5);
                padding: 30px; border-radius: 15px;
                box-shadow: 0 8px 20px rgba(0,0,0,0.3);">
      <h2 style="text-align: center; margin-bottom: 25px; font-weight: bold; color: #2f855a; font-size: 26px;">
          Visitor QR Validation
      </h2>

      <input type="text"
             wire:model.lazy="qrcode"
             //wire:model.debounce.500ms ="qrcode"
             placeholder="Scan or type QR code"
             autofocus
             style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 20px;" required>

      <div style="display: flex; justify-content: space-between; gap: 10px;">
        <button wire:click="checkQrcode"
            style="flex: 1; padding: 12px; font-size: 16px; border-radius: 6px; background-color: #38a169; color: white; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
            ✅ Validate
        </button>
        <button wire:click="clearInput"
            style="flex: 1; padding: 12px; font-size: 16px; border-radius: 6px; background-color: #1a202c; color: white; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
            ❌ Clear
        </button>
      </div>

      @if ($visitor)
          <div style="background: rgba(240, 253, 244, 0.9); border: 1px solid #a3e635; padding: 15px; margin-top: 20px; border-radius: 6px;">
              <p><strong>Name:</strong> {{ $visitor->Full_Name }}</p>
              <p><strong>Email:</strong> {{ $visitor->Email }}</p>
              <p><strong>Phone:</strong> {{ $visitor->Phone_Number }}</p>
              <p><strong>T-shirt Size:</strong> {{ $visitor->shirt_Size }}</p>
              <p style="color: green; font-weight: bold;">✔ Valid Visitor</p>
              <p style="color: green; font-weight: bold; margin-top: 15px;">
            Welcome, {{ $visitor->Full_Name }}! Thank you for checking in.
          </p>
              <audio autoplay>
              <source src="{{ asset('audio/success.mp3') }}" type="audio/mpeg">
          </audio>
          </div>
        @if ($alreadyPresent)
            <p style="color: orange; font-weight: bold;">⚠ Already Checked In</p>
            <audio autoplay>
                <source src="{{ asset('audio/success.mp3') }}" type="audio/mpeg">
            </audio>
       
        @endif


      @elseif ($error)
          <div style="background: rgba(254, 242, 242, 0.9); border: 1px solid #fca5a5; margin-top: 20px; padding: 15px; border-radius: 6px;">
              <p style="color: red; font-weight: bold;">✖ {{ $error }}</p>
              <audio autoplay>
              <source src="{{ asset('audio/wrong.mp3') }}" type="audio/mpeg">
          </audio>
          </div>
      @endif

     
    </div>

    <!-- Right: Stats Panel -->
    <div wire:poll.5s= "refreshStats" style="display: flex; flex-direction: column; gap: 20px; justify-content: center; flex: 0 0 260px;">

      <!-- Total -->
      <!-- Total with Button -->
<div style="display: flex; align-items: center; justify-content: space-between; background: rgba(255,255,255,0.5); border-left: 6px solid #4a5568; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
  <div>
    <div style="font-size: 30px; font-weight: bold; color: #2d3748;">
        {{ $total }}
    </div>
    <div style="font-size: 16px; color: #4a5568;">Total Participants</div>
  </div>
  <button 
    onclick="window.location.href='{{ route('all') }}'" 
    style="padding: 8px 12px; background-color: #4a5568; color: white; font-size: 14px; border: none; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.15);">
    View All
  </button>
</div>


      <!-- Present with Button -->
      <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(236, 255, 244, 0.7); border-left: 6px solid #38a169; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
        <div>
          <div style="font-size: 30px; font-weight: bold; color: #276749;">
              {{ $present }}
          </div>
          <div style="font-size: 16px; color: #276749;">Present</div>
        </div>
         <button 
    onclick="window.location.href='{{ route('report') }}'" 
    style="padding: 8px 12px; background-color: #38a169; color: white; font-size: 14px; border: none; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.15);">
    View List
       </button>


      </div>

      <!-- Absent with Button -->
      <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(255, 241, 241, 0.7); border-left: 6px solid #e53e3e; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
        <div>
          <div style="font-size: 30px; font-weight: bold; color: #c53030;">
              {{ $absent }}
          </div>
          <div style="font-size: 16px; color: #c53030;">Absent</div>
        </div>
        <button onclick="window.location.href='{{ route('absent') }}'"  style="padding: 8px 12px; background-color: #e53e3e; color: white; font-size: 14px; border: none; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.15);">
            Export Sheet
        </button>
      </div>

    </div>
  </div>
</div>
