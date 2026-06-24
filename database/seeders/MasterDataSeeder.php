<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Source;
use App\Models\Status;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sources = ['Website', 'Facebook', 'Referral'];
        foreach ($sources as $source) {
            Source::firstOrCreate(['name' => $source]); 
        }

        $statuses = ['New', 'Contacted', 'Qualified', 'Converted', 'Lost'];
        foreach ($statuses as $status) {
            Status::firstOrCreate([
                'name' => $status
            ]);
        }
    }
}
