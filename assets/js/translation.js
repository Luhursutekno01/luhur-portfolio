const translations = {

    /*
    |--------------------------------------------------------------------------
    | INDONESIA
    |--------------------------------------------------------------------------
    */

    id: {

        nav: {
            home: "Beranda",
            about: "Tentang",
            skills: "Keahlian",
            projects: "Proyek",
            experience: "Pengalaman",
            education: "Pendidikan",
            articles: "Artikel",
            gallery: "Galeri",
            contact: "Kontak"
        },

        hero: {
            greeting: "Halo, saya",
            description: "Selamat datang di portfolio saya.",
            view_projects: "Lihat Proyek",
            contact_me: "Hubungi Saya",
            download_cv: "Download CV"
        },

        about: {
            title: "Tentang Saya",
            subtitle: "Mengenal saya lebih dekat",
            description: "Saya adalah seseorang yang memiliki ketertarikan pada teknologi, sistem informasi, dan pengembangan digital."
        },

        skills: {
            title: "Keahlian",
            subtitle: "Teknologi dan kemampuan yang saya kuasai"
        },

        projects: {
            title: "Proyek",
            subtitle: "Beberapa proyek yang telah saya kerjakan",
            view_detail: "Lihat Detail",
            view_all: "Lihat Semua Proyek"
        },

        experience: {
            title: "Pengalaman",
            subtitle: "Perjalanan pengalaman profesional saya"
        },

        education: {
            title: "Pendidikan",
            subtitle: "Riwayat pendidikan saya"
        },

        articles: {
            title: "Artikel",
            subtitle: "Tulisan dan informasi yang saya bagikan",
            read_more: "Baca Selengkapnya",
            view_all: "Lihat Semua Artikel"
        },

        gallery: {
            title: "Galeri",
            subtitle: "Dokumentasi dan aktivitas saya",
            view_all: "Lihat Semua Galeri"
        },

        contact: {
            title: "Hubungi Saya",
            subtitle: "Mari terhubung dan bekerja sama",
            name: "Nama",
            email: "Email",
            message: "Pesan",
            send: "Kirim Pesan",
            name_placeholder: "Masukkan nama Anda",
            email_placeholder: "Masukkan email Anda",
            message_placeholder: "Tulis pesan Anda..."
        },

        footer: {
            rights: "Hak cipta dilindungi.",
            quick_links: "Tautan Cepat",
            follow_me: "Ikuti Saya"
        }

    },


    /*
    |--------------------------------------------------------------------------
    | ENGLISH
    |--------------------------------------------------------------------------
    */

    en: {

        nav: {
            home: "Home",
            about: "About",
            skills: "Skills",
            projects: "Projects",
            experience: "Experience",
            education: "Education",
            articles: "Articles",
            gallery: "Gallery",
            contact: "Contact"
        },

        hero: {
            greeting: "Hello, I am",
            description: "Welcome to my portfolio.",
            view_projects: "View Projects",
            contact_me: "Contact Me",
            download_cv: "Download CV"
        },

        about: {
            title: "About Me",
            subtitle: "Get to know me better",
            description: "I am someone with an interest in technology, information systems, and digital development."
        },

        skills: {
            title: "Skills",
            subtitle: "Technologies and skills I work with"
        },

        projects: {
            title: "Projects",
            subtitle: "Some of the projects I have worked on",
            view_detail: "View Detail",
            view_all: "View All Projects"
        },

        experience: {
            title: "Experience",
            subtitle: "My professional experience journey"
        },

        education: {
            title: "Education",
            subtitle: "My educational background"
        },

        articles: {
            title: "Articles",
            subtitle: "Articles and information I share",
            read_more: "Read More",
            view_all: "View All Articles"
        },

        gallery: {
            title: "Gallery",
            subtitle: "My documentation and activities",
            view_all: "View All Gallery"
        },

        contact: {
            title: "Contact Me",
            subtitle: "Let's connect and work together",
            name: "Name",
            email: "Email",
            message: "Message",
            send: "Send Message",
            name_placeholder: "Enter your name",
            email_placeholder: "Enter your email",
            message_placeholder: "Write your message..."
        },

        footer: {
            rights: "All rights reserved.",
            quick_links: "Quick Links",
            follow_me: "Follow Me"
        }

    },


    /*
    |--------------------------------------------------------------------------
    | DEUTSCH
    |--------------------------------------------------------------------------
    */

    de: {

        nav: {
            home: "Startseite",
            about: "Über mich",
            skills: "Fähigkeiten",
            projects: "Projekte",
            experience: "Erfahrung",
            education: "Ausbildung",
            articles: "Artikel",
            gallery: "Galerie",
            contact: "Kontakt"
        },

        hero: {
            greeting: "Hallo, ich bin",
            description: "Willkommen in meinem Portfolio.",
            view_projects: "Projekte ansehen",
            contact_me: "Kontakt aufnehmen",
            download_cv: "Lebenslauf herunterladen"
        },

        about: {
            title: "Über mich",
            subtitle: "Lernen Sie mich näher kennen",
            description: "Ich interessiere mich für Technologie, Informationssysteme und digitale Entwicklung."
        },

        skills: {
            title: "Fähigkeiten",
            subtitle: "Technologien und Fähigkeiten, mit denen ich arbeite"
        },

        projects: {
            title: "Projekte",
            subtitle: "Einige Projekte, an denen ich gearbeitet habe",
            view_detail: "Details ansehen",
            view_all: "Alle Projekte ansehen"
        },

        experience: {
            title: "Erfahrung",
            subtitle: "Mein beruflicher Werdegang"
        },

        education: {
            title: "Ausbildung",
            subtitle: "Mein Bildungshintergrund"
        },

        articles: {
            title: "Artikel",
            subtitle: "Artikel und Informationen, die ich teile",
            read_more: "Weiterlesen",
            view_all: "Alle Artikel ansehen"
        },

        gallery: {
            title: "Galerie",
            subtitle: "Meine Dokumentationen und Aktivitäten",
            view_all: "Alle Galerien ansehen"
        },

        contact: {
            title: "Kontakt",
            subtitle: "Lassen Sie uns in Kontakt treten und zusammenarbeiten",
            name: "Name",
            email: "E-Mail",
            message: "Nachricht",
            send: "Nachricht senden",
            name_placeholder: "Geben Sie Ihren Namen ein",
            email_placeholder: "Geben Sie Ihre E-Mail-Adresse ein",
            message_placeholder: "Schreiben Sie Ihre Nachricht..."
        },

        footer: {
            rights: "Alle Rechte vorbehalten.",
            quick_links: "Schnelllinks",
            follow_me: "Folgen Sie mir"
        }

    }

};


