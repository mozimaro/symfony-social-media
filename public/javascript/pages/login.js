const loginBtn = document.getElementById("login-submit-button");

const login = async (event) => {
    event.preventDefault();

    const inputsName = ["email", "password"];
    const inputsValue = {};

    inputsName.forEach((name) => {
        const inputEl = document.querySelector(`[name=${name}]`);
        inputsValue[name] = inputEl.value.trim();
    });

    // ✅ 1️⃣ Validation
    const errors = loginSchema(inputsValue); // Validate form data

    // ✅ 2️⃣ Display validation errors in HTML
    // Clear previous errors
    document
        .querySelectorAll("[id^=login__error-]")
        .forEach((el) => (el.textContent = ""));

    Object.entries(errors).forEach(([field, msg]) => {
        const errorEl = document.querySelector(`#login__error-${field}`);
        if (errorEl) {
            errorEl.textContent = msg;
        }
    });

    // Stop if there are validation errors
    if (Object.keys(errors).length > 0) return;

    // ✅ 3️⃣ Call backend API
    try {
        const response = await loginService(inputsValue);
        const decodedToken = jwt_decode(response.data.data.token);

        // Cookies.set("token", response.data.data.token, {
        //     path: "/",
        //     secure: true,
        //     sameSite: "strict",
        // });

        localStorage.setItem("userId", decodedToken.id);
        const isAdmin = decodedToken.role === "admin";
        localStorage.setItem("isAuth", "true");
        localStorage.setItem("isAdmin", `${isAdmin}`);
        showAlert("commonAlert", `user login success`, alertColor.success);
        setTimeout(() => {
            hideAlert("commonAlert");
        }, 2000);

        window.location.href = "/";
    } catch (error) {
        showAlert(
            "commonAlert",
            error.response?.data?.message || error.message,
            alertColor.danger
        );

        setTimeout(() => {
            hideAlert("commonAlert");
        }, 3000);
    }
};

loginBtn.addEventListener("click", login);
