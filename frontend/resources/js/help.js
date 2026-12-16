const searchInput = document.getElementById("helpSearch");
const faqItems = document.querySelectorAll(".faq-item");
const faqEmpty = document.getElementById("faqEmpty");

function clearMarks(el) {
    el.querySelectorAll("mark").forEach((m) => m.replaceWith(m.textContent));
    el.normalize();
}

function escapeRegExp(text) {
    return text.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
}

function highlight(el, query) {
    const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);

    const regex = new RegExp(`(${escapeRegExp(query)})`, "gi");

    nodes.forEach((node) => {
        if (!regex.test(node.textContent)) return;
        regex.lastIndex = 0;

        const span = document.createElement("span");
        span.innerHTML = node.textContent
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(regex, "<mark>$1</mark>");
        node.replaceWith(...span.childNodes);
    });
}

searchInput?.addEventListener("input", () => {
    const query = searchInput.value.trim();
    let visible = 0;

    faqItems.forEach((item) => {
        const button = item.querySelector(".accordion-button");
        const body = item.querySelector(".accordion-body");

        clearMarks(button);
        clearMarks(body);

        const match =
            !query ||
            item.textContent.toLowerCase().includes(query.toLowerCase());

        item.hidden = !match;

        if (match) {
            visible++;
            if (query) {
                highlight(button, query);
                highlight(body, query);
            }
        }
    });

    if (faqEmpty) faqEmpty.hidden = visible > 0;
});
