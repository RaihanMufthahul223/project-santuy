 <script
   src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
   integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
   crossorigin="anonymous"></script>

 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <script src="<?= BASEURL; ?>/js/script.js"></script>
 <script>
   document.addEventListener("DOMContentLoaded", function() {
     const contactForm = document.getElementById('contactForm');
     const submitBtn = document.getElementById('btnContactSubmit');

     if (contactForm) {
       contactForm.addEventListener('submit', function(e) {
         e.preventDefault();

         const name = document.getElementById('name').value;
         const email = document.getElementById('email').value;
         const subject = document.getElementById('subject').value;
         const message = document.getElementById('message').value;

         if (name === '' || email === '' || subject === '' || message === '') {
           Swal.fire({
             icon: 'error',
             title: 'Oops...',
             text: 'Please fill in all fields!',
             confirmButtonColor: '#345d9d'
           });
           return;
         }

         const originalBtnText = submitBtn.innerHTML;
         submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sending...';
         submitBtn.disabled = true;

         setTimeout(() => {
           submitBtn.innerHTML = originalBtnText;
           submitBtn.disabled = false;

           contactForm.reset();

           Swal.fire({
             title: 'Message Sent!',
             text: `Thanks ${name}, our support team will reply to ${email} shortly.`,
             icon: 'success',
             confirmButtonText: 'Great!',
             confirmButtonColor: '#10b981',
             background: '#fff'
           });

         }, 2000);
       });
     }
   });

   document.addEventListener("DOMContentLoaded", function() {
     const depositModal = document.getElementById('depositModal');
     const depositForm = document.getElementById('depositForm');

     if (depositModal && depositForm) {
       depositModal.addEventListener('show.bs.modal', event => {
         const button = event.relatedTarget;
         const planId = button.getAttribute('data-id');
         const price = button.getAttribute('data-price');

         const modalAmount = depositModal.querySelector('#modalAmountDisplay');
         if (modalAmount) modalAmount.textContent = '$' + price;

         depositForm.action = "<?= BASEURL; ?>/deposit/confirmPayment/" + planId;
       });
     }

     const withdrawForm = document.getElementById('withdrawForm');
     const balanceInput = document.getElementById('realDatabaseBalance');

     if (withdrawForm && balanceInput) {
       withdrawForm.addEventListener('submit', function(e) {

         let currentBalance = parseFloat(balanceInput.value);

         if (currentBalance < 5) {
           e.preventDefault();

           Swal.fire({
             icon: 'warning',
             title: 'Insufficient Balance',
             html: `
                Minimum withdrawal is <b>5.0000 USDT</b>.<br>
                Your current balance: <b class="text-danger">${currentBalance.toFixed(4)} USDT</b>
            `,
             confirmButtonColor: '#345d9d',
             confirmButtonText: 'Keep Stacking'
           });

         } else {
           e.preventDefault(); 

           Swal.fire({
             title: 'Processing...',
             text: 'Sending request to blockchain...',
             icon: 'info',
             showConfirmButton: false,
             allowOutsideClick: false,
             didOpen: () => {
               Swal.showLoading();
             }
           });

           setTimeout(() => {
             withdrawForm.submit();
           }, 2000);
         }
       });
     }
   });

   function copyWallet() {
     var copyText = document.getElementById("adminWallet");
     copyText.select();
     copyText.setSelectionRange(0, 99999);
     navigator.clipboard.writeText(copyText.value);
     alert("Link copied: " + copyText.value);
   }
 </script>
 </body>

 </html>