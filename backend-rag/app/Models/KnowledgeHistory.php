<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KnowledgeHistory extends Model
{
    use HasFactory;
    public $timestamps = false; 
    protected $fillable = ['knowledge_id', 'action', 'user_id', 'timestamp'];
}
