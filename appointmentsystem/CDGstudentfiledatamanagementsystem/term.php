<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Term - CDG Student Records and Enrollment System</title>
    <style>
        /* Enhanced Term Page Styling */
        
        body {
            background: linear-gradient(135deg, #1e1e1e 0%, #2a2a2a 50%, #1e1e1e 100%);
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            text-decoration: none;
        }
        
        /* Header Enhancements */
        .header-wrapper {
            position: relative;
            margin: 0 auto 30px;
            max-width: 1500px;
        }
        
        .header {
            background: linear-gradient(135deg, #2D504C 0%, #3a6b5f 100%);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 20px 30px;
            min-height: 90px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4);
            border-bottom: 3px solid rgba(78, 138, 127, 0.3);
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-logo {
            max-height: 60px;
            max-width: 135px;
            border-radius: 35px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .header-logo:hover {
            transform: scale(1.05) rotate(-2deg);
            border-color: rgba(78, 138, 127, 0.5);
            box-shadow: 0 6px 20px rgba(78, 138, 127, 0.3);
        }
        
        .school-name {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
            letter-spacing: 0.5px;
            text-decoration: none;
        }
        
        .header-center h2 {
            margin: 0;
            font-size: 28px;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
            font-weight: 700;
            letter-spacing: 0.5px;
            text-decoration: none;
        }
        
        .btn-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            background: linear-gradient(135deg, #4e8a7f 0%, #3a6b5f 100%);
            color: white;
            text-decoration: none !important;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(78, 138, 127, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-view::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-view:hover::before {
            left: 100%;
        }
        
        .btn-view:hover {
            background: linear-gradient(135deg, #5a9a8a 0%, #4a7b6a 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(78, 138, 127, 0.4);
            text-decoration: none !important;
            color: white;
        }
        
        /* Main Content Styling */
        .main-container {
            display: flex;
            flex-wrap: wrap;
            padding: 40px 20px;
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
            min-height: calc(100vh - 200px);
        }
        
        .section {
            flex: 1 1 100%;
            border: 3px solid rgba(255, 255, 255, 0.1);
            padding: 50px;
            background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.05) 100%);
            border-radius: 20px;
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            animation: slideInUp 1s ease-out;
        }
        
        .section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4e8a7f, #6bb39e, #4e8a7f);
            animation: gradientShift 3s ease-in-out infinite;
        }
        
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .section h3 {
            margin: 0 0 30px 0;
            font-size: 36px;
            font-weight: 800;
            color: #4e8a7f;
            text-align: center;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
            letter-spacing: 1px;
            position: relative;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(78, 138, 127, 0.3);
        }
        
        .section h3::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #4e8a7f, #6bb39e);
            border-radius: 2px;
        }
        
        .section p {
            font-size: 18px;
            line-height: 1.8;
            color: #e0e0e0;
            margin-bottom: 25px;
            text-align: center;
            text-decoration: none;
            position: relative;
            z-index: 2;
        }
        
        .section h4 {
            font-size: 26px;
            font-weight: 700;
            color: #6bb39e;
            margin: 40px 0 20px 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
            position: relative;
            padding-left: 25px;
        }
        
        .section h4::before {
            content: '📅';
            position: absolute;
            left: 0;
            font-size: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        /* Current Term Card */
        .current-term-card {
            background: linear-gradient(135deg, rgba(78, 138, 127, 0.15) 0%, rgba(78, 138, 127, 0.08) 100%);
            border: 2px solid rgba(78, 138, 127, 0.3);
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }
        
        .current-term-card::before {
            content: '🎓';
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 40px;
            opacity: 0.3;
        }
        
        .current-term-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(78, 138, 127, 0.2);
            border-color: rgba(78, 138, 127, 0.5);
        }
        
        .current-term-card strong {
            font-size: 22px;
            color: #4e8a7f;
            display: block;
            margin-bottom: 15px;
            font-weight: 800;
        }
        
        .current-term-card p {
            margin: 8px 0;
            font-size: 16px;
            color: #d0d0d0;
        }
        
        /* Upcoming Terms List */
        .terms-list {
            margin-top: 40px;
        }
        
        .terms-list ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .terms-list li {
            background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .terms-list li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, #4e8a7f, #6bb39e);
            transition: width 0.3s ease;
        }
        
        .terms-list li:hover {
            transform: translateX(10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            border-color: rgba(78, 138, 127, 0.2);
        }
        
        .terms-list li:hover::before {
            width: 6px;
        }
        
        .terms-list strong {
            color: #4e8a7f;
            font-size: 18px;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
        }
        
        .terms-list li {
            color: #e0e0e0;
            font-size: 16px;
            line-height: 1.6;
        }
        
        /* Animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Floating Elements */
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }
        
        .floating-elements::before,
        .floating-elements::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(78, 138, 127, 0.08) 0%, transparent 70%);
            animation: float 25s infinite linear;
        }
        
        .floating-elements::before {
            width: 180px;
            height: 180px;
            top: 15%;
            left: 5%;
            animation-delay: 0s;
        }
        
        .floating-elements::after {
            width: 120px;
            height: 120px;
            top: 70%;
            right: 8%;
            animation-delay: 12s;
        }
        
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-40px) rotate(120deg); }
            66% { transform: translateY(25px) rotate(240deg); }
            100% { transform: translateY(0px) rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-container {
                padding: 30px 15px;
                gap: 30px;
            }
            
            .section {
                padding: 40px;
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
                font-size: 24px;
            }
            
            .school-name {
                font-size: 22px;
            }
            
            .main-container {
                padding: 20px 10px;
                gap: 20px;
            }
            
            .section {
                padding: 30px 20px;
                border-radius: 15px;
            }
            
            .section h3 {
                font-size: 28px;
                margin-bottom: 25px;
            }
            
            .section p {
                font-size: 16px;
                text-align: left;
            }
            
            .section h4 {
                font-size: 22px;
                margin: 30px 0 15px 0;
                padding-left: 20px;
            }
            
            .current-term-card {
                padding: 20px;
            }
            
            .current-term-card strong {
                font-size: 18px;
            }
            
            .terms-list li {
                padding: 15px;
            }
            
            .terms-list strong {
                font-size: 16px;
            }
        }
        
        @media (max-width: 480px) {
            .header-center h2 {
                font-size: 20px;
            }
            
            .school-name {
                font-size: 18px;
            }
            
            .section h3 {
                font-size: 24px;
            }
            
            .section p {
                font-size: 15px;
            }
            
            .section h4 {
                font-size: 18px;
            }
            
            .current-term-card strong {
                font-size: 16px;
            }
            
            .btn-view {
                padding: 10px 16px;
                font-size: 13px;
            }
        }
        
        /* Print Styles */
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            
            .section {
                background: white !important;
                border: 1px solid #ccc !important;
                box-shadow: none !important;
            }
            
            .btn-view {
                display: none !important;
            }
            
            .floating-elements {
                display: none !important;
            }
            
            .current-term-card,
            .terms-list li {
                border: 1px solid #ddd !important;
                background: #f9f9f9 !important;
            }
        }
    </style>
