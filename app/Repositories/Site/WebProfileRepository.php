<?php 

namespace App\Repositories\Site;

use App\WebProfile;

class WebProfileRepository
{
	protected $webprofile;

	public function __construct(WebProfile $webprofile)
	{
		$this->webprofile = $webprofile->find(config('app.uuid'));
	}

	public function all()
	{
		return $this->webprofile->all();
	}

	public function list()
	{
		return $this->webprofile->orderBy('type')->orderBy('name')->get();
	}

	public function get($get)
	{
		return $this->webprofile->get([$get]);
	}

	public function get_code()
	{
		return $this->webprofile->first(['code']);
	}

	public function find($uuid)
	{
		return $this->webprofile->find($uuid);
	}

	public function findByCleanname($cleanname)
	{
		return $this->webprofile->where('cleanname', $cleanname)->get();
	}

}