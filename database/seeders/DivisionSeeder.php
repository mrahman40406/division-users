<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\DivisionUser;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Dhaka' => [
                ['name' => 'Karim Ahmed', 'user_id' => 'DHK-001'],
                ['name' => 'Sadia Rahman', 'user_id' => 'DHK-002'],
            ],
            'Chittagong' => [
                ['name' => 'Rahim Uddin', 'user_id' => 'CTG-001'],
            ],
            'Rajshahi' => [
                ['name' => 'Fatima Khatun', 'user_id' => 'RAJ-001'],
                ['name' => 'Jamal Hossain', 'user_id' => 'RAJ-002'],
            ],
            'Khulna' => [],
            'Sylhet' => [
                ['name' => 'Nusrat Jahan', 'user_id' => 'SYL-001'],
            ],
        ];

        foreach ($data as $divisionName => $users) {
            $division = Division::firstOrCreate(['name' => $divisionName]);

            foreach ($users as $user) {
                DivisionUser::firstOrCreate(
                    ['division_id' => $division->id, 'user_id' => $user['user_id']],
                    ['name' => $user['name']]
                );
            }
        }
    }
}
