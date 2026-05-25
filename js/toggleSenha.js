function toggleSenha() {
  const input = document.getElementById("senha");
  const eyeIcon = document.getElementById("eyeIcon");

  if (input.type === "password") {
    input.type = "text";
    eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
  } else {
    input.type = "password";
    eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
  }
}
