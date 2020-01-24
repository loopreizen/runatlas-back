<?php 

namespace App\Http\View\Composers\Site;

use App\Repositories\Bhr\WebProfileRepository;
use Illuminate\View\View;

class MasterComposer
{
	protected $webprofiles;

    /**
     * Create a new profile composer.
     *
     * @param  UserRepository  $users
     * @return void
     */
	public function __construct(WebProfileRepository $webprofiles)
	{
		$this->webprofiles = $webprofiles;
	}

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
	public function compose(View $view)
	{	
		$view->with('webprofile', $this->webprofiles->find(config('app.uuid')));
	}
}