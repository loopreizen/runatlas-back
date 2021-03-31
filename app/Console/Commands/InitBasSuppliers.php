<?php

namespace App\Console\Commands;

use App\BasSupplier;
use Illuminate\Console\Command;

class InitBasSuppliers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'init:bas-suppliers';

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
        $file = base_path("storage/app/documents/csv/suppliers.csv");
        $suppliers = $this->csvToArray($file, "\t");
        // put the correct values in the database
        foreach($suppliers as $sup)
        {
            BasSupplier::updateOrCreate(
                ['code' => $sup['Code']],
                ['brand' => $sup['Merk'],'name' => $sup['Leverancier']]
            );
        }
        // remove file
        // unlink($file);
        return 0;
    }

    private function csvToArray($filename = "", $delimiter = ",") : ?array
    {
        if(!file_exists($filename) || !is_readable($filename)){
            echo "$filename not found.. Did you upload it to the server?";
            return false;
        }

        $header = null;
        $data = array();
        if(($handle = fopen($filename, 'r')) !== false)
        {
            while(($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if(!$header)
                    $header = $row;
                else
                    $data[] = array_combine($header, $row);
            }
            fclose($handle);
        }

        return $data;
    }
}
