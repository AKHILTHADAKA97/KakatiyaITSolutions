<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fixed Professional Navbar</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

<style>
:root{
  --bg:#0a0a0a;
  --glass:rgba(255,255,255,.08);
  --border:rgba(255,255,255,.15);
  --text:#fff;
  --accent:#ff911c;
}

body{
  margin:0;
  background:var(--bg);
  font-family:'JetBrains Mono', monospace;
}

/* ================= NAVBAR ================= */
.navbar{
  padding:16px 48px;
  background:transparent;
}

.navbar-brand img{
  width:180px;
}

/* FIX: navbar-expand-lg REQUIRED */
.navbar-nav{
  gap:18px;
  padding:16px 24px;
  border-radius:999px;
  background:var(--glass);
  backdrop-filter:blur(14px);
  border:1px solid var(--border);
}

.nav-link{
  color:var(--text)!important;
  font-size:16px;
  font-weight:500;
  cursor:pointer;
}

.nav-link:hover{
  color:var(--accent)!important;
}

/* ================= DROPDOWN ================= */
.dropdown-menu{
  margin-top:14px;
  padding:14px 12px;
  min-width:230px;
  background:var(--glass);
  backdrop-filter:blur(14px);
  border-radius:16px;
  border:1px solid var(--border);
  box-shadow:0 20px 40px rgba(0,0,0,.4);
}

.dropdown-item{
  color:#fff;
  padding:10px 14px;
  margin-bottom:12px;
  border-radius:10px;
}

.dropdown-item:last-child{margin-bottom:0;}

.dropdown-item:hover{
  background:rgba(255,255,255,.12);
  color:var(--accent);
}

/* Desktop hover dropdown (NO JS conflict) */
@media(min-width:992px){
  .dropdown:hover>.dropdown-menu{
    display:block;
  }
}

/* ================= TOGGLER FIX ================= */
.navbar-toggler{
  border:none;
}
.navbar-toggler:focus{box-shadow:none;}
.navbar-toggler-icon{
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='white' viewBox='0 0 30 30'%3E%3Cpath stroke='white' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}

/* ================= OFFCANVAS ================= */
.offcanvas{
  background:#0f0f0f;
  color:#fff;
}

.offcanvas .nav-item{
  border-bottom:1px solid #222;
}

.offcanvas .nav-link{
  padding:16px 10px;
  display:flex;
  justify-content:space-between;
}

.offcanvas .nav-link::after{
  content:"+";
}

.offcanvas .nav-link.active::after{
  content:"−";
}

.offcanvas .dropdown-menu{
  position:static;
  background:none;
  border:none;
  box-shadow:none;
  padding-left:14px;
  max-height:0;
  overflow:hidden;
  transition:max-height .3s ease;
}

/* ================= RESPONSIVE ================= */
@media(max-width:991px){
  #desktopNav{display:none;}
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">

    <a class="navbar-brand" href="#">
      <img src="assets/img/logo/Kakatiya-solutions.png">
    </a>

    <button class="navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- DESKTOP NAV -->
    <div class="collapse navbar-collapse" id="desktopNav">
      <ul class="navbar-nav ms-auto" id="navWrapper">

        <li class="nav-item dropdown">
          <a class="nav-link">About</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">Our School</a></li>
            <li><a class="dropdown-item">Vision & Mission</a></li>
            <li><a class="dropdown-item">Why Choose Us</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link">Services</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">State Board</a></li>
            <li><a class="dropdown-item">CBSE</a></li>
          </ul>
        </li>

        <!-- <li class="nav-item dropdown">
          <a class="nav-link">Beyond Academics</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item">Sports</a></li>
            <li><a class="dropdown-item">Labs</a></li>
            <li><a class="dropdown-item">NCC</a></li>
          </ul>
        </li> -->

         <li class="nav-item">
          <a class="nav-link">Clients</a>
        </li>

        <li class="nav-item">
          <a class="nav-link">Contact</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- MOBILE OFFCANVAS -->
<div class="offcanvas offcanvas-end" id="mobileMenu">
  <div class="offcanvas-header">
    <h5>Menu</h5>
    <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body" id="offcanvasBody"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const navWrapper=document.getElementById("navWrapper");
const offcanvasBody=document.getElementById("offcanvasBody");
const desktopNav=document.getElementById("desktopNav");

function syncMenu(){
  if(window.innerWidth<992){
    if(!offcanvasBody.contains(navWrapper)) offcanvasBody.appendChild(navWrapper);
  }else{
    if(!desktopNav.contains(navWrapper)) desktopNav.appendChild(navWrapper);
  }
}

document.addEventListener("click",e=>{
  if(window.innerWidth>=992) return;
  const link=e.target.closest(".nav-link");
  if(!link) return;
  const menu=link.nextElementSibling;
  if(!menu||!menu.classList.contains("dropdown-menu")) return;

  e.preventDefault();
  link.classList.toggle("active");
  menu.style.maxHeight=menu.style.maxHeight?null:menu.scrollHeight+"px";
});

window.addEventListener("load",syncMenu);
window.addEventListener("resize",syncMenu);
</script>

</body>
</html>
