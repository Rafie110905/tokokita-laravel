<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $kurs = 18460;
        $deals = Http::timeout(30)
            ->get('https://www.cheapshark.com/api/1.0/deals', ['storeID' => 1, 'pageSize' => 24])
            ->throw()
            ->json();

        foreach ($deals as $deal) {
            // Lewati game yang sudah ada, agar tidak dobel
            if (Product::where('name', $deal['title'])->exists()) {
                continue;
            }

            $url = $deal['steamAppID']
                ? "https://cdn.cloudflare.steamstatic.com/steam/apps/{$deal['steamAppID']}/header.jpg"
                : $deal['thumb'];
            $gambar = Http::timeout(30)->get($url);
            $path = null;
            if ($gambar->successful()) {
                $path = "products/game-{$deal['gameID']}.jpg";
                Storage::disk('public')->put($path, $gambar->body());
            }

            Product::create([
                'name' => $deal['title'],
                'price' => (int) round($deal['salePrice'] * $kurs),
                'description' => "Diskon " . round($deal['savings']) . "% dari harga normal. Data: CheapShark.",
                'image' => $path,
            ]);
        }
    }
}
