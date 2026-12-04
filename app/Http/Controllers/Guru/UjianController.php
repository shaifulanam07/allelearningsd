<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Ujian;
use App\Models\SoalUjian;
use App\Models\HasilUjian;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Http\Requests\StoreUjianRequest;
use App\Http\Requests\UpdateUjianRequest;
use App\Exports\SoalTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Controller untuk mengelola Ujian Online dan Bank Soal oleh Guru.
 * Menangani pengaturan ujian (timer, acak soal/opsi), CRUD soal bergambar, serta import bank soal via Excel.
 */
class UjianController extends Controller
{
    /**
     * Menampilkan daftar ujian dan rekapitulasi statistik ujian aktif
     * Jika disertakan query parameter ujian_id, akan memuat bank soal dan nilai peserta ujian terkait
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $guruId = auth()->id();

        // Rekapitulasi statistik ujian
        $totalUjian = Ujian::where('guru_id', $guruId)->count();
        $totalBankSoal = SoalUjian::whereHas('ujian', function ($query) use ($guruId) {
            $query->where('guru_id', $guruId);
        })->count();
        $ujianAktif = Ujian::where('guru_id', $guruId)->where('status', 'Aktif')->count();
        
        // Menghitung jumlah total peserta ujian (siswa yang telah mengerjakan)
        $totalPesertaUjian = HasilUjian::whereHas('ujian', function ($query) use ($guruId) {
            $query->where('guru_id', $guruId);
        })->count();

        // Query dasar pencarian ujian milik guru
        $query = Ujian::where('guru_id', $guruId)->with(['kelas', 'mataPelajaran', 'soalUjian']);

        // Filter: Pencarian judul ujian, nama mapel, atau nama kelas
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhereHas('mataPelajaran', function ($qm) use ($search) {
                      $qm->where('nama_mapel', 'like', "%{$search}%");
                  })
                  ->orWhereHas('kelas', function ($qk) use ($search) {
                      $qk->where('nama_kelas', 'like', "%{$search}%");
                  });
            });
        }

        // Filter: Dropdown pilihan mata pelajaran, kelas, dan status
        if ($request->has('filter_mapel') && $request->filter_mapel != '') {
            $query->where('mata_pelajaran_id', $request->filter_mapel);
        }
        if ($request->has('filter_kelas') && $request->filter_kelas != '') {
            $query->where('kelas_id', $request->filter_kelas);
        }
        if ($request->has('filter_status') && $request->filter_status != '') {
            $query->where('status', $request->filter_status);
        }

        $ujianList = $query->latest()->paginate(10)->withQueryString();

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaran = MataPelajaran::orderBy('nama_mapel')->get();

        // Mengambil daftar soal dan rekap hasil pengerjaan jika salah satu ujian diklik (aktif)
        $activeUjian = null;
        $soals = collect();
        $hasilUjians = collect();
        if ($request->has('ujian_id')) {
            $activeUjian = Ujian::where('guru_id', $guruId)
                ->with(['kelas', 'mataPelajaran'])
                ->find($request->ujian_id);

            if ($activeUjian) {
                $soals = SoalUjian::where('ujian_id', $activeUjian->id)->get();
                $hasilUjians = HasilUjian::where('ujian_id', $activeUjian->id)
                    ->with('siswa.siswaProfile')
                    ->latest()
                    ->get();
            }
        }

        return view('guru.soal', [
            'ujianList' => $ujianList,
            'kelas' => $kelas,
            'mataPelajaran' => $mataPelajaran,
            'totalUjian' => $totalUjian,
            'totalBankSoal' => $totalBankSoal,
            'ujianAktif' => $ujianAktif,
            'totalPesertaUjian' => $totalPesertaUjian,
            'activeUjian' => $activeUjian,
            'soals' => $soals,
            'hasilUjians' => $hasilUjians,
        ]);
    }

    /**
     * Menyimpan data pengaturan ujian baru
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreUjianRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $tanggalMulai = Carbon::parse($validated['tanggal_mulai'], 'Asia/Jakarta');
        // Tanggal selesai adalah tanggal mulai ditambah durasi menit ujian
        $tanggalSelesai = $tanggalMulai->copy()->addMinutes((int) $validated['durasi']);

        Ujian::create([
            'guru_id' => auth()->id(),
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'kelas_id' => $validated['kelas_id'],
            'judul' => $validated['judul'],
            'durasi' => $validated['durasi'],
            'tanggal_mulai' => $tanggalMulai->format('Y-m-d H:i:s'),
            'tanggal_selesai' => $tanggalSelesai->format('Y-m-d H:i:s'),
            'status' => $validated['status'],
            'acak_soal' => $request->has('acak_soal') ? $request->acak_soal : false,
            'acak_jawaban' => $request->has('acak_jawaban') ? $request->acak_jawaban : false,
            'kategori' => $validated['kategori'],
        ]);

        return redirect()->route('guru.soal')->with('success', 'Ujian baru berhasil dibuat.');
    }

    /**
     * Memperbarui pengaturan ujian online
     * 
     * @param \App\Http\Requests\UpdateUjianRequest $request
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateUjianRequest $request, Ujian $ujian): RedirectResponse
    {
        $validated = $request->validated();

        $tanggalMulai = Carbon::parse($validated['tanggal_mulai'], 'Asia/Jakarta');
        $tanggalSelesai = $tanggalMulai->copy()->addMinutes((int) $validated['durasi']);

        $ujian->update([
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'kelas_id' => $validated['kelas_id'],
            'judul' => $validated['judul'],
            'durasi' => $validated['durasi'],
            'tanggal_mulai' => $tanggalMulai->format('Y-m-d H:i:s'),
            'tanggal_selesai' => $tanggalSelesai->format('Y-m-d H:i:s'),
            'status' => $validated['status'],
            'acak_soal' => $request->has('acak_soal') ? $request->acak_soal : false,
            'acak_jawaban' => $request->has('acak_jawaban') ? $request->acak_jawaban : false,
            'kategori' => $validated['kategori'],
        ]);

        return redirect()->route('guru.soal', ['ujian_id' => $ujian->id])->with('success', 'Pengaturan ujian berhasil diperbarui.');
    }

    /**
     * Menghapus paket ujian online dari database
     * 
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Ujian $ujian): RedirectResponse
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        $ujian->delete();

        return redirect()->route('guru.soal')->with('success', 'Ujian berhasil dihapus.');
    }

    /**
     * Menambahkan soal baru secara manual ke paket ujian bersangkutan
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\Http\RedirectResponse
     */
    public function tambahSoal(Request $request, Ujian $ujian): RedirectResponse
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'tipe_soal' => 'required|string',
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string',
            'opsi_b' => 'required|string',
            'opsi_c' => 'required|string',
            'opsi_d' => 'required|string',
            'jawaban_benar' => 'required|string|in:A,B,C,D',
            'bobot' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|max:5120',
        ]);

        // Menyimpan file gambar penunjang soal jika diunggah
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('soal', 'public');
        }

        SoalUjian::create([
            'ujian_id' => $ujian->id,
            'tipe_soal' => $request->tipe_soal,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_benar' => $request->jawaban_benar,
            'bobot' => $request->bobot,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('guru.soal', ['ujian_id' => $ujian->id])->with('success', 'Soal baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui detail pertanyaan dan opsi soal ujian
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Ujian $ujian
     * @param \App\Models\SoalUjian $soal
     * @return \Illuminate\Http\RedirectResponse
     */
    public function editSoal(Request $request, Ujian $ujian, SoalUjian $soal): RedirectResponse
    {
        if ($ujian->guru_id !== auth()->id() || $soal->ujian_id !== $ujian->id) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'tipe_soal' => 'required|string',
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string',
            'opsi_b' => 'required|string',
            'opsi_c' => 'required|string',
            'opsi_d' => 'required|string',
            'jawaban_benar' => 'required|string|in:A,B,C,D',
            'bobot' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|max:5120',
        ]);

        $updateData = [
            'tipe_soal' => $request->tipe_soal,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_benar' => $request->jawaban_benar,
            'bobot' => $request->bobot,
        ];

        if ($request->hasFile('gambar')) {
            // Hapus berkas gambar soal lama agar memori storage efisien
            if ($soal->gambar) {
                Storage::disk('public')->delete($soal->gambar);
            }
            $updateData['gambar'] = $request->file('gambar')->store('soal', 'public');
        }

        $soal->update($updateData);

        return redirect()->route('guru.soal', ['ujian_id' => $ujian->id])->with('success', 'Soal berhasil diperbarui.');
    }

    /**
     * Menghapus soal ujian beserta lampiran gambarnya
     * 
     * @param \App\Models\Ujian $ujian
     * @param \App\Models\SoalUjian $soal
     * @return \Illuminate\Http\RedirectResponse
     */
    public function hapusSoal(Ujian $ujian, SoalUjian $soal): RedirectResponse
    {
        if ($ujian->guru_id !== auth()->id() || $soal->ujian_id !== $ujian->id) {
            abort(403, 'Unauthorized.');
        }

        if ($soal->gambar) {
            Storage::disk('public')->delete($soal->gambar);
        }

        $soal->delete();

        return redirect()->route('guru.soal', ['ujian_id' => $ujian->id])->with('success', 'Soal berhasil dihapus.');
    }

    /**
     * Mengunduh template excel bank soal untuk mempermudah impor massal
     * 
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadTemplate()
    {
        return Excel::download(new SoalTemplateExport, 'template_import_soal.xlsx');
    }

    /**
     * Membaca berkas Excel dan melakukan verifikasi struktur kolom serta data soal (preview)
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\Http\JsonResponse
     */
    public function importPreview(Request $request, Ujian $ujian): JsonResponse
    {
        if ($ujian->guru_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $file = $request->file('file_excel');

        try {
            // Memuat file Excel menggunakan class anonymous
            $data = Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray {
                public function array(array $array)
                {
                    return $array;
                }
            }, $file);

            $rows = $data[0] ?? [];
            if (count($rows) === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'File Excel kosong atau tidak terbaca.'
                ], 422);
            }

            // Normalisasi nama header kolom
            $headers = array_map(function($val) {
                return strtolower(trim((string)$val));
            }, $rows[0]);

            // Deteksi indeks urutan kolom yang cocok
            $colPertanyaan = array_search('pertanyaan', $headers);
            $colOpsiA = array_search('opsi a', $headers) !== false ? array_search('opsi a', $headers) : array_search('opsi_a', $headers);
            $colOpsiB = array_search('opsi b', $headers) !== false ? array_search('opsi b', $headers) : array_search('opsi_b', $headers);
            $colOpsiC = array_search('opsi c', $headers) !== false ? array_search('opsi c', $headers) : array_search('opsi_c', $headers);
            $colOpsiD = array_search('opsi d', $headers) !== false ? array_search('opsi d', $headers) : array_search('opsi_d', $headers);
            $colJawaban = array_search('jawaban benar', $headers) !== false ? array_search('jawaban benar', $headers) : array_search('jawaban_benar', $headers);
            $colBobot = array_search('bobot', $headers);

            // Kolom utama wajib ada di template Excel
            if ($colPertanyaan === false || $colOpsiA === false || $colOpsiB === false || $colOpsiC === false || $colOpsiD === false || $colJawaban === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format kolom Excel tidak sesuai template. Pastikan baris pertama berisi kolom: Pertanyaan, Opsi A, Opsi B, Opsi C, Opsi D, Jawaban Benar, Bobot.'
                ], 422);
            }

            $errors = [];
            $previewData = [];

            // Membaca baris soal (skip baris header indeks 0)
            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                // Lewati baris yang kosong sepenuhnya
                $isEmpty = true;
                foreach ($row as $cell) {
                    if (!is_null($cell) && trim((string)$cell) !== '') {
                        $isEmpty = false;
                        break;
                    }
                }
                if ($isEmpty) {
                    continue;
                }

                $rowNum = $i + 1; // Konversi nomor baris Excel asli
                
                $pertanyaan = isset($row[$colPertanyaan]) ? trim((string)$row[$colPertanyaan]) : '';
                $opsiA = isset($row[$colOpsiA]) ? trim((string)$row[$colOpsiA]) : '';
                $opsiB = isset($row[$colOpsiB]) ? trim((string)$row[$colOpsiB]) : '';
                $opsiC = isset($row[$colOpsiC]) ? trim((string)$row[$colOpsiC]) : '';
                $opsiD = isset($row[$colOpsiD]) ? trim((string)$row[$colOpsiD]) : '';
                $jawaban = isset($row[$colJawaban]) ? strtoupper(trim((string)$row[$colJawaban])) : '';
                
                $bobotVal = $colBobot !== false && isset($row[$colBobot]) && trim((string)$row[$colBobot]) !== '' 
                    ? trim((string)$row[$colBobot]) 
                    : '1.0';

                // Validasi data masukan kolom soal
                $rowErrors = [];
                if ($pertanyaan === '') {
                    $rowErrors[] = 'Pertanyaan tidak boleh kosong.';
                }
                if ($opsiA === '') {
                    $rowErrors[] = 'Opsi A tidak boleh kosong.';
                }
                if ($opsiB === '') {
                    $rowErrors[] = 'Opsi B tidak boleh kosong.';
                }
                if ($opsiC === '') {
                    $rowErrors[] = 'Opsi C tidak boleh kosong.';
                }
                if ($opsiD === '') {
                    $rowErrors[] = 'Opsi D tidak boleh kosong.';
                }
                if (!in_array($jawaban, ['A', 'B', 'C', 'D'])) {
                    $rowErrors[] = 'Jawaban Benar harus berupa A, B, C, atau D (nilai terbaca: "' . ($jawaban ?: 'kosong') . '").';
                }
                if ($bobotVal !== '' && !is_numeric($bobotVal)) {
                    $rowErrors[] = 'Bobot harus berupa angka.';
                }

                if (count($rowErrors) > 0) {
                    $errors[] = 'Baris ' . $rowNum . ': ' . implode(' ', $rowErrors);
                } else {
                    $previewData[] = [
                        'tipe_soal' => 'Pilihan Ganda',
                        'pertanyaan' => $pertanyaan,
                        'opsi_a' => $opsiA,
                        'opsi_b' => $opsiB,
                        'opsi_c' => $opsiC,
                        'opsi_d' => $opsiD,
                        'jawaban_benar' => $jawaban,
                        'bobot' => floatval($bobotVal ?: 1.0),
                    ];
                }
            }

            if (count($errors) > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terdapat kesalahan data pada file Excel Anda.',
                    'errors' => $errors
                ], 422);
            }

            if (count($previewData) === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ditemukan data soal dalam file Excel.'
                ], 422);
            }

            return response()->json([
                'success' => true,
                'data' => $previewData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membaca file Excel: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Memasukkan data soal hasil impor terverifikasi ke dalam database
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Ujian $ujian
     * @return \Illuminate\Http\JsonResponse
     */
    public function importSave(Request $request, Ujian $ujian): JsonResponse
    {
        if ($ujian->guru_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'soal_list' => 'required|array',
            'soal_list.*.pertanyaan' => 'required|string',
            'soal_list.*.opsi_a' => 'required|string',
            'soal_list.*.opsi_b' => 'required|string',
            'soal_list.*.opsi_c' => 'required|string',
            'soal_list.*.opsi_d' => 'required|string',
            'soal_list.*.jawaban_benar' => 'required|string|in:A,B,C,D',
            'soal_list.*.bobot' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            // Memasukkan list soal satu demi satu
            foreach ($request->soal_list as $item) {
                SoalUjian::create([
                    'ujian_id' => $ujian->id,
                    'tipe_soal' => $item['tipe_soal'] ?? 'Pilihan Ganda',
                    'pertanyaan' => $item['pertanyaan'],
                    'opsi_a' => $item['opsi_a'],
                    'opsi_b' => $item['opsi_b'],
                    'opsi_c' => $item['opsi_c'],
                    'opsi_d' => $item['opsi_d'],
                    'jawaban_benar' => $item['jawaban_benar'],
                    'bobot' => $item['bobot'],
                    'gambar' => null,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($request->soal_list) . ' soal berhasil disimpan ke database.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan soal: ' . $e->getMessage()
            ], 500);
        }
    }
}
