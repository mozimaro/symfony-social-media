const logout = async (event) => {
    try {
        event.preventDefault();
        await logoutService();
        localStorage.clear();
        showAlert("commonAlert", `user logout success`, alertColor.success);
        setTimeout(() => {
            hideAlert("commonAlert");
        }, 2000);

        window.location.href = "/login";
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
    .getElementById("logout-submit-button")
    .addEventListener("click", logout);
