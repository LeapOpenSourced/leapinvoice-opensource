// resources/js/invoice-create.js

document.addEventListener('DOMContentLoaded', () => {

    const customerSelect = document.getElementById('customer_id');
    const billingStreet = document.getElementById('billing_street');
    const billingCity = document.getElementById('billing_city');
    const billingZip = document.getElementById('billing_zip');
    const billingCountry = document.getElementById('billing_country');
    const currencyValue = document.getElementById('currency-value');
    const addItemButton = document.getElementById('add-item');
    const itemsContainer = document.getElementById('invoice-items');
    const includeShipping = document.getElementById('include_shipping');
    const shippingFields = document.getElementById('shipping-fields');

    const i18n = window.invoiceI18n || {};
    const taxes = window.invoiceTaxes || [];
    const currencies = window.invoiceCurrencies || [];
    const taxEnabled = window.taxEnabled || false;

    const publicInvoice = window.public_invoice || false;

    const invoiceForm = document.getElementById('invoice-form');
const pageLoader = document.getElementById('page-loader');

invoiceForm?.addEventListener('submit', () => {

    pageLoader.classList.remove('hidden');

});

    function addLineItem() {
        const index = document.querySelectorAll('.invoice-item').length;

        const taxOptions = taxes.map(t =>
            `<option value="${t.id}">${t.name}</option>`
        ).join('');

        const row = document.createElement('div');

        row.className = 'grid grid-cols-1 gap-6 sm:grid-cols-5 invoice-item';
        row.dataset.index = index;

        if (publicInvoice ) {

            row.innerHTML = `
                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.description}</label>

                    <input
                        name="items[${index}][description]"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.quantity}</label>

                    <input
                        name="items[${index}][qty]"
                        type="number"
                        step="0.01"
                        min="0.01"
                        value="1"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.rate}</label>

                    <input
                        name="items[${index}][rate]"
                        type="number"
                        step="0.01"
                        min="0"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

           <div>
    <label class="block text-sm font-medium text-gray-700">
        ${i18n.tax}
    </label>

    <input
        type="number"
        name="items[${index}][tax_rate]"
        class="mt-1 block w-full rounded-md border-gray-300"
        value="0"
        step="0.01"
        min="0"
    >
</div>

                <div class="flex items-end">
                    <button
                        type="button"
                        class="remove-item text-red-500 hover:text-red-700"
                        title="${i18n.remove_item}"
                    >
                        ✕
                    </button>
                </div>

                
            `;

        }else if(taxEnabled){
 row.innerHTML = `
                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.description}</label>

                    <input
                        name="items[${index}][description]"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.quantity}</label>

                    <input
                        name="items[${index}][qty]"
                        type="number"
                        step="0.01"
                        min="0.01"
                        value="1"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.rate}</label>

                    <input
                        name="items[${index}][rate]"
                        type="number"
                        step="0.01"
                        min="0"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.tax}</label>

                    <select
                        name="items[${index}][tax_id]"
                        class="mt-1 block w-full rounded-md border-gray-300"
                    >
                        <option value="">${i18n.no_tax}</option>
                        ${taxOptions}
                    </select>
                </div>

                <div class="flex items-end">
                    <button
                        type="button"
                        class="remove-item text-red-500 hover:text-red-700"
                        title="${i18n.remove_item}"
                    >
                        ✕
                    </button>
                </div>
            `;
        } else {

            row.innerHTML = `
                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.description}</label>

                    <input
                        name="items[${index}][description]"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.quantity}</label>

                    <input
                        name="items[${index}][qty]"
                        type="number"
                        step="0.01"
                        min="0.01"
                        value="1"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">${i18n.rate}</label>

                    <input
                        name="items[${index}][rate]"
                        type="number"
                        step="0.01"
                        min="0"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300"
                    />
                </div>

                <div class="flex items-end">
                    <button
                        type="button"
                        class="remove-item text-red-500 hover:text-red-700"
                        title="${i18n.remove_item}"
                    >
                        ✕
                    </button>
                </div>
            `;
        }

        itemsContainer.appendChild(row);

        updateRemoveButtons();
    }

    function updateRemoveButtons() {

        const rows = document.querySelectorAll('.invoice-item');

        rows.forEach((row, index) => {

            const btn = row.querySelector('.remove-item');

            if (index === 0) {

                btn.disabled = true;

                btn.classList.add(
                    'text-gray-300',
                    'cursor-not-allowed'
                );

                btn.classList.remove('text-red-500');

                btn.onclick = null;

            } else {

                btn.disabled = false;

                btn.classList.remove(
                    'text-gray-300',
                    'cursor-not-allowed'
                );

                btn.classList.add('text-red-500');

                btn.onclick = () => removeItem(row);
            }

            row.dataset.index = index;
        });
    }

    function removeItem(row) {

        if (row.dataset.index === '0') {
            return;
        }

        row.remove();

        reindexItems();

        updateRemoveButtons();
    }

    function reindexItems() {

        document.querySelectorAll('.invoice-item').forEach((row, index) => {

            row.dataset.index = index;

            row.querySelectorAll('input, select').forEach(el => {

                el.name = el.name.replace(
                    /items\[\d+]/,
                    `items[${index}]`
                );
            });
        });
    }

    function toggleShipping() {

        if (!shippingFields || !includeShipping) {
            return;
        }

        shippingFields.classList.toggle(
            'hidden',
            !includeShipping.checked
        );
    }

    function updateCurrencyDisplay() {

        if (!customerSelect) {
            return;
        }

        const option =
            customerSelect.options[customerSelect.selectedIndex];

        if (!option) {
            return;
        }

        const currencyCode = option.dataset.currency;

        if (!currencyCode) {

            currencyValue.textContent = '-';

            return;
        }

        const currency = currencies.find(
            c => c.id == currencyCode
        );

        if (!currency) {

            currencyValue.textContent = currencyCode;

            return;
        }

        currencyValue.textContent =
            `${currency.symbol ?? '-'} ${currency.name ?? '-'}`;
    }

    function fillCustomerDetails() {

        const option =
            customerSelect.options[customerSelect.selectedIndex];

        if (!option) {
            return;
        }

        billingStreet.value = option.dataset.address || '';
        billingCity.value = option.dataset.city || '';
        billingZip.value = option.dataset.zip || '';
        billingCountry.value = option.dataset.country || '';

        updateCurrencyDisplay();
    }

    addItemButton?.addEventListener('click', addLineItem);

    includeShipping?.addEventListener(
        'change',
        toggleShipping
    );

    customerSelect?.addEventListener(
        'change',
        fillCustomerDetails
    );

    updateRemoveButtons();

    toggleShipping();

    updateCurrencyDisplay();
});