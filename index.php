
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScholarBridge | Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">ScholarBridge</a>

            <div class="nav-menu">
                <a href="index.php">Home</a>
                <a href="apply.php">Apply</a>
                <a href="track.php">Track</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <p class="tagline">EDUCATION FOR EVERYONE</p>

            <h1>Student Scholarship<br>Application Portal</h1>

            <p>
                Take the next step towards your academic dreams.
                Apply for scholarships through our simple online portal.
            </p>

            <a href="apply.php" class="btn btn-light btn-lg">
                Apply Now
            </a>

            <a href="track.php" class="btn btn-outline-light btn-lg">
                Track Application
            </a>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="text-center mb-4">Available Scholarships</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="scholarship-card">
                    <h4>Merit-Based</h4>
                    <p>For students with outstanding academic performance.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="scholarship-card">
                    <h4>Need-Based</h4>
                    <p>Financial assistance for students from low-income families.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="scholarship-card">
                    <h4>Academic Excellence</h4>
                    <p>Recognising dedication and excellence in education.</p>
                </div>
            </div>

        </div>
    </section>

    <section class="process py-5">
        <div class="container">
            <h2 class="text-center mb-4">How to Apply</h2>

            <div class="row text-center g-4">

                <div class="col-md-4">
                    <div class="step-number">1</div>
                    <h5>Fill Application</h5>
                    <p>Enter your personal and academic details.</p>
                </div>

                <div class="col-md-4">
                    <div class="step-number">2</div>
                    <h5>Upload Document</h5>
                    <p>Attach a sample academic marksheet.</p>
                </div>

                <div class="col-md-4">
                    <div class="step-number">3</div>
                    <h5>Submit Application</h5>
                    <p>Receive your application confirmation.</p>
                </div>

            </div>
        </div>
    </section>

    <footer>
        <p>ScholarBridge &copy; 2026</p>
        <p>BCSL504 | Web Programming Lab | CMRIT</p>
        <small>Academic demonstration only. No real scholarships are offered.</small>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
