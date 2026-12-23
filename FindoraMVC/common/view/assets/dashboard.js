// Both requests use the current PHP session.
const notice = document.getElementById('notice');
async function loadData(query) {
    const response = await fetch(document.body.dataset.endpoint + '?' + query);
    if (!response.ok || response.redirected) {
        throw new Error('Please reload and sign in again.');
    }
    return response.json();
}

document.getElementById('refresh').onclick = async function () {
    try {
        const counts = await loadData('action=counts');
        for (const key in counts) {
            document.getElementById('count-' + key.replaceAll(' ', '-')).textContent = counts[key];
        }
        notice.textContent = 'Counts updated.';
    } catch (error) {
        notice.textContent = error.message;
    }
};

document.getElementById('lookup').onsubmit = async function (event) {
    event.preventDefault();
    const term = document.getElementById('term').value;
    const list = document.getElementById('results');
    list.textContent = '';
    try {
        const rows = await loadData(
            'action=search&q=' + encodeURIComponent(term),
        );
        if (!rows.length) list.textContent = 'No matches.';
        for (const row of rows) {
            const item = document.createElement('li');
            item.textContent =
                row.code + ' · ' + row.title + ' · ' + row.detail;
            list.appendChild(item);
        }
    } catch (error) {
        list.textContent = error.message;
    }
};
