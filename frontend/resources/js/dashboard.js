const chartCanvas = document.getElementById("transactionChart");
const rangeSelect = document.getElementById("chartRange");

if (chartCanvas && rangeSelect) {
    const transactions = JSON.parse(
        document.getElementById("transactionData").textContent,
    );

    const latestDate = transactions.reduce((latest, transaction) => {
        return transaction.date > latest ? transaction.date : latest;
    }, "0000-00-00");

    function getLocalDate(dateString) {
        const [year, month, day] = dateString.split("-").map(Number);
        return new Date(year, month - 1, day);
    }

    function renderChart() {
        const range = rangeSelect.value;
        const referenceDate = getLocalDate(latestDate);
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

//ad income

const incomeForm = document.getElementById("incomeForm");

if (incomeForm) {
    incomeForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const submitButton = incomeForm.querySelector(
            'button[type="submit"]'
        );

        const originalButtonText = submitButton.innerHTML;

        const amount = Number(
            document.getElementById("amount").value
        );

        const description = document.getElementById("description").value;
        const walletId = document.getElementById("incomeWallet").value;

        // Tanggal lokal, format YYYY-MM-DD
        const today = new Date();
        const transactionDate = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, "0"),
            String(today.getDate()).padStart(2, "0"),
        ].join("-");

        const payload = {
            wallet_id: Number(walletId),
            type: "income",
            amount: amount,
            description: description,
            transaction_date: transactionDate,
        };

        try {
            submitButton.disabled = true;
            submitButton.textContent = "Saving...";

            const response = await fetch(
                "http://127.0.0.1:8001/api/transactions",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                    },
                    body: JSON.stringify(payload),
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                const validationErrors = result.errors
                    ? Object.values(result.errors).flat().join("\n")
                    : result.message || "Gagal menyimpan transaksi.";

                throw new Error(validationErrors);
            }

            alert(
                `Income berhasil disimpan!\nSaldo terbaru: Rp ${new Intl.NumberFormat("id-ID").format(result.new_balance)}`
            );

            incomeForm.reset();

            // Tutup modal Bootstrap
            const modalElement = document.getElementById("incomeModal");
            const modalInstance = bootstrap.Modal.getInstance(modalElement);

            if (modalInstance) {
                modalInstance.hide();
            }

            // Perbarui data dashboard
            window.location.reload();

        } catch (error) {
            console.error("Add Income Error:", error);
            alert(error.message);

        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        }
    });
}

//outcome

// LOAD WALLET UNTUK OUTCOME
async function loadOutcomeWallets() {
    const select = document.getElementById("outcomeWallet");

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
        console.error("Outcome Wallet Error:", error);

        select.innerHTML = `
            <option value="" selected disabled>
                Gagal memuat Wallet
            </option>
        `;
    }
}

loadOutcomeWallets();


// SUBMIT OUTCOME
const outcomeForm = document.getElementById("outcomeForm");

if (outcomeForm) {
    outcomeForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const submitButton = outcomeForm.querySelector(
            'button[type="submit"]'
        );

        const originalButtonText = submitButton.innerHTML;

        const amount = Number(
            document.getElementById("outcomeAmount").value
        );

        const description = document.getElementById(
            "outcomeDescription"
        ).value;

        const category = document.getElementById(
            "outcomeCategory"
        ).value;

        const walletId = document.getElementById(
            "outcomeWallet"
        ).value;

        const today = new Date();

        const transactionDate = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, "0"),
            String(today.getDate()).padStart(2, "0"),
        ].join("-");

        const payload = {
            wallet_id: Number(walletId),
            type: "expense",
            amount: amount,
            category: category,
            description: description,
            transaction_date: transactionDate,
        };

        try {
            submitButton.disabled = true;
            submitButton.textContent = "Saving...";

            const response = await fetch(
                "http://127.0.0.1:8001/api/transactions",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                    },
                    body: JSON.stringify(payload),
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                const errors = result.errors
                    ? Object.values(result.errors).flat().join("\n")
                    : result.message || "Gagal menyimpan outcome.";

                throw new Error(errors);
            }

            alert(
                `Outcome berhasil disimpan!\nSaldo terbaru: Rp ${new Intl.NumberFormat("id-ID").format(result.new_balance)}`
            );

            outcomeForm.reset();

            const modalElement = document.getElementById("outcomeModal");

            const modalInstance = bootstrap.Modal.getInstance(
                modalElement
            );

            if (modalInstance) {
                modalInstance.hide();
            }

            window.location.reload();

        } catch (error) {
            console.error("Add Outcome Error:", error);
            alert(error.message);

        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        }
    });
}

//ocr
async function scanOcrFile(file, onSuccess) {
    if (!file) return;

    const allowedTypes = [
        "image/jpeg",
        "image/png",
        "image/webp",
    ];

    if (!allowedTypes.includes(file.type)) {
        alert("Gunakan file JPG, PNG, atau WEBP.");
        return;
    }

    const formData = new FormData();
    formData.append("file", file);

    try {
        const response = await fetch(
            "http://127.0.0.1:8001/api/ocr/scan",
            {
                method: "POST",
                headers: {
                    Accept: "application/json",
                },
                body: formData,
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "OCR gagal membaca dokumen."
            );
        }

        onSuccess(result.text);

    } catch (error) {
        console.error("OCR Error:", error);
        alert(error.message);
    }
}

// INCOME OCR
const incomeFile = document.getElementById("incomeFile");

