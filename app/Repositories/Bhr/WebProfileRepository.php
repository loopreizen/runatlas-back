<?php 

namespace App\Repositories\Bhr;

use App\WebProfile;

class WebProfileRepository
{
	protected $webprofile;

	public function __construct(WebProfile $webprofile)
	{
		$this->webprofile = $webprofile;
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

	public function find($uuid)
	{
		return $this->webprofile->find($uuid);
	}

	public function findByCleanname($cleanname)
	{
		return $this->webprofile->where('cleanname', $cleanname)->get();
	}

	public function fullDomains(){
		return $this->webprofile->where('type', 'full_domain')->get();
	}
}