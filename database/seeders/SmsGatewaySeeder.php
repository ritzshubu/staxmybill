<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SmsGatewaySeeder extends Seeder
{
    public function run()
    {
        DB::table('sms_gateway')->insert([
            ['id' => 1, 'title' => 'twilio'],
            ['id' => 3, 'title' => 'infobip'],
            ['id' => 4, 'title' => 'termii'],
        ]);
    }
}
