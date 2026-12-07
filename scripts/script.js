
// scripts/script.js

document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM fully loaded");

    // -------------------------------
    // ELEMENT SELECTORS
    // -------------------------------

    const mybutton = document.getElementById("btn-back-to-top");
    const toc = document.getElementById("sticky-toc");

    if (!mybutton) console.warn("Back-to-top button not found");
    if (!toc) console.warn("TOC not found");


    // -------------------------------
    // BACK-TO-TOP BUTTON
    // -------------------------------

    if (mybutton) {
        mybutton.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    }


    // -------------------------------
    // NAVBAR FETCH & SCROLL EFFECT
    // -------------------------------

    // NAVBAR
const navbarPlaceholder = document.getElementById("navbar-placeholder");

if (navbarPlaceholder) {
    const navbarType = navbarPlaceholder.dataset.navbarType || "white";

        fetch("/components/navbar.html", { cache: "no-cache" })
        .then(response => {
            if (!response.ok) {
                throw new Error("Navbar not found: " + response.status);
            }
            return response.text();
        })
        .then(data => {
            const tempDiv = document.createElement("div");
            tempDiv.innerHTML = data;

            const chosen = tempDiv.querySelector(
                navbarType === "black" ? "#navbar-black" : "#navbar-white"
            );

            if (!chosen) {
                console.error("Navbar element not found");
                return;
            }

            navbarPlaceholder.replaceChildren(chosen);

            const updateNavbar = () => {
                const isScrolled = window.scrollY > 20;
                chosen.classList.toggle("is-scrolled", isScrolled);
                navbarPlaceholder.classList.toggle("is-scrolled", isScrolled);
            };

            // Initialisation immédiate
            updateNavbar();

            // Écoute du scroll
            window.addEventListener("scroll", updateNavbar, { passive: true });

            console.log("Navbar initialisée :", navbarType);
            console.log("Scroll actuel :", window.scrollY);

            if (window.applyLanguage) {
                window.applyLanguage(navbarPlaceholder);
            }
        })
        .catch(error => console.error("Navbar fetch error:", error));
}


    // -------------------------------
    // FOOTER FETCH
    // -------------------------------

    const footerPlaceholder = document.getElementById("footer-placeholder");

    if (footerPlaceholder) {
        const footerType = footerPlaceholder.dataset.footerType || "white";

            fetch("/components/footer.html", { cache: "no-cache" })
            .then(response => {
                if (!response.ok) {
                    throw new Error("Footer not found: " + response.status);
                }
                return response.text();
            })
            .then(data => {
                const tempDiv = document.createElement("div");
                tempDiv.innerHTML = data;

                const chosen = tempDiv.querySelector(
                    footerType === "black" ? "#footer-black" : "#footer-white"
                );

                if (!chosen) {
                    console.warn("Footer element not found:", footerType);
                    return;
                }

                footerPlaceholder.replaceChildren(chosen);

                if (window.applyLanguage) {
                    window.applyLanguage(footerPlaceholder);
                }
            })
            .catch(error => {
                console.error("Footer fetch error:", error);
            });
    }


    // -------------------------------
    // FLOATING NAV
    // -------------------------------

    const projects = [
        "/audion",
        "/riseup",
        "/soliguide"
    ];

    function setupFloatingNav() {
        const current = window.location.pathname
            .replace(/\/+$/, "")
            .split("/")
            .pop()
            .replace(/\.php$/i, "")
            .toLowerCase();

        const projectIndex = projects.findIndex(project =>
            project.replace("/", "").toLowerCase() === current
        );

        const prev = document.getElementById("link-prev");
        const next = document.getElementById("link-next");

        if (prev) {
            if (projectIndex > 0) {
                prev.href = projects[projectIndex - 1];
                prev.hidden = false;
            } else {
                prev.hidden = true;
            }
        }

        if (next) {
            if (projectIndex !== -1 && projectIndex < projects.length - 1) {
                next.href = projects[projectIndex + 1];
                next.hidden = false;
            } else {
                next.hidden = true;
            }
        }
    }

    const floatingNavPlaceholder = document.getElementById(
        "floating-nav-placeholder"
    );

    if (floatingNavPlaceholder) {
            fetch("/components/floating-nav.html", { cache: "no-cache" })            .then(response => {
                if (!response.ok) {
                    throw new Error("Floating nav not found: " + response.status);
                }
                return response.text();
            })
            .then(data => {
                floatingNavPlaceholder.innerHTML = data;

                if (window.applyLanguage) {
                    window.applyLanguage(floatingNavPlaceholder);
                }

                setupFloatingNav();

                console.log("Floating nav loaded");
            })
            .catch(error => {
                console.error("Floating nav error:", error);
            });
    }


    // -------------------------------
    // RISEUP — STEP CLICK HANDLER
    // -------------------------------

    const steps = document.querySelectorAll("#research .step");

    const images = [
        document.getElementById("image-1"),
        document.getElementById("image-2"),
        document.getElementById("image-3")
    ];

    steps.forEach((step, index) => {
        step.addEventListener("click", () => {

            // Hide all images
            images.forEach(img => {
                if (img) img.style.display = "none";
            });

            // Show selected image
            if (images[index]) {
                images[index].style.display = "block";
            }

            // Update active step
            steps.forEach(s => s.classList.remove("active"));
            step.classList.add("active");
        });
    });

    // First step active by default
    if (steps.length > 0) {
        steps[0].classList.add("active");
    }


    // -------------------------------
    // FULLSCREEN IMAGE VIEWER
    // -------------------------------

    const solutionImages = document.querySelectorAll(".solution-image");

    solutionImages.forEach(img => {
        img.style.cursor = "pointer";

        img.addEventListener("click", () => {

            const overlay = document.createElement("div");

            Object.assign(overlay.style, {
                position: "fixed",
                inset: "0",
                width: "100vw",
                height: "100vh",
                backgroundColor: "rgba(0,0,0,0.8)",
                display: "flex",
                justifyContent: "center",
                alignItems: "center",
                zIndex: "10000",
                cursor: "zoom-out"
            });

            const fullImg = document.createElement("img");
            fullImg.src = img.src;

            Object.assign(fullImg.style, {
                maxWidth: "90%",
                maxHeight: "90%",
                borderRadius: "8px",
                objectFit: "contain",
                cursor: "default"
            });

            overlay.addEventListener("click", () => {
                overlay.remove();
            });

            fullImg.addEventListener("click", event => {
                event.stopPropagation();
            });

            overlay.appendChild(fullImg);
            document.body.appendChild(overlay);
        });
    });

});
