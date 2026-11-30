<?php

namespace Database\Seeders;

use App\Models\student_extra;
use Carbon\Traits\Timestamp;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentExtraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = collect([
            [
                'name' => 'Junaid Khan',
                'email' => 'test@gmail.com',
                'father_name' => 'Rafiq',
                'card_no' => 23,
            ],
            [
                'name' => 'Ajmal Khan',
                'email' => 'ajmal@gmail.com',
                'father_name' => 'keshwar',
                'card_no' => 25,
            ],
            [
                'name' => 'Hammad Khan',
                'email' => 'hammad@gmail.com',
                'father_name' => 'denti',
                'card_no' => 22,
            ],
        ]);
        $data->each(
            function ($data1) {

                student_extra::insert($data1);
            }
        );
    }
}
