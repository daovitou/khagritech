<?php

namespace App\Models;

use App\Models\Concerns\HasStandardLifecycle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property int $row_no
 * @property string|null $product_id
 * @property string $inquiry_type
 * @property string $full_name
 * @property string $phone
 * @property string|null $email
 * @property string|null $company_or_farm
 * @property string|null $province
 * @property string $subject
 * @property string $message
 * @property string $status
 * @property string|null $admin_notes
 * @property string $locale
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Inquiry extends Model
{
    use HasStandardLifecycle;

    protected $fillable = [
        'row_no',
        'product_id',
        'inquiry_type',
        'full_name',
        'phone',
        'email',
        'company_or_farm',
        'province',
        'subject',
        'message',
        'status',
        'admin_notes',
        'locale',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'row_no' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
