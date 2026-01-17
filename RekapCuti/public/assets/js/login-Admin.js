document.getElementById("adminLoginForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const adminUsername = "admin";
    const adminPassword = "admin123";

    const username = document.getElementById("admin-username").value;
    const password = document.getElementById("admin-password").value;
    const messageElement = document.getElementById("admin-message");

    if (username === adminUsername && password === adminPassword) {
        messageElement.style.color = "green";
        messageElement.textContent = "Login Admin Berhasil!";
        window.location.href = "admin-dashboard.html"; // Redirect ke dashboard admin
    } else {
        messageElement.style.color = "red";
        messageElement.textContent = "Username atau Password Admin salah!";
    }
});
