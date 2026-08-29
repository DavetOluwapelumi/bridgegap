const menuToggle = document.querySelector("#menu-toggle");
const mobileMenu = document.querySelector("#mobile-menu");
document.body.classList.add("has-js");

if (menuToggle && mobileMenu) {
  const menuLines = menuToggle.querySelectorAll(".menu-line");

  menuToggle.addEventListener("click", () => {
    const isOpen = menuToggle.getAttribute("aria-expanded") === "true";
    menuToggle.setAttribute("aria-expanded", String(!isOpen));
    menuToggle.setAttribute(
      "aria-label",
      isOpen ? "Open navigation menu" : "Close navigation menu",
    );
    mobileMenu.classList.toggle("is-open", !isOpen);
    menuLines[0].classList.toggle("translate-y-2", !isOpen);
    menuLines[0].classList.toggle("rotate-45", !isOpen);
    menuLines[1].classList.toggle("opacity-0", !isOpen);
    menuLines[2].classList.toggle("-translate-y-2", !isOpen);
    menuLines[2].classList.toggle("-rotate-45", !isOpen);
  });

  mobileMenu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      menuToggle.click();
    });
  });
}

document.querySelectorAll("a[href]").forEach((link) => {
  const destination = new URL(link.href, window.location.href);
  const isPageLink =
    destination.origin === window.location.origin &&
    destination.pathname !== window.location.pathname &&
    !link.href.startsWith("#");

  if (!isPageLink) {
    return;
  }

  link.addEventListener("click", (event) => {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      return;
    }

    event.preventDefault();
    document.body.classList.add("page-leaving");

    window.setTimeout(() => {
      window.location.href = link.href;
    }, 180);
  });
});

const revealItems = document.querySelectorAll("section, footer");
const motionItems = document.querySelectorAll(
  "section .grid > div, section .columns-1 > div",
);

revealItems.forEach((item) => item.classList.add("scroll-reveal"));
motionItems.forEach((item, index) => {
  item.classList.add("motion-item");
  item.style.transitionDelay = `${Math.min(index % 3, 2) * 80}ms`;
});

if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
  document.querySelectorAll(".scroll-reveal, .motion-item").forEach((item) => {
    item.classList.add("is-visible");
  });
} else {
  const revealObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) {
          return;
        }

        entry.target.classList.add("is-visible");
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.12 },
  );

  document.querySelectorAll(".scroll-reveal, .motion-item").forEach((item) => {
    revealObserver.observe(item);
  });
}