if (incomeFile) {
    incomeFile.addEventListener("change", function () {
        scanOcrFile(this.files[0], function (text) {
            fillIncomeFormFromOCR(text);
        });
    });
}

// OUTCOME OCR
const outcomeFile = document.getElementById("outcomeFile");

if (outcomeFile) {
    outcomeFile.addEventListener("change", function () {
        scanOcrFile(this.files[0], async function (text) {
            await loadOutcomeWallets();
            fillOutcomeFormFromOCR(text);
        });
    });
}

//sesuaikan field income
function fillIncomeFormFromOCR(text) {
    const amountInput = document.getElementById("amount");
    const descriptionInput = document.getElementById("description");
    const walletSelect = document.getElementById("incomeWallet");

    if (!amountInput || !descriptionInput || !walletSelect) {
        console.error("Field Income tidak ditemukan.");
        return;
    }

    console.log("OCR Text:", text);

    // Ambil nominal
    const amountMatch = text.match(/\b\d[\d.,]*/);

    if (amountMatch) {
        const amount = Number(
            amountMatch[0].replace(/[.,]/g, "")
        );

        if (Number.isFinite(amount) && amount > 0) {
            amountInput.value = amount;
        }
    }

    // Cocokkan wallet dari database
    const normalizedText = text.toLowerCase();

    let matchedWallet = null;

    for (const option of walletSelect.options) {
        if (!option.value) continue;

        const walletName = option.textContent.trim().toLowerCase();

        if (normalizedText.includes(walletName)) {
            matchedWallet = option;
            break;
        }
    }

    if (matchedWallet) {
        walletSelect.value = matchedWallet.value;
    }

    // Isi deskripsi
    let description = normalizedText;

    if (amountMatch) {
        description = description.replace(
            amountMatch[0],
            ""
        );
    }

    if (matchedWallet) {
        description = description.replace(
            matchedWallet.textContent.trim().toLowerCase(),
            ""
        );
    }

    description = description
        .replace(/\b(tambah|pemasukan|income|ke|wallet|rp|idr)\b/gi, "")
        .replace(/[^a-zA-Z0-9\s]/g, " ")
        .replace(/\s+/g, " ")
        .trim();

    descriptionInput.value = description || "Pemasukan via OCR";

    console.log("Amount:", amountInput.value);
    console.log("Wallet:", walletSelect.value);
    console.log("Description:", descriptionInput.value);
}

//field outocme
function fillOutcomeFormFromOCR(text) {
    const amountInput = document.getElementById("outcomeAmount");
    const descriptionInput = document.getElementById("outcomeDescription");
    const categorySelect = document.getElementById("outcomeCategory");
    const walletSelect = document.getElementById("outcomeWallet");

    if (!amountInput || !descriptionInput || !categorySelect || !walletSelect) {
        console.error("Field Outcome tidak ditemukan.");
        return;
    }

    const normalizedText = text.toLowerCase();

    console.log("Outcome OCR Text:", text);

    // Ambil nominal pertama
    const amountMatch = text.match(/\b\d[\d.,]*/);

    if (amountMatch) {
        const amount = Number(
            amountMatch[0].replace(/[.,]/g, "")
        );

        if (Number.isFinite(amount) && amount > 0) {
            amountInput.value = amount;
        }
    }

    // Cocokkan wallet dari database
    let matchedWallet = null;

    for (const option of walletSelect.options) {
        if (!option.value) continue;

        const walletName = option.textContent.trim().toLowerCase();

        if (normalizedText.includes(walletName)) {
            matchedWallet = option;
            break;
        }
    }

    if (matchedWallet) {
        walletSelect.value = matchedWallet.value;
    }

    // Deteksi kategori berdasarkan kata kunci
    const categoryKeywords = {
        food: [
            "makanan", "food", "restaurant", "restoran",
            "cafe", "coffee", "kopi", "minuman",
            "warung", "bakso", "nasi", "ayam"
        ],
        transport: [
            "transport", "transportation", "bensin",
            "pertalite", "pertamax", "parkir",
            "tol", "grab", "gojek", "taxi", "bus"
        ],
        shopping: [
            "shopping", "belanja", "supermarket",
            "mall", "market", "tokopedia", "shopee"
        ],
        bills: [
            "listrik", "air", "internet", "wifi",
            "pulsa", "tagihan", "bill", "pln"
        ],
        entertainment: [
            "bioskop", "cinema", "game",
            "entertainment", "movie", "hiburan"
        ]
    };

    let matchedCategory = "other";

    for (const [category, keywords] of Object.entries(categoryKeywords)) {
        if (keywords.some(keyword => normalizedText.includes(keyword))) {
            matchedCategory = category;
            break;
        }
    }

    categorySelect.value = matchedCategory;

    // Buat deskripsi dari teks OCR
    let description = normalizedText;

    if (amountMatch) {
        description = description.replace(amountMatch[0], "");
    }

    if (matchedWallet) {
        description = description.replace(
            matchedWallet.textContent.trim().toLowerCase(),
            ""
        );
    }

    description = description
        .replace(/\b(rp|idr|wallet)\b/gi, "")
        .replace(/[^a-zA-Z0-9\s]/g, " ")
        .replace(/\s+/g, " ")
        .trim();

    descriptionInput.value = description || "Pengeluaran via OCR";

    console.log("Outcome Amount:", amountInput.value);
    console.log("Outcome Category:", categorySelect.value);
    console.log("Outcome Wallet:", walletSelect.value);
    console.log("Outcome Description:", descriptionInput.value);
}
