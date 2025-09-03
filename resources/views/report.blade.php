<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Present Visitors</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">

    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-300">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold flex items-center gap-3 text-gray-900">
                <span>📋</span> Present Participaints List
            </h1>
            <a href="{{ route('scan') }}"
               class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
            Back To Dashboard
            </a>
        </div>
        
   <!-- Search Input and Button -->
<div class="mb-6 flex items-center gap-3">
    <input type="text" wire:model.debounce.300ms="search"
           placeholder="Search by name, phone, or email"
           class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />

    <button class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 cursor-pointer">
         Search
    </button>
</div>
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-400 border-collapse rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700">SL No</th>
                        <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700">Full Name</th>
                        <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700">Phone Number</th>
                        <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                        <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700"> T-shirt Size</th>
                         <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700">Pay Method</th>
                         <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700">Transaction Id</th>
                         <th class="border border-gray-400 px-6 py-3 text-left text-sm font-semibold text-gray-700">Entry Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($presnt as  $visitor)
                        <tr class="hover:bg-green-50 transition">
                            <td class="border border-gray-400 px-6 py-4 text-sm text-gray-800 font-medium">{{ $loop->iteration }}</td>
                            <td class="border border-gray-400 px-6 py-4 text-sm text-gray-700">{{ $visitor->Full_Name }}</td>
                            <td class="border border-gray-400 px-6 py-4 text-sm text-gray-700">{{ $visitor->Phone_Number }}</td>
                            <td class="border border-gray-400 px-6 py-4 text-sm text-gray-700">{{ $visitor->Email }}</td>
                             <td class="border border-gray-400 px-6 py-4 text-sm text-gray-700">{{ $visitor->shirt_Size }}</td>
                            <td class="border border-gray-400 px-6 py-4 text-sm text-gray-700">{{ $visitor->pay_method }}</td>
                            <td class="border border-gray-400 px-6 py-4 text-sm text-gray-700">{{ $visitor->Trans_id }}</td>
                            <td class="border border-gray-400 px-6 py-4 text-sm text-gray-700">{{ $visitor->Timestamp }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border border-gray-400 px-6 py-6 text-center text-gray-500 italic">
                                No Present Visitors Found
                            </td>
                        </tr>
                    @endforelse
                    
                    
                <!-- Pagination -->

            </table>
            <div class="mt-6">  {{ $presnt->links() }}</div>
                    
                </tbody>
                
        </div>

    </div>

</body>
</html>
