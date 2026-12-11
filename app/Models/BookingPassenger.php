<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class BookingPassenger
 *
 * @property int $id
 * @property int $booking_id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $national_code
 * @property string|null $passport_number
 * @property Carbon|null $birth_date
 *
 * @property Booking $booking
 *
 * @package App\Models
 */
class BookingPassenger extends Model
{
	protected $table = 'booking_passengers';
	public $timestamps = false;

	protected $casts = [
		'booking_id' => 'int',
		'birth_date' => 'datetime'
	];

	protected $fillable = [
		'booking_id',
		'first_name',
		'last_name',
		'national_code',
		'passport_number',
		'birth_date'
	];

    /**
     * @return BelongsTo
     */
    public function booking(): BelongsTo
	{
		return $this->belongsTo(Booking::class);
	}
}
