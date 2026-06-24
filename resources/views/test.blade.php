<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Counter Test</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-5">
        <div class="card p-4">
            <h2>Counter Test</h2>

            <p class="fs-3">
                Count: <span id="counter">0</span>
            </p>

            <button id="incrementBtn" class="btn btn-primary">
                Increment
            </button>
        </div>
    </div>

    <script>
        let count = 0;

        document.getElementById('incrementBtn').addEventListener('click', function () {
            count++;
            document.getElementById('counter').textContent = count;
        });
    </script>
</body>
</html>