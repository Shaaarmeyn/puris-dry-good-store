```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Puri' Dry Good Store | Inventory Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: #f8f7f3;
            color: #172554;
        }

        /* HEADER */
        header {
            background: #172554;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 15px rgba(0,0,0,0.12);
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .logo span {
            color: #e5bd70;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: #e5bd70;
        }

        .login-btn {
            background: #e5bd70;
            color: #172554;
            padding: 11px 25px;
            border-radius: 6px;
            font-weight: 700;
        }

        .login-btn:hover {
            background: white;
            color: #172554;
        }

        /* HERO */
        .hero {
            min-height: 570px;
            padding: 80px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(23,37,84,0.97), rgba(23,37,84,0.78)),
                url('https://images.unsplash.com/photo-1604719312566-8912e9c8a213?auto=format&fit=crop&w=1800&q=85');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 720px;
            color: white;
        }

        .hero-label {
            display: inline-block;
            background: rgba(229,189,112,0.17);
            color: #f0d49e;
            border: 1px solid rgba(229,189,112,0.5);
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 58px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: #e5bd70;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #e2e8f0;
            max-width: 620px;
            margin-bottom: 32px;
        }

        .hero-btn {
            display: inline-block;
            background: #e5bd70;
            color: #172554;
            padding: 15px 32px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 800;
            transition: 0.3s;
        }

        .hero-btn:hover {
            background: white;
            transform: translateY(-3px);
        }

        /* INTRO */
        .intro {
            padding: 75px 8%;
            text-align: center;
            background: white;
        }

        .section-label {
            color: #b58a3b;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .intro h2,
        .features h2 {
            font-size: 32px;
            margin-bottom: 18px;
            color: #172554;
        }

        .intro p {
            max-width: 760px;
            margin: auto;
            color: #64748b;
            line-height: 1.8;
            font-size: 16px;
        }

        /* FEATURES */
        .features {
            padding: 75px 8%;
            text-align: center;
        }

        .features-description {
            color: #64748b;
            margin-bottom: 40px;
        }

        .feature-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 32px 23px;
            border-radius: 12px;
            text-align: left;
            border: 1px solid #eee9dd;
            box-shadow: 0 5px 18px rgba(23,37,84,0.05);
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 25px rgba(23,37,84,0.10);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f0df;
            border-radius: 10px;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 12px;
            color: #172554;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        /* CALL TO ACTION */
        .cta {
            background: #172554;
            color: white;
            padding: 65px 8%;
            text-align: center;
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #cbd5e1;
            margin-bottom: 27px;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            background: #101b3d;
            color: #cbd5e1;
            text-align: center;
            padding: 23px 15px;
            font-size: 13px;
        }

        footer span {
            color: #e5bd70;
            font-weight: 700;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .feature-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 17px 5%;
                flex-wrap: wrap;
                gap: 15px;
            }

            .logo {
                font-size: 18px;
            }

            nav {
                width: 100%;
                justify-content: center;
                gap: 16px;
                flex-wrap: wrap;
            }

            nav a {
                font-size: 12px;
            }

            .hero {
                min-height: 490px;
                padding: 65px 7%;
            }

            .hero p {
                font-size: 15px;
            }

            .intro,
            .features {
                padding: 55px 7%;
            }

            .intro h2,
            .features h2,
            .cta h2 {
                font-size: 26px;
            }

            .feature-container {
                grid-template-columns: 1fr;
            }

            .feature-card {
                text-align: center;
            }

            .feature-icon {
                margin: 0 auto 18px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="logo">PURI' <span>DRY GOOD STORE</span></div>

        <nav>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#features">Features</a>
            <a href="{{ route('login') }}" class="login-btn">Login</a>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="hero-content">

            <div class="hero-label">INVENTORY MANAGEMENT SYSTEM</div>

            <h1>
                Welcome to <span>Puri' Dry Good Store</span>
            </h1>

            <p>
                A centralized Inventory and Sales Management System
                designed to organize product records, monitor stock
                levels, manage sales transactions, and generate reports
                efficiently.
            </p>

            <a href="{{ route('login') }}" class="hero-btn">
                Get Started &rarr;
            </a>

        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="intro" id="about">

        <div class="section-label">ABOUT THE SYSTEM</div>

        <h2>Organized Store Management</h2>

        <p>
           