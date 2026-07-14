<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    public static function generateNumber()
    {
        $prefix = 'TRS/' . now()->format('Ym') . '/';

        $last = Transaction::where('number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $number = 1;

        if ($last) {
            $lastNumber = (int) substr($last->number, -5);
            $number = $lastNumber + 1;
        }

        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
