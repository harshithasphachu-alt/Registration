<?php

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Function to safely read form values
function getValue($field) {
    return trim($_POST[$field] ?? "");
}

// Function to safely display information
function cleanOutput($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// Receive form information
$fullname = getValue("fullname");
$dob = getValue("dob");
$gender = getValue("gender");
$bloodgroup = getValue("bloodgroup");
$nationality = getValue("nationality");

$email = getValue("email");
$mobile = getValue("mobile");
$address = getValue("address");
$city = getValue("city");
$state = getValue("state");
$pincode = getValue("pincode");

$college = getValue("college");
$course = getValue("course");
$department = getValue("department");
$semester = getValue("semester");
$qualification = getValue("qualification");
$percentage = getValue("percentage");

$parentname = getValue("parentname");
$relationship = getValue("relationship");
$parentmobile = getValue("parentmobile");

$preferredcourse = getValue("preferredcourse");
$declaration = getValue("declaration");

// Validate submitted information
$errors = [];

if (!preg_match("/^[A-Za-z ]{2,60}$/", $fullname)) {
    $errors[] = "Please enter a valid full name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[6-9][0-9]{9}$/", $mobile)) {
    $errors[] = "Please enter a valid 10-digit mobile number.";
}

if (!preg_match("/^[1-9][0-9]{5}$/", $pincode)) {
    $errors[] = "Please enter a valid PIN code.";
}

if (!preg_match("/^[6-9][0-9]{9}$/", $parentmobile)) {
    $errors[] = "Please enter a valid parent contact number.";
}

if (!is_numeric($percentage) ||
    (float)$percentage < 0 ||
    (float)$percentage > 100) {
    $errors[] = "Please enter a percentage between 0 and 100.";
}

$date = DateTime::createFromFormat("!Y-m-d", $dob);

if (!$date || $date->format("Y-m-d") !== $dob ||
    $date >= new DateTime("today")) {
    $errors[] = "Please enter a valid date of birth in the past.";
}

$requiredFields = [
    $fullname, $dob, $gender, $nationality,
    $email, $mobile, $address, $city, $state, $pincode,
    $college, $course, $department, $semester,
    $qualification, $percentage, $parentname,
    $relationship, $parentmobile, $preferredcourse
];

foreach ($requiredFields as $field) {
    if ($field === "") {
        $errors[] = "Please fill in all required fields.";
        break;
    }
}

if ($declaration !== "Yes") {
    $errors[] = "Please accept the declaration.";
}

// Stop and display errors if any validation fails
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Form Validation Error</title>
        <link rel="stylesheet" href="success.css">
    </head>
    <body>
        <div class="result-card">
            <div class="error-icon">!</div>
            <h1>Submission Error</h1>
            <p>Please return to the registration form and correct these details:</p>

            <ul class="error-list">
                <?php foreach (array_unique($errors) as $error): ?>
                    <li><?php echo cleanOutput($error); ?></li>
                <?php endforeach; ?>
            </ul>

            <a href="index.php" class="back-button">Go Back to Form</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Generate application number
$applicationNumber = "APP" . date("Ymd") . random_int(1000, 9999);

// Prepare submitted information for display
$details = [
    "Full Name" => $fullname,
    "Date of Birth" => $dob,
    "Gender" => $gender,
    "Blood Group" => $bloodgroup ?: "Not Provided",
    "Nationality" => $nationality,
    "Email Address" => $email,
    "Mobile Number" => $mobile,
    "Address" => $address,
    "City" => $city,
    "State" => $state,
    "PIN Code" => $pincode,
    "College Name" => $college,
    "Course Name" => $course,
    "Department" => $department,
    "Current Semester" => $semester,
    "Previous Qualification" => $qualification,
    "Academic Percentage" => $percentage . "%",
    "Parent / Guardian Name" => $parentname,
    "Relationship" => $relationship,
    "Parent Contact Number" => $parentmobile,
    "Preferred Course" => $preferredcourse
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <link rel="stylesheet" href="success.css">
</head>

<body>

    <div class="result-container">

        <div class="success-icon">✓</div>

        <h1>Registration Successful!</h1>

        <p class="success-message">
            Your student registration application has been
            submitted successfully.
        </p>

        <div class="application-number">
            <span>Application Number</span>
            <h2><?php echo cleanOutput($applicationNumber); ?></h2>
        </div>

        <h2 class="details-heading">Submitted Application Details</h2>

        <div class="details-table">

            <?php foreach ($details as $label => $value): ?>

                <div class="detail-row">
                    <div class="detail-label">
                        <?php echo cleanOutput($label); ?>
                    </div>

                    <div class="detail-value">
                        <?php echo cleanOutput($value); ?>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <div class="declaration-note">
            <strong>Declaration:</strong>
            The applicant has confirmed that the information
            provided is true and correct.
        </div>

        <div class="result-buttons">

            <button onclick="window.print()" class="print-button">
                Print Application
            </button>

            <a href="index.php" class="back-button">
                Back to Home
            </a>

        </div>

        <p class="footer-note">
            Thank you for completing the student registration form.
        </p>

    </div>

</body>
</html>