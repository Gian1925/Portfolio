<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gio Angelo (GIAN) P. Tabo | Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
/* ===== Loader ===== */
#loader {
    position: fixed;
    width: 100%;
    height: 100%;
    background: #2563eb;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    color: white;
    font-size: 24px;
    font-weight: 700;
    flex-direction: column;
}
#loader span {
    margin-top: 15px;
    font-size: 18px;
    animation: blink 1s infinite;
}
@keyframes blink { 0%,50%,100%{opacity:1}25%,75%{opacity:0} }

/* ===== Root Colors ===== */
:root {
    --bg-light: #f4f6f9;
    --text-light: #111827;
    --bg-dark: #0f172a;
    --text-dark: #f1f5f9;
    --primary: #2563eb;
}

/* ===== Global ===== */
body {
    margin:0;
    font-family: 'Inter', sans-serif;
    background: var(--bg-light);
    color: var(--text-light);
    transition: .3s;
    scroll-behavior: smooth;
}
body.dark-mode {
    background: var(--bg-dark);
    color: var(--text-dark);
}

/* ===== NAVBAR ===== */
nav {
    position: fixed;
    width:100%;
    top:0;
    left:0;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
    z-index: 1000;
    transition: .3s;
}
body.dark-mode nav {background: rgba(15,23,42,0.8);}
nav.hidden{transform:translateY(-100%);}
.nav-links{display:flex;gap:25px;}
.nav-links a{text-decoration:none;color:inherit;font-weight:500;}
.nav-links a.active{color:var(--primary);}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;}
.hamburger div{width:25px;height:3px;background:currentColor;transition:.3s;}
.mobile-menu{display:none;flex-direction:column;text-align:center;padding:20px;gap:20px;background:inherit;}
.mobile-menu.show{display:flex;}
#darkToggle{cursor:pointer;background:none;border:none;font-size:20px;color:inherit;}

