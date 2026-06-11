const input = document.getElementById('text');
const button = document.getElementById('send');
const list = document.getElementById('list');

function escapeHtml(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}

async function loadList() {
    const res = await fetch('list.php');
    const data = await res.json();
    list.innerHTML = data
        .map(r => `<li>${escapeHtml(r.content)}<small>${r.created_at}</small></li>`)
        .join('');
}

async function send() {
    const text = input.value.trim();
    if (!text) return;

    const body = new FormData();
    body.append('text', text);

    await fetch('save.php', { method: 'POST', body });
    input.value = '';
    await loadList();
}

button.addEventListener('click', send);
input.addEventListener('keydown', e => {
    if (e.key === 'Enter') send();
});

loadList();
