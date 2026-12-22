function togglePasswordVisibility() {
        const passwordInput = document.getElementById('text_contra');
        const toggleIcon = document.getElementById('togglePass');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash'); // Changes icon to a "hidden" eye
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye'); // Changes icon back to a regular eye
        }
    }
