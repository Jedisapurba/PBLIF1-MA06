    const password = document.getElementById('password');
    const passwordToggle = document.getElementById('togglePassword');

    passwordToggle.addEventListener('click', () => {
      const isVisible = password.type === 'text';
      password.type = isVisible ? 'password' : 'text';
      passwordToggle.textContent = isVisible ? 'Tampilkan' : 'Sembunyikan';
      passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
      passwordToggle.setAttribute('aria-pressed', String(!isVisible));
      password.focus();
    });
