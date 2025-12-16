document.addEventListener("DOMContentLoaded", () => {
  // Navbar slide-down animation
  const navbar = document.querySelector(".navbar");
  setTimeout(() => {
    navbar.classList.add("show");
  }, 200);

  // Scroll shadow effect
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });
});


