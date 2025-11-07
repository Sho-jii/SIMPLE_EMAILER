# Email Sender Setup Guide

## Overview
A dark-themed, glitchy email sending interface built with LavaLust framework. Features include:
- Modern, futuristic UI with glitch animations
- File attachment support using LavaLust Upload class
- HTML email templates with header and footer
- PHPMailer integration for SMTP sending

## Features

### 1. SendMail Helper Function
**Location:** `app/helpers/sendMail_helper.php`

**Usage:**
```php
$result = sendmail_helper(
    $to,                    // Recipient email (required)
    $subject,               // Email subject (required)
    $body,                  // Email body HTML (required)
    $attachment_path,       // Optional: Full path to attachment file
    $attachment_name,       // Optional: Custom attachment name
    $from_email,            // Optional: Sender email (defaults to config)
    $from_name,             // Optional: Sender name (defaults to 'Mailer')
    $alt_body               // Optional: Plain text version
);

// Returns: ['success' => bool, 'message' => string]
```

### 2. Email Controller
**Location:** `app/controllers/EmailController.php`

**Routes:**
- `GET /email` - Display email form
- `POST /email/send` - Process and send email

**Features:**
- Form validation
- File upload handling with LavaLust Upload class
- HTML email template wrapping
- Error handling and success messages

### 3. Email Form View
**Location:** `app/views/email/send.php`

**Design Features:**
- Dark theme with glitch aesthetic
- Responsive design
- Interactive animations
- File upload with drag & drop styling
- Social media links footer
- Music equalizer animation

## Setup Instructions

### 1. Create Upload Directory
Create the uploads directory for attachments:
```bash
mkdir -p public/uploads/attachments
chmod 755 public/uploads/attachments
```

### 2. Configure Email Settings
Edit `app/helpers/sendMail_helper.php` and update:
- SMTP server settings
- Email credentials (Username/Password)
- Default sender email and name

### 3. Load Helper
The helper is automatically loaded in `EmailController`. To use elsewhere:
```php
$this->call->helper('sendMail');
```

### 4. Access the Form
Navigate to: `http://your-domain.com/email`

## File Upload Configuration

The Upload class is configured with:
- **Max size:** 10MB
- **Allowed extensions:** PDF, DOC, DOCX, TXT, JPG, JPEG, PNG, GIF, ZIP, RAR
- **Storage:** `public/uploads/attachments/`
- **Filename:** Encrypted for security

## Email Template

Emails are automatically wrapped with:
- **Header:** Dark gradient with "SEND EMAIL" title
- **Body:** Your message content
- **Footer:** Sender information and copyright

## Customization

### Change Design Colors
Edit `public/assets/css/email-style.css`:
```css
:root {
    --primary-color: #00ff88;  /* Main accent color */
    --glitch-green: #00ff88;    /* Glitch effect color */
    --glitch-pink: #ff0080;     /* Glitch effect color */
}
```

### Modify Email Template
Edit the `wrap_email_template()` method in `EmailController.php`

### Add More Form Fields
Edit `app/views/email/send.php` and update the controller validation

## Troubleshooting

### Upload Not Working
- Check directory permissions: `chmod 755 public/uploads/attachments`
- Verify Upload class is loaded correctly
- Check PHP upload limits in `php.ini`

### Email Not Sending
- Verify SMTP credentials in `sendMail_helper.php`
- Check PHP error logs
- Ensure PHPMailer is installed via Composer
- Test SMTP connection separately

### Glitch Effects Not Showing
- Ensure CSS file is loaded: `public/assets/css/email-style.css`
- Check browser console for errors
- Verify fonts are loading (Orbitron, Rajdhani)

## Security Notes

1. **File Uploads:** Always validate file types and sizes
2. **Email Credentials:** Never commit credentials to version control
3. **Input Validation:** All inputs are sanitized and validated
4. **CSRF Protection:** Consider adding CSRF tokens to forms

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (responsive design)

## Credits

- Design inspired by Make Me Pulse
- Built with LavaLust Framework
- PHPMailer for email functionality

