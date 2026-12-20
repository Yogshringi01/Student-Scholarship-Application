
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScholarBridge | Apply</title>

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

    <div class="container py-5">

        <div class="form-container">

            <h2 class="text-center">Scholarship Application Form</h2>

            <p class="text-center text-muted mb-4">
                Please fill in all the required details.
            </p>

            <div class="alert alert-info">
                Academic demonstration only. Use fictional student
                details and sample documents.
            </div>

            <form id="scholarshipForm" action="submit.php"
                  method="POST" enctype="multipart/form-data">

                <h4 class="section-heading">1. Personal Details</h4>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="full_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control"
                               id="full_name" name="full_name"
                               placeholder="Enter full name"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control"
                               id="email" name="email"
                               placeholder="Enter email address"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">Mobile Number *</label>
                        <input type="tel" class="form-control"
                               id="phone" name="phone"
                               placeholder="Enter 10-digit mobile number"
                               pattern="[0-9]{10}" maxlength="10" required>
                    </div>

                    <div class="col-md-6">
                        <label for="dob" class="form-label">Date of Birth *</label>
                        <input type="date" class="form-control"
                               id="dob" name="dob" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Gender *</label>

                        <div>
                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input"
                                       name="gender" id="male"
                                       value="Male" required>
                                <label class="form-check-label" for="male">Male</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input"
                                       name="gender" id="female"
                                       value="Female">
                                <label class="form-check-label" for="female">Female</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input type="radio" class="form-check-input"
                                       name="gender" id="other"
                                       value="Other">
                                <label class="form-check-label" for="other">Other</label>
                            </div>
                        </div>
                    </div>

                </div>

                <h4 class="section-heading">2. Academic Details</h4>

                <div class="row g-3">

                    <div class="col-12">
                        <label for="college" class="form-label">
                            College / University *
                        </label>

                        <input type="text" class="form-control"
                               id="college" name="college"
                               placeholder="Enter institution name"
                               maxlength="150" required>
                    </div>

                    <div class="col-md-6">
                        <label for="course" class="form-label">Course *</label>

                        <select class="form-select" id="course"
                                name="course" required>

                            <option value="">Select Course</option>
                            <option value="BE / BTech">BE / BTech</option>
                            <option value="BSc">BSc</option>
                            <option value="BCom">BCom</option>
                            <option value="BBA">BBA</option>
                            <option value="BCA">BCA</option>
                            <option value="MBA">MBA</option>
                            <option value="MCA">MCA</option>
                            <option value="Other">Other</option>

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="cgpa" class="form-label">CGPA *</label>

                        <input type="number" class="form-control"
                               id="cgpa" name="cgpa"
                               min="0" max="10" step="0.01"
                               placeholder="Enter CGPA out of 10"
                               required>
                    </div>

                </div>

                <h4 class="section-heading">3. Scholarship Details</h4>

                <div class="mb-3">
                    <label for="family_income" class="form-label">
                        Annual Family Income (Rs.) *
                    </label>

                    <input type="number" class="form-control"
                           id="family_income" name="family_income"
                           min="0" max="9999999999.99" step="0.01"
                           placeholder="Enter annual family income"
                           required>
                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Scholarship Type *
                    </label>

                    <p class="text-muted small">
                        You may select more than one scholarship.
                    </p>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input"
                               name="scholarship_type[]" id="merit"
                               value="Merit-Based">
                        <label class="form-check-label" for="merit">
                            Merit-Based Scholarship
                        </label>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input"
                               name="scholarship_type[]" id="need"
                               value="Need-Based">
                        <label class="form-check-label" for="need">
                            Need-Based Scholarship
                        </label>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input"
                               name="scholarship_type[]" id="academic"
                               value="Academic Excellence">
                        <label class="form-check-label" for="academic">
                            Academic Excellence Scholarship
                        </label>
                    </div>

                </div>

                <h4 class="section-heading">4. Document Upload</h4>

                <div class="mb-3">
                    <label for="marksheet" class="form-label">
                        Upload Sample Marksheet *
                    </label>

                    <input type="file" class="form-control"
                           id="marksheet" name="marksheet"
                           accept=".pdf,.jpg,.jpeg,.png" required>

                    <small class="text-muted">
                        Accepted formats: PDF, JPG and PNG.
                        Maximum size: 2 MB.
                    </small>
                </div>

                <h4 class="section-heading">5. Declaration</h4>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input"
                           id="declaration" name="declaration"
                           value="1" required>

                    <label class="form-check-label" for="declaration">
                        I confirm that the information provided is correct
                        and intended for academic demonstration.
                    </label>
                </div>

                <div id="formError" class="text-danger mb-3"></div>

                <div class="text-center">

                    <button type="submit" class="btn btn-primary btn-lg">
                        Submit Application
                    </button>

                    <button type="reset" class="btn btn-outline-secondary btn-lg">
                        Reset Form
                    </button>

                </div>

            </form>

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
