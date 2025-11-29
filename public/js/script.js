document.addEventListener("DOMContentLoaded", (event) => {
  const depositModal = document.getElementById("depositModal");
  depositModal.addEventListener("show.bs.modal", (event) => {
    const button = event.relatedTarget;
    const amount = button.getAttribute("data-amount");
    const modalAmountSpan = depositModal.querySelector("#modalAmount");
    modalAmountSpan.textContent = amount;
  });

  gsap.registerPlugin(ScrollTrigger);

  // A. Navbar Entrance
  gsap.from(".navbar", {
    duration: 1,
    y: -100,
    opacity: 0,
    ease: "power4.out",
  });

  // B. Hero Content Entrance (Staggered)
  gsap.to(".hero-content", { opacity: 1, duration: 0.1 });
  gsap.from(".hero-element", {
    duration: 1,
    y: 50,
    opacity: 0,
    stagger: 0.2,
    delay: 0.5,
    ease: "power2.out",
  });

  // C. Floating Shapes Entrance
  gsap.from(".hero-shape", {
    duration: 1.5,
    opacity: 0,
    scale: 0,
    stagger: 0.3,
    ease: "back.out(1.7)",
    delay: 1,
  });

  // D. Reveal Left (Contact Form)
  gsap.utils.toArray(".gs-reveal-left").forEach((elem) => {
    gsap.from(elem, {
      scrollTrigger: {
        trigger: elem,
        start: "top 80%",
      },
      x: -100,
      opacity: 0,
      duration: 1,
      ease: "power2.out",
    });
  });

  // E. Reveal Right (Contact Info)
  gsap.utils.toArray(".gs-reveal-right").forEach((elem) => {
    gsap.from(elem, {
      scrollTrigger: {
        trigger: elem,
        start: "top 80%",
      },
      x: 100,
      opacity: 0,
      duration: 1,
      ease: "power2.out",
    });
  });

  // F. Fade Up (Headers)
  gsap.utils.toArray(".gs-fade-up").forEach((elem) => {
    gsap.from(elem, {
      scrollTrigger: {
        trigger: elem,
        start: "top 85%",
      },
      y: 30,
      opacity: 0,
      duration: 0.8,
    });
  });

  // G. Plans / Pricing Cards Stagger
  gsap.to(".pricing-card", {
    scrollTrigger: {
      trigger: "#plans",
      start: "top 75%",
    },
    y: 0,
    opacity: 1,
    duration: 0.8,
    stagger: 0.2,
    ease: "power2.out",
  });

  // H. FAQ Stagger
  gsap.from(".gs-faq-item", {
    scrollTrigger: {
      trigger: "#faqAccordion",
      start: "top 80%",
    },
    y: 20,
    opacity: 0,
    duration: 0.6,
    stagger: 0.15,
    ease: "power2.out",
  });
});

function sendAction() {
  const address = document.getElementById("walletAddress").value;
  if (address.length < 10) {
    alert("Please enter a valid BEP20 address.");
  } else {
    // Simulasi Send
    alert("Request sent for address: " + address);
  }
}
