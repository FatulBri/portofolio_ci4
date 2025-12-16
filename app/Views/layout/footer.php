    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Dark Mode Toggle
        (function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');
            const html = document.documentElement;

            if (darkModeToggle && darkModeIcon) {
                // Check for saved theme preference or default to light mode
                const currentTheme = localStorage.getItem('theme') || 'light';
                
                // Apply the theme
                if (currentTheme === 'dark') {
                    html.setAttribute('data-theme', 'dark');
                    darkModeIcon.classList.remove('bi-moon-fill');
                    darkModeIcon.classList.add('bi-sun-fill');
                }

                // Toggle theme
                darkModeToggle.addEventListener('click', function() {
                    const currentTheme = html.getAttribute('data-theme');
                    
                    if (currentTheme === 'dark') {
                        html.setAttribute('data-theme', 'light');
                        darkModeIcon.classList.remove('bi-sun-fill');
                        darkModeIcon.classList.add('bi-moon-fill');
                        localStorage.setItem('theme', 'light');
                    } else {
                        html.setAttribute('data-theme', 'dark');
                        darkModeIcon.classList.remove('bi-moon-fill');
                        darkModeIcon.classList.add('bi-sun-fill');
                        localStorage.setItem('theme', 'dark');
                    }
                });
            }
        })();

        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Sidebar toggle for mobile
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }
        });
    </script>
</body>
</html>
