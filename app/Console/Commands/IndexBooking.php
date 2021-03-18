<?php

namespace App\Console\Commands;

use Config;
use Illuminate\Console\Command;
use TeamTNT\TNTSearch\TNTSearch;

class IndexBooking extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'index:booking';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Index the booking table';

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
        $tntsearch = new TNTSearch();
        $indexer = $tntsearch->createIndex('booking.index');
        $indexer->query('SELECT id, first_name, last_name FROM booking_cores;');
        $indexer->run();
    }
}
