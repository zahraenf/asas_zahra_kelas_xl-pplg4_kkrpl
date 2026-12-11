<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tentang Pembuat - PPLG</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}
body{background:#ffe4ec;min-height:100vh;overflow-x:hidden}

/* NAVBAR */
.navbar{
  background:#ffd6e2;display:flex;align-items:center;
  padding:12px 40px;gap:30px
}
.logo{display:flex;align-items:center;gap:10px;font-weight:900;font-size:16px;line-height:1.1}
.logo .icon{font-size:22px;text-align:center}
.logo small{font-size:10px;letter-spacing:2px}
.navbar a{text-decoration:none;color:#666;font-size:14px;font-weight:600}
.navbar a.active{background:#ff8fb1;color:white;padding:8px 18px;border-radius:20px}

/* JUDUL */
.wrap{max-width:1000px;margin:38px auto;padding:0 24px;position:relative;z-index:2}
.wrap h1{font-size:34px;display:flex;align-items:center;gap:14px}
.wrap h1::before{content:'';width:6px;height:38px;background:#ff5c8a;border-radius:10px;display:block}

/* CARD */
.card{
  background:white;border-radius:18px;padding:26px;margin-top:26px;
  display:flex;gap:30px;box-shadow:0 10px 30px rgba(255,92,138,.12)
}
.foto{width:310px;border-radius:14px;overflow:hidden;flex-shrink:0;background:#ffc9da}
.foto img{width:100%;height:100%;object-fit:cover;display:block}
.info{flex:1;padding-top:6px}
.row{display:flex;gap:10px;align-items:center;margin-bottom:16px;font-size:17px}
.row b{width:95px}
.row span{color:#444}
.icon{width:28px;text-align:center}
hr{border:none;border-top:1px solid #eee;margin:20px 0}
.info h3{font-size:18px;margin-bottom:10px}
.info p{color:#555;line-height:1.7;font-size:15px;max-width:520px}
.sosmed{display:flex;gap:16px;margin-top:24px}
.sosmed a{
  width:44px;height:44px;background:#ffd6e2;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  text-decoration:none;font-size:18px
}

/* OMBAK BAWAH */
.ombak{position:fixed;left:0;right:0;bottom:0;height:110px;pointer-events:none}
.ombak svg{width:100%;height:100%;display:block}
.hati{position:fixed;right:28px;bottom:24px;font-size:26px;color:#ff5c8a;z-index:3}

/* HP */
@media(max-width:700px){
  .navbar{flex-wrap:wrap;padding:12px 18px;gap:14px}
  .card{flex-direction:column;padding:18px}
  .foto{width:100%;height:340px}
}
</style>
</head>
<body>

<div class="navbar">
  <div class="logo">
    <div class="icon">💻<br><small>PPLG</small></div>
    <div>Profil Jurusan PPLG</div>
  </div>
  <a href="/dashboard">Dashboard</a>
  <a href="/data-guru">Data Guru</a>
  <a href="/profil" class="active">Profil</a>
</div>

<div class="wrap">
  <h1>Tentang Pembuat</h1>

  <div class="card">
    <div class="foto">
      <!-- FOTO ZAHRA DI SINI, ZAHRA! -->
      <img src="/images/zahra.jpg" alt="Foto Pembuat">
    </div>

    <div class="info">
      <div class="row"><span class="icon">👤</span><b>Nama</b><span>: Zahra nur pebrianti</span></div>
      <div class="row"><span class="icon">🗓️</span><b>Kelas</b><span>: XI PPLG 4</span></div>
      <div class="row"><span class="icon">🏫</span><b>Jurusan</b><span>: PPLG</span></div>
      <hr>
      <h3>📄 Informasi Singkat</h3>
      <p>
        Saya adalah siswi SMK yang sedang belajar di jurusan PPLG,
        dengan minat pada pengembangan perangkat lunak dan dan gim.
      </p>
      <div class="sosmed">
        <a href="#">✉️</a>
        <a href="#">📷</a>
        <a href="#">▶️</a>
        <a href="#">🌐</a>
      </div>
    </div>
  </div>
</div>

<div class="ombak">
  <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
    <path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="#ffc9da"/>
    <path d="M0,80 C360,130 720,30 1080,80 C1260,105 1380,95 1440,80 L1440,120 L0,120 Z" fill="#ff8fb1" opacity="0.7"/>
  </svg>
</div>
<div class="hati">♡</div>

</body>
</html><?php /**PATH C:\laragon\www\projek-zahra-laravel13\resources\views/profil.blade.php ENDPATH**/ ?>