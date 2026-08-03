<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portfolio</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>

/* FOTO */
.nav-logo {
    width: 40px;
    height: 40px;
    object-fit: cover;
    object-position: center 20%;
    border-radius: 50%;
    border: 2px solid white;
}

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
    background: #f6f8fb;
}

.container {
    padding: 60px 80px;
}

/* ===============================
   NAVBAR
================================= */
nav {
    background: linear-gradient(90deg, #111, #1f2937);
    padding: 20px 80px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

nav h3 {
    color: #fff;
    font-weight: 700;
    letter-spacing: 1px;
}

nav div {
    display: flex;
    align-items: center;
    gap: 25px;
}

nav a {
    text-decoration: none;
    color: #cbd5e1;
    font-size: 14px;
    position: relative;
    transition: 0.3s;
    padding: 5px 0;
}

nav a:hover {
    color: #38bdf8;
}

nav a::after {
    content: '';
    position: absolute;
    width: 0%;
    height: 2px;
    background: #38bdf8;
    bottom: -5px;
    left: 0;
    transition: 0.3s;
}

nav a:hover::after {
    width: 100%;
}

nav a.active {
    color: #38bdf8;
}

nav a.active::after {
    width: 100%;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container {
        padding: 30px;
    }

    nav {
        padding: 15px 30px;
    }

    nav div {
        gap: 15px;
    }
}

/* ===============================
   LOGOUT MODAL
================================= */
.logout-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    display: flex;
    justify-content: center;
    align-items: center;

    /* default hidden */
    opacity: 0;
    visibility: hidden;
    transition: 0.3s ease;
    z-index: 999;
}

.logout-modal.show {
    opacity: 1;
    visibility: visible;
}

.logout-box {
    background: #ffffff;
    padding: 30px 35px;
    border-radius: 16px;
    text-align: center;
    width: 320px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.25);
    animation: scaleIn 0.25s ease;
}

.logout-box h3 {
    margin-bottom: 10px;
    font-weight: 700;
}

.logout-box p {
    color: #64748b;
    font-size: 14px;
    margin-bottom: 20px;
}

.logout-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.btn-cancel {
    background: #e2e8f0;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
}

.btn-cancel:hover {
    background: #cbd5f5;
}

.btn-logout {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
}

.btn-logout:hover {
    transform: scale(1.05);
}

@keyframes scaleIn {
    from {
        transform: scale(0.8);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

    </style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div class="nav-left">
        <img src="{{ asset('img/luay.jpg') }}" class="nav-logo">
        <h3>Muhammad Luay Zuhad</h3>
    </div>

    <div>
        <a href="/home" class="{{ request()->is('home') ? 'active' : '' }}">Home</a>
        <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">Tentang</a>
        <a href="/skills" class="{{ request()->is('skills') ? 'active' : '' }}">Skills</a>
        <a href="/project" class="{{ request()->is('project') ? 'active' : '' }}">Proyek</a>
        <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Kontak</a>

        <a href="/admin/login" style="color: #38bdf8; font-weight: bold;">
            Admin
        </a>

        <!-- modal validasi logout -->
        <a href="#" onclick="openLogoutModal(); return false;">
            Logout
        </a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">
    @yield('content')
</div>

<!--  MODAL validasi -->
<div id="logoutModal" class="logout-modal">
    <div class="logout-box">
        <h3>Konfirmasi Logout</h3>
        <p>Apakah kamu yakin ingin logout?</p>

        <div class="logout-actions">
            <button class="btn-cancel" onclick="closeLogoutModal()">
                Batal
            </button>

            <button class="btn-logout" onclick="confirmLogout()">
                Logout
            </button>
        </div>
    </div>
</div>

<!-- js validasi -->
<script>
function openLogoutModal() {
    document.getElementById('logoutModal').classList.add('show');
}

function closeLogoutModal() {
    document.getElementById('logoutModal').classList.remove('show');
}

function confirmLogout() {
    window.location.href = "/";
}

//Klik validasi
window.onclick = function(e) {
    let modal = document.getElementById('logoutModal');
    if (e.target === modal) {
        modal.classList.remove('show');
    }
}
</script>

</body>
</html>