<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Controller</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @vite(['resources/css/app.css'])

    <style>
        body {
            background: url('/images/CebecoDos.png') no-repeat center center fixed;
            background-size: cover;
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="flex items-center justify-center h-screen relative text-white">

    <div class="overlay"></div> 

    <!-- Logo -->
    <div class="absolute top-8 flex justify-center w-full">
        <img src="/images/CebecoLogo.png" alt="Cebeco Logo" class="h-52">
    </div>

    <!-- Queue Controller Box -->
    <div class="relative bg-gray-800 shadow-lg rounded-lg p-12 text-center w-[90%] max-w-5xl border-4 border-yellow-400">
        <h1 class="text-4xl font-bold uppercase tracking-wide text-yellow-400 mb-8">Queue Controller</h1>

        <div class="flex flex-col gap-6">
            <!--Previous-->
            <button onclick="updateQueue('previous')" class="w-full bg-red-900 text-white text-xl font-semibold py-4 rounded-lg shadow hover:bg-red-800 transition">
                ⬅ Previous
            </button>

            <!--Next-->
            <button onclick="updateQueue('next')" class="w-full bg-blue-800 text-white text-xl font-semibold py-4 rounded-lg shadow hover:bg-blue-900 transition">
                ➡ Next
            </button>

            <!-- Jump, can be used as a RESET -->
            <div class="flex flex-col items-center gap-4">
                <input type="number" id="jumpTo" class="w-1/2 p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none text-gray-900 text-lg" placeholder="Enter queue number">
                
                <!--Previous and Current Queue Numbers-->
                <p class="text-xl font-semibold text-gray-300">Previous Number: <span id="previousQueue">0</span></p>
                <p class="text-2xl font-semibold text-yellow-400">Current Number in Queue: <span id="currentQueue">0</span></p>

                <!-- Jump Button with confirmation just incase-->
                <button onclick="confirmJump()" class="bg-green-600 text-white px-6 py-4 rounded-lg shadow hover:bg-green-700 transition">
                    Jump
                </button>
            </div>
        </div>
    </div>

    <script>
        let previousQueue = 0;

        function confirmJump() {
            let jumpNumber = $('#jumpTo').val();
            if (!jumpNumber || jumpNumber < 1) {
                alert("Please enter a valid queue number.");
                return;
            }

            let confirmJump = confirm("Are you sure you want to jump to queue number " + jumpNumber + "?");
            if (confirmJump) {
                updateQueue('jump');
            }
        }

        function updateQueue(action) {
            let number = action === 'jump' ? $('#jumpTo').val() : null;
            
            $.post('/update-queue', { action, number, _token: '{{ csrf_token() }}' }, function(response) {
                console.log('Queue updated:', response.queue_number);

                // Update previous number before changing current queue
                $('#previousQueue').text($('#currentQueue').text());
                
                // Update the displayed queue number
                $('#currentQueue').text(response.queue_number);
            });
        }
    </script>

</body>
</html>