/* ===== HERO ===== */
.hero {
    height: 100vh;
    display:flex;
    align-items:center;
    padding:0 40px;
    background: linear-gradient(120deg,#2563eb,#9333ea,#06b6d4);
    background-size: 300% 300%;
    animation: gradientMove 10s ease infinite;
    color:white;
}
@keyframes gradientMove {0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
.hero-content{max-width:600px;}

/* ===== Sections ===== */
section{padding:80px 40px;max-width:1100px;margin:auto;}

/* ===== Project Cards ===== */
.projects-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:25px;}
.card{background: var(--bg-light);color:inherit;border-radius:14px;padding:20px;border:1px solid #ddd;transition:.3s;opacity:0;transform:translateY(20px);}
body.dark-mode .card{background:#1e293b;border:1px solid #444;}
.card.show{opacity:1;transform:translateY(0);}
.card:hover{transform:translateY(-7px);box-shadow:0 10px 25px rgba(0,0,0,0.15);}

/* ===== Skill Bars ===== */
.skill{margin-bottom:15px;}
.skill-name{font-weight:600;margin-bottom:5px;}
.skill-bar{height:12px;background:#ddd;border-radius:8px;overflow:hidden;}
.skill-fill{height:100%;width:0%;background:var(--primary);transition:width 2s;}

/* ===== Contact Form ===== */
form{display:grid;gap:15px;}
input,textarea{padding:12px;border-radius:8px;border:1px solid #bbb;font-size:16px;background:var(--bg-light);color:inherit;}
body.dark-mode input, body.dark-mode textarea{background:#1e293b;border:1px solid #444;color:inherit;}
button{padding:12px;background:var(--primary);color:white;border:none;border-radius:8px;cursor:pointer;transition:.3s;}
button:hover{background:#0056b3;}

/* ===== Social ===== */
.social-links{display:flex;gap:15px;margin-top:20px;}
.social-links a{font-size:22px;color:inherit;}
.social-links a:hover{color:var(--primary);}

/* ===== Footer ===== */
footer{text-align:center;padding:25px;background:var(--bg-light);border-top:1px solid #ddd;}
body.dark-mode footer{background:#1e293b;border-top:1px solid #444;}

/* ===== MOBILE ===== */
@media(max-width:768px){.nav-links{display:none;}.hamburger{display:flex;}}
</style>
</head>
<body>

<!-- Loader -->
<div id="loader">
    Loading...
    <span>⏳</span>
</div>

<!-- NAVBAR -->
<nav id="navbar">
    <div class="logo">GIAN</div>
    <div class="nav-links">
        <a href="#home" class="active">Home</a>
        <a href="#about">About Me</a>
        <a href="#projects">Projects</a>
        <a href="#skills">Skills</a>
        <a href="#contact">Contact</a>
    </div>
    <button id="darkToggle">🌙</button>
    <div class="hamburger" id="hamburger"><div></div><div></div><div></div></div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <a href="#home">Home</a>
    <a href="#about">About Me</a>
    <a href="#projects">Projects</a>
    <a href="#skills">Skills</a>
    <a href="#contact">Contact</a>
</div>

<!-- HERO -->
<section class="hero" id="home" data-aos="fade-up">
    <div class="hero-content">
        <h1>Hello, I'm <strong>Gio Angelo (GIAN) Tabo</strong></h1>
        <h3>Dakilang Tambay at Batugan</h3>
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-github"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" data-aos="fade-right">
    <h2>About Me</h2>
    <p>Student, developer, tambay, batugan — I build things and sometimes they work.</p>
</section>

<!-- PROJECTS -->
<section id="projects" data-aos="fade-left">
    <h2>Projects</h2>
    <div class="projects-grid">
        <div class="card"><h3>Project 1</h3><p>Description here</p></div>
        <div class="card"><h3>Project 2</h3><p>Description here</p></div>
        <div class="card"><h3>Project 3</h3><p>Description here</p></div>
    </div>
</section>

<!-- SKILLS -->
<section id="skills" data-aos="zoom-in">
    <h2>Skills</h2>
    <div class="skill">
        <div class="skill-name">HTML/CSS</div>
        <div class="skill-bar"><div class="skill-fill" data-percent="90%"></div></div>
    </div>
    <div class="skill">
        <div class="skill-name">JavaScript</div>
        <div class="skill-bar"><div class="skill-fill" data-percent="80%"></div></div>
    </div>
    <div class="skill">
        <div class="skill-name">Laravel</div>
        <div class="skill-bar"><div class="skill-fill" data-percent="75%"></div></div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" data-aos="fade-up">
    <h2>Contact Me</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('contact.send') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="message" rows="5" placeholder="Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>

<footer>© {{ date('Y') }} Gio Angelo (GIAN) Tabo — All rights reserved.</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({duration:1000});

// Loader
window.addEventListener('load', ()=>{document.getElementById('loader').style.display='none';});

// Dark Mode
const darkBtn=document.getElementById('darkToggle');
darkBtn.addEventListener('click',()=>{
    document.body.classList.toggle('dark-mode');
    darkBtn.textContent = document.body.classList.contains('dark-mode') ? "☀️" : "🌙";
});

// Hamburger
const hamburger=document.getElementById('hamburger');
const mobileMenu=document.getElementById('mobileMenu');
hamburger.addEventListener('click',()=>{mobileMenu.classList.toggle('show');});

// Navbar hide/show on scroll
let lastScroll=0;
const navbar=document.getElementById('navbar');
window.addEventListener('scroll',()=>{
    const current=window.pageYOffset;
    if(current>lastScroll){navbar.classList.add('hidden');}else{navbar.classList.remove('hidden');}
    lastScroll=current;

    // Active section highlight
    document.querySelectorAll('section').forEach(sec=>{
        const top=sec.offsetTop-100;
        const bottom=top+sec.offsetHeight;
        const id=sec.getAttribute('id');
        const link=document.querySelector('.nav-links a[href="#'+id+'"]');
        if(current>=top && current<=bottom){document.querySelectorAll('.nav-links a').forEach(a=>a.classList.remove('active'));if(link)link.classList.add('active');}
    });

    // Animate skill bars
    document.querySelectorAll('.skill-fill').forEach(bar=>{
        const rect=bar.getBoundingClientRect();
        if(rect.top < window.innerHeight-50){bar.style.width=bar.getAttribute('data-percent');}
    });

    // Reveal project cards
    document.querySelectorAll('.card').forEach(card=>{
        const rect=card.getBoundingClientRect();
        if(rect.top<window.innerHeight-50){card.classList.add('show');}
    });
});
</script>
</body>
</html>
