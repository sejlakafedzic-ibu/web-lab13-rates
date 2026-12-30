const form = document.querySelector('form');
const result = document.querySelector('strong');
const details = document.querySelector('section span');
let request = 0;

async function convert() {
    const id = ++request;
    const params = new URLSearchParams(new FormData(form));
    result.textContent = 'Loading...';
    details.textContent = '';
    try {
        const response = await fetch('api/convert.php?' + params);
        const data = await response.json();
        if (id !== request) return;
        if (!response.ok) {
            result.textContent = data.error;
            return;
        }
        result.textContent = data.amount.toFixed(2) + ' ' + data.currency;
        details.textContent = '1 EUR = ' + data.rate + ' ' + data.currency
            + (data.date ? ' | ' + data.date : '');
    } catch {
        if (id === request) result.textContent = 'Connection failed. Please retry.';
    }
}

form.addEventListener('submit', event => {
    event.preventDefault();
    convert();
});
form.addEventListener('input', () => {
    request++;
    result.textContent = 'Press Convert';
    details.textContent = '';
});
convert();
