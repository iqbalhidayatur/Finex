import { marked } from "marked";
import DOMPurify from "dompurify";

marked.setOptions({
    gfm: true,
    breaks: true
});

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("aiChatForm");
    const input = document.getElementById("aiChatInput");
    const messages = document.getElementById("aiChatMessages");
    const suggestions = document.getElementById("aiSuggestions");
    const submitButton = form?.querySelector('button[type="submit"]');

    if (!form || !input || !messages || !submitButton) return;

    let conversationId = null;
    let isSending = false;

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }

    function addMessage(text, sender) {
        const message = document.createElement("div");
        message.className = `ai-message ai-message-${sender}`;

        const content = document.createElement("div");
        content.className = "ai-message-content";

        const body = document.createElement("div");
        body.className = "ai-message-body";

        if (sender === "bot") {
            const markdown = document.createElement("div");
            markdown.className = "ai-markdown";

            const renderedHTML = marked.parse(text || "");

            markdown.innerHTML = DOMPurify.sanitize(renderedHTML);

            body.append(markdown);
        } else {
            body.textContent = text;
        }

        const label = document.createElement("span");
        label.className = "ai-message-label";
        label.textContent = sender === "user" ? "You" : "Finex AI";

        content.append(body, label);
        message.append(content);

        if (sender === "bot") {
            const avatar = document.createElement("div");
            avatar.className = "ai-message-avatar";

            const icon = document.createElement("i");
            icon.className = "bi bi-stars";

            avatar.append(icon);
            message.prepend(avatar);
        }

        messages.append(message);
        scrollToBottom();

        return message;
    }

    function addLoadingMessage() {
        const message = addMessage("Sedang berpikir...", "bot");
        message.classList.add("ai-message-loading");
        return message;
    }

    function setSendingState(sending) {
        isSending = sending;
        submitButton.disabled = sending;
        input.disabled = sending;

        submitButton.innerHTML = sending
            ? '<span class="spinner-border spinner-border-sm"></span>'
            : '<i class="bi bi-send"></i>';
    }

    async function sendMessage(text) {
        const question = text.trim();

        if (!question || isSending) return;

        if (!csrfToken) {
            addMessage(
                "CSRF token tidak ditemukan. Silakan muat ulang halaman.",
                "bot"
            );
            return;
        }

        addMessage(question, "user");
        suggestions?.classList.add("d-none");

        input.value = "";
        input.style.height = "auto";

        setSendingState(true);

        const loadingMessage = addLoadingMessage();

        try {
            const response = await fetch("/ai/chat", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    message: question,
                    conversation_id: conversationId
                })
            });

            const data = await response.json();

            loadingMessage.remove();

            if (!response.ok || !data.success) {
                if (response.status === 401) {
                    addMessage(
                        "Sesi login berakhir. Silakan login kembali.",
                        "bot"
                    );
                } else {
                    addMessage(
                        data.message ||
                        "Terjadi kesalahan saat menghubungi FINEX AI.",
                        "bot"
                    );
                }

                return;
            }

            conversationId = data.conversation_id || conversationId;

            addMessage(
                data.message || "AI tidak memberikan respons.",
                "bot"
            );

        } catch (error) {
            loadingMessage.remove();

            addMessage(
                "Tidak dapat terhubung ke FINEX AI. Periksa koneksi backend.",
                "bot"
            );

            console.error("FINEX AI error:", error);

        } finally {
            setSendingState(false);
            input.focus();
        }
    }

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        sendMessage(input.value);
    });

    input.addEventListener("input", () => {
        input.style.height = "auto";
        input.style.height = `${Math.min(input.scrollHeight, 120)}px`;
    });

    suggestions?.addEventListener("click", (event) => {
        const button = event.target.closest(".ai-suggestion");

        if (button) {
            sendMessage(button.textContent.trim());
        }
    });
});