export function initNav() {
  const desktopLinks = document.querySelectorAll(".nav-link[data-section]");
  const mobileLinks = document.querySelectorAll("#mainNav a[data-section]");

  const heroSection = document.getElementById("hero-content");
  const catalogSection = document.getElementById("productCatalog");

  const desktopActiveClass = "nav-active";
  const desktopInactiveClass = "text-muted";
  const desktopHoverClass = "hover:text-primary";

  const mobileActiveClass = "nav-mobile-active";
  const mobileInactiveClasses = ["text-secondary", "font-bold"];

  function setActive(section) {
    // Reset desktop links
    desktopLinks.forEach((link) => {
      link.classList.remove(desktopActiveClass);
      link.classList.add(desktopInactiveClass, desktopHoverClass);
    });

    // Reset mobile links
    mobileLinks.forEach((link) => {
      link.classList.remove(mobileActiveClass);
      link.classList.add(...mobileInactiveClasses);
    });

    // Apply new active state
    const activeDesktop = document.querySelector(
      `.nav-link[data-section="${section}"]`
    );
    const activeMobile = document.querySelector(
      `#mainNav a[data-section="${section}"]`
    );

    if (activeDesktop) {
      activeDesktop.classList.add(desktopActiveClass);
      activeDesktop.classList.remove(desktopInactiveClass, desktopHoverClass);
    }

    if (activeMobile) {
      activeMobile.classList.add(mobileActiveClass);
      activeMobile.classList.remove(...mobileInactiveClasses);
    }
  }

  // Click -> Scroll & Highlight
  [...desktopLinks, ...mobileLinks].forEach((link) => {
    link.addEventListener("click", (e) => {
      const s = link.getAttribute("data-section");
      if (!s) return;

      e.preventDefault();
      const target = s === "home" ? heroSection : catalogSection;
      target.scrollIntoView({ behavior: "smooth" });
      setActive(s);
    });
  });

  // Scroll Highlight (Corrected)
  // Detect sticky header height
  const header = document.querySelector("header, .sticky.top-0");
  const headerHeight = header ? header.offsetHeight : 80;

  // Scroll Highlight (Improved & Smooth)
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        if (entry.target === heroSection) {
          setActive("home");
        } else if (entry.target === catalogSection) {
          setActive("catalog");
        }
      });
    },
    {
      root: null,
      rootMargin: `-${headerHeight + 10}px 0px -40% 0px`,
      threshold: 0.25,
    }
  );

  observer.observe(heroSection);
  observer.observe(catalogSection);

  // Set home link as active by default
  setActive("home");
}
