
// jQuery animations
$(document).ready(function () {

    $(".hero").hide().fadeIn(600);

    $(".form-container").hide().fadeIn(500);

    $(".scholarship-card").hover(
        function () {
            $(this).css("border-top-color", "#173b60");
        },
        function () {
            $(this).css("border-top-color", "#2563eb");
        }
    );

});

// JavaScript form validation
const form = document.getElementById("scholarshipForm");

if (form) {

    const errorBox = document.getElementById("formError");

    // Prevent future dates of birth
    const today = new Date();

    document.getElementById("dob").max =
        today.getFullYear() + "-" +
        String(today.getMonth() + 1).padStart(2, "0") + "-" +
        String(today.getDate()).padStart(2, "0");

    form.addEventListener("submit", function (event) {

        errorBox.textContent = "";

        const name = document.getElementById("full_name").value.trim();
        const phone = document.getElementById("phone").value;
        const cgpa = Number(document.getElementById("cgpa").value);
        const income = Number(document.getElementById("family_income").value);

        const scholarships = document.querySelectorAll(
            'input[name="scholarship_type[]"]:checked'
        );

        const file = document.getElementById("marksheet").files[0];

        let error = "";

        if (name.length < 2) {
            error = "Please enter a valid full name.";
        }

        else if (!/^[0-9]{10}$/.test(phone)) {
            error = "Please enter a valid 10-digit mobile number.";
        }

        else if (cgpa < 0 || cgpa > 10) {
            error = "CGPA must be between 0 and 10.";
        }

        else if (income < 0) {
            error = "Family income cannot be negative.";
        }

        else if (scholarships.length === 0) {
            error = "Please select at least one scholarship type.";
        }

        else if (!file) {
            error = "Please upload a sample marksheet.";
        }

        else if (file.size > 2 * 1024 * 1024) {
            error = "File size must not exceed 2 MB.";
        }

        else if (!/\.(pdf|jpg|jpeg|png)$/i.test(file.name)) {
            error = "Only PDF, JPG and PNG files are allowed.";
        }

        else if (!document.getElementById("declaration").checked) {
            error = "Please accept the declaration.";
        }

        if (error !== "") {
            event.preventDefault();
            errorBox.textContent = error;
            errorBox.scrollIntoView({ behavior: "smooth" });
        }

    });

    // Clear error messages when the form is reset
    form.addEventListener("reset", function () {
        errorBox.textContent = "";
    });

}
