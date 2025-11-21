/**
 * Global JavaScript Functions
 * Functions that can be called from anywhere in the application
 */

/**
 * Display nominal value with currency formatting
 * @param {number|null} nominal - The nominal value to format
 * @param {string} prefix - The currency prefix (default: 'Rp. ')
 * @returns {string} Formatted currency string
 */
function displayNominal(nominal, prefix = '') {
    if (nominal == 0 || nominal == null) return `${prefix}0`;

    // Pembulatan ke atas
    const roundedNominal = Math.ceil(nominal);
    const formatted = `${prefix}${roundedNominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')}`;
    return formatted;
}

/**
 * Format number with thousand separators
 * @param {number} number - The number to format
 * @returns {string} Formatted number string
 */
function formatNumber(number) {
    if (number == null || number == undefined) return '0';
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

/**
 * Parse formatted number string back to number
 * @param {string} formattedNumber - The formatted number string
 * @returns {number} Parsed number
 */
function parseFormattedNumber(formattedNumber) {
    if (!formattedNumber) return 0;
    return parseInt(formattedNumber.replace(/\./g, '')) || 0;
}

/**
 * Format currency without prefix
 * @param {number} amount - The amount to format
 * @returns {string} Formatted amount string
 */
function formatCurrency(amount) {
    if (amount == null || amount == 0) return '0';
    return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

/**
 * Format currency with decimals, using Indonesian style (thousands '.' and decimals ',')
 * @param {number} amount
 * @param {number} decimals
 * @returns {string}
 */
function formatCurrencyWithDecimal(amount, decimals = 2) {
    if (amount == null || isNaN(amount)) return '';
    const n = Number(amount);
    const parts = n.toFixed(decimals).split('.');
    const intPart = parts[0].toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const fracPart = parts[1] || '';
    return decimals > 0 ? `${intPart},${fracPart}` : intPart;
}

/**
 * Apply currency formatting behavior to inputs
 * Adds event listeners to format on input/blur and formats initial values
 * @param {string} selector CSS selector for inputs (default: '.currency-input')
 */
function initCurrencyInputs(selector = '.currency-input') {
    const formatInput = (el) => {
        const allowDecimal = el.dataset.decimal === 'true';
        const decimals = el.dataset.decimals ? parseInt(el.dataset.decimals, 10) : 0;
        if (allowDecimal) {
            let val = (el.value || '').toString();
            val = val.replace(/[^0-9,\.]/g, '');
            val = val.replace(/\./g, '');
            const parts = val.split(',');
            const intRaw = (parts[0] || '').replace(/\D/g, '');
            const fracRaw = (parts[1] || '').replace(/\D/g, '').slice(0, Math.max(0, decimals));
            const intFormatted = intRaw ? intRaw.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
            el.value = decimals > 0 && fracRaw !== '' ? `${intFormatted},${fracRaw}` : intFormatted;
        } else {
            const raw = el.value ? el.value.toString().replace(/\./g, '').replace(/[^0-9]/g, '') : '';
            el.value = raw ? formatCurrency(parseInt(raw, 10)) : '';
        }
    };
    document.querySelectorAll(selector).forEach((el) => {
        el.addEventListener('input', () => formatInput(el));
        el.addEventListener('blur', () => formatInput(el));
        formatInput(el);
    });
}

/**
 * Get unformatted numeric value from a currency input element
 * @param {HTMLInputElement} el
 * @returns {number}
 */
function getCurrencyValue(el) {
    return parseFormattedNumber(el.value);
}

/**
 * Parse formatted currency string with decimals (e.g., '1.234,56' -> 1234.56)
 * @param {string} formatted
 * @returns {number}
 */
function parseFormattedDecimal(formatted) {
    if (!formatted) return 0;
    const cleaned = formatted.toString().replace(/\./g, '').replace(/,/g, '.').replace(/[^0-9\.]/g, '');
    const n = parseFloat(cleaned);
    return isNaN(n) ? 0 : n;
}

/**
 * Format value as Rupiah string with thousand separator '.' and decimal ','
 * @param {number|string} value
 * @param {number} decimals
 * @returns {string}
 */
function formatRupiah(value, decimals = 2) {
    if (value === null || value === undefined || value === '') return '';
    let num = value;
    if (typeof num !== 'number') {
        const cleaned = String(num).replace(/\./g, '').replace(/,/g, '.').replace(/[^0-9\.\-]/g, '');
        num = parseFloat(cleaned);
    }
    if (isNaN(num)) return '';
    return formatCurrencyWithDecimal(num, decimals);
}

/**
 * Unformat Rupiah string back to numeric value
 * @param {string|number} value
 * @returns {number}
 */
function unformatRupiah(value) {
    if (typeof value === 'number') return value;
    return parseFormattedDecimal(value);
}

// Make functions available globally
window.displayNominal = displayNominal;
window.formatNumber = formatNumber;
window.parseFormattedNumber = parseFormattedNumber;
window.formatCurrency = formatCurrency;
window.formatCurrencyWithDecimal = formatCurrencyWithDecimal;
window.initCurrencyInputs = initCurrencyInputs;
window.getCurrencyValue = getCurrencyValue;
window.parseFormattedDecimal = parseFormattedDecimal;
window.formatRupiah = formatRupiah;
window.unformatRupiah = unformatRupiah;
