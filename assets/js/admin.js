const lamp = document.getElementById("lamp");
const body = document.getElementById("body");
const login = document.getElementById("loginCard");

let lampOn = false;

lamp.addEventListener("click", () => {

    if (!lampOn) {

        body.classList.add("light");

        login.classList.remove("opacity-0");
        login.classList.remove("pointer-events-none");
        login.classList.remove("translate-y-10");
        login.classList.remove("-z-10");

        lampOn = true;

    } else {

        body.classList.remove("light");

        login.classList.add("opacity-0");
        login.classList.add("pointer-events-none");
        login.classList.add("translate-y-10");
        login.classList.add("-z-10");

        lampOn = false;

    }

});

const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const icon = togglePassword.querySelector("i");

togglePassword.addEventListener("click", () => {

    if (password.type === "password") {

        password.type = "text";

        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");

    }

});