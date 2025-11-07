<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class EmailController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->call->helper('sendMail');
    }

    /**
     * Display email form
     */
    public function index()
    {
        $data['errors'] = [];
        $data['success'] = false;
        $data['form_data'] = [
            'to' => '',
            'subject' => '',
            'body' => '',
            'from_name' => 'Mailer'
        ];
        $this->call->view('email/send', $data);
    }

    /**
     * Send email with attachment
     */
    public function send()
    {
        // If GET request, redirect to form
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            redirect('email');
            return;
        }

        $errors = [];
        $success = false;

        // Process POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get form data
            $to = $this->io->post('to') ?: '';
            $subject = $this->io->post('subject') ?: '';
            $body = $this->io->post('body') ?: '';
            $from_name = $this->io->post('from_name') ?: 'Mailer';

            // Validate required fields
            if (empty($to)) {
                $errors[] = 'Recipient email is required';
            } elseif (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid recipient email address';
            }

            if (empty($subject)) {
                $errors[] = 'Subject is required';
            }

            if (empty($body)) {
                $errors[] = 'Message body is required';
            }

            // Handle file upload if present
            $attachment_path = null;
            $attachment_name = null;

            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == UPLOAD_ERR_OK) {
                $this->call->library('upload', $_FILES['attachment']);

                // Configure upload settings
                $this->upload
                    ->max_size(10) // 10MB max
                    ->set_dir('public/uploads/attachments')
                    ->allowed_extensions(['pdf', 'doc', 'docx', 'txt', 'jpg', 'jpeg', 'png', 'gif', 'zip', 'rar'])
                    ->encrypt_name(); // Optional: encrypt filename for security

                if ($this->upload->do_upload()) {
                    $uploaded_filename = $this->upload->get_filename();
                    $attachment_name = $_FILES['attachment']['name']; // Original filename
                    
                    // Build full path for attachment
                    // Upload class returns filename, we need to prepend the directory
                    $upload_dir = ROOT_DIR . 'public/uploads/attachments/';
                    $attachment_path = $upload_dir . $uploaded_filename;
                    
                    // Ensure file exists
                    if (!file_exists($attachment_path)) {
                        // Try without ROOT_DIR prefix (relative path)
                        $attachment_path = 'public/uploads/attachments/' . $uploaded_filename;
                    }
                } else {
                    $upload_errors = $this->upload->get_errors();
                    $errors = array_merge($errors, $upload_errors);
                }
            }

            // Send email if no errors
            if (empty($errors)) {
                // Wrap body in HTML template with header and footer
                $html_body = $this->wrap_email_template($body, $from_name);

                // Validate attachment path exists if provided
                if ($attachment_path && !file_exists($attachment_path)) {
                    $errors[] = 'Attachment file not found. Please try uploading again.';
                } else {
                    // Check if helper function exists
                    if (!function_exists('sendmail_helper')) {
                        $errors[] = 'Email helper function not loaded. Please check configuration.';
                    } else {
                        $result = sendmail_helper(
                            $to,
                            $subject,
                            $html_body,
                            $attachment_path,
                            $attachment_name
                        );

                        if ($result['success']) {
                            $success = true;
                            // Clean up uploaded file after sending
                            if ($attachment_path && file_exists($attachment_path)) {
                                @unlink($attachment_path);
                            }
                        } else {
                            $errors[] = $result['message'];
                        }
                    }
                }
            }
        }

        // Prepare data for view
        $data['errors'] = $errors;
        $data['success'] = $success;
        $data['form_data'] = [
            'to' => $this->io->post('to') ?: '',
            'subject' => $this->io->post('subject') ?: '',
            'body' => $this->io->post('body') ?: '',
            'from_name' => $this->io->post('from_name') ?: 'Mailer'
        ];
        
        $this->call->view('email/send', $data);
    }

    /**
     * Wrap email body in HTML template with header and footer
     * 
     * @param string $body Email body content
     * @param string $from_name Sender name
     * @return string HTML formatted email
     */
    private function wrap_email_template($body, $from_name = 'Mailer')
    {
        $header = '
        <div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); padding: 30px 20px; text-align: center; border-bottom: 2px solid #00ff88;">
            <h1 style="color: #00ff88; font-family: \'Arial Black\', sans-serif; font-size: 28px; margin: 0; text-transform: uppercase; letter-spacing: 3px; text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);">
                SEND EMAIL
            </h1>
            <p style="color: #888; font-size: 12px; margin: 10px 0 0 0; letter-spacing: 2px;">Fast. Secure. Minimal.</p>
        </div>';

        $footer = '
        <div style="background: #1a1a1a; padding: 20px; text-align: center; border-top: 1px solid #333; margin-top: 30px;">
            <p style="color: #666; font-size: 11px; margin: 0;">
                This email was sent from <strong style="color: #00ff88;">' . htmlspecialchars($from_name) . '</strong>
            </p>
            <p style="color: #444; font-size: 10px; margin: 10px 0 0 0;">
                &copy; ' . date('Y') . ' All rights reserved.
            </p>
        </div>';

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
        </head>
        <body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background: #0a0a0a;">
            <div style="max-width: 600px; margin: 0 auto; background: #1a1a1a;">
                ' . $header . '
                <div style="padding: 40px 30px; background: #1a1a1a; color: #e0e0e0; line-height: 1.6;">
                    ' . nl2br(htmlspecialchars($body)) . '
                </div>
                ' . $footer . '
            </div>
        </body>
        </html>';

        return $html;
    }
}

