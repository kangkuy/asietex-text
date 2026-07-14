<?php

namespace App\Helpers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Utility
{
    public static function actionButton($edit = [], $delete = "", $approve = "", $reject = "", $comment = "")
    {
        $button = "<div class='btn-group' role='group' aria-label='Basic example'>";
        if (is_array($edit)) {
            $url = $edit[0] ?? '';
            $header = $edit[1] ?? '';
            $size = $edit[2] ?? '';
            $button .= "<button type='button' data-url='{$url}' data-size='{$size}' data-title='{$header}' action-type='edit' class='btn btn-info'><i class='fa fa-pencil'></i></button>";
        }
        if (is_array($delete)) {
            $url = $delete[0] ?? '';
            $header = $delete[1] ?? '';
            $button .= "<button type='button' data-url='{$url}' action-type='delete' class='btn btn-secondary'><i class='fa fa-trash'></i></button>";
            // $button .= "<button type='button' data-url='{$url}' data-header='{$header}' class='btn btn-success'><i class='fa fa-check'></i></button>";
            // $button .= "<button type='button' data-url='{$url}' data-header='{$header}' class='btn btn-danger'><i class='fa fa-times'></i></button>";
        }
        if (is_array($comment)) {
            $url = $comment[0] ?? '';
            $header = $comment[1] ?? '';
            $size = $comment[2] ?? '';
            $button .= "<button type='button' data-url='{$url}' data-size='{$size}' data-title='{$header}' action-type='comment' class='btn btn-primary'><i class='fa fa-commenting'></i></button>";
        }
        if (is_array($approve)) {
            $url = $approve[0] ?? '';
            $header = $approve[1] ?? '';
            $button .= "<button type='button' data-url='{$url}' action-type='approve' class='btn btn-success'><i class='fa fa-check'></i></button>";
        }
        if (is_array($reject)) {
            $url = $reject[0] ?? '';
            $header = $reject[1] ?? '';
            $button .= "<button type='button' data-url='{$url}' action-type='reject' class='btn btn-danger'><i class='fa fa-times'></i></button>";
        }
        // <button type='button' class='btn btn-primary'>Left</button>
        // <button type='button' class='btn btn-primary'>Middle</button>
        // <button type='button' class='btn btn-primary'>Right</button>
        // </div>";
        return $button;
    }

    public static function decimal($number, $digit = 2)
    {
        return number_format((float) $number, $digit, ',', '.');
    }

    public static function customFormat($number)
    {
        $number = (string)$number;

        $number = str_replace(',', '.', $number);

        if (strpos($number, '.') !== false) {
            $decimalPart = substr(strrchr($number, '.'), 1);

            if (rtrim($decimalPart, '0') === '') {
                return (string)(int)$number;
            } else {
                $formatted = rtrim(rtrim($number, '0'), '.');
                return str_replace('.', ',', $formatted);
            }
        } else {
            return $number;
        }
    }

    public static function isDecimal($val = 0)
    {
        $x = str_replace('.', ',', self::customFormat($val));
        $y = explode(',', $x);
        $z = number_format($y[0], 0, ',', '.');
        $a = isset($y[1]) ? ',' . $y[1] : '';
        return $z . $a;
    }

    public static function checkbox(int $id)
    {
        return '<input type="checkbox" value="' . $id . '" class="checkbox-animated checkbox-list">';
    }

    public static function dateId(string $val)
    {
        $date = Carbon::parse($val);
        return $date->format('d/m/Y');
    }

    public static function status($idx)
    {
        $status = [__('Pending'), __('Approve'), __('Reject')];
        $badge = ['badge-info', 'badge-success', 'badge-danger'];
        return '<span class="badge rounded-pill ' . $badge[$idx] . '">' . $status[$idx] . '</span>';
    }
}
