<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opiniao extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mensagem',
        'status',
        'resposta',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}