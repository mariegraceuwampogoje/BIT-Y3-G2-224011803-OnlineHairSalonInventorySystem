const productSearch = document.getElementById("productSearch");
const searchResults = document.getElementById("searchResults");
const productsTable = document.getElementById("productsTable");

if (productSearch && searchResults) {
    let searchTimer = null;
    let currentController = null;

    productSearch.addEventListener("input", function () {
        const searchWord = productSearch.value.trim();

        clearTimeout(searchTimer);

        if (currentController) {
            currentController.abort();
            currentController = null;
        }

        if (searchWord === "") {
            searchResults.replaceChildren();
            if (productsTable) {
                productsTable.style.display = "";
            }
            return;
        }

        if (productsTable) {
            productsTable.style.display = "none";
        }

        searchTimer = setTimeout(async function () {
            searchResults.textContent = "Searching...";
            currentController = new AbortController();

            try {
                const response = await fetch(
                    "api/search_products.php?q=" + encodeURIComponent(searchWord),
                    {
                        method: "GET",
                        headers: { "Accept": "application/json" },
                        signal: currentController.signal
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || "Unable to search products.");
                }

                searchResults.replaceChildren();

                if (!Array.isArray(data.products) || data.products.length === 0) {
                    searchResults.textContent = "No products found.";
                    return;
                }

                const heading = document.createElement("h3");
                heading.textContent = data.products.length + " product(s) found.";
                searchResults.appendChild(heading);

                const table = document.createElement("table");
                const thead = document.createElement("thead");
                const headerRow = document.createElement("tr");
                const headers = [
                    "Product", "Brand", "Category", "Stock", "Reorder", "Price"
                ];

                headers.forEach(function (text) {
                    const th = document.createElement("th");
                    th.textContent = text;
                    headerRow.appendChild(th);
                });

                thead.appendChild(headerRow);
                table.appendChild(thead);

                const tbody = document.createElement("tbody");

                data.products.forEach(function (product) {
                    const row = document.createElement("tr");
                    const values = [
                        product.name,
                        product.brand,
                        product.category_name || "",
                        product.stock,
                        product.reorder_level,
                        Number(product.price).toFixed(2)
                    ];

                    values.forEach(function (value) {
                        const cell = document.createElement("td");
                        cell.textContent = value;
                        row.appendChild(cell);
                    });

                    tbody.appendChild(row);
                });

                table.appendChild(tbody);
                searchResults.appendChild(table);
            } catch (error) {
                if (error.name !== "AbortError") {
                    console.error("Product search error:", error);
                    searchResults.textContent = "Something went wrong. Please try again.";
                }
            }
        }, 300);
    });
}

function field(form, name) {
    return form.elements[name];
}

function showValidationError(message) {
    window.alert(message);
}

document.querySelectorAll("form[data-confirm]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll("form[data-validate]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        const type = form.dataset.validate;

        if (type === "register") {
            const password = field(form, "password").value;
            const confirm = field(form, "confirm_password").value;

            if (password !== confirm) {
                event.preventDefault();
                showValidationError("Passwords do not match.");
            }
            return;
        }

        if (type === "product") {
            const stock = field(form, "stock");
            const reorder = field(form, "reorder_level");
            const price = field(form, "price");

            if (stock && !/^\d+$/.test(stock.value)) {
                event.preventDefault();
                showValidationError("Enter a valid stock quantity.");
                return;
            }

            if (!/^\d+$/.test(reorder.value)) {
                event.preventDefault();
                showValidationError("Enter a valid reorder level.");
                return;
            }

            if (!/^\d{1,8}(\.\d{1,2})?$/.test(price.value)) {
                event.preventDefault();
                showValidationError("Enter a valid price with at most two decimals.");
            }
            return;
        }

        if (type === "movement") {
            const quantity = field(form, "quantity");
            const movementType = field(form, "type").value;
            const supplier = field(form, "supplier_id");

            if (!/^[1-9]\d*$/.test(quantity.value)) {
                event.preventDefault();
                showValidationError("Quantity must be a whole number greater than zero.");
                return;
            }

            if (movementType === "in" && supplier.value === "") {
                event.preventDefault();
                showValidationError("Select a supplier for stock received.");
            }
        }
    });
});

