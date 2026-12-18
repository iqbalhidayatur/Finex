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
            <td><input class="form-control" placeholder="Material name"></td>
            <td><input type="number" class="form-control" placeholder="0" min="0" step="any"></td>
            <td>
                <select class="form-select">
                    <option>Kg</option>
                    <option>Gram</option>
                    <option>Liter</option>
                    <option>ML</option>
                    <option>Pcs</option>
                    <option>Pack</option>
                </select>
            </td>
            <td><input type="number" class="form-control" placeholder="0" min="0" step="any"></td>
            <td class="cost-value">Rp 0</td>
            <td>
                <button type="button" class="btn-delete">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `,

        resell: `
            <td><input class="form-control" placeholder="Cost description"></td>
            <td><input type="number" class="form-control" placeholder="0" min="0" step="any"></td>
            <td>
                <button type="button" class="btn-delete">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `,

        custom: `
            <td><input class="form-control" placeholder="Component name"></td>
            <td><input type="number" class="form-control" placeholder="0" min="0" step="any"></td>
            <td><input type="number" class="form-control" placeholder="0" min="0" step="any"></td>
            <td class="cost-value">Rp 0</td>
            <td>
                <button type="button" class="btn-delete">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `,
    };

    function getNumber(input) {
        const value = Number.parseFloat(input?.value ?? "");

        return Number.isFinite(value) && value > 0
            ? value
            : 0;
    }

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
            const inputs = getInputs(row);

            const quantity = getNumber(inputs[1]);
            const price = getNumber(inputs[2]);

            const total = quantity * price;

            row.querySelector(".cost-value").textContent =
                formatRupiah(total);

            return sum + total;
        }, 0);

        // Additional Costs
        const additionalInputs = getInputs(cards[2]);

        const laborCost = getNumber(additionalInputs[0]);
        const overheadCost = getNumber(additionalInputs[1]);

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
        const purchasePrice = getNumber(productInputs[2]);
        const margin = getNumber(productInputs[3]);

        const purchaseTotal = quantity * purchasePrice;

        const additionalRows = [
            ...panel.querySelectorAll("#resell-costs tr"),
        ];

        const additionalTotal = additionalRows.reduce((sum, row) => {
            const inputs = getInputs(row);

            return sum + getNumber(inputs[1]);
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

            const componentQuantity = getNumber(inputs[0]);
            const price = getNumber(inputs[1]);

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
        const card = panel.querySelector(".calculator-card");
        const inputs = getInputs(card);

        const expenseAmount = getNumber(inputs[1]);

        setSummary(panel, [
            expenseAmount,
            expenseAmount,
        ]);
    }

    const calculators = {
        production: calculateProduction,
        resell: calculateResell,
        custom: calculateCustom,
        other: calculateOther,
    };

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
        }
    });

    document.querySelector(".btn-save")?.addEventListener("click", () => {
        const panel = getActivePanel();

        if (!panel) return;

        const calculator = calculators[panel.id];

        if (calculator) {
            calculator(panel);
        }
    });

    document.querySelector(".btn-reset")?.addEventListener("click", () => {
        const panel = getActivePanel();

        if (!panel) return;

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
});


// LIVE CALCULATION RAW MATERIALS

document.addEventListener("input", (event) => {
    const row = event.target.closest(
        "#production-materials tr"
    );

    if (!row) return;

    const inputs = getInputs(row);

    const quantity = getNumber(inputs[1]);
    const price = getNumber(inputs[2]);

    const total = quantity * price;

    row.querySelector(".cost-value").textContent =
        formatRupiah(total);
});
