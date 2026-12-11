<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Airline
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $code
 * @property string|null $logo
 *
 * @property Collection|Flight[] $flights
 *
 * @package App\Models
 */
class Airline extends Model
{
	protected $table = 'airlines';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'code',
		'logo'
	];

    /**
     * @return HasMany
     */
    public function flights(): HasMany
    {
		return $this->hasMany(Flight::class);
	}
}
