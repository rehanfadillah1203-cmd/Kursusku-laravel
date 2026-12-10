<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    use HasFactory, Auditable;

    protected $fillable = ['name', 'email', 'phone', 'photo'];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    // Foto peserta, atau avatar default kalau belum ada
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
            . '<rect width="100" height="100" fill="#FFD93D"/>'
            . '<circle cx="50" cy="38" r="18" fill="#2B2106"/>'
            . '<path d="M14 92c0-22 16-34 36-34s36 12 36 34z" fill="#2B2106"/></svg>';

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}