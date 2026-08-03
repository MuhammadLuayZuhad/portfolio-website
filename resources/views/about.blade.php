@extends('layout')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
    --primary:#0ea5e9;
    --dark:#0f172a;
    --text:#475569;
    --bg:#f8fafc;
}

body{
    background:var(--bg);
}

.about-hero{
    display:grid;
    grid-template-columns:1.2fr 0.8fr;
    gap:60px;
    align-items:center;
    padding:40px 0 80px;
}

.hero-tag{
    display:inline-block;
    background:#e0f2fe;
    color:#0284c7;
    padding:8px 18px;
    border-radius:50px;
    font-weight:600;
    margin-bottom:20px;
}

.hero-title{
    font-size:56px;
    line-height:1.1;
    color:var(--dark);
    margin-bottom:20px;
}

.hero-title span{
    color:var(--primary);
}

.hero-text{
    color:var(--text);
    line-height:1.8;
    margin-bottom:30px;
}

.hero-btn{
    display:inline-block;
    text-decoration:none;
    background:var(--primary);
    color:#fff;
    padding:14px 28px;
    border-radius:12px;
    transition:.3s;
}

.hero-btn:hover{
    transform:translateY(-3px);
}

.about-image{
    position:relative;
    text-align:center;
}

.about-image img{
    width:320px;
    height:420px;
    object-fit:cover;
    border-radius:30px;
    box-shadow:0 25px 50px rgba(0,0,0,.15);
}

.badge-card{
    position:absolute;
    bottom:20px;
    left:-20px;
    background:#fff;
    padding:16px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.badge-card h3{
    margin:0;
    color:var(--primary);
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin:50px 0;
}

.stat{
    background:#fff;
    border-radius:20px;
    padding:30px;
    text-align:center;
    transition:.3s;
}

.stat:hover{
    transform:translateY(-8px);
}

.stat h2{
    color:var(--primary);
    font-size:40px;
    margin:10px 0;
}

.section-title{
    font-size:40px;
    margin:70px 0 10px;
    color:var(--dark);
}

.section-sub{
    color:#64748b;
    margin-bottom:35px;
}

.services{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

.service{
    background:#fff;
    border-radius:20px;
    padding:35px;
    transition:.3s;
}

.service:hover{
    transform:translateY(-8px);
}

.service i{
    font-size:40px;
    color:var(--primary);
}

.service h3{
    margin:18px 0;
}

.timeline{
    margin-top:60px;
    border-left:3px solid var(--primary);
    padding-left:30px;
}

.timeline-item{
    margin-bottom:35px;
    position:relative;
}

.timeline-item:before{
    content:'';
    position:absolute;
    left:-39px;
    top:5px;
    width:14px;
    height:14px;
    border-radius:50%;
    background:var(--primary);
}

.skills{
    margin-top:50px;
}

.skill{
    margin-bottom:25px;
}

.skill-title{
    display:flex;
    justify-content:space-between;
    margin-bottom:8px;
}

.bar{
    height:10px;
    background:#e2e8f0;
    border-radius:30px;
}

.fill{
    height:100%;
    border-radius:30px;
    background:linear-gradient(90deg,#38bdf8,#2563eb);
}

.cta{
    margin:80px 0;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:#fff;
    padding:60px;
    border-radius:30px;
    text-align:center;
}

.cta a{
    display:inline-block;
    margin-top:20px;
    background:#fff;
    color:#2563eb;
    text-decoration:none;
    padding:14px 30px;
    border-radius:12px;
    font-weight:600;
}

@media(max-width:900px){
.about-hero{
grid-template-columns:1fr;
text-align:center;
}
.stats,.services{
grid-template-columns:1fr;
}
.about-image img{
width:280px;
height:360px;
}
.badge-card{
position:static;
margin-top:20px;
display:inline-block;
}
}
</style>

<div class="about-hero">

<div>
<span class="hero-tag">ABOUT ME</span>

<h1 class="hero-title">
Graphic Designer <br>
<span>& Web Developer</span>
</h1>

<p class="hero-text">
Halo! Saya Muhammad Luay Zuhad, lulusan S1 Teknik Informatika yang memiliki pengalaman lebih dari 3 tahun sebagai Graphic Designer di perusahaan digital printing. Saya menggabungkan kreativitas desain dengan kemampuan web development untuk menghasilkan solusi digital yang menarik, modern, dan fungsional.
</p>

<a href="#contact" class="hero-btn">Hubungi Saya</a>

</div>

<div class="about-image">
<img src="{{ asset('img/luay.jpg') }}" alt="Luay">

<div class="badge-card">
<h3>3+ Tahun</h3>
<p>Graphic Designer</p>
</div>

</div>

</div>

<div class="stats">

<div class="stat">
<i class="bi bi-clock-history"></i>
<h2>3+</h2>
<p>Tahun Pengalaman</p>
</div>

<div class="stat">
<i class="bi bi-brush"></i>
<h2>100+</h2>
<p>Desain</p>
</div>

<div class="stat">
<i class="bi bi-code-square"></i>
<h2>5+</h2>
<p>Website</p>
</div>

<div class="stat">
<i class="bi bi-emoji-smile"></i>
<h2>50+</h2>
<p>Klien</p>
</div>

</div>

<h2 class="section-title">What I Do</h2>
<p class="section-sub">Keahlian utama yang saya tekuni.</p>

<div class="services">

<div class="service">
<i class="bi bi-palette"></i>
<h3>Graphic Design</h3>
<p>Logo, branding, banner, poster, packaging, social media, dan berbagai media promosi.</p>
</div>

<div class="service">
<i class="bi bi-code-slash"></i>
<h3>Web Development</h3>
<p>Membangun website menggunakan Laravel, PHP, MySQL, Bootstrap, HTML, CSS, dan JavaScript.</p>
</div>

<div class="service">
<i class="bi bi-printer"></i>
<h3>Digital Printing</h3>
<p>Berpengalaman menangani kebutuhan produksi percetakan dan desain siap cetak.</p>
</div>

</div>

<h2 class="section-title">Perjalanan Karier</h2>

<div class="timeline">

<div class="timeline-item">
<h3>2022 - Sekarang</h3>
<p>Graphic Designer di perusahaan Digital Printing.</p>
</div>

<div class="timeline-item">
<h3>2026</h3>
<p>Lulus S1 Teknik Informatika.</p>
</div>

<div class="timeline-item">
<h3>Sekarang</h3>
<p>Mengembangkan website, sistem informasi, dan menerima proyek freelance.</p>
</div>

</div>

<h2 class="section-title">Skills</h2>

<div class="skills">

<div class="skill">
<div class="skill-title"><span>Adobe Photoshop</span><span>95%</span></div>
<div class="bar"><div class="fill" style="width:95%"></div></div>
</div>

<div class="skill">
<div class="skill-title"><span>Adobe Illustrator</span><span>90%</span></div>
<div class="bar"><div class="fill" style="width:90%"></div></div>
</div>

<div class="skill">
<div class="skill-title"><span>Laravel</span><span>90%</span></div>
<div class="bar"><div class="fill" style="width:90%"></div></div>
</div>

<div class="skill">
<div class="skill-title"><span>PHP & MySQL</span><span>88%</span></div>
<div class="bar"><div class="fill" style="width:88%"></div></div>
</div>

</div>

<div class="cta" id="contact">
<h2>Mari Berkolaborasi</h2>
<p>Saya terbuka untuk peluang kerja, freelance, maupun kolaborasi proyek.</p>
<a href="mailto:muhammadluayzuhad@gmail.com">Kirim Email</a>
</div>

@endsection