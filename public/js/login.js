document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");

    function togglePasswordVisibility() {
        const isHidden = passwordInput.type === "password";
        passwordInput.type = isHidden ? "text" : "password";
        toggle.innerHTML = isHidden ? "&#128584;" : "&#128065;";
    }

    if (toggle && passwordInput) {
        toggle.addEventListener("click", togglePasswordVisibility);
        toggle.addEventListener("keydown", function (e) {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                togglePasswordVisibility();
            }
        });
    }

    const form = document.getElementById("loginForm");
    const submitBtn = document.getElementById("submitBtn");
    const emailInput = document.getElementById("email");

    if (form) {
        form.addEventListener("submit", function (e) {
            const email = emailInput.value.trim();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email)) {
                e.preventDefault();
                alert("សូមបញ្ចូលអ៊ីមែលឲ្យបានត្រឹមត្រូវ");
                emailInput.focus();
                return;
            }
            if (passwordInput.value.length < 6) {
                e.preventDefault();
                alert("លេខសម្ងាត់ត្រូវមានយ៉ាងតិច ៦ តួអក្សរ");
                passwordInput.focus();
                return;
            }
            submitBtn.disabled = true;
            submitBtn.textContent = "កំពុងចូលប្រព័ន្ធ...";
        });
    }
});
