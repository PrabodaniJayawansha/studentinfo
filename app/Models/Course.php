<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Course
 * 
 * @property int $id
 * @property string $course
 * @property string $desc
 * @property int $credits
 *
 * @package App\Models
 */
class Course extends Model
{
	protected $table = 'courses';
	public $timestamps = false;

	protected $casts = [
		'credits' => 'int'
	];

	protected $fillable = [
		'course',
		'desc',
		'credits'
	];
}
