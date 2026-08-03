@extends('layout')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
--p:#0ea5e9;
--d:#0f172a;
--t:#64748b;
--bg:#f8fafc;
}
body{background:var(--bg)}
.hero{
background:linear-gradient(135deg,#0ea5e9,#2563eb);
border-radius:30px;
padding:70px 50px;
color:#fff;
display:grid;
grid-template-columns:1.2fr .8fr;
align-items:center;
gap:40px;
margin-bottom:60px;
}
.hero h1{font-size:52px;margin-bottom:15px}
.hero p{line-height:1.8;opacity:.95}
.photo{text-align:center}
.photo img{
width:280px;
height:360px;
object-fit:cover;
border-radius:28px;
border:5px solid rgba(255,255,255,.2);
box-shadow:0 20px 45px rgba(0,0,0,.2);
}
.status{
display:inline-flex;
align-items:center;
gap:8px;
background:#fff;
color:#111827;
padding:10px 18px;
border-radius:50px;
margin-top:25px;
font-weight:600;
}
.dot{width:10px;height:10px;background:#22c55e;border-radius:50%}

.stats{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;
margin-bottom:60px;
}
.stat{
background:#fff;
padding:28px;
border-radius:20px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,.05);
}
.stat h2{color:var(--p)}

.contact{
display:grid;
grid-template-columns:1fr 1fr;
gap:30px;
}

.card{
background:#fff;
border-radius:24px;
padding:30px;
box-shadow:0 12px 30px rgba(0,0,0,.05);
}

.item{
display:flex;
align-items:center;
gap:18px;
padding:18px;
border-radius:16px;
text-decoration:none;
color:#111827;
transition:.25s;
margin-bottom:15px;
}

.item:hover{
background:#f0f9ff;
transform:translateX(6px);
}

.icon{
width:55px;
height:55px;
display:flex;
align-items:center;
justify-content:center;
border-radius:16px;
background:linear-gradient(135deg,#38bdf8,#2563eb);
color:#fff;
font-size:22px;
}

.form input,.form textarea{
width:100%;
padding:15px;
border:1px solid #dbe4ee;
border-radius:14px;
margin-bottom:15px;
font-family:inherit;
}

.form textarea{
height:140px;
resize:none;
}

.btn{
display:inline-block;
padding:14px 28px;
background:linear-gradient(135deg,#0ea5e9,#2563eb);
color:#fff;
text-decoration:none;
border:none;
border-radius:14px;
cursor:pointer;
font-weight:600;
}

.social{
display:flex;
gap:15px;
margin-top:25px;
}

.social a{
width:48px;
height:48px;
border-radius:50%;
background:#eff6ff;
display:flex;
align-items:center;
justify-content:center;
color:#2563eb;
font-size:22px;
text-decoration:none;
transition:.25s;
}

.social a:hover{
background:#2563eb;
color:#fff;
transform:translateY(-5px);
}

@media(max-width:900px){
.hero,.contact{grid-template-columns:1fr}
.stats{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:600px){
.stats{grid-template-columns:1fr}
.hero h1{font-size:40px}
}
</style>

<div class="hero">
<div>
<h1>Mari Bangun Sesuatu yang Luar Biasa.</h1>
<p>Saya siap membantu Anda dalam kebutuhan Graphic Design, Branding, Digital Printing, maupun Web Development. Jangan ragu untuk menghubungi saya dan mari berdiskusi mengenai proyek Anda.</p>

<div class="status">
<div class="dot"></div>
Available for Freelance
</div>
</div>

<div class="photo">
<img src="{{ asset('img/luay.jpg') }}">
</div>
</div>

<div class="stats">
<div class="stat"><h2>3+</h2><p>Tahun Pengalaman</p></div>
<div class="stat"><h2>100+</h2><p>Desain</p></div>
<div class="stat"><h2>5+</h2><p>Website</p></div>
<div class="stat"><h2>50+</h2><p>Klien</p></div>
</div>

<div class="contact">

<div class="card">
<h2>Hubungi Saya</h2>

<a class="item" href="mailto:luayzuhad21@gmail.com">
<div class="icon"><i class="bi bi-envelope-fill"></i></div>
<div><strong>Email</strong><br>muhammadluayzuhad@gmail.com</div>
</a>

<a class="item" target="_blank" href="https://wa.me/6285736411435">
<div class="icon"><i class="bi bi-whatsapp"></i></div>
<div><strong>WhatsApp</strong><br>085736411435</div>
</a>

<a class="item" target="_blank" href="https://github.com/luaygantengdewe">
<div class="icon"><i class="bi bi-github"></i></div>
<div><strong>GitHub</strong><br>github.com/MuhammadLuayZuhad</div>
</a>

<a class="item" target="_blank" href="https://maps.google.com/?q=Surabaya">
<div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
<div><strong>Lokasi</strong><br>Surabaya, Indonesia</div>
</a>

<div class="social">
<a href="mailto:luayzuhad21@gmail.com"><i class="bi bi-envelope"></i></a>
<a href="https://wa.me/6285736411435"><i class="bi bi-whatsapp"></i></a>
<a href="https://github.com/luaygantengdewe"><i class="bi bi-github"></i></a>
</div>

</div>

<div class="card">
<h2>Kirim Pesan</h2>
<form class="form">
<input type="text" placeholder="Nama">
<input type="email" placeholder="Email">
<textarea placeholder="Tulis pesan Anda..."></textarea>
<button type="button" class="btn">Kirim Pesan</button>
</form>

<p style="margin-top:25px;color:#64748b">
Biasanya saya membalas email atau WhatsApp dalam waktu kurang dari 24 jam.
</p>

</div>

</div>

@endsection