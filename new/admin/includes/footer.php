<!-- This is admin footer. -->

</main>

    <!-- Admin Footer -->
    <footer class="admin-footer">
        <p>Copyright &copy; 2023 Admin Dashboard. All rights reserved.</p>
    </footer>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const sidebarNav = document.querySelector('.sidebar-nav');

            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', function() {
                    mobileMenuToggle.classList.toggle('active');
                    sidebarNav.classList.toggle('open');
                });
            }

            // Close sidebar when clicking on a link (mobile)
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        mobileMenuToggle.classList.remove('active');
                        sidebarNav.classList.remove('open');
                    }
                });
            });

            // Close sidebar when resizing to desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    mobileMenuToggle.classList.remove('active');
                    sidebarNav.classList.remove('open');
                }
            });
        });
    </script>
</body>
</html>