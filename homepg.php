<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>DailyFixers</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->

<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f5f7ff;

}
html{
    scroll-behavior:smooth;
}

/* NAVBAR */

.navbar{
    background:white;
    padding:15px 50px;
    box-shadow:0 4px 20px rgba(0,0,0,0.08);
}

.navbar-brand{
    font-size:32px;
    font-weight:700;
    color:#6200EE !important;
}

.nav-link{
    margin-left:25px;
    font-weight:500;
    color:#333 !important;
    transition:0.3s;
}

.nav-link:hover{
    color:#6200EE !important;
}
/* ADMIN BUTTON */

.admin-btn{
    background:#6200EE;
    color:white !important;
    padding:8px 20px;
    border-radius:25px;
    margin-left:25px;
    transition:0.3s;
}

.admin-btn:hover{
    background:#7b2cff;
    color:white !important;
}

/* HERO SECTION */

.hero{
    height:92vh;

    background:
    linear-gradient(rgba(0,0,0,0.55),
    rgba(0,0,0,0.55)),

    url('https://images.unsplash.com/photo-1581578731548-c64695cc6952?q=80&w=2070&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;
    justify-content:center;

    text-align:center;
    color:white;
    padding:20px;
}

.hero-content h1{
    font-size:65px;
    font-weight:700;
}

.hero-content p{
    margin-top:20px;
    font-size:22px;
    color:#f1f1f1;
}

.hero-btn{
    margin-top:35px;
    background:#6200EE;
    color:white;
    padding:15px 40px;
    border:none;
    border-radius:50px;
    font-size:18px;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(98,0,238,0.3);
}

.hero-btn:hover{
    background:#7b2cff;
    transform:translateY(-5px);
    box-shadow:0 12px 25px rgba(98,0,238,0.5);
}

/* SERVICES */

.services{
    padding:100px 50px;
}

.section-title{
    text-align:center;
    margin-bottom:60px;
}

.section-title h2{
    font-size:45px;
    font-weight:700;
    color:#111827;
}

.section-title p{
    margin-top:15px;
    color:gray;
}

/* CARDS */

.service-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    transition:0.35s ease;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}
.service-card{
    height:100%;
}

.card-content{
    min-height:350px;
}

.service-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(98,0,238,0.15);
}

.service-card img{
    width:100%;
    height:220px;
    object-fit:cover;
    transition:0.4s;
}

.service-card:hover img{
    transform:scale(1.05);
}

.card-content{
    padding:25px;
    text-align:center;
}

.card-content h4{
    font-size:25px;
    font-weight:600;
    color:#111827;
}

.card-content p{
    margin-top:12px;
    color:gray;
}

.book-btn{
    margin-top:18px;
    background:#6200EE;
    color:white;
    border:none;
    padding:12px 28px;
    border-radius:30px;
    transition:0.3s;
    font-weight:500;
}

.book-btn:hover{
    background:#7b2cff;
    transform:scale(1.05);
}

/* ABOUT SECTION */

.about{
    padding:100px 50px;
    background:white;
}

.about img{
    width:100%;
    border-radius:20px;
}

.about-text h2{
    font-size:45px;
    font-weight:700;
    color:#111827;
}

.about-text p{
    margin-top:20px;
    color:gray;
    line-height:2;
}

/* FOOTER */

.footer{
    background:#111827;
    color:white;
    text-align:center;
    padding:25px;
    margin-top:50px;
}

</style>

</head>

<body id="top">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid">

<a class="navbar-brand" href="#">

DailyFixers

</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="navbarNav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="#top">Home</a></li>

<li class="nav-item">
<a class="nav-link" href="#services">Services</a>
</li>

<li class="nav-item">
<a class="nav-link" href="register.html">Register</a>
</li>
<li class="nav-item">
    <a class="nav-link" href="login.html">Login</a>
</li>

