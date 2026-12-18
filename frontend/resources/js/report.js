document.addEventListener("DOMContentLoaded", () => {
    // Edit Transaction
    const modal = document.getElementById("editTransactionModal");
    const form = document.getElementById("editTransactionForm");

    if (modal && form) {
        modal.addEventListener("show.bs.modal", (event) => {
            const button = event.relatedTarget;
            const id = button.dataset.id;

            form.action = `/report/${id}`;

            document.getElementById("edit_date").value = button.dataset.date;

            document.getElementById("edit_description").value =
                button.dataset.description;

            document.getElementById("edit_category").value =
                button.dataset.category;

            document.getElementById("edit_type").value = button.dataset.type;

            document.getElementById("edit_amount").value =
                button.dataset.amount;
        });
    }

    // Search Transaction
    const searchInput = document.getElementById("reportSearch");
    const searchButton = document.getElementById("reportSearchButton");
    const tableBody = document.querySelector(".transaction-table tbody");

    if (!searchInput || !tableBody) return;

    const rows = Array.from(tableBody.querySelectorAll("tr"));
    const originalRows = rows.filter(
        (row) =>
            row.querySelector("td[data-id]") ||
            row.querySelector("button[data-id]"),
    );

    const emptyRow = document.createElement("tr");
    emptyRow.innerHTML = `
        <td colspan="7" class="text-center py-4">
            Transaksi tidak ditemukan.
        </td>
    `;
    emptyRow.style.display = "none";
    tableBody.appendChild(emptyRow);

    function searchTransactions() {
        const keyword = searchInput.value.toLowerCase().trim();

        let visibleCount = 0;

        originalRows.forEach((row) => {
            const text = row.textContent.toLowerCase();
            const isMatch = text.includes(keyword);

            row.style.display = isMatch ? "" : "none";

            if (isMatch) {
                visibleCount++;
            }
        });

        emptyRow.style.display = visibleCount === 0 ? "" : "none";
    }

    searchInput.addEventListener("input", searchTransactions);

    searchInput.addEventListener("keydown", (event) => {
        if (event.key === "Enter") {
            event.preventDefault();
            searchTransactions();
        }
    });

    searchButton?.addEventListener("click", searchTransactions);

    // Debug Report Form
    const editForm = document.getElementById("editTransactionForm");

    if (editForm) {
        editForm.addEventListener("submit", () => {
            console.group("[FINEX REPORT] Edit Transaction");
            console.log("URL:", editForm.action);
            console.log("Method:", "PUT");
            console.log("Payload:", Object.fromEntries(new FormData(editForm)));
            console.groupEnd();
        });

        editForm.addEventListener("invalid", (event) => {
            console.error("[FINEX REPORT] Invalid Input:", {
                field: event.target.name,
                value: event.target.value,
                message: event.target.validationMessage,
            });
        }, true);
    }
});
