// STUDENT REGISTRATION FORM VALIDATION

$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        let errors = [];

        // Get form values
        let name = $("#fullname").val().trim();
        let email = $("#email").val().trim();
        let mobile = $("#mobile").val().trim();
        let pincode = $("#pincode").val().trim();
        let parentmobile = $("#parentmobile").val().trim();
        let percentage = Number($("#percentage").val());
        let dob = $("#dob").val();

        // Full name validation
        if (!/^[A-Za-z ]{2,60}$/.test(name)) {
            errors.push("Enter a valid name using letters and spaces.");
        }

        // Email validation
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            errors.push("Enter a valid email address.");
        }

        // Mobile number validation
        if (!/^[6-9][0-9]{9}$/.test(mobile)) {
            errors.push("Enter a valid 10-digit Indian mobile number.");
        }

        // PIN code validation
        if (!/^[1-9][0-9]{5}$/.test(pincode)) {
            errors.push("Enter a valid 6-digit PIN code.");
        }

        // Parent mobile validation
        if (!/^[6-9][0-9]{9}$/.test(parentmobile)) {
            errors.push("Enter a valid parent 10-digit mobile number.");
        }

        // Percentage validation
        if ($("#percentage").val() === "" ||
            !Number.isFinite(percentage) ||
            percentage < 0 || percentage > 100) {
            errors.push("Enter an academic percentage between 0 and 100.");
        }

        // Date of birth validation
        if (dob && new Date(dob + "T00:00:00") >= new Date()) {
            errors.push("Date of birth must be in the past.");
        }

        // Declaration validation
        if (!$("#declaration").is(":checked")) {
            errors.push("Please accept the declaration before submitting.");
        }

        // Display validation errors
        if (errors.length > 0) {

            event.preventDefault();

            $("#formMessage")
                .html(errors.map(function (error) {
                    return "• " + $("<div>").text(error).html();
                }).join("<br>"))
                .slideDown();

            $("html, body").animate({
                scrollTop: $("#formMessage").offset().top - 100
            }, 400);

        } else {

            $("#formMessage").hide();

        }

    });

    // Clear error message when form is reset
    $("#registrationForm").on("reset", function () {

        $("#formMessage").slideUp();

    });

    // Allow only digits in mobile and PIN fields
    $("#mobile, #parentmobile, #pincode").on("input", function () {

        this.value = this.value.replace(/[^0-9]/g, "");

    });

});