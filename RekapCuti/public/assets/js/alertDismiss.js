document.addEventListener("DOMContentLoaded", function () {
    console.log("Script alertDismiss.js berhasil dimuat!");

    // Menampilkan toast Bootstrap jika ada
    let toastEl = document.querySelector(".toast");
    if (toastEl) {
        console.log("Menampilkan toast...");
        let toast = new bootstrap.Toast(toastEl);
        toast.show();

        // Menghilangkan toast setelah 10 detik
        setTimeout(() => {
            console.log("Menghilangkan toast...");
            toastEl.classList.add("fade-out");

            setTimeout(() => {
                toastEl.remove();
            }, 500); // Hapus setelah efek fade-out selesai
        }, 10000);
    }

    // Menghilangkan alert setelah beberapa detik
    let alerts = document.querySelectorAll(".custom-alert");
    alerts.forEach((alert, index) => {
        setTimeout(function () {
            console.log("Menghilangkan alert ke-", index + 1);
            alert.classList.add("fade-out");

            setTimeout(() => {
                alert.remove();
            }, 500); // Hapus setelah efek animasi selesai
        }, 10000 + index * 1000); // Tambah jeda 1 detik antar alert
    });
});
