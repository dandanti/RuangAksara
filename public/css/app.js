function openReceipt(id) {
    const popup = document.getElementById('receipt-' + id);
    if (popup) {
        popup.style.display = 'flex';
    }
}

function closeReceipt(id) {
    const popup = document.getElementById('receipt-' + id);
    if (popup) {
        popup.style.display = 'none';
    }
}