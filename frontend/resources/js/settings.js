const STORAGE_KEY = "finex:preferences";

const DEFAULTS = {
    currency: "IDR",
    range: "30",
    dateFormat: "dd/mm/yyyy",
    language: "en",
    notifBudget: true,
    notifWeekly: false,
    notifAi: true,
};

const toast = document.getElementById("setToast");
let toastTimer;

function showToast(message) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove("show"), 1800);
}

function loadPrefs() {
    try {
        const saved = JSON.parse(localStorage.getItem(STORAGE_KEY));
        return { ...DEFAULTS, ...(saved || {}) };
    } catch {
        return { ...DEFAULTS };
    }
}

function savePrefs(prefs) {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
        return true;
    } catch {
        return false;
    }
}

const fields = document.querySelectorAll("[data-pref]");

function applyToFields(prefs) {
    fields.forEach((el) => {
        const key = el.dataset.pref;
        if (el.type === "checkbox") {
            el.checked = Boolean(prefs[key]);
        } else {
            el.value = prefs[key];
        }
    });
}

let prefs = loadPrefs();

// Sinkronkan bahasa dengan cookie Google Translate saat halaman dibuka
const langMatch = document.cookie.match(/googtrans=\/en\/(id|en)/);
prefs.language = langMatch && langMatch[1] ? langMatch[1] : "en";

applyToFields(prefs);

fields.forEach((el) => {
    el.addEventListener("change", () => {
        const key = el.dataset.pref;
        prefs[key] = el.type === "checkbox" ? el.checked : el.value;
        showToast(
            savePrefs(prefs)
                ? "Preferences saved"
                : "Could not save preferences",
        );

        // Jika yang diubah adalah bahasa, langsung jalankan Google Translate
        if (key === "language" && typeof window.setFinexLanguage === "function") {
            window.setFinexLanguage(prefs.language);
        }
    });
});

document.getElementById("resetPrefs")?.addEventListener("click", () => {
    if (!window.confirm("Reset semua preferensi ke pengaturan awal?")) return;

    prefs = { ...DEFAULTS };
    try {
        localStorage.removeItem(STORAGE_KEY);
    } catch {}
    applyToFields(prefs);
    showToast("Preferences reset");

    // Kembalikan bahasa ke default (English) dan hapus cookie googtrans
    if (typeof window.setFinexLanguage === "function") {
        window.setFinexLanguage("en");
    }
});

// Password confirmation check
const passwordForm = document.getElementById("passwordForm");
const passwordError = document.getElementById("passwordError");

passwordForm?.addEventListener("submit", (e) => {
    const pass = document.getElementById("password").value;
    const confirm = document.getElementById("password_confirmation").value;

    if (pass !== confirm) {
        e.preventDefault();
        passwordError.textContent = "Konfirmasi password tidak sama.";
        return;
    }
    passwordError.textContent = "";
});