<?php

namespace Database\Seeders;

use App\Models\DataPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataPackagesTableSeeder extends Seeder
{
    public function run()
    {
        // Clear the table first
        DB::table('data_packages')->truncate();

        $packages = [
            // MTN Bundles
            [
                'network' => 'mtn',
                'name' => '1GB Bundle',
                'size' => '1 GB',
                'price' => 4.50,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 1,
                'description' => 'MTN 1GB Data Bundle'
            ],
            [
                'network' => 'mtn',
                'name' => '2GB Bundle',
                'size' => '2 GB',
                'price' => 9.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 2,
                'description' => 'MTN 2GB Data Bundle'
            ],
            [
                'network' => 'mtn',
                'name' => '3GB Bundle',
                'size' => '3 GB',
                'price' => 13.50,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 3,
                'description' => 'MTN 3GB Data Bundle'
            ],
            [
                'network' => 'mtn',
                'name' => '5GB Bundle',
                'size' => '5 GB',
                'price' => 22.50,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 4,
                'description' => 'MTN 5GB Data Bundle'
            ],
            [
                'network' => 'mtn',
                'name' => '10GB Bundle',
                'size' => '10 GB',
                'price' => 42.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 5,
                'description' => 'MTN 10GB Data Bundle'
            ],
            [
                'network' => 'mtn',
                'name' => '15GB Bundle',
                'size' => '15 GB',
                'price' => 63.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 6,
                'description' => 'MTN 15GB Data Bundle'
            ],
            [
                'network' => 'mtn',
                'name' => '20GB Bundle',
                'size' => '20 GB',
                'price' => 82.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 7,
                'description' => 'MTN 20GB Data Bundle'
            ],
            
            // Telecel Bundles
            [
                'network' => 'telecel',
                'name' => '5GB Bundle',
                'size' => '5 GB',
                'price' => 21.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 1,
                'description' => 'Telecel 5GB Data Bundle'
            ],
            [
                'network' => 'telecel',
                'name' => '10GB Bundle',
                'size' => '10 GB',
                'price' => 40.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 2,
                'description' => 'Telecel 10GB Data Bundle'
            ],
            [
                'network' => 'telecel',
                'name' => '20GB Bundle',
                'size' => '20 GB',
                'price' => 78.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 3,
                'description' => 'Telecel 20GB Data Bundle'
            ],
            [
                'network' => 'telecel',
                'name' => '30GB Bundle',
                'size' => '30 GB',
                'price' => 112.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 4,
                'description' => 'Telecel 30GB Data Bundle'
            ],
            
            // Airtel BigTime Bundles
            [
                'network' => 'airtel-bigtime',
                'name' => '20GB BigTime',
                'size' => '20 GB',
                'price' => 58.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 1,
                'description' => 'Airtel 20GB BigTime Bundle'
            ],
            [
                'network' => 'airtel-bigtime',
                'name' => '30GB BigTime',
                'size' => '30 GB',
                'price' => 75.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 2,
                'description' => 'Airtel 30GB BigTime Bundle'
            ],
            [
                'network' => 'airtel-bigtime',
                'name' => '50GB BigTime',
                'size' => '50 GB',
                'price' => 100.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 3,
                'description' => 'Airtel 50GB BigTime Bundle'
            ],
            [
                'network' => 'airtel-bigtime',
                'name' => '100GB BigTime',
                'size' => '100 GB',
                'price' => 170.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 4,
                'description' => 'Airtel 100GB BigTime Bundle'
            ],
            
            // Airtel iShare Bundles
            [
                'network' => 'airtel-ishare',
                'name' => '2GB iShare',
                'size' => '2 GB',
                'price' => 8.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 1,
                'description' => 'Airtel 2GB iShare Bundle'
            ],
            [
                'network' => 'airtel-ishare',
                'name' => '5GB iShare',
                'size' => '5 GB',
                'price' => 21.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 2,
                'description' => 'Airtel 5GB iShare Bundle'
            ],
            [
                'network' => 'airtel-ishare',
                'name' => '10GB iShare',
                'size' => '10 GB',
                'price' => 38.50,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 3,
                'description' => 'Airtel 10GB iShare Bundle'
            ],
            [
                'network' => 'airtel-ishare',
                'name' => '15GB iShare',
                'size' => '15 GB',
                'price' => 57.00,
                'delivery_time' => '5-30 minutes',
                'is_active' => true,
                'sort_order' => 4,
                'description' => 'Airtel 15GB iShare Bundle'
            ],
        ];

        foreach ($packages as $package) {
            DataPackage::create($package);
        }

        $this->command->info('✅ Data packages seeded successfully!');
        $this->command->info('📊 Total packages created: ' . count($packages));
        $this->command->info('📱 Networks: MTN (' . collect($packages)->where('network', 'mtn')->count() . '), ' .
                           'Telecel (' . collect($packages)->where('network', 'telecel')->count() . '), ' .
                           'Airtel BigTime (' . collect($packages)->where('network', 'airtel-bigtime')->count() . '), ' .
                           'Airtel iShare (' . collect($packages)->where('network', 'airtel-ishare')->count() . ')');
    }
}