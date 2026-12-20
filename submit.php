
<?php

session_start();

require_once "db.php";

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php");
    exit;
}

// Collect form data
$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = $_POST["dob"] ?? "";
$gender = $_POST["gender"] ?? "";
$college = trim($_POST["college"] ?? "");
$course = $_POST["course"] ?? "";
$cgpa = $_POST["cgpa"] ?? "";
$family_income = $_POST["family_income"] ?? "";
$scholarships = $_POST["scholarship_type"] ?? [];

// Server-side validation
if (
    strlen($full_name) < 2 ||
    strlen($full_name) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 100 ||
    !preg_match("/^[0-9]{10}$/", $phone) ||
    empty($college) ||
    strlen($college) > 150 ||
    empty($course) ||
    empty($scholarships) ||
    empty($_POST["declaration"])
) {
    exit("Please enter all required details correctly.");
}

// Validate date of birth
$date = DateTime::createFromFormat("!Y-m-d", $dob);

if (
    !$date ||
    $date->format("Y-m-d") !== $dob ||
    $dob > date("Y-m-d")
) {
    exit("Invalid date of birth.");
}

// Validate academic and financial details
if (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 10) {
    exit("Invalid CGPA.");
}

if (
    !is_numeric($family_income) ||
    $family_income < 0 ||
    $family_income > 9999999999.99
) {
    exit("Invalid family income.");
}

$allowed_gender = ["Male", "Female", "Other"];

$allowed_courses = [
    "BE / BTech", "BSc", "BCom", "BBA",
    "BCA", "MBA", "MCA", "Other"
];

$allowed_scholarships = [
    "Merit-Based",
    "Need-Based",
    "Academic Excellence"
];

if (
    !in_array($gender, $allowed_gender, true) ||
    !in_array($course, $allowed_courses, true)
) {
    exit("Invalid selection.");
}

if (!is_array($scholarships)) {
    exit("Invalid scholarship selection.");
}

foreach ($scholarships as $item) {
    if (!in_array($item, $allowed_scholarships, true)) {
        exit("Invalid scholarship type.");
    }
}

// Convert multiple checkbox values into a string
$scholarship_type = implode(", ", array_unique($scholarships));

// Validate uploaded file
if (
    !isset($_FILES["marksheet"]) ||
    $_FILES["marksheet"]["error"] !== UPLOAD_ERR_OK
) {
    exit("Please upload a valid sample marksheet.");
}

$file = $_FILES["marksheet"];

if ($file["size"] > 2 * 1024 * 1024) {
    exit("File size must not exceed 2 MB.");
}

// Check actual file type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file["tmp_name"]);

$allowed_types = [
    "application/pdf" => "pdf",
    "image/jpeg" => "jpg",
    "image/png" => "png"
];

if (!isset($allowed_types[$mime])) {
    exit("Only PDF, JPG and PNG files are allowed.");
}

// Store files outside the public website folder
$upload_dir = dirname(__DIR__) . "/scholarship_uploads/";

if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0700, true)) {
        exit("Unable to create upload directory.");
    }
}

// Generate a unique filename
$marksheet = bin2hex(random_bytes(16))
             . "." . $allowed_types[$mime];

$file_path = $upload_dir . $marksheet;

if (!move_uploaded_file($file["tmp_name"], $file_path)) {
    exit("File upload failed.");
}

// Insert application into MySQL
try {

    $sql = "INSERT INTO applications
            (full_name, email, phone, dob, gender,
             college, course, cgpa, family_income,
             scholarship_type, marksheet)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssddss",
        $full_name,
        $email,
        $phone,
        $dob,
        $gender,
        $college,
        $course,
        $cgpa,
        $family_income,
        $scholarship_type,
        $marksheet
    );

    $stmt->execute();

    // Save application ID in session
    $_SESSION["application_id"] = $conn->insert_id;

    $stmt->close();
    $conn->close();

    // Redirect to confirmation page
    header("Location: success.php");
    exit;

} catch (mysqli_sql_exception $e) {

    if (is_file($file_path)) {
        unlink($file_path);
    }

    http_response_code(500);
    exit("Application submission failed. Please try again.");

}
?>
