@extends('layout')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--p:#0ea5e9;--d:#0f172a;--g:#64748b;--bg:#f8fafc;}
*{box-sizing:border-box}
body{background:var(--bg)}
.hero{display:grid;grid-template-columns:1.2fr .8fr;gap:60px;align-items:center;padding:40px 0 70px}
.badge{display:inline-block;background:#e0f2fe;color:#0284c7;padding:8px 16px;border-radius:99px;font-weight:600}
.hero h1{font-size:60px;line-height:1.1;margin:18px 0;color:var(--d)}
.hero h1 span{color:var(--p)}
.hero p{color:var(--g);line-height:1.8}
.actions{display:flex;gap:16px;margin-top:28px;flex-wrap:wrap}
.btn{padding:14px 26px;border-radius:12px;text-decoration:none;font-weight:600;transition:.25s}
.primary{background:var(--p);color:#fff}.primary:hover{transform:translateY(-3px)}
.secondary{border:1px solid var(--p);color:var(--p)}
.photo{position:relative;text-align:center}
.photo img{width:330px;height:430px;object-fit:cover;border-radius:28px;box-shadow:0 20px 45px rgba(0,0,0,.15)}
.float{position:absolute;bottom:20px;left:-15px;background:#fff;padding:16px 20px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.08)}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin:25px 0 70px}
.stat{background:#fff;padding:28px;border-radius:18px;text-align:center}
.stat i{font-size:28px;color:var(--p)} .stat h2{margin:10px 0;color:var(--p)}
h2{font-size:38px;color:var(--d);margin-bottom:10px}.sub{color:var(--g);margin-bottom:30px}
.skills,.services,.projects{display:grid;gap:24px}
.skills{grid-template-columns:repeat(6,1fr)}
.skill,.service,.project{background:#fff;border-radius:18px;padding:22px;text-align:center;transition:.25s}
.skill:hover,.service:hover,.project:hover{transform:translateY(-6px)}
.skill img{width:52px;height:52px;object-fit:contain}
.services{grid-template-columns:repeat(3,1fr);margin-top:60px}
.service i{font-size:40px;color:var(--p)}
.projects{grid-template-columns:repeat(3,1fr);margin-top:20px}
.project{padding:0;overflow:hidden}
.project img{width:100%;height:220px;object-fit:cover}
.project .c{padding:20px;text-align:left}
.cta{margin:80px 0;background:linear-gradient(135deg,#0ea5e9,#2563eb);padding:60px;border-radius:24px;text-align:center;color:#fff}
.cta .btn{background:#fff;color:#2563eb}
@media(max-width:900px){
.hero{grid-template-columns:1fr;text-align:center}.stats,.skills,.services,.projects{grid-template-columns:1fr 1fr}.photo img{width:280px;height:360px}.float{position:static;display:inline-block;margin-top:15px}}
@media(max-width:600px){.stats,.skills,.services,.projects{grid-template-columns:1fr}.hero h1{font-size:42px}}
</style>

<section class="hero">
<div>
<span class="badge">Graphic Designer • Web Developer</span>
<h1>Halo, Saya <span>Muhammad Luay Zuhad</span></h1>
<p>Saya membantu bisnis membangun identitas visual yang kuat sekaligus mengembangkan website modern menggunakan Laravel, PHP, dan MySQL.</p>
<div class="actions">
<a href="/project" class="btn primary">Lihat Portofolio</a>
<a href="/contact" class="btn secondary">Hubungi Saya</a>
</div>
</div>
<div class="photo">
<img src="{{ asset('img/luay.jpg') }}">
<div class="float"><strong>3+ Tahun</strong><br>Graphic Designer</div>
</div>
</section>

<div class="stats">
<div class="stat"><i class="bi bi-clock-history"></i><h2>3+</h2><p>Tahun</p></div>
<div class="stat"><i class="bi bi-brush"></i><h2>200+</h2><p>Desain</p></div>
<div class="stat"><i class="bi bi-code-square"></i><h2>10+</h2><p>Website</p></div>
<div class="stat"><i class="bi bi-emoji-smile"></i><h2>50+</h2><p>Klien</p></div>
</div>

<h2>Keahlian</h2><p class="sub">Tools dan teknologi yang saya gunakan.</p>
<div class="skills">
<div class="skill"><img src="{{ asset('img/ps.jpg') }}"><p>Photoshop</p></div>
<div class="skill"><img src="{{ asset('img/ai.jpg') }}"><p>Illustrator</p></div>
<div class="skill"><img src="{{ asset('img/corel.jpg') }}"><p>CorelDRAW</p></div>
<div class="skill"><img src="{{ asset('img/figma.jpg') }}"><p>Figma</p></div>
<div class="skill"><i class="bi bi-filetype-php" style="font-size:52px;color:#777"></i><p>PHP</p></div>
<div class="skill"><i class="bi bi-database" style="font-size:52px;color:#777"></i><p>MySQL</p></div>
</div>

<div class="services">
<div class="service"><i class="bi bi-palette"></i><h3>Graphic Design</h3><p>Branding, banner, logo, sosial media dan media promosi.</p></div>
<div class="service"><i class="bi bi-code-slash"></i><h3>Web Development</h3><p>Website modern menggunakan Laravel dan Bootstrap.</p></div>
<div class="service"><i class="bi bi-printer"></i><h3>Digital Printing</h3><p>Pengalaman produksi desain siap cetak.</p></div>
</div>

<h2 style="margin-top:70px">Featured Projects</h2>
<div class="projects">
<div class="project"><img src="{{ asset('img/logo.jpg') }}"><div class="c"><h3>Logo Brand</h3><p>Identitas visual modern.</p></div></div>
<div class="project"><img src="{{ asset('img/banner.jpg') }}"><div class="c"><h3>Banner</h3><p>Media promosi perusahaan.</p></div></div>
<div class="project"><img src="{{ asset('img/konten.jpg') }}"><div class="c"><h3>Konten Sosial Media</h3><p>Feed Instagram profesional.</p></div></div>
</div>

<div class="cta">
<h2 style="color:#fff;margin:0">Mari Berkolaborasi</h2>
<p>Saya siap membantu proyek desain maupun pengembangan website Anda.</p>
<a href="/contact" class="btn">Hubungi Saya</a>
</div>
@endsection