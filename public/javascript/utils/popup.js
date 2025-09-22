function hideModal(id) {
    const modalEl = document.getElementById(id);
    const modal = bootstrap.Modal.getInstance(modalEl);

    if (modal) {
        // إخفاء النموذج
        modal.hide();

        // تنظيف الـ backdrop بعد إخفاء النموذج
        const removeBackdrop = () => {
            const backdrops = document.getElementsByClassName("modal-backdrop");
            while (backdrops.length > 0) {
                backdrops[0].parentNode.removeChild(backdrops[0]);
            }

            // إزالة classes الجسم التي يضيفها Bootstrap
            document.body.classList.remove("modal-open");
            document.body.style.paddingRight = "";
            document.body.style.overflow = "";

            // إزالة معالج الحدث بعد التنظيف
            modalEl.removeEventListener("hidden.bs.modal", removeBackdrop);
        };

        // إضافة مستمع الحدث للتنظيف بعد اكتمال الإخفاء
        modalEl.addEventListener("hidden.bs.modal", removeBackdrop);
    }
}
const alertColor = {
    success: "alert-success",
    danger: "alert-danger",
    warning: "alert-warning",
};
function showAlert(id, message, color) {
    const alert = document.getElementById(id);

    const strongTag = alert.querySelector("strong");
    strongTag.textContent = message;

    alert.classList.add(color);
    alert.classList.add("show");
}

// Hide Alert
function hideAlert(id) {
    const alert = document.getElementById(id);
    alert.classList.remove("show");
}
