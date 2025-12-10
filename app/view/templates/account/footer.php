 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

 <!-- GSAP -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
 <script>
   gsap.from(".navbar", {
     duration: 1,
     y: -100,
     opacity: 0,
     ease: "power4.out",
   });
   gsap.from(".gs-fade-down", {
     duration: 0.8,
     y: -30,
     opacity: 0,
     delay: 0.2,
   });
   gsap.from(".gs-reveal-left", {
     duration: 0.8,
     x: -50,
     opacity: 0,
     delay: 0.4,
     ease: "power2.out",
   });
   gsap.from(".gs-reveal-right", {
     duration: 0.8,
     x: 50,
     opacity: 0,
     delay: 0.5,
     ease: "power2.out",
   });
   gsap.from(".gs-fade-up", {
     duration: 0.8,
     y: 30,
     opacity: 0,
     delay: 0.6,
     stagger: 0.1,
   });

   function copyRef() {
     var copyText = document.getElementById("myRefLink");
     copyText.select();
     copyText.setSelectionRange(0, 99999);
     navigator.clipboard.writeText(copyText.value);
     alert("Link copied: " + copyText.value);
   }

   // Fungsi Tab Switcher
   function openTab(evt, tabName) {
     var i, tabcontent, tablinks;
     tabcontent = document.getElementsByClassName("tab-content");
     for (i = 0; i < tabcontent.length; i++) {
       tabcontent[i].style.display = "none";
     }

     tablinks = document.getElementsByClassName("tab-btn");
     for (i = 0; i < tablinks.length; i++) {
       tablinks[i].className = tablinks[i].className.replace(" active", "");
     }

     document.getElementById(tabName).style.display = "block";
     evt.currentTarget.className += " active";
   }
 </script>
 </body>

 </html>