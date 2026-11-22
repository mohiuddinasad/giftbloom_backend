<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Forbidden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --color-bg: #FDE6D8;
            --color-bg-soft: #ffecde;
            --color-bg-light: #fff8f3;
            --color-primary: #1A1A1A;
            --color-primary-soft: #333333;
            --color-secondary: #E8A99C;
            --color-secondary-dark: #D4877A;
            --color-cta: #C86B4A;
            --color-cta-hover: #B45A3A;
            --color-highlight: #D4AF37;
            --color-border: #E8D5C4;
            --color-text: #333333;
            --color-text-light: #6B6B6B;
            --color-text-on-dark: #FFF8F3;
            --primary-font: 'Poppins', sans-serif;
            --display-font: 'Fraunces', serif;
            --brand: #ffecde;
            --brand-deep: #eda965;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: var(--primary-font);
            color: var(--color-text);
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
        }

        .card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 30px 70px -30px rgba(200, 107, 74, 0.28);
            text-align: center;
            padding: 40px 40px 40px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 34px;
        }

        .logo img {
            height: 28px;
            width: auto;
            display: block;
        }

        .logo span {
            font-family: var(--display-font);
            font-weight: 600;
            font-size: 17px;
            color: var(--color-primary);
        }

        .illustration {
            width: 140px;
            height: 140px;
            margin: 0 auto 28px;
            border-radius: 50%;
            background: radial-gradient(120% 120% at 30% 20%, #ffffff 0%, var(--color-bg-soft) 70%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .illustration svg {
            width: 74px;
            height: 74px;
        }

        .illustration .dot {
            position: absolute;
            border-radius: 50%;
            background: var(--color-secondary-dark);
        }

        .illustration .dot.d1 {
            width: 8px;
            height: 8px;
            top: 16px;
            left: 20px;
            opacity: .6;
        }

        .illustration .dot.d2 {
            width: 6px;
            height: 6px;
            top: 26px;
            right: 16px;
            opacity: .5;
        }

        .illustration .dot.d3 {
            width: 5px;
            height: 5px;
            bottom: 22px;
            left: 14px;
            opacity: .5;
        }

        .code {
            font-family: var(--display-font);
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.14em;
            color: var(--color-highlight);
            margin: 0 0 10px;
        }

        h1 {
            font-family: var(--display-font);
            font-weight: 600;
            font-size: 28px;
            color: var(--color-primary);
            margin: 0 0 12px;
        }

        p.msg {
            font-size: 14.5px;
            line-height: 1.7;
            color: var(--color-text-light);
            margin: 0 0 30px;
            max-width: 340px;
            margin-left: auto;
            margin-right: auto;
        }

        .actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-primary,
        .btn-secondary {
            font-family: var(--primary-font);
            font-size: 14.5px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 12px;
            padding: 13px 22px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: filter 0.15s ease, background 0.15s ease, transform 0.15s ease;
        }

        .btn-primary {
            color: var(--color-text-on-dark);
            background: linear-gradient(135deg, var(--color-secondary-dark), var(--color-cta));
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            filter: brightness(0.94);
        }

        .btn-primary:active {
            transform: translateY(1px);
        }

        .btn-primary svg {
            width: 15px;
            height: 15px;
        }

        .btn-secondary {
            color: var(--color-primary-soft);
            background: var(--color-bg-light);
            border: 1px solid var(--color-border);
        }

        .btn-secondary:hover {
            background: var(--color-bg-soft);
        }

        @media (max-width: 420px) {
            .card {
                padding: 36px 24px 32px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="card">


        <div class="illustration">
            <span class="dot d1"></span>
            <span class="dot d2"></span>
            <span class="dot d3"></span>
            <svg viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M48 16 L74 26 V50 C74 66 62 76 48 82 C34 76 22 66 22 50 V26 Z" fill="#fff" stroke="#D4877A"
                    stroke-width="2" stroke-linejoin="round" />
                <circle cx="48" cy="48" r="14" fill="#FDE6D8" stroke="#D4AF37" stroke-width="2.2" />
                <line x1="39" y1="57" x2="57" y2="39" stroke="#D4AF37" stroke-width="2.4"
                    stroke-linecap="round" />
            </svg>
        </div>

        <p class="code">ERROR 403</p>
        <h1>Access to this page is restricted</h1>
        <p class="msg">You don't have permission to view this page. If you think this is a mistake, please contact
            support.</p>

        <div class="actions">
            <a href="{{ url('/') }}" class="btn-primary">
                Back to homepage
                <svg viewBox="0 0 16 16" fill="none">
                    <path d="M2 8H14M14 8L9 3M14 8L9 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </a>
            <a href="javascript:history.back()" class="btn-secondary">Go back</a>
        </div>
    </div>
</body>

</html>
