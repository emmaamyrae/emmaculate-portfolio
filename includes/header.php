
<?php
$pageTitle = $pageTitle ?? "Emmaculate | Portfolio";
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            EMMA<span>®</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>"
                       href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'about.php' ? 'active' : ''; ?>"
                       href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'skills.php' ? 'active' : ''; ?>"
                       href="skills.php">Skills</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'projects.php' ? 'active' : ''; ?>"
                       href="projects.php">Projects</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'contact.php' ? 'active' : ''; ?>"
                       href="contact.php">Contact</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<main>
