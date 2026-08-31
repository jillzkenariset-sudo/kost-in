/**
 * KostiN - Auth Helper Scripts
 */
document.addEventListener('DOMContentLoaded', function () {
    // Toggle Password Visibility
    const toggleButtons = document.querySelectorAll('.btn-toggle-password');
    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    this.innerHTML = '🙈';
                    this.setAttribute('title', 'Sembunyikan kata sandi');
                } else {
                    input.type = 'password';
                    this.innerHTML = '👁️';
                    this.setAttribute('title', 'Tampilkan kata sandi');
                }
            }
        });
    });
});
