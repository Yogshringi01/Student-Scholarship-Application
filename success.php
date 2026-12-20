
<?php

session_start();

require_once "db.php";

// Check whether an application has been submitted
if (!isset($_SESSION["application_id"])) {
    header("Location: apply.php");
    exit;
}

$id = $_SESSION["application_id"];

// Retrieve application from MySQL
$stmt = $conn->prepare(
    "SELECT * FROM applications WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    exit("Application not found.");
}

$stmt->close();
$conn->close();

// Safely display database values
function clean($value) {
    return htmlspecialchars(
        (string) $value, ENT_QUOTES, "UTF-8"
    );
}

header("Cache-Control: no-store");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ScholarBridge | Application Successful</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                ScholarBridge
            </a>

            <div class="nav-menu">
                <a href="index.php">Home</a>
                <a href="apply.php">Apply</a>
                <a href="track.php">Track</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">

        <div class="form-container">

            <div class="success-icon">&#10003;</div>

            <h2 class="text-center text-success">
                Application Submitted Successfully!
            </h2>

            <p class="text-center text-muted">
                Your scholarship application has been received.
            </p>

            <div class="alert alert-success text-center">

                <strong>Application ID:</strong>

                SCH-<?php echo str_pad($student["id"], 4, "0", STR_PAD_LEFT); ?>

                <br>

                Save this application number for future reference.

            </div>

            <h4 class="section-heading">
                Application Details
            </h4>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <tr>
                        <th>Full Name</th>
                        <td><?php echo clean($student["full_name"]); ?></td>
                    </tr>

                    <tr>
                        <th>Email Address</th>
                        <td><?php echo clean($student["email"]); ?></td>
                    </tr>

                    <tr>
                        <th>Mobile Number</th>
                        <td><?php echo clean($student["phone"]); ?></td>
                    </tr>

                    <tr>
                        <th>Date of Birth</th>
                        <td><?php echo clean($student["dob"]); ?></td>
                    </tr>

                    <tr>
                        <th>Gender</th>
                        <td><?php echo clean($student["gender"]); ?></td>
                    </tr>

                    <tr>
                        <th>College / University</th>
                        <td><?php echo clean($student["college"]); ?></td>
                    </tr>

                    <tr>
                        <th>Course</th>
                        <td><?php echo clean($student["course"]); ?></td>
                    </tr>

                    <tr>
                        <th>CGPA</th>
                        <td><?php echo clean($student["cgpa"]); ?> / 10</td>
                    </tr>

                    <tr>
                        <th>Annual Family Income</th>
                        <td>
                            Rs. <?php echo number_format($student["family_income"], 2); ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Scholarship Type</th>
                        <td><?php echo clean($student["scholarship_type"]); ?></td>
                    </tr>

                    <tr>
                        <th>Marksheet</th>
                        <td class="text-success">
                            Uploaded Successfully
                        </td>
                    </tr>

                    <tr>
                        <th>Application Status</th>
                        <td>
                            <span class="badge bg-warning text-dark">
                                <?php echo clean($student["status"]); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Submitted On</th>
                        <td><?php echo clean($student["applied_at"]); ?></td>
                    </tr>

                </table>

            </div>

            <div class="text-center mt-4">

                <button onclick="window.print()"
                        class="btn btn-primary">
                    Print Application
                </button>

                <a href="index.php"
                   class="btn btn-outline-secondary">
                    Back to Home
                </a>

            </div>

        </div>

    </div>

    <footer>
        <p>ScholarBridge &copy; 2026</p>
        <p>BCSL504 | Web Programming Lab | CMRIT</p>
        <small>Academic demonstration only.</small>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
