const registerSchema = (inputsValue) => {
    const errors = {};
    if (!inputsValue.email) {
        errors.email = "Email is required";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inputsValue.email)) {
        errors.email = "Invalid email format";
    }

    if (!inputsValue.username) {
        errors.username = "Username is required";
    } else if (inputsValue.username.length < 3) {
        errors.username = "Username must be at least 3 characters";
    }

    if (!inputsValue.password) {
        errors.password = "Password is required";
    } else if (inputsValue.password.length < 6) {
        errors.password = "Password must be at least 6 characters";
    }

    // if (!inputsValue.image || inputsValue.image.length === 0) {
    //     errors.image = "Image is required";
    // }

    // if (!inputsValue.name) {
    //     errors.name = "Name is required";
    // }

    return errors;
};

const loginSchema = (inputsValue) => {
    const errors = {};

    if (!inputsValue.email) {
        errors.email = "Email is required";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inputsValue.email)) {
        errors.email = "Invalid email format";
    }

    if (!inputsValue.password) {
        errors.password = "Password is required";
    } else if (inputsValue.password.length < 6) {
        errors.password = "Password must be at least 6 characters";
    }

    return errors;
};
