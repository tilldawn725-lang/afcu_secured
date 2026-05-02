const copyTextArray = document.querySelectorAll(".copy-text");
copyTextArray.forEach(element => {
    element.addEventListener('click', (e) => {
        let text = e.target.innerHTML;
        navigator.clipboard.writeText(text);
        openToast("success-bg", "Copied Text", text);
    });
});

function copyText(x){
    navigator.clipboard.writeText(x);
    openToast("success-bg", "Copied Text", x);
}

const toast = document.querySelector("#toast");
const toastTitle = document.querySelector("#toast-title");
const toastMessage = document.querySelector("#toast-message");
const toastStatus = document.querySelector("#toast-status");
const toastCloseButton = document.querySelector("#toast-close");

toastCloseButton.addEventListener('click', () => {
    toast.style.display = 'none';
});

let toastTimeout;

function openToast(statusClass, title, message, displayTime = 3000) {
    clearTimeout(toastTimeout);

    toastStatus.classList.remove("error-bg", "success-bg", "info-bg");
    toastStatus.classList.add(statusClass);
    toastTitle.textContent = title;
    toastMessage.textContent = message;

    toast.style.display = 'block';

    toastTimeout = setTimeout(() => {
        toast.style.display = 'none';
    }, displayTime);
}


const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
