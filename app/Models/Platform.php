<?php

namespace App\Models;

use Database\Factories\PlatformFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'slug', 'logo', 'link'])]
class Platform extends Model
{
    /** @use HasFactory<PlatformFactory> */
    use HasFactory, SoftDeletes;

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->logo
            ? Storage::disk('public')->url($this->logo)
            : null);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
