<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Email Verification — CycleHevan</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap (interactive preview) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --brand:#1e88e5;
      --brand-2:#00c2ff;
      --ink:#0f172a;
      --muted:#64748b;
      --bg-1:#0ea5e9;
      --bg-2:#1e3a8a;
      --card:#ffffff;
    }
    html,body{
      height:100%;
      font-family:"Poppins",system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
      color:var(--ink);
      background:
        radial-gradient(60rem 60rem at -10% -10%, rgba(255,255,255,.25) 0, transparent 60%),
        linear-gradient(135deg,var(--bg-1),var(--bg-2));
    }
    .brand-badge{
      background: linear-gradient(90deg,var(--brand),var(--brand-2));
      -webkit-background-clip:text; background-clip:text; color:transparent;
      font-weight:700; letter-spacing:.5px;
    }
    .card-verify{
      background: var(--card);
      border: 0;
      border-radius: 1.25rem;
      box-shadow: 0 20px 50px rgba(0,0,0,.12);
      overflow: hidden;
      transform: translateY(0);
      transition: transform .25s ease, box-shadow .25s ease;
    }
    .card-verify:hover{
      transform: translateY(-4px);
      box-shadow: 0 24px 60px rgba(0,0,0,.18);
    }
    .hero-strip{
      height: 8px;
      background: linear-gradient(90deg,var(--brand),var(--brand-2));
    }
    .btn-verify{
      --bs-btn-padding-y: .8rem;
      --bs-btn-padding-x: 1.4rem;
      --bs-btn-font-weight: 600;
      border:0;
      background: linear-gradient(90deg,var(--brand),var(--brand-2));
      box-shadow: 0 10px 20px rgba(30,136,229,.3);
      transition: transform .15s ease, box-shadow .2s ease, filter .2s ease;
    }
    .btn-verify:hover{
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(30,136,229,.35);
      filter: brightness(1.05);
    }
    .link-raw{
      word-break: break-all;
      color: var(--brand);
      text-decoration: none;
    }
    .link-raw:hover{ text-decoration: underline; }
    .mini{
      color: var(--muted);
      font-size: .925rem;
    }
    .logo-circle{
      width:56px; height:56px;
      border-radius: 999px;
      display:grid; place-items:center;
      background: linear-gradient(135deg,var(--brand),var(--brand-2));
      color:#fff; font-weight:700; font-size:1.25rem;
      box-shadow: 0 10px 20px rgba(30,136,229,.35);
    }
  </style>
</head>
<body class="d-flex align-items-center">

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-7 col-md-9">

        <div class="card card-verify">
          <div class="hero-strip"></div>

          <div class="card-body p-4 p-md-5">

            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="logo-circle">CH</div>
              <div>
                <div class="brand-badge">CycleHevan</div>
                <div class="mini">Secure email verification</div>
              </div>
            </div>

            <h2 class="fw-bold mt-2">Hello, {{ $user->name ?? 'Rider' }} 👋</h2>
            <p class="mt-2 mb-3">
              Thanks for joining <strong>CycleHevan</strong>! Please confirm your email to activate your account and access all features.
            </p>

            <div class="text-center my-4">
              <a href="{{ url('verify-email/' . ($user->verification_token ?? 'token')) }}"
                 class="btn btn-verify btn-lg rounded-pill px-5">
                ✅ Verify my email
              </a>
            </div>

            <hr class="my-4">

            <p class="mini mb-0">
              If you didn’t create this account, you can safely ignore this message.
            </p>
          </div>

          <div class="px-4 py-3 text-center mini bg-light">
            © {{ date('Y') }} CycleHevan • All rights reserved
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- (Optional) Bootstrap JS for components – not required for this page -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
