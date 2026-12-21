<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Entry asli (fase 2): menulis influencers + akun platform +
 * influencer_categories. Kategori melekat per akun platform
 * (kolom platform di influencer_categories), jadi kategori dipilih
 * di dialog platform, bukan dialog data dasar.
 */
class EntryController extends Controller
{
    /** enum platform => [tabel, label tampil, kolom rate => label] */
    private const PLATFORMS = [
        'instagram' => ['data_instagram', 'Instagram', [
            'rate_reels' => 'Reels', 'rate_feed' => 'Feed',
            'rate_carousel_post' => 'Carousel', 'rate_ig_story' => 'IG Story',
            'rate_tag_collaboration' => 'Tag Collaboration',
            'rate_boost_ads' => 'Boost Ads', 'rate_owning' => 'Owning',
        ]],
        'tiktok' => ['data_tiktok', 'TikTok', [
            'rate_video_tiktok' => 'Video', 'rate_video_yellow_cart' => 'Yellow Cart',
            'rate_carousel_post' => 'Carousel', 'rate_owning' => 'Owning',
            'rate_tag_collab' => 'Tag Collab', 'rate_live_stream' => 'Live Stream',
            'rate_live_exclusive' => 'Live Exclusive', 'rate_boost_ads' => 'Boost Ads',
        ]],
        'youtube' => ['data_youtube', 'Youtube', [
            'rate_video_long' => 'Long Video', 'rate_video_shorts' => 'Short Video',
            'rate_community_tab' => 'Community', 'rate_live_stream' => 'Live Streaming',
        ]],
        'thread' => ['data_thread', 'Threads', [
            'rate_1x_thread' => '1x Thread', 'rate_multiple_thread' => 'Multiple Thread',
            'rate_photo_post' => 'Photo Post', 'rate_video_post' => 'Video Post',
            'rate_carousel_post' => 'Carousel',
        ]],
        'x' => ['data_x', 'X', [
            'rate_1x_thread' => '1x Thread', 'rate_multiple_thread' => 'Multiple Thread',
            'rate_text_photo' => 'Text + Photo', 'rate_carousel_post' => 'Carousel',
            'rate_text_video' => 'Text + Video',
        ]],
    ];

    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('influencer.read'), 403);

        return view('entry.index', [
            'entryData' => [
                'talents' => $this->talents(),
                'countries' => DB::table('region')->where('type', 'country')
                    ->orderBy('name')->get(['id', 'name'])->all(),
                'provinces' => DB::table('region')->where('type', 'province')
                    ->orderBy('name')->get(['id', 'parent_id', 'name'])->all(),
                'categories' => $this->categoryTree(),
                'platforms' => collect(self::PLATFORMS)
                    ->map(fn ($p, $enum) => [
                        'enum' => $enum,
                        'label' => $p[1],
                        'rates' => collect($p[2])
                            ->map(fn ($label, $col) => ['column' => $col, 'label' => $label])
                            ->values()->all(),
                    ])->values()->all(),
                'canCreate' => $request->user()->hasPermission('influencer.create'),
                'canUpdate' => $request->user()->hasPermission('influencer.update'),
                'canDelete' => $request->user()->hasPermission('influencer.delete'),
            ],
        ]);
    }

    /** Anak region untuk cascade provinsi -> kota/kabupaten. */
    public function regionChildren(Request $request, int $parentId): JsonResponse
    {
        abort_unless($request->user()->hasPermission('influencer.read'), 403);

        return response()->json(
            DB::table('region')->where('parent_id', $parentId)
                ->orderBy('name')->get(['id', 'name', 'type'])->all()
        );
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->hasPermission('influencer.create'), 403);
        $data = $this->validateInfluencer($request);

        $id = DB::table('influencers')->insertGetId($data + [
            'input_date' => now('Asia/Jakarta')->toDateString(),
            'sumber_data' => 'Entry web',
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['talent' => $this->talent($id)], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        abort_unless($request->user()->hasPermission('influencer.update'), 403);
        $data = $this->validateInfluencer($request);

        $affected = DB::table('influencers')->where('id', $id)->whereNull('deleted_at')
            ->update($data + ['updated_by' => $request->user()->id, 'updated_at' => now()]);
        abort_if($affected === 0 && ! DB::table('influencers')->where('id', $id)->exists(), 404);

        return response()->json(['talent' => $this->talent($id)]);
    }

    /** Nonaktifkan / aktifkan kembali (is_active), bukan hapus permanen. */
    public function toggleActive(Request $request, int $id): JsonResponse
    {
        abort_unless($request->user()->hasPermission('influencer.delete'), 403);

        $row = DB::table('influencers')->where('id', $id)->whereNull('deleted_at')->first();
        abort_if($row === null, 404);

        DB::table('influencers')->where('id', $id)->update([
            'is_active' => $row->is_active ? 0 : 1,
            'updated_by' => $request->user()->id,
            'updated_at' => now(),
        ]);

        return response()->json(['talent' => $this->talent($id)]);
    }

    /** Tambah / ubah satu akun platform + kategorinya, dalam satu transaksi. */
    public function savePlatform(Request $request, int $id): JsonResponse
    {
        abort_unless($request->user()->hasPermission('influencer.update')
            || $request->user()->hasPermission('influencer.create'), 403);

        $influencer = DB::table('influencers')->where('id', $id)->whereNull('deleted_at')->first();
        abort_if($influencer === null, 404);

        $data = $request->validate([
            'platform' => ['required', 'in:' . implode(',', array_keys(self::PLATFORMS))],
            'username' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:500'],
            'followers' => ['nullable', 'integer', 'min:0'],
            'er' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'rates' => ['nullable', 'array'],
            'rates.*' => ['nullable', 'integer', 'min:0'],
            'category_ids' => ['nullable', 'array', 'max:2'],
            'category_ids.*' => ['integer'],
        ]);

        [$table, , $rateColumns] = self::PLATFORMS[$data['platform']];
        // Normalisasi: buang '@' di depan + huruf kecil, agar '@User' dan
        // 'user' tidak lolos sebagai dua akun berbeda.
        $username = mb_strtolower(ltrim(trim($data['username']), '@'));

        $duplicate = DB::table($table)->whereNull('deleted_at')
            ->whereRaw('LOWER(username) = ?', [$username])
            ->where('influencer_id', '!=', $id)->exists();
        if ($duplicate) {
            return response()->json([
                'message' => "Username {$username} sudah dipakai talent lain di platform ini.",
                'errors' => ['username' => ['Username sudah dipakai talent lain di platform ini.']],
            ], 422);
        }

        $categoryIds = $this->resolveLeafCategories($data['category_ids'] ?? []);
        if ($categoryIds === null) {
            return response()->json([
                'message' => 'Kategori harus kategori daun (subkategori, atau kategori utama tanpa sub).',
                'errors' => ['category_ids' => ['Kategori tidak valid.']],
            ], 422);
        }

        $followers = $data['followers'] ?? null;
        $row = [
            'username' => $username,
            'link' => $data['link'] ?? null,
            'followers' => $followers,
            'tier_id' => $followers === null ? null : $this->tierId($followers),
            'er' => $data['er'] ?? null,
            'catatan' => $data['catatan'] ?? null,
            'updated_by' => $request->user()->id,
            'updated_at' => now(),
        ];
        foreach (array_keys($rateColumns) as $column) {
            $row[$column] = $data['rates'][$column] ?? null;
        }

        DB::transaction(function () use ($table, $id, $row, $data, $categoryIds, $request) {
            $existing = DB::table($table)->where('influencer_id', $id)
                ->whereNull('deleted_at')->first();

            if ($existing) {
                DB::table($table)->where('id', $existing->id)->update($row);
            } else {
                DB::table($table)->insert($row + [
                    'influencer_id' => $id,
                    'created_by' => $request->user()->id,
                    'is_active' => 1,
                    'created_at' => now(),
                ]);
            }

            // Kategori platform ini ditulis ulang persis seperti pilihan form.
            DB::table('influencer_categories')
                ->where('influencer_id', $id)->where('platform', $data['platform'])
                ->whereNull('deleted_at')
                ->update(['deleted_at' => now(), 'updated_at' => now()]);
            foreach ($categoryIds as $categoryId) {
                DB::table('influencer_categories')->insert([
                    'influencer_id' => $id,
                    'platform' => $data['platform'],
                    'category_id' => $categoryId,
                    'created_by' => $request->user()->id,
                    'updated_by' => $request->user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('influencers')->where('id', $id)
                ->update(['updated_by' => $request->user()->id, 'updated_at' => now()]);
        });

        return response()->json(['talent' => $this->talent($id)]);
    }

    private function validateInfluencer(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'tanggal_lahir' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:L,P,Other'],
            'region_id' => ['nullable', 'integer', 'exists:region,id'],
            'cp_nama' => ['nullable', 'string', 'max:150'],
            'cp_no_hp' => ['nullable', 'string', 'max:50'],
            'catatan_tambahan' => ['nullable', 'string'],
        ]);

        return $data;
    }

    /** null bila ada id yang bukan kategori daun / tidak ada. */
    private function resolveLeafCategories(array $ids): ?array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if ($ids === []) {
            return [];
        }

        $found = DB::table('master_categories')->whereIn('id', $ids)
            ->where('is_active', 1)->pluck('id')->all();
        if (count($found) !== count($ids)) {
            return null;
        }

        $hasChildren = DB::table('master_categories')->whereIn('parent_id', $ids)->exists();

        return $hasChildren ? null : $ids;
    }

    private function tierId(int $followers): int
    {
        // tiers: 1 Nano <10rb, 2 Micro <100rb, 3 Macro <1jt, 4 Mega >=1jt.
        return $followers < 10000 ? 1 : ($followers < 100000 ? 2 : ($followers < 1000000 ? 3 : 4));
    }

    private function categoryTree(): array
    {
        $all = DB::table('master_categories')->where('is_active', 1)
            ->orderBy('id')->get(['id', 'parent_id', 'name']);
        $children = $all->whereNotNull('parent_id')->groupBy('parent_id');

        return $all->whereNull('parent_id')->map(fn ($main) => [
            'id' => $main->id,
            'name' => $main->name,
            'subs' => ($children[$main->id] ?? collect())
                ->map(fn ($s) => ['id' => $s->id, 'name' => $s->name])->values()->all(),
        ])->values()->all();
    }

    private function talents(): array
    {
        $ids = DB::table('influencers')->whereNull('deleted_at')
            ->orderByDesc('id')->pluck('id')->all();

        return array_map(fn ($id) => $this->talent($id), $ids);
    }

    private function talent(int $id): array
    {
        $inf = DB::table('influencers')->where('id', $id)->first();
        $region = $inf->region_id
            ? DB::table('region')->where('id', $inf->region_id)->first() : null;
        $province = $region && $region->parent_id
            ? DB::table('region')->where('id', $region->parent_id)->first() : null;
        $country = $province && $province->parent_id
            ? DB::table('region')->where('id', $province->parent_id)->first()
            : ($region && $region->type === 'country' ? $region : null);

        $platforms = [];
        foreach (self::PLATFORMS as $enum => [$table, $label, $rateColumns]) {
            $row = DB::table($table)->where('influencer_id', $id)
                ->whereNull('deleted_at')->first();
            if (! $row) {
                continue;
            }
            $rates = [];
            foreach (array_keys($rateColumns) as $column) {
                $rates[$column] = $row->{$column} === null ? null : (int) $row->{$column};
            }
            $platforms[] = [
                'platform' => $enum,
                'label' => $label,
                'username' => $row->username,
                'link' => $row->link,
                'followers' => $row->followers === null ? null : (int) $row->followers,
                'er' => $row->er === null ? null : (float) $row->er,
                'catatan' => $row->catatan,
                'rates' => $rates,
                'category_ids' => DB::table('influencer_categories')
                    ->where('influencer_id', $id)->where('platform', $enum)
                    ->whereNull('deleted_at')->pluck('category_id')
                    ->map(fn ($c) => (int) $c)->all(),
            ];
        }

        return [
            'id' => (int) $inf->id,
            'nama' => $inf->nama,
            'tanggal_lahir' => $inf->tanggal_lahir,
            'gender' => $inf->gender,
            'region_id' => $inf->region_id === null ? null : (int) $inf->region_id,
            'country_id' => $country?->id === null ? null : (int) $country->id,
            'province_id' => $province && $province->type === 'province' ? (int) $province->id
                : ($region && $region->type === 'province' ? (int) $region->id : null),
            'city_id' => $region && in_array($region->type, ['kota', 'kabupaten'], true)
                ? (int) $region->id : null,
            'cp_nama' => $inf->cp_nama,
            'cp_no_hp' => $inf->cp_no_hp,
            'catatan_tambahan' => $inf->catatan_tambahan,
            'is_active' => (bool) $inf->is_active,
            'created_at' => $inf->created_at ? substr((string) $inf->created_at, 0, 10) : null,
            'updated_at' => $inf->updated_at ? substr((string) $inf->updated_at, 0, 10) : null,
            'platforms' => $platforms,
        ];
    }
}
