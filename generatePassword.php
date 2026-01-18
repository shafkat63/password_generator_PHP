<?php

function generatePassword($length)
{
    $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $lowercase = 'abcdefghijklmnopqrstuvwxyz';
    $numbers   = '0123456789';
    $special   = '!@#$%^&*()-_=+[]{}<>?';

    $password = $uppercase[random_int(0, strlen($uppercase) - 1)];

    $allChars = $uppercase . $lowercase . $numbers . $special;

    for ($i = 1; $i < $length; $i++) {
        $password .= $allChars[random_int(0, strlen($allChars) - 1)];
    }

    return str_shuffle($password);
}

$passwords = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $length = max(8, (int)$_POST['length']);

    for ($i = 0; $i < 5; $i++) {
        $passwords[] = generatePassword($length);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Password Generator</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f4f6f8;
        }

        .card {
            background: #fff;
            padding: 30px 35px;
            width: 360px;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        }

        .card h2 {
            margin: 0 0 20px;
            text-align: center;
            font-weight: 600;
            color: #333;
        }

        .input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input[type="number"] {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            padding: 10px 18px;
            background: #4f46e5;
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        button:hover {
            background: #4338ca;
        }

        .passwords {
            margin-top: 15px;
        }

        .password {
            background: #f1f5f9;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 8px;
            font-family: monospace;
            font-size: 14px;
            text-align: center;
            word-break: break-all;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>Password Generator</h2>

        <form method="post">
            <div class="input-group">
                <input type="number" name="length" min="8" placeholder="Length (min 8)" required>
                <button type="submit">Generate</button>
            </div>
        </form>

        <?php if (!empty($passwords)): ?>
            <div class="passwords">
                <?php foreach ($passwords as $pwd): ?>
                    <div class="password"><?= htmlspecialchars($pwd) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>