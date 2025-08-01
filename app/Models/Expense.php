<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = ['bill_id', 'title', 'amount', 'paid_by'];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    // ❌ Remove this — it creates a confusing self-reference
    // public function paidExpenses()
    // {
    //     return $this->hasMany(Expense::class, 'paid_by');
    // }

    // ✅ Add this in Friend.php instead:
    // public function paidExpenses()
    // {
    //     return $this->hasMany(Expense::class, 'paid_by');
    // }

    public function paidBy()
    {
        return $this->belongsTo(Friend::class, 'paid_by');
    }

    public function sharedBy()
    {
        return $this->belongsToMany(Friend::class, 'expense_shares');
    }
}
