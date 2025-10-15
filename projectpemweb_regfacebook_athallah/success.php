<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;    
            justify-content: center; 
            min-height: 100vh;     
            background-color: #f0f2f5;
            font-family: Helvetica, Arial, sans-serif; 
            margin: 0;
            padding: 20px; 
        }


        .logo-container {
            margin-bottom: 20px; 
        }

        .logo {
            color: #1877f2;
            font-size: 58px;
            font-weight: bold;
            font-family: Helvetica, Arial, sans-serif;
            letter-spacing: -2px;
            margin: 0;
            padding: 0;
        }

        .success-card {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1), 0 8px 16px rgba(0, 0, 0, .1);
            text-align: center;
            width: 432px; 
            max-width: 90%; 
        }

        .success-card h2 {
            color: #00a400;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .success-card p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .success-card a {
            color: #1877f2;
            text-decoration: none;
            font-size: 17px; 
        }
        .success-card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="logo-container">
        <h1 class="logo">facebook</h1>
    </div>
    <div class="success-card">
        <h2>Registration Successful!</h2>
        <p>Your account has been created.</p>
        <a href="index.php">Go back to registration page</a>
    </div>
</body>
</html>