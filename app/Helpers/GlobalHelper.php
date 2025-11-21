<?php

if (! function_exists('displayNominal')) {
    /**
     * Display nominal value with currency formatting
     *
     * @param  float|int|null  $nominal  The nominal value to format
     * @param  string  $prefix  The currency prefix (default: 'Rp. ')
     * @return string Formatted currency string
     */
    function displayNominal($nominal, $prefix = '')
    {
        if ($nominal == 0 || $nominal == null) {
            return $prefix.'0';
        }

        return $prefix.number_format($nominal, 0, ',', '.');
    }
}

if (! function_exists('formatNumber')) {
    /**
     * Format number with thousand separators
     *
     * @param  float|int|null  $number  The number to format
     * @return string Formatted number string
     */
    function formatNumber($number)
    {
        if ($number == null || $number == '') {
            return '0';
        }

        return number_format($number, 0, ',', '.');
    }
}

if (! function_exists('parseFormattedNumber')) {
    /**
     * Parse formatted number string back to number
     *
     * @param  string  $formattedNumber  The formatted number string
     * @return int|float Parsed number
     */
    function parseFormattedNumber($formattedNumber)
    {
        if (! $formattedNumber) {
            return 0;
        }

        // Remove dots and convert to integer
        $cleaned = str_replace('.', '', $formattedNumber);

        return is_numeric($cleaned) ? (int) $cleaned : 0;
    }
}

if (! function_exists('formatCurrency')) {
    /**
     * Format currency without prefix
     *
     * @param  float|int|null  $amount  The amount to format
     * @return string Formatted amount string
     */
    function formatCurrency($amount)
    {
        if ($amount == null || $amount == 0) {
            return '0';
        }

        return number_format($amount, 0, ',', '.');
    }
}

if (! function_exists('formatDecimal')) {
    /**
     * Format number with decimal places
     *
     * @param  float|int|null  $number  The number to format
     * @param  int  $decimals  Number of decimal places (default: 2)
     * @return string Formatted number string with decimals
     */
    function formatDecimal($number, $decimals = 2)
    {
        if ($number == null || $number == '') {
            return '0'.($decimals > 0 ? ','.str_repeat('0', $decimals) : '');
        }

        return number_format($number, $decimals, ',', '.');
    }
}

if (! function_exists('formatRupiah')) {
    function formatRupiah($number, $decimals = 2)
    {
        return formatDecimal($number, $decimals);
    }
}

if (! function_exists('unformatRupiah')) {
    function unformatRupiah($value)
    {
        if ($value === null || $value === '') {
            return 0;
        }

        $cleaned = str_replace('.', '', (string) $value);
        $cleaned = str_replace(',', '.', $cleaned);
        $cleaned = preg_replace('/[^0-9\.\-]/', '', $cleaned);

        return is_numeric($cleaned) ? (float) $cleaned : 0;
    }
}

if (! function_exists('formatPercentage')) {
    /**
     * Format number as percentage
     *
     * @param  float|int|null  $number  The number to format as percentage
     * @param  int  $decimals  Number of decimal places (default: 2)
     * @return string Formatted percentage string
     */
    function formatPercentage($number, $decimals = 2)
    {
        if ($number == null || $number == '') {
            return '0%';
        }

        return number_format($number, $decimals, ',', '.').'%';
    }
}

if (! function_exists('formatFileSize')) {
    /**
     * Format file size in human readable format
     *
     * @param  int  $bytes  File size in bytes
     * @param  int  $precision  Number of decimal places (default: 2)
     * @return string Formatted file size string
     */
    function formatFileSize($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision).' '.$units[$i];
    }
}

if (! function_exists('formatDate')) {
    /**
     * Format date to Indonesian format
     *
     * @param  string|null  $date  The date to format
     * @param  string  $format  The output format (default: 'd/m/Y')
     * @return string Formatted date string
     */
    function formatDate($date, $format = 'd/m/Y')
    {
        if (! $date) {
            return '-';
        }

        try {
            return date($format, strtotime($date));
        } catch (Exception $e) {
            return '-';
        }
    }
}

if (! function_exists('formatDateTime')) {
    /**
     * Format datetime to Indonesian format
     *
     * @param  string|null  $datetime  The datetime to format
     * @param  string  $format  The output format (default: 'd/m/Y H:i')
     * @return string Formatted datetime string
     */
    function formatDateTime($datetime, $format = 'd/m/Y H:i')
    {
        if (! $datetime) {
            return '-';
        }

        try {
            return date($format, strtotime($datetime));
        } catch (Exception $e) {
            return '-';
        }
    }
}

if (! function_exists('terbilang')) {
    /**
     * Convert number to Indonesian words (terbilang)
     *
     * @param  int|float  $angka  The number to convert
     * @return string Number in Indonesian words
     */
    function terbilang($angka)
    {
        $angka = abs($angka);
        $huruf = [
            '',
            'SATU',
            'DUA',
            'TIGA',
            'EMPAT',
            'LIMA',
            'ENAM',
            'TUJUH',
            'DELAPAN',
            'SEMBILAN',
            'SEPULUH',
            'SEBELAS',
        ];

        $temp = '';

        if ($angka < 12) {
            $temp = ' '.$huruf[$angka];
        } elseif ($angka < 20) {
            $temp = terbilang($angka - 10).' BELAS';
        } elseif ($angka < 100) {
            $temp = terbilang($angka / 10).' PULUH'.terbilang($angka % 10);
        } elseif ($angka < 200) {
            $temp = ' SERATUS'.terbilang($angka - 100);
        } elseif ($angka < 1000) {
            $temp = terbilang($angka / 100).' RATUS'.terbilang($angka % 100);
        } elseif ($angka < 2000) {
            $temp = ' SERIBU'.terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            $temp = terbilang($angka / 1000).' RIBU'.terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            $temp = terbilang($angka / 1000000).' JUTA'.terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            $temp = terbilang($angka / 1000000000).' MILYAR'.terbilang(fmod($angka, 1000000000));
        } elseif ($angka < 1000000000000000) {
            $temp = terbilang($angka / 1000000000000).' TRILYUN'.terbilang(fmod($angka, 1000000000000));
        }

        return $temp;
    }
}

if (! function_exists('terbilangRupiah')) {
    /**
     * Convert number to Indonesian currency words (terbilang rupiah)
     *
     * @param  int|float  $angka  The amount to convert
     * @return string Amount in Indonesian words with 'RUPIAH' suffix
     */
    function terbilangRupiah($angka)
    {
        if ($angka == 0) {
            return 'NOL RUPIAH';
        }

        $hasil = trim(terbilang($angka));

        return $hasil.' RUPIAH';
    }
}
