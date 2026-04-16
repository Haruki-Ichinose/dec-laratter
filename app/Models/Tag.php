<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function tweets()
    {
        return $this->belongsToMany(Tweet::class)->withTimestamps();
    }

    public static function firstOrCreateByName(string $name): self
    {
        $normalizedName = trim($name);
        $slug = Str::slug($normalizedName);

        if ($slug === '') {
            $slug = Str::slug(Str::ascii($normalizedName));
        }

        if ($slug === '') {
            $slug = md5($normalizedName);
        }

        return self::firstOrCreate(
            ['slug' => $slug],
            ['name' => $normalizedName]
        );
    }
}
