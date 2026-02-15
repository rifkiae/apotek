<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Aplikasi')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
    :root{--bg1:#6a11cb;--bg2:#2575fc;--card-bg:#ffffff}
    html,body{height:100%}
    body{
      background: linear-gradient(135deg,var(--bg1) 0%, var(--bg2) 100%);
      display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px;
      font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;
    }

    .auth-wrap{width:100%;max-width:980px}

    .auth-card{
      background:var(--card-bg);border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.2);overflow:hidden;
      display:flex;flex-direction:row;align-items:stretch;
    }

    .auth-left{
      width:48%;min-height:360px;background:transparent;display:flex;align-items:center;justify-content:center;padding:40px;
      position:relative;
    }

    .illustration-circle{
      width:160px;height:160px;border-radius:50%;background:linear-gradient(135deg,#ffffff 0%, #f3f4f6 100%);display:flex;align-items:center;justify-content:center;box-shadow:0 8px 30px rgba(0,0,0,0.08);
    }

    .auth-right{width:52%;padding:40px 48px}

    .auth-title{font-size:18px;font-weight:700;margin-bottom:6px}
    .auth-sub{color:#6b7280;font-size:13px;margin-bottom:18px}

    .form-control{border-radius:999px;padding:12px 18px}
    .form-control:focus{box-shadow:0 6px 20px rgba(37,99,235,0.12);border-color:#60a5fa}

    .btn-primary-pill{background:#62c370;border:none;color:white;padding:10px 18px;border-radius:999px;font-weight:700}

    .small-muted{font-size:13px;color:#9ca3af}

    @media(max-width:880px){
      .auth-card{flex-direction:column}
      .auth-left,.auth-right{width:100%}
      .auth-left{padding:30px}
    }
  </style>
</head>
<body>
  <div class="auth-wrap">
    <div class="auth-card">
      @yield('content')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
  @stack('scripts')
</body>
</html>
