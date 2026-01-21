<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Responsive Navbar with Offcanvas Accordion</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body{margin:0;padding:0; font-family: 'JetBrains Mono', monospace;}

/* NAVBAR */
.navbar{
  transition: all 0.3s ease;
  padding:15px 50px;
}
.navbar-brand img{width:200px;}

/* NAV LINKS */
.nav-link{
  font-size:18px;
  font-weight:500;
  color:white !important;
  cursor:pointer;
}
.nav-link:hover{color:#ff911c !important;}

/* DROPDOWN */
.navbar .dropdown:hover>.dropdown-menu{ display:block; }

/* ------------------- Dropdown Glassmorphic Background ------------------- */
.dropdown-menu {
  background: rgba(255,255,255,0.05); /* translucent glass */
  backdrop-filter: blur(12px); /* blur effect */
  border-radius: 12px;
  border: 1px solid rgba(255,255,255,0.1);
  padding: 10px 0;
  transition: all 0.3s ease;
}
.dropdown-menu a:hover{ background:#f8f9fa; color:#c40000 !important; }

/* SCROLL EFFECT */
.scrolled{ background:#fff !important; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
.scrolled .nav-link{ color:#343a40 !important; }
.scrolled .navbar-brand img{ filter: brightness(0) invert(0); }

/* OFFCANVAS MOBILE MENU */
.offcanvas .nav-item{ border-bottom:1px solid #eee; }
.offcanvas .nav-link{
  padding:15px 10px;
  font-size:17px;
  font-weight:600;
  color:#c40000 !important;
  display:flex;
  justify-content:space-between;
  align-items:center;
  cursor:pointer;
}
.offcanvas .nav-link::after{
  content:"-";
  width:32px;
  height:32px;
  background:#f1f1f1;
  border-radius:50%;
  display:flex;
  justify-content:center;
  align-items:center;
  color:#00bcd4;
  transition:.3s;
}
.offcanvas .nav-link.active::after{ content:"+"; }
.offcanvas .dropdown-menu{
  display:block;
  position:static;
  border:none;
  padding-left:15px;
  max-height:0;
  overflow:hidden;
  transition:max-height .3s ease;
  background:transparent;
}
.offcanvas .dropdown-menu a{
  padding:10px 0;
  font-size:15px;
}
.navbar-nav{
display: flex;
    align-items: center;
    gap: 15px;
    background: rgba(255, 255, 255, 0.05);
    padding: 20px ;
    border-radius: 99px;
    border: 1px solid #333333;
}
/* MEDIA QUERIES */
@media(max-width:1170px){ .navbar-brand img{ width:180px; } .nav-link{ font-size:16px; } }
@media(max-width:991px){
  #mainNavbar{ display:none !important; }
  #offcanvasBody ul.navbar-nav{
    display:block !important;
    flex-direction:column !important;
    padding-left:0;
  }
}
@media(max-width:350px){ .navbar{ padding:15px 15px; } .navbar-brand img{ width:150px; } }
</style>

<style>
  :root {
  --base-size: 8px;
  --bg-body: #0a0a0a;
  --bg-panel: #000000;
  --border-color: #333333;
  --text-primary: #ededed;
  --text-secondary: #a1a1a1;
  --accent: #ffffff;
  --hover-bg: #1f1f1f;
  --focus-ring: rgba(255, 255, 255, 0.5);
  --nav-height: calc(var(--base-size) * 8);
  --dropdown-width: calc(var(--base-size) * 75);
  --border-radius: calc(var(--base-size) * 1.5);
  --ease-rubber: cubic-bezier(0.175, 0.885, 0.32, 1.275);
  --ease-smooth: cubic-bezier(0.25, 0.1, 0.25, 1);
  --duration-fast: 200ms;
  --duration-medium: 300ms;
}
.nav__link:hover, .nav__link.nav__link-active, .nav__link[aria-expanded="true"] {
    color: var(--text-primary);
    background-color: var(--hover-bg);
}
.nav__arrow {
    width: calc(var(--base-size) * 1.75);
    height: calc(var(--base-size) * 1.75);
    transition: transform var(--duration-fast) var(--ease-smooth);
    opacity: 0.6;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="assets/img/logo/Kakatiya-solutions.png" alt="Logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto align-items-center" id="navWrapper">
        <li class="nav-item dropdown">
          <a class="nav-link py-0 px-3">About <svg class="nav__arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg></a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">Our School</a></li>
            <li><a class="dropdown-item">Vision & Mission</a></li>
            <li><a class="dropdown-item">Why Choose Us</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link py-0 px-3">Curriculum</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">State Board</a></li>
            <li><a class="dropdown-item">CBSE</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link py-0 px-3">Beyond Academics</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">Sports</a></li>
            <li><a class="dropdown-item">Labs</a></li>
            <li><a class="dropdown-item">NCC</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link py-0 px-3">Admissions</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">Admission Process</a></li>
            <li><a class="dropdown-item">Brochure</a></li>
            <li><a class="dropdown-item">Student Admission Process</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link py-0 px-3">Results</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">Academic Results</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link py-0 px-3">Resources</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">Blog</a></li>
            <li><a class="dropdown-item">News & Updates</a></li>
            <li><a class="dropdown-item">Photo Gallery</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link py-0 px-3">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- OFFCANVAS MOBILE MENU -->
<div class="offcanvas offcanvas-end" id="mobileMenu">
  <div class="offcanvas-header">
    <h5>Menu</h5>
    <button class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body" id="offcanvasBody"></div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Elements
const navWrapper = document.getElementById("navWrapper");
const offcanvasBody = document.getElementById("offcanvasBody");
const mainNavbar = document.getElementById("mainNavbar");
const offcanvasEl = document.getElementById("mobileMenu");
const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);

// Move menu to offcanvas on mobile
function handleMenu(){
  if(window.innerWidth < 992){
    if(!offcanvasBody.contains(navWrapper)) offcanvasBody.appendChild(navWrapper);
  } else {
    if(!mainNavbar.contains(navWrapper)) mainNavbar.appendChild(navWrapper);
    resetAccordion();
  }
}

// Mobile accordion dropdown
document.addEventListener("click", e => {
  if(window.innerWidth >= 992) return;

  const link = e.target.closest(".nav-link");
  if(!link) return;
  const submenu = link.nextElementSibling;
  if(!submenu || !submenu.classList.contains("dropdown-menu")) return;

  e.preventDefault();

  document.querySelectorAll(".offcanvas .dropdown-menu").forEach(menu => {
    if(menu !== submenu){
      menu.style.maxHeight = null;
      menu.previousElementSibling.classList.remove("active");
    }
  });

  if(submenu.style.maxHeight){
    submenu.style.maxHeight = null;
    link.classList.remove("active");
  } else {
    submenu.style.maxHeight = submenu.scrollHeight + "px";
    link.classList.add("active");
  }
});

// Reset mobile accordion
function resetAccordion(){
  document.querySelectorAll(".dropdown-menu").forEach(m => m.style.maxHeight = null);
  document.querySelectorAll(".nav-link").forEach(l => l.classList.remove("active"));
}

window.addEventListener("load", handleMenu);
window.addEventListener("resize", handleMenu);

// Navbar scroll effect
window.addEventListener("scroll", () => {
  const nav = document.querySelector(".navbar");
  if(window.scrollY > 60) nav.classList.add("scrolled");
  else nav.classList.remove("scrolled");
});
</script>

</body>
</html>
