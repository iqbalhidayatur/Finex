document.addEventListener("DOMContentLoaded", () => {
    const options = document.querySelectorAll(".calculator-option");
    const panels = document.querySelectorAll(".calculator-panel");

    const addRowTargets = {
        production: "production-materials",
        resell: "resell-costs",
        custom: "custom-components",
    };

    const rowTemplates = {
        production: `
            <td>
                <input type="text" class="form-control material-name" placeholder="Material name">
            </td>
            <td>
                <input type="number" class="form-control material-quantity" placeholder="0" min="0" step="any">
            </td>
            <td>
                <select class="form-select material-unit">
                    <option>Kg</option>
                    <option>Gram</option>
                    <option>Liter</option>
                    <option>ML</option>
                    <option>Pcs</option>
                    <option>Pack</option>
                </select>
            </td>
            <td>
                <input
                    type="text"
                    inputmode="numeric"
                    class="form-control material-price"
                    placeholder="0"
                >
            </td>
            <td class="cost-value">Rp 0</td>
            <td>
                <button type="button" class="btn-delete">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `,

        resell: `
            <td><input class="form-control" placeholder="Cost description"></td>
            <td><input type="text" inputmode="numeric" class="form-control money-input" placeholder="0"></td>
            <td>
                <button type="button" class="btn-delete">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `,

        custom: `
            <td><input class="form-control" placeholder="Component name"></td>
            <td><input type="number" class="form-control" placeholder="0" min="0" step="any"></td>
            <td><input type="text" inputmode="numeric" class="form-control money-input" placeholder="0"></td>
            <td class="cost-value">Rp 0</td>
            <td>
                <button type="button" class="btn-delete">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `,
    };

    // PRODUCTION PRODUCT DATABASE

let products = [];
let selectedProductId = null;

const productSelect = document.getElementById("production-product");
const productNameInput = document.getElementById("production-product-name");
const productionQuantityInput = document.getElementById("production-quantity");
const saveProductButton = document.getElementById("save-production-product");
const saveProductLabel = document.getElementById("save-production-label");
const deleteProductButton = document.getElementById("delete-production-product");

function updateProductActionState() {
    const isExistingProduct = selectedProductId !== null;

    saveProductLabel.textContent = isExistingProduct
        ? "Update Product"
        : "Save Product";

    deleteProductButton.disabled = !isExistingProduct;
}

async function loadProducts() {
    try {
        const response = await fetch("/products", {
            headers: {
                Accept: "application/json",
            },
            credentials: "same-origin",
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Failed to load products");
        }

        products = result.data;

        productSelect.innerHTML =
            '<option value="">+ Buat Produk Baru</option>';

        products.forEach((product) => {
            const option = document.createElement("option");
            option.value = product.id;
            option.textContent = product.name;
            productSelect.appendChild(option);
        });

        productSelect.value = selectedProductId ?? "";

        updateProductActionState();

    } catch (error) {
        console.error("Failed to load products:", error);
    }
}

function resetProductionForm() {
    selectedProductId = null;

    productNameInput.value = "";
    productionQuantityInput.value = "";

    const tbody = document.getElementById("production-materials");
    const firstRow = tbody.querySelector("tr");

    if (firstRow) {
        const cleanRow = firstRow.cloneNode(true);

        cleanRow.querySelectorAll("input").forEach((input) => {
            input.value = "";
        });

        cleanRow.querySelectorAll("select").forEach((select) => {
            select.selectedIndex = 0;
        });

        cleanRow.querySelector(".cost-value").textContent = "Rp 0";

        tbody.replaceChildren(cleanRow);
    }

    const additionalInputs = getInputs(
        document.querySelectorAll("#production .calculator-card")[2]
    );

    additionalInputs.forEach((input) => {
        input.value = "";
    });

    productSelect.value = "";

    calculateProduction(document.getElementById("production"));
    updateProductActionState();
}

// LOAD SELECTED PRODUCT RECIPE
function loadProductRecipe(product) {
    document.getElementById("production-product-name").value =
        product.name;

    document.getElementById("production-quantity").value =
        Number(product.base_quantity || 0).toString();

    const tbody = document.getElementById("production-materials");
    tbody.innerHTML = "";

    product.materials.forEach((material) => {
        const row = document.createElement("tr");
        row.innerHTML = rowTemplates.production;

        row.querySelector(".material-name").value = material.material_name ?? "";
        const quantityInput = row.querySelector(".material-quantity");

        quantityInput.value = Number(material.quantity)
            .toString();
        row.querySelector(".material-unit").value = material.unit;
        const priceInput = row.querySelector(".material-price");

        priceInput.value = Math.round(
            Number(material.price_per_unit) || 0
        ).toString();

        formatPriceInput(priceInput);

                tbody.appendChild(row);
            });

    calculateProduction(document.getElementById("production"));
}

productSelect.addEventListener("change", (event) => {
    const productId = event.target.value;

    if (!productId) {
        resetProductionForm();
        return;
    }

    const product = products.find(
        (item) => item.id == productId
    );

    if (product) {
        selectedProductId = product.id;
        loadProductRecipe(product);
        updateProductActionState();
    }
});

async function saveProductionProduct() {
    if (saveProductButton.disabled) return;

    const name = productNameInput.value.trim();
    const quantity = Number(productionQuantityInput.value);

    if (!name || quantity <= 0) {
        alert("Please enter product name and production quantity.");
        return;
    }

    const materials = [
        ...document.querySelectorAll("#production-materials tr"),
    ].map((row) => ({
        material_name: row.querySelector(".material-name").value.trim(),
        quantity: Number(row.querySelector(".material-quantity").value),
        unit: row.querySelector(".material-unit").value,
        price_per_unit: getPriceNumber(
            row.querySelector(".material-price")
        ),
    }));

    if (materials.some((material) =>
        !material.material_name ||
        material.quantity <= 0 ||
        material.price_per_unit < 0
    )) {
        alert("Please complete all material data.");
        return;
    }

    const isUpdate = selectedProductId !== null;

    const url = isUpdate
        ? `/products/${selectedProductId}`
        : "/products";

    saveProductButton.disabled = true;

    try {
        const response = await fetch(url, {
            method: isUpdate ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
            credentials: "same-origin",
            body: JSON.stringify({
                name,
                base_quantity: quantity,
                base_unit: "Units",
                materials,
            }),
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Failed to save product."
            );
        }

        if (!isUpdate && result.data?.id) {
            selectedProductId = result.data.id;
        }

        await loadProducts();

        updateProductActionState();

        alert(isUpdate
            ? "Product updated successfully!"
            : "Product saved successfully!"
        );

    } catch (error) {
        console.error("Save Product Error:", error);
        alert(error.message || "Failed to save product.");

    } finally {
        saveProductButton.disabled = false;
    }
}

async function deleteProductionProduct() {
    if (!selectedProductId || deleteProductButton.disabled) {
        return;
    }

    const product = products.find(
        (item) => item.id == selectedProductId
    );

    const confirmed = confirm(
        `Are you sure you want to delete "${product?.name ?? "this product"}"?`
    );

    if (!confirmed) return;

    deleteProductButton.disabled = true;

    try {
        const response = await fetch(
            `/products/${selectedProductId}`,
            {
                method: "DELETE",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                credentials: "same-origin",
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Failed to delete product."
            );
        }

        resetProductionForm();

        await loadProducts();

        alert("Product deleted successfully!");

    } catch (error) {
        console.error("Delete Product Error:", error);
        alert(error.message || "Failed to delete product.");

    } finally {
        updateProductActionState();
    }
}

// RESELL PRODUCT DATABASE

    let resells = [];
    let selectedResellId = null;

    const resellSelect = document.getElementById("resell-product");
    const resellNameInput = document.getElementById("resell-product-name");
    const resellQuantityInput = document.getElementById("resell-quantity");
    const resellPriceInput = document.getElementById("resell-price");
    const resellMarginInput = document.getElementById("resell-margin");
    const deleteResellButton = document.getElementById("delete-resell-product");

    function updateResellActionState() {
        const isExisting = selectedResellId !== null;
        const activePanel = getActivePanel();

        if (activePanel?.id === "resell") {
            saveProductLabel.textContent = isExisting
                ? "Update Resell"
                : "Save Resell";
        }

        if (deleteResellButton) {
            deleteResellButton.disabled = !isExisting;
        }
    }

    async function loadResells() {
        if (!resellSelect) return;

        try {
            const response = await fetch("/resells", {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to load resell products");
            }

            resells = result.data;

            resellSelect.innerHTML =
                '<option value="">+ Buat Produk Resell Baru</option>';

            resells.forEach((item) => {
                const option = document.createElement("option");
                option.value = item.id;
                option.textContent = item.name;
                resellSelect.appendChild(option);
            });

            resellSelect.value = selectedResellId ?? "";
            updateResellActionState();
        } catch (error) {
            console.error("Failed to load resells:", error);
        }
    }

    function resetResellForm() {
        selectedResellId = null;

        if (resellNameInput) resellNameInput.value = "";
        if (resellQuantityInput) resellQuantityInput.value = "";
        if (resellPriceInput) resellPriceInput.value = "";
        if (resellMarginInput) resellMarginInput.value = "";

        const tbody = document.getElementById("resell-costs");
        if (tbody) {
            const row = document.createElement("tr");
            row.innerHTML = rowTemplates.resell;
            tbody.replaceChildren(row);
        }

        if (resellSelect) resellSelect.value = "";

        calculateResell(document.getElementById("resell"));
        updateResellActionState();
    }

    function loadResellData(item) {
        if (resellNameInput) resellNameInput.value = item.name ?? "";
        if (resellQuantityInput) resellQuantityInput.value = Number(item.quantity || 0).toString();
        if (resellPriceInput) {
            resellPriceInput.value = Math.round(Number(item.purchase_price) || 0).toString();
            formatPriceInput(resellPriceInput);
        }
        if (resellMarginInput) resellMarginInput.value = Number(item.margin_percent || 0).toString();

        const tbody = document.getElementById("resell-costs");
        if (tbody) {
            tbody.innerHTML = "";
            const costs = Array.isArray(item.costs) && item.costs.length > 0
                ? item.costs
                : [{ description: "", amount: 0 }];

            costs.forEach((cost) => {
                const row = document.createElement("tr");
                row.innerHTML = rowTemplates.resell;

                const inputs = getInputs(row);
                inputs[0].value = cost.description ?? "";
                inputs[1].value = cost.amount
                    ? Math.round(Number(cost.amount)).toString()
                    : "";
                formatPriceInput(inputs[1]);

                tbody.appendChild(row);
            });
        }

        calculateResell(document.getElementById("resell"));
    }

    resellSelect?.addEventListener("change", (event) => {
        const resellId = event.target.value;

        if (!resellId) {
            resetResellForm();
            return;
        }

        const item = resells.find((r) => r.id == resellId);
        if (item) {
            selectedResellId = item.id;
            loadResellData(item);
            updateResellActionState();
        }
    });

    async function saveResellProduct() {
        if (saveProductButton.disabled) return;

        const name = resellNameInput?.value.trim() ?? "";
        const quantity = Number(resellQuantityInput?.value ?? 0);
        const purchase_price = getPriceNumber(resellPriceInput);
        const margin_percent = Number(resellMarginInput?.value ?? 0);

        if (!name || quantity <= 0) {
            alert("Please enter product name and purchase quantity.");
            return;
        }

        if (margin_percent < 0 || margin_percent >= 100) {
            alert("Profit margin must be between 0 and 99.99%.");
            return;
        }

        const costs = [
            ...document.querySelectorAll("#resell-costs tr"),
        ]
            .map((row) => {
                const inputs = getInputs(row);
                return {
                    description: inputs[0].value.trim(),
                    amount: getPriceNumber(inputs[1]),
                };
            })
            .filter((cost) => cost.description !== "" || cost.amount > 0);

        if (costs.some((c) => !c.description || c.amount < 0)) {
            alert("Please complete all additional cost descriptions.");
            return;
        }

        const isUpdate = selectedResellId !== null;
        const url = isUpdate ? `/resells/${selectedResellId}` : "/resells";

        saveProductButton.disabled = true;

        try {
            const response = await fetch(url, {
                method: isUpdate ? "PUT" : "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                credentials: "same-origin",
                body: JSON.stringify({
                    name,
                    quantity,
                    purchase_price,
                    margin_percent,
                    costs,
                }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to save resell product.");
            }

            if (!isUpdate && result.data?.id) {
                selectedResellId = result.data.id;
            }

            await loadResells();
            updateResellActionState();

            alert(isUpdate
                ? "Resell product updated successfully!"
                : "Resell product saved successfully!"
            );
        } catch (error) {
            console.error("Save Resell Error:", error);
            alert(error.message || "Failed to save resell product.");
        } finally {
            saveProductButton.disabled = false;
        }
    }

    async function deleteResellProduct() {
        if (!selectedResellId || deleteResellButton?.disabled) return;

        const item = resells.find((r) => r.id == selectedResellId);
        const confirmed = confirm(
            `Are you sure you want to delete "${item?.name ?? "this resell product"}"?`
        );

        if (!confirmed) return;

        deleteResellButton.disabled = true;

        try {
            const response = await fetch(`/resells/${selectedResellId}`, {
                method: "DELETE",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                credentials: "same-origin",
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to delete resell product.");
            }

            resetResellForm();
            await loadResells();

            alert("Resell product deleted successfully!");
        } catch (error) {
            console.error("Delete Resell Error:", error);
            alert(error.message || "Failed to delete resell product.");
        } finally {
            updateResellActionState();
        }
    }

    // CUSTOM CALCULATION DATABASE

    let customs = [];
    let selectedCustomId = null;

    const customSelect = document.getElementById("custom-product");
    const customNameInput = document.getElementById("custom-name");
    const customQuantityInput = document.getElementById("custom-quantity");
    const customDescriptionInput = document.getElementById("custom-description");
    const deleteCustomButton = document.getElementById("delete-custom-product");

    function updateCustomActionState() {
        const isExisting = selectedCustomId !== null;
        const activePanel = getActivePanel();

        if (activePanel?.id === "custom") {
            saveProductLabel.textContent = isExisting
                ? "Update Custom"
                : "Save Custom";
        }

        if (deleteCustomButton) {
            deleteCustomButton.disabled = !isExisting;
        }
    }

    async function loadCustoms() {
        if (!customSelect) return;

        try {
            const response = await fetch("/custom-calculations", {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to load custom calculations");
            }

            customs = result.data;

            customSelect.innerHTML =
                '<option value="">+ Buat Kalkulasi Custom Baru</option>';

            customs.forEach((item) => {
                const option = document.createElement("option");
                option.value = item.id;
                option.textContent = item.name;
                customSelect.appendChild(option);
            });

            customSelect.value = selectedCustomId ?? "";
            updateCustomActionState();
        } catch (error) {
            console.error("Failed to load customs:", error);
        }
    }

    function resetCustomForm() {
        selectedCustomId = null;

        if (customNameInput) customNameInput.value = "";
        if (customQuantityInput) customQuantityInput.value = "";
        if (customDescriptionInput) customDescriptionInput.value = "";

        const tbody = document.getElementById("custom-components");
        if (tbody) {
            const row = document.createElement("tr");
            row.innerHTML = rowTemplates.custom;
            tbody.replaceChildren(row);
        }

        if (customSelect) customSelect.value = "";

        calculateCustom(document.getElementById("custom"));
        updateCustomActionState();
    }

    function loadCustomData(item) {
        if (customNameInput) customNameInput.value = item.name ?? "";
        if (customQuantityInput) customQuantityInput.value = Number(item.quantity || 0).toString();
        if (customDescriptionInput) customDescriptionInput.value = item.description ?? "";

        const tbody = document.getElementById("custom-components");
        if (tbody) {
            tbody.innerHTML = "";
            const components = Array.isArray(item.components) && item.components.length > 0
                ? item.components
                : [{ name: "", quantity: 0, price_per_unit: 0 }];

            components.forEach((comp) => {
                const row = document.createElement("tr");
                row.innerHTML = rowTemplates.custom;

                const inputs = getInputs(row);
                inputs[0].value = comp.name ?? "";
                inputs[1].value = comp.quantity ? Number(comp.quantity).toString() : "";
                inputs[2].value = comp.price_per_unit
                    ? Math.round(Number(comp.price_per_unit)).toString()
                    : "";
                formatPriceInput(inputs[2]);

                tbody.appendChild(row);
            });
        }

        calculateCustom(document.getElementById("custom"));
    }

    customSelect?.addEventListener("change", (event) => {
        const customId = event.target.value;

        if (!customId) {
            resetCustomForm();
            return;
        }

        const item = customs.find((c) => c.id == customId);
        if (item) {
            selectedCustomId = item.id;
            loadCustomData(item);
            updateCustomActionState();
        }
    });

    async function saveCustomCalculation() {
        if (saveProductButton.disabled) return;

        const name = customNameInput?.value.trim() ?? "";
        const quantity = Number(customQuantityInput?.value ?? 0);
        const description = customDescriptionInput?.value.trim() ?? "";

        if (!name || quantity <= 0) {
            alert("Please enter calculation name and quantity.");
            return;
        }

        const components = [
            ...document.querySelectorAll("#custom-components tr"),
        ]
            .map((row) => {
                const inputs = getInputs(row);
                return {
                    name: inputs[0].value.trim(),
                    quantity: Number(inputs[1].value),
                    price_per_unit: getPriceNumber(inputs[2]),
                };
            })
            .filter((comp) => comp.name !== "" || comp.quantity > 0 || comp.price_per_unit > 0);

        if (components.some((c) => !c.name || c.quantity <= 0 || c.price_per_unit < 0)) {
            alert("Please complete all component data.");
            return;
        }

        const isUpdate = selectedCustomId !== null;
        const url = isUpdate ? `/custom-calculations/${selectedCustomId}` : "/custom-calculations";

        saveProductButton.disabled = true;

        try {
            const response = await fetch(url, {
                method: isUpdate ? "PUT" : "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                credentials: "same-origin",
                body: JSON.stringify({
                    name,
                    quantity,
                    description: description || null,
                    components,
                }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to save custom calculation.");
            }

            if (!isUpdate && result.data?.id) {
                selectedCustomId = result.data.id;
            }

            await loadCustoms();
            updateCustomActionState();

            alert(isUpdate
                ? "Custom calculation updated successfully!"
                : "Custom calculation saved successfully!"
            );
        } catch (error) {
            console.error("Save Custom Error:", error);
            alert(error.message || "Failed to save custom calculation.");
        } finally {
            saveProductButton.disabled = false;
        }
    }

    async function deleteCustomCalculation() {
        if (!selectedCustomId || deleteCustomButton?.disabled) return;

        const item = customs.find((c) => c.id == selectedCustomId);
        const confirmed = confirm(
            `Are you sure you want to delete "${item?.name ?? "this custom calculation"}"?`
        );

        if (!confirmed) return;

        deleteCustomButton.disabled = true;

        try {
            const response = await fetch(`/custom-calculations/${selectedCustomId}`, {
                method: "DELETE",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                credentials: "same-origin",
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to delete custom calculation.");
            }

            resetCustomForm();
            await loadCustoms();

            alert("Custom calculation deleted successfully!");
        } catch (error) {
            console.error("Delete Custom Error:", error);
            alert(error.message || "Failed to delete custom calculation.");
        } finally {
            updateCustomActionState();
        }
    }

    // OTHER EXPENSE DATABASE

    let otherExpenses = [];
    let selectedOtherId = null;

    const otherSelect = document.getElementById("other-expense");
    const otherNameInput = document.getElementById("other-name");
    const otherCategoryInput = document.getElementById("other-category");
    const otherAmountInput = document.getElementById("other-amount");
    const otherFrequencyInput = document.getElementById("other-frequency");
    const otherDescriptionInput = document.getElementById("other-description");
    const deleteOtherButton = document.getElementById("delete-other-expense");

    function updateOtherActionState() {
        const isExisting = selectedOtherId !== null;
        const activePanel = getActivePanel();

        if (activePanel?.id === "other") {
            saveProductLabel.textContent = isExisting
                ? "Update Expense"
                : "Save Expense";
        }

        if (deleteOtherButton) {
            deleteOtherButton.disabled = !isExisting;
        }
    }

    async function loadOtherExpenses() {
        if (!otherSelect) return;

        try {
            const response = await fetch("/other-expenses", {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to load other expenses");
            }

            otherExpenses = result.data;

            otherSelect.innerHTML =
                '<option value="">+ Buat Pengeluaran Baru</option>';

            otherExpenses.forEach((item) => {
                const option = document.createElement("option");
                option.value = item.id;
                option.textContent = item.name;
                otherSelect.appendChild(option);
            });

            otherSelect.value = selectedOtherId ?? "";
            updateOtherActionState();
        } catch (error) {
            console.error("Failed to load other expenses:", error);
        }
    }

    function resetOtherForm() {
        selectedOtherId = null;

        if (otherNameInput) otherNameInput.value = "";
        if (otherCategoryInput) otherCategoryInput.value = "";
        if (otherAmountInput) otherAmountInput.value = "";
        if (otherFrequencyInput) otherFrequencyInput.value = "One-time";
        if (otherDescriptionInput) otherDescriptionInput.value = "";
        if (otherSelect) otherSelect.value = "";

        calculateOther(document.getElementById("other"));
        updateOtherActionState();
    }

    function loadOtherData(item) {
        if (otherNameInput) otherNameInput.value = item.name ?? "";
        if (otherCategoryInput) otherCategoryInput.value = item.category ?? "";
        if (otherAmountInput) {
            otherAmountInput.value = Math.round(Number(item.amount) || 0).toString();
            formatPriceInput(otherAmountInput);
        }
        if (otherFrequencyInput) otherFrequencyInput.value = item.frequency ?? "One-time";
        if (otherDescriptionInput) otherDescriptionInput.value = item.description ?? "";

        calculateOther(document.getElementById("other"));
    }

    otherSelect?.addEventListener("change", (event) => {
        const otherId = event.target.value;

        if (!otherId) {
            resetOtherForm();
            return;
        }

        const item = otherExpenses.find((o) => o.id == otherId);
        if (item) {
            selectedOtherId = item.id;
            loadOtherData(item);
            updateOtherActionState();
        }
    });

    async function saveOtherExpense() {
        if (saveProductButton.disabled) return;

        const name = otherNameInput?.value.trim() ?? "";
        const category = otherCategoryInput?.value ?? "";
        const amount = getPriceNumber(otherAmountInput);
        const frequency = otherFrequencyInput?.value ?? "One-time";
        const description = otherDescriptionInput?.value.trim() ?? "";

        if (!name || amount <= 0) {
            alert("Please enter expense name and a valid amount.");
            return;
        }

        const isUpdate = selectedOtherId !== null;
        const url = isUpdate ? `/other-expenses/${selectedOtherId}` : "/other-expenses";

        saveProductButton.disabled = true;

        try {
            const response = await fetch(url, {
                method: isUpdate ? "PUT" : "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                credentials: "same-origin",
                body: JSON.stringify({
                    name,
                    category: category || null,
                    amount,
                    frequency,
                    description: description || null,
                }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to save expense.");
            }

            if (!isUpdate && result.data?.id) {
                selectedOtherId = result.data.id;
            }

            await loadOtherExpenses();
            updateOtherActionState();

            alert(isUpdate
                ? "Expense updated successfully!"
                : "Expense saved successfully!"
            );
        } catch (error) {
            console.error("Save Other Error:", error);
            alert(error.message || "Failed to save expense.");
        } finally {
            saveProductButton.disabled = false;
        }
    }

    async function deleteOtherExpense() {
        if (!selectedOtherId || deleteOtherButton?.disabled) return;

        const item = otherExpenses.find((o) => o.id == selectedOtherId);
        const confirmed = confirm(
            `Are you sure you want to delete "${item?.name ?? "this expense"}"?`
        );

        if (!confirmed) return;

        deleteOtherButton.disabled = true;

        try {
            const response = await fetch(`/other-expenses/${selectedOtherId}`, {
                method: "DELETE",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                credentials: "same-origin",
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Failed to delete expense.");
            }

            resetOtherForm();
            await loadOtherExpenses();

            alert("Expense deleted successfully!");
        } catch (error) {
            console.error("Delete Other Error:", error);
            alert(error.message || "Failed to delete expense.");
        } finally {
            updateOtherActionState();
        }
    }

    function getNumber(input) {
        const value = Number.parseFloat(input?.value ?? "");

        return Number.isFinite(value) && value > 0 ? value : 0;
    }

    function formatPriceInput(input) {
    const digits = input.value.replace(/\D/g, "");

    if (!digits) {
        input.value = "";
        return;
    }

    input.value = Number(digits).toLocaleString("id-ID");
}

function getPriceNumber(input) {
    const value = String(input?.value ?? "").replace(/\./g, "");
    return Number(value) || 0;
}

document.addEventListener("input", (event) => {
    if (event.target.matches(".material-price, .money-input")) {
        formatPriceInput(event.target);
    }
});

    function formatRupiah(value) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0,
        }).format(Number.isFinite(value) ? value : 0);
    }

    function getInputs(element) {
        return [...element.querySelectorAll("input")];
    }

    function getSummaryValues(panel) {
        return [
            ...panel.querySelectorAll(
                ".cost-summary .summary-row strong"
            ),
        ];
    }

    function setSummary(panel, values) {
        getSummaryValues(panel).forEach((element, index) => {
            element.textContent = formatRupiah(
                values[index] ?? 0
            );
        });
    }

function calculateMaterialCost(row) {
    const quantity = getNumber(
        row.querySelector(".material-quantity")
    );

    const price = getPriceNumber(
        row.querySelector(".material-price")
    );

    return quantity * price;
}
    
    function calculateProduction(panel) {
        const cards = panel.querySelectorAll(".calculator-card");

        // Production Quantity
        const productInputs = getInputs(cards[0]);
        const productionQuantity = getNumber(productInputs[1]);

        // Raw Material Cost
        const materialRows = [
            ...panel.querySelectorAll("#production-materials tr"),
        ];

        const materialTotal = materialRows.reduce((sum, row) => {
            const total = calculateMaterialCost(row);

            row.querySelector(".cost-value").textContent =
                formatRupiah(total);

            return sum + total;
        }, 0);

        // Additional Costs
        const additionalInputs = getInputs(cards[2]);

        const laborCost = getPriceNumber(additionalInputs[0]);
        const overheadCost = getPriceNumber(additionalInputs[1]);

        const additionalTotal = laborCost + overheadCost;

        // Production Summary
        const totalCost = materialTotal + additionalTotal;

        const costPerUnit = productionQuantity > 0
            ? totalCost / productionQuantity
            : 0;

        setSummary(panel, [
            materialTotal,
            additionalTotal,
            totalCost,
            costPerUnit,
        ]);
    }

    function calculateResell(panel) {
        const cards = panel.querySelectorAll(".calculator-card");
        const productInputs = getInputs(cards[0]);

        const quantity = getNumber(productInputs[1]);
        const purchasePrice = getPriceNumber(productInputs[2]);
        const margin = getNumber(productInputs[3]);

        const purchaseTotal = quantity * purchasePrice;

        const additionalRows = [
            ...panel.querySelectorAll("#resell-costs tr"),
        ];

        const additionalTotal = additionalRows.reduce((sum, row) => {
            const inputs = getInputs(row);

            return sum + getPriceNumber(inputs[1]);
        }, 0);

        const capital = purchaseTotal + additionalTotal;

        const costPerUnit = quantity > 0
            ? capital / quantity
            : 0;

        const sellingPrice = quantity > 0 && margin < 100
            ? costPerUnit / (1 - margin / 100)
            : 0;

        const estimatedProfit =
            sellingPrice * quantity - capital;

        setSummary(panel, [
            purchaseTotal,
            additionalTotal,
            capital,
            costPerUnit,
            sellingPrice,
            estimatedProfit,
        ]);
    }

    function calculateCustom(panel) {
        const cards = panel.querySelectorAll(".calculator-card");
        const infoInputs = getInputs(cards[0]);

        const quantity = getNumber(infoInputs[1]);

        const componentRows = [
            ...panel.querySelectorAll("#custom-components tr"),
        ];

        const totalCost = componentRows.reduce((sum, row) => {
            const inputs = getInputs(row);

            const componentQuantity = getNumber(inputs[1]);
            const price = getPriceNumber(inputs[2]);
            const total = componentQuantity * price;

            row.querySelector(".cost-value").textContent =
                formatRupiah(total);

            return sum + total;
        }, 0);

        const costPerUnit = quantity > 0
            ? totalCost / quantity
            : 0;

        setSummary(panel, [
            totalCost,
            costPerUnit,
        ]);
    }

    function calculateOther(panel) {
        const expenseAmount = getPriceNumber(
            panel.querySelector("#other-amount")
        );

        setSummary(panel, [
            expenseAmount,
            expenseAmount,
        ]);
    }

    function getActivePanel() {
        return document.querySelector(
            ".calculator-panel:not(.d-none)"
        );
    }

    options.forEach((option) => {
        option.addEventListener("click", () => {
            options.forEach((item) => {
                item.classList.remove("active");
            });

            panels.forEach((panel) => {
                panel.classList.add("d-none");
            });

            option.classList.add("active");

            const selectedPanel = document.getElementById(
                option.dataset.calculator
            );

            if (selectedPanel) {
                selectedPanel.classList.remove("d-none");

                if (selectedPanel.id === "production") {
                    saveProductButton.classList.remove("d-none");
                    updateProductActionState();
                } else if (selectedPanel.id === "resell") {
                    saveProductButton.classList.remove("d-none");
                    updateResellActionState();
                } else if (selectedPanel.id === "custom") {
                    saveProductButton.classList.remove("d-none");
                    updateCustomActionState();
                } else if (selectedPanel.id === "other") {
                    saveProductButton.classList.remove("d-none");
                    updateOtherActionState();
                } else {
                    saveProductButton.classList.add("d-none");
                }
            }
        });
    });

    document.addEventListener("click", (event) => {
        const addButton = event.target.closest("[data-add-row]");

        if (addButton) {
            const type = addButton.dataset.addRow;
            const targetId = addRowTargets[type];
            const tbody = document.getElementById(targetId);

            if (tbody && rowTemplates[type]) {
                const row = document.createElement("tr");

                row.innerHTML = rowTemplates[type];

                tbody.appendChild(row);
            }
        }

        const deleteButton = event.target.closest(".btn-delete");

        if (deleteButton) {
            // Jangan hapus baris jika yang diklik adalah tombol delete produk di dropdown
            if (
                deleteButton.id === "delete-production-product" ||
                deleteButton.id === "delete-resell-product" ||
                deleteButton.id === "delete-custom-product" ||
                deleteButton.id === "delete-other-expense"
            ) {
                return;
            }

            const row = deleteButton.closest("tr");
            const tbody = row?.parentElement;

            if (!row || !tbody) return;

            if (tbody.rows.length > 1) {
                row.remove();
            } else {
                row.querySelectorAll("input").forEach((input) => {
                    input.value = "";
                });

                const costValue = row.querySelector(".cost-value");
                if (costValue) {
                    costValue.textContent = "Rp 0";
                }
            }

            if (tbody.id === "production-materials") {
                calculateProduction(document.getElementById("production"));
            }

            if (tbody.id === "resell-costs") {
                calculateResell(document.getElementById("resell"));
            }

            if (tbody.id === "custom-components") {
                calculateCustom(document.getElementById("custom"));
            }
        }
    });

    // SAVE PRODUCTION PRODUCT
    document.getElementById("save-production-product")
        ?.addEventListener("click", async () => {
            const panel = getActivePanel();
            if (!panel) return;

            if (panel.id === "production") {
                await saveProductionProduct();
            } else if (panel.id === "resell") {
                await saveResellProduct();
            } else if (panel.id === "custom") {
                await saveCustomCalculation();
            } else if (panel.id === "other") {
                await saveOtherExpense();
            }
        });

    document.querySelector(".btn-reset")?.addEventListener("click", () => {
        const panel = getActivePanel();

        if (!panel) return;

        if (panel.id === "production") {
            resetProductionForm();
            return;
        }

        if (panel.id === "resell") {
            resetResellForm();
            return;
        }

        if (panel.id === "custom") {
            resetCustomForm();
            return;
        }

        panel.querySelectorAll("input, textarea").forEach((field) => {
            field.value = "";
        });

        panel.querySelectorAll("select").forEach((field) => {
            field.selectedIndex = 0;
        });

        const targetId = addRowTargets[panel.id];

        if (targetId) {
            const tbody = document.getElementById(targetId);
            const firstRow = tbody?.querySelector("tr");

            if (tbody && firstRow) {
                const cleanRow = firstRow.cloneNode(true);

                cleanRow.querySelectorAll("input").forEach((input) => {
                    input.value = "";
                });

                cleanRow.querySelectorAll("select").forEach((select) => {
                    select.selectedIndex = 0;
                });

                const costValue = cleanRow.querySelector(".cost-value");

                if (costValue) {
                    costValue.textContent = "Rp 0";
                }

                tbody.replaceChildren(cleanRow);
            }
        }

        getSummaryValues(panel).forEach((element) => {
            element.textContent = "Rp 0";
        });
    });

    // LIVE CALCULATION RAW MATERIALS

    //proudction
    function updateMaterialRow(row) {
        const total = calculateMaterialCost(row);

        row.querySelector(".cost-value").textContent =
            formatRupiah(total);

        calculateProduction(
            document.getElementById("production")
        );
    }

    //production
    document.addEventListener("input", (event) => {
        if (event.target.closest("#production")) {
            const row = event.target.closest("#production-materials tr");
            if (row) {
                const total = calculateMaterialCost(row);
                row.querySelector(".cost-value").textContent = formatRupiah(total);
            }
            calculateProduction(document.getElementById("production"));
        }
    });

    document.addEventListener("change", (event) => {
        const row = event.target.closest("#production-materials tr");

        if (row && event.target.classList.contains("material-unit")) {
            updateMaterialRow(row);
        }
    });

    deleteProductButton.addEventListener("click", async () => {
        await deleteProductionProduct();
    });

    //resell
    document.addEventListener("input", (event) => {
        if (event.target.closest("#resell")) {
            calculateResell(document.getElementById("resell"));
        }
    });
    loadProducts();

    deleteResellButton?.addEventListener("click", async () => {
        await deleteResellProduct();
    });

    loadResells();

    //custom
    document.addEventListener("input", (event) => {
        if (event.target.closest("#custom")) {
            calculateCustom(document.getElementById("custom"));
        }
    });

    deleteCustomButton?.addEventListener("click", async () => {
        await deleteCustomCalculation();
    });

    loadCustoms();
    //other
    document.addEventListener("input", (event) => {
        if (event.target.closest("#other")) {
            calculateOther(document.getElementById("other"));
        }
    });

    deleteOtherButton?.addEventListener("click", async () => {
        await deleteOtherExpense();
    });

    loadOtherExpenses();
});