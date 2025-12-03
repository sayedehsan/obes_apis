<?php

use Maatwebsite\Excel\Excel;

if (!function_exists('setExcelDefaultWriter')) {
    function setExcelDefaultWriter()
    {
        config(['excel.exports.default_writer' => Excel::XLSX]);
    }
}