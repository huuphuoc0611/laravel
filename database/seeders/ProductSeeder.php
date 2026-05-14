<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product; // 👈 THÊM DÒNG NÀY

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'id' => 1,
                'name' => 'The Legacy Bifold',
                'price' => 1850000,
                'desc' => 'A high-end cognac leather bifold wallet',
                'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC_K42MdKMaxitcJ3Up1Stz-5ag-qzrUQhmYt5cxtIdVQiUldA3vmnCWEDlAa51-_d-oJOy3LCqAWySwEmhSHr9GBgO1oLdg-AVbWJGW7RoPBhVjA7_CHWBZaeNvBXNtsci8yPkSnvXmD8wOPbGcmyYUZMDl08S6rLbeiMo3Sh03PpEcBng6gGpBsstj6n9Uu45wX68pwWxvOqd2M9SJIDA6lxyIIY_J6X3bGqBxc-yEWufVCZzKWenMCigInHNDN6UVQcO64MzUEc',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
                [
                    'id' => 2,
                    'name' => 'The Legacy wallet',
                    'price' => 1900000,
                    'desc' => 'A high-end cognac leather bifold wallet',
                    'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCmBJLZFUnu6BXwNA-a5Y0dJkfduqXsKQqOlrFAGnCLPZcpBc48wBTkbIpIQm1fPi80mUSmRXfUU81jd-fsocUPN2k7J6i3IhpJqN6el1vMgNBi97r1w_Ba744smb0xo1GADhz35NDSsgDAcs7Fty96vnVMG7tWLDyWpI18G_6b6gkTr8LeOqmVarO1O-ywSh15n0hQeihIxLvpJwi4TvMY-19ML880KaFpUqmiLb8pB_hOkQi47caQgWUA-tE0g-SMZlmRB_Haxjc',
                    'category_id' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            [
                'id' => 3,
                'name' => 'The Legacy cardholder',
                'price' => 1500000,
                'desc' => 'A high-end cognac leather bifold wallet',
                'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCynaSA-HR7M5hrNR2tVZyCjD2Pqv-9HIo3zrFJQ-lyKeD4SZM8exzo-34QlhLZy4XquAcm7PvAwEjK9pTqEiBDy3VtLpwbrF5vOIPod-WTjquViSW4llWj5Di7kA2E0mg0ACB2SGRHtpmMa9LsODhC8C3C2rtKyOvtG8rZ9yyWgdBl3JLuQZfQ5mx7QFDJQy_nlFqOrFa5ASZzzHhgvdtYpkiPKNYipbdLG6ygCoFhConwA7aURQDaqlhtJSwSFiM_2_yUFYzv0xk',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'The Legacy account wallet',
                'price' => 1600000,
                'desc' => 'A high-end cognac leather bifold wallet',
                'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB-gpMApr2xylz48aikXiu-YfGZL87hNCC2tjGflxhOi-d4MyOd_4_toJLK-p9noGUgDUOjacJ2pj6YuRRHBXUBHE4SgwGqwSQPMznWZL8UdOUqsbRvGGB4moHK4Hk3g9_rFHvwdn_-IAbl81Nm11i11jdMjgKeqGg8MOKsZOl3CDba_VGwzWLUg9KouFmzndNv5sfhe2EeOqCPlPo56WKvqnjPdwn_sfJJO74KBABP1IyXk_x-713UgvESB2Ggt39w5CeDJebE2YY',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        Product::upsert(
            $products,
            ['id'],
            ['name', 'price', 'desc', 'img', 'category_id', 'updated_at']
        );
    }
}
