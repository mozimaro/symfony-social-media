const createPostSchema = (inputsValue) => {
    const errors = {};

    if (!inputsValue.title) {
        errors.title = "Title is required";
    } else if (inputsValue.title.length < 3) {
        errors.title = "Title must be at least 3 characters";
    }

    if (!inputsValue.description) {
        errors.description = "description is required";
    } else if (inputsValue.description.length < 6) {
        errors.description = "description must be at least 6 characters";
    }

    if (!inputsValue.image || inputsValue.image.length === 0) {
        errors.image = "Image is required";
    }

    return errors;
};
