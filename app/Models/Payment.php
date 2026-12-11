<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\PaymentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Payment
 *
 * @property int $id
 * @property int|null $booking_id
 * @property float|null $amount
 * @property string|null $payment_method
 * @property string|null $transaction_code
 * @property int|null $status
 * @property Carbon|null $paid_at
 *
 * @property Booking|null $booking
 *
 * @package App\Models
 */
class Payment extends Model
{
	protected $table = 'payments';
	public $timestamps = false;

	protected $casts = [
		'booking_id' => 'int',
		'amount' => 'float',
		'status' => PaymentStatus::class,
		'paid_at' => 'datetime'
	];

	protected $fillable = [
		'booking_id',
		'amount',
		'payment_method',
		'transaction_code',
		'status',
		'paid_at'
	];

    /**
     * @return BelongsTo
     */
    public function booking():BelongsTo
	{
		return $this->belongsTo(Booking::class);
	}
}
