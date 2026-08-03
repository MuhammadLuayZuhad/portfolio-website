<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portfolio - Luay</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
/* ===============================
   GLOBAL
================================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: #0f172a;
    color: white;
}

/* ===============================
   NAVBAR
================================= */
.nav {
    padding: 20px 80px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* KIRI (FOTO + NAMA) */
.nav-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.nav-left img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center 20%;
    border: 2px solid #22c55e;
}

.nav-left span {
    font-weight: 600;
}

/* ===============================
   HERO
================================= */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 80px;
}

/* TEXT */
.hero-text {
    max-width: 500px;
}

.hero-text h1 {
    font-size: 42px;
    font-weight: 800;
}

.hero-text .role {
    color: #38bdf8;
    margin-top: 10px;
}

.hero-text p {
    color: #cbd5f5;
    margin: 20px 0;
}

/* BUTTON */
.btn {
    background: #22c55e;
    padding: 14px 28px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    font-weight: 500;
    display: inline-block;
    transition: 0.3s;
}

.btn:hover {
    background: #16a34a;
}

/* ===============================
   FOTO BESAR (KANAN)
================================= */
.hero-image {
    display: flex;
    justify-content: center;
}

.hero-image img {
    width: 260px;
    height: 260px;
    object-fit: cover;
    object-position: center 20%;
    border-radius: 50%;
    border: 6px solid #1e293b;
    box-shadow: 0 0 0 8px rgba(34,197,94,0.2);
}

/* ===============================
   CLIENT / SKILL
================================= */
.client {
    padding: 0 80px 60px;
}

.client p {
    margin-bottom: 15px;
    color: #94a3b8;
}

.client-box {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.client-box div {
    border: 1px solid #334155;
    padding: 10px 20px;
    border-radius: 20px;
    color: #94a3b8;
    transition: 0.3s;
}

.client-box div:hover {
    background: #22c55e;
    color: white;
}

/* ===============================
   RESPONSIVE
================================= */
@media (max-width: 768px) {
    .hero {
        flex-direction: column;
        text-align: center;
    }
}
    </style>

</head>
<body>

<!-- NAVBAR -->
<div class="nav">

    <!-- KIRI -->
    <div class="nav-left">
        <img src="{{ asset('img/luay.jpg') }}">
        <span>Muhammad Luay Zuhad</span>
    </div>

</div>

<!-- HERO -->
<div class="hero">

    <div class="hero-text">
        <h1>Muhammad Luay Zuhad</h1>
        <p class="role">Desainer Grafis</p>

        <p>
            Saya membantu brand dan bisnis membuat desain visual 
            yang menarik, modern, dan profesional.
        </p>

        <a href="/home" class="btn">Let’s get started</a>
    </div>

    <div class="hero-image">
        <img src="{{ asset('img/luay.jpg') }}">
    </div>

</div>

<!-- SKILL / TOOLS -->
<div class="client">
    <p>Tools & Keahlian</p>

    <div class="client-box">
        <div>Photoshop</div>
        <div>Illustrator</div>
        <div>CorelDRAW</div>
        <div>Figma</div>
        <div>Branding</div>
    </div>
</div>

</body>
</html>