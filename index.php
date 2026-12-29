<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Online Registration</title>

    <link rel="stylesheet" href="style.css">

    <!-- jQuery Library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<header class="header">
    <div class="header-content">

        <!-- Registration Logo -->
        <div class="logo">
            <img src="images/logo.png.jpeg"
                 alt="Student Registration Portal Logo">
        </div>

        <div>
            <h1>Student Registration Portal</h1>
            <p>Online Application and Registration System</p>
        </div>

    </div>
</header>

<nav class="navbar">
    <a href="index.php" class="active">Home</a>
    <a href="#registration">Registration</a>
    <a href="#contact">Contact</a>
</nav>

<main class="container">

    <section class="welcome">
        <h2>Welcome to Student Registration</h2>
        <p>
            Please complete the application form carefully.
            Enter your correct personal and educational information
            before submitting your application.
        </p>
    </section>

    <section class="form-container" id="registration">

        <div class="form-heading">
            <h2>Student Application Form</h2>
            <p>Fill in all the required details marked with *</p>
        </div>

        <form id="registrationForm" action="submit.php" method="POST">

            <!-- PERSONAL INFORMATION -->

            <div class="form-section">
                <h3>01. Personal Information</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="fullname">Full Name *</label>
                        <input type="text" id="fullname" name="fullname"
                               placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bloodgroup">Blood Group</label>
                        <select id="bloodgroup" name="bloodgroup">
                            <option value="">Select Blood Group</option>
                            <option>A+</option>
                            <option>A-</option>
                            <option>B+</option>
                            <option>B-</option>
                            <option>AB+</option>
                            <option>AB-</option>
                            <option>O+</option>
                            <option>O-</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nationality">Nationality *</label>
                        <input type="text" id="nationality" name="nationality"
                               placeholder="Enter nationality" required>
                    </div>

                </div>
            </div>

            <!-- CONTACT INFORMATION -->

            <div class="form-section">
                <h3>02. Contact Information</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email"
                               placeholder="example@gmail.com" required>
                    </div>

                    <div class="form-group">
                        <label for="mobile">Mobile Number *</label>
                        <input type="tel" id="mobile" name="mobile"
                               placeholder="10-digit mobile number"
                               maxlength="10" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Address *</label>
                        <textarea id="address" name="address"
                                  placeholder="Enter your complete address"
                                  rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city"
                               placeholder="Enter city" required>
                    </div>

                    <div class="form-group">
                        <label for="state">State *</label>
                        <input type="text" id="state" name="state"
                               placeholder="Enter state" required>
                    </div>

                    <div class="form-group">
                        <label for="pincode">PIN Code *</label>
                        <input type="text" id="pincode" name="pincode"
                               maxlength="6" placeholder="6-digit PIN code"
                               required>
                    </div>

                </div>
            </div>

            <!-- EDUCATIONAL INFORMATION -->

            <div class="form-section">
                <h3>03. Educational Information</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="college">College Name *</label>
                        <input type="text" id="college" name="college"
                               placeholder="Enter college name" required>
                    </div>

                    <div class="form-group">
                        <label for="course">Course Name *</label>
                        <select id="course" name="course" required>
                            <option value="">Select Course</option>
                            <option>B.E.</option>
                            <option>B.Tech</option>
                            <option>BCA</option>
                            <option>B.Sc</option>
                            <option>MCA</option>
                            <option>M.Tech</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="department">Department *</label>
                        <select id="department" name="department" required>
                            <option value="">Select Department</option>
                            <option>Computer Science and Engineering</option>
                            <option>Information Science and Engineering</option>
                            <option>Electronics and Communication Engineering</option>
                            <option>Mechanical Engineering</option>
                            <option>Civil Engineering</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="semester">Current Semester *</label>
                        <select id="semester" name="semester" required>
                            <option value="">Select Semester</option>
                            <option>1st Semester</option>
                            <option>2nd Semester</option>
                            <option>3rd Semester</option>
                            <option>4th Semester</option>
                            <option>5th Semester</option>
                            <option>6th Semester</option>
                            <option>7th Semester</option>
                            <option>8th Semester</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="qualification">Previous Qualification *</label>
                        <select id="qualification" name="qualification" required>
                            <option value="">Select Qualification</option>
                            <option>SSLC</option>
                            <option>PUC</option>
                            <option>Diploma</option>
                            <option>Degree</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="percentage">Previous Academic Percentage *</label>
                        <input type="number" id="percentage" name="percentage"
                               min="0" max="100" step="0.01"
                               placeholder="Enter percentage" required>
                    </div>

                </div>
            </div>

            <!-- PARENT INFORMATION -->

            <div class="form-section">
                <h3>04. Parent / Guardian Information</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="parentname">Parent / Guardian Name *</label>
                        <input type="text" id="parentname" name="parentname"
                               placeholder="Enter parent name" required>
                    </div>

                    <div class="form-group">
                        <label for="relationship">Relationship *</label>
                        <select id="relationship" name="relationship" required>
                            <option value="">Select Relationship</option>
                            <option>Father</option>
                            <option>Mother</option>
                            <option>Guardian</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="parentmobile">Parent Contact Number *</label>
                        <input type="tel" id="parentmobile" name="parentmobile"
                               maxlength="10" placeholder="10-digit number"
                               required>
                    </div>

                </div>
            </div>

            <!-- APPLICATION DETAILS -->

            <div class="form-section">
                <h3>05. Application Details</h3>

                <div class="form-group">
                    <label for="preferredcourse">Preferred Course *</label>
                    <select id="preferredcourse" name="preferredcourse" required>
                        <option value="">Select Preferred Course</option>
                        <option>B.E. Computer Science and Engineering</option>
                        <option>B.E. Information Science and Engineering</option>
                        <option>B.E. Electronics and Communication Engineering</option>
                        <option>B.E. Mechanical Engineering</option>
                        <option>B.E. Civil Engineering</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="declaration">
                    <label>
                        <input type="checkbox" id="declaration"
                               name="declaration" value="Yes" required>
                        I declare that the information provided above
                        is true and correct to the best of my knowledge.
                    </label>
                </div>

            </div>

            <div id="formMessage" class="form-message" role="alert"></div>

            <div class="button-group">
                <button type="submit" class="submit-btn">
                    Submit Application
                </button>

                <button type="reset" class="reset-btn">
                    Reset Form
                </button>
            </div>

        </form>

    </section>

    <section class="contact-info" id="contact">
        <h3>Need Help?</h3>
        <p>
            Please check all the information before submitting
            your student registration application.
        </p>
    </section>

</main>

<footer>
    <p>© 2026 Student Registration Portal. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>

</body>
</html>
