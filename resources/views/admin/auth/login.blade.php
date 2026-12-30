<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Pearlcon Rail Services</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Space Grotesk', sans-serif; }
    body {
      min-height: 100vh;
      background: radial-gradient(circle at top right, rgba(233,132,35,0.18), transparent 42%),
                  linear-gradient(135deg, #091529 0%, #0D1F3C 55%, #162A4A 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      color: #0F172A;
    }
    .login-card {
      width: 100%;
      max-width: 430px;
      background: #FFFFFF;
      border-radius: 16px;
      padding: 36px 32px;
      box-shadow: 0 28px 60px rgba(0,0,0,0.45);
      border-top: 4px solid #E98423;
    }
    .brand { text-align: center; margin-bottom: 26px; }
    .brand__logo { max-width: 240px; width: auto; height: auto; max-height: 62px; margin: 0 auto 14px; display: block; object-fit: contain; }
    .brand__title { font-size: 22px; font-weight: 700; color: #0D1F3C; }
    .brand__sub { font-size: 13px; color: #64748B; margin-top: 4px; }
    .alert { padding: 11px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 18px; display: flex; align-items: center; gap: 9px; }
    .alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; }
    .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
    .alert-warn { background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; flex-direction: column; align-items: flex-start; gap: 6px; }
    .alert-warn a { color: #B45309; font-weight: 700; text-decoration: underline; }
    .form-group { margin-bottom: 18px; }
    label { display: block; font-size: 13px; font-weight: 600; color: #0D1F3C; margin-bottom: 6px; }
    .input-wrap { position: relative; }
    .input-wrap i.left-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px; }
    input {
      width: 100%; padding: 12px 42px 12px 38px;
      border: 1.5px solid #CBD5E1; border-radius: 9px;
      font-size: 14px; color: #0F172A; transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    input:focus { outline: none; border-color: #E98423; box-shadow: 0 0 0 3px rgba(233,132,35,0.18); }
    .toggle-pass {
      position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
      border: none; background: transparent; color: #64748B; cursor: pointer; font-size: 14px; padding: 4px;
    }
    .btn-submit {
      width: 100%; padding: 13px; border: none; border-radius: 9px;
      background: #E98423; color: #0D1F3C; font-size: 15px; font-weight: 700;
      cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
      transition: background 0.18s ease, transform 0.12s ease;
    }
    .btn-submit:hover { background: #D17014; color: #FFFFFF; }
    .back-link { display: block; text-align: center; margin-top: 20px; font-size: 13px; color: #475569; text-decoration: none; }
    .back-link:hover { color: #0D1F3C; text-decoration: underline; }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="brand">
      <img src="{{ asset('logo.png') }}" alt="Pearlcon Rail Services Ltd" class="brand__logo">
      <div class="brand__title">Admin Portal Login</div>
      <div class="brand__sub">Sign in to manage blogs, enquiries &amp; analytics</div>
    </div>

    @if(!$dbReady)
      <div class="alert alert-warn">
        <span><i class="fa-solid fa-database"></i> Database tables are not initialized yet.</span>
        <a href="{{ route('database.setup') }}">Click here to create / update database →</a>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    @if(session('success'))
      <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-error">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-wrap">
          <i class="fa-solid fa-envelope left-icon"></i>
          <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@pearlconrail.com" required autofocus>
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrap">
          <i class="fa-solid fa-lock left-icon"></i>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
          <button type="button" class="toggle-pass" id="togglePass" aria-label="Show or hide password">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-submit">
        <i class="fa-solid fa-right-to-bracket"></i> Sign In
      </button>
    </form>

    <a href="{{ route('home') }}" class="back-link">
      <i class="fa-solid fa-arrow-left"></i> Back to Pearlcon Rail Website
    </a>
  </div>

  <script>
    const btn = document.getElementById('togglePass');
    const input = document.getElementById('password');
    btn.addEventListener('click', function () {
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      this.innerHTML = show ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
    });
  </script>
</body>
</html>
