<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Thank You | Example Co.</title>
  <style>
    /* ----------  Root tokens  ---------- */
    :root {
      --clr-bg: linear-gradient(135deg,#3CA55C 0%,#B5AC49 100%);
      --clr-card-bg: #ffffff;
      --clr-primary:rgb(28, 30, 28);
      --clr-text: #333;
      --clr-muted: #666;
      --radius: 1.2rem;
      --shadow: 0 10px 25px rgba(0,0,0,.15);
      --font-main: "Inter", system-ui, sans-serif;
    }

    /* ----------  Global reset  ---------- */
    *{margin:0;padding:0;box-sizing:border-box;}
    body{
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      background:var(--clr-bg) no-repeat center / cover fixed;
      font-family:var(--font-main);
      color:var(--clr-text);
      line-height:1.6;
      padding:1rem;
    }

    /* ----------  Card  ---------- */
    .card{
      background:var(--clr-card-bg);
      border-radius:var(--radius);
      width:min(600px, 100%);
      padding:3rem 2.5rem 2.75rem;
      text-align:center;
      box-shadow:var(--shadow);
      animation:fadeInUp .6s ease forwards;
      opacity:0;
      transform:translateY(30px);
    }
    @keyframes fadeInUp{
      to{opacity:1;transform:none;}
    }

    /* ----------  SVG circle icon  ---------- */
    .icon-wrapper{
      width:96px;
      height:96px;
      margin:0 auto 1.5rem;
      display:flex;
      align-items:center;
      justify-content:center;
      background:var(--clr-primary);
      border-radius:50%;
      box-shadow:0 6px 15px rgba(60,165,92,.4);
    }
    svg{width:50%;height:50%;fill:#fff;}

    /* ----------  Headings & text  ---------- */
    h1{
      font-size:clamp(1.8rem,4vw,2.4rem);
      margin-bottom:.75rem;
    }
    p.lead{
      font-size:1.05rem;
      max-width:38ch;
      margin:0 auto 1.5rem;
    }

    /* ----------  Contact block  ---------- */
    .contact{
      font-size:.95rem;
      margin-bottom:2rem;
      color:var(--clr-muted);
    }
    .contact span{display:block;}
    .contact svg{width:1em;height:1em;margin-right:.4em;vertical-align:-3px;fill:var(--clr-primary);}

    /* ----------  Buttons  ---------- */
    .btn{
      display:inline-flex;
      align-items:center;
      gap:.5em;
      padding:.75em 1.4em;
      background:var(--clr-primary);
      color:#fff;
      font-weight:600;
      border:none;
      border-radius:50px;
      cursor:pointer;
      text-decoration:none;
      transition:transform .25s ease, box-shadow .25s ease;
    }
    .btn:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,.2);}
    .btn svg{width:1em;height:1em;fill:currentColor;}

    /* ----------  Responsive tweak  ---------- */
    @media (max-width:480px){
      .card{padding:2rem 1.5rem;}
    }
  </style>
</head>

<body>

  <main class="card">
    <!-- Success icon -->
    <div class="icon-wrapper">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9zm-5.59-2.83l-4.95 4.95-2.12-2.12-1.42 1.41 3.54 3.54 6.36-6.36-1.41-1.42z"/>
      </svg>
    </div>

    <!-- Copy -->
    <h1>Thank you for contacting us!</h1>
    <p class="lead">
      We’ve received your message and one of our team members will respond within
      the next <strong>24 hours</strong>. In the meantime, feel free to reach out
      by phone or explore more on our website.
    </p>

    <!-- Contact info -->
    <div class="contact">
      <span>
        <!-- phone -->
         CAll NOW:
         <a href="tel:+918088418557" style="font-size:22px;color:#000;"> +91 8088418557</a>
      </span>
    </div>

    <!-- Back button -->
    <a href="index.php" class="btn">
      <!-- arrow-left icon -->
      <svg viewBox="0 0 24 24"><path d="M14 7l-5 5 5 5V7z"/></svg>
      Back to Home
    </a>
  </main>

</body>
</html>
