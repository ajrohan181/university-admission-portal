// ============================================================
// UniAdmit — Main JavaScript
// ============================================================

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 5000);
    });

    // Highlight current nav link
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-links a').forEach(function (link) {
        if (link.href && link.href.includes(currentPath.split('/').pop())) {
            link.style.background = 'rgba(255,255,255,0.15)';
            link.style.color = '#fff';
        }
    });

    // GPA validation (client-side only — bypassable intentionally)
    const gpaInput = document.querySelector('input[name="gpa"]');
    if (gpaInput) {
        gpaInput.addEventListener('blur', function () {
            const val = parseFloat(this.value);
            if (isNaN(val) || val < 0 || val > 5) {
                this.style.borderColor = '#c0392b';
            } else {
                this.style.borderColor = '#2d7d46';
            }
        });
    }

    // Status select pre-selection in admin table
    document.querySelectorAll('.inline-form select[name="status"]').forEach(function(sel) {
        const row = sel.closest('tr');
        if (row) {
            const badge = row.querySelector('.status-badge');
            if (badge) {
                const currentStatus = badge.textContent.trim();
                for (let opt of sel.options) {
                    if (opt.value === currentStatus) {
                        opt.selected = true;
                        break;
                    }
                }
            }
        }
    });
});

// Confirm delete
function confirmDelete(msg) {
    return confirm(msg || 'Are you sure you want to delete this?');
}