<li class="nav-item">
<a class="nav-link" href="feedback.html">Feedback</a>
</li>
<li class="nav-item">
<a class="nav-link admin-btn" href="admin.php">Admin</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- HERO SECTION -->

<section class="hero">

<div class="hero-content">

<h1>

Smart Home Services

</h1>

<p>

Book trusted professionals instantly for all your home needs.

</p>

<a href="register.html">

<button class="hero-btn">

Get Started

</button>

</a>

</div>

</section>

<!-- SERVICES -->

<section class="services" id="services">
<div class="section-title">

<h2>Our Premium Services</h2>

<p>

Reliable professionals for every home service.

</p>

</div>

<div class="container">

<div class="row g-5">

<!-- CARD 1 -->

<div class="col-md-4">

<div class="service-card">

<img src="images/electrician.jpg" alt="Electrician">

<div class="card-content">

<h4>Electrician</h4>

<p>

Professional electrical repairs and installations.

</p>

<a href="serprov.html?service=Electrician">
    <button class="book-btn">
    Book Service
</button>
</a>

</div>

</div>

</div>

<!-- CARD 2 -->

<div class="col-md-4">

<div class="service-card">

<img src="images/plumbing.jpg" alt="Plumber">

<div class="card-content">

<h4>Plumber</h4>

<p>

Fast plumbing solutions by experienced professionals.

</p>

<a href="serprov.html?service=Plumbing">
    <button class="book-btn">
        Book Service
    </button>
</a>

</div>

</div>

</div>

<!-- CARD 3 -->

<div class="col-md-4">

<div class="service-card">

<img src="https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1200&q=80" alt="Painter">

<div class="card-content">

<h4>Painter</h4>

<p>
Professional interior and exterior painting services.
</p>
<a href="serprov.html?service=Painting">
    <button class="book-btn">
        Book Service
    </button>
</a>
</div>

</div>

</div>

</div>

</div>

</section>

<!-- ABOUT SECTION -->

<section class="about">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1974&auto=format&fit=crop">

</div>

<div class="col-md-6 about-text">

<h2>

Why Choose DailyFixers?

</h2>

<p>

DailyFixers connects users with trusted service professionals for quick and reliable home solutions.

We provide affordable and fast services including electrical work, plumbing, cleaning and more.

Our mission is to simplify home maintenance through smart online booking and efficient service management.

</p>
<a href="ser.html">
    <button class="hero-btn">
        Explore More
    </button>
</a>

</div>

</div>

</div>

</section>
<section class="services">

<div class="section-title">
    <h2>Customer Feedback</h2>
    <p>What our customers say about us</p>
</div>

<div class="container">
<div class="row g-4">

<?php

$conn = new mysqli("localhost","root","","dailyfixers");

$result = $conn->query("
SELECT *
FROM feedback
WHERE status='Approved'
ORDER BY id DESC
");

while($row = $result->fetch_assoc()){
?>

<div class="col-md-4">

<div class="service-card h-100">

<div class="card-content">

<img src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
style="
width:80px;
height:80px;
border-radius:50%;
margin-bottom:15px;
object-fit:cover;
">

<h4><?php echo $row['name']; ?></h4>

<p style="
color:#6200EE;
font-weight:600;
">
<?php echo $row['service']; ?>
</p>

<p style="
color:#ffc107;
font-size:20px;
">
<?php
for($i=1;$i<=5;$i++){

    if($i <= $row['rating']){
        echo "⭐";
    }
    else{
        echo "☆";
    }
}
?>
</p>

<p style="
font-style:italic;
min-height:80px;
line-height:1.8;
">
"<?php echo $row['feedback']; ?>"
</p>

<p style="
color:gray;
font-size:14px;
">
Verified Customer
</p>

</div>
</div>

</div>

<?php
}
?>

</div>
</div>

</section>
<!-- FOOTER -->

<div class="footer">

<p>

© 2026 DailyFixers | Smart Service Booking System

</p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>