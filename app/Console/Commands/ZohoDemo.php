<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use ZohoCrmSDK\Api\ZohoCrmApi;

class ZohoDemo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:zoho-demo';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Demonstrate Zoho CRM SDK features';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Fetching modules list from Zoho CRM...");
        try {
            $api = ZohoCrmApi::getInstance();
            $modules = $api->metaData()->modules()->request();
            foreach ($modules as $module) {
                $this->line(" - " . $module['api_name'] . " (" . $module['module_name'] . ")");
            }
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
        }
    }
}
