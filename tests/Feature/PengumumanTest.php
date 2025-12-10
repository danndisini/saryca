<?php

namespace Tests\Feature;

use App\Models\Pengumuman;
use App\Models\Users;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use DatabaseTransactions;

    private function createRwUser()
    {
        // Create a user and set the role attribute to 'Rw'
        return Users::factory()->create([
            'role' => 'Rw'
        ]);
    }

    /**
     * A basic feature test example.
     */
    public function test_pengumuman_factory(): void
    {
        $pengumuman = Pengumuman::factory()->create();
        $this->assertNotNull($pengumuman);
    }
    private function validPengumumanData()
    {
        return [
            'judul' => 'Penambahan Dana Sosial BLT',
            'tanggal' => now(),
            'deskripsi' => 'Bantuan Langsung Tunai (BLT) periode ini diberikan secara khusus kepada masyarakat lanjut usia yang kurang mampu.',
            'foto_pengumuman' => 'blt.png'
        ];
    }
}
