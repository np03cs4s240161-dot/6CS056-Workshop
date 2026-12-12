export function createListRequest(endpoint) {
    let controller;

    function cancel() {
        controller?.abort();
    }

    async function get(params) {
        cancel();
        controller = new AbortController();
        const { signal } = controller;
        const url = new URL(endpoint);
        url.search = new URLSearchParams(params);

        const response = await fetch(url, {
            headers: { Accept: 'application/json' },
            signal,
        });
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        signal.throwIfAborted();
        return data;
    }

    return { cancel, get };
}

export function bindSearch(input, onInput, search) {
    let timeout;

    input.addEventListener('input', () => {
        clearTimeout(timeout);
        onInput();
        timeout = setTimeout(search, 300);
    });
}

export function cloneRecordRow(template, id) {
    const row = template.content.firstElementChild.cloneNode(true);
    const encodedId = encodeURIComponent(id);

    for (const link of row.querySelectorAll('.table-actions a')) {
        link.href = link.href.replace('/__record__', `/${encodedId}`);
    }
    const form = row.querySelector('.table-actions form');
    form.action = form.action.replace('/__record__', `/${encodedId}`);

    return row;
}

export function emptyRow(tableBody, message) {
    const row = document.createElement('tr');
    const cell = row.insertCell();
    cell.colSpan = tableBody.closest('table').tHead.rows[0].cells.length;
    cell.className = 'empty-state';
    cell.textContent = message;

    return row;
}
