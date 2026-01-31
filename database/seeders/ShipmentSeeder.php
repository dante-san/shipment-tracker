<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Shipment;
use App\Models\StatusLog;

class ShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 50 shipments
        $shipments = Shipment::factory(50)->create();

        foreach ($shipments as $shipment) {
            // Every shipment starts with a "Pending" log
            StatusLog::create([
                'shipment_id' => $shipment->id,
                'status'      => 'Pending',
                'location'    => 'Warehouse - Origin',
                'created_at'  => $shipment->created_at,
                'updated_at'  => $shipment->created_at,
            ]);

            // If the shipment moved past Pending, add an "In Transit" log
            if (in_array($shipment->status, ['In Transit', 'Delivered'])) {
                $transitTime = $shipment->created_at->addHours(rand(2, 24));
                StatusLog::create([
                    'shipment_id' => $shipment->id,
                    'status'      => 'In Transit',
                    'location'    => $shipment->destination_city . ' - Distribution Center',
                    'created_at'  => $transitTime,
                    'updated_at'  => $transitTime,
                ]);
            }

            // If delivered, add the final log
            if ($shipment->status === 'Delivered') {
                $deliveredTime = $shipment->created_at->addHours(rand(30, 72));
                StatusLog::create([
                    'shipment_id' => $shipment->id,
                    'status'      => 'Delivered',
                    'location'    => $shipment->destination_city . ' - Delivered to Receiver',
                    'created_at'  => $deliveredTime,
                    'updated_at'  => $deliveredTime,
                ]);
            }
        }

        $this->command->info('Seeded 50 shipments with status logs.');
    }
}
