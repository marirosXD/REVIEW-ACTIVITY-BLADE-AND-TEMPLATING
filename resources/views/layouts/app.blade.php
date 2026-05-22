<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fef5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #555;
            text-decoration: none;
            padding: 8px 16px;
            margin: 0 5px;
            border-radius: 8px;
        }
        .nav-links a:hover {
            background: #ff6b6b;
            color: white;
        }
        .logo {
            font-size: 20px;
            font-weight: bold;
            color: #ff6b6b;
        }
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            .nav-links {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <div class="logo">🌸 Student Portal</div>
            <div class="nav-links">
                <a href="/student">Home</a>
                <a href="#">Profile</a>
                <a href="#">Subjects</a>
                <a href="#">Grades</a>
            </div>
        </div>
        
        @yield('content')
        
        <div style="text-align: center; margin-top: 30px; padding: 20px; color: #888;">
            <p>{{ $school }} © {{ date('Y') }}</p>
        </div>
    </div>
</body>
</html>