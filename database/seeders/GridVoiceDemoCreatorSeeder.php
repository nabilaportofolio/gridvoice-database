<?php

namespace Database\Seeders;

use DateTimeImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class GridVoiceDemoCreatorSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            throw new RuntimeException('This sample seeder is for local testing only.');
        }

        $records = require __DIR__ . '/data/gridvoice-creators.php';
        DB::transaction(function () use ($records) {
            foreach ($records as $c) {
                $key = ['platform' => $c['platform'], 'username' => $c['username']];
                if (DB::table('creators')->where($key)->exists()) continue;
                $rate = rtrim($c['er'], '%');
                $c['engagement_rate'] = is_numeric($rate) ? (float) $rate : null;
                unset($c['er']);
                foreach (['input_date', 'birth'] as $field) {
                    $date = DateTimeImmutable::createFromFormat('!d-m-Y', $c[$field]);
                    $c[$field] = $date ? $date->format('Y-m-d') : null;
                }
                $c['age'] = is_numeric($c['age']) ? (int) $c['age'] : null;
                $c['ratecard'] = json_encode($c['ratecard'], JSON_THROW_ON_ERROR);
                $c['created_at'] = $c['updated_at'] = now();
                DB::table('creators')->insert($c);
            }
        });
    }
}
