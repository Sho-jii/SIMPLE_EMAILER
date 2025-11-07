<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Helper: sendMail_helper.php
 * 
 * Send Email Helper Function with Attachment Support
 * Uses PHPMailer and LavaLust Upload class for file handling
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if (!function_exists('sendmail_helper')) {
    /**
     * Send email with optional attachment
     * 
     * @param string $to Recipient email address
     * @param string $subject Email subject
     * @param string $body Email body (HTML supported)
     * @param string $attachment_path Optional: Path to attachment file
     * @param string $attachment_name Optional: Custom name for attachment
     * @param string $from_email Optional: Sender email (defaults to config)
     * @param string $from_name Optional: Sender name (defaults to config)
     * @param string $alt_body Optional: Plain text version of email
     * @return array Returns ['success' => bool, 'message' => string]
     */
    function sendmail_helper(
        $to,
        $subject,
        $body,
        $attachment_path = null,
        $attachment_name = null,
        $from_email = 'bloodbankdmanage@gmail.com',
        $from_name = 'Mailer',
        $alt_body = null
    ) {
    $mail = new PHPMailer(true);
        $result = ['success' => false, 'message' => ''];

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'bloodbankdmanage@gmail.com';
            $mail->Password   = 'yopbysbesemvdgay';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->CharSet    = 'UTF-8';

            // Recipients
            $mail->setFrom($from_email, $from_name);
            $mail->addAddress($to);
            $mail->addReplyTo($from_email, $from_name);

            // Attachments
            if (!empty($attachment_path) && file_exists($attachment_path)) {
                if (!empty($attachment_name)) {
                    $mail->addAttachment($attachment_path, $attachment_name);
                } else {
                    $mail->addAttachment($attachment_path);
                }
            }

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = $alt_body ?: strip_tags($body);

            if ($mail->send()) {
                $result['success'] = true;
                $result['message'] = 'Message has been sent successfully';
            } else {
                $result['message'] = 'Message could not be sent. Mailer Error: ' . $mail->ErrorInfo;
            }
        } catch (Exception $e) {
            $result['message'] = "Message could not be sent. Mailer Error: " . $e->getMessage() . " | PHPMailer: " . $mail->ErrorInfo;
        }

        return $result;
    }
}
