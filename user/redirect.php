<?php
// test_redirect.php
$redirectTo = isset($_GET['redirect']) ? $_GET['redirect'] : '../index.php';
// Redirect after 5 seconds
header("Refresh: 5; url=$redirectTo");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Test Redirect Loader</title>
    <style>
        body {
            background: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: sans-serif;
        }

        .loader-text {
            font-size: 24px;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="loader-text">
        Loading... You will be redirected in 5 seconds.
    </div>
</body>

</html>