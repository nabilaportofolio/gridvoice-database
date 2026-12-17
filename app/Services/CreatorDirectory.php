<?php

namespace App\Services;

use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Lapisan baca data KOL asli (fase 1).
 *
 * Membaca influencers + lima tabel platform + kategori + region,
 * lalu mengembalikan bentuk array yang sama seperti sebelumnya
 * agar view Dashboard dan Database tidak perlu diubah.
 */
class CreatorDirectory
{
    /** tabel => [label tampil, nilai enum platform di influencer_categories, kolom rate => label] */
    private const PLATFORMS = [
        'data_instagram' => ['Instagram', 'instagram', [
            'rate_reels' => 'Reels',
            'rate_feed' => 'Feed',
            'rate_carousel_post' => 'Carousel',
            'rate_ig_story' => 'IG Story',
            'rate_tag_collaboration' => 'Tag Collaboration',
            'rate_boost_ads' => 'Boost Ads',
            'rate_owning' => 'Owning',
        ]],
        'data_tiktok' => ['TikTok', 'tiktok', [
            'rate_video_tiktok' => 'Video',
            'rate_video_yellow_cart' => 'Yellow Cart',
            'rate_carousel_post' => 'Carousel',
            'rate_owning' => 'Owning',
            'rate_tag_collab' => 'Tag Collab',
            'rate_live_stream' => 'Live Stream',
            'rate_live_exclusive' => 'Live Exclusive',
            'rate_boost_ads' => 'Boost Ads',
        ]],
        'data_youtube' => ['Youtube', 'youtube', [
            'rate_video_long' => 'Long Video',
            'rate_video_shorts' => 'Short Video',
            'rate_community_tab' => 'Community',
            'rate_live_stream' => 'Live Streaming',
        ]],
        'data_thread' => ['Threads', 'thread', [
            'rate_1x_thread' => '1x Thread',
            'rate_multiple_thread' => 'Multiple Thread',
            'rate_photo_post' => 'Photo Post',
            'rate_video_post' => 'Video Post',
            'rate_carousel_post' => 'Carousel',
        ]],
        'data_x' => ['X', 'twitter', [
            'rate_1x_thread' => '1x Thread',
            'rate_multiple_thread' => 'Multiple Thread',
            'rate_text_photo' => 'Text + Photo',
            'rate_carousel_post' => 'Carousel',
            'rate_text_video' => 'Text + Video',
        ]],
    ];

