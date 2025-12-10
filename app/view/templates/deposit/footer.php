<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const status = "<?= $data['status']; ?>";
        const title = "<?= $data['title']; ?>";
        const message = "<?= $data['message']; ?>";
        
        // Tampilkan Popup
        Swal.fire({
            icon: status,
            title: title,
            html: message,
            confirmButtonText: 'Back to Dashboard',
            confirmButtonColor: '#345d9d',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?= BASEURL; ?>/account";
            }
        });
    });