<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Models\Role;

class MenuItem extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'icon',
        'content',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_menu_items',
            'menu_item_id',
            'role_id'
        );
    }

    public static function visibleTo(Admin $admin)
    {
        $roleIds = $admin->roles()->pluck('roles.id');

        return static::query()
            ->where('is_active', true)
            ->whereHas('roles', fn ($query) => $query->whereIn('roles.id', $roleIds))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();
    }
}
