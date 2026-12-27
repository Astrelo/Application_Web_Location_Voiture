<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
Car::truncate();
\Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $cars = [
            // FEATURED (carousel)
            ['brand'=>'Rolls-Royce','model'=>'Boat Tail','year'=>2023,'transmission'=>'automatic','fuel'=>'petrol','seats'=>4,'price_per_day'=>1600,'deposit'=>5000,'horsepower'=>563,'category'=>'luxury','acceleration'=>5.3,'drive_type'=>'RWD','available'=>true,'featured'=>true,'description'=>'The pinnacle of bespoke luxury.','image'=>'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=400&h=300&fit=crop&q=80'],
            ['brand'=>'Bentley','model'=>'Mulsanne','year'=>2023,'transmission'=>'automatic','fuel'=>'petrol','seats'=>4,'price_per_day'=>1200,'deposit'=>4000,'horsepower'=>505,'category'=>'luxury','acceleration'=>4.9,'drive_type'=>'RWD','available'=>true,'featured'=>true,'description'=>'Handcrafted British luxury.','image'=>'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=400&h=300&fit=crop&q=80'],
            ['brand'=>'Lamborghini','model'=>'Urus','year'=>2023,'transmission'=>'automatic','fuel'=>'petrol','seats'=>5,'price_per_day'=>950,'deposit'=>3000,'horsepower'=>641,'category'=>'suv','acceleration'=>3.6,'drive_type'=>'AWD','available'=>true,'featured'=>true,'description'=>'The Super SUV.','image'=>'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=400&h=300&fit=crop&q=80'],

            // SHOWCASE (sport)
            ['brand'=>'Porsche','model'=>'911 GT2 RS','year'=>2023,'transmission'=>'automatic','fuel'=>'petrol','seats'=>2,'price_per_day'=>800,'deposit'=>3000,'horsepower'=>700,'category'=>'sport','acceleration'=>2.8,'drive_type'=>'RWD','available'=>true,'featured'=>false,'description'=>'The most powerful 911.','image'=>'https://images.unsplash.com/photo-1580274455191-1c62238fa1c3?w=800&h=500&fit=crop&q=80'],
            ['brand'=>'Ferrari','model'=>'SF90 Stradale','year'=>2023,'transmission'=>'automatic','fuel'=>'hybrid','seats'=>2,'price_per_day'=>1100,'deposit'=>4000,'horsepower'=>986,'category'=>'sport','acceleration'=>2.5,'drive_type'=>'AWD','available'=>true,'featured'=>false,'description'=>'Ferrari PHEV hypercar.','image'=>'https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=800&h=500&fit=crop&q=80'],
            ['brand'=>'Lamborghini','model'=>'Aventador SVJ','year'=>2022,'transmission'=>'automatic','fuel'=>'petrol','seats'=>2,'price_per_day'=>1000,'deposit'=>3500,'horsepower'=>759,'category'=>'sport','acceleration'=>2.8,'drive_type'=>'AWD','available'=>true,'featured'=>false,'description'=>'Last V12 Aventador.','image'=>'https://images.unsplash.com/photo-1525609004556-c46c7d6cf023?w=800&h=500&fit=crop&q=80'],
            ['brand'=>'McLaren','model'=>'720S','year'=>2023,'transmission'=>'automatic','fuel'=>'petrol','seats'=>2,'price_per_day'=>900,'deposit'=>3200,'horsepower'=>710,'category'=>'sport','acceleration'=>2.7,'drive_type'=>'RWD','available'=>true,'featured'=>false,'description'=>'British engineering excellence.','image'=>'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=500&fit=crop&q=80'],
            ['brand'=>'Audi','model'=>'R8','year'=>2023,'transmission'=>'automatic','fuel'=>'petrol','seats'=>2,'price_per_day'=>700,'deposit'=>2500,'horsepower'=>602,'category'=>'sport','acceleration'=>3.2,'drive_type'=>'AWD','available'=>true,'featured'=>false,'description'=>'German V10 precision.','image'=>'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&h=500&fit=crop&q=80'],

            // TREND
            ['brand'=>'BMW','model'=>'i4','year'=>2024,'transmission'=>'automatic','fuel'=>'electric','seats'=>5,'price_per_day'=>150,'deposit'=>500,'horsepower'=>340,'category'=>'sedan','acceleration'=>5.7,'drive_type'=>'RWD','available'=>true,'featured'=>false,'description'=>'All-electric Gran Coupé.','image'=>'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=400&h=300&fit=crop&q=80'],
            ['brand'=>'Audi','model'=>'A7','year'=>2023,'transmission'=>'automatic','fuel'=>'petrol','seats'=>5,'price_per_day'=>130,'deposit'=>450,'horsepower'=>340,'category'=>'sedan','acceleration'=>5.3,'drive_type'=>'AWD','available'=>true,'featured'=>false,'description'=>'Elegant sportback design.','image'=>'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=400&h=300&fit=crop&q=80'],
            ['brand'=>'Mercedes-Benz','model'=>'GLE','year'=>2024,'transmission'=>'automatic','fuel'=>'diesel','seats'=>7,'price_per_day'=>140,'deposit'=>480,'horsepower'=>330,'category'=>'suv','acceleration'=>5.7,'drive_type'=>'AWD','available'=>true,'featured'=>false,'description'=>'Premium 7-seat SUV.','image'=>'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=400&h=300&fit=crop&q=80'],
            ['brand'=>'Range Rover','model'=>'Autobiography','year'=>2024,'transmission'=>'automatic','fuel'=>'hybrid','seats'=>5,'price_per_day'=>500,'deposit'=>2000,'horsepower'=>530,'category'=>'suv','acceleration'=>5.5,'drive_type'=>'AWD','available'=>true,'featured'=>false,'description'=>'Most luxurious Land Rover.','image'=>'https://images.unsplash.com/photo-1606220945770-b5b6c2c55bf1?w=400&h=300&fit=crop&q=80'],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}