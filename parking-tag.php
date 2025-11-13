<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Park Tag — NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap (safe to include) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (for icons) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- site CSS -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/footer.css" rel="stylesheet">

  <style>
    :root {
      --dark-bg: #2b3034;
      --muted: #cbd5e1;
      --accent: #facc15;
      --white: #ffffff;
      --heading-font: "Poppins", "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }

    body { background: #fff; color: #e6eef6; font-family: var(--heading-font); }

    /* Hero area */
    .park-hero {
      background: var(--dark-bg);
      color: var(--white);
      padding: 70px 0 80px;
      position: relative;
      overflow: visible;
    }

    .park-hero .row { align-items: center; }

    /* Left column */
    .park-hero h1 {
      font-size: 64px;
      line-height: 1.02;
      font-weight: 700;
      margin: 0 0 24px;
      letter-spacing: -0.6px;
      color: #fff;
      font-family: var(--heading-font);
    }

    /* highlight yellow word */
    .park-hero h1 .highlight {
      color: var(--accent);
    }

    .park-hero p.lead {
      color: rgba(255,255,255,0.85);
      max-width: 680px;
      font-size: 18px;
      line-height: 1.8;
      margin-bottom: 30px;
      font-weight: 400;
    }

    .btn-accent {
      background: var(--accent);
      color: #111;
      padding: 14px 26px;
      border-radius: 12px;
      font-weight: 600;
      border: none;
      box-shadow: 0 10px 24px rgba(250,204,21,0.12);
      transition: transform .12s ease, background .12s ease;
    }
    .btn-accent:hover { transform: translateY(-2px); background:#eab308; color:#111; }

    /* Right column (image card) */
    .park-visual {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      padding-left: 30px;
    }

    .park-card {
      width: 420px;
      max-width: 100%;
      background: #fff;
      border-radius: 6px;
      padding: 12px;
      box-shadow: 0 18px 40px rgba(2,6,23,0.35);
      position: relative;
      overflow: hidden;
    }

    .park-card img {
      display: block;
      width: 100%;
      height: auto;
      object-fit: cover;
    }

    /* circular yellow play overlay */
    .play-overlay {
      position: absolute;
      right: 86px; /* adjust to position overlay near QR */
      top: 52%;
      transform: translateY(-50%);
      width: 78px;
      height: 78px;
      background: var(--accent);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 10px 24px rgba(250,204,21,0.18);
      cursor: pointer;
      transition: transform .12s ease;
    }
    .play-overlay:hover { transform: translateY(-50%) scale(1.04); }
    .play-overlay i { font-size: 26px; color: #111; margin-left: 3px; }

    /* slanted bottom edge similar to screenshot */
    .park-hero::after {
      content: "";
      position: absolute;
      left: 0;
      right: 0;
      bottom: -60px;
      height: 120px;
      background: linear-gradient(180deg, rgba(43,48,52,0) 0%, rgba(43,48,52,0.0) 40%, #fff 40%);
      transform: skewY(-3deg);
      transform-origin: 100% 100%;
      z-index: 1;
    }

    /* responsiveness */
    @media (max-width: 991px) {
      .park-hero { padding: 48px 0 40px; }
      .park-hero h1 { font-size: 36px; }
      .park-hero p.lead { font-size: 15px; }
      .play-overlay { right: 40px; top: 60%; width:62px; height:62px; }
      .park-card { width: 320px; }
    }

    @media (max-width: 575px) {
      .park-hero h1 { font-size: 32px; }
      .park-card { width: 100%; }
      .park-hero .row { gap: 28px; }
    }

    /* ensure overlay sits above pseudo element */
    .park-card, .play-overlay { z-index: 2; }

    .ngf-features-section { padding: 60px 0 90px; background: #fff; color: #374151; font-family: inherit; }
  .feature-icons-row { max-width:1100px; margin: 0 auto; color: #9aa3ad; }
  .feature-icons-row .fi { width:48px; height:48px; margin:0 auto 8px; display:flex; align-items:center; justify-content:center; border-radius:8px; background: transparent; color:#8a99a6; font-size:20px; }
  .feature-icons-row .fi-label { font-size:13px; color:#9aa3ad; margin-top:6px; }
  .small-muted { text-transform:uppercase; color:#b3bcc6; font-size:13px; letter-spacing:1px; margin-bottom:10px; }
  .feature-head { font-size:38px; color:#263238; font-weight:700; margin:0 0 28px; line-height:1.12; font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }

  /* feature cards */
  .feature-card { background:#fff; border-radius:12px; padding:22px; min-height:170px; box-shadow: none; transition: box-shadow .18s ease, transform .12s ease; display:flex; gap:14px; align-items:flex-start; }
  .feature-card:hover { box-shadow: 0 18px 40px rgba(2,6,23,0.06); transform: translateY(-4px); }
  .feature-card .feature-ico { width:54px; height:54px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px; color:#37525b; background: rgba(55,82,91,0.06); margin-right:12px; flex-shrink:0; }
  .feature-card h5 { margin:0 0 8px; font-size:18px; color:#1f2d33; font-weight:700; }
  .feature-card p { margin:0; color:#64707a; line-height:1.65; }

  /* highlighted left card */
  .feature-card-highlight { box-shadow: 0 24px 50px rgba(60,72,90,0.06); border-radius:14px; background: #fff; }
  .feature-card-highlight .feature-ico { background: linear-gradient(180deg, rgba(250,204,21,0.12), rgba(250,204,21,0.06)); color:#b07b03; }

  /* responsive spacing */
  @media (max-width: 991px) {
    .feature-head { font-size:28px; }
    .ngf-features-section { padding: 36px 0 56px; }
  }

  @media (max-width: 575px) {
    .feature-icons-row .fi-label { font-size:12px; }
    .feature-head { font-size:22px; }
    .feature-card { padding:16px; min-height:unset; }
  }

  .park-features-replica { padding: 64px 0; background: #fff; color: #2f3b43; font-family: inherit; }
  .large-photo img { width:100%; border-radius:12px; object-fit:cover; box-shadow: 0 18px 40px rgba(2,6,23,0.06); }

  .stack-photos { display:flex; flex-direction:column; gap:18px; align-items:center; }
  .stack-top img, .stack-mid img { width:100%; max-width:320px; border-radius:10px; display:block; box-shadow: 0 10px 30px rgba(2,6,23,0.06); }
  .stack-mid { position:relative; }
  .stack-arrow { position:absolute; left:6px; top:6px; width:72px; height:56px; opacity:0.95; pointer-events:none; }

  .stack-card img { width:220px; height:auto; border-radius:8px; background:#fff; padding:12px; box-shadow: 0 12px 30px rgba(2,6,23,0.06); }

  .feature-copy { padding-left: 12px; padding-right:12px; }
  .ft-title { font-size:30px; margin:6px 0 12px; color:#23303a; font-weight:700; }
  .ft-lead { color:#6b7378; font-size:16px; line-height:1.8; margin-bottom:18px; max-width:420px; }

  .ft-list { list-style:none; padding:0; margin:0 0 18px 0; max-width:520px; }
  .ft-list li { display:flex; gap:14px; align-items:flex-start; margin-bottom:12px; color:#47585a; font-size:15px; line-height:1.6; }
  .ft-list .chk { display:inline-flex; align-items:center; justify-content:center; min-width:28px; min-height:28px; background:#111; color:#facc15; border-radius:50%; font-weight:700; font-size:14px; margin-top:3px; }

  .btn-park-cta { background:#facc15; color:#0b0b0b; border:none; padding:12px 26px; border-radius:12px; font-weight:700; cursor:pointer; box-shadow: 0 10px 24px rgba(250,204,21,0.12); }
  .btn-park-cta:hover { background:#eab308; transform:translateY(-2px); }

  /* responsive */
  @media (max-width: 991px) {
    .park-features-replica { padding:40px 0; }
    .stack-photos { flex-direction:row; gap:12px; justify-content:center; }
    .stack-top img, .stack-mid img { max-width:140px; }
    .stack-card img { width:120px; }
    .ft-title { font-size:22px; }
  }
  @media (max-width: 575px) {
    .large-photo { order: -1; margin-bottom:12px; }
    .feature-copy { text-align:left; padding:0; }
    .ft-list li { font-size:14px; }
  }

  .ngf-testimonials-section {
  padding: 80px 0;
  background: #fff;
  color: #2d3a42;
  font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
}
.muted-small {
  text-transform: uppercase;
  color: #bfc9d1;
  font-size: 13px;
  letter-spacing: 1px;
  margin-bottom: 10px;
}
.testi-head {
  font-size: 36px;
  color: #263238;
  font-weight: 700;
  margin-bottom: 50px;
  line-height: 1.2;
}
.testi-card {
  background: #fff;
  border-radius: 14px;
  padding: 28px;
  box-shadow: 0 20px 45px rgba(2, 6, 23, 0.06);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  height: 100%;
}
.testi-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 28px 60px rgba(2, 6, 23, 0.08);
}
.testi-stars {
  color: #facc15;
  font-weight: 700;
  letter-spacing: 2px;
  margin-bottom: 10px;
  font-size: 18px;
}
.testi-quote {
  color: #5c6b71;
  font-size: 16px;
  line-height: 1.7;
  margin: 0 0 20px;
  font-style: italic;
}
.testi-author {
  display: flex;
  align-items: center;
  gap: 14px;
}
.testi-avatar {
  width: 54px;
  height: 54px;
  border-radius: 50%;
  object-fit: cover;
  box-shadow: 0 6px 18px rgba(2, 6, 23, 0.06);
}
.testi-meta .testi-name {
  font-weight: 700;
  color: #24323a;
}
.testi-meta .testi-role {
  color: #8b98a1;
  font-size: 13px;
  margin-top: 3px;
}
@media (max-width: 991px) {
  .testi-head { font-size: 28px; }
  .testi-card { padding: 22px; }
}
@media (max-width: 575px) {
  .testi-head { font-size: 22px; }
  .testi-card { padding: 16px; }
  .testi-avatar { width: 48px; height: 48px; }
}

.park-replica-section { padding: 80px 0; background: #fff; color: #28323a; font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, Arial; }

/* Left info card */
.info-card {
  background: #fff;
  border-radius: 12px;
  padding: 34px;
  box-shadow: 0 24px 48px rgba(2,6,23,0.06);
  max-width: 520px;
}
.info-title { font-size: 30px; margin: 0 0 14px; color: #24323a; font-weight:700; line-height:1.08; }
.info-lead { color: #6b7378; font-size:16px; line-height:1.8; margin-bottom:18px; }
.info-list { list-style:none; padding:0; margin:0 0 20px; color:#47585a; }
.info-list li { margin-bottom:10px; font-size:15px; display:flex; gap:10px; align-items:flex-start; }
.info-list .dot { color:#facc15; font-weight:700; margin-top:2px; }

/* CTA */
.info-cta {
  display:inline-block;
  background:#facc15;
  color:#111;
  font-weight:700;
  padding:12px 22px;
  border-radius:12px;
  text-decoration:none;
  box-shadow: 0 10px 24px rgba(250,204,21,0.12);
  transition: transform .12s ease, background .12s ease;
}
.info-cta:hover { transform: translateY(-3px); background:#eab308; }

/* Right phone wrap */
.phone-wrap { position:relative; height:520px; display:flex; align-items:center; justify-content:center; }
.phone-mock { width:360px; max-width:100%; display:block; border-radius:28px; box-shadow: 0 30px 80px rgba(2,6,23,0.12); position:relative; z-index:2; }

/* yellow decorative splash behind phone */
.phone-wrap .yellow-splash {
  position:absolute;
  right:28px;
  top:40px;
  width:260px;
  height:auto;
  z-index:1;
  filter: blur(0);
}

/* annotation boxes (simple text with dashed pointer look) */
.anno {
  position:absolute;
  display:flex;
  align-items:center;
  gap:12px;
  z-index:3;
  max-width:260px;
}
.anno .anno-text {
  background: rgba(255,255,255,0.98);
  padding:10px 12px;
  border-radius:8px;
  box-shadow: 0 8px 20px rgba(2,6,23,0.06);
  font-size:14px;
  color:#24323a;
}
.anno .anno-dot {
  width:10px;
  height:10px;
  background:#2b9bff;
  border-radius:50%;
  box-shadow: 0 6px 12px rgba(43,155,255,0.16);
}

/* place annotations: adjust if needed to match phone image */
.anno.a1 { right: -8%; top: 12%; transform: translateX(-10%); }
.anno.a2 { right: 6%; top: 36%; transform: translateX(0); }
.anno.a3 { right: 6%; top: 56%; transform: translateX(0); }
.anno.a4 { right: 12%; top: 78%; transform: translateX(0); }

/* show dashed directional lines using pseudo elements */
.anno.a1::after, .anno.a2::after, .anno.a3::after, .anno.a4::after {
  content: "";
  position: absolute;
  width: 120px;
  height: 2px;
  right: 100%;
  top: 50%;
  transform: translateY(-50%);
  background: linear-gradient(90deg, transparent 0%, #2b9bff 20%, #2b9bff 80%, transparent 100%);
  opacity:0.9;
  border-top: 2px dashed rgba(43,155,255,0.35);
}

/* responsive */
@media (max-width: 991px) {
  .park-replica-section { padding: 48px 0; }
  .phone-wrap { height:420px; }
  .info-card { padding:22px; }
  .info-title { font-size:24px; }
  .anno { max-width:200px; }
  .phone-mock { width:300px; }
  .phone-wrap .yellow-splash { display:none; }
  .anno.a1::after, .anno.a2::after, .anno.a3::after, .anno.a4::after { display:none; }
  .anno.a1 { right: 6%; top: 8%; }
  .anno.a2 { right: 6%; top: 36%; }
  .anno.a3 { right: 6%; top: 54%; }
  .anno.a4 { right: 6%; top: 80%; }
}

@media (max-width: 575px) {
  .row.align-items-center { gap: 24px; }
  .phone-wrap { height:360px; }
  .phone-mock { width:220px; }
  .info-card { max-width:100%; }
}

.park-callout-section { padding: 56px 0; background: #fff; font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, Arial; color:#263238; }
  .callout-images { display:flex; flex-direction:column; gap:18px; position:relative; }

  .call-top img { width:100%; border-radius:8px; display:block; box-shadow: 0 18px 40px rgba(2,6,23,0.06); }
  .call-mid { position:relative; }
  .call-mid img { width:100%; border-radius:8px; display:block; box-shadow: 0 18px 40px rgba(2,6,23,0.06); }

  /* decorative SVGs positioned above mid image */
  .call-arrow { position:absolute; left:12px; top:6px; width:160px; height:auto; pointer-events:none; z-index:3; }
  .call-circle { position:absolute; left:20px; top:36px; width:220px; height:auto; pointer-events:none; z-index:3; }

  .call-card img { width:200px; border-radius:8px; display:block; margin-top:6px; box-shadow: 0 14px 34px rgba(2,6,23,0.06); }

  /* right floating card */
  .info-float-wrap { display:flex; align-items:center; height:100%; }
  .info-float-card {
    background:#fff;
    border-radius:12px;
    padding:28px;
    max-width:420px;
    box-shadow: 0 28px 60px rgba(2,6,23,0.08);
    transform: translateY(-6px); /* slight lift to match screenshot */
  }

  .info-float-card h3 { margin:0 0 12px; font-size:26px; line-height:1.08; color:#2b3940; font-weight:700; }
  .info-float-card p { margin:0 0 18px; color:#6b7378; line-height:1.7; font-size:15px; }
  .btn-buy {
    display:inline-block;
    background:#facc15;
    color:#111;
    padding:10px 20px;
    border-radius:10px;
    font-weight:700;
    text-decoration:none;
    box-shadow: 0 10px 24px rgba(250,204,21,0.12);
    transition: transform .12s ease, background .12s ease;
  }
  .btn-buy:hover { transform:translateY(-2px); background:#eab308; }

  /* Responsive adjustments */
  @media (max-width: 991px) {
    .park-callout-section { padding:36px 0; }
    .info-float-card { margin-top:12px; transform:none; }
    .call-card img { width:160px; }
    .call-arrow, .call-circle { display:none; } /* hide decorations on smaller screens */
  }
  @media (max-width: 575px) {
    .callout-images { gap:12px; }
    .call-top img, .call-mid img { border-radius:10px; }
    .info-float-card { padding:20px; }
  }
  .park-manage-replica { padding: 64px 0; background: #fff; font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, Arial; color:#263238; }
  .manage-card-wrap { display:flex; align-items:center; height:100%; }
  .manage-card {
    background:#fff; padding:32px; border-radius:12px; box-shadow: 0 28px 60px rgba(2,6,23,0.08);
    max-width:460px;
  }
  .manage-card h3 { margin:0 0 12px; font-size:28px; line-height:1.06; color:#24323a; font-weight:700; }
  .manage-card .muted { color:#6b7378; font-size:15px; line-height:1.7; margin-bottom:18px; }
  .manage-cta {
    display:inline-block; background:#facc15; color:#111; padding:10px 18px; border-radius:10px; font-weight:700; text-decoration:none;
    box-shadow: 0 10px 24px rgba(250,204,21,0.12);
  }
  .manage-cta:hover { background:#eab308; transform:translateY(-2px); }

  .manage-phone-wrap { position:relative; min-height:520px; display:flex; align-items:center; justify-content:center; }
  .manage-bg-panel {
    position:absolute; right:6%; top:6%; bottom:6%; left:6%; border-radius:12px; background:#fbfbfd; z-index:1; box-shadow: 0 10px 40px rgba(2,6,23,0.04);
  }
  .manage-phone {
    position:relative; z-index:2; width:360px; max-width:60%; display:block; border-radius:28px; box-shadow: 0 30px 80px rgba(2,6,23,0.12);
  }
  .manage-small-card {
    position:absolute; z-index:2; width:140px; bottom:10%; right:10%; border-radius:8px; box-shadow:0 14px 36px rgba(2,6,23,0.08);
    background:#fff; padding:8px;
  }

  /* annotation labels and dashed lines */
  .anno-list { position:absolute; right: 3%; top:8%; z-index:3; width:36%; pointer-events:none; }
  .anno-item {
    position:absolute;
    right:0;
    transform: translateX(0);
    background:transparent;
    color:#24323a;
    font-size:14px;
    padding:6px 10px;
    --y:0%;
  }
  .anno-item::before {
    content: "";
    position:absolute;
    right:100%;
    top:50%;
    transform: translateY(-50%);
    width: 56%;
    height: 2px;
    background: linear-gradient(90deg, transparent 0%, #2b9bff 30%, #2b9bff 70%, transparent 100%);
    border-top: 2px dashed rgba(43,155,255,0.35);
    margin-right: 12px;
  }
  /* vertically place items using inline style --y */
  .anno-item { top: calc(var(--y)); }

  /* responsiveness */
  @media (max-width: 991px) {
    .park-manage-replica { padding:36px 0; }
    .manage-phone { width:300px; }
    .manage-small-card { width:120px; right:6%; bottom:8%; }
    .anno-list { display:none; } /* hide annotations on small screens */
    .manage-card { padding:22px; max-width:100%; }
  }
  @media (max-width: 575px) {
    .manage-phone-wrap { min-height:420px; }
    .manage-phone { width:220px; }
    .manage-card h3 { font-size:20px; }
    .manage-card .muted { font-size:14px; }
  }

  .why-buy-section { padding: 72px 0; background: #fff; color: #273238; font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
  .muted-small { text-transform:uppercase; color:#bfc9d1; font-size:13px; letter-spacing:1px; margin-bottom:8px; }
  .why-head { font-size:36px; color:#263238; font-weight:700; margin-bottom:22px; line-height:1.08; }

  /* Photo area */
  .why-photo-wrap { position:relative; overflow:visible; }
  .why-photo { display:block; width:100%; border-radius:12px; box-shadow: 0 28px 64px rgba(2,6,23,0.08); object-fit:cover; }

  /* scribble/circle decorative SVG */
  .why-scribble { position:absolute; left:6%; top:10%; width:86%; height:auto; pointer-events:none; z-index:2; }

  /* play overlay */
  .why-play {
    position:absolute;
    z-index:3;
    left:50%;
    top:50%;
    transform: translate(-50%, -50%);
    width:78px;
    height:78px;
    border-radius:50%;
    border: none;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#facc15;
    color:#111;
    font-size:28px;
    box-shadow: 0 18px 44px rgba(250,204,21,0.18);
    cursor:pointer;
  }
  .why-play:hover { transform: translate(-50%, -50%) scale(1.04); background:#eab308; }

  /* Right side list */
  .why-list { display:flex; flex-direction:column; gap:18px; margin-bottom:18px; }
  .why-item { display:flex; gap:18px; align-items:flex-start; }
  .why-ico { width:56px; height:56px; flex:0 0 56px; display:flex; align-items:center; justify-content:center; border-radius:10px; background: rgba(55,82,91,0.04); box-shadow: 0 8px 20px rgba(2,6,23,0.03); }
  .why-ico img { width:32px; height:32px; display:block; }

  .why-text h5 { margin:0 0 6px; font-size:18px; color:#24323a; font-weight:700; }
  .why-text p { margin:0; color:#6b7378; font-size:15px; line-height:1.7; }

  .btn-why-buy {
    display:inline-block;
    background:#facc15;
    color:#111;
    padding:12px 22px;
    border-radius:10px;
    font-weight:700;
    text-decoration:none;
    box-shadow: 0 10px 24px rgba(250,204,21,0.12);
    transition: transform .12s ease, background .12s ease;
  }
  .btn-why-buy:hover { transform: translateY(-3px); background:#eab308; }

  /* Responsive tweaks */
  @media (max-width: 991px) {
    .why-buy-section { padding:44px 0; }
    .why-head { font-size:28px; }
    .why-scribble { left:2%; top:6%; width:100%; }
    .why-play { width:64px; height:64px; font-size:22px; }
  }
  @media (max-width: 575px) {
    .why-photo { border-radius:10px; }
    .why-item { gap:12px; }
    .why-ico { width:48px; height:48px; }
    .why-ico img { width:24px; height:24px; }
    .why-head { font-size:22px; }
    .btn-why-buy { padding:10px 18px; }
  }

  .park-pricing-section { padding: 72px 0; background:#fff; font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, Arial; color:#24323a; }
  .muted-small { color:#bfc9d1; font-size:13px; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px; }
  .pricing-head { font-size:36px; margin:0 0 12px; font-weight:700; color:#263238; }
  .pricing-lead { color:#6b7378; margin-bottom:20px; max-width:340px; }

  .btn-primary-cta {
    display:inline-block;
    background:#facc15;
    color:#111;
    padding:12px 20px;
    border-radius:10px;
    font-weight:700;
    text-decoration:none;
    box-shadow: 0 10px 24px rgba(250,204,21,0.12);
  }
  .btn-primary-cta:hover { background:#eab308; transform: translateY(-2px); }

  /* Price card base */
  .price-card {
    background:#fff;
    border-radius:12px;
    padding:28px;
    height:100%;
    box-shadow: 0 30px 60px rgba(2,6,23,0.06);
    display:flex;
    flex-direction:column;
    justify-content:space-between;
  }

  .price-top { margin-bottom:18px; }
  .price-amount { font-size:42px; font-weight:700; color:#263238; display:flex; align-items:baseline; gap:8px; }
  .price-amount .cur { font-size:18px; font-weight:600; color:#6b7378; margin-right:6px; }
  .price-amount .amt { font-size:48px; letter-spacing: -1px; }

  .price-title { color:#24323a; font-weight:600; margin-top:6px; font-size:16px; }

  .price-features { list-style:none; padding:0; margin:12px 0 18px; display:block; }
  .price-features li { display:flex; align-items:flex-start; gap:12px; margin-bottom:12px; color:#47585a; font-size:15px; line-height:1.6; }
  .price-features li .tick, .price-features li .cross {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:30px;
    height:30px;
    border-radius:50%;
    font-weight:700;
  }
  .price-features li .tick {
    background:#0b0b0b;
    color:#facc15;
    box-shadow: 0 8px 20px rgba(16,24,40,0.06) inset;
  }
  .price-features li .cross {
    background:#fceaea;
    color:#ef6b6b;
  }
  .price-features li.muted { color:#a6adb3; }

  .price-card-featured { border:1px solid rgba(250,204,21,0.06); }
  .price-card-muted { opacity:0.92; }

  .price-cta-wrap { margin-top:6px; }
  .btn-cta {
    display:inline-block;
    background:#facc15;
    color:#111;
    padding:12px 22px;
    border-radius:10px;
    font-weight:700;
    text-decoration:none;
    box-shadow: 0 10px 24px rgba(250,204,21,0.12);
  }
  .btn-cta:hover { background:#eab308; transform: translateY(-2px); }
  .btn-muted { background:#f3f4f6; color:#9aa3ad; box-shadow:none; cursor:not-allowed; pointer-events:none; }

  /* responsive */
  @media (max-width: 991px) {
    .park-pricing-section { padding:44px 0; }
    .pricing-head { font-size:30px; }
  }
  @media (max-width: 575px) {
    .price-amount .amt { font-size:36px; }
    .price-card { padding:18px; }
    .btn-primary-cta { margin-top:12px; display:inline-block; }
  }

  .park-faq-section { padding: 64px 0 84px; background:#f7f8fb; color:#24323a; font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, Arial; }
  .muted-small { text-transform:uppercase; color:#bfc9d1; font-size:13px; letter-spacing:1px; margin-bottom:8px; }
  .faq-head { font-size:36px; color:#263238; font-weight:700; margin-bottom:28px; line-height:1.12; }

  .faq-list { max-width: 920px; margin: 0 auto; display:flex; flex-direction:column; gap:20px; }
  .faq-item { background:transparent; border-radius:12px; }

  .faq-q {
    width:100%;
    display:flex;
    align-items:center;
    gap:16px;
    padding:20px 22px;
    background:#fff;
    border-radius:12px;
    border: 1px solid rgba(21,27,33,0.03);
    box-shadow: 0 22px 44px rgba(2,6,23,0.04);
    cursor:pointer;
    font-size:16px;
    color:#24323a;
    text-align:left;
    transition: box-shadow .18s ease, transform .12s ease;
    outline: none;
  }
  .faq-q:focus { box-shadow: 0 28px 60px rgba(2,6,23,0.08); transform: translateY(-2px); }

  .faq-q .chev {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:28px;
    height:28px;
    min-width:28px;
    border-radius:50%;
    background: #fff;
    color: #facc15;
    font-weight:700;
    transform: rotate(0deg);
    transition: transform .24s ease;
    font-size:16px;
  }
  .faq-q[aria-expanded="true"] .chev { transform: rotate(180deg); }

  .faq-q .q-text { font-weight:600; font-size:18px; color:#24323a; }

  .faq-a {
    background: transparent;
    padding: 16px 26px 22px 66px;
    margin-top:8px;
    color:#58636a;
    line-height:1.8;
    font-size:15px;
    border-radius:8px;
  }

  /* small screens */
  @media (max-width: 767px) {
    .faq-head { font-size:28px; padding:0 12px; }
    .faq-q { padding:16px 18px; }
    .faq-a { padding:12px 18px 16px 54px; }
  }
  </style>
</head>
<body>

  <!-- Hero / Park Tag -->
  <section class="park-hero">
    <div class="container">
      <div class="row align-items-center gx-5">

        <!-- Left: Heading + text + CTA -->
        <div class="col-lg-7">
          <h1>
            Allow people to contact you <br />
            incase of any issue with <span class="highlight">your car</span>
          </h1>

          <p class="lead">
            Your Phone number is not shared, and Any one with a Smart phone can contact you for any issues with your parked vehicle.
          </p>

          <button class="btn-accent" onclick="location.href='carbikepark.php'">Get Started</button>
        </div>

        <!-- Right: visual QR card -->
        <div class="col-lg-5 park-visual">
          <div class="park-card">
            <!-- replace path with your actual image -->
            <img src="images/park-tag.png" alt="Park Tag QR">
          </div>

          <!-- yellow circular play -->
          <div class="play-overlay" title="Play demo" onclick="openPlayDemo()">
            <i class="fa-solid fa-play"></i>
          </div>
        </div>
      </div>
    </div>
  </section><br><br>

  <section class="ngf-features-section">
  <div class="container">

    <!-- small icons row -->
    <div class="row justify-content-center feature-icons-row text-center mb-5">
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-solid fa-video"></i></div>
        <div class="fi-label">Masked Video Calls</div>
      </div>
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-solid fa-phone-volume"></i></div>
        <div class="fi-label">Masked Audio Calls</div>
      </div>
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-brands fa-whatsapp"></i></div>
        <div class="fi-label">WhatsApp Notifications</div>
      </div>
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-solid fa-house"></i></div>
        <div class="fi-label">Society Management</div>
      </div>
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-solid fa-toggle-on"></i></div>
        <div class="fi-label">Manage Anytime</div>
      </div>
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-solid fa-location-dot"></i></div>
        <div class="fi-label">Location Tracking</div>
      </div>
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-solid fa-sms"></i></div>
        <div class="fi-label">Offline SMS Available</div>
      </div>
      <div class="col-6 col-sm-4 col-md-2 mb-3">
        <div class="fi"><i class="fa-solid fa-envelope"></i></div>
        <div class="fi-label">Live Support Always</div>
      </div>
    </div>

    <!-- headline -->
    <div class="row">
      <div class="col-12 text-center mb-5">
        <div class="small-muted">WHY NAH44 PARKING TAG IS BEST?</div>
        <h2 class="feature-head">One Parking tag for all your car<br>Parking issues.</h2>
      </div>
    </div>

    <!-- three feature cards row -->
    <div class="row gx-4 gy-4 align-items-stretch">
      <div class="col-lg-4">
        <div class="feature-card feature-card-highlight">
          <div class="feature-ico"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2l3 6 6 .5-4.5 3.5L19 19l-7-4-7 4 1.5-6L2 8.5 8 8 12 2z" fill="#facc15"/></svg></div>
          <h5>Works Autmatic with privacy</h5>
          <p>Masked Audio and Video call, With WhatsApp messages — contact without exposing your number.</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="feature-card">
          <div class="feature-ico"><i class="fa-solid fa-hand-holding-dollar"></i></div>
          <h5>Works for Societies</h5>
          <p>When you visit a Society using NAH44, you don't need to wait — streamlined check-ins and calls.</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="feature-card">
          <div class="feature-ico"><i class="fa-solid fa-shield-check"></i></div>
          <h5>Manage tags on the GO</h5>
          <p>Manage your Tags from the APP — enable/disable calls and tags, right from your phone.</p>
        </div>
      </div>
    </div>

  </div> <!-- /container -->
</section>

<section class="park-features-replica">
  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left image -->
      <div class="col-lg-4">
        <div class="large-photo">
          <img src="images/park-left.jpg" alt="Park Tag - Hand" />
        </div>
      </div>

      <!-- Middle stacked images -->
      <div class="col-lg-4">
        <div class="stack-photos">
          <div class="stack-top">
            <img src="images/park-top.jpg" alt="Park Tag - top" />
          </div>
          <div class="stack-mid">
            <img src="images/park-mid.jpg" alt="Park Tag - mid" />
            <!-- decorative arrow (SVG) -->
            <svg class="stack-arrow" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M6 24C18 10 38 6 54 8" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round"/>
            </svg>
          </div>
          <div class="stack-card">
            <img src="images/park-card.png" alt="Park Tag Card" />
          </div>
        </div>
      </div>

      <!-- Right text + bullets -->
      <div class="col-lg-4">
        <div class="feature-copy">
          <h3 class="ft-title">Simple, Elegant Design</h3>
          <p class="ft-lead">The Tag will help you keep your vehicle out of danger while its in parking. Anyone getting bothered will be able to contact you easily.</p>

          <ul class="ft-list">
            <li><span class="chk">✔</span> You will receive Masked Call, WhatsApp, and SMS. when your parked vehicle is creating issue.</li>
            <li><span class="chk">✔</span> Your Phone Number is MASKED.</li>
            <li><span class="chk">✔</span> You can Add Emergency contact Number. so people can contact your family incase of any accidents.</li>
            <li><span class="chk">✔</span> Anyone can scan using camera, Paytm, so no special APP is needed</li>
            <li><span class="chk">✔</span> It is a One time purchase.</li>
          </ul>

          <button class="btn-park-cta" onclick="location.href='carbikepark.php'">Learn More</button>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="ngf-testimonials-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="muted-small">HAPPY CUSTOMERS</div>
      <h2 class="testi-head">
        Don't take our word for it. See what<br>customers are saying about us.
      </h2>
    </div>

    <div class="row">
      <!-- Card 1 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <blockquote class="testi-quote">
            “User-Friendly Interface: The interface is intuitive and easy to navigate, making it simple for users to access and update their information.”
          </blockquote>
          <div class="testi-author">
            <img src="images/testi1.jpg" alt="Rahul" class="testi-avatar">
            <div class="testi-meta">
              <div class="testi-name">Rahul</div>
              <div class="testi-role">Amazon Customer</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <blockquote class="testi-quote">
            “Sleek Design: The design of the NFC smart business card is sleek and professional, leaving a positive impression on recipients.”
          </blockquote>
          <div class="testi-author">
            <img src="images/testi2.jpg" alt="Zahra" class="testi-avatar">
            <div class="testi-meta">
              <div class="testi-name">Zahra</div>
              <div class="testi-role">Scotty Tag</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <blockquote class="testi-quote">
            “Versatile Functionality: The NFC technology allows for versatile functionality, such as sharing contact info or linking websites.”
          </blockquote>
          <div class="testi-author">
            <img src="images/testi3.jpg" alt="Rizvi" class="testi-avatar">
            <div class="testi-meta">
              <div class="testi-name">Rizvi</div>
              <div class="testi-role">From Google</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <blockquote class="testi-quote">
            “Reliable Support: The support team was quick to help and ensured everything worked smoothly.”
          </blockquote>
          <div class="testi-author">
            <img src="images/testi4.jpg" alt="Sonal" class="testi-avatar">
            <div class="testi-meta">
              <div class="testi-name">Sonal</div>
              <div class="testi-role">Happy User</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <blockquote class="testi-quote">
            “Easy to use: Instant setup and the masked calls feature gives peace of mind.”
          </blockquote>
          <div class="testi-author">
            <img src="images/testi5.jpg" alt="Anil" class="testi-avatar">
            <div class="testi-meta">
              <div class="testi-name">Anil</div>
              <div class="testi-role">City Driver</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <blockquote class="testi-quote">
            “Great Value: One-time purchase and no special app needed. Works with any phone camera.”
          </blockquote>
          <div class="testi-author">
            <img src="images/testi6.jpg" alt="Priya" class="testi-avatar">
            <div class="testi-meta">
              <div class="testi-name">Priya</div>
              <div class="testi-role">Park Tag User</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="park-replica-section">
  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left: white copy card -->
      <div class="col-lg-5">
        <div class="info-card">
          <h3 class="info-title">Masked Audio, Video Calls.<br>SMS+WhatsApp and More.</h3>
          <p class="info-lead">
            Allow people to reach you in case of any issue with your vehicle. Add emergency contact details too.
          </p>

          <ul class="info-list">
            <li><span class="dot">●</span> Auto detect vehicle details on scan.</li>
            <li><span class="dot">●</span> Masked voice calls & WhatsApp notifications.</li>
            <li><span class="dot">●</span> Emergency contact help in case of accidents.</li>
            <li><span class="dot">●</span> Works with camera/QR — no special app required.</li>
          </ul>

          <a class="info-cta" href="carbikepark.php">Buy Now ➜</a>
        </div>
      </div>

      <!-- Right: phone mockup with annotations -->
      <div class="col-lg-7">
        <div class="phone-wrap">
          <!-- phone image (replace src) -->
          <img class="phone-mock" src="images/phone-mockup.png" alt="Phone mockup">

          <!-- annotation boxes (positioned absolutely) -->
          <div class="anno a1">
            <div class="anno-text">SMS, WhatsApp and APP Notification</div>
            <div class="anno-dot"></div>
          </div>

          <div class="anno a2">
            <div class="anno-text">Masked Voice Call.</div>
            <div class="anno-dot"></div>
          </div>

          <div class="anno a3">
            <div class="anno-text">Emergency Contact Help</div>
            <div class="anno-dot"></div>
          </div>

          <div class="anno a4">
            <div class="anno-text">Multi Indian Language</div>
            <div class="anno-dot"></div>
          </div>

          <!-- yellow brush behind phone (decorative) -->
          <svg class="yellow-splash" viewBox="0 0 200 200" aria-hidden="true">
            <path d="M0,120 C40,100 120,40 200,60 L200,200 L0,200 Z" fill="#facc15" opacity="0.95"/>
          </svg>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="park-callout-section">
  <div class="container">
    <div class="row gy-4 align-items-center">
      <!-- Left: stacked images (arrow/circle decoration is decorative SVG) -->
      <div class="col-lg-7">
        <div class="callout-images">
          <div class="call-top">
            <img src="images/park-top.jpg" alt="park top" />
          </div>

          <div class="call-mid">
            <img src="images/park-mid.jpg" alt="park mid" />
            <!-- white arrow/brush decorative element (SVG) -->
            <svg class="call-arrow" viewBox="0 0 200 120" aria-hidden="true">
              <path d="M10 10 C60 40 110 40 160 10" fill="none" stroke="#ffffff" stroke-width="18" stroke-linecap="round" stroke-linejoin="round" opacity="0.98"/>
              <path d="M154 6 L168 12 L160 20" fill="#fff"/>
            </svg>
            <!-- white circle scribble around QR (SVG simplified) -->
            <svg class="call-circle" viewBox="0 0 220 120" aria-hidden="true">
              <path d="M18 80 C50 22 170 24 200 70" fill="none" stroke="#ffffff" stroke-width="14" stroke-linecap="round" stroke-linejoin="round" opacity="0.98"/>
            </svg>
          </div>

          <div class="call-card">
            <img src="images/park-card.png" alt="park card" />
          </div>
        </div>
      </div>

      <!-- Right: floating info card -->
      <div class="col-lg-5">
        <div class="info-float-wrap">
          <div class="info-float-card">
            <h3>No Need to leave your <br>Number on the dashboard</h3>
            <p>Use NAH44 Car Parking tag — using this tag people can reach you with privacy.</p>
            <a class="btn-buy" href="carbikepark.php">Buy Now ➜</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="park-manage-replica">
  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left: floating white card (callout) -->
      <div class="col-lg-5 order-lg-1 order-2">
        <div class="manage-card-wrap">
          <div class="manage-card">
            <h3>Manage your tag from the<br>APP</h3>
            <p class="muted">
              Enable Calls, WhatsApp and more from the APP, check location, notifications and more.
            </p>
            <a class="manage-cta" href="carbikepark.php">Buy Now ➜</a>
          </div>
        </div>
      </div>

      <!-- Right: phone mockup with annotations + small park card -->
      <div class="col-lg-7 order-lg-2 order-1">
        <div class="manage-phone-wrap">
          <!-- decorative light bg panel -->
          <div class="manage-bg-panel"></div>

          <!-- phone mockup -->
          <img src="images/phone-mockup-2.png" alt="App mockup" class="manage-phone">

          <!-- small QR card under phone (like screenshot) -->
          <img src="images/park-card.png" alt="Park card" class="manage-small-card">

          <!-- annotation labels (right side) -->
          <div class="anno-list">
            <div class="anno-item" style="--y:8%;">Disable/Enable Calls anytime</div>
            <div class="anno-item" style="--y:22%;">Pause and enable the tag</div>
            <div class="anno-item" style="--y:34%;">Add secondary Number</div>
            <div class="anno-item" style="--y:46%;">Emergency Contact Details</div>
            <div class="anno-item" style="--y:60%;">WhatsApp Notifications Enable</div>
            <div class="anno-item" style="--y:72%;">Disable Call Masking</div>
            <div class="anno-item" style="--y:84%;">Upload Vehicle Documents</div>
            <div class="anno-item" style="--y:92%;">Enable Video Calls</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="why-buy-section">
  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left: large photo with scribble and play overlay -->
      <div class="col-lg-6">
        <div class="why-photo-wrap">
          <img src="images/park-big.jpg" alt="Park Tag on dashboard" class="why-photo">

          <!-- white scribble / circle SVG (decorative) -->
          <svg class="why-scribble" viewBox="0 0 600 400" aria-hidden="true" focusable="false">
            <path d="M40 220 C110 40 490 40 560 220" fill="none" stroke="#ffffff" stroke-width="22" stroke-linecap="round" stroke-linejoin="round" opacity="0.98"/>
            <path d="M520 200 L544 216 L532 232" fill="#fff"/>
          </svg>

          <!-- yellow circular play overlay (calls openPlayDemo()) -->
          <button class="why-play" aria-label="Play demo" onclick="openPlayDemo()">
            <i class="fa-solid fa-play"></i>
          </button>
        </div>
      </div>

      <!-- Right: 3 reasons list -->
      <div class="col-lg-6">
        <div class="why-copy">
          <div class="muted-small">HOW IT WORKS?</div>
          <h2 class="why-head">Here are 3 reasons why<br>you should buy this.</h2>

          <div class="why-list">
            <div class="why-item">
              <div class="why-ico"><img src="images/icon-shield.svg" alt="" aria-hidden="true"></div>
              <div class="why-text">
                <h5>ONE Time Purchase</h5>
                <p>Buy once for a lifetime peace of mind — all basic services remain free forever.</p>
              </div>
            </div>

            <div class="why-item">
              <div class="why-ico"><img src="images/icon-truck.svg" alt="" aria-hidden="true"></div>
              <div class="why-text">
                <h5>Free Shipping, Live Support</h5>
                <p>We ship orders quickly and provide live WhatsApp support whenever you need help.</p>
              </div>
            </div>

            <div class="why-item">
              <div class="why-ico"><img src="images/icon-refresh.svg" alt="" aria-hidden="true"></div>
              <div class="why-text">
                <h5>Always up to date</h5>
                <p>Tags are kept updated from the cloud — your past tags receive improvements automatically.</p>
              </div>
            </div>
          </div>

          <a class="btn-why-buy" href="carbikepark.php">Buy Now ➜</a>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="park-pricing-section">
  <div class="container">
    <div class="row align-items-start gy-4">

      <!-- Left: Heading + CTA -->
      <div class="col-lg-4">
        <div class="pricing-intro">
          <div class="muted-small">OUR PRICING</div>
          <h2 class="pricing-head">ONE TIME Purchase</h2>
          <p class="pricing-lead">Enjoy a <strong>free replacement</strong> in case of any issue.</p>
          <a href="carbikepark.php" class="btn-primary-cta">Buy Now</a>
        </div>
      </div>

      <!-- Right: Pricing cards -->
      <div class="col-lg-8">
        <div class="row gx-4">

          <!-- Card: NAH44 -->
          <div class="col-md-6 mb-4">
            <div class="price-card reveal-init price-card-featured">
              <div class="price-top">
                <div class="price-amount"><span class="cur">Rs</span> <span class="amt">499</span></div>
                <div class="price-title">NAH44 Car Parking Tag</div>
              </div>

              <ul class="price-features">
                <li><span class="tick">✔</span> Masked Audio, Video Calls</li>
                <li><span class="tick">✔</span> SMS and WhatsApp Notification</li>
                <li><span class="tick">✔</span> Durable, Great Quality Tag</li>
                <li><span class="tick">✔</span> 5 Star Rated Service</li>
                <li><span class="tick">✔</span> Live <strong>Support Always</strong></li>
              </ul>

              <div class="price-cta-wrap">
                <a class="btn-cta" href="carbikepark.php">Buy Now</a>
              </div>
            </div>
          </div>

          <!-- Card: Other (competitor) -->
          <div class="col-md-6 mb-4">
            <div class="price-card reveal-init price-card-muted">
              <div class="price-top">
                <div class="price-amount"><span class="cur">Rs</span> <span class="amt">699</span></div>
                <div class="price-title">Other Parking tags</div>
              </div>

              <ul class="price-features">
                <li class="muted"><span class="cross">✖</span> Masked Audio, Video Calls</li>
                <li class="muted"><span class="cross">✖</span> SMS and WhatsApp Notification</li>
                <li class="muted"><span class="cross">✖</span> Durable, Great Quality Tag</li>
                <li class="muted"><span class="cross">✖</span> 5 Star Rated Service</li>
                <li class="muted"><span class="cross">✖</span> Live <strong>Support Always</strong></li>
              </ul>

              <div class="price-cta-wrap">
                <a class="btn-cta btn-muted" href="javascript:void(0)"></a>
              </div>
            </div>
          </div>

        </div> <!-- inner row -->
      </div> <!-- right col -->

    </div>
  </div>
</section>

<section class="park-faq-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="muted-small">FAQ</div>
      <h2 class="faq-head">If you don't see an answer to your question, you<br>can send us an email from our contact form.</h2>
    </div>

    <div class="faq-list" role="list">
      <!-- FAQ item template -->
      <div class="faq-item" data-open="false">
        <button class="faq-q" aria-expanded="false" aria-controls="faq1" id="faq1-btn">
          <span class="chev">▾</span>
          <span class="q-text">Is this one time payment ?</span>
        </button>
        <div id="faq1" class="faq-a" role="region" aria-labelledby="faq1-btn" hidden>
          <p>Yes — NAH44 parking tag is a one-time purchase. Basic services and support remain free.</p>
        </div>
      </div>

      <div class="faq-item" data-open="false">
        <button class="faq-q" aria-expanded="false" aria-controls="faq2" id="faq2-btn">
          <span class="chev">▾</span>
          <span class="q-text">Can i change number later?</span>
        </button>
        <div id="faq2" class="faq-a" role="region" aria-labelledby="faq2-btn" hidden>
          <p>Yes — you can update or change your contact number from the app or dashboard at any time.</p>
        </div>
      </div>

      <div class="faq-item" data-open="false">
        <button class="faq-q" aria-expanded="false" aria-controls="faq3" id="faq3-btn">
          <span class="chev">▾</span>
          <span class="q-text">Can i use 2 tags on different vehicles ?</span>
        </button>
        <div id="faq3" class="faq-a" role="region" aria-labelledby="faq3-btn" hidden>
          <p>Yes — each tag has its own unique ID and can be assigned to different vehicles. Manage them individually.</p>
        </div>
      </div>

      <div class="faq-item" data-open="false">
        <button class="faq-q" aria-expanded="false" aria-controls="faq4" id="faq4-btn">
          <span class="chev">▾</span>
          <span class="q-text">What is the cost of NAH44 tags ?</span>
        </button>
        <div id="faq4" class="faq-a" role="region" aria-labelledby="faq4-btn" hidden>
          <p>Our current price for the NAH44 Car Parking Tag is ₹499. Shipping and offers may vary; please check the buy page for latest details.</p>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- WhatsApp Floating -->
  <a href="https://wa.me/919032677853" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp" style="position:fixed; right:18px; bottom:18px; width:54px; height:54px; border-radius:50%; background:#25D366; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 22px rgba(0,0,0,0.18); color:#fff; font-size:22px; z-index: 9999;">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // small demo handler for the play button
    function openPlayDemo() {
      // open a modal or play a video; for now a simple demo alert
      // replace with your video/modal behaviour if needed
      alert('Demo: scan the QR to contact vehicle owner.');
    }
  </script>
</body>
</html>
