<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'asset_category_id','location_id','code','name','brand','model',
        'serial_number','purchase_year','status','notes'
    ];

    public function category() { 
        return $this->belongsTo(AssetCategory::class, 'asset_category_id'); 
    }

    public function location() { 
        return $this->belongsTo(Location::class); 
    }

    public function loans() {
        return $this->hasMany(Loan::class); 
    }

    public function activeLoan()
    {
        return $this->hasOne(Loan::class)->whereIn('status', ['APPROVED','BORROWED']);
    }
}
