const chartCanvas = document.getElementById("transactionChart");
const rangeSelect = document.getElementById("chartRange");

if (chartCanvas && rangeSelect) {
    const transactions = JSON.parse(
        document.getElementById("transactionData").textContent,
    );

    const latestDate = transactions.reduce((latest, transaction) => {
        return transaction.date > latest ? transaction.date : latest;
    }, "");

    function getLocalDate(dateString) {
        const [year, month, day] = dateString.split("-").map(Number);
        return new Date(year, month - 1, day);
    }

    function renderChart() {
        const range = rangeSelect.value;
        const referenceDate = latestDate
            ? getLocalDate(latestDate)
            : new Date();
        let startDate = null;

        if (range === "7" || range === "30") {
            startDate = new Date(referenceDate);
            startDate.setDate(startDate.getDate() - Number(range) + 1);
        } else if (range === "month") {
            startDate = new Date(
                referenceDate.getFullYear(),
                referenceDate.getMonth(),
                1,
            );
        }

        const filteredTransactions = transactions.filter((transaction) => {
            const date = getLocalDate(transaction.date);

            return !startDate || (date >= startDate && date <= referenceDate);
        });

        const groupedData = {};

        filteredTransactions.forEach((transaction) => {
            const date = transaction.date;

            if (!groupedData[date]) {
                groupedData[date] = {
                    income: 0,
                    outcome: 0,
                };
            }

            if (transaction.type === "income") {
                groupedData[date].income += Number(transaction.amount);
            } else if (transaction.type === "outcome") {
                groupedData[date].outcome += Number(transaction.amount);
            }
        });

        const labels = Object.keys(groupedData).sort();

        const incomeData = labels.map((date) => groupedData[date].income);
        const outcomeData = labels.map((date) => groupedData[date].outcome);

        if (window.transactionChartInstance) {
            window.transactionChartInstance.destroy();
        }

        window.transactionChartInstance = new Chart(chartCanvas, {
            type: "bar",
            data: {
                labels: labels.map((date) =>
                    getLocalDate(date).toLocaleDateString("id-ID", {
                        day: "2-digit",
                        month: "short",
                    }),
                ),
                datasets: [
                    {
                        label: "Income",
                        data: incomeData,
                        backgroundColor: "#16a34a",
                        borderRadius: 5,
                        maxBarThickness: 30,
                    },
                    {
                        label: "Outcome",
                        data: outcomeData,
                        backgroundColor: "#dc2626",
                        borderRadius: 5,
                        maxBarThickness: 30,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: "index",
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: "top",
                        align: "end",
                    },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                return `${context.dataset.label}: Rp ${new Intl.NumberFormat(
                                    "id-ID",
                                ).format(context.raw)}`;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback(value) {
                                return (
                                    "Rp " +
                                    new Intl.NumberFormat("id-ID", {
                                        notation: "compact",
                                        maximumFractionDigits: 1,
                                    }).format(value)
                                );
                            },
                        },
                    },
                },
            },
        });
    }

    rangeSelect.addEventListener("change", renderChart);

    renderChart();
}

async function loadIncomeWallets() {
    const select = document.getElementById("incomeWallet");

    if (!select) return;

    try {
        const response = await fetch(
            "http://127.0.0.1:8001/api/wallets"
        );

        if (!response.ok) {
            throw new Error("Gagal mengambil data wallet");
        }

        const result = await response.json();
        const wallets = Array.isArray(result)
            ? result
            : result.data;

        select.innerHTML = `
            <option value="" selected disabled>
                Select Wallet
            </option>
        `;

        wallets.forEach(wallet => {
            const option = document.createElement("option");

            option.value = wallet.id;
            option.textContent = wallet.name;

            select.appendChild(option);
        });

    } catch (error) {
        console.error("Wallet Error:", error);

        select.innerHTML = `
            <option value="" selected disabled>
                Gagal memuat Wallet
            </option>
        `;
    }
}

loadIncomeWallets();
const savingGoalModal = document.getElementById("savingGoalModal");

if (savingGoalModal) {
    savingGoalModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        const form = document.getElementById("savingGoalForm");
        const method = document.getElementById("savingGoalMethod");
        const isEdit = button?.dataset.id;

        form.reset();
        method.replaceChildren();

        document.getElementById("savingGoalTitle").textContent = isEdit
            ? "Edit Saving Goal"
            : "Create Saving Goal";

        document.getElementById("goalSubmit").textContent = isEdit
            ? "Simpan Perubahan"
            : "Simpan Goal";

        if (isEdit) {
            form.action = `/saving-goals/${button.dataset.id}`;

            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "_method";
            input.value = "PUT";
            method.appendChild(input);

            document.getElementById("goalName").value =
                button.dataset.name || "";

            document.getElementById("goalDescription").value =
                button.dataset.description || "";

            document.getElementById("goalTarget").value =
                button.dataset.target || "1";

            document.getElementById("goalSaved").value =
                button.dataset.saved || "0";

            document.getElementById("goalDate").value =
                button.dataset.date || "";
        } else {
            form.action = form.dataset.storeUrl;
            document.getElementById("goalSaved").value = "0";
        }
    });
}

const addSavingsModal = document.getElementById("addSavingsModal");

if (addSavingsModal) {
    addSavingsModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        const form = document.getElementById("addSavingsForm");

        form.reset();
        form.action = `/saving-goals/${button.dataset.id}/add`;

        document.getElementById("addSavingsGoalName").textContent =
            button.dataset.name || "Saving Goal";

        const remaining = Number(button.dataset.remaining || 0);

        document.getElementById("addSavingsRemaining").textContent =
            `Rp ${new Intl.NumberFormat("id-ID").format(remaining)}`;

        const amountInput = document.getElementById("savingAmount");
        amountInput.max = remaining;
        amountInput.value = "";
    });
}


// Add Income & Outcome
async function submitTransaction(form) {
    const submitButton = form.querySelector('button[type="submit"]');

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const formData = new FormData(form);

    const payload = {
        wallet_id: Number(formData.get("wallet_id")),
        amount: Number(formData.get("amount")),
        description: formData.get("description")?.trim(),
        category: formData.get("category"),
        type: form.id === "incomeForm" ? "income" : "outcome",
    };

    const originalText = submitButton.innerHTML;

    try {
        submitButton.disabled = true;
        submitButton.textContent = "Menyimpan...";

        console.log("DATA TRANSAKSI:", payload);

        const apiToken = document
            .querySelector('meta[name="api-token"]')
            ?.getAttribute("content");

        const response = await fetch(form.dataset.apiUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                Authorization: `Bearer ${apiToken}`,
            },
            body: JSON.stringify(payload),
        });

        const result = await response.json();

        if (!response.ok) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join("\n")
                : result.message || "Gagal menyimpan transaksi.";

            throw new Error(errors);
        }

        alert(result.message || "Transaksi berhasil disimpan.");

        window.location.reload();

    } catch (error) {
        console.error("TRANSACTION ERROR:", error);
        alert(error.message);
    } finally {
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    }
}

["incomeForm", "outcomeForm"].forEach((formId) => {
    const form = document.getElementById(formId);

    if (!form) return;

    const submitButton = form.querySelector('button[type="submit"]');

    submitButton.addEventListener("click", function (event) {
        event.preventDefault();
        submitTransaction(form);
    });
});
