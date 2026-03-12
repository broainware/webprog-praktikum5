document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Alert Auto-Hide (Biar notifikasi sukses hilang sendiri setelah 3 detik)
    const alertSuccess = document.querySelector('.alert');
    if (alertSuccess) {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertSuccess);
            bsAlert.close();
        }, 3000);
    }

    // 2. Konfirmasi Hapus (Sweet Alert versi simpel)
    const hapusButtons = document.querySelectorAll('.btn-hapus');
    hapusButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const confirmAction = confirm("Yakin ingin menghapus data ini secara permanen?");
            if (!confirmAction) {
                e.preventDefault(); // Membatalkan link hapus jika user klik 'Cancel'
            }
        });
    });

});