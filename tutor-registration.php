<?php
// 1) Enable full PHP error reporting (requested)
error_reporting(E_ALL);
ini_set('display_errors', '1');

// 4) Enable SMTP debug only when ?debug_smtp=1 is present
$debugSmtp = isset($_GET['debug_smtp']) && $_GET['debug_smtp'] === '1';

// NOTE: For SMTP debugging (when ?debug_smtp=1), we will output PHPMailer debug info on failures.

// Include PHPMailer (manual / non-Composer integration).
// Expected structure (relative to this file):
//   PHPMailer/
//     src/PHPMailer.php
//     src/SMTP.php
//     src/Exception.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$phpMailerAvailable = true;
$phpMailerBasePath  = null;

// PHPMailer might be placed either in /src (common when copying just the library files)
// or in /PHPMailer/src (common when keeping a PHPMailer folder). Support both.
$phpMailerCandidates = [
    __DIR__ . '/src/',
    __DIR__ . '/PHPMailer/src/',
];

foreach ($phpMailerCandidates as $candidatePath) {
    if (
        file_exists($candidatePath . 'Exception.php') &&
        file_exists($candidatePath . 'PHPMailer.php') &&
        file_exists($candidatePath . 'SMTP.php')
    ) {
        $phpMailerBasePath = $candidatePath;
        break;
    }
}

if ($phpMailerBasePath === null) {
    $phpMailerAvailable = false;
} else {
    require_once $phpMailerBasePath . 'Exception.php';
    require_once $phpMailerBasePath . 'PHPMailer.php';
    require_once $phpMailerBasePath . 'SMTP.php';
}

// 5) SMTP configuration placeholders (requested)
$SMTP_EMAIL = 'dubeyhardik761@gmail.com';
$SMTP_APP_PASSWORD = 'kuwo dvqw irje tyfo';
$ADMIN_EMAIL = 'dubeyhardik761@gmail.com';

// Helper to generate a CSRF token that works on older PHP versions as well.
function generate_form_token()
{
    if (function_exists('random_bytes')) {
        return bin2hex(random_bytes(32));
    }
    if (function_exists('openssl_random_pseudo_bytes')) {
        return bin2hex(openssl_random_pseudo_bytes(32));
    }
    // Fallback (less strong, but avoids fatal errors on very old PHP)
    return bin2hex(md5(uniqid(mt_rand(), true)));
}

// Start session so we can use tokens and flash messages before any output is sent.
session_start();

// -------------------------------
// Tutor registration form handler
// -------------------------------

// Initialize variables to hold form data and messages
$errors = [];
$successMessage = '';

$formData = [
    'name'             => '',
    'age'              => '',
    'experience'       => '',
    'subject'          => '',
    'cover_area'       => '',
    'transportation'   => '',
    'qualifications'   => '',
    'extra_curricular' => '',
    'email'            => '',
    'mobile'           => '',
    'message'          => '',
];

// Restore success message after redirect (Post/Redirect/Get pattern)
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Create a CSRF / spam-prevention token if it doesn't exist
if (empty($_SESSION['form_token'])) {
    $_SESSION['form_token'] = generate_form_token();
}

