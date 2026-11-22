
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,400&display=swap"
        rel="stylesheet">
         <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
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

        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
        }

        .card {
            display: grid;
            grid-template-columns: 0.86fr 1.14fr;
            width: 100%;
            max-width: 920px;
            background: #fff;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 30px 70px -30px rgba(200, 107, 74, 0.28);
        }

        /* ---------- Left illustration panel ---------- */
        .panel {
            background: var(--color-bg-soft);
            padding: 48px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 28px;
        }

        .illustration {
            width: 168px;
            height: 168px;
            border-radius: 50%;
            background: radial-gradient(120% 120% at 30% 20%, #ffffff 0%, var(--color-bg) 70%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .illustration svg {
            width: 92px;
            height: 92px;
        }

        .illustration .dot {
            position: absolute;
            border-radius: 50%;
            background: var(--color-secondary-dark);
        }

        .illustration .dot.d1 {
            width: 8px;
            height: 8px;
            top: 20px;
            left: 26px;
            opacity: .65;
        }

        .illustration .dot.d2 {
            width: 6px;
            height: 6px;
            top: 34px;
            right: 22px;
            opacity: .5;
        }

        .illustration .dot.d3 {
            width: 5px;
            height: 5px;
            bottom: 30px;
            left: 18px;
            opacity: .55;
        }

        .panel h3 {
            font-family: var(--display-font);
            font-weight: 600;
            font-size: 24px;
            color: var(--color-primary);
            margin: 0;
        }

        .panel p {
            font-size: 14px;
            line-height: 1.6;
            color: var(--color-text-light);
            margin: 0;
            max-width: 230px;
        }

        /* ---------- Right form panel ---------- */
        .form-side {
            padding: 44px 44px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 26px;
        }

        .logo img {
            height: 30px;
            width: auto;
            display: block;
        }

        .logo span {
            font-family: var(--display-font);
            font-weight: 600;
            font-size: 18px;
            color: var(--color-primary);
        }

        .form-wrap h2 {
            font-family: var(--display-font);
            font-weight: 600;
            font-size: 28px;
            color: var(--color-primary);
            margin: 0 0 8px;
        }

        .form-wrap .sub {
            font-size: 14px;
            color: var(--color-text-light);
            margin: 0 0 24px;
        }

        .form-wrap .sub a {
            color: var(--color-cta);
            text-decoration: none;
            font-weight: 500;
        }

        .form-wrap .sub a:hover {
            color: var(--color-cta-hover);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field label {
            display: block;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--color-primary-soft);
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .field input {
            width: 100%;
            font-family: var(--primary-font);
            font-size: 14.5px;
            padding: 13px 16px;
            border: 1px solid var(--color-border);
            border-radius: 12px;
            background: var(--color-bg-light);
            color: var(--color-text);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field input::placeholder {
            color: #B9A99A;
        }

        .field input:focus {
            border-color: var(--color-secondary-dark);
            box-shadow: 0 0 0 3px rgba(212, 135, 122, 0.15);
        }

        .field input.with-icon {
            padding-right: 44px;
        }

        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: var(--color-text-light);
            display: flex;
        }

        .toggle-pass:hover {
            color: var(--color-cta);
        }

        .toggle-pass svg {
            width: 18px;
            height: 18px;
        }

        .hint {
            font-size: 12px;
            color: var(--color-text-light);
            margin: -3px 0 0;
        }

        .hint.match-ok {
            color: #6B9A73;
        }

        .hint.match-bad {
            color: var(--color-cta);
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 13px;
            color: var(--color-text-light);
            line-height: 1.5;
            cursor: pointer;
            user-select: none;
            margin-top: 2px;
        }

        .terms input {
            position: absolute;
            opacity: 0;
            width: 18px;
            height: 18px;
            margin: 0;
            cursor: pointer;
        }

        .terms .checkbox {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            border-radius: 5px;
            border: 1.5px solid var(--color-border);
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease, border-color 0.15s ease;
            flex-shrink: 0;
        }

        .terms .checkbox svg {
            width: 10px;
            height: 8px;
            opacity: 0;
            transition: opacity 0.1s ease;
        }

        .terms input:checked~.checkbox {
            background: var(--color-cta);
            border-color: var(--color-cta);
        }

        .terms input:checked~.checkbox svg {
            opacity: 1;
        }

        .terms input:focus-visible~.checkbox {
            outline: 2px solid var(--color-cta);
            outline-offset: 2px;
        }

        .terms a {
            color: var(--color-cta);
            text-decoration: none;
            font-weight: 500;
        }

        .terms a:hover {
            color: var(--color-cta-hover);
        }

        button.submit {
            font-family: var(--primary-font);
            font-size: 15px;
            font-weight: 600;
            color: var(--color-text-on-dark);
            background: linear-gradient(135deg, var(--color-secondary-dark), var(--color-cta));
            border: none;
            border-radius: 12px;
            padding: 14px 18px;
            cursor: pointer;
            margin-top: 6px;
            transition: filter 0.15s ease, transform 0.15s ease;
        }

        button.submit:hover {
            filter: brightness(0.94);
        }

        button.submit:active {
            transform: translateY(1px);
        }

        button.submit:focus-visible {
            outline: 2px solid var(--color-cta-hover);
            outline-offset: 2px;
        }

        .create-account {
            text-align: center;
            font-size: 13.5px;
            color: var(--color-text-light);
            margin-top: 18px;
        }

        .create-account a {
            color: var(--color-cta);
            font-weight: 600;
            text-decoration: none;
        }

        .create-account a:hover {
            color: var(--color-cta-hover);
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 760px) {
            .card {
                grid-template-columns: 1fr;
                max-width: 440px;
            }

            .panel {
                padding: 30px 28px 22px;
                gap: 14px;
            }

            .illustration {
                width: 108px;
                height: 108px;
            }

            .illustration svg {
                width: 60px;
                height: 60px;
            }

            .panel p {
                display: none;
            }

            .form-side {
                padding: 30px 28px 32px;
            }

            .field-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }

        @media (max-width: 380px) {
            .form-side {
                padding: 26px 18px 28px;
            }

            .form-wrap h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <!-- Left illustration panel -->
        <section class="panel">
            <div class="illustration">
                <span class="dot d1"></span>
                <span class="dot d2"></span>
                <span class="dot d3"></span>
                <svg viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="48" cy="34" r="14" fill="#fff" stroke="#D4877A" stroke-width="2" />
                    <path d="M20 80c0-15.5 12.5-26 28-26s28 10.5 28 26" fill="#fff" stroke="#D4877A" stroke-width="2"
                        stroke-linecap="round" />
                    <circle cx="72" cy="26" r="11" fill="#FDE6D8" stroke="#D4AF37" stroke-width="2" />
                    <path d="M67.5 26h9M72 21.5v9" stroke="#D4AF37" stroke-width="2" stroke-linecap="round" />
                </svg>
            </div>
            <h3>Join us</h3>
            <p>Create an account to save your favorites and check out faster.</p>
        </section>

        <!-- Right form panel -->
        <section class="form-side">
            <div class="form-wrap">


                <h2>Create account</h2>


                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="name">Full name</label>
                        <div class="input-wrap">
                            <input type="text" id="name" name="name" placeholder="Jane Doe"
                                autocomplete="name" required>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                    </div>

                    <div class="field">
                        <label for="email">Email address</label>
                        <div class="input-wrap">
                            <input type="email" id="email" name="email" placeholder="you@example.com"
                                autocomplete="email" required>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <input type="password" id="password" name="password" class="with-icon"
                                placeholder="••••••••" autocomplete="new-password" required>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            <button type="button" class="toggle-pass" aria-label="Show password"
                                onclick="
                const i=document.getElementById('password');
                i.type = i.type === 'password' ? 'text' : 'password';
              ">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z" stroke="currentColor"
                                        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                    <circle cx="12" cy="12" r="3" stroke="currentColor"
                                        stroke-width="1.6" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="field">
                        <label for="confirm-password">Confirm password</label>
                        <div class="input-wrap">
                            <input type="password" id="confirm-password" name="password_confirmation" class="with-icon"
                                placeholder="••••••••" autocomplete="new-password" minlength="8" required
                                oninput="
                  const p=document.getElementById('password').value;
                  const c=this.value;
                  const hint=document.getElementById('match-hint');
                  if (!c) { hint.textContent=''; hint.className='hint'; return; }
                  if (p===c) { hint.textContent='Passwords match'; hint.className='hint match-ok'; }
                  else { hint.textContent='Passwords do not match'; hint.className='hint match-bad'; }
                ">
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            <button type="button" class="toggle-pass" aria-label="Show password"
                                onclick="
                const i=document.getElementById('confirm-password');
                i.type = i.type === 'password' ? 'text' : 'password';
              ">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z" stroke="currentColor"
                                        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                    <circle cx="12" cy="12" r="3" stroke="currentColor"
                                        stroke-width="1.6" />
                                </svg>
                            </button>
                        </div>
                        <p class="hint" id="match-hint"></p>
                    </div>



                    <button type="submit" class="submit">Create account</button>
                </form>

                <p class="create-account">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
            </div>
        </section>
    </div>
</body>

</html>
