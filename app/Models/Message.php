<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\MessageStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Message
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $description
 * @property int|null $status
 * @property Carbon|null $created_at
 *
 * @property User|null $user
 *
 * @package App\Models
 */
class Message extends Model
{
	protected $table = 'messages';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'status' => MessageStatus::class,
	];

	protected $fillable = [
		'user_id',
		'description',
		'status'
	];

    /**
     * @return BelongsTo
     */
    public function user():BelongsTo
	{
		return $this->belongsTo(User::class);
	}
}
