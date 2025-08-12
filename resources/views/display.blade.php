<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Display</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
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
</head>
<body class="flex flex-col items-center justify-center h-screen relative text-white">

    <div class="overlay"></div> 

   
     <div class="absolute top-8 flex justify-center w-full">
    <img src="/images/CebecoLogo.png" alt="Cebeco Logo" class="h-52">
</div>


    <div class="relative bg-gray-800 shadow-lg rounded-lg p-12 text-center w-[90%] max-w-5xl border-4 border-yellow-400 mt-20">
        <h1 class="text-7xl font-bold uppercase tracking-wide text-yellow-400 mb-8">Current Queue Number</h1>
        <div class="bg-blue-800 text-white text-9xl font-extrabold px-20 py-12 rounded-lg shadow-md">
            <span id="queueNumber">1</span>
        </div>
    </div>

    <script>
        function fetchQueueNumber() {
            $.get('/get-queue', function(response) {
                $('#queueNumber').text(response.queue_number);
            });
        }
        setInterval(fetchQueueNumber, 1000); // Refresh every second
    </script>

</body>
</html>
