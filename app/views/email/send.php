<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEND EMAIL - Fast. Secure. Minimal.</title>
    <link rel="stylesheet" href="<?= base_url() . PUBLIC_DIR . '/assets/css/email-style.css' ?>">
</head>
<body>
    <!-- Background noise overlay -->
    <div class="noise-overlay"></div>
    
    <!-- Geometric background elements -->
    <div class="geometric-bg">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>
    </div>

    <!-- Main container -->
    <div class="container">
        <!-- Title with glitch effect -->
        <h1 class="glitch-title" data-text="SEND EMAIL">
            <span class="glitch-text">SEND EMAIL</span>
        </h1>
        
        <!-- Subtitle -->
        <p class="subtitle">Fast. Secure. Minimal.</p>

        <!-- Email Form -->
        <div class="form-container">
            <?php if (isset($success) && $success): ?>
                <div class="success-message">
                    <p>✓ Message has been sent successfully!</p>
                </div>
            <?php endif; ?>

            <?php if (isset($errors) && !empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= html_escape($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('email/send') ?>" method="POST" enctype="multipart/form-data" class="email-form">
                <!-- To Field -->
                <div class="form-group">
                    <label for="to" class="form-label">TO:</label>
                    <input 
                        type="email" 
                        id="to" 
                        name="to" 
                        class="form-input" 
                        placeholder="recipient@example.com"
                        required
                        value="<?= isset($form_data['to']) ? html_escape($form_data['to']) : '' ?>"
                    >
                </div>

                <!-- Subject Field -->
                <div class="form-group">
                    <label for="subject" class="form-label">SUBJECT:</label>
                    <input 
                        type="text" 
                        id="subject" 
                        name="subject" 
                        class="form-input" 
                        placeholder="Enter email subject"
                        required
                        value="<?= isset($form_data['subject']) ? html_escape($form_data['subject']) : '' ?>"
                    >
                </div>

                <!-- Message Field -->
                <div class="form-group">
                    <label for="body" class="form-label">MESSAGE:</label>
                    <textarea 
                        id="body" 
                        name="body" 
                        class="form-textarea" 
                        rows="8"
                        placeholder="Type your message here..."
                        required
                    ><?= isset($form_data['body']) ? html_escape($form_data['body']) : '' ?></textarea>
                </div>

                <!-- From Name Field (Optional) -->
                <div class="form-group">
                    <label for="from_name" class="form-label">FROM NAME (Optional):</label>
                    <input 
                        type="text" 
                        id="from_name" 
                        name="from_name" 
                        class="form-input" 
                        placeholder="Your Name"
                        value="<?= isset($form_data['from_name']) ? html_escape($form_data['from_name']) : 'Mailer' ?>"
                    >
                </div>

                <!-- Attachment Field -->
                <div class="form-group">
                    <label for="attachment" class="form-label">ATTACH FILE:</label>
                    <div class="file-upload-wrapper">
                        <input 
                            type="file" 
                            id="attachment" 
                            name="attachment" 
                            class="file-input"
                            accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar"
                        >
                        <label for="attachment" class="file-label">
                            <span class="file-icon">📎</span>
                            <span class="file-text">Choose file or drag here</span>
                        </label>
                        <span class="file-name" id="file-name"></span>
                    </div>
                    <small class="file-hint">Max size: 10MB | Allowed: PDF, DOC, Images, ZIP</small>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="send-button">
                    <span class="button-text">SEND</span>
                    <span class="button-pulse"></span>
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <!-- Social Links -->
        <div class="social-links">
            <a href="#" class="social-link" aria-label="Facebook">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                </svg>
            </a>
            <a href="#" class="social-link" aria-label="Twitter">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                </svg>
            </a>
            <a href="#" class="social-link" aria-label="Instagram">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                </svg>
            </a>
        </div>

        <!-- Music Equalizer Animation -->
        <div class="music-equalizer">
            <span class="music-text">MUSIC BY HEARTBEATS.</span>
            <div class="equalizer">
                <div class="bar bar-1"></div>
                <div class="bar bar-2"></div>
                <div class="bar bar-3"></div>
            </div>
        </div>

        <!-- Designer Credit -->
        <div class="designer-credit">
            <span>DESIGNED BY LAVALUST</span>
        </div>
    </footer>

    <script>
        // File input handler
        const fileInput = document.getElementById('attachment');
        const fileName = document.getElementById('file-name');
        
        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                fileName.textContent = e.target.files[0].name;
                fileName.style.display = 'block';
            } else {
                fileName.style.display = 'none';
            }
        });

        // Form submission animation
        const form = document.querySelector('.email-form');
        const sendButton = document.querySelector('.send-button');
        
        form.addEventListener('submit', function(e) {
            sendButton.classList.add('sending');
            sendButton.querySelector('.button-text').textContent = 'SENDING...';
        });

        // Glitch effect on hover
        const glitchTitle = document.querySelector('.glitch-title');
        glitchTitle.addEventListener('mouseenter', function() {
            this.classList.add('glitch-active');
        });
        glitchTitle.addEventListener('mouseleave', function() {
            this.classList.remove('glitch-active');
        });
    </script>
</body>
</html>

