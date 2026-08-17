document.addEventListener("DOMContentLoaded", () => {
    "use strict";

    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const overlay = document.getElementById("overlay");
    const themeToggle = document.getElementById("themeToggle");
    const MOBILE_BREAKPOINT = 1024;

    const isMobile = () => window.innerWidth < MOBILE_BREAKPOINT;

    /* ==========================================================
       SIDEBAR MOBILE — SINGLE SOURCE OF TRUTH
    ========================================================== */
    function setSidebar(open) {
        if (!sidebar) return;

        const shouldOpen = Boolean(open) && isMobile();
        sidebar.classList.toggle("is-open", shouldOpen);

        if (overlay) {
            overlay.classList.toggle("is-visible", shouldOpen);
            overlay.setAttribute("aria-hidden", shouldOpen ? "false" : "true");
        }

        if (sidebarToggle) {
            sidebarToggle.setAttribute("aria-expanded", shouldOpen ? "true" : "false");
            sidebarToggle.setAttribute(
                "aria-label",
                shouldOpen ? "Tutup menu navigasi" : "Buka menu navigasi"
            );
            sidebarToggle.innerHTML = shouldOpen
                ? '<i class="fa-solid fa-xmark"></i>'
                : '<i class="fa-solid fa-bars"></i>';
        }

        document.body.classList.toggle("admin-no-scroll", shouldOpen);
    }

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();
            setSidebar(!sidebar.classList.contains("is-open"));
        });
    }

    if (overlay) {
        overlay.addEventListener("click", () => setSidebar(false));
    }

    if (sidebar) {
        sidebar.querySelectorAll("a").forEach(link => {
            link.addEventListener("click", () => {
                if (isMobile()) setSidebar(false);
            });
        });
    }

    document.addEventListener("keydown", event => {
        if (event.key === "Escape" && sidebar?.classList.contains("is-open")) {
            setSidebar(false);
        }
    });

    let lastMobileState = isMobile();
    window.addEventListener("resize", () => {
        const nowMobile = isMobile();

        if (nowMobile !== lastMobileState) {
            setSidebar(false);
            lastMobileState = nowMobile;
        }
    }, { passive: true });

    // Initial state: closed on mobile, normal on desktop.
    setSidebar(false);


    /* ==========================================================
       DARK MODE
    ========================================================== */
    const savedTheme = localStorage.getItem("luhur-admin-theme");

    if (savedTheme === "dark") {
        document.documentElement.classList.add("dark");
    }

    function updateThemeButton() {
        if (!themeToggle) return;

        const dark = document.documentElement.classList.contains("dark");
        themeToggle.setAttribute("aria-pressed", dark ? "true" : "false");
        themeToggle.setAttribute(
            "aria-label",
            dark ? "Aktifkan mode terang" : "Aktifkan mode gelap"
        );
        themeToggle.innerHTML = dark
            ? '<i class="fa-solid fa-sun"></i>'
            : '<i class="fa-solid fa-moon"></i>';
    }

    if (themeToggle) {
        themeToggle.addEventListener("click", () => {
            const dark = document.documentElement.classList.toggle("dark");
            localStorage.setItem("luhur-admin-theme", dark ? "dark" : "light");
            updateThemeButton();
        });
    }

    updateThemeButton();


    /* ==========================================================
       COUNTERS
    ========================================================== */
    document.querySelectorAll(".counter").forEach(counter => {
        const target = parseInt(counter.dataset.target, 10) || 0;
        if (target <= 0) {
            counter.textContent = "0";
            return;
        }

        let current = 0;
        const step = Math.max(target / 60, 1);

        const tick = () => {
            current += step;
            if (current < target) {
                counter.textContent = Math.ceil(current).toLocaleString("id-ID");
                requestAnimationFrame(tick);
            } else {
                counter.textContent = target.toLocaleString("id-ID");
            }
        };

        tick();
    });


    /* ==========================================================
       AUTO SLUG
    ========================================================== */
    const titleInput = document.querySelector('[name="title"]');
    const slugInput = document.getElementById("slug");

    if (titleInput && slugInput) {
        titleInput.addEventListener("input", () => {
            slugInput.value = titleInput.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, "")
                .trim()
                .replace(/\s+/g, "-")
                .replace(/-+/g, "-");
        });
    }


    /* ==========================================================
       IMAGE PREVIEW
    ========================================================== */
    const thumbnail = document.getElementById("thumbnail");
    const previewImage = document.getElementById("previewImage");
    const previewContainer = document.getElementById("previewContainer");
    const uploadPlaceholder = document.getElementById("uploadPlaceholder");
    const removeImage = document.getElementById("removeImage");

    if (thumbnail && previewImage) {
        thumbnail.addEventListener("change", function () {
            const file = this.files?.[0];
            if (!file) return;

            if (!file.type.startsWith("image/")) {
                this.value = "";
                if (window.Swal) Swal.fire({
                    icon: "warning",
                    title: "File tidak valid",
                    text: "Silakan pilih file gambar."
                });
                return;
            }

            const reader = new FileReader();
            reader.onload = event => {
                previewImage.src = event.target.result;
                previewContainer?.classList.remove("hidden");
                uploadPlaceholder?.classList.add("hidden");
                removeImage?.classList.remove("hidden");
            };
            reader.readAsDataURL(file);
        });
    }

    if (removeImage && thumbnail) {
        removeImage.addEventListener("click", event => {
            event.preventDefault();
            thumbnail.value = "";
            previewImage?.removeAttribute("src");
            previewContainer?.classList.add("hidden");
            uploadPlaceholder?.classList.remove("hidden");
            removeImage.classList.add("hidden");
        });
    }


    /* ==========================================================
       PROJECT FORM VALIDATION
    ========================================================== */
    const projectForm = document.querySelector('form[action*="projects/store.php"]');

    if (projectForm) {
        projectForm.addEventListener("submit", function (event) {
            if (this.dataset.submitting === "true") {
                event.preventDefault();
                return;
            }

            const title = this.querySelector('[name="title"]');
            const thumb = this.querySelector('#thumbnail');
            const github = this.querySelector('[name="github"]');
            const demo = this.querySelector('[name="demo"]');

            if (title && !title.value.trim()) {
                event.preventDefault();
                window.Swal?.fire({ icon:"warning", title:"Judul Project", text:"Silakan isi judul project." });
                title.focus();
                return;
            }

            if (thumb && thumb.files.length === 0) {
                event.preventDefault();
                window.Swal?.fire({ icon:"warning", title:"Thumbnail", text:"Silakan upload thumbnail project." });
                return;
            }

            for (const [input, label] of [[github, "Github"], [demo, "Demo"]]) {
                if (!input || !input.value.trim()) continue;
                try {
                    new URL(input.value.trim());
                } catch {
                    event.preventDefault();
                    window.Swal?.fire({ icon:"error", title:`${label} URL Tidak Valid`, text:`Masukkan URL ${label} yang benar.` });
                    input.focus();
                    return;
                }
            }

            this.dataset.submitting = "true";
            setSubmitLoading(this, "Menyimpan...");
        });
    }


    /* ==========================================================
       DELETE CONFIRMATION
    ========================================================== */
    document.querySelectorAll(".btn-delete").forEach(button => {
        button.addEventListener("click", function (event) {
            event.preventDefault();

            const href = this.href;
            const title = this.dataset.title || "Data";

            if (!window.Swal) {
                if (window.confirm(`Hapus "${title}"?`)) window.location.href = href;
                return;
            }

            Swal.fire({
                icon: "warning",
                title: "Hapus Data?",
                text: `"${title}" akan dihapus permanen.`,
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal",
                confirmButtonColor: "#DC2626",
                cancelButtonColor: "#64748B"
            }).then(result => {
                if (result.isConfirmed) window.location.href = href;
            });
        });
    });


    /* ==========================================================
       LOGOUT
    ========================================================== */
    const logoutBtn = document.getElementById("logoutBtn");
    if (logoutBtn) {
        logoutBtn.addEventListener("click", function (event) {
            event.preventDefault();

            if (!window.Swal) {
                window.location.href = this.href;
                return;
            }

            Swal.fire({
                title: "Logout Dashboard?",
                text: "Anda yakin ingin keluar?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                confirmButtonColor: "#2563EB",
                cancelButtonColor: "#EF4444"
            }).then(result => {
                if (result.isConfirmed) window.location.href = this.href;
            });
        });
    }


    /* ==========================================================
       GENERIC FORM LOADING
       Tidak menggandakan handler project.
    ========================================================== */
    function setSubmitLoading(form, label = "Memproses...") {
        const button = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!button) return;

        button.disabled = true;
        button.dataset.loading = "true";
        button.dataset.originalHtml ||= button.innerHTML;
        button.innerHTML = `<i class="fa-solid fa-spinner fa-spin mr-2"></i>${label}`;
    }

    document.querySelectorAll("form").forEach(form => {
        if (form === projectForm) return;

        form.addEventListener("submit", function () {
            if (this.dataset.submitting === "true") return;
            this.dataset.submitting = "true";
            setSubmitLoading(this);
        });
    });


    /* ==========================================================
       ALERT AUTO CLOSE
    ========================================================== */
    [".alert-success", ".alert-error"].forEach(selector => {
        const alert = document.querySelector(selector);
        if (!alert) return;

        setTimeout(() => {
            alert.style.opacity = "0";
            alert.style.transition = "opacity .25s ease";
            setTimeout(() => alert.remove(), 250);
        }, selector === ".alert-success" ? 4000 : 5000);
    });


    /* ==========================================================
       TOOLTIP
    ========================================================== */
    document.querySelectorAll("[data-tooltip]").forEach(item => {
        if (!item.getAttribute("title")) item.setAttribute("title", item.dataset.tooltip);
    });


    /* ==========================================================
       SCROLL TOP
    ========================================================== */
    const scrollTop = document.getElementById("scrollTop");
    if (scrollTop) {
        const update = () => scrollTop.classList.toggle("hidden", window.scrollY <= 300);
        window.addEventListener("scroll", update, { passive:true });
        update();
        scrollTop.addEventListener("click", event => {
            event.preventDefault();
            window.scrollTo({ top:0, behavior:"smooth" });
        });
    }


    /* ==========================================================
   QUILL ARTICLE EDITOR
========================================================== */

const articleEditorElement = document.getElementById("articleEditor");
const articleContent = document.getElementById("articleContent");

if (articleEditorElement && articleContent) {

    if (typeof Quill === "undefined") {

        console.error("Quill JS belum berhasil dimuat.");

    } else {

        const quill = new Quill(articleEditorElement, {

            theme: "snow",

            placeholder: "Tulis artikel Anda di sini...",

            modules: {

                toolbar: [
                    ["bold", "italic", "underline"],

                    [
                        {
                            header: 2
                        },
                        {
                            header: 3
                        }
                    ],

                    [
                        {
                            list: "ordered"
                        },
                        {
                            list: "bullet"
                        }
                    ],

                    ["link", "code-block"],

                    ["blockquote"]
                ]

            }

        });

        /* LOAD CONTENT UNTUK EDIT */

        if (articleContent.value.trim() !== "") {

            quill.root.innerHTML = articleContent.value;

        }

        /* SIMPAN HTML KE TEXTAREA */

        const articleForm = articleEditorElement.closest("form");

        if (articleForm) {

            articleForm.addEventListener("submit", function () {

                articleContent.value = quill.root.innerHTML;

            });

        }

    }

}


});
