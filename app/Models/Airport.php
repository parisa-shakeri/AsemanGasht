<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Airport
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $code
 * @property string|null $city
 * @property string|null $country
 *
 * @property Collection|Flight[] $flights
 *
 * @package App\Models
 */
class Airport extends Model
{
	protected $table = 'airports';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'code',
		'city',
		'country'
	];


    /**
     * @return HasMany
     */
    public function departureFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'departure_id');
    }

    public function arrivalFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'arrival_airport_id');
    }
}
