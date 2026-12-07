
(function () {
  const SUPPORTED = ["fr", "en"];
  const DEFAULT = "fr";
  const cache = {};
  let dict = null;
  let current = DEFAULT;

  // -------------------------------
  // LANGUAGE DETECTION
  // -------------------------------

  function detect() {
    let saved = null;

    try {
      saved = localStorage.getItem("lang");
    } catch (e) {}

    if (SUPPORTED.includes(saved)) return saved;

    return (navigator.language || "").toLowerCase().startsWith("en")
      ? "en"
      : DEFAULT;
  }

  // -------------------------------
  // LOAD TRANSLATIONS
  // -------------------------------

let all = null;

async function load(lang) {
  if (cache[lang]) return cache[lang];

  try {
    if (!all) {
      const res = await fetch("/lang/strings.json", { cache: "no-cache" });
      if (!res.ok) throw new Error("strings.json: " + res.status);
      all = await res.json();
    }
    cache[lang] = {};
    for (const key in all) {
      cache[lang][key] = (all[key] && all[key][lang]) || (all[key] && all[key].fr) || key;
    }
  } catch (err) {
    console.error("strings.json KO, repli sur " + lang + ".json", err);
    const res = await fetch("/lang/" + lang + ".json", { cache: "no-cache" });
    if (!res.ok) throw new Error("Cannot load /lang/" + lang + ".json");
    cache[lang] = await res.json();
  }

  return cache[lang];
}

  // -------------------------------
  // APPLY TRANSLATIONS
  // -------------------------------

  function applyLanguage(root) {
    root = root || document;

    if (!dict) return;

    root.querySelectorAll("[data-i18n]").forEach(function (el) {
      const key = el.getAttribute("data-i18n");

      if (key in dict) {
        el.textContent = dict[key];
      } else {
        console.warn("Missing translation key:", key);
      }
    });

    root.querySelectorAll("[data-i18n-alt]").forEach(function (el) {
      const key = el.getAttribute("data-i18n-alt");

      if (key in dict) {
        el.setAttribute("alt", dict[key]);
      } else {
        console.warn("Missing translation key:", key);
      }
    });

    root.querySelectorAll("[data-i18n-aria]").forEach(function (el) {
      const key = el.getAttribute("data-i18n-aria");

      if (key in dict) {
        el.setAttribute("aria-label", dict[key]);
      } else {
        console.warn("Missing translation key:", key);
      }
    });

    root.querySelectorAll("[data-i18n-href]").forEach(function (el) {
      const key = el.getAttribute("data-i18n-href");

      if (key in dict) {
        el.setAttribute("href", dict[key]);
      } else {
        console.warn("Missing translation key:", key);
      }
    });

    root.querySelectorAll("[data-i18n-src]").forEach(function (el) {
      const key = el.getAttribute("data-i18n-src");

      if (key in dict) {
        el.setAttribute("src", dict[key]);
      } else {
        console.warn("Missing translation key:", key);
      }
    });

    // Update language dropdown
    root.querySelectorAll(".language-dropdown").forEach(function (dropdown) {
      const currentLabel = dropdown.querySelector(
        ".language-dropdown__current"
      );

      if (currentLabel) {
        currentLabel.textContent = current.toUpperCase();
      }

      dropdown.querySelectorAll("[data-lang]").forEach(function (button) {
        button.setAttribute(
          "aria-pressed",
          String(button.getAttribute("data-lang") === current)
        );
      });
    });
  }

  // -------------------------------
  // CHANGE LANGUAGE
  // -------------------------------

  async function setLanguage(lang) {
    if (!SUPPORTED.includes(lang)) return;

    if (lang === current && dict) return;

    let nextDict;

    try {
      nextDict = await load(lang);
    } catch (err) {
      console.error(err);
      return;
    }

    const html = document.documentElement;

    // Fade out
    html.classList.add("is-language-fading");

    await new Promise(function (resolve) {
      setTimeout(resolve, 200);
    });

    // Update language
    dict = nextDict;
    current = lang;

    try {
      localStorage.setItem("lang", lang);
    } catch (e) {}

    html.lang = lang;

    applyLanguage();

    // Fade back in
    requestAnimationFrame(function () {
      html.classList.remove("is-language-fading");
    });
  }

  // -------------------------------
  // DROPDOWN INTERACTIONS
  // -------------------------------

  function closeDropdown(dropdown) {
    if (!dropdown) return;

    const toggle = dropdown.querySelector(".language-dropdown__toggle");
    const menu = dropdown.querySelector(".language-dropdown__menu");

    dropdown.classList.remove("is-open");

    if (toggle) {
      toggle.setAttribute("aria-expanded", "false");
    }

    if (menu) {
      menu.hidden = true;
    }
  }

  document.addEventListener("click", function (e) {
    const dropdown = e.target.closest(".language-dropdown");

    // Click on dropdown toggle
    if (dropdown && e.target.closest(".language-dropdown__toggle")) {
      const toggle = dropdown.querySelector(".language-dropdown__toggle");
      const menu = dropdown.querySelector(".language-dropdown__menu");

      const isOpen = dropdown.classList.toggle("is-open");

      toggle.setAttribute("aria-expanded", String(isOpen));
      menu.hidden = !isOpen;

      return;
    }

    // Click on a language option
    if (dropdown) {
      const option = e.target.closest(".language-dropdown__option");

      if (option) {
        const lang = option.getAttribute("data-lang");

        setLanguage(lang);
        closeDropdown(dropdown);

        return;
      }
    }

    // Click outside: close all dropdowns
    document.querySelectorAll(".language-dropdown.is-open").forEach(
      closeDropdown
    );
  });

  // Close dropdown with Escape
  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;

    document.querySelectorAll(".language-dropdown.is-open").forEach(
      function (dropdown) {
        closeDropdown(dropdown);

        const toggle = dropdown.querySelector(
          ".language-dropdown__toggle"
        );

        if (toggle) toggle.focus();
      }
    );
  });

  // -------------------------------
  // GLOBAL FUNCTIONS
  // -------------------------------

  window.applyLanguage = applyLanguage;
  window.setLanguage = setLanguage;
  window.getLanguage = function () {
    return current;
  };

  // -------------------------------
  // INITIALIZATION
  // -------------------------------

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      setLanguage(detect());
    });
  } else {
    setLanguage(detect());
  }
  document.addEventListener("click", function (e) {
    console.log("Clicked:", e.target);
    console.log("Toggle:", e.target.closest(".language-dropdown__toggle"));
    console.log("Dropdown:", e.target.closest(".language-dropdown"));
});

})();
