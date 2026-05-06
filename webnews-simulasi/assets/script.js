document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Efek Smooth Scroll untuk link navigasi
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            console.log("Navigating to category: " + this.innerText);
        });
    });

    // 2. Simulasi Interaksi Berita (Edukasi)
    const readButtons = document.querySelectorAll('.btn-outline-primary');
    readButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Untuk simulasi, beri pesan bahwa user harus login untuk klaim koin
            if(window.location.pathname.includes('index.php')) {
                alert("Anda akan diarahkan ke halaman login. Setelah login, Anda akan mendapatkan 5 Koin!");
            }
        });
    });

    // 3. Validasi Form Transfer di Profile (Penting untuk edukasi)
    const transferForm = document.querySelector('form[method="POST"]');
    if (transferForm && window.location.pathname.includes('profile.php')) {
        transferForm.addEventListener('submit', function(e) {
            const amount = document.querySelector('input[name="amount"]').value;
            const email = document.querySelector('input[name="target_email"]').value;

            if (!confirm(`Apakah Anda yakin ingin mengirim ${amount} koin ke ${email}? \n\nPERINGATAN: Transaksi ini tidak dapat dibatalkan.`)) {
                e.preventDefault();
            }
        });
    }

    // 4. Deteksi Parameter Token (Untuk simulasi attacker)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('token')) {
        console.warn("SECURITY ALERT: JWT Token terdeteksi di URL parameter! Ini adalah celah keamanan.");
        // Anda bisa menampilkan pesan edukasi di pojok layar jika mau
    }
});