
<?php

session_start();

require_once "db.php";

$application = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $application_id = trim($_POST["application_id"] ?? "");

    if (!preg_match("/^SCH-([0-9]+)$/i", $application_id, $matches)) {

        $error = "Please enter a valid application ID.";

    } else {

        $id = (int) $matches[1];

        if ($id !== (int) ($_SESSION["application_id"] ?? 0)
            || $id <= 0) {

            $error = "Application not available in this session.";

        } else {

            $stmt = $conn->prepare(
                "SELECT id, scholarship_type, status, applied_at
                 FROM applications WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            $result = $stmt->get_result();
            $application = $result->fetch_assoc();

            if (!$application) {
                $error = "Application not found.";
            }

            $stmt->close();
        }
    }
}

$conn->close();

function clean($value) {
    return htmlspecialchars(
        (string) $value, ENT_QUOTES, "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ScholarBridge | Track Application</title>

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

            <h2 class="text-center">
                Track Your Application
            </h2>

            <p class="text-center text-muted">
                Enter your application ID to check its current status.
            </p>

            <form method="POST" action="track.php">

                <div class="mb-3">

                    <label for="application_id" class="form-label">
                        Application ID
                    </label>

                    <input type="text"
                           class="form-control"
                           id="application_id"
                           name="application_id"
                           placeholder="Example: SCH-0001"
                           maxlength="20"
                           required>

                </div>

                <button type="submit" class="btn btn-primary">
                    Track Application
                </button>

            </form>

            <?php if ($error !== "") { ?>

                <div class="alert alert-danger mt-4">
                    <?php echo clean($error); ?>
                </div>

            <?php } ?>

            <?php if ($application) { ?>

                <h4 class="section-heading mt-4">
                    Application Status
                </h4>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <tr>
                            <th>Application ID</th>
                            <td>
                                SCH-<?php echo str_pad($application["id"], 4, "0", STR_PAD_LEFT); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Scholarship Type</th>
                            <td>
                                <?php echo clean($application["scholarship_type"]); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Submitted On</th>
                            <td>
                                <?php echo clean($application["applied_at"]); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Current Status</th>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <?php echo clean($application["status"]); ?>
                                </span>
                            </td>
                        </tr>

                    </table>

                </div>

                <div class="alert alert-info">
                    This is an academic demonstration.
                    No actual scholarship will be awarded.
                </div>

            <?php } ?>

            <p class="text-muted mt-4">
                Tracking is available for your latest application
                in the current browser session.
            </p>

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
