@extends('layout')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--p:#0ea5e9;--d:#0f172a;--t:#64748b;--bg:#f8fafc;}
body{background:var(--bg)}
.hero{display:grid;grid-template-columns:1.2fr .8fr;gap:40px;align-items:center;margin-bottom:60px}
.badge{display:inline-block;background:#e0f2fe;color:#0284c7;padding:8px 16px;border-radius:50px;font-weight:600}
h1{font-size:52px;color:var(--d);margin:18px 0}h1 span{color:var(--p)}
.lead{color:var(--t);line-height:1.8}
.profile{background:#fff;padding:30px;border-radius:24px;text-align:center;box-shadow:0 10px 25px rgba(0,0,0,.06)}
.profile img{width:260px;height:320px;object-fit:cover;border-radius:24px}
.info{margin-top:20px;text-align:left}.info p{margin:8px 0;color:var(--t)}
.section{margin:60px 0}
.title{font-size:34px;color:var(--d)}
.subtitle{color:var(--t);margin-bottom:25px}
.skill{background:#fff;padding:18px 22px;border-radius:18px;margin-bottom:18px}
.row{display:flex;justify-content:space-between;font-weight:600;margin-bottom:8px}
.bar{height:10px;background:#e2e8f0;border-radius:20px;overflow:hidden}
.fill{height:100%;background:linear-gradient(90deg,#38bdf8,#2563eb)}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.card{background:#fff;border-radius:20px;padding:28px;text-align:center;transition:.25s}
.card:hover{transform:translateY(-6px)}
.card i{font-size:42px;color:var(--p)}
.timeline{border-left:3px solid var(--p);padding-left:28px}
.item{position:relative;margin-bottom:28px}
.item:before{content:"";position:absolute;left:-36px;top:4px;width:14px;height:14px;border-radius:50%;background:var(--p)}
.cta{margin-top:60px;background:linear-gradient(135deg,#0ea5e9,#2563eb);color:#fff;padding:50px;border-radius:24px;text-align:center}
.cta a{display:inline-block;margin-top:16px;background:#fff;color:#2563eb;padding:12px 26px;border-radius:12px;text-decoration:none;font-weight:700}
@media(max-width:900px){.hero{grid-template-columns:1fr}.cards{grid-template-columns:1fr}}
</style>

<div class="hero">
<div>
<span class="badge">PROFESSIONAL SKILLS</span>
<h1>Keahlian <span>Saya</span></h1>
<p class="lead">Saya berfokus pada Graphic Design, Web Development, dan Digital Printing. Kombinasi kemampuan teknis dan kreativitas membantu saya menghasilkan desain yang menarik sekaligus solusi digital yang fungsional.</p>
</div>
<div class="profile">
<img src="{{ asset('img/luay.jpg') }}">
<div class="info">
<p><strong>Nama</strong> : Muhammad Luay Zuhad</p>
<p><strong>Profesi</strong> : Graphic Designer & Web Developer</p>
<p><strong>Pengalaman</strong> : 3+ Tahun</p>
</div>
</div>
</div>

<div class="section">
<div class="title">Software & Teknologi</div>
<p class="subtitle">Tingkat penguasaan berdasarkan pengalaman kerja dan proyek.</p>

<div class="skill"><div class="row"><span>Adobe Photoshop</span><span>95%</span></div><div class="bar"><div class="fill" style="width:95%"></div></div></div>
<div class="skill"><div class="row"><span>Adobe Illustrator</span><span>90%</span></div><div class="bar"><div class="fill" style="width:90%"></div></div></div>
<div class="skill"><div class="row"><span>CorelDRAW</span><span>90%</span></div><div class="bar"><div class="fill" style="width:90%"></div></div></div>
<div class="skill"><div class="row"><span>Figma</span><span>80%</span></div><div class="bar"><div class="fill" style="width:80%"></div></div></div>
<div class="skill"><div class="row"><span>Laravel</span><span>90%</span></div><div class="bar"><div class="fill" style="width:90%"></div></div></div>
<div class="skill"><div class="row"><span>PHP & MySQL</span><span>88%</span></div><div class="bar"><div class="fill" style="width:88%"></div></div></div>
</div>

<div class="section">
<div class="title">Bidang Keahlian</div>
<div class="cards">
<div class="card"><i class="bi bi-palette"></i><h3>Graphic Design</h3><p>Logo, branding, banner, packaging, media promosi, dan konten sosial media.</p></div>
<div class="card"><i class="bi bi-code-slash"></i><h3>Web Development</h3><p>Laravel, PHP, HTML, CSS, JavaScript, Bootstrap, dan MySQL.</p></div>
<div class="card"><i class="bi bi-printer"></i><h3>Digital Printing</h3><p>Persiapan file cetak, produksi, dan quality control hasil desain.</p></div>
</div>
</div>

<div class="section">
<div class="title">Perjalanan</div>
<div class="timeline">
<div class="item"><h3>2022</h3><p>Memulai karier sebagai Graphic Designer di perusahaan Digital Printing.</p></div>
<div class="item"><h3>2026</h3><p>Lulus S1 Teknik Informatika dan mengembangkan sistem berbasis web menggunakan Laravel.</p></div>
<div class="item"><h3>Sekarang</h3><p>Menerima proyek desain grafis dan web development secara freelance.</p></div>
</div>
</div>

<div class="cta">
<h2>Mari Bangun Proyek Bersama</h2>
<p>Saya siap membantu kebutuhan desain visual maupun pengembangan website Anda.</p>
<a href="/contact">Hubungi Saya</a>
</div>

@endsection