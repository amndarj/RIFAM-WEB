const search = document.getElementById("search"),
      filters = document.querySelectorAll(".filter"),
      products = document.querySelectorAll(".product"),
      empty = document.getElementById("empty");

let category = "all";

function filterProducts() {
    const q = (search?.value || "").toLowerCase().trim();
    let count = 0;

    products.forEach(p => {
        const okCat = category === "all" || p.dataset.category === category;
        const okName = p.dataset.name.includes(q);

        p.style.display = okCat && okName ? "block" : "none";
        if (okCat && okName) count++;
    });

    if (empty) empty.style.display = count ? "none" : "block";
}

filters.forEach(btn => {
    btn.addEventListener("click", () => {
        filters.forEach(x => x.classList.remove("active"));
        btn.classList.add("active");
        category = btn.dataset.cat;
        filterProducts();
    });
});

search?.addEventListener("input", filterProducts);