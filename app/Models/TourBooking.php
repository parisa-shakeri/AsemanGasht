<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\TourBookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class TourBooking
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $tour_id
 * @property int|null $number_of_people
 * @property float|null $total_price
 * @property int|null $status
 * @property Carbon|null $created_at
 *
 * @property User|null $user
 * @property Tour|null $tour
 *
 * @package App\Models
 */
class TourBooking extends Model
{
	protected $table = 'tour_bookings';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'tour_id' => 'int',
		'number_of_people' => 'int',
		'total_price' => 'float',
		'status' => TourBookingStatus::class,
	];

	protected $fillable = [
		'user_id',
		'tour_id',
		'number_of_people',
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
    public function tour(): BelongsTo
	{
		return $this->belongsTo(Tour::class);
	}
}
