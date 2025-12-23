<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanLog extends Model
{
    protected $fillable = [
        'loan_id',
        'action',
    ];

    public function loan() { 
        return $this->belongsTo(Loan::class); 
    }

    public function actor() { 
        return $this->belongsTo(User::class, 'actor_id'); 
    }
}
