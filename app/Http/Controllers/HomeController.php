<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcaraFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Artikel;
use App\Models\Kontak;
use App\Models\BeritaAcara;
use App\Models\StrukturOrganisasi;
use App\Models\Sambutan;
use App\Models\Banner;
use App\Models\RkpDesa;
use App\Models\RpjmDesa;
use App\Models\Apbdes;
use App\Models\VisiMisi;
use App\Models\SejarahDesa;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.index', [
            'berita' => Artikel::latest()->paginate(6),
            'recentPosts' => Artikel::latest()->paginate(5),
            'kontak' => Kontak::first(),
            'struktur' => StrukturOrganisasi::paginate(4),
            'sambutan' => Sambutan::first(),
            'banners' => Banner::where('status', 1)->get(),
            'sejarah' => SejarahDesa::latest()->first(),
            'visi' => VisiMisi::where('tipe', 'visi')->latest()->first(),
            'misi' => VisiMisi::where('tipe', 'misi')->latest()->first(),
            'rkpDesa' => RkpDesa::all(),
        ]);
    }

public function profil()
{
    return view('pages.profil', [
        'kontak' => Kontak::first(),
        'visi' => VisiMisi::where('tipe', 'visi')->pluck('konten')->first(),
        'misiList' => VisiMisi::where('tipe', 'misi')->pluck('konten'),
        'sejarah' => SejarahDesa::first(),
        'struktur' => StrukturOrganisasi::all(),
        'demografi' => \App\Models\DemografiPenduduk::latest()->first(),
    ]);
}

    public function berita(Request $request)
    {
        $kategori = $request->input('kategori', 'semua');
        $search = $request->input('search', '');

        $query = Artikel::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('isi', 'like', '%' . $search . '%');
            });
        }

        $berita = $query->latest()->paginate(9);
        $beritaTerpopuler = Artikel::latest()->limit(4)->get();

        return view('pages.berita', [
            'berita' => $berita,
            'beritaTerpopuler' => $beritaTerpopuler,
            'kategoriList' => collect(['semua', 'pembangunan', 'sosial', 'ekonomi', 'budaya']),
            'kontak' => Kontak::first(),
            'activeCategory' => $kategori,
            'searchQuery' => $search,
        ]);
    }

    public function beritaDetail($id)
    {
        $berita = Artikel::findOrFail($id);

        if (Schema::hasColumn('articles', 'views')) {
            $berita->increment('views');
        }

        $beritaTerkait = Artikel::where('kategori', $berita->kategori)
            ->where('id', '!=', $berita->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('pages.berita-detail', [
            'berita' => $berita,
            'beritaTerkait' => $beritaTerkait,
            'kontak' => Kontak::first(),
        ]);
    }

public function informasi(Request $request)
{
    $apbdes = Apbdes::all();

    // === Filter RKP ===
    $rkpQuery = RkpDesa::query();

    if ($request->filled('tahun')) {
        $rkpQuery->where('tahun', $request->tahun);
    }

    if ($request->filled('bidang')) {
        $rkpQuery->where('listbidang', 'like', '%' . $request->bidang . '%');
    }

    $rkpDesa = $rkpQuery->get();

    // === Filter RPJM ===
    $rpjmQuery = RpjmDesa::with('programs')->whereNotNull('file');

    if ($request->filled('rpjm_periode')) {
        [$mulai, $selesai] = explode(' - ', $request->rpjm_periode);
        $rpjmQuery->where('tahun_mulai', $mulai)->where('tahun_selesai', $selesai);
    }

    if ($request->filled('rpjm_bidang')) {
        $rpjmQuery->whereHas('programs', function ($q) use ($request) {
            $q->where('bidang', $request->rpjm_bidang);
        });
    }

    $rpjmDesa = $rpjmQuery->get();

    // === Dropdown Data untuk RKP ===
    $listTahun = RkpDesa::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
    $listBidang = RkpDesa::select('listbidang')->distinct()->orderBy('listbidang')->pluck('listbidang');

    // === Dropdown Data untuk RPJM ===
    $listPeriode = RpjmDesa::whereNotNull('file')
        ->select('tahun_mulai', 'tahun_selesai')
        ->get()
        ->map(fn($i) => $i->tahun_mulai . ' - ' . $i->tahun_selesai)
        ->unique()
        ->values();

    $listBidangRpjm = RpjmDesa::with('programs')
        ->get()
        ->pluck('programs')
        ->flatten()
        ->pluck('bidang')
        ->unique()
        ->filter()
        ->values();

    // === Data Lain ===
    $kontak = Kontak::first();
    $beritaAcaras = BeritaAcaraFile::latest()->get();

    $pendapatan = $apbdes->where('jenis', 'Pendapatan')->sum('anggaran');
    $belanja = $apbdes->where('jenis', 'Belanja')->sum('anggaran');
    $pembiayaan_masuk = $apbdes->where('jenis', 'Pembiayaan')->where('anggaran', '>', 0)->sum('anggaran');
    $pembiayaan_keluar = $apbdes->where('jenis', 'Pembiayaan')->where('anggaran', '<', 0)->sum('anggaran');
    $surplus = ($pendapatan + $pembiayaan_masuk) - ($belanja + abs($pembiayaan_keluar));

    $totalAnggaran = $apbdes->sum('anggaran');
    $totalRealisasi = $apbdes->sum('realisasi');

    return view('pages.informasi', compact(
        'apbdes',
        'rkpDesa',
        'rpjmDesa',
        'kontak',
        'beritaAcaras',
        'pendapatan',
        'belanja',
        'pembiayaan_masuk',
        'pembiayaan_keluar',
        'surplus',
        'totalAnggaran',
        'totalRealisasi',
        'listTahun',
        'listBidang',
        'listPeriode',
        'listBidangRpjm'
    ));
}


    public function informasiDetail($id)
    {
        $kontak = Kontak::first();
        $info = RkpDesa::findOrFail($id);

        return view('pages.informasi-detail', [
            'kontak' => $kontak,
            'informasi' => $info,
        ]);
    }

    public function galeri()
    {
        $galeri = \App\Models\Galeri::latest()->paginate(12);
        $kontak = Kontak::first();
        return view('pages.galery', compact('galeri', 'kontak'));
    }

    public function struktur()
    {
        return view('pages.profil', [
            'kontak' => Kontak::first(),
            'visi' => VisiMisi::where('tipe', 'visi')->pluck('konten')->first(),
            'misiList' => VisiMisi::where('tipe', 'misi')->pluck('konten'),
            'sejarah' => SejarahDesa::first(),
            'struktur' => StrukturOrganisasi::all(),
            'tab' => 'struktur'
        ]);
    }
    public function show($slug)
{
    $artikel = Artikel::where('slug', $slug)->firstOrFail();
 $posts = Artikel::latest()->paginate(6);
    $artikelTerkait = Artikel::where('kategori', $artikel->kategori)
        ->where('id', '!=', $artikel->id)
        ->latest()
        ->limit(3)
        ->get();

    return view('pages.artikel-detail', [
        'artikel' => $artikel,
        'artikelTerkait' => $artikelTerkait,
        'kategoriList' => ['umum', 'pengumuman', 'kegiatan', 'infrastruktur', 'kesehatan', 'pendidikan'],
        'kontak' => Kontak::first(),
        'posts' => Artikel::latest()->paginate(6),
    ]);
}
}
