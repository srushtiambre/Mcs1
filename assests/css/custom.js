// assets/js/custom.js

// Example: auto-hide alert messages after a few seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length) {
        setTimeout(() => {
            alerts.forEach(a => {
                if (a.classList.contains('show')) {
                    // for Bootstrap 5 dismissible alerts
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
                    bsAlert.close();
                } else {
                    a.style.display = 'none';
                }
            });
        }, 4000);
    }
});
