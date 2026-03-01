<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Test Project</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Используем официальный Pusher JS клиент (Reverb полностью совместим) -->
    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.15.3/echo.iife.min.js"></script>
    <style>
        /* Dark theme styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
            background-color: #121212;
            color: #e0e0e0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        }
        h1, h2 {
            color: #ffffff;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #ffffff;
        }
        input[type="file"], input[type="text"], button {
            width: 100%;
            padding: 12px;
            border: 1px solid #333;
            border-radius: 4px;
            background-color: #2d2d2d;
            color: #e0e0e0;
            box-sizing: border-box;
        }
        button {
            background-color: #555555;
            color: #ffffff;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #777777;
        }
        #status {
            margin-top: 20px;
            padding: 15px;
            border-radius: 4px;
            background-color: #2d2d2d;
        }
        .success {
            background-color: #4caf50;
            color: white;
            padding: 10px;
            border-radius: 4px;
        }
        .info {
            background-color: #2196f3;
            color: white;
            padding: 10px;
            border-radius: 4px;
        }
        .error {
            background-color: #f44336;
            color: white;
            padding: 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Laravel Test Project</h1>

        <h2>File Upload</h2>
        <form id="uploadForm" enctype="multipart/form-data">
            <div class="form-group">
                <label for="file">Select File:</label>
                <input type="file" id="file" name="file" required>
            </div>
            <button type="submit">Upload File</button>
        </form>

        <h2>Queue Processing</h2>
        <button id="processJobBtn">Process Job in Queue</button>

        <div id="status"></div>
    </div>
    <script type="module" src="{{ asset('js/app.js') }}"></script>
</body>
</html>
