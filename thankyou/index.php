<?php
// Suppress PHP warnings/notices on frontend
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', '0');

// Start session to check for success messages
session_start();

// This is a simple thank-you page.
// All email-sending logic has been moved to individual form handlers (e.g., tutor-registration.php).
// Forms should handle their own email sending via PHPMailer SMTP before redirecting here.

/* Site URL */
$site_url = "https://www.akanksolutions.com/";

/* Site Name */
$site_name = "akanksolutions.com";

/* 
Continue link - goes back to homepage (relative path works from thankyou folder)
*/
$continue = "../";

// Get the user's name from session or request if available
$userName = '';
if (isset($_SESSION['success_message'])) {
    // Name might be in session if stored by form handler
    unset($_SESSION['success_message']); // Clean up
}
if (isset($_REQUEST['name']) && !empty($_REQUEST['name'])) {
    $userName = htmlspecialchars(stripslashes($_REQUEST['name']));
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="refresh" content="5;url=<?php print $continue; ?>">
	<title>Thank you for contacting <?php print $site_name; ?></title>
	<style>
		body 		{font-family:Arial, sans-serif; font-size:13px;}
		p 			{line-height:1.5em;}
		#thankyou 	{margin:200px auto 0px; width:400px; background:#efefef; border:1px solid #ccc; padding:20px;
					-moz-border-radius: 10px; 
					-webkit-border-radius: 10px; 
					border-radius:10px;
					-webkit-box-shadow: 0px 3px 3px #eee;
					-moz-box-shadow: 0px 3px 3px #eee;
					box-shadow: 0px 3px 3px #eee;}
	</style>
</head>
<body>
	<div id="thankyou">
		<p><strong>Thank you<?php if ($userName): ?> <?php echo $userName; ?><?php endif; ?> for contacting us, your message has been sent.</strong></p>
		<p>If you're not redirected in 5 seconds, then <a href="<?php print $continue; ?>">click here to go to the homepage.</a></p>
	</div>
</body>
</html>
