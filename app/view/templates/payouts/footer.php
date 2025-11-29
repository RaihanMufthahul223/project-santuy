 <!-- Footer -->
 <footer class="bg-dark text-white py-5 text-center">
     <div class="container">
         <div class="row justify-content-center mb-4">
             <div class="col-md-6">
                 <h4 class="fw-bold mb-3"><i class="bi bi-currency-exchange text-success"></i><?= $data['judul']; ?></h4>
                 <p class="text-secondary">The world's leading USDT stacking platform. Secure, transparent, and profitable.</p>
                 <div class="d-flex gap-3 justify-content-center mt-4">
                     <a href="#" class="text-white fs-4 opacity-75 hover-opacity-100"><i class="bi bi-twitter-x"></i></a>
                     <a href="#" class="text-white fs-4 opacity-75 hover-opacity-100"><i class="bi bi-telegram"></i></a>
                     <a href="#" class="text-white fs-4 opacity-75 hover-opacity-100"><i class="bi bi-discord"></i></a>
                 </div>
             </div>
         </div>
         <hr class="border-secondary">
         <p class="mb-0 text-secondary small">&copy; 2025 Tether Stake. All rights reserved.</p>
     </div>
 </footer>

 <!-- Login Modal (For Consistency) -->
 <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content border-0 shadow-lg rounded-4" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
             <div class="modal-header border-0 rounded-top-4 pb-0">
                 <h5 class="modal-title fw-bold text-dark ps-2 pt-2">Log In</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body p-4">
                 <form>
                     <div class="mb-3">
                         <label for="loginEmail" class="form-label small text-uppercase fw-bold text-muted">Email Address</label>
                         <input type="email" class="form-control border-start-0 bg-light" id="loginEmail" placeholder="name@example.com">
                     </div>
                     <div class="mb-3">
                         <label for="loginPassword" class="form-label small text-uppercase fw-bold text-muted">Password</label>
                         <input type="password" class="form-control border-start-0 bg-light" id="loginPassword" placeholder="Enter password">
                     </div>
                     <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-bold shadow-sm" style="background: var(--primary-color); border: none;">Log In to Dashboard</button>
                 </form>
             </div>
         </div>
     </div>
 </div>

 <!-- Bootstrap JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

 <!-- GSAP -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
 <script>
     gsap.registerPlugin(ScrollTrigger);

        gsap.from(".navbar", { duration: 1, y: -100, opacity: 0, ease: "power4.out" });
        gsap.from(".gs-fade-in", { duration: 1, opacity: 0, delay: 0.2 });
        gsap.from(".gs-fade-up", { duration: 0.8, y: 30, opacity: 0, delay: 0.2, stagger: 0.1 });
        gsap.from(".gs-scale-up", { duration: 0.8, scale: 0.9, opacity: 0, ease: "back.out(1.7)", delay: 0.3 });
        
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
 </script>
 </body>

 </html>