<?php

namespace App\Http\Controllers;

use App\Models\JanjiTemu;
use App\Models\Pasien;
use App\StoreClass\LogAktivitas;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LandingController extends Controller implements HasMiddleware
{
  /**
   * Constructor to apply middleware.
   */
  public static function middleware(): array
  {
    return [
      // new Middleware('guest', except: ['logout']),
    ];
  }

  public function landingIndex()
  {
    $dokterData = DB::table('dokter')
      ->select(
        'dokter.id',
        'dokter.nama_dokter',
        'dokter.deskripsi',
        'dokter.id_kategori_dokter',
        'dokter.id_user',
        'users.img_user',
        'kategori_dokter.kategori_dokter'
      )
      ->leftJoin('users', 'dokter.id_user', '=', 'users.id')
      ->leftJoin('kategori_dokter', 'dokter.id_kategori_dokter', '=', 'kategori_dokter.id')
      ->get();

    return view('frontend.page.landing')
      ->with([
        'dokterData' => $dokterData
      ]);
  }

  public function landingAbout()
  {
    $dokterData = DB::table('dokter')
      ->select(
        'dokter.id',
        'dokter.nama_dokter',
        'dokter.deskripsi',
        'dokter.id_kategori_dokter',
        'dokter.id_user',
        'users.img_user',
        'kategori_dokter.kategori_dokter'
      )
      ->leftJoin('users', 'dokter.id_user', '=', 'users.id')
      ->leftJoin('kategori_dokter', 'dokter.id_kategori_dokter', '=', 'kategori_dokter.id')
      ->get();

    return view('frontend.page.about')
      ->with([
        'dokterData' => $dokterData
      ]);
  }

  public function landingService()
  {
    return view('frontend.page.service');
  }

  public function landingContact()
  {
    return view('frontend.page.contact');
  }

  public function landingHistory()
  {
    $dataHistory = DB::table('janji_temu')
      ->select(
        'janji_temu.id',
        'janji_temu.tanggal',
        'janji_temu.keterangan',
        'janji_temu.status_verif',
        'janji_temu.id_jadwal_dokter',
        'jadwal_dokter.id_ruangan',
        'ruangan.id_dokter',
        'dokter.nama_dokter',
        'janji_temu.id_pasien',
        'pasien.id_user',
      )
      ->leftJoin('jadwal_dokter', 'janji_temu.id_jadwal_dokter', '=', 'jadwal_dokter.id')
      ->leftJoin('ruangan', 'jadwal_dokter.id_ruangan', '=', 'ruangan.id')
      ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id')
      ->leftJoin('pasien', 'janji_temu.id_pasien', '=', 'pasien.id')
      ->where('pasien.id_user', Auth::user()->id)
      ->get();

    $dataHistory = $dataHistory->map(function ($item) {
      $item->tanggal = Carbon::parse($item->tanggal)->locale('id')->isoFormat('D MMMM Y');
      return $item;
    });

    return view('frontend.page.history')
      ->with([
        'dataHistory' => $dataHistory
      ]);
  }

  public function landingJadwal()
  {
    return view('frontend.page.jadwal');
  }

  public function landingProfilePasien()
  {
    $user = Auth::user();
    $pasien = Pasien::where('id_user', $user->id)->first();

    return view('frontend.page.profile', compact('user', 'pasien'));
  }

  public function pasienUpdate(Request $request)
  {
    $user = Auth::user();
    $pasien = Pasien::where('id_user', $user->id)->first();
    $pasienId = $pasien ? $pasien->id : 'NULL';
    $validatedData = $request->validate([
      'nama_pasien' => 'required|string|max:255',
      'tanggal_lahir' => 'required|date',
      'jenis_kelamin' => 'required|in:L,P',
      'nik' => "required|numeric|digits:16|unique:pasien,nik,{$pasienId}",
      'no_hp' => 'required|string|max:15|starts_with:08',
      'alamat' => 'required|string',
      'email_pasien' => "required|email|unique:pasien,email_pasien,{$pasienId}",
      'username' => "required|string|max:50|unique:users,username,{$user->id}",
      'password' => 'nullable|string|min:8|confirmed',
      'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ], [
      'nama_pasien.required' => 'Nama pasien harus diisi.',
      'nama_pasien.string' => 'Nama pasien harus berupa teks.',
      'nama_pasien.max' => 'Nama pasien maksimal 255 karakter.',
      'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
      'tanggal_lahir.date' => 'Tanggal lahir tidak valid.',
      'jenis_kelamin.required' => 'Jenis kelamin harus diisi.',
      'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
      'nik.required' => 'NIK harus diisi.',
      'nik.numeric' => 'NIK harus berupa angka.',
      'nik.digits' => 'NIK harus 16 digit.',
      'nik.unique' => 'NIK sudah digunakan oleh pasien lain.',
      'email_pasien.required' => 'Email harus diisi.',
      'email_pasien.email' => 'Email tidak valid.',
      'email_pasien.unique' => 'Email sudah digunakan oleh pengguna lain.',
      'no_hp.required' => 'Nomor HP harus diisi.',
      'no_hp.string' => 'Nomor HP harus berupa teks.',
      'no_hp.max' => 'Nomor HP maksimal 15 karakter.',
      'no_hp.starts_with' => 'Nomor HP harus diawali dengan 08.',
      'alamat.required' => 'Alamat harus diisi.',
      'alamat.string' => 'Alamat harus berupa teks.',
      'username.required' => 'Username harus diisi.',
      'username.string' => 'Username harus berupa teks.',
      'username.max' => 'Username maksimal 50 karakter.',
      'username.unique' => 'Username sudah digunakan oleh pengguna lain.',
      'password.confirmed' => 'Konfirmasi password tidak sesuai.',
      'profile_photo.image' => 'Foto profil harus berupa gambar.',
      'profile_photo.mimes' => 'Foto profil harus berformat jpeg, png, jpg, atau gif.',
      'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
    ]);

    DB::beginTransaction();

    try {
      if ($pasien) {
        $pasien->update([
          'nama_pasien' => $validatedData['nama_pasien'],
          'tanggal_lahir' => $validatedData['tanggal_lahir'],
          'jenis_kelamin' => $validatedData['jenis_kelamin'],
          'nik' => $validatedData['nik'],
          'no_hp' => $validatedData['no_hp'],
          'alamat' => $validatedData['alamat'],
          'email_pasien' => $validatedData['email_pasien'],
        ]);
      } else {
        Pasien::create([
          'id' => Str::uuid(),
          'nama_pasien' => $validatedData['nama_pasien'],
          'tanggal_lahir' => $validatedData['tanggal_lahir'],
          'jenis_kelamin' => $validatedData['jenis_kelamin'],
          'nik' => $validatedData['nik'],
          'no_hp' => $validatedData['no_hp'],
          'alamat' => $validatedData['alamat'],
          'email_pasien' => $validatedData['email'],
          'id_user' => $user->id,
        ]);
      }

      $user->name = $validatedData['nama_pasien'];
      $user->username = $validatedData['username'];

      if (!empty($validatedData['password'])) {
        $user->password = Hash::make($validatedData['password']);
      }

      if ($request->hasFile('profile_photo')) {
        $image = $request->file('profile_photo');
        $image_name = time() . '.' . $image->extension();
        $image->storeAs('public/profile', $image_name);

        if ($user->img_user && Storage::exists('public/profile/' . $user->img_user)) {
          Storage::delete('public/profile/' . $user->img_user);
        }

        $user->img_user = "profile/" . $image_name;
      }

      $user->save();

      DB::commit();

      LogAktivitas::log('Profil berhasil diperbarui', $request->url(), $request->all(), null, Auth::user()->id);

      return response()->json(['message' => 'Profil berhasil diperbarui!']);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(['message' => 'Terjadi kesalahan, silakan coba lagi.'], 500);
    }
  }



  public function detailHistory($id)
  {
    $janjiTemu = JanjiTemu::select(
      'janji_temu.id',
      'janji_temu.id_pasien',
      'janji_temu.id_jadwal_dokter',
      'janji_temu.status_verif',
      'janji_temu.keterangan',
      'janji_temu.tanggal',
      'pasien.id_user',
      'pasien.nama_pasien',
      'jadwal_dokter.jam_awal',
      'jadwal_dokter.jam_akhir',
      'jadwal_dokter.id_ruangan',
      'ruangan.nama_ruangan',
      'ruangan.id_dokter',
      'dokter.nama_dokter',
    )
      ->leftJoin('pasien', 'janji_temu.id_pasien', '=', 'pasien.id')
      ->leftJoin('jadwal_dokter', 'janji_temu.id_jadwal_dokter', '=', 'jadwal_dokter.id')
      ->leftJoin('ruangan', 'jadwal_dokter.id_ruangan', '=', 'ruangan.id')
      ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id')
      ->orderBy('janji_temu.tanggal', 'desc')
      ->where('pasien.id_user', Auth::user()->id)
      ->where('janji_temu.id', '=', $id)->first();

    Carbon::setLocale('id');
    $janjiTemu->tanggal = Carbon::parse($janjiTemu->tanggal)->translatedFormat('d F Y');
    $janjiTemu->jam_awal = Carbon::parse($janjiTemu->jam_awal)->format('H:i');
    $janjiTemu->jam_akhir = Carbon::parse($janjiTemu->jam_akhir)->format('H:i');

    return response()->json($janjiTemu);
  }

  public function storeJanjiTemu(Request $request)
  {
    $request->validate([
      'id_kategori_dokter' => 'required|exists:kategori_dokter,id',
      'id_jadwal_dokter' => 'required|exists:jadwal_dokter,id',
      'tanggal' => 'required|date',
      'keterangan' => 'required|string',
    ], [
      'id_kategori_dokter.required' => 'Kategori dokter harus diisi.',
      'id_kategori_dokter.exists' => 'Kategori dokter tidak valid.',
      'id_jadwal_dokter.required' => 'Jadwal dokter harus diisi.',
      'id_jadwal_dokter.exists' => 'Jadwal dokter tidak valid.',
      'tanggal.required' => 'Tanggal harus diisi.',
      'tanggal.date' => 'Tanggal tidak valid.',
      'keterangan.required' => 'Keterangan harus diisi.',
      'keterangan.string' => 'Keterangan harus berupa teks.',
    ]);

    $userID = Auth::user()->id;
    $pasien = DB::table('pasien')->where('id_user', $userID)->first();

    $data = [
      'id' => Str::uuid(),
      'tanggal' => $request->tanggal,
      'keterangan' => $request->keterangan,
      'status_verif' => 'Belum Verifikasi',
      'id_pasien' => $pasien->id,
      'id_jadwal_dokter' => $request->id_jadwal_dokter,
    ];

    try {
      JanjiTemu::create($data);
      LogAktivitas::log('Janji temu berhasil dibuat', $request->url(), $request->all(), null, $userID);
      return response()->json(['success' => true, 'message' => 'Janji temu berhasil dibuat']);
    } catch (Exception $e) {
      return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
  }
}
