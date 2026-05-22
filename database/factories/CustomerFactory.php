<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companies = [
            'PT Sumber Makmur', 'Indo Retail Corp', 'Mega Logistik CV', 'Sentra Elektronik',
            'CV Abadi Sentosa', 'PT Maju Bersama', 'CV Karya Mandiri', 'PT Global Trans',
            'PT Indah Logistik', 'CV Sinar Jaya', 'PT Sejahtera Abadi', 'PT Prima Nusantara'
        ];

        $jabodetabekLocations = [
            ['city' => 'Jakarta Pusat', 'province' => 'DKI Jakarta', 'lat' => -6.1805, 'lng' => 106.8284, 'address' => 'Jl. Kebon Sirih No. 12, Senen'],
            ['city' => 'Bekasi', 'province' => 'Jawa Barat', 'lat' => -6.2282, 'lng' => 106.9893, 'address' => 'Jl. Ahmad Yani No. 45, Bekasi Barat'],
            ['city' => 'Bogor', 'province' => 'Jawa Barat', 'lat' => -6.5944, 'lng' => 106.7892, 'address' => 'Jl. Pajajaran No. 88, Bogor Tengah'],
            ['city' => 'Tangerang Selatan', 'province' => 'Banten', 'lat' => -6.1724, 'lng' => 106.6302, 'address' => 'Jl. Letnan Sutopo, Serpong'],
            ['city' => 'Depok', 'province' => 'Jawa Barat', 'lat' => -6.4025, 'lng' => 106.8188, 'address' => 'Jl. Margonda Raya No. 100, Cimanggis'],
            ['city' => 'Jakarta Barat', 'province' => 'DKI Jakarta', 'lat' => -6.1683, 'lng' => 106.7588, 'address' => 'Jl. Daan Mogot No. 56, Grogol'],
            ['city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'lat' => -6.2701, 'lng' => 106.8077, 'address' => 'Jl. Fatmawati No. 8, Cilandak'],
            ['city' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'lat' => -6.2250, 'lng' => 106.9000, 'address' => 'Jl. Pemuda No. 24, Rawamangun'],
            ['city' => 'Tangerang', 'province' => 'Banten', 'lat' => -6.1783, 'lng' => 106.6300, 'address' => 'Jl. Jend. Sudirman No. 15, Cikokol'],
        ];

        $location = fake()->randomElement($jabodetabekLocations);

        // Add a slight random offset to coordinates so customers aren't exactly on top of each other
        $latOffset = (rand(-100, 100) / 10000);
        $lngOffset = (rand(-100, 100) / 10000);

        return [
            'name' => fake()->randomElement($companies) . ' ' . fake()->companySuffix(),
            'phone' => '08' . fake()->numerify('##########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => $location['address'] . ' No. ' . rand(1, 150),
            'city' => $location['city'],
            'province' => $location['province'],
            'postal_code' => fake()->postcode(),
            'latitude' => $location['lat'] + $latOffset,
            'longitude' => $location['lng'] + $lngOffset,
            'contact_person' => fake()->name(),
            'notes' => fake()->optional(0.3)->sentence(),
            'is_active' => true,
        ];
    }
}