const liveClock = document.getElementById("liveClock");

function updateLiveClock() {
    if (!liveClock) {
        return;
    }

    liveClock.textContent = new Intl.DateTimeFormat(undefined, {
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: false
    }).format(new Date());
}

if (liveClock) {
    updateLiveClock();
    window.setInterval(updateLiveClock, 1000);
}

const dashboardTabs = document.querySelectorAll("[data-dashboard-tab]");
const dashboardPanels = document.querySelectorAll("[data-dashboard-panel]");

dashboardTabs.forEach(function (tab) {
    tab.addEventListener("click", function () {
        const selected = tab.dataset.dashboardTab;

        dashboardTabs.forEach(function (item) {
            const active = item === tab;
            item.classList.toggle("active", active);
            item.setAttribute("aria-selected", active ? "true" : "false");
        });

        dashboardPanels.forEach(function (panel) {
            panel.hidden = panel.dataset.dashboardPanel !== selected;
        });
    });
});

const lowStockFilter = document.getElementById("lowStockFilter");
const lowStockRows = document.querySelectorAll("[data-low-stock-row]");
const lowStockCount = document.getElementById("lowStockCount");

if (lowStockFilter) {
    lowStockFilter.addEventListener("input", function () {
        const term = lowStockFilter.value.trim().toLowerCase();
        let shown = 0;

        lowStockRows.forEach(function (row) {
            const match = row.dataset.name.includes(term);
            row.style.display = match ? "" : "none";

            if (match) {
                shown += 1;
            }
        });

        if (lowStockCount) {
            lowStockCount.textContent = shown + (shown === 1 ? " item shown" : " items shown");
        }
    });
}

const dashboardToast = document.getElementById("dashboardToast");
let dashboardToastTimer = null;

function showDashboardToast(message) {
    if (!dashboardToast) {
        return;
    }

    dashboardToast.textContent = message;
    dashboardToast.classList.add("visible");

    window.clearTimeout(dashboardToastTimer);
    dashboardToastTimer = window.setTimeout(function () {
        dashboardToast.classList.remove("visible");
    }, 2400);
}

const dashboardRefresh = document.getElementById("dashboardRefresh");

if (dashboardRefresh) {
    dashboardRefresh.addEventListener("click", function () {
        updateLiveClock();
        showDashboardToast("Dashboard details are up to date.");
    });
}

const dashboardTips = [
    "Enter a stock movement after every delivery or sale to keep totals accurate.",
    "Check the Alerts tab daily so low-stock products never catch you off guard.",
    "Use the Activity tab to confirm recent stock changes before restocking.",
    "Keep supplier details current so restocking stays quick and simple."
];
const tipText = document.getElementById("tipText");
const nextTip = document.getElementById("nextTip");
let tipIndex = 0;

if (tipText) {
    if (nextTip) {
        nextTip.addEventListener("click", function () {
            tipIndex = (tipIndex + 1) % dashboardTips.length;
            tipText.textContent = dashboardTips[tipIndex];
        });
    }

    window.setInterval(function () {
        tipIndex = (tipIndex + 1) % dashboardTips.length;
        tipText.textContent = dashboardTips[tipIndex];
    }, 8000);
}

const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (!reducedMotion) {
    document.querySelectorAll("[data-count]").forEach(function (element) {
        const target = Number(element.dataset.count);

        if (!Number.isFinite(target)) {
            return;
        }

        const decimals = Number(element.dataset.decimals || 0);
        const formatter = new Intl.NumberFormat(undefined, {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        });
        const startTime = performance.now();
        const duration = 650;

        function animateCount(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            element.textContent = formatter.format(target * eased);

            if (progress < 1) {
                window.requestAnimationFrame(animateCount);
            }
        }

        window.requestAnimationFrame(animateCount);
    });
}