    public function records(): array
    {
        $influencers = DB::table('influencers')
            ->whereNull('deleted_at')
            ->where('is_active', 1)
            ->orderBy('id')
            ->get()
            ->keyBy('id');

        if ($influencers->isEmpty()) {
            return [];
        }

        $regions = DB::table('region')->get()->keyBy('id');
        $categories = $this->categoriesByInfluencerPlatform();

        // Kumpulkan akun semua platform lebih dulu agar relasi antar-platform bisa diisi.
        $accounts = [];
        $platformsOf = [];
        foreach (self::PLATFORMS as $table => [$label, $enum, $rates]) {
            $rows = DB::table($table)
                ->whereNull('deleted_at')
                ->where('is_active', 1)
                ->whereIn('influencer_id', $influencers->keys())
                ->orderBy('influencer_id')
                ->get();
            foreach ($rows as $row) {
                $accounts[] = [$label, $enum, $rates, $row];
                $platformsOf[$row->influencer_id][] = $label;
            }
        }

        $records = [];
        foreach ($accounts as [$label, $enum, $rates, $row]) {
            $inf = $influencers[$row->influencer_id];
            $cats = $categories[$row->influencer_id . ':' . $enum] ?? [];
            $followers = (int) ($row->followers ?? 0);
            $er = $row->er === null ? null : (float) $row->er;

            $ratecard = [];
            foreach ($rates as $column => $rateLabel) {
                if (isset($row->{$column}) && $row->{$column} !== null) {
                    $ratecard[$rateLabel] = (int) $row->{$column};
                }
            }

            $records[] = [
                'id' => $row->influencer_id . '-' . $enum . '-' . $row->id,
                'name' => $inf->nama,
                'platform' => $label,
                'username' => $row->username,
                'link' => $row->link ?? '',
                'followers' => $followers,
                'tier' => $followers < 10000 ? 'Nano' : ($followers < 100000 ? 'Micro' : ($followers < 1000000 ? 'Macro' : 'Mega')),
                'gender' => ['L' => 'Male', 'P' => 'Female', 'Other' => 'Company'][$inf->gender] ?? ($inf->gender ?? ''),
                'location' => $this->location($inf->region_id, $regions),
                'input_date_iso' => $inf->input_date,
                'input_date' => $this->displayDate($inf->input_date),
                'birth' => $this->displayDate($inf->tanggal_lahir),
                'age' => $this->age($inf->tanggal_lahir),
                'engagement_rate' => $er,
                'er' => $er === null ? '-' : rtrim(rtrim(number_format($er, 3, '.', ''), '0'), '.') . '%',
                'category' => implode(' · ', array_map(
                    fn ($c) => $c['sub'] !== '' ? $c['main'] . ' / ' . $c['sub'] : $c['main'],
                    $cats
                )),
                'cat1_main' => $cats[0]['main'] ?? '',
                'cat1_sub' => $cats[0]['sub'] ?? '',
                'cat2_main' => $cats[1]['main'] ?? '',
                'cat2_sub' => $cats[1]['sub'] ?? '',
                'cp' => $inf->cp_nama ?? '',
                'phone' => $inf->cp_no_hp ?? '',
                'note' => $row->catatan ?? ($inf->catatan_tambahan ?? ''),
                'source' => $inf->sumber_data ?? '',
                'relation' => implode(', ', array_diff($platformsOf[$row->influencer_id] ?? [], [$label])),
                'relation_id' => (string) $row->influencer_id,
                'rate_note' => '',
                'ratecard' => $ratecard,
            ];
        }

        return $records;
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

    /** @return array<string, list<array{main:string, sub:string}>> kunci "influencer_id:platform" */
    private function categoriesByInfluencerPlatform(): array
    {
        $rows = DB::table('influencer_categories as ic')
            ->join('master_categories as mc', 'mc.id', '=', 'ic.category_id')
            ->leftJoin('master_categories as parent', 'parent.id', '=', 'mc.parent_id')
            ->whereNull('ic.deleted_at')
            ->orderBy('ic.id')
            ->get([
                'ic.influencer_id',
                'ic.platform',
                'mc.name as name',
                'parent.name as parent_name',
            ]);

        $map = [];
        foreach ($rows as $row) {
            $map[$row->influencer_id . ':' . $row->platform][] = $row->parent_name
                ? ['main' => $row->parent_name, 'sub' => $row->name]
                : ['main' => $row->name, 'sub' => ''];
        }
        return $map;
    }

    /** "Kota Bandung, Jawa Barat"; provinsi saja bila hanya provinsi; "Indonesia" bila negara. */
    private function location($regionId, $regions): string
    {
        if (!$regionId || !isset($regions[$regionId])) {
            return '';
        }
        $region = $regions[$regionId];
        if ($region->type === 'country') {
            return $region->name;
        }
        if ($region->type === 'province') {
            return $region->name;
        }
        $parent = $region->parent_id && isset($regions[$region->parent_id])
            ? $regions[$region->parent_id]
            : null;
        return $parent ? $region->name . ', ' . $parent->name : $region->name;
    }

    private function age(?string $birth): string
    {
        if (!$birth) return '-';
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $birth);
        if (!$parsed) return '-';
        return (string) $parsed->diff(new DateTimeImmutable('today'))->y;
    }

    private function displayDate(?string $date): string
    {
        if (!$date) return '-';
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed ? $parsed->format('d-m-Y') : '-';
    }
}
