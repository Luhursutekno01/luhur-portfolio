document.addEventListener("DOMContentLoaded", function () {

    /* =========================================================
       ELEMENTS
    ========================================================= */

    const navbar =
        document.getElementById("mainNavbar");

    const mobileButton =
        document.getElementById("mobileMenuButton");

    const mobileMenu =
        document.getElementById("mobileMenu");

    const mobileIcon =
        document.getElementById("mobileMenuIcon");

    const themeToggle =
        document.getElementById("themeToggle");

    const themeIcon =
        document.getElementById("themeIcon");


    /* =========================================================
       NAVBAR SCROLL
    ========================================================= */

    function updateNavbar() {

        if (!navbar) {
            return;
        }

        if (window.scrollY > 20) {

            navbar.classList.add("scrolled");

        } else {

            navbar.classList.remove("scrolled");

        }

    }


    window.addEventListener(
        "scroll",
        updateNavbar
    );

    updateNavbar();


    /* =========================================================
       MOBILE MENU
    ========================================================= */

    function openMobileMenu() {

        if (!mobileMenu || !mobileButton) {
            return;
        }

        mobileMenu.classList.add("show");

        mobileButton.setAttribute(
            "aria-expanded",
            "true"
        );

        mobileButton.setAttribute(
            "aria-label",
            "Close menu"
        );


        if (mobileIcon) {

            mobileIcon.classList.remove(
                "fa-bars"
            );

            mobileIcon.classList.add(
                "fa-xmark"
            );

        }

    }


    function closeMobileMenu() {

        if (!mobileMenu || !mobileButton) {
            return;
        }

        mobileMenu.classList.remove("show");

        mobileButton.setAttribute(
            "aria-expanded",
            "false"
        );

        mobileButton.setAttribute(
            "aria-label",
            "Open menu"
        );


        if (mobileIcon) {

            mobileIcon.classList.remove(
                "fa-xmark"
            );

            mobileIcon.classList.add(
                "fa-bars"
            );

        }

    }


    function toggleMobileMenu() {

        if (!mobileMenu) {
            return;
        }


        if (
            mobileMenu.classList.contains("show")
        ) {

            closeMobileMenu();

        } else {

            openMobileMenu();

        }

    }


    if (mobileButton) {

        mobileButton.addEventListener(
            "click",
            function (event) {

                event.stopPropagation();

                toggleMobileMenu();

            }
        );

    }


    /* =========================================================
       CLOSE MOBILE MENU
       WHEN CLICK NAVIGATION
    ========================================================= */

    document
        .querySelectorAll(".mobile-nav-link")
        .forEach(function (link) {

            link.addEventListener(
                "click",
                function () {

                    closeMobileMenu();

                }
            );

        });


    /* =========================================================
       CLOSE MOBILE MENU
       WHEN CLICK OUTSIDE
    ========================================================= */

    document.addEventListener(
        "click",
        function (event) {

            if (
                !mobileMenu ||
                !mobileButton
            ) {

                return;

            }


            if (
                mobileMenu.classList.contains("show") &&
                !mobileMenu.contains(event.target) &&
                !mobileButton.contains(event.target)
            ) {

                closeMobileMenu();

            }

        }
    );


    /* =========================================================
       CLOSE MOBILE MENU
       AFTER RESIZE
    ========================================================= */

    window.addEventListener(
        "resize",
        function () {

            if (window.innerWidth > 1024) {

                closeMobileMenu();

            }

        }
    );


    /* =========================================================
       DARK MODE
    ========================================================= */

    function setTheme(theme) {

        if (theme === "dark") {

            document.documentElement.classList.add(
                "dark"
            );


            if (themeIcon) {

                themeIcon.classList.remove(
                    "fa-moon"
                );

                themeIcon.classList.add(
                    "fa-sun"
                );

            }


            localStorage.setItem(
                "portfolio_theme",
                "dark"
            );


        } else {

            document.documentElement.classList.remove(
                "dark"
            );


            if (themeIcon) {

                themeIcon.classList.remove(
                    "fa-sun"
                );

                themeIcon.classList.add(
                    "fa-moon"
                );

            }


            localStorage.setItem(
                "portfolio_theme",
                "light"
            );

        }

    }


    const savedTheme =
        localStorage.getItem(
            "portfolio_theme"
        );


    if (savedTheme) {

        setTheme(savedTheme);

    } else {

        setTheme("light");

    }


    if (themeToggle) {

        themeToggle.addEventListener(
            "click",
            function () {

                const isDark =
                    document.documentElement.classList.contains(
                        "dark"
                    );


                setTheme(
                    isDark
                        ? "light"
                        : "dark"
                );

            }
        );

    }


    /* =========================================================
    ACTIVE NAVIGATION
    - Aktif saat diklik
    - Otomatis mengikuti section saat scroll
    ========================================================= */

    const navLinks = document.querySelectorAll(
        ".nav-link[data-nav], .mobile-nav-link[data-nav]"
    );

    const sections = document.querySelectorAll(
        "section[id]"
    );


    /* =========================================================
    SET ACTIVE NAV
    ========================================================= */

    function setActiveNav(sectionId) {

        navLinks.forEach(function (link) {

            const linkSection =
                link.getAttribute("data-nav");

            link.classList.toggle(
                "active",
                linkSection === sectionId
            );

        });

    }


    /* =========================================================
    CLICK NAVIGATION
    ========================================================= */

    navLinks.forEach(function (link) {

        link.addEventListener(
            "click",
            function () {

                const sectionId =
                    this.getAttribute("data-nav");

                if (!sectionId) {
                    return;
                }

                /*
                * Langsung aktif ketika diklik
                */
                setActiveNav(sectionId);

                /*
                * Tutup menu mobile
                */
                if (
                    typeof closeMobileMenu === "function"
                ) {
                    closeMobileMenu();
                }

            }
        );

    });


    /* =========================================================
    ACTIVE BERDASARKAN SECTION YANG TERLIHAT
    ========================================================= */

    const sectionObserver =
        new IntersectionObserver(
            function (entries) {

                /*
                * Ambil section yang sedang paling terlihat
                */

                const visibleSections =
                    entries
                        .filter(function (entry) {
                            return entry.isIntersecting;
                        })
                        .sort(function (a, b) {

                            return (
                                b.intersectionRatio -
                                a.intersectionRatio
                            );

                        });


                if (
                    visibleSections.length > 0
                ) {

                    const activeSection =
                        visibleSections[0]
                            .target
                            .getAttribute("id");


                    if (activeSection) {

                        setActiveNav(
                            activeSection
                        );

                    }

                }

            },
            {
                /*
                * Area tengah layar.
                * Section yang masuk area ini
                * dianggap sedang dilihat.
                */

                root: null,

                rootMargin:
                    "-30% 0px -55% 0px",

                threshold: [
                    0,
                    0.1,
                    0.25,
                    0.5,
                    0.75,
                    1
                ]

            }
        );


    sections.forEach(function (section) {

        sectionObserver.observe(section);

    });


    /* =========================================================
    HOME SAAT HALAMAN BARU DIBUKA
    ========================================================= */

    if (
        window.scrollY < 150
    ) {

        setActiveNav("home");

    }


    /* =========================================================
       GOOGLE TRANSLATE
    ========================================================= */

    const languageToggle =
        document.getElementById(
            "languageToggle"
        );


    const languageDropdown =
        document.getElementById(
            "languageDropdown"
        );


    const languageChevron =
        document.getElementById(
            "languageChevron"
        );


    const currentLanguageFlag =
        document.getElementById(
            "currentLanguageFlag"
        );


    const currentLanguageCode =
        document.getElementById(
            "currentLanguageCode"
        );


    /* =========================================================
       LANGUAGE DROPDOWN
    ========================================================= */

    function closeLanguageDropdown() {

        if (languageDropdown) {

            languageDropdown.classList.remove(
                "show"
            );

        }


        if (languageToggle) {

            languageToggle.setAttribute(
                "aria-expanded",
                "false"
            );

        }


        if (languageChevron) {

            languageChevron.style.transform =
                "rotate(0deg)";

        }

    }


    function openLanguageDropdown() {

        if (!languageDropdown) {
            return;
        }


        languageDropdown.classList.add(
            "show"
        );


        if (languageToggle) {

            languageToggle.setAttribute(
                "aria-expanded",
                "true"
            );

        }


        if (languageChevron) {

            languageChevron.style.transform =
                "rotate(180deg)";

        }

    }


    if (
        languageToggle &&
        languageDropdown
    ) {

        languageToggle.addEventListener(
            "click",
            function (event) {

                event.stopPropagation();


                const isOpen =
                    languageDropdown.classList.contains(
                        "show"
                    );


                if (isOpen) {

                    closeLanguageDropdown();

                } else {

                    openLanguageDropdown();

                }

            }
        );

    }


    /* =========================================================
       CLOSE LANGUAGE DROPDOWN
       WHEN CLICK OUTSIDE
    ========================================================= */

    document.addEventListener(
        "click",
        function (event) {

            if (
                !languageDropdown ||
                !languageToggle
            ) {

                return;

            }


            if (
                !languageDropdown.contains(
                    event.target
                ) &&
                !languageToggle.contains(
                    event.target
                )
            ) {

                closeLanguageDropdown();

            }

        }
    );


    /* =========================================================
       LANGUAGE DATA
    ========================================================= */

    const languageData = {

        id: {
            flag: "🇮🇩",
            code: "ID"
        },

        en: {
            flag: "🇬🇧",
            code: "EN"
        },

        de: {
            flag: "🇩🇪",
            code: "DE"
        }

    };


    /* =========================================================
       GOOGLE TRANSLATE FUNCTION
    ========================================================= */

    function translatePage(language) {

        /*
         * Jika Google Translate belum selesai loading,
         * coba lagi beberapa kali.
         */

        let attempts = 0;

        const maxAttempts = 20;


        function tryTranslate() {

            const googleSelect =
                document.querySelector(
                    ".goog-te-combo"
                );


            if (googleSelect) {

                googleSelect.value =
                    language;


                googleSelect.dispatchEvent(
                    new Event("change")
                );


                updateLanguageButton(
                    language
                );


                closeLanguageDropdown();

                return;

            }


            attempts++;


            if (attempts < maxAttempts) {

                setTimeout(
                    tryTranslate,
                    300
                );

            } else {

                console.warn(
                    "Google Translate belum siap."
                );

            }

        }


        tryTranslate();

    }


    /* =========================================================
       UPDATE LANGUAGE BUTTON
    ========================================================= */

    function updateLanguageButton(
        language
    ) {

        if (
            !languageData[language]
        ) {

            return;

        }


        if (currentLanguageFlag) {

            currentLanguageFlag.textContent =
                languageData[language].flag;

        }


        if (currentLanguageCode) {

            currentLanguageCode.textContent =
                languageData[language].code;

        }

    }


    /* =========================================================
       DESKTOP LANGUAGE OPTIONS
    ========================================================= */

    document
        .querySelectorAll(
            ".language-option[data-google-lang]"
        )
        .forEach(function (button) {

            button.addEventListener(
                "click",
                function (event) {

                    event.preventDefault();

                    event.stopPropagation();


                    const language =
                        this.getAttribute(
                            "data-google-lang"
                        );


                    if (!language) {
                        return;
                    }


                    translatePage(
                        language
                    );

                }
            );

        });


    /* =========================================================
       MOBILE LANGUAGE OPTIONS
    ========================================================= */

    document
        .querySelectorAll(
            ".mobile-language-option[data-google-lang]"
        )
        .forEach(function (button) {

            button.addEventListener(
                "click",
                function (event) {

                    event.preventDefault();


                    const language =
                        this.getAttribute(
                            "data-google-lang"
                        );


                    if (!language) {
                        return;
                    }


                    translatePage(
                        language
                    );


                    /*
                     * Update tombol desktop
                     * kalau sedang ada di halaman
                     */

                    updateLanguageButton(
                        language
                    );


                    /*
                     * Tutup mobile menu
                     */

                    closeMobileMenu();

                }
            );

        });


    /* =========================================================
       GOOGLE TRANSLATE UI CLEANUP
    ========================================================= */

    function hideGoogleTranslateUI() {

        const banner =
            document.querySelector(
                ".goog-te-banner-frame"
            );


        if (banner) {

            banner.style.display =
                "none";

        }


        const gadget =
            document.querySelector(
                ".goog-te-gadget"
            );


        if (gadget) {

            gadget.style.display =
                "none";

        }


        const body =
            document.body;


        if (body) {

            body.style.top = "0";

        }

    }


    /*
     * Jalankan beberapa kali karena
     * Google Translate dimuat secara asynchronous.
     */

    setTimeout(
        hideGoogleTranslateUI,
        500
    );


    setTimeout(
        hideGoogleTranslateUI,
        1500
    );


    setTimeout(
        hideGoogleTranslateUI,
        3000
    );


    /* =========================================================
    GOOGLE TRANSLATE - HIDE BANNER ONLY
    ========================================================= */

    function hideGoogleTranslateBanner() {

        /*
        * JANGAN remove element Google Translate.
        * Kita hanya menyembunyikan tampilan bannernya.
        */

        document
            .querySelectorAll(
                '.goog-te-banner-frame, iframe.goog-te-banner-frame'
            )
            .forEach(function (element) {

                element.style.setProperty(
                    'display',
                    'none',
                    'important'
                );

                element.style.setProperty(
                    'visibility',
                    'hidden',
                    'important'
                );

            });


        /*
        * Google biasanya menggeser body
        * ketika banner aktif.
        */

        document.documentElement.style.setProperty(
            'top',
            '0px',
            'important'
        );


        document.body.style.setProperty(
            'top',
            '0px',
            'important'
        );


        document.body.style.setProperty(
            'margin-top',
            '0px',
            'important'
        );

    }


    /*
    * Jalankan setelah Google Translate
    * selesai dimuat.
    */

    setTimeout(
        hideGoogleTranslateBanner,
        300
    );

    setTimeout(
        hideGoogleTranslateBanner,
        800
    );

    setTimeout(
        hideGoogleTranslateBanner,
        1500
    );

    setTimeout(
        hideGoogleTranslateBanner,
        3000
    );


    /*
    * Google Translate dapat membuat
    * banner secara asynchronous.
    *
    * Kita pantau perubahan DOM,
    * tetapi TIDAK menghapus element Google.
    */

    const googleTranslateObserver =
        new MutationObserver(function () {

            hideGoogleTranslateBanner();

        });


    googleTranslateObserver.observe(
        document.documentElement,
        {
            childList: true,
            subtree: true
        }
    );

    /* =========================================================
    PROJECT FILTER
    ========================================================= */

    const filterButtons = document.querySelectorAll(".project-filter");
    const projectCards = document.querySelectorAll(".project-card");

    if (!filterButtons.length || !projectCards.length) {
        return;
    }

    filterButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const filter = this.dataset.filter;

            /* ACTIVE BUTTON */

            filterButtons.forEach(function (btn) {

                btn.classList.remove(
                    "bg-blue-600",
                    "text-white"
                );

                btn.classList.add(
                    "border",
                    "border-slate-200",
                    "bg-white",
                    "text-slate-500"
                );

            });


            this.classList.remove(
                "border",
                "border-slate-200",
                "bg-white",
                "text-slate-500"
            );

            this.classList.add(
                "bg-blue-600",
                "text-white"
            );


            /* FILTER PROJECT */

            projectCards.forEach(function (card) {

                const category = card.dataset.category;

                if (
                    filter === "all" ||
                    category === filter
                ) {

                    card.classList.remove("hidden");

                } else {

                    card.classList.add("hidden");

                }

            });

        });

    });




});