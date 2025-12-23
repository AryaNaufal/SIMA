<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'asset_id','user_id','approved_by','start_at','end_at','borrowed_at','returned_at',
        'status','purpose','reject_reason'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function asset() { 
        return $this->belongsTo(Asset::class); 
    }
    
    public function user() { 
        return $this->belongsTo(User::class); 
    }

    public function approver() {
        return $this->belongsTo(User::class, 'approved_by'); 
    }

    public function logs() { 
        return $this->hasMany(LoanLog::class); 
    }

    public function getIsOverdueAttribute(): bool
    {
        return in_array($this->status, ['APPROVED','BORROWED'])
            && now()->greaterThan($this->end_at);
    }
}
