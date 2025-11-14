<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Color;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@lkcar.com'],
            [
                'name' => 'Administrador LKCar',
                'password' => Hash::make('lkcar123'),
            ],
        );

        $brands = collect([
            ['name' => 'Ford', 'logo_url' => 'https://logodownload.org/wp-content/uploads/2014/02/ford-logo-4.png'],
            ['name' => 'Chevrolet', 'logo_url' => 'https://logodownload.org/wp-content/uploads/2014/02/chevrolet-logo-1.png'],
            ['name' => 'Toyota', 'logo_url' => 'https://logodownload.org/wp-content/uploads/2014/10/toyota-logo-0.png'],
        ])->mapWithKeys(fn ($data) => [ $data['name'] => Brand::firstOrCreate(['name' => $data['name']], $data)->id ]);

        $colors = collect([
            ['name' => 'Branco Pérola', 'hex_code' => '#f3f4f6'],
            ['name' => 'Preto Ônix', 'hex_code' => '#0e0e11'],
            ['name' => 'Vermelho Rubi', 'hex_code' => '#8a0303'],
            ['name' => 'Azul Metálico', 'hex_code' => '#0c3a63'],
            ['name' => 'Cinza Steel', 'hex_code' => '#6c757d'],
        ])->mapWithKeys(fn ($data) => [ $data['name'] => Color::firstOrCreate(['name' => $data['name']], $data)->id ]);

        $modelDefinitions = [
            'Ford' => [
                ['name' => 'Bronco Sport', 'segment' => 'SUV'],
                ['name' => 'Maverick', 'segment' => 'Pickup'],
                ['name' => 'Mustang Mach 1', 'segment' => 'Coupé'],
            ],
            'Chevrolet' => [
                ['name' => 'Tracker RS', 'segment' => 'SUV'],
                ['name' => 'S10 High Country', 'segment' => 'Pickup'],
            ],
            'Toyota' => [
                ['name' => 'Corolla Altis', 'segment' => 'Sedã'],
                ['name' => 'Hilux GR-Sport', 'segment' => 'Pickup'],
            ],
        ];

        $models = collect();
        foreach ($modelDefinitions as $brandName => $items) {
            foreach ($items as $item) {
                $models->put(
                    $item['name'],
                    CarModel::firstOrCreate(
                        ['name' => $item['name'], 'brand_id' => $brands[$brandName]],
                        ['segment' => $item['segment']],
                    )->id
                );
            }
        }

        $vehicles = [
            [
                'brand' => 'Ford',
                'model' => 'Bronco Sport',
                'color' => 'Azul Metálico',
                'version' => 'Wildtrak 2.0',
                'year' => 2023,
                'mileage' => 12000,
                'price' => 289900,
                'doors' => 4,
                'transmission' => 'Automática',
                'fuel_type' => 'Gasolina',
                'description' => 'SUV premium com pacote off-road completo, teto solar panorâmico e assistentes de condução.',
                'features' => ['Tração 4x4 inteligente', 'Piloto automático adaptativo', 'Som Bang & Olufsen', 'Bancos em couro ventilados'],
                'photos' => [
                    'https://images.pexels.com/photos/112460/pexels-photo-112460.jpeg',
                    'https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg',
                    'https://images.pexels.com/photos/210019/pexels-photo-210019.jpeg',
                ],
            ],
            [
                'brand' => 'Chevrolet',
                'model' => 'S10 High Country',
                'color' => 'Branco Pérola',
                'version' => '2.8 Turbo Diesel',
                'year' => 2022,
                'mileage' => 35000,
                'price' => 249500,
                'doors' => 4,
                'transmission' => 'Automática',
                'fuel_type' => 'Diesel',
                'description' => 'Picape completa com pacote tecnológico, multimídia MyLink e assistente de descida.',
                'features' => ['Rack de teto', 'Alerta de colisão frontal', 'Monitoramento de pressão dos pneus'],
                'photos' => [
                    'https://images.pexels.com/photos/112460/pexels-photo-112460.jpeg',
                    'https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg',
                    'https://images.pexels.com/photos/210019/pexels-photo-210019.jpeg',
                ],
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Hilux GR-Sport',
                'color' => 'Preto Ônix',
                'version' => '4x4 2.8',
                'year' => 2024,
                'mileage' => 5000,
                'price' => 339900,
                'doors' => 4,
                'transmission' => 'Automática',
                'fuel_type' => 'Diesel',
                'description' => 'Edição esportiva preparada pela Gazoo Racing, suspensão reforçada e visual exclusivo.',
                'features' => ['Bancos esportivos', 'Controle de descida', 'Modo de condução Sport'],
                'photos' => [
                    'https://images.pexels.com/photos/112460/pexels-photo-112460.jpeg',
                    'https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg',
                    'https://images.pexels.com/photos/210019/pexels-photo-210019.jpeg',
                ],
            ],
        ];

        foreach ($vehicles as $item) {
            $vehicle = Vehicle::create([
                'brand_id' => $brands[$item['brand']],
                'car_model_id' => $models[$item['model']],
                'color_id' => $colors[$item['color']],
                'version' => $item['version'],
                'year' => $item['year'],
                'mileage' => $item['mileage'],
                'price' => $item['price'],
                'main_photo_url' => $item['photos'][0],
                'description' => $item['description'],
                'doors' => $item['doors'],
                'transmission' => $item['transmission'],
                'fuel_type' => $item['fuel_type'],
                'features' => $item['features'],
                'is_published' => true,
            ]);

            $vehicle->photos()->createMany(
                collect($item['photos'])->map(fn ($url, $index) => [
                    'url' => $url,
                    'display_order' => $index + 1,
                    'is_primary' => $index === 0,
                ])->all()
            );
        }
    }
}
