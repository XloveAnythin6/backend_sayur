<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    public $timestamps = false; // Schema didn't specify timestamps, and I commented them out in migration (or implied). If I added them in migration, remove this.
    // Wait, in migration I DECIDED to OMIT them to match schema strictly. So $timestamps = false; is correct.
    // Re-verify migration: "I'll omit them...". So correct.

    protected $fillable = ['name', 'icon_path'];

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }
}
