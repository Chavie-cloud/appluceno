<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>CDG Student File Data Management System</title>
    <style>
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            text-decoration: none;
        }
        
        .header-wrapper {
            position: relative;
            margin: 0 auto 20px;
            max-width: 1500px;
            text-align: center;
        }
        
        .header {
            background: linear-gradient(135deg, #2D504C 0%, #3a6b5f 100%);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 15px 30px;
            min-height: 80px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-logo {
            max-height: 55px;
            max-width: 130px;
            border-radius: 35px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            transition: transform 0.3s ease;
        }
        
        .header-logo:hover {
            transform: scale(1.05);
        }
        
        .school-name {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            text-decoration: none;
        }
        
        .header-center h2 {
            margin: 0;
            font-size: 26px;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            text-decoration: none;
            letter-spacing: 0.5px;
        }
        
        /* Welcome section styling */
        .welcome-section {
            text-align: center;
            padding: 90px 50px;
            background: linear-gradient(135deg, rgba(45, 80, 76, 0.15) 0%, rgba(78, 138, 127, 0.1) 100%);
            margin: 40px auto;
            border-radius: 25px;
            max-width: 1300px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            position: relative;
            overflow: hidden;
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(78, 138, 127, 0.1), transparent);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .welcome-section h1 {
            font-size: 56px;
            margin-bottom: 25px;
            color: #4e8a7f;
            font-weight: 900;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
            letter-spacing: 1.5px;
            text-decoration: none;
            position: relative;
            z-index: 2;
            animation: fadeInUp 1.5s ease-out;
        }
        
        .welcome-section p {
            font-size: 24px;
            color: #e8e8e8;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
            font-weight: 400;
            text-decoration: none;
            position: relative;
            z-index: 2;
            animation: fadeInUp 1.5s ease-out 0.3s both;
        }
        
        /* Menu container styling */
        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 35px;
            padding: 50px 30px;
            max-width: 1500px;
            margin: 0 auto;
            position: relative;
        }
        
        .menu-item {
            border: 3px solid rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.06) 100%);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(15px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
            cursor: pointer;
            text-decoration: none;
        }
        
        .menu-item:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
            border-color: rgba(78, 138, 127, 0.4);
        }
        
        .menu-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(78, 138, 127, 0.3), transparent);
            transition: left 0.6s;
        }
        
        .menu-item:hover::after {
            left: 100%;
        }
        
        .menu-link {
            display: block;
            padding: 35px 30px;
            text-decoration: none !important;
            color: inherit;
            position: relative;
            z-index: 3;
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .menu-link:hover {
            text-decoration: none !important;
        }
        
        .menu-link h3 {
            margin: 0 0 18px 0;
            font-size: 34px;
            color: #4e8a7f;
            font-weight: 800;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
            letter-spacing: 0.5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .menu-link:hover h3 {
            color: #6bb39e;
            transform: scale(1.08);
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
        }
        
        .menu-link p {
            margin: 0;
            font-size: 19px;
            color: #d5d5d5;
            line-height: 1.7;
            font-weight: 400;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .menu-link:hover p {
            color: #f5f5f5;
            font-weight: 500;
            transform: translateY(-2px);
        }

        .developers-section {
            max-width: 1500px;
            margin: 20px auto 50px;
            padding: 0 30px;
        }

        .developers-title {
            margin: 0 0 20px 0;
            text-align: center;
            font-size: 32px;
            color: #4e8a7f;
            letter-spacing: 0.5px;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
        }

        .developers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .developer-card {
            border: 2px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.05) 100%);
            padding: 22px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(10px);
        }

        .developer-card h4 {
            margin: 0 0 8px 0;
            color: #ffffff;
            font-size: 20px;
        }

        .developer-card p {
            margin: 4px 0;
            color: #d6d6d6;
            font-size: 15px;
            line-height: 1.5;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive design */
        @media (max-width: 1024px) {
            .menu-container {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 25px;
                padding: 40px 20px;
            }
            
            .welcome-section {
                padding: 70px 30px;
                margin: 30px 20px;
            }
            
            .welcome-section h1 {
                font-size: 48px;
            }
            
            .welcome-section p {
                font-size: 22px;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                padding: 20px;
                gap: 15px;
            }
            
            .header-center h2 {
                font-size: 22px;
            }
            
            .school-name {
                font-size: 20px;
            }
            
            .welcome-section {
                padding: 50px 20px;
                margin: 20px 15px;
            }
            
            .welcome-section h1 {
                font-size: 38px;
                letter-spacing: 1px;
            }
            
            .welcome-section p {
                font-size: 19px;
            }
            
            .menu-container {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 30px 15px;
            }
            
            .menu-item {
                max-width: 100%;
            }
            
            .menu-link {
                padding: 25px 20px;
            }
            
            .menu-link h3 {
                font-size: 28px;
            }
            
            .menu-link p {
                font-size: 17px;
            }

            .developers-section {
                padding: 0 15px;
            }

            .developers-title {
                font-size: 26px;
            }
        }
        
        @media (max-width: 480px) {
            .welcome-section h1 {
                font-size: 32px;
            }
            
            .welcome-section p {
                font-size: 17px;
            }
            
            .menu-link h3 {
                font-size: 24px;
            }
            
            .menu-link p {
                font-size: 15px;
            }
            
            .header-center h2 {
                font-size: 18px;
            }
            
            .school-name {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

<div class="header-wrapper">
    <div class="header">
        <div class="header-left">
            <img class="header-logo" src="../chavie1/download (26).jpg" alt="Logo" >
            <span class="school-name">Colegio de Getafe</span>
        </div>
        <div class="header-center">
            <h2>Students File Data System</h2>
        </div>
    </div>
</div>

<div class="welcome-section">
    <h1>Welcome CDGNIAN Students</h1>
    <p>Manage CDGNIAN students records efficiently with our system.</p>
</div>

<div class="menu-container">
    <div class="menu-item">
        <a href="studentFile.php" class="menu-link">
            <h3>Register Students</h3>
            <p>Add new student information to the system.</p>
        </a>
    </div>
    <div class="menu-item">
        <a href="about.php" class="menu-link">
            <h3>About</h3>
            <p>Learn more about Colegio de Getafe and our system.</p>
        </a>
    </div>
    <div class="menu-item">
        <a href="term.php" class="menu-link">
            <h3>Term</h3>
            <p>View academic terms and schedules.</p>
        </a>
    </div>
</div>

<div class="developers-section">
    <h3 class="developers-title">Developers Information</h3>
    <div class="developers-grid">
        <div class="developer-card">
            <h4>Chavie Socajel</h4>
            <p><strong>Role:</strong> Lead Developer</p>
            <p><strong>Email:</strong> chaviesocajel@gmail.com</p>
            <p><strong>Contact:</strong> +63 9077767377</p>
        </div>
        <div class="developer-card">
            <h4>Dell Brian Tacatani</h4>
            <p><strong>Role:</strong> code tester</p>
            <p><strong>Email:</strong> dellbriantacatani@gmail.com</p>
            <p><strong>Contact:</strong> +63 900 000 0002</p>
        </div>
        <div class="developer-card">
            <h4>REMARK SUELLO</h4>
            <p><strong>Role:</strong> code writer</p>
            <p><strong>Email:</strong> remarksuello@gmail.com</p>
            <p><strong>Contact:</strong> +63 900 000 0003</p>
        </div>
    </div>
</div>

</body>
</html>
