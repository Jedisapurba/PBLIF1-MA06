const form = document.getElementById('formRegistrasi');
const passwordField = document.getElementById('password');
const confirmationField = document.getElementById('konfirmasiPassword');

const validatePasswordConfirmation = () => {
  confirmationField.setCustomValidity(
    confirmationField.value && confirmationField.value !== passwordField.value
      ? 'Konfirmasi password tidak sama.'
      : ''
  );
};

form.addEventListener('submit', event => {
  validatePasswordConfirmation();
  if (!form.checkValidity()) {
    event.preventDefault();
    event.stopPropagation();
  }
  form.classList.add('was-validated');
});
passwordField.addEventListener('input', validatePasswordConfirmation);
confirmationField.addEventListener('input', validatePasswordConfirmation);
