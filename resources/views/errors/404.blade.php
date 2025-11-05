<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            color: #333;
        }
        .content {
            text-align: center;
        }
        h1 {
            font-size: 120px;
            margin: 0;
            color: #e3342f;
        }
        p {
            font-size: 20px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1>404</h1>
        <p>{{ $exception->getMessage() ?: 'Sorry, the page you are looking for could not be found.' }}</p>
    </div>
</body>
</html>
