<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\ServiceStatus;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Service
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $description
 * @property int|null $status
 * @property string|null $icon
 *
 * @package App\Models
 */
class Service extends Model
{
	protected $table = 'services';
	public $timestamps = false;

	protected $casts = [
		'status' => ServiceStatus::class,
	];

	protected $fillable = [
		'title',
		'description',
		'status',
		'icon'
	];
}
