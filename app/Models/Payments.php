<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    use HasFactory;
    public static function insertPayment($user_id, $payment_id, $type, $phone, $amount){
        $new = new Payments();
        $new->user_id = $user_id;
        $new->payment_id = $payment_id;
        $new->type = $type;
        $new->phone = $phone;
        $new->amount = $amount;
        $new->save();
        return true;
    }
}
