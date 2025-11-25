// Switch forms
const signInButton = document.getElementById('signInButton');
const registerButton = document.getElementById('registerButton');
const registerForm = document.getElementById('register');
const signupForm = document.getElementById('signup');

registerButton.addEventListener('click', function() {
  registerForm.style.display = "none";
  signupForm.style.display = "block";
});

signInButton.addEventListener('click', function() {
  signupForm.style.display = "none";
  registerForm.style.display = "block";
});

// ----- SEND REGISTER DATA -----
document.getElementById("signupForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch("register.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(data => alert(data));
});

// ----- SEND LOGIN DATA -----
document.getElementById("loginForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch("login.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    if (data === "success") {
        window.location.href = "homepage.php";
    } else {
        alert(data);
    }
  });
});
