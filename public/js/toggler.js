    document.addEventListener("DOMContentLoaded", () => {
    const toggler = document.querySelector("#toggler");
    const menu = document.querySelector(".menu");

    toggler.addEventListener("click", () => {
        if (toggler.textContent === "dehaze") {
        toggler.textContent = "close";
        menu.style.display = "block";
        } else {
        toggler.textContent = "dehaze";
        menu.style.display = "none";
        }
    });
    });
