<?php
declare(strict_types=1);

// Only accept form submissions sent with POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed. Submit the registration form first.');
}

// Read only scalar form values and trim surrounding whitespace.
$fieldNames = [
    'full_name', 'date_of_birth', 'gender', 'email', 'mobile',
    'usn', 'course', 'semester', 'college', 'address',
    'city', 'state', 'pin_code'
];
$data = [];
foreach ($fieldNames as $fieldName) {
    $value = $_POST[$fieldName] ?? '';
    $data[$fieldName] = is_string($value) ? trim($value) : '';
}
$data['declaration'] = isset($_POST['declaration']) && is_string($_POST['declaration'])
    ? $_POST['declaration']
    : '';

// Validate again on the server; browser validation can be bypassed.
$labels = [
    'full_name' => 'Student Full Name',
    'date_of_birth' => 'Date of Birth',
    'gender' => 'Gender',
    'email' => 'Email Address',
    'mobile' => 'Mobile Number',
    'usn' => 'USN / Student ID',
    'course' => 'Course / Branch',
    'semester' => 'Current Semester',
    'college' => 'College Name',
    'address' => 'Full Address',
    'city' => 'City',
    'state' => 'State',
    'pin_code' => 'PIN Code',
];
$errors = [];
foreach ($labels as $fieldName => $label) {
    if ($data[$fieldName] === '') {
        $errors[] = $label . ' is required.';
    }
}

if ($data['date_of_birth'] !== '') {
    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $data['date_of_birth']);
    $dateErrors = DateTimeImmutable::getLastErrors();
    $validDate = $birthDate !== false
        && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
        && $birthDate->format('Y-m-d') === $data['date_of_birth']
        && $birthDate <= new DateTimeImmutable('today');
    if (!$validDate) {
        $errors[] = 'Enter a valid Date of Birth that is not in the future.';
    }
}

if ($data['gender'] !== '' && !in_array($data['gender'], ['Female', 'Male', 'Other'], true)) {
    $errors[] = 'Select a valid Gender.';
}
if ($data['email'] !== '' && filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = 'Enter a valid Email Address.';
}

$normalizedMobile = preg_replace('/[\s-]+/', '', $data['mobile']);
if ($data['mobile'] !== '' && ($normalizedMobile === null || !preg_match('/^(?:\+91)?[6-9]\d{9}$/', $normalizedMobile))) {
    $errors[] = 'Enter a valid 10-digit Indian Mobile Number (optional +91 prefix).';
}

$allowedCourses = [
    'Computer Science and Engineering',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Electrical and Electronics Engineering',
    'Mechanical Engineering',
    'Civil Engineering',
    'Other',
];
if ($data['course'] !== '' && !in_array($data['course'], $allowedCourses, true)) {
    $errors[] = 'Select a valid Course / Branch.';
}

$allowedSemesters = [
    '1st Semester', '2nd Semester', '3rd Semester', '4th Semester',
    '5th Semester', '6th Semester', '7th Semester', '8th Semester',
];
if ($data['semester'] !== '' && !in_array($data['semester'], $allowedSemesters, true)) {
    $errors[] = 'Select a valid Current Semester.';
}
if ($data['pin_code'] !== '' && !preg_match('/^[1-9][0-9]{5}$/', $data['pin_code'])) {
    $errors[] = 'Enter a valid 6-digit PIN Code.';
}
if ($data['declaration'] !== '1') {
    $errors[] = 'You must accept the declaration before submitting.';
}

// Escape every displayed value to prevent HTML/script injection.
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$displayFields = [
    'full_name' => 'Student Full Name',
    'date_of_birth' => 'Date of Birth',
    'gender' => 'Gender',
    'email' => 'Email Address',
    'mobile' => 'Mobile Number',
    'usn' => 'USN / Student ID',
    'course' => 'Course / Branch',
    'semester' => 'Current Semester',
    'college' => 'College Name',
    'address' => 'Full Address',
    'city' => 'City',
    'state' => 'State',
    'pin_code' => 'PIN Code',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $errors === [] ? 'Registration Successful' : 'Check Registration Details' ?> | VTU BCSL504</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="logo-placeholder" aria-label="College logo placeholder">COLLEGE<br>LOGO</div>
            <div class="college-title">
                <p class="eyebrow">STUDENT SERVICES</p>
                <h1>Your College Name</h1>
                <p>Online Registration</p>
            </div>
        </div>
    </header>

    <main class="page-main result-main">
        <?php if ($errors !== []): ?>
            <section class="result-card error-card" aria-labelledby="result-heading">
                <div class="result-icon error-icon" aria-hidden="true">!</div>
                <p class="eyebrow">SUBMISSION NEEDS ATTENTION</p>
                <h2 id="result-heading">Please check your information</h2>
                <p>We could not complete the registration. Correct the following and submit the form again:</p>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= escapeHtml($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="button button-primary" href="index.php">Return to Registration Form</a>
            </section>
        <?php else: ?>
            <section class="result-card" aria-labelledby="result-heading">
                <div class="result-icon" aria-hidden="true">✓</div>
                <p class="eyebrow">APPLICATION RECEIVED</p>
                <h2 id="result-heading">Registration Successful</h2>
                <p class="success-copy">Thank you, <?= escapeHtml($data['full_name']) ?>. Your registration details have been submitted successfully.</p>

                <h3 class="details-heading">Submitted Student Information</h3>
                <dl class="details-list">
                    <?php foreach ($displayFields as $fieldName => $label): ?>
                        <div class="detail-row">
                            <dt><?= escapeHtml($label) ?></dt>
                            <dd><?= nl2br(escapeHtml($data[$fieldName])) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
                <a class="button button-secondary result-back" href="index.php">Back to Registration Form</a>
            </section>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <p>VTU BCSL504 Web Technology Lab &mdash; Student Registration Form</p>
    </footer>
</body>
</html>
