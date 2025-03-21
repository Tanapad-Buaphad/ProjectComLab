const form = document.getElementById('form');
const username_input = document.getElementById('username-input');
const email_input = document.getElementById('email-input');
const password_input = document.getElementById('password-input');
const repeat_password_input = document.getElementById('repeat-password-input');
const error_message = document.getElementById('error-message');

// ฟังก์ชันตรวจสอบอีเมลให้ถูกต้อง
function isValidEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

form.addEventListener('submit', (e) => {
  let errors = [];

  // ใช้ trim เพื่อลดช่องว่าง
  const usernameVal = username_input.value.trim();
  const emailVal = email_input ? email_input.value.trim() : '';
  const passwordVal = password_input.value;
  const repeatPasswordVal = repeat_password_input ? repeat_password_input.value : '';

  if (email_input) {
    // กรณี Signup
    errors = getSignupFormErrors(usernameVal, emailVal, passwordVal, repeatPasswordVal);
  } else {
    // กรณี Login
    errors = getLoginFormErrors(usernameVal, passwordVal);
  }

  if (errors.length > 0) {
    e.preventDefault();
    showErrors(errors);
    return;
  }

  // ส่งข้อมูลไป PHP via AJAX
  const formData = new FormData(form);
  const action = email_input ? 'register.php' : 'login.php';

  fetch(action, {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      if (email_input) {
        // Signup สำเร็จ → ไป login
        window.location.href = "/ProjectComLab-main/Front-end/Interface/Login/login.html";
      } else {
        // Login สำเร็จ → ไปหน้า main
        window.location.href = "/ProjectComLab-main/Front-end/Interface/Main/mainIndex.php";
      }
    } else {
      showErrors(data.errors);
    }    
  })
  .catch(error => console.error("Error:", error));

  e.preventDefault();
});

function showErrors(errors) {
  error_message.innerText = errors.join(". \n");
  error_message.style.color = "#f06272";

  errors.forEach(error => {
    const err = error.toLowerCase();
    // Highlight Username input
    if (err.includes("username") && (err.includes("required") || err.includes("ไม่ถูกต้อง"))) {
      username_input.parentElement.classList.add('incorrect');
    }
    // Highlight Email input (สำหรับ Signup)
    if (email_input && err.includes("email") && (err.includes("required") || err.includes("invalid"))) {
      email_input.parentElement.classList.add('incorrect');
    }
    // Highlight Password input
    if (err.includes("password") && (err.includes("required") || err.includes("ไม่ถูกต้อง") || err.includes("at least"))) {
      password_input.parentElement.classList.add('incorrect');
      if (repeat_password_input) {
        repeat_password_input.parentElement.classList.add('incorrect');
      }
    }
  });
}

function getSignupFormErrors(username, email, password, repeatPassword) {
  let errors = [];

  if (!username) {
    errors.push('Username is required');
    username_input.parentElement.classList.add('incorrect');
  }
  if (!email) {
    errors.push('Email is required');
    email_input.parentElement.classList.add('incorrect');
  } else if (!isValidEmail(email)) {
    errors.push('Email format is invalid');
    email_input.parentElement.classList.add('incorrect');
  }
  if (!password) {
    errors.push('Password is required');
    password_input.parentElement.classList.add('incorrect');
  } else if (password.length < 8) {
    errors.push('Password must have at least 8 characters');
    password_input.parentElement.classList.add('incorrect');
  }
  if (password !== repeatPassword) {
    errors.push('Password does not match repeated password');
    password_input.parentElement.classList.add('incorrect');
    if (repeat_password_input) {
      repeat_password_input.parentElement.classList.add('incorrect');
    }
  }
  if (!repeatPassword) {
    if (repeat_password_input) {
      repeat_password_input.parentElement.classList.add('incorrect');
    }
  }

  return errors;
}

function getLoginFormErrors(username, password) {
  let errors = [];

  if (!username) {
    errors.push('Username is required');
    username_input.parentElement.classList.add('incorrect');
  }
  if (!password) {
    errors.push('Password is required');
    password_input.parentElement.classList.add('incorrect');
  }

  return errors;
}



// Remove error styles on input change
const allInputs = [username_input, email_input, password_input, repeat_password_input].filter(input => input != null);

allInputs.forEach(input => {
  input.addEventListener('input', () => {
    input.parentElement.classList.remove('incorrect');
    error_message.innerText = '';
  });
});
