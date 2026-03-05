<?php
// 1) Enable full PHP error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Load city configuration
require_once __DIR__ . '/config-loader.php';
$config = $GLOBALS['CITY_CONFIG'];

// 4) Enable SMTP debug only when ?debug_smtp=1 is present
$debugSmtp = isset($_GET['debug_smtp']) && $_GET['debug_smtp'] === '1';

// Include PHPMailer from common folder
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$phpMailerAvailable = true;
$phpMailerBasePath  = null;

// PHPMailer is in common/src
$phpMailerCandidates = [
    __DIR__ . '/src/',
    dirname(__DIR__) . '/common/src/',
    __DIR__ . '/../common/src/',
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

// Use city-specific SMTP configuration from config
$SMTP_EMAIL = $config['smtp_email'];
$SMTP_APP_PASSWORD = $config['smtp_password'];
$ADMIN_EMAIL = $config['admin_email'];

// Helper to generate a CSRF token
function generate_form_token()
{
    if (function_exists('random_bytes')) {
        return bin2hex(random_bytes(32));
    }
    if (function_exists('openssl_random_pseudo_bytes')) {
        return bin2hex(openssl_random_pseudo_bytes(32));
    }
    return bin2hex(md5(uniqid(mt_rand(), true)));
}

// Start session
session_start();

// Initialize variables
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

// Restore success message after redirect
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Create CSRF token if it doesn't exist
if (empty($_SESSION['form_token'])) {
    $_SESSION['form_token'] = generate_form_token();
}

// Run handler only on real form submits
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Honeypot field
    $honeypot = isset($_POST['website']) ? trim($_POST['website']) : '';

    // CSRF/token check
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
    $formData['experience']       = isset($_POST['experiance']) ? trim($_POST['experiance']) : '';
    $formData['subject']          = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $formData['cover_area']       = isset($_POST['cover-area']) ? trim($_POST['cover-area']) : '';
    $formData['transportation']   = isset($_POST['transportation']) ? trim($_POST['transportation']) : '';
    $formData['qualifications']   = isset($_POST['qualifications']) ? trim($_POST['qualifications']) : '';
    $formData['extra_curricular'] = isset($_POST['Extra-curricular']) ? trim($_POST['Extra-curricular']) : '';
    $formData['email']            = isset($_POST['email']) ? trim($_POST['email']) : '';
    $formData['mobile']           = isset($_POST['comments']) ? trim($_POST['comments']) : '';
    $formData['message']          = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Server-side validation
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

    // Age validation
    if ($formData['age'] !== '' && (!ctype_digit($formData['age']) || (int)$formData['age'] <= 0)) {
        $errors[] = 'Age must be a valid number.';
    }

    // Email validation
    if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Mobile validation
    if ($formData['mobile'] !== '' && !preg_match('/^[0-9]{10,15}$/', $formData['mobile'])) {
        $errors[] = 'Mobile Number must be numeric and between 10 to 15 digits.';
    }

    // If validation passes, attempt to send email via PHPMailer SMTP
    if (empty($errors)) {
        if (!$phpMailerAvailable) {
            $errors[] = 'PHPMailer load error: could not find required library files.';
        } else {
            $adminEmail = $ADMIN_EMAIL;
            $emailSubject = 'New Tutor Registration - ' . $config['city_name'];

            // Build HTML email body
            $htmlBody  = '<h2>New Tutor Registration - ' . htmlspecialchars($config['city_name']) . '</h2>';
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

            // Plain-text fallback
            $plainBody  = "A new tutor registration has been submitted for " . $config['city_name'] . ":\n\n";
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

            try {
                $mail = new PHPMailer(true);

                // SMTP configuration using city-specific credentials
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->Port       = 587;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->SMTPAuth   = true;
                $mail->Username   = $SMTP_EMAIL;
                $mail->Password   = $SMTP_APP_PASSWORD;

                // Enable SMTP debug when ?debug_smtp=1 is present
                $mail->SMTPDebug = $debugSmtp ? 2 : 0;
                $mail->Debugoutput = $debugSmtp ? 'html' : 'error_log';

                // Email addressing
                $mail->setFrom($SMTP_EMAIL, 'Tutor Registration - ' . $config['city_name']);
                $mail->addAddress($adminEmail, 'Admin');

                if (!empty($formData['email']) && filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
                    $mail->addReplyTo($formData['email'], $formData['name'] ?: 'Tutor');
                }

                // Content
                $mail->isHTML(true);
                $mail->Subject = $emailSubject;
                $mail->Body    = $htmlBody;
                $mail->AltBody = $plainBody;

                // Send email
                $sent = $mail->send();

                if ($sent === true) {
                    $_SESSION['success_message'] = 'Thank you for registering as a tutor. We will contact you shortly.';
                    header('Location: thankyou/');
                    exit;
                }

                $errors[] = 'PHPMailer ErrorInfo: ' . $mail->ErrorInfo;
            } catch (Exception $e) {
                $errors[] = 'SMTP Exception: ' . $e->getMessage();
                if (isset($mail) && $mail instanceof PHPMailer && !empty($mail->ErrorInfo)) {
                    $errors[] = 'PHPMailer ErrorInfo: ' . $mail->ErrorInfo;
                }
            }
        }
    }
}

// Include header from common folder
include(__DIR__ . '/../common/header.php');
?>
<!--==========================banner============================-->
<div class="contant-area">
   <header class="inner-header">
      <img src="../assets/img/teacher_header.png" class="img-fluid" />
      <div class="head-overlay">
         <div class="d-flex justify-content-center align-items-center h-100">
            <h1 class="heading-1">Tutor Registration</h1>
         </div>
      </div>
   </header>
</div>
<div class="container">
   <div class="section-header">
      <div class="row">
         <div class="col-12 col-md-6 col-center cont-form" style="padding-top: 50px;">
            <div class="content">
               <div class="col-12 about-img wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                  <div class="pb-4">
                     <img class="img-fluid" src="../about/tutor.jpg" alt="" />
                  </div>
               </div>
            </div>
         </div>
        <div class="col-md-6" style="padding-top: 50px; padding-bottom: 50px;">
            <?php if ($successMessage): ?>
            <div class="alert alert-success" role="alert">
               <?php echo htmlspecialchars($successMessage); ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert" style="white-space: pre-wrap;">
               <ul class="mb-0">
                  <?php foreach ($errors as $error): ?>
                  <li><?php echo htmlspecialchars($error); ?></li>
                  <?php endforeach; ?>
               </ul>
            </div>
            <?php endif; ?>
            <form id="contact-form" action="tutor-registration.php" method="post">
               <div class="row">
                  <div class="col-lg-6">
                     <div class="form-group">
                        <input type="hidden" name="recaptcha_response" id="recaptchaResponse" />
                        <input type="text" name="website" value="" style="display:none;" tabindex="-1" autocomplete="off" />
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
                     <div class="form-group"><input type="email" name="email" class="form-control mt-2" placeholder="Enter Your Email" required="" value="<?php echo htmlspecialchars($formData['email']); ?>" /></div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
                        <input
                           type="number"
                           name="comments"
                           class="form-control mt-2"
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
<?php include(__DIR__ . '/../common/footer.php'); ?>


