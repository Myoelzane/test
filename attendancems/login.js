document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#login-form');
  if (!form) return;

  const nameInput = form.querySelector('#fullName');
  const passwordInput = form.querySelector('#password');
  const submitButton = form.querySelector('button[type="submit"]');
  const passwordToggle = form.querySelector('.password-toggle');

  passwordToggle?.addEventListener('click', () => {
    const revealPassword = passwordInput.type === 'password';
    passwordInput.type = revealPassword ? 'text' : 'password';
    passwordToggle.textContent = revealPassword ? 'Hide' : 'Show';
    passwordToggle.setAttribute('aria-pressed', String(revealPassword));
    passwordInput.focus();
  });

  form.addEventListener('submit', (event) => {
    nameInput.value = nameInput.value.trim();

    if (!nameInput.value || !passwordInput.value.trim()) {
      event.preventDefault();
      if (!nameInput.value) {
        nameInput.focus();
        nameInput.setCustomValidity('Please enter your full name.');
        nameInput.reportValidity();
        nameInput.setCustomValidity('');
      } else {
        passwordInput.focus();
        passwordInput.setCustomValidity('Please enter your password.');
        passwordInput.reportValidity();
        passwordInput.setCustomValidity('');
      }
      return;
    }

    submitButton.disabled = true;
    submitButton.textContent = 'Logging in…';
  });
});
