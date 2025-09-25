<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restro POS System</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
    
    <!-- Styles -->
    <style>
        html, body {
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
            background: url('https://png.pngtree.com/background/20210709/original/pngtree-blue-literary-fresh-food-picture-image_926044.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #636b6f;
        }
        
        .card {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .title {
            font-size: 42px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .links {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .link {
            display: block;
            background-color: #2980b9;
            color: #ffffff;
            padding: 15px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.2s;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .link:hover {
            background-color: #1c5980;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="title">Restaurant POS</div>
        <div class="links">
            <a href="Restro/admin/" class="link">Admin Log In</a>
            <!-- <a href="Restro/cashier/" class="link">Cashier Log In</a> -->
            <a href="Restro/customer" class="link">Customer Log In</a>
        </div>
    </div>
</body>
</html>
