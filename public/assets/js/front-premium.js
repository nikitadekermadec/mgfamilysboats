(function () {
    "use strict";

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const header = document.querySelector("[data-site-header]");

    if (header) {
        const updateHeader = function () {
            header.classList.toggle("is-scrolled", window.scrollY > 12);
        };

        updateHeader();
        window.addEventListener("scroll", updateHeader, { passive: true });
    }

    const revealNodes = Array.from(document.querySelectorAll("[data-reveal]"));
    if (revealNodes.length > 0) {
        if (reduceMotion || !("IntersectionObserver" in window)) {
            revealNodes.forEach(function (node) {
                node.classList.add("is-visible");
            });
        } else {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.16,
                rootMargin: "0px 0px -8% 0px",
            });

            revealNodes.forEach(function (node) {
                observer.observe(node);
            });
        }
    }

    const navbar = document.getElementById("siteNavbar");
    if (navbar && window.bootstrap && window.bootstrap.Collapse) {
        navbar.querySelectorAll("a[href*='#']").forEach(function (link) {
            link.addEventListener("click", function () {
                const collapse = window.bootstrap.Collapse.getOrCreateInstance(navbar, { toggle: false });
                if (collapse) {
                    collapse.hide();
                }
            });
        });
    }

    const heroImage = document.querySelector(".premium-hero__image");
    if (heroImage && !reduceMotion) {
        window.addEventListener("scroll", function () {
            const offset = Math.min(window.scrollY * 0.06, 34);
            heroImage.style.transform = "translate3d(0, " + offset + "px, 0) scale(1.04)";
        }, { passive: true });
    }
})();
