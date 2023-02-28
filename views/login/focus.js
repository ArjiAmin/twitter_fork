const username = document.getElementById('username');
const usernameLabel = document.getElementById('username-label');

username.focus();
usernameLabel.classList.add("focus");

username.addEventListener('focus', function () {
    usernameLabel.classList.add("focus");
});

username.addEventListener('blur', () => {
    usernameLabel.classList.remove("focus");
});

const password = document.getElementById('password');
const passwordLabel = document.getElementById('password-label');

password.addEventListener('focus', () => {
    passwordLabel.classList.add("focus");
});

password.addEventListener('blur', () => {
    passwordLabel.classList.remove("focus");
});