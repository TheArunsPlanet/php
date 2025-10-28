<?php
include '../includes/header.php';
?>

<main>
    <div class="container">
        <div class="hero-section">
            <h1>Welcome to <?= htmlspecialchars($header_settings['logo'] ?? 'Default Logo') ?></h1>
            <p><?= htmlspecialchars($header_settings['description'] ?? 'Default Description') ?></p>
        </div>

        <div class="about-content text-center">
            <h2>About Our Journey</h2>
            <p>We're building something amazing here. Stay tuned for exciting updates and features coming soon!</p>

            <div class="features-grid">
                <div class="feature-card fade-in">
                    <div class="icon">🚀</div>
                    <h4>Innovation</h4>
                    <p>We're constantly pushing boundaries and exploring new possibilities in web development.</p>
                </div>

                <div class="feature-card fade-in">
                    <div class="icon">💡</div>
                    <h4>Creativity</h4>
                    <p>Every project is an opportunity to create something unique and meaningful.</p>
                </div>

                <div class="feature-card fade-in">
                    <div class="icon">🌟</div>
                    <h4>Quality</h4>
                    <p>We believe in delivering high-quality solutions that exceed expectations.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include '../includes/footer.php';
?>
