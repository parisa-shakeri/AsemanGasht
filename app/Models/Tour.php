<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\TourStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Tour
 *
 * @property int $id
 * @property string|null $departure
 * @property string|null $destination
 * @property int|null $status
 * @property string|null $title
 * @property string|null $description
 * @property string|null $image
 * @property float $price
 * @property int|null $capacity
 * @property Carbon|null $start_date
 * @property Carbon|null $end_date
 *
 * @property Collection|TourBooking[] $tour_bookings
 *
 * @package App\Models
 */
class Tour extends Model
{
	protected $table = 'tours';
	public $timestamps = false;

	protected $casts = [
		'status' => TourStatus::class,
		'price' => 'float',
		'capacity' => 'int',
		'start_date' => 'datetime',
		'end_date' => 'datetime'
	];

	protected $fillable = [
		'departure',
		'destination',
		'status',
		'title',
		'description',
		'image',
		'price',
		'capacity',
		'start_date',
		'end_date'
	];

    /**
     * @return HasMany
     */
    public function tour_Bookings(): HasMany
	{
		return $this->hasMany(TourBooking::class);
	}
}
