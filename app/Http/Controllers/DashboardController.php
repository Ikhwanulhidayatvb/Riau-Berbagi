<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Donatur;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Withdraw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
  public function index(Request $request)
  {
    $year = (int) $request->query('year', now()->year);
    $month = (int) $request->query('month', 0); // 0 = semua bulan

    // Summary
    $donaturPaid     = Donatur::where('statusPay', true)->count();
    $donaturPending  = Donatur::where('statusPay', false)->count();
    $totalDonasiQuery = Donatur::whereYear('created_at', $year)
      ->where('statusPay', true);

    if ($month !== 0) {
      $totalDonasiQuery->whereMonth('created_at', $month);
    }

    $totalDonasi = (int) $totalDonasiQuery->sum('nominal');
    $filteredDonations = Donatur::whereYear('created_at', $year)
      ->where('statusPay', true)
      ->when($month !== 0, function ($q) use ($month) {
        $q->whereMonth('created_at', $month);
      })
      ->latest()
      ->get();

    $totalCampAktif  = Campaign::where('statusAktif', true)->count();
    $categoriesCount = Category::count();
    $users           = User::all();
    $usersCount      = $users->count();

    // Platform fee
    $feeRate          = (float) config('app.platform_fee_rate', 0.05);
    $platformFeeTotal = (int) floor($totalDonasi * $feeRate);

    // Donasi per bulan (COUNT)
    $monthlyCount = Donatur::selectRaw('MONTH(created_at) as m, COUNT(*) as c')
      ->whereYear('created_at', $year)
      ->where('statusPay', true)
      ->groupBy('m')
      ->pluck('c', 'm')
      ->all();

    // Donasi per bulan (SUM nominal)
    $sumPerMonth = Donatur::selectRaw('MONTH(created_at) as m, SUM(nominal) as s')
      ->whereYear('created_at', $year)
      ->where('statusPay', true)
      ->groupBy('m')
      ->pluck('s', 'm')
      ->all();

    // Normalisasi 12 bulan
    $counts            = array_fill(1, 12, 0);
    $monthlyDonations  = array_fill(1, 12, 0);
    $monthlyFees       = array_fill(1, 12, 0);

    foreach ($monthlyCount as $m => $c) {
      $counts[(int)$m] = (int)$c;
    }
    foreach ($sumPerMonth as $m => $s) {
      $s = (int)$s;
      $monthlyDonations[(int)$m] = $s;
      $monthlyFees[(int)$m]      = (int) floor($s * $feeRate);
    }

    return view('backend.index', [
      // summary
      'totalDonatur'   => $donaturPaid,
      'donaturPaid'    => $donaturPaid,
      'donaturPending' => $donaturPending,
      'donaturNoPay'   => $donaturPending,
      'totalDonasi'    => $totalDonasi,
      'categories'     => $categoriesCount,
      'totalCamp'      => $totalCampAktif,
      'user'           => $users,
      'userCount'      => $usersCount,
      'year'           => $year,

      'selectedMonth'     => $month,
      'filteredDonations' => $filteredDonations,

      // fee
      'feeRate'          => $feeRate,
      'platformFeeTotal' => $platformFeeTotal,
      'monthlyFees'      => array_values($monthlyFees),

      // donasi (Rp) per bulan untuk chart
      'monthlyDonations' => array_values($monthlyDonations),

      // count per bulan (kompat dgn blade lama)
      'jan' => $counts[1],
      'feb' => $counts[2],
      'mar' => $counts[3],
      'apr' => $counts[4],
      'mei' => $counts[5],
      'jun' => $counts[6],
      'jul' => $counts[7],
      'ags' => $counts[8],
      'sep' => $counts[9],
      'okt' => $counts[10],
      'nov' => $counts[11],
      'des' => $counts[12],
    ]);
  }

  public function admin(Request $request)
  {
    $q = User::query();

    if ($request->filled('search')) {
      $search = $request->search;
      $q->where(function ($qq) use ($search) {
        $qq->where('name', 'like', "%$search%")
          ->orWhere('email', 'like', "%$search%");
      });
    }

    $users = $q->latest()->paginate(10)->withQueryString();

    return view('backend.admin.index', compact('users'));
  }


  public function editAdmin($id)
  {
    $users = User::findOrFail($id);
    return view('backend.admin.edit', ['users' => $users]);
  }

  public function updateAdmin($id, Request $request)
  {
    $user = User::findOrFail($id);

    $request->validate([
      'role' => ['required', 'in:admin,user'],
      'password' => ['nullable', 'min:6'],
    ]);

    $user->role = $request->role;

    if ($request->filled('password')) {
      $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('admin')->with('success', 'User berhasil diperbarui.');
  }
  public function destroyAdmin($id)
  {
    $user = User::findOrFail($id);

    // admin tidak boleh menghapus dirinya sendiri
    if (Auth::id() === $user->id) {
      return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
    }

    $user->delete();

    return redirect()->route('admin')->with('success', 'User berhasil dihapus.');
  }



  // =========================
  //   WITHDRAW (ADMIN ONLY)
  // =========================

  public function withdraw()
  {
    // optional: kunci hanya admin
    abort_unless(Auth::check() && strtolower(Auth::user()->role) === 'admin', 403);

    $withdraw = Withdraw::latest()->get();
    return view('backend.withdraw.index', ['withdraw' => $withdraw]);
  }

  public function withdrawedit($id)
  {
    abort_unless(Auth::check() && strtolower(Auth::user()->role) === 'admin', 403);

    $withdraw = Withdraw::findOrFail($id);
    return view('backend.withdraw.edit', ['withdraw' => $withdraw]);
  }

  public function withdrawupdate($id, Request $request)
  {
    abort_unless(Auth::check() && strtolower(Auth::user()->role) === 'admin', 403);

    $request->validate(['status' => 'required|in:0,1']);
    $withdraw = Withdraw::findOrFail($id);
    $withdraw->status = (int) $request->input('status');
    $withdraw->save();

    return redirect()->route('d.withdraw')->with('success', 'Status withdraw diperbarui.');
  }

  public function payoutIndex()
  {
    abort_unless(Auth::check() && strtolower(Auth::user()->role) === 'admin', 403);

    // Ambil semua campaign + hitung sisa saldo = 80% collected - total withdraw (pending+success)
    $campaigns = Campaign::with('withdraw')->latest()->get()->map(function ($c) {
      $collected   = (int) ($c->collected ?? 0);
      $feeRate     = (float) config('app.platform_fee_rate', 0.05);
      $saldoBersih = (int) floor(($c->collected ?? 0) * (1 - $feeRate));
      $terpakai    = (int) \App\Models\Withdraw::where('campaign_id', $c->id)->sum('nominal');
      $sisa        = max(0, $saldoBersih - $terpakai);

      return (object) [
        'id'          => $c->id,
        'title'       => $c->title,
        'collected'   => $collected,
        'saldoBersih' => $saldoBersih,
        'sisa'        => $sisa,
        'ewallet'     => $c->ewallet ?? 'DANA',
        'nohp'        => $c->nohp ?? '',
        'owner'       => User::find($c->user_id)?->name ?? '-',
        'owner_email' => User::find($c->user_id)?->email ?? null,
      ];
    });

    return view('backend.withdraw.payout', compact('campaigns'));
  }

  public function payoutStore(Request $request)
  {
    abort_unless(Auth::check() && strtolower(Auth::user()->role) === 'admin', 403);

    $data = $request->validate([
      'campaign_id' => ['required', 'integer', 'exists:campaigns,id'],
      'nominal'     => ['required', 'integer', 'min:1000'],
      'ewallet'     => ['required', 'string', 'max:50'],
      'nohp'        => ['required', 'string', 'max:30'],
      'mark_success' => ['nullable', 'boolean'], // centang bila sudah transfer manual
    ]);

    $mark = $request->boolean('mark_success');

    DB::transaction(function () use ($data, $mark) {
      $camp = \App\Models\Campaign::lockForUpdate()->findOrFail($data['campaign_id']);
      $feeRate     = (float) config('app.platform_fee_rate', 0.05);
      $collected   = (int) ($camp->collected ?? 0);
      $saldoBersih = (int) floor($collected * (1 - $feeRate));

      $terpakai = (int) \App\Models\Withdraw::where('campaign_id', $camp->id)->sum('nominal');
      $sisa     = max(0, $saldoBersih - $terpakai);

      if ($data['nominal'] > $sisa) {
        throw \Illuminate\Validation\ValidationException::withMessages([
          'nominal' => 'Nominal melebihi sisa saldo. Sisa: Rp ' . number_format($sisa, 0, ',', '.'),
        ]);
      }

      $owner = \App\Models\User::find($camp->user_id);

      \App\Models\Withdraw::create([
        'name'        => $owner?->name ?? 'Admin Payout',
        'user_id'     => $owner?->id,
        'campaign_id' => $camp->id,
        'email'       => $owner?->email,
        'nominal'     => (int) $data['nominal'],
        'ewallet'     => $data['ewallet'],
        'nohp'        => $data['nohp'],
        'status'      => $mark ? 1 : 0,  // <-- pakai $mark
      ]);
    });

    return back()->with('success', 'Payout tercatat. ' . ($mark ? 'Ditandai Success.' : 'Masih Pending.'));
  }
  public function unpaid(Request $request)
  {
    $status = (string) $request->query('status', '');

    // sekarang termasuk SUCCESS
    $valid  = ['pending', 'expire', 'cancel', 'deny', 'success'];

    $q = Donatur::with('campaign:id,title')
      ->latest(); // TIDAK dibatasi statusPay lagi

    if ($status !== '' && in_array($status, $valid, true)) {

      if ($status === 'success') {
        // transaksi berhasil
        $q->where('statusPay', true);
      } elseif ($status === 'pending') {
        // pending = null atau 'pending'
        $q->where(function ($qq) {
          $qq->whereNull('payment_status')
            ->orWhere('payment_status', 'pending');
        })->where('statusPay', false);
      } else {
        // gagal: expire, cancel, deny
        $q->where('payment_status', $status)
          ->where('statusPay', false);
      }
    }

    $donaturs = $q->paginate(20)->withQueryString();

    return view('backend.donations.unpaid', [
      'donaturs'      => $donaturs,
      'currentStatus' => $status,
    ]);
  }


  // --- hapus massal terpilih
  public function unpaidBulkDelete(Request $req)
  {
    $ids = (array) $req->input('ids', []);

    Donatur::whereIn('id', $ids)
      ->where('statusPay', false) // PROTEK: success tidak bisa dihapus
      ->delete();

    return back()->with('success', 'Data terpilih dihapus.');
  }


  // --- hapus semua sesuai filter aktif
  public function unpaidDeleteAll(Request $req)
  {
    $status = $req->input('status');

    $q = Donatur::where('statusPay', false); // success aman

    if (in_array($status, ['pending', 'expire', 'cancel', 'deny'], true)) {
      $q->where('payment_status', $status);
    }

    $q->delete();

    return back()->with('success', 'Semua data (sesuai filter) dihapus.');
  }
}
