@extends('layout')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .btn-project{
    display:inline-block;
    padding:14px 28px;
    border-radius:30px;
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    color:#fff;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.btn-project:hover{
    transform:translateY(-4px);
}
:root{--p:#0ea5e9;--d:#0f172a;--t:#64748b;--bg:#f8fafc;}
body{background:var(--bg)}
.hero{background:linear-gradient(135deg,#0ea5e9,#2563eb);padding:70px 50px;border-radius:30px;color:#fff;margin-bottom:50px;text-align:center}
.hero h1{font-size:52px;margin-bottom:15px}
.hero p{max-width:700px;margin:auto;opacity:.95;line-height:1.8}
.filter{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;margin-bottom:35px}
.filter button{border:none;padding:12px 24px;border-radius:30px;background:#e2e8f0;font-weight:600;cursor:pointer;transition:.25s}
.filter button.active,.filter button:hover{background:#0ea5e9;color:#fff}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:25px}
.card{background:#fff;border-radius:22px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,.05);transition:.3s}
.card:hover{transform:translateY(-8px)}
.thumb{position:relative;overflow:hidden}
.thumb img{width:100%;height:240px;object-fit:cover;transition:.4s}
.card:hover img{transform:scale(1.08)}
.overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.9),transparent);display:flex;align-items:end;padding:20px;color:#fff;opacity:0;transition:.3s}
.card:hover .overlay{opacity:1}
.content{padding:20px}
.badge{display:inline-block;background:#e0f2fe;color:#0284c7;padding:6px 12px;border-radius:20px;font-size:12px;font-weight:600}
.content h3{margin:14px 0 8px;color:var(--d)}
.content p{color:var(--t);font-size:14px}
.btn-more{text-align:center;margin-top:45px}
.btn-more button{padding:14px 28px;border:none;border-radius:30px;background:linear-gradient(135deg,#0ea5e9,#2563eb);color:#fff;font-weight:600;cursor:pointer}
@media(max-width:900px){.grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.grid{grid-template-columns:1fr}.hero h1{font-size:40px}}
</style>

<div class="hero">
<h1>My Creative Portfolio</h1>
<p>Kumpulan proyek Graphic Design, Branding, Digital Printing, dan Web Development yang pernah saya kerjakan.</p>
</div>

<div class="filter">
<button class="active" data-filter="all">Semua</button>
<button data-filter="redesign">Redesign</button>
<button data-filter="brand">Brand</button>
<button data-filter="konten">Konten</button>
</div>

<div class="grid" id="projectGrid">

@foreach($projects as $p)
<div class="card" data-category="{{ strtolower($p->category) }}">
<div class="thumb">
<img src="{{ asset('storage/'.$p->image) }}">
<div class="overlay">
<div>
<h4>{{ $p->title }}</h4>
<small>{{ $p->category }}</small>
</div>
</div>
</div>
<div class="content">
<span class="badge">{{ $p->category }}</span>
<h3>{{ $p->title }}</h3>
<p>{{ Str::limit($p->description,80) }}</p>
</div>
</div>
@endforeach

<div class="card" data-category="redesign">
<div class="thumb">
<img src="{{ asset('img/redesign.jpg') }}">
<div class="overlay"><div><h4>Finance App</h4><small>Redesign</small></div></div>
</div>
<div class="content"><span class="badge">Redesign</span><h3>Finance App UI</h3><p>Modern mobile application redesign.</p></div>
</div>

<div class="card" data-category="brand">
<div class="thumb">
<img src="{{ asset('img/coffe.jpg') }}">
<div class="overlay"><div><h4>Coffee Branding</h4><small>Brand</small></div></div>
</div>
<div class="content"><span class="badge">Brand</span><h3>Coffee House</h3><p>Visual identity & packaging.</p></div>
</div>

<div class="card" data-category="konten">
<div class="thumb">
<img src="{{ asset('img/konten.jpg') }}">
<div class="overlay"><div><h4>Social Media</h4><small>Konten</small></div></div>
</div>
<div class="content"><span class="badge">Konten</span><h3>Instagram Feed</h3><p>Creative content for business promotion.</p></div>
</div>

</div>

<div class="btn-more">
    <button type="button" id="loadMore">
        <i class="bi bi-grid"></i> Lihat Proyek Lain
    </button>
</div>

<script>
const filterButtons = document.querySelectorAll('.filter button');
let currentFilter = 'all';

function applyFilter(filter){
    document.querySelectorAll('#projectGrid .card').forEach(card=>{

        if(filter==='all' || card.dataset.category===filter){
            card.style.display='block';
        }else{
            card.style.display='none';
        }

    });
}

filterButtons.forEach(btn=>{

    btn.onclick=function(){

        filterButtons.forEach(b=>b.classList.remove('active'));
        this.classList.add('active');

        currentFilter=this.dataset.filter;

        applyFilter(currentFilter);

    }

});

const moreProjects=[
{
img:"{{ asset('img/banner.jpg') }}",
title:"Banner Promosi",
category:"brand",
text:"Banner promosi perusahaan."
},
{
img:"{{ asset('img/logo.jpg') }}",
title:"Logo UMKM",
category:"brand",
text:"Desain identitas visual."
},
{
img:"{{ asset('img/stiker.jpg') }}",
title:"Sticker Product",
category:"konten",
text:"Desain stiker produk."
}
];

let opened=false;

document.getElementById('loadMore').onclick=function(){

    if(!opened){

        moreProjects.forEach(p=>{

            const card=document.createElement('div');

            card.className='card extra';

            card.dataset.category=p.category;

            card.innerHTML=`
            <div class="thumb">
                <img src="${p.img}">
                <div class="overlay">
                    <div>
                        <h4>${p.title}</h4>
                        <small>${p.category}</small>
                    </div>
                </div>
            </div>

            <div class="content">
                <span class="badge">${p.category}</span>
                <h3>${p.title}</h3>
                <p>${p.text}</p>
            </div>
            `;

            document.getElementById('projectGrid').appendChild(card);

        });

        this.innerHTML='<i class="bi bi-arrow-up-circle"></i> Tutup';

        opened=true;

    }else{

        document.querySelectorAll('.extra').forEach(el=>el.remove());

        this.innerHTML='<i class="bi bi-grid"></i> Lihat Proyek Lain';

        opened=false;

    }

    applyFilter(currentFilter);

};
</script>

@endsection