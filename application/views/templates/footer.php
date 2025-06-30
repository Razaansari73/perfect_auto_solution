        </div>
    </div>

    <script>
        // Mobile menu toggle
        $('#mobile-menu-btn').click(function() {
            $('#sidebar').toggleClass('open');
        });

        // Close sidebar when clicking outside on mobile
        $(document).click(function(e) {
            if ($(window).width() <= 768) {
                if (!$(e.target).closest('#sidebar, #mobile-menu-btn').length) {
                    $('#sidebar').removeClass('open');
                }
            }
        });

        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            $('#current-time').text(timeString);
        }
        
        updateTime();
        setInterval(updateTime, 1000);

        // Auto-hide flash messages after 5 seconds
        setTimeout(function() {
            $('.bg-green-100, .bg-red-100').fadeOut();
        }, 5000);

        // API base URL
        window.API_BASE_URL = '<?= base_url() ?>';
    </script>
</body>
</html> 