<?php

namespace Database\Seeders;

use App\Models\Number;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NumberSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    private function generateRussianPhoneNumber($count): array
    {
        $result = [];
        $codes = ['901', '902', '903'];
        $code = $codes[array_rand($codes)];
        $number = mt_rand(1000000, 9999999);
        for ($i = 0; $i < $count; $i++) {
            $result[] = "+7{$code}{$number}";
        }
        return $result;
    }
    public function run(): void
    {
        $numbers = $this->generateRussianPhoneNumber(10);
        $organizationsIds = Organization::getIds();
        foreach ($numbers as $number) {
            Number::create([
                'number' => $number,
                'organization_id' => $organizationsIds[array_rand($organizationsIds)],
            ]);
        }
    }
}
