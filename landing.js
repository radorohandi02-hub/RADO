function openLogin() {
    document.getElementById("loginWrapper").style.display = "flex";
}

function closeLogin() {
    document.getElementById("loginWrapper").style.display = "none";
}

function showRegister() {
    document.getElementById("loginForm").style.display = "none";
    document.getElementById("registerForm").style.display = "block";
}

function showLogin() {
    document.getElementById("loginForm").style.display = "block";
    document.getElementById("registerForm").style.display = "none";
}