// Run handler only on real form submits
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Simple honeypot field (real users won't see/fill this)
    $honeypot = isset($_POST['website']) ? trim($_POST['website']) : '';

    // Basic CSRF/token check
    $postedToken  = isset($_POST['form_token']) ? $_POST['form_token'] : '';
    $sessionToken = isset($_SESSION['form_token']) ? $_SESSION['form_token'] : '';

    if ($honeypot !== '') {
        $errors[] = 'Invalid form submission.';
    }

    if (empty($postedToken) || empty($sessionToken) || !hash_equals($sessionToken, $postedToken)) {
        $errors[] = 'Your session has expired. Please try submitting the form again.';
    }

    // Collect and sanitize form data
    $formData['name']             = isset($_POST['name']) ? trim($_POST['name']) : '';
    $formData['age']              = isset($_POST['age']) ? trim($_POST['age']) : '';
    $formData['experience']       = isset($_POST['experiance']) ? trim($_POST['experiance']) : ''; // "experiance" is the HTML field name
    $formData['subject']          = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $formData['cover_area']       = isset($_POST['cover-area']) ? trim($_POST['cover-area']) : '';
    $formData['transportation']   = isset($_POST['transportation']) ? trim($_POST['transportation']) : '';
    $formData['qualifications']   = isset($_POST['qualifications']) ? trim($_POST['qualifications']) : '';
    $formData['extra_curricular'] = isset($_POST['Extra-curricular']) ? trim($_POST['Extra-curricular']) : '';
    $formData['email']            = isset($_POST['email']) ? trim($_POST['email']) : '';
    $formData['mobile']           = isset($_POST['comments']) ? trim($_POST['comments']) : ''; // "comments" holds mobile number
    $formData['message']          = isset($_POST['message']) ? trim($_POST['message']) : '';

    // -----------------------
    // Server-side validation
    // -----------------------

    // Required fields
    $requiredFields = [
        'name'           => 'Name',
        'age'            => 'Age',
        'experience'     => 'Experience',
        'subject'        => 'Subject',
        'cover_area'     => 'Coverable Area',
        'transportation' => 'Mode of Transportation',
        'qualifications' => 'Qualifications',
        'email'          => 'Email',
        'mobile'         => 'Mobile Number',
        'message'        => 'Message',
    ];

    foreach ($requiredFields as $fieldKey => $label) {
        if ($formData[$fieldKey] === '') {
            $errors[] = $label . ' is required.';
        }
    }

    // Age should be a positive integer (basic check)
    if ($formData['age'] !== '' && (!ctype_digit($formData['age']) || (int)$formData['age'] <= 0)) {
        $errors[] = 'Age must be a valid number.';
    }

    // Validate email format
    if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Validate mobile number (numeric, 10-15 digits)
    if ($formData['mobile'] !== '' && !preg_match('/^[0-9]{10,15}$/', $formData['mobile'])) {
        $errors[] = 'Mobile Number must be numeric and between 10 to 15 digits.';
    }

    // If validation passes, attempt to send email via PHPMailer SMTP
    if (empty($errors)) {
        if (!$phpMailerAvailable) {
            // 2) Remove generic message and show the real PHPMailer include problem
            $errors[] = 'PHPMailer load error: could not find required library files under /src or /PHPMailer/src.';
        } else {
        $adminEmail = $ADMIN_EMAIL;

        // Temporary test subject (as requested)
        $emailSubject = 'SMTP Working Test';

        // Build the HTML email body with all submitted details
        $htmlBody  = '<h2>New Tutor Registration</h2>';
        $htmlBody .= '<table cellpadding="6" cellspacing="0" border="1" style="border-collapse:collapse;">';
        $htmlBody .= '<tr><th align="left">Name</th><td>' . htmlspecialchars($formData['name']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Age</th><td>' . htmlspecialchars($formData['age']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Experience</th><td>' . htmlspecialchars($formData['experience']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Subject</th><td>' . htmlspecialchars($formData['subject']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Coverable Area</th><td>' . htmlspecialchars($formData['cover_area']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Mode of Transportation</th><td>' . htmlspecialchars($formData['transportation']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Qualifications</th><td>' . htmlspecialchars($formData['qualifications']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Extra Curricular</th><td>' . htmlspecialchars($formData['extra_curricular'] !== '' ? $formData['extra_curricular'] : 'N/A') . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Email</th><td>' . htmlspecialchars($formData['email']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Mobile Number</th><td>' . htmlspecialchars($formData['mobile']) . '</td></tr>';
        $htmlBody .= '<tr><th align="left">Message</th><td>' . nl2br(htmlspecialchars($formData['message'])) . '</td></tr>';
        $htmlBody .= '</table>';

        // Plain-text fallback body
        $plainBody  = "A new tutor registration has been submitted:\n\n";
        $plainBody .= "Name: " . $formData['name'] . "\n";
        $plainBody .= "Age: " . $formData['age'] . "\n";
        $plainBody .= "Experience: " . $formData['experience'] . "\n";
        $plainBody .= "Subject: " . $formData['subject'] . "\n";
        $plainBody .= "Coverable Area: " . $formData['cover_area'] . "\n";
        $plainBody .= "Mode of Transportation: " . $formData['transportation'] . "\n";
        $plainBody .= "Qualifications: " . $formData['qualifications'] . "\n";
        $plainBody .= "Extra Curricular: " . ($formData['extra_curricular'] !== '' ? $formData['extra_curricular'] : 'N/A') . "\n";
        $plainBody .= "Email: " . $formData['email'] . "\n";
        $plainBody .= "Mobile Number: " . $formData['mobile'] . "\n\n";
        $plainBody .= "Message:\n" . $formData['message'] . "\n";

        // Collect SMTP debug output so we can show it ONLY if sending fails (and only when debug is enabled).
        $smtpDebugLog = '';

        try {
            $mail = new PHPMailer(true);

            // SMTP configuration (Gmail)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->Port       = 587;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
            $mail->SMTPAuth   = true;
            $mail->Username   = $SMTP_EMAIL;
            $mail->Password   = $SMTP_APP_PASSWORD; // Gmail App Password (placeholder)

            // 4) Enable SMTP debug when ?debug_smtp=1 is present
            $mail->SMTPDebug = $debugSmtp ? 2 : 0;
            $mail->Debugoutput = $debugSmtp ? 'html' : 'error_log';

            // Requested addressing rules:
            // - setFrom(): SMTP email
            // - addAddress(): admin email
            // - addReplyTo(): form user's email
            // 6) setFrom() must be SMTP_EMAIL
            $mail->setFrom($SMTP_EMAIL, 'Tutor Registration');
            $mail->addAddress($adminEmail, 'Admin');

            if (!empty($formData['email']) && filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($formData['email'], $formData['name'] ?: 'Tutor');
            }

            // Content
            $mail->isHTML(true);
            $mail->Subject = $emailSubject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = $plainBody;

            // 8) Prevent redirect unless send() returns true
            $sent = $mail->send();

            if ($sent === true) {
                // Success: redirect to thank-you page (existing behavior)
                $_SESSION['success_message'] = 'Thank you for registering as a tutor. We will contact you shortly.';
                header('Location: thankyou/');
                exit;
            }

            // 2) Show the REAL PHPMailer error using $mail->ErrorInfo
            $errors[] = 'PHPMailer ErrorInfo: ' . $mail->ErrorInfo;
        } catch (Exception $e) {
            // 3) In catch block, show the exact exception message
            $errors[] = 'SMTP Exception: ' . $e->getMessage();
            if (!empty($smtpDebugLog)) {
                $errors[] = "SMTP Debug Log:\n" . $smtpDebugLog;
            } else {
                // Fallback for cases where exception is thrown before debug output is captured
                if (isset($mail) && $mail instanceof PHPMailer && !empty($mail->ErrorInfo)) {
                    $errors[] = 'PHPMailer ErrorInfo: ' . $mail->ErrorInfo;
                }
            }
        }
        }
    }
}

// Include the existing header (UI remains unchanged)
include('header.php');
?>
<style>
    :root {
        --primary-color: #4a148c; /* Premium purple matching the brand */
        --secondary-color: #7b1fa2;
        --accent-color: #9c27b0;
        --text-color: #333;
        --light-bg: #f8f9fa;
        --white: #ffffff;
        --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        --input-border: #e0e0e0;
        --input-focus: #4a148c;
    }

    body {
        background-color: #fdfdfd;
        color: var(--text-color);
    }

    /* Wrap the entire section for soft background */
    .modern-registration-section {
        padding: 60px 0;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 80vh;
    }

    .registration-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: var(--shadow);
        overflow: hidden;
        margin-top: -80px; /* Overlap with banner */
        position: relative;
        z-index: 10;
        padding: 40px;
        transition: transform 0.3s ease;
    }

    .registration-card:hover {
        transform: translateY(-5px);
    }

    /* Image section enhancement */
    .image-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        height: 100%;
        min-height: 400px;
    }

    .image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .image-container:hover img {
        transform: scale(1.05);
    }

    /* Form styling */
    .cont-form .content {
        height: 100%;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-control {
        border: 2px solid var(--input-border);
        border-radius: 12px;
        padding: 12px 18px;
        height: auto;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #fafafa;
    }

    .form-control:focus {
        border-color: var(--input-focus);
        box-shadow: 0 0 0 4px rgba(74, 20, 140, 0.1);
        background-color: #fff;
        outline: none;
    }

    /* Custom select styling */
    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: calc(100% - 15px) center;
        padding-right: 40px;
    }

    /* Premium Button styling */
    #submit {
        background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 15px 40px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        width: 100%;
        cursor: pointer;
        transition: all 0.4s ease;
        box-shadow: 0 4px 15px rgba(74, 20, 140, 0.3);
        margin-top: 10px;
    }

    #submit:hover {
        background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
        box-shadow: 0 6px 20px rgba(74, 20, 140, 0.4);
        transform: translateY(-2px);
    }

    #submit:active {
        transform: translateY(0);
    }

    /* Alerts */
    .alert {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    /* Inner Header */
    .inner-header {
        position: relative;
        height: 350px;
        overflow: hidden;
    }

    .inner-header img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .heading-1 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 3rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    /* Fixed top spacing */
    .contant-area {
        padding-top: 0;
    }

    @media (max-width: 768px) {
        .registration-card {
            margin-top: -40px;
            padding: 25px;
        }
        .heading-1 {
            font-size: 2rem;
        }
    }
</style>
<!--==========================banner============================-->
<div class="contant-area">
   <header class="inner-header">
      <img src="assets/img/teacher_header.png" class="img-fluid" />
      <div class="head-overlay">
         <div class="d-flex justify-content-center align-items-center h-100">
            <h1 class="heading-1">Tutor Registration</h1>
         </div>
      </div>
   </header>
</div>
<div class="modern-registration-section">
<div class="container">
   <div class="registration-card wow fadeInUp">
      <div class="row">
         <div class="col-12 col-md-6 cont-form">
            <div class="content">
               <div class="image-container">
                  <img src="about/tutor.jpg" alt="Tutor Registration" />
               </div>
            </div>
         </div>
         <div class="col-md-6 form-side">
            <?php if ($successMessage): ?>
            <div class="alert alert-success" role="alert">
               <i class="fa fa-check-circle mr-2"></i> <?php echo htmlspecialchars($successMessage); ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert" style="white-space: pre-wrap;">
               <ul class="mb-0">
                  <?php foreach ($errors as $error): ?>
                  <li><i class="fa fa-exclamation-triangle mr-2"></i> <?php echo htmlspecialchars($error); ?></li>
                  <?php endforeach; ?>
               </ul>
            </div>
            <?php endif; ?>
            <form id="contact-form" action="tutor-registration.php" method="post">
               <div class="row">
                  <div class="col-lg-6">
                     <div class="form-group">
                        <input type="hidden" name="recaptcha_response" id="recaptchaResponse" />
                        <!-- Honeypot field to catch bots; hidden from real users -->
                        <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off" />
                        <!-- CSRF / spam token -->
                        <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($_SESSION['form_token']); ?>" />
                        <input
                           type="text"
                           name="name"
                           class="form-control"
                           placeholder="Your Name"
                           required=""
                           value="<?php echo htmlspecialchars($formData['name']); ?>"
                           />
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group"><input type="text" name="age" class="form-control" placeholder="Age" required="" value="<?php echo htmlspecialchars($formData['age']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group"><input type="text" name="experiance" class="form-control" placeholder="Experiance" required="" value="<?php echo htmlspecialchars($formData['experience']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group"> <input type="text" name="subject" class="form-control" placeholder="Subject" required="" value="<?php echo htmlspecialchars($formData['subject']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group"><input type="text" name="cover-area" class="form-control" placeholder="Coverable Area" required="" value="<?php echo htmlspecialchars($formData['cover_area']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
                        <select name="transportation" class="form-control">
                           <option disabled="" <?php echo $formData['transportation'] === '' ? 'selected' : ''; ?>>Mode Of Transportation</option>
                           <option value="Owned" <?php echo $formData['transportation'] === 'Owned' ? 'selected' : ''; ?>>Owned</option>
                           <option value="Public" <?php echo $formData['transportation'] === 'Public' ? 'selected' : ''; ?>>Public</option>
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group"><input type="text" name="qualifications" class="form-control" placeholder="Qualifications" required="" value="<?php echo htmlspecialchars($formData['qualifications']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group"><input type="text" name="Extra-curricular" class="form-control" placeholder="Extra Curricular (If Any)" value="<?php echo htmlspecialchars($formData['extra_curricular']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group"><input type="email" name="email" class="form-control" placeholder="Enter Your Email" required="" value="<?php echo htmlspecialchars($formData['email']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
                        <input
                           type="number"
                           name="comments"
                           class="form-control"
                           oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');"
                           onkeydown="if(this.value.length==10 &amp;&amp; event.keyCode!=8) return false;"
                           placeholder="Enter Your Mobile Number"
                           required=""
                           value="<?php echo htmlspecialchars($formData['mobile']); ?>"
                           />
                     </div>
                  </div>
                  <div class="col-12">
                     <div class="form-group"><textarea name="message" class="form-control" id="exampleFormControlTextarea1" placeholder="Enter Your Message" rows="3" required=""><?php echo htmlspecialchars($formData['message']); ?></textarea></div>
                  </div>
                  <div class="col-12"><input type="submit" name="submit" id="submit" value="Send Message" /></div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
</div>
<?php include('footer.php'); ?>
<!--==========================Popular Tutors By Subject1===========================-->