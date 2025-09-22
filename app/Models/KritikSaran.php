<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KritikSaran extends Model
{
    use HasFactory;
    protected $table = 'kritik_saran';
    protected $fillable = ['user_id', 'kritik', 'saran'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
