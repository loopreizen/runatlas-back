<?php

namespace App\Console\Commands;

use App\IataData;
use Illuminate\Console\Command;

class InitIataData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'init:iata-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Build up the table for bas suppliers';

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
        // read suppliers from CSV in storage to Array
        $file = base_path("storage/app/documents/csv/IATA-Filtered-data.csv");
        $airports = csvToArray($file, ";");
        // put the correct values in the database
        foreach ($airports as $ap) {
            IataData::updateOrCreate(
                ['ident' => $ap['﻿ident']],
                [
                    'type' => $ap['type'], 
                    'name' => $ap['name'], 
                    'continent' => $ap['continent'], 
                    'iso_country' => $ap['iso_country'], 
                    'iso_region' => $ap['iso_region'], 
                    'municipality' => $ap['municipality'], 
                    'gps_code' => $ap['gps_code'], 
                    'local_code' => $ap['local_code'], 
                    'iata_code' => $ap['iata_code'], 
                    'coordinates' => $ap['coordinates']
                ]
            );
        }
        // remove file
        // unlink($file);
        return 0;
    }
}
