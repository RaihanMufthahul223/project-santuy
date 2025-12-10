<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    gsap.registerPlugin(ScrollTrigger);

    gsap.from(".navbar", {
        duration: 1,
        y: -100,
        opacity: 0,
        ease: "power4.out"
    });
    gsap.from(".gs-fade-in", {
        duration: 1,
        opacity: 0,
        delay: 0.2
    });
    gsap.from(".gs-fade-up", {
        duration: 0.8,
        y: 30,
        opacity: 0,
        delay: 0.2,
        stagger: 0.1
    });
    gsap.from(".gs-scale-up", {
        duration: 0.8,
        scale: 0.9,
        opacity: 0,
        ease: "back.out(1.7)",
        delay: 0.3
    });

    // Stagger Table Rows (Faster and clearer trigger)
    gsap.from(".table-custom tbody tr", {
        scrollTrigger: {
            trigger: ".table-custom",
            start: "top 95%" // Muncul lebih cepat saat di-scroll
        },
        y: 20,
        opacity: 0,
        duration: 0.4,
        stagger: 0.05
    });

    function openBalanceModal(userId, userName, type) {
        // 1. Ambil Element Modal
        const modal = new bootstrap.Modal(document.getElementById('balanceModal'));
        const title = document.getElementById('modalTitle');
        const text = document.getElementById('modalText');
        const inputId = document.getElementById('modalUserId');
        const inputType = document.getElementById('modalType');
        const btn = document.getElementById('modalSubmitBtn');

        // 2. Isi Data ke Form
        inputId.value = userId;
        inputType.value = type;

        // 3. Ubah Tampilan Sesuai Tipe (Add / Sub)
        if (type === 'add') {
            title.innerText = 'Add Balance';
            title.className = 'modal-title fw-bold text-success';
            text.innerHTML = 'Add balance to <b>' + userName + '</b>:';
            btn.innerText = 'Add Balance';
            btn.className = 'btn btn-success';
        } else {
            title.innerText = 'Cut Balance';
            title.className = 'modal-title fw-bold text-danger';
            text.innerHTML = 'Reduce balance from <b>' + userName + '</b>:';
            btn.innerText = 'Cut Balance';
            btn.className = 'btn btn-danger';
        }

        // 4. Tampilkan Modal
        modal.show();
    }
</script>
</body>

</html>