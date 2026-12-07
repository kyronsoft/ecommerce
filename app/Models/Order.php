<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'user_id', 'number', 'status', 'subtotal', 'shipping', 'tax', 'total',
        'payment_method', 'shipping_address', 'notes'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'stock_deducted_at' => 'datetime',
    ];

    /** Etiquetas de estado del pedido que ve el cliente y el backoffice. */
    public const STATUS_LABELS = [
        'pending' => 'Pendiente de pago',
        'paid' => 'Pagado',
        'processing' => 'En preparación',
        'shipped' => 'Enviado',
        'completed' => 'Entregado',
        'cancelled' => 'Cancelado',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * Un pedido con pago aprobado o inventario descontado ya no admite cambios de productos ni montos.
     */
    public function isFinanciallyLocked(): bool
    {
        return $this->stock_deducted_at !== null
            || $this->paymentTransactions()->where('status', 'approved')->exists();
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function saleCommissions(): HasMany
    {
        return $this->hasMany(SaleCommission::class);
    }
}
