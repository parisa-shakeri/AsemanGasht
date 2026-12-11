<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\IsAdminStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Role
 *
 * @property int $id
 * @property string|null $name
 * @property int|null $is_admin
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $updated_by
 *
 * @property User|null $user
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Role extends Model
{
	use SoftDeletes;
	protected $table = 'roles';

	protected $casts = [
		'is_admin' => IsAdminStatus::class,
		'updated_by' => 'int'
	];

	protected $fillable = [
		'name',
		'is_admin',
		'updated_by'
	];

    /**
     * @return BelongsTo
     */
    public function user():BelongsTo
	{
		return $this->belongsTo(User::class, 'updated_by');
	}

    /**
     * @return HasMany
     */
    public function users():HasMany
	{
		return $this->hasMany(User::class);
	}
}
