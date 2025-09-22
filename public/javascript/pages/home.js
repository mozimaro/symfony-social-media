const createPost = async () => {
    const inputsName = ["title", "description", "image"];
    const inputsValue = {};

    // 1️⃣ جمع القيم
    inputsName.forEach((name) => {
        const inputEl = document.querySelector(`[name=${name}]`);

        if (inputEl) {
            if (inputEl.type === "file") {
                inputsValue[name] = inputEl.files;
            } else {
                inputsValue[name] = inputEl.value.trim();
            }
        }

        const errorEl = document.querySelector(`#error-${name}`);
        if (errorEl) errorEl.textContent = "";
    });

    const errors = createPostSchema(inputsValue);
    document
        .querySelectorAll("[id^=create__post__form__error-]")
        .forEach((el) => (el.textContent = ""));

    Object.entries(errors).forEach(([field, msg]) => {
        const errorEl = document.querySelector(
            `#create__post__form__error-${field}`
        );
        if (errorEl) {
            errorEl.textContent = msg;
        }
    });

    // Stop if there are validation errors
    if (Object.keys(errors).length > 0) return;
    try {
        hideModal("create-post");
        await createPostService(inputsValue);
        showAlert("commonAlert", `create post success`, alertColor.success);
        setTimeout(() => {
            hideAlert("commonAlert");
        }, 2000);
        window.location.reload();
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

document
    .getElementById("create__post__sub__button")
    .addEventListener("click", createPost);
