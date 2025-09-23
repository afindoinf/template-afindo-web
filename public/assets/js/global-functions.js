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

// Make functions available globally
window.displayNominal = displayNominal;
window.formatNumber = formatNumber;
window.parseFormattedNumber = parseFormattedNumber;
window.formatCurrency = formatCurrency;
