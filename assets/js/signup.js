// assets/js/signup.js
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.card');
  const nameInput = document.getElementById('name');
  const emailInput = document.getElementById('email');
  const passInput = document.getElementById('password');
  const submitBtn = form.querySelector('button[type="submit"]');

  // Create helper message elements
  const nameHint = document.createElement('div');
  const emailHint = document.createElement('div');
  const passHint = document.createElement('div');
  nameHint.className = 'hint';
  emailHint.className = 'hint';
  passHint.className = 'hint';
  nameInput.closest('.field').appendChild(nameHint);
  emailInput.closest('.field').appendChild(emailHint);
  passInput.closest('.field').appendChild(passHint);

  function validateName() {
    const ok = nameInput.value.trim().length >= 2;
    nameHint.textContent = ok ? '' : 'Please enter at least 2 characters.';
    nameHint.classList.toggle('error', !ok);
    return ok;
  }

  function validateEmail() {
    const v = emailInput.value.trim();
    const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    emailHint.textContent = ok ? '' : 'Please enter a valid email address.';
    emailHint.classList.toggle('error', !ok);
    return ok;
  }

  function validatePass() {
    const ok = passInput.value.length >= 6;
    passHint.textContent = ok ? '' : 'Password must be at least 6 characters.';
    passHint.classList.toggle('error', !ok);
    return ok;
  }

  function updateSubmit() {
    const ok = validateName() && validateEmail() && validatePass();
    submitBtn.disabled = !ok;
  }

  nameInput.addEventListener('input', updateSubmit);
  emailInput.addEventListener('input', updateSubmit);
  passInput.addEventListener('input', updateSubmit);

  // Initial state
  updateSubmit();

  // Final guard on submit (prevents submission if invalid)
  form.addEventListener('submit', (e) => {
    if (!validateName() || !validateEmail() || !validatePass()) {
      e.preventDefault();
    }
  });
});
