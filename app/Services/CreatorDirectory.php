<?php

namespace App\Services;

use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class CreatorDirectory
{
    // The Database list and Dashboard both read this same set of account records.
    public function records(): array
    {
        return DB::table('creators')
            ->whereNotNull('name')->whereNotNull('platform')->whereNotNull('username')
            ->where('name', '<>', '')->where('platform', '<>', '')->where('username', '<>', '')
            ->orderBy('id')->get()->map(function ($row) {
                $c = (array) $row;
                $f = (int) $row->followers;
                $c['followers'] = $f;
                $c['tier'] = $f < 10000 ? 'Nano' : ($f < 100000 ? 'Micro' : ($f < 1000000 ? 'Macro' : 'Mega'));
                $c['input_date_iso'] = $row->input_date;
                $c['input_date'] = $this->displayDate($row->input_date);
                $c['birth'] = $this->displayDate($row->birth);
                $c['age'] = $row->age ?? '-';
                $rate = $row->engagement_rate;
                $c['er'] = $rate === null ? '-' : rtrim(rtrim(number_format((float) $rate, 3, '.', ''), '0'), '.') . '%';
                $c['ratecard'] = json_decode($row->ratecard ?? '{}', true) ?: [];
                // Keep the existing Database view's platform spelling and text contract.
                $c['platform'] = strcasecmp($row->platform, 'youtube') === 0 ? 'Youtube' : $row->platform;
                foreach (['link', 'gender', 'location', 'category', 'cat1_main', 'cat1_sub', 'cat2_main', 'cat2_sub', 'cp', 'phone', 'source', 'relation', 'relation_id', 'note', 'rate_note'] as $field) {
                    $c[$field] = $c[$field] ?? '';
                }
                return $c;
            })->all();
    }

    public function dashboardData(array $records, string $asOf): array
    {
        $accounts = array_map(function ($c) {
            $relation = trim($c['relation_id'] ?? '');
            return [
                'id' => (string) $c['id'],
                'creatorKey' => $relation !== '' && $relation !== '-' ? 'relation:' . $relation : 'account:' . $c['id'],
                'name' => $c['name'],
                'platform' => $c['platform'] === 'Youtube' ? 'YouTube' : $c['platform'],
                'date' => $c['input_date_iso'],
                'engagementRate' => $c['engagement_rate'] === null ? null : (float) $c['engagement_rate'],
            ];
        }, $records);
        return ['asOf' => $asOf, 'accounts' => $accounts];
    }

    private function displayDate(?string $date): string
    {
        if (!$date) return '-';
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed ? $parsed->format('d-m-Y') : '-';
    }
}
