const query = document.querySelectorAll(".form-control");
const labels = document.querySelectorAll(".form-control-label");
for (let i = 0; i < query.length; i++) {

    query[i].addEventListener('focus', () => {
        labels[i].classList.add("focus");
    });

    query[i].addEventListener('blur', () => {
        labels[i].classList.remove("focus");
    });

    if (i === 0) {
        query[i].focus();
    };
};