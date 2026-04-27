        const pwInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePw');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');

        if (pwInput && toggleBtn && eyeOpen && eyeClosed) {
            toggleBtn.addEventListener('click', () => {
                const isHidden = pwInput.type === 'password';
                pwInput.type = isHidden ? 'text' : 'password';
                eyeOpen.style.display = isHidden ? 'none' : '';
                eyeClosed.style.display = isHidden ? '' : 'none';
            });
        }
    
