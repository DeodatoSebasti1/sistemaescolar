<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    /** @use HasFactory<\Database\Factories\AnnouncementFactory> */
    use HasFactory;

    public const AUDIENCES = [
        'all' => 'Todos',
        'admin' => 'Administração',
        'teacher' => 'Professores',
        'student' => 'Alunos',
        'guardian' => 'Encarregados',
    ];

    protected $fillable = [
        'title',
        'body',
        'audience',
        'user_id',
        'published_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
