document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.previousElementSibling;
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });

    const searchInput = document.getElementById('liveTableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const term = this.value.toLowerCase();
            document.querySelectorAll('table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    }

    const productSelect = document.getElementById('orderProductSelect');
    const qtyInput = document.getElementById('orderQtyInput');
    const totalDisplay = document.getElementById('liveOrderTotal');

    function updateOrderEstimate() {
        if (!productSelect || !qtyInput || !totalDisplay) return;
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const price = parseFloat(selectedOption?.dataset.price || 0);
        const maxStock = parseInt(selectedOption?.dataset.stock || 999);
        const qty = Math.max(1, parseInt(qtyInput.value || 1));

        qtyInput.max = maxStock;
        totalDisplay.textContent = `PKR ${parseFloat(price * qty).toLocaleString('en-PK', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    if (productSelect && qtyInput) {
        productSelect.addEventListener('change', updateOrderEstimate);
        qtyInput.addEventListener('input', updateOrderEstimate);
        updateOrderEstimate();
    }

    const previewTabs = document.querySelectorAll('.preview-tab');
    const donutValue = document.getElementById('donutPercentText');
    if (previewTabs.length && donutValue) {
        previewTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                previewTabs.forEach(t => t.classList.remove('bg-dark', 'text-white'));
                tab.classList.add('bg-dark', 'text-white');
                donutValue.textContent = tab.dataset.val;
            });
        });
    }
});