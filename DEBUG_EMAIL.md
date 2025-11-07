# Email Debugging Guide

## CSS Path Issue

If CSS is not loading, check:

1. **Browser Console (F12)** - Look for 404 errors on the CSS file
2. **Check the actual URL** - Right-click the page > View Source > Check the CSS link href
3. **Test the path directly** - Try accessing: `http://localhost:3000/public/assets/css/email-style.css`

## Email Not Working - Common Issues

### 1. Gmail SMTP Issues
- Gmail requires **App Passwords** (not regular password)
- Enable 2-Factor Authentication on Gmail account
- Generate App Password: https://myaccount.google.com/apppasswords
- Update password in `app/helpers/sendMail_helper.php`

### 2. Enable Debug Mode
Uncomment this line in `sendMail_helper.php`:
```php
$mail->SMTPDebug = SMTP::DEBUG_SERVER;
```
This will show detailed SMTP connection errors.

### 3. Check PHP Error Logs
- Check `runtime/logs/` folder
- Check PHP error log (usually in WAMP logs)
- Look for PHPMailer exceptions

### 4. Test Email Function Directly
Create a test file to verify PHPMailer works:
```php
<?php
require_once 'app/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'bloodbankdmanage@gmail.com';
$mail->Password = 'your_app_password_here';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port = 465;
$mail->SMTPDebug = SMTP::DEBUG_SERVER; // Enable for testing

$mail->setFrom('bloodbankdmanage@gmail.com', 'Test');
$mail->addAddress('recipient@example.com');
$mail->Subject = 'Test';
$mail->Body = 'Test email';

try {
    $mail->send();
    echo 'Email sent!';
} catch (Exception $e) {
    echo "Error: {$mail->ErrorInfo}";
}
```

### 5. Common Error Messages

- **"SMTP connect() failed"** - Check firewall, port 465/587, or use TLS instead of SSL
- **"Authentication failed"** - Wrong password or need App Password
- **"Could not instantiate mail function"** - PHPMailer not loaded correctly
- **"Invalid address"** - Email format issue

### 6. Alternative: Use Mail() Function
If SMTP doesn't work, you can temporarily use PHP's mail() function for testing.

