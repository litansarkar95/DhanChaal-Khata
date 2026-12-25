<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('to_sql_date')) {
    /**
     * ইনপুট তারিখ বা timestamp থেকে MySQL DATE (Y-m-d) রিটার্ন করে
     *
     * @param string|int|null $date_input
     * @param string|null $default  খালি বা ভুল হলে fallback Y-m-d (null দিলে আজকের তারিখ)
     * @return string
     */
    function to_sql_date($date_input, $default = null)
    {
        $fallback = $default ?: date('Y-m-d');

        if ($date_input === null || $date_input === '') {
            return $fallback;
        }

        // ইতিমধ্যে int বা numeric timestamp হলে
        if (is_int($date_input) || (is_string($date_input) && ctype_digit(trim($date_input)))) {
            $ts = (int) trim((string) $date_input);
            return $ts > 0 ? date('Y-m-d', $ts) : $fallback;
        }

        $str = trim((string) $date_input);

        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d', 'Y/m/d', 'm-d-Y', 'm/d/Y', 'd M Y', 'd-M-Y'] as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $str);
            if ($dt && $dt->format($fmt) === $str) {
                return $dt->format('Y-m-d');
            }
        }

        $ts = strtotime($str);
        return $ts !== false ? date('Y-m-d', $ts) : $fallback;
    }
}

if (!function_exists('to_int_date')) {
    /**
     * তারিখ বা Y-m-d স্ট্রিং থেকে Unix timestamp (int) রিটার্ন করে
     *
     * @param string|int|null $date_input
     * @param bool $start_of_day true দিলে ওই দিনের 00:00:00 timestamp দেয়
     * @return int|null
     */
    function to_int_date($date_input, $start_of_day = true)
    {
        if ($date_input === null || $date_input === '') {
            return null;
        }

        if (is_int($date_input) || (is_string($date_input) && ctype_digit(trim($date_input)))) {
            return (int) trim((string) $date_input);
        }

        $ymd = to_sql_date($date_input, '');
        if ($ymd === '') {
            return null;
        }

        $time_part = $start_of_day ? ' 00:00:00' : date(' H:i:s');
        $ts = strtotime($ymd . $time_part);
        return $ts !== false ? $ts : null;
    }
}