/*
|--------------------------------------------------------------------------
| GET TRANSLATION
|--------------------------------------------------------------------------
*/

function getTranslation(
    language,
    key,
    fallback = ""
) {

    const languageData =
        translations[language];

    if (!languageData) {

        return fallback || key;

    }


    const keys =
        key.split(".");


    let value =
        languageData;


    for (
        let i = 0;
        i < keys.length;
        i++
    ) {

        if (
            value &&
            Object.prototype.hasOwnProperty.call(
                value,
                keys[i]
            )
        ) {

            value =
                value[keys[i]];

        }
        else {

            return fallback || key;

        }

    }


    return value;

}


/*
|--------------------------------------------------------------------------
| APPLY TRANSLATION
|--------------------------------------------------------------------------
*/

function applyTranslations(
    language
) {

    /*
    |--------------------------------------------------------------------------
    | TEXT
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            "[data-i18n]"
        )
        .forEach(
            function(element) {

                const key =
                    element.dataset.i18n;


                const translation =
                    getTranslation(
                        language,
                        key
                    );


                if (
                    translation !== key
                ) {

                    element.textContent =
                        translation;

                }

            }
        );


    /*
    |--------------------------------------------------------------------------
    | PLACEHOLDER
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            "[data-i18n-placeholder]"
        )
        .forEach(
            function(element) {

                const key =
                    element.dataset.i18nPlaceholder;


                const translation =
                    getTranslation(
                        language,
                        key
                    );


                if (
                    translation !== key
                ) {

                    element.placeholder =
                        translation;

                }

            }
        );


    /*
    |--------------------------------------------------------------------------
    | TITLE
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            "[data-i18n-title]"
        )
        .forEach(
            function(element) {

                const key =
                    element.dataset.i18nTitle;


                const translation =
                    getTranslation(
                        language,
                        key
                    );


                if (
                    translation !== key
                ) {

                    element.title =
                        translation;

                }

            }
        );


    /*
    |--------------------------------------------------------------------------
    | HTML LANG ATTRIBUTE
    |--------------------------------------------------------------------------
    */

    document.documentElement.lang =
        language;

}


/*
|--------------------------------------------------------------------------
| GET SAVED LANGUAGE
|--------------------------------------------------------------------------
*/

function getSavedLanguage() {

    return localStorage.getItem(
        "portfolio_language"
    ) || "id";

}


/*
|--------------------------------------------------------------------------
| SAVE LANGUAGE
|--------------------------------------------------------------------------
*/

function saveLanguage(
    language
) {

    if (
        !translations[language]
    ) {

        language = "id";

    }


    localStorage.setItem(
        "portfolio_language",
        language
    );


    applyTranslations(
        language
    );


    /*
    |--------------------------------------------------------------------------
    | UPDATE LANGUAGE SWITCHER
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            "[data-current-language]"
        )
        .forEach(
            function(element) {

                element.textContent =
                    language.toUpperCase();

            }
        );


    document
        .querySelectorAll(
            "[data-language-option]"
        )
        .forEach(
            function(element) {

                const option =
                    element.dataset.languageOption;


                element.classList.toggle(
                    "active",
                    option === language
                );

            }
        );

}


/*
|--------------------------------------------------------------------------
| INITIALIZE
|--------------------------------------------------------------------------
*/

document.addEventListener(
    "DOMContentLoaded",
    function() {

        const language =
            getSavedLanguage();


        applyTranslations(
            language
        );


        /*
        |--------------------------------------------------------------------------
        | LANGUAGE OPTIONS
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                "[data-language-option]"
            )
            .forEach(
                function(element) {

                    element.addEventListener(
                        "click",
                        function() {

                            const selectedLanguage =
                                this.dataset.languageOption;


                            saveLanguage(
                                selectedLanguage
                            );

                        }
                    );

                }
            );

    }
);