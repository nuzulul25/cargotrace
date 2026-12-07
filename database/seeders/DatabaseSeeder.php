<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. DATA PENGGUNA
        // ==========================================

        User::firstOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Logistics Operator',
                'password' => Hash::make('password123'),
                'role' => 'operator',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@cargotrace.com'],
            [
                'name' => 'Global Shipping Customer',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]
        );

        // ==========================================
        // 2. PERUSAHAAN PELAYARAN INTERNASIONAL
        // ==========================================

        $carrierData = [
            [
                'code' => 'MAERSK-01',
                'name' => 'Maersk Line',
                'contact_number' => '+45 3363 3363',
                'status' => 'ACTIVE',
            ],
            [
                'code' => 'MSC-02',
                'name' => 'Mediterranean Shipping Company (MSC)',
                'contact_number' => '+41 22 703 8888',
                'status' => 'ACTIVE',
            ],
            [
                'code' => 'CMACGM-03',
                'name' => 'CMA CGM',
                'contact_number' => '+33 4 88 91 90 00',
                'status' => 'ACTIVE',
            ],
            [
                'code' => 'HAPAG-04',
                'name' => 'Hapag-Lloyd',
                'contact_number' => '+49 40 3001 0',
                'status' => 'ACTIVE',
            ],
            [
                'code' => 'COSCO-05',
                'name' => 'COSCO Shipping',
                'contact_number' => '+86 21 6596 6666',
                'status' => 'ACTIVE',
            ],
            [
                'code' => 'EVERGREEN-06',
                'name' => 'Evergreen Marine',
                'contact_number' => '+886 2 2505 7766',
                'status' => 'ACTIVE',
            ],
        ];

        $carriers = [];

        foreach ($carrierData as $data) {
            $carriers[$data['code']] = Carrier::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }

        // ==========================================
        // 3. PELABUHAN INTERNASIONAL
        // ==========================================

        $portData = [
            [
                'name' => 'Port of Singapore',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2644,
                'longitude' => 103.8400,
            ],
            [
                'name' => 'Port of Shanghai',
                'city' => 'Shanghai',
                'country' => 'China',
                'latitude' => 31.2304,
                'longitude' => 121.4737,
            ],
            [
                'name' => 'Port of Rotterdam',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9244,
                'longitude' => 4.4777,
            ],
            [
                'name' => 'Port of Los Angeles',
                'city' => 'Los Angeles',
                'country' => 'United States',
                'latitude' => 33.7405,
                'longitude' => -118.2720,
            ],
            [
                'name' => 'Port of Hamburg',
                'city' => 'Hamburg',
                'country' => 'Germany',
                'latitude' => 53.5461,
                'longitude' => 9.9661,
            ],
            [
                'name' => 'Port of New York and New Jersey',
                'city' => 'New York',
                'country' => 'United States',
                'latitude' => 40.6840,
                'longitude' => -74.1453,
            ],
            [
                'name' => 'Port of Tokyo',
                'city' => 'Tokyo',
                'country' => 'Japan',
                'latitude' => 35.6175,
                'longitude' => 139.7790,
            ],
            [
                'name' => 'Port of Sydney',
                'city' => 'Sydney',
                'country' => 'Australia',
                'latitude' => -33.8568,
                'longitude' => 151.2153,
            ],
            [
                'name' => 'Port of Tanjung Priok',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1018,
                'longitude' => 106.8824,
            ],
            [
                'name' => 'Port of Jebel Ali',
                'city' => 'Dubai',
                'country' => 'United Arab Emirates',
                'latitude' => 24.9857,
                'longitude' => 55.0273,
            ],
            [
                'name' => 'Port of Santos',
                'city' => 'Santos',
                'country' => 'Brazil',
                'latitude' => -23.9608,
                'longitude' => -46.3336,
            ],
            [
                'name' => 'Port of Lisbon',
                'city' => 'Lisbon',
                'country' => 'Portugal',
                'latitude' => 38.7223,
                'longitude' => -9.1393,
            ],
            [
                'name' => 'Port of Busan',
                'city' => 'Busan',
                'country' => 'South Korea',
                'latitude' => 35.1028,
                'longitude' => 129.0403,
            ],
            [
                'name' => 'Port of Durban',
                'city' => 'Durban',
                'country' => 'South Africa',
                'latitude' => -29.8719,
                'longitude' => 31.0470,
            ],
            [
                'name' => 'Port of Mumbai',
                'city' => 'Mumbai',
                'country' => 'India',
                'latitude' => 18.9388,
                'longitude' => 72.8354,
            ],
            [
                'name' => 'Port of Felixstowe',
                'city' => 'Felixstowe',
                'country' => 'United Kingdom',
                'latitude' => 51.9550,
                'longitude' => 1.3090,
            ],
            [
                'name' => 'Port of Vancouver',
                'city' => 'Vancouver',
                'country' => 'Canada',
                'latitude' => 49.2827,
                'longitude' => -123.1207,
            ],
            [
                'name' => 'Port of Piraeus',
                'city' => 'Piraeus',
                'country' => 'Greece',
                'latitude' => 37.9420,
                'longitude' => 23.6460,
            ],
            [
                'name' => 'Port of Yokohama',
                'city' => 'Yokohama',
                'country' => 'Japan',
                'latitude' => 35.4437,
                'longitude' => 139.6380,
            ],
            [
                'name' => 'Port of Tanjung Perak',
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'latitude' => -7.2000,
                'longitude' => 112.7333,
            ],
        ];

        $ports = [];

        foreach ($portData as $data) {
            $ports[$data['name']] = Location::updateOrCreate(
                ['name' => $data['name']],
                [
                    'city' => $data['city'],
                    'country' => $data['country'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                ]
            );
        }

        // ==========================================
        // 4. DATA CONTOH PENGIRIMAN INTERNASIONAL
        // ==========================================

        $shipmentData = [
            [
                'number' => 'CT-2026-0001',
                'origin' => 'Port of Singapore',
                'destination' => 'Port of Rotterdam',
                'carrier' => 'MAERSK-01',
                'cargo' => 'Electronics',
                'weight' => 1500.50,
                'volume' => 25.00,
                'status' => 'IN_TRANSIT',
                'days_departure' => 2,
                'days_arrival' => 18,
            ],
            [
                'number' => 'CT-2026-0002',
                'origin' => 'Port of Shanghai',
                'destination' => 'Port of Los Angeles',
                'carrier' => 'MSC-02',
                'cargo' => 'Furniture',
                'weight' => 850.00,
                'volume' => 18.50,
                'status' => 'BOOKED',
                'days_departure' => 1,
                'days_arrival' => 16,
            ],
            [
                'number' => 'CT-2026-0003',
                'origin' => 'Port of Hamburg',
                'destination' => 'Port of New York and New Jersey',
                'carrier' => 'HAPAG-04',
                'cargo' => 'Textile',
                'weight' => 620.75,
                'volume' => 12.00,
                'status' => 'IN_TRANSIT',
                'days_departure' => 3,
                'days_arrival' => 12,
            ],
            [
                'number' => 'CT-2026-0004',
                'origin' => 'Port of Tokyo',
                'destination' => 'Port of Sydney',
                'carrier' => 'EVERGREEN-06',
                'cargo' => 'Food Products',
                'weight' => 1200.00,
                'volume' => 20.00,
                'status' => 'PICKED_UP',
                'days_departure' => 1,
                'days_arrival' => 10,
            ],
            [
                'number' => 'CT-2026-0005',
                'origin' => 'Port of Tanjung Priok',
                'destination' => 'Port of Jebel Ali',
                'carrier' => 'CMACGM-03',
                'cargo' => 'Automotive Parts',
                'weight' => 950.25,
                'volume' => 15.75,
                'status' => 'DELIVERED',
                'days_departure' => 25,
                'days_arrival' => 1,
            ],
            [
                'number' => 'CT-2026-0006',
                'origin' => 'Port of Santos',
                'destination' => 'Port of Lisbon',
                'carrier' => 'MSC-02',
                'cargo' => 'Medical Equipment',
                'weight' => 430.00,
                'volume' => 8.50,
                'status' => 'IN_TRANSIT',
                'days_departure' => 4,
                'days_arrival' => 14,
            ],
            [
                'number' => 'CT-2026-0007',
                'origin' => 'Port of Busan',
                'destination' => 'Port of Singapore',
                'carrier' => 'COSCO-05',
                'cargo' => 'Building Materials',
                'weight' => 2300.00,
                'volume' => 30.00,
                'status' => 'BOOKED',
                'days_departure' => 1,
                'days_arrival' => 7,
            ],
            [
                'number' => 'CT-2026-0008',
                'origin' => 'Port of Durban',
                'destination' => 'Port of Mumbai',
                'carrier' => 'MAERSK-01',
                'cargo' => 'Clothing',
                'weight' => 540.50,
                'volume' => 11.25,
                'status' => 'CREATED',
                'days_departure' => 3,
                'days_arrival' => 12,
            ],
            [
                'number' => 'CT-2026-0009',
                'origin' => 'Port of Felixstowe',
                'destination' => 'Port of Vancouver',
                'carrier' => 'HAPAG-04',
                'cargo' => 'Office Supplies',
                'weight' => 310.00,
                'volume' => 6.00,
                'status' => 'PICKED_UP',
                'days_departure' => 2,
                'days_arrival' => 17,
            ],
            [
                'number' => 'CT-2026-0010',
                'origin' => 'Port of Piraeus',
                'destination' => 'Port of Yokohama',
                'carrier' => 'EVERGREEN-06',
                'cargo' => 'Industrial Machinery',
                'weight' => 3100.75,
                'volume' => 42.00,
                'status' => 'IN_TRANSIT',
                'days_departure' => 5,
                'days_arrival' => 20,
            ],
        ];

        foreach ($shipmentData as $item) {
            $departure = now()->subDays($item['days_departure']);
            $arrival = now()->addDays($item['days_arrival']);

            Shipment::updateOrCreate(
                ['shipment_number' => $item['number']],
                [
                    'customer_id' => $customer->id,
                    'carrier_id' => $carriers[$item['carrier']]->id,
                    'origin_id' => $ports[$item['origin']]->id,
                    'destination_id' => $ports[$item['destination']]->id,
                    'cargo_type' => $item['cargo'],
                    'weight' => $item['weight'],
                    'volume' => $item['volume'],
                    'expected_departure' => $departure,
                    'expected_arrival' => $arrival,
                    'estimated_arrival' => $arrival,
                    'current_status' => $item['status'],
                    'is_delayed' => false,
                ]
            );
        }
    }
}
