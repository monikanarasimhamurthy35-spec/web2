<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online student registration form for college admissions.">
    <title>Student Online Registration | VTU BCSL504</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header" id="top">
        <div class="header-inner">
            <!-- Replace this text placeholder with the college logo if available. -->
            <div class="logo-placeholder" aria-label="College logo placeholder">COLLEGE<br>LOGO</div>
            <div class="college-title">
                <p class="eyebrow">WELCOME TO</p>
                <h1>Your College Name</h1>
                <p>Student Services &amp; Admissions</p>
            </div>
        </div>
        <nav class="main-nav" aria-label="Main navigation">
            <div class="nav-inner">
                <a href="#top">Home</a>
                <a href="#registration">Registration</a>
                <a href="#instructions">Instructions</a>
            </div>
        </nav>
    </header>

    <main class="page-main">
        <section class="intro" id="registration">
            <p class="eyebrow">ONLINE APPLICATION</p>
            <h2>Student Online Registration Form</h2>
            <p>Enter your details below. Fields marked with <span class="required-mark">*</span> are required.</p>
        </section>

        <form id="registration-form" action="process.php" method="post" novalidate>
            <section class="form-section" aria-labelledby="personal-heading">
                <div class="section-heading">
                    <span class="section-number">01</span>
                    <div>
                        <h3 id="personal-heading">Personal Details</h3>
                        <p>Provide your basic contact and identity information.</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="full_name">Student Full Name <span class="required-mark">*</span></label>
                        <input id="full_name" name="full_name" type="text" autocomplete="name" maxlength="100" required>
                        <small class="field-error" id="full_name-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth <span class="required-mark">*</span></label>
                        <input id="date_of_birth" name="date_of_birth" type="date" autocomplete="bday" required>
                        <small class="field-error" id="date_of_birth-error" aria-live="polite"></small>
                    </div>
                    <fieldset class="form-group gender-group">
                        <legend>Gender <span class="required-mark">*</span></legend>
                        <div class="radio-options">
                            <label><input type="radio" name="gender" value="Female" required> Female</label>
                            <label><input type="radio" name="gender" value="Male"> Male</label>
                            <label><input type="radio" name="gender" value="Other"> Other</label>
                        </div>
                        <small class="field-error" id="gender-error" aria-live="polite"></small>
                    </fieldset>
                    <div class="form-group">
                        <label for="email">Email Address <span class="required-mark">*</span></label>
                        <input id="email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="name@example.com" required>
                        <small class="field-error" id="email-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="mobile">Mobile Number <span class="required-mark">*</span></label>
                        <input id="mobile" name="mobile" type="tel" autocomplete="tel" inputmode="tel" maxlength="16" placeholder="+91 9876543210" required>
                        <small class="field-error" id="mobile-error" aria-live="polite"></small>
                    </div>
                </div>
            </section>

            <section class="form-section" aria-labelledby="academic-heading">
                <div class="section-heading">
                    <span class="section-number">02</span>
                    <div>
                        <h3 id="academic-heading">Academic Details</h3>
                        <p>Tell us about your current course and institution.</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="usn">USN / Student ID <span class="required-mark">*</span></label>
                        <input id="usn" name="usn" type="text" autocomplete="off" maxlength="30" required>
                        <small class="field-error" id="usn-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="course">Course / Branch <span class="required-mark">*</span></label>
                        <select id="course" name="course" required>
                            <option value="">Select your course</option>
                            <option value="Computer Science and Engineering">Computer Science and Engineering</option>
                            <option value="Information Science and Engineering">Information Science and Engineering</option>
                            <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                            <option value="Electrical and Electronics Engineering">Electrical and Electronics Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Other">Other</option>
                        </select>
                        <small class="field-error" id="course-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="semester">Current Semester <span class="required-mark">*</span></label>
                        <select id="semester" name="semester" required>
                            <option value="">Select semester</option>
                            <option value="1st Semester">1st Semester</option>
                            <option value="2nd Semester">2nd Semester</option>
                            <option value="3rd Semester">3rd Semester</option>
                            <option value="4th Semester">4th Semester</option>
                            <option value="5th Semester">5th Semester</option>
                            <option value="6th Semester">6th Semester</option>
                            <option value="7th Semester">7th Semester</option>
                            <option value="8th Semester">8th Semester</option>
                        </select>
                        <small class="field-error" id="semester-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="college">College Name <span class="required-mark">*</span></label>
                        <input id="college" name="college" type="text" autocomplete="organization" maxlength="150" required>
                        <small class="field-error" id="college-error" aria-live="polite"></small>
                    </div>
                </div>
            </section>

            <section class="form-section" aria-labelledby="address-heading">
                <div class="section-heading">
                    <span class="section-number">03</span>
                    <div>
                        <h3 id="address-heading">Address Details</h3>
                        <p>Enter your current residential address.</p>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="address">Full Address <span class="required-mark">*</span></label>
                        <textarea id="address" name="address" rows="3" autocomplete="street-address" maxlength="300" required></textarea>
                        <small class="field-error" id="address-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="city">City <span class="required-mark">*</span></label>
                        <input id="city" name="city" type="text" autocomplete="address-level2" maxlength="80" required>
                        <small class="field-error" id="city-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="state">State <span class="required-mark">*</span></label>
                        <input id="state" name="state" type="text" autocomplete="address-level1" maxlength="80" required>
                        <small class="field-error" id="state-error" aria-live="polite"></small>
                    </div>
                    <div class="form-group">
                        <label for="pin_code">PIN Code <span class="required-mark">*</span></label>
                        <input id="pin_code" name="pin_code" type="text" inputmode="numeric" autocomplete="postal-code" maxlength="6" placeholder="6-digit PIN code" required>
                        <small class="field-error" id="pin_code-error" aria-live="polite"></small>
                    </div>
                </div>
            </section>

            <section class="declaration-section" id="instructions">
                <label class="declaration-label" for="declaration">
                    <input id="declaration" name="declaration" type="checkbox" value="1" required>
                    <span>I hereby declare that the information provided is correct.<span class="required-mark"> *</span></span>
                </label>
                <small class="field-error" id="declaration-error" aria-live="polite"></small>
            </section>

            <div class="form-actions">
                <button class="button button-secondary" type="reset">Reset Form</button>
                <button class="button button-primary" type="submit">Submit Registration <span aria-hidden="true">→</span></button>
            </div>
            <p class="privacy-note">Your information is used only to display this registration result for the assignment demonstration.</p>
        </form>
    </main>

    <footer class="site-footer">
        <p>VTU BCSL504 Web Technology Lab &mdash; Student Registration Form</p>
    </footer>

    <!-- jQuery powers the interactive validation in script.js. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
