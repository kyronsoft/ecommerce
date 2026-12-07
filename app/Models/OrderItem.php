<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    use HasFactory;

    /** Estados de despacho de un ítem, en orden de avance. */
    public const FULFILLMENT_STATUSES = [
        'pending' => 'Pendiente',
        'preparing' => 'En preparación',
        'shipped' => 'Enviado',
        'delivered' => 'Entregado',
    ];

    protected $fillable = [
        'order_id', 'product_id', 'name', 'sku', 'quantity', 'unit_price', 'total',
        'fulfillment_status', 'tracking_note', 'fulfillment_updated_at',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
        'fulfillment_updated_at' => 'datetime',
    ];

    public function getFulfillmentLabelAttribute(): string
    {
        return self::FULFILLMENT_STATUSES[$this->fulfillment_status] ?? ucfirst((string) $this->fulfillment_status);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function saleCommission(): HasOne
    {
        return $this->hasOne(SaleCommission::class);
    }
}
