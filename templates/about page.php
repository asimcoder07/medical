<?php
/* Template Name:about page*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(rgba(14, 9, 9, 0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1512102438733-bfa4ed29aef7?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 0;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 30px;
        }
        
.team-img {
    width: 150px;
    height: 150px;
    object-fit: cover;
}
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-4">About Us</h1>
            <p class="lead">Learn more about who we are and what we do</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-md-6">
                    <img src="https://media.istockphoto.com/id/2164252464/photo/young-adult-female-nurse-gestures-towards-the-whiteboard-while-meeting-with-her-team.webp?a=1&b=1&s=612x612&w=0&k=20&c=tQAxHSNBhtPMghk0XyxiJd-XOoC11x4HamugyMHh9IU=" class="img-fluid rounded" alt="Our Team">
                </div>
                <div class="col-md-6">
                    <h2 class="section-title">Who We Are</h2>
                    <p>We are a passionate team of designers, developers, and strategists committed to delivering exceptional digital experiences. Our journey started with a simple idea – to make technology more accessible and user-friendly.</p>
                    <p>Over the years, we’ve grown into a diverse team that thrives on creativity, collaboration, and continuous learning.</p>
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-md-6 order-md-2">
                    <img src="https://images.unsplash.com/photo-1599045118108-bf9954418b76?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhvc3BpdGFsfGVufDB8fDB8fHww" class="img-fluid rounded" alt="Our Vision">
                </div>
                <div class="col-md-6 order-md-1">
                    <h2 class="section-title">Our Mission</h2>
                    <p>Our mission is to empower businesses with cutting-edge solutions that drive growth and innovation. We aim to transform ideas into impactful products that make a real difference.</p>
                    <p>We believe in honesty, quality, and customer satisfaction, and strive to exceed expectations every time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="bg-light py-5">
    <div class="container text-center">
        <h2 class="section-title mb-5">Meet the Team</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <img src="https://plus.unsplash.com/premium_photo-1682431850447-0318570fcdec?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8bWFuJTIwcGljdHVyZXN8ZW58MHx8MHx8fDA%3D" 
                     class="rounded-circle mb-3 team-img" alt="Alex Sharma">
                <h5>barman</h5>
                <p class="text-muted">Founder & CEO</p>
            </div>
            <div class="col-md-4 mb-4">
                <img src="https://media.istockphoto.com/id/1221041044/photo/teenage-girl-at-white-background-stock-images.webp?a=1&b=1&s=612x612&w=0&k=20&c=vzbLXgg1SOYducAwaK8cWgUNKqMMJtTu5xYWbZE-TNA=" 
                     class="rounded-circle mb-3 team-img" alt="Priya Sen">
                <h5>akash</h5>
                <p class="text-muted">Lead Designer</p>
            </div>
            <div class="col-md-4 mb-4">
                <img src="https://media.istockphoto.com/id/1300972574/photo/millennial-male-team-leader-organize-virtual-workshop-with-employees-online.webp?a=1&b=1&s=612x612&w=0&k=20&c=zrbUynu9yxsQtWT1n5G9-GTyJZs11xhG3apO_e_2x5U=" 
                     class="rounded-circle mb-3 team-img" alt="Ravi Patel">
                <h5>anita</h5>
                <p class="text-muted">Head of Development</p>
            </div>
        </div>
    </div>
</section>




    

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>