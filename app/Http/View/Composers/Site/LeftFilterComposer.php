<?php 

namespace App\Http\View\Composers\Site;

use App\Repositories\Site\DestinationRepository;
use Illuminate\View\View;

class LeftFilterComposer
{
	protected $countries;

    /**
     * Create a new profile composer.
     *
     * @param  UserRepository  $users
     * @return void
     */
	public function __construct(DestinationRepository $destinations)
	{
		$this->destinations = $destinations;
	}

    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
	public function compose(View $view)
	{	
		$view->with('countries', $this->destinations->countries());
        $view->with('destinations', $this->destinations);
	}
}