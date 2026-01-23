<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\User;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agents = User::where('role', 'agent')->get();

        if ($agents->isEmpty()) {
            return;
        }

        $properties = [
            [
                'title' => 'Modern 3-Bedroom House in Karen',
                'description' => 'Spacious modern house with excellent finishes in a secure gated community.',
                'property_type' => 'house',
                'location' => 'Karen, Nairobi',
                'price' => 15000000,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'square_feet' => 3500,
                'amenities' => ['Swimming Pool', 'Garden', 'Garage', 'CCTV'],
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'title' => 'Luxury 4-Bedroom Apartment in Westlands',
                'description' => 'High-end apartment in prime Westlands location with modern amenities.',
                'property_type' => 'apartment',
                'location' => 'Westlands, Nairobi',
                'price' => 8500000,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'square_feet' => 2800,
                'amenities' => ['Gym', 'Balcony', 'Parking', 'Security'],
                'status' => 'available',
                'is_featured' => true,
            ],
            [
                'title' => '2-Bedroom Apartment in Kilimani',
                'description' => 'Cozy apartment perfect for young professionals in vibrant Kilimani.',
                'property_type' => 'apartment',
                'location' => 'Kilimani, Nairobi',
                'price' => 4500000,
                'bedrooms' => 2,
                'bathrooms' => 1,
                'square_feet' => 1200,
                'amenities' => ['Parking', 'Laundry', 'Common Area'],
                'status' => 'available',
                'is_featured' => false,
            ],
            [
                'title' => 'Commercial Space in Nairobi CBD',
                'description' => 'Prime commercial space perfect for office or retail business.',
                'property_type' => 'commercial',
                'location' => 'CBD, Nairobi',
                'price' => 25000000,
                'bedrooms' => 0,
                'bathrooms' => 2,
                'square_feet' => 5000,
                'amenities' => ['Parking', 'Conference Rooms', 'Kitchenette', 'WiFi'],
                'status' => 'available',
                'is_featured' => false,
            ],
            [
                'title' => 'Residential Land in Kitisuru',
                'description' => 'Prime residential plot in exclusive Kitisuru neighborhood.',
                'property_type' => 'land',
                'location' => 'Kitisuru, Nairobi',
                'price' => 12000000,
                'bedrooms' => 0,
                'bathrooms' => 0,
                'square_feet' => 8000,
                'amenities' => ['Corner Plot', 'Ready Title', 'Water', 'Electricity'],
                'status' => 'available',
                'is_featured' => false,
            ],
        ];

        foreach ($properties as $property) {
            Property::create([
                'user_id' => $agents->random()->id,
                ...$property,
            ]);
        }
    }
}
