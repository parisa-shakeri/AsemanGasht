<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class User
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $national_code
 * @property string $passportnumber
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property int $role_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Role $role
 * @property Collection|Booking[] $booking
 * @property Collection|Message[] $messages
 * @property Collection|Role[] $roles
 * @property Collection|TourBooking[] $tour_bookings
 *
 * @package App\Models
 */
class User extends Authenticatable
{
	protected $table = 'users';

	protected $casts = [
		'role_id' => 'int'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'first_name',
		'last_name',
		'national_code',
		'passport_number',
		'email',
		'phone',
		'password',
		'role_id'
	];

    /**
     * @return BelongsTo
     */
    public function role(): BelongsTo
	{
		return $this->belongsTo(Role::class);
	}

    /**
     * @return HasMany
     */
    public function bookings():hasMany
	{
		return $this->hasMany(Booking::class);
	}

    /**
     * @return HasMany
     */
    public function messages(): HasMany
	{
		return $this->hasMany(Message::class);
	}

    /**
     * @return HasMany
     */
    public function roles(): HasMany
	{
		return $this->hasMany(Role::class, 'updated_by');
	}

    /**
     * @return HasMany
     */
    public function tour_Bookings(): HasMany
	{
		return $this->hasMany(TourBooking::class);
	}
}
