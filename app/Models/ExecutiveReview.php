<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExecutiveReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_id',
        'executive_id',
        'action',
        'notes',
    ];

    public function research()
    {
        return $this->belongsTo(researche::class, 'research_id');
    }

    public function executive()
    {
        return $this->belongsTo(User::class, 'executive_id');
    }
    

}
