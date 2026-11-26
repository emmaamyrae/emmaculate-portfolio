
<?php
$pageTitle = "Home | Emmaculate Portfolio";
include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7 hero-content">
                <p class="welcome-text">WELCOME TO MY PORTFOLIO</p>

                <h1>
                    Hello, I'm <span>Emmaculate.</span>
                </h1>

                <h3>ICT Student & Aspiring Web Developer</h3>

                <p class="hero-description">
                    I am passionate about technology, web development,
                    graphic design and creating digital solutions.
                    I enjoy learning new skills and turning ideas into
                    meaningful digital experiences.
                </p>

                <div class="hero-buttons">
                    <a href="projects.php" class="btn btn-primary-custom">
                        Explore My Work
                    </a>

                    <a href="contact.php" class="btn btn-outline-custom">
                        Contact Me
                    </a>
                </div>

                <div class="hero-socials">
                    <a href="#" aria-label="GitHub"><i class="bi bi-github"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="profile-image-container">
                    <img src="assets/images/profile.jpeg"
                         alt="Emmaculate's profile photo"
                         class="profile-image">
                </div>
            </div>

        </div>
    </div>
</section>

<section class="services-section">
    <div class="container">

        <div class="section-heading text-center">
            <p>WHAT I DO</p>
            <h2>My Areas of Interest</h2>
            <span>Exploring technology and developing practical solutions.</span>
        </div>

        <div class="row g-4 mt-4">

            <div class="col-md-4">
                <div class="service-card">
                    <i class="bi bi-code-slash"></i>
                    <h4>Web Development</h4>
                    <p>
                        Creating responsive websites using HTML,
                        CSS, Bootstrap, PHP and database technologies.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <i class="bi bi-palette"></i>
                    <h4>Graphic Design</h4>
                    <p>
                        Designing creative visual content,
                        digital graphics and branding materials.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <i class="bi bi-pc-display"></i>
                    <h4>ICT Solutions</h4>
                    <p>
                        Exploring computer systems, networking,
                        troubleshooting and technical support.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
