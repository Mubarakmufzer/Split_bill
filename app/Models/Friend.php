<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    use HasFactory;
    protected $fillable = ['name'];
    public function bill() {
    return $this->belongsTo(Bill::class);
}
public function paidExpenses() {
    return $this->hasMany(Expense::class, 'paid_by');
}
public function shares() {
    return $this->belongsToMany(Expense::class, 'expense_shares');
}

}
