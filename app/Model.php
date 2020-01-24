<?php 

namespace App;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Parent Model Class
 */
class Model extends Eloquent
{
	protected $guarded = [
		'id',
		'uuid',
		'user_id',
		'user_uuid',
		'company_id',
		'library_uuid',
		'webprofile_uuid'
	];

	protected $fillable = [
		'mail_send',
		'completed',
	];
}