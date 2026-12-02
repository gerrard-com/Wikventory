<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['inventory_id', 'admin_id', 'quantity', 'description', 'repair_action', 'status', 'maintenance_date'])]
class Maintenance extends Model
{
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
