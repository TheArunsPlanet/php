<?php
include '../includes/header.php';
include '../info/contactinfo.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message_content = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message_content)) {
        $contactInfo = new Contactinfo();
        $insertResult = $contactInfo->insertContactinfo($name, $email, $subject, $message_content);

        if ($insertResult) {
            $message = 'Thank you for your message! We\'ll get back to you soon.';
            $messageType = 'success';
        } else {
            $message = 'Something went wrong. Please try again.';
            $messageType = 'error';
        }
    } else {
        $message = 'Please fill in all fields.';
        $messageType = 'error';
    }
}

?>


<main>
    <div class="container">
        <div class="hero-section">
            <h1>Contact Us</h1>
            <p>Get in touch with us! We'd love to hear from you and discuss your next project.</p>
        </div>

        <div class="contact-section">
            <div class="contact-grid">
                <div class="contact-info fade-in">
                    <h3>Get In Touch</h3>
                    <p><strong>Ready to start your next project?</strong></p>
                    <p>Whether you have a question about our services, need technical support, or want to discuss a new project, we're here to help!</p>

                    <div class="mb-3">
                        <p><strong>📧 Email:</strong> contact@somethingnew.com</p>
                        <p><strong>📞 Phone:</strong> +1 (555) 123-4567</p>
                        <p><strong>📍 Address:</strong> 123 Innovation Drive<br>Suite 100<br>Tech City, TC 12345</p>
                    </div>

                    <div class="mb-3">
                        <p><strong>Business Hours:</strong></p>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                        <p>Saturday: 10:00 AM - 4:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>

                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="icon">⚡</div>
                            <h4>Quick Response</h4>
                            <p>We typically respond to inquiries within 24 hours.</p>
                        </div>

                        <div class="feature-card">
                            <div class="icon">🌍</div>
                            <h4>Global Reach</h4>
                            <p>We work with clients worldwide and support multiple time zones.</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form fade-in">
                    <?php if ($message): ?>
                        <div class="message <?php echo $messageType; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <h3>Send us a Message</h3>
                    <form action="contact.php" method="post">
                        <div class="form-group">
                            <label for="name">Name:</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject:</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message:</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Tell us about your project or inquiry..."></textarea>
                        </div>

                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include '../includes/footer.php';
?>