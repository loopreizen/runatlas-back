<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RelocateImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'relocate-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to relocate the images form libraries to media';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //TODO: Fetch all libraries
        //TODO: Fetch the files associated with them
        //TODO: Relocate them to their new homes

        return 0;
    }
}
