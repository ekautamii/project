document.getElementById("userLoginForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const userUsername = "user";
    const userPassword = "user123";

    const username = document.getElementById("user-username").value;
    const password = document.getElementById("user-password").value;
    const messageElement = document.getElementById("user-message");

    if (username === userUsername && password === userPassword) {
        messageElement.style.color = "green";
        messageElement.textContent = "Login User Berhasil!";
        window.location.href = "user-dashboard.html"; // Redirect ke dashboard user
    } else {
        messageElement.style.color = "red";
        messageElement.textContent = "Username atau Password User salah!";
    }
});