</head>
<body>

<div class="floating-elements"></div>

<div class="header-wrapper">
    <div class="header">
        <div class="header-left">
            <img class="header-logo" src="../chavie1/download (26).jpg" alt="Logo" >
            <span class="school-name">Colegio de Getafe</span>
        </div>
        <div class="header-center">
            <h2>Academic Terms</h2>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="index.php" class="btn-view">Home</a>
            <a href="studentFile.php" class="btn-view">Register Students</a>
        </div>
    </div>
</div>

<div class="main-container">
    <div class="section">
        <h3>Academic Calendar</h3>
        <p>Information about academic terms, schedules, and important dates.</p>
        
        <h4>Current Term</h4>
        <div class="current-term-card">
            <strong>First Semester 2023-2024</strong>
            <p>Start Date: August 28, 2023</p>
            <p>End Date: December 15, 2023</p>
        </div>
        
        <div class="terms-list">
            <h4>Upcoming Terms</h4>
            <ul>
                <li><strong>Second Semester 2023-2024:</strong> January 8, 2024 - May 17, 2024</li>
                <li><strong>Summer Term 2024:</strong> May 20, 2024 - July 26, 2024</li>
                <li><strong>First Semester 2024-2025:</strong> August 26, 2024 - December 13, 2024</li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>
