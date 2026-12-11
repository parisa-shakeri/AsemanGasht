<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Booking
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $flight_id
 * @property string|null $booking_code
 * @property float|null $total_price
 * @property int|null $status
 * @property Carbon|null $created_at
 *
 * @property User|null $user
 * @property Flight|null $flight
 * @property Collection|BookingPassenger[] $booking_passengers
 * @property Collection|Payment[] $payments
 *
 * @package App\Models
 */
class Booking extends Model
{
	protected $table = 'bookings';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'flight_id' => 'int',
		'total_price' => 'float',
		'status' => BookingStatus::class,
	];

	protected $fillable = [
		'user_id',
		'flight_id',
		'booking_code',
		'total_price',
		'status'
	];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

    /**
     * @return BelongsTo
     */
    public function flight():BelongsTo
	{
		return $this->belongsTo(Flight::class);
	}

    /**
     * @return HasMany
     */
    public function bookingPassengers(): HasMany
	{
		return $this->hasMany(BookingPassenger::class);
	}

    /**
     * @return HasMany
     */
    public function payments(): HasMany
	{
		return $this->hasMany(Payment::class);
	}
}
