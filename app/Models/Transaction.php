<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['type','title','amount','date','note'];

    // Signed amount (+ আয়, - ব্যয়)
    public function getSignedAmountAttribute(): float {
        return $this->type === 'income' ? (float)$this->amount : -(float)$this->amount;
    }

    // Scopes (ফিল্টারের জন্য)
    public function scopeBetweenDates(Builder $q, $from=null, $to=null): Builder {
        if ($from) $q->whereDate('date','>=',$from);
        if ($to)   $q->whereDate('date','<=',$to);
        return $q;
    }
    public function scopeOfType(Builder $q, $type=null): Builder {
        if (in_array($type, ['income','expense'])) $q->where('type',$type);
        return $q;
    }
    public function scopeSearch(Builder $q, $term=null): Builder {
        if ($term) $q->where('title','like',"%{$term}%");
        return $q;
    }
}
