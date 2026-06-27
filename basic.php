<?php
$pageTitle = "Basic PHP Sample";
$message = "Welcome to your sample PHP page!";
$today = date("l, F j, Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 40px;
            color: #222;
        }

        .card {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #2563eb;
        }

        ul {
            line-height: 1.8;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1><?php echo $pageTitle; ?></h1>
        <p><?php echo $message; ?></p>
        <p>Today is <strong><?php echo $today; ?></strong>.</p>

        <h2>Sample List</h2>
        <ul>
            <li>Learn PHP basics</li>
            <li>Create dynamic pages</li>
            <li>Practice with Git</li>
        </ul>
    </main>
</body>
</html>
