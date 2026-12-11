<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\FlightStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Flight
 *
 * @property int $id
 * @property int|null $airline_id
 * @property int|null $departure_id
 * @property int|null $arrival_airport_id
 * @property string|null $flight_number
 * @property Carbon|null $departure_datetime
 * @property Carbon|null $arrival_datetime
 * @property float|null $price
 * @property int|null $capacity
 * @property int|null $status
 *
 * @property Airline|null $airline
 * @property Airport|null $airport
 * @property Collection|Booking[] $booking
 *
 * @package App\Models
 */
class Flight extends Model
{
	protected $table = 'flights';
	public $timestamps = false;

	protected $casts = [
		'airline_id' => 'int',
		'departure_id' => 'int',
		'arrival_airport_id' => 'int',
		'departure_datetime' => 'datetime',
		'arrival_datetime' => 'datetime',
		'price' => 'float',
		'capacity' => 'int',
		'status' => FlightStatus::class,
	];

	protected $fillable = [
		'airline_id',
		'departure_id',
		'arrival_airport_id',
		'flight_number',
		'departure_datetime',
		'arrival_datetime',
		'price',
		'capacity',
		'status'
	];

    /**
     * @return BelongsTo
     */
    public function airline():BelongsTo
	{
		return $this->belongsTo(Airline::class);
	}

    /**
     * @return BelongsTo
     */
    public function departureAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'departure_id');
    }

    /**
     * @return BelongsTo
     */
    public function arrivalAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    /**
     * @return HasMany
     */
    public function bookings():HasMany
	{
		return $this->hasMany(Booking::class);
	}
}
