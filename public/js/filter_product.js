document.addEventListener("DOMContentLoaded", function () {
    // --- FILTRE PRODUITS ---
    const buttons = document.querySelectorAll(".filter-btn");
    const products = document.querySelectorAll(".product-card");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            const category = btn.dataset.category.toLowerCase();

            products.forEach(product => {
                const productCategory = product.dataset.category.toLowerCase();

                if (category === "all" || productCategory === category) {
                    product.classList.remove("hidden");
                    product.classList.add("showing");
                    setTimeout(() => product.classList.add("showing-active"), 10);

                    product.addEventListener("transitionend", () => {
                        product.classList.remove("showing", "showing-active");
                    }, { once: true });

                } else {
                    product.classList.add("hiding");

                    product.addEventListener("transitionend", () => {
                        product.classList.remove("hiding");
                        product.classList.add("hidden");
                    }, { once: true });
                }
            });
        });
    });

    // --- BOUTON AFFICHER PLUS CATÉGORIES ---
    const showMoreBtn = document.getElementById('show-more-categories');
    if (showMoreBtn) {
        const hiddenCategories = document.querySelectorAll('.filter-menu .filter-btn[style*="display: none"]');

        showMoreBtn.addEventListener('click', function () {
            hiddenCategories.forEach(btn => btn.style.display = 'inline-block');
            showMoreBtn.style.display = 'none'; // cache le bouton après clic
        });
    }
});
