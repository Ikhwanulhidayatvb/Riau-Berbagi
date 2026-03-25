<?php

namespace App\Http\Controllers;

use App\Mail\WithdrawRequest;
use App\Models\User;
use Inertia\Inertia;
use App\Models\Donatur;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Withdraw;
use App\Mail\RegisterEmail;
use Illuminate\Http\Request;
use App\Mail\DonasiInputEmail;
use App\Mail\EmailForDonatur;
use App\Mail\Withdraw as MailWithdraw;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class  HomeController extends Controller
{
  public function home()
  {
    $appBase = rtrim(config('app.url'), '/');
    $imgBase = $appBase . '/img/';

    return Inertia::render('frontend/Homepage', [
      'campaigns' => fn() => \App\Models\Campaign::query()
        ->select(['id', 'title', 'img', 'price', 'collected', 'category_id']) // ← penting!
        ->with(['category:id,title,slug,file'])
        ->where('statusAktif', true)
        ->latest()
        ->get()
        ->map(function ($c) use ($imgBase) {
          $cat = $c->category ? [
            'id'    => $c->category->id,
            'title' => $c->category->title,
            'slug'  => $c->category->slug,
            'icon'  => $c->category->file
              ? (preg_match('#^https?://#i', $c->category->file)
                ? $c->category->file
                : $imgBase . ltrim($c->category->file, '/'))
              : null,
          ] : null;

          return [
            'id'        => $c->id,
            'title'     => $c->title,
            'img'       => $c->img,        // accessor kamu
            'price'     => (int) $c->price,
            'collected' => (int) $c->collected,
            'progress'  => $c->progress ?? 0,
            'category'  => $cat,          // ← kirim ke FE
          ];
        })
        ->values(),

      // ===== Kategori (untuk halaman /donasi dsb) =====
      'categories' => fn() => \App\Models\Category::query()
        ->select(['id', 'title', 'file'])
        ->get()
        ->map(function ($cat) use ($imgBase) {
          $file = $cat->file;
          if ($file && !preg_match('#^https?://#i', $file)) {
            $file = $imgBase . ltrim($file, '/');
          }
          return ['id' => $cat->id, 'title' => $cat->title, 'file' => $file];
        })
        ->values(),

      // gambar statis hero/slider
      'data' => [
        ['id' => 1, 'img' => $imgBase . 'anak kecil.jpg'],
        ['id' => 2, 'img' => $imgBase . 'pekanbaru.jpg'],
        ['id' => 3, 'img' => $imgBase . 'bersedekah.jpg'],
        ['id' => 4, 'img' => $imgBase . 'pekanbaru g.jpg'],
      ],
      'justPaid' => session('justPaid'),
    ]);
  }


  // HomeController@detail
  public function detail($id)
  {
    return Inertia::render('frontend/DetailCampaign', [
      'campaign' => fn() =>
      Campaign::select(
        'id',
        'title',
        'img',
        'price',
        'collected',
        'description',
        'user_id',
        'address',
        'maps_url',
        'time' // 🟢 Tambahkan ini
      )->findOrFail($id),

      'donaturs' => fn() => Donatur::where('campaign_id', $id)
        ->where('statusPay', true)
        ->latest()
        ->get(['id', 'name', 'nominal', 'message', 'like', 'created_at'])
        ->map(fn($d) => [
          'id'         => $d->id,
          'name'       => $d->name,
          'nominal'    => (int) $d->nominal,
          'message'    => $d->message,
          'like'       => (int) ($d->like ?? 0),
          'created_at' => optional($d->created_at)->toIso8601String(),
        ])
        ->values(),


      'messDonaturs' => fn() => Donatur::where('campaign_id', $id)
        ->where('statusPay', true)
        ->whereNotNull('message')
        ->get(['id', 'name', 'message', 'like', 'created_at'])
        ->map(fn($d) => [
          'id'         => $d->id,
          'name'       => $d->name,
          'message'    => $d->message,
          'like'       => (int) ($d->like ?? 0),
          'created_at' => optional($d->created_at)->toIso8601String(),
        ])
        ->values(),
    ]);
  }

  public function like($id, Request $request)
  {
    $donatur = Donatur::findOrFail($id);
    $like = $request->input('count');
    $donatur->update(['like' => $like]);
    return response()->json(['message' => 'Like berhasil'], 200);
  }
  public function list()
  {
    $campaigns = Campaign::where('statusAktif', true)
      ->latest()
      ->with(['donaturs' => function ($q) {
        $q->select(['id', 'name', 'nominal', 'campaign_id'])
          ->where('statusPay', true)
          ->latest();
      }])
      ->get();

    // Tidak perlu set $campaign->img secara manual: accessor sudah mengurus URL
    return Inertia::render('frontend/ListPage', [
      'campaigns' => $campaigns,
    ]);
  }

  public function categories()
  {
    $base = rtrim((string) env('MASTER_IMG_URL', url('/')), '/') . '/img/';

    $categories = Category::select('id', 'title', 'file')
      ->orderBy('title')
      ->get()
      ->map(function ($c) use ($base) {
        $file = $c->file;
        if ($file && !preg_match('#^https?://#i', $file)) {
          $file = $base . ltrim($file, '/');
        }
        return [
          'id'    => $c->id,
          'title' => $c->title,
          'file'  => $file,
        ];
      })
      ->values();

    return Inertia::render('frontend/CategoriesPage', [
      'categories' => $categories,
    ]);
  }

  public function create($id)
  {
    $campaignID = $id;
    return view('frontend/checkout', compact('campaignID'));
    // return Inertia::render('frontend/FormDonasi', ['campaignID' => $campaignID]);
  }
  public function store(Request $request)
  {
    // 1) Validasi + sanitize
    $validated = $request->validate([
      'name'        => ['required', 'string', 'max:100'],
      'email'       => ['required', 'string', 'max:150'],
      'campaign_id' => ['required', 'integer'],
      'nominal'     => ['required', 'integer', 'min:1000'],
      // 'phone'     => ['nullable','string','max:20'],
      // 'message'   => ['nullable','string','max:500'],
    ]);

    $email = strtolower(trim(filter_var($validated['email'], FILTER_SANITIZE_EMAIL)));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      return back()->withErrors(['email' => 'Format email tidak valid'])->withInput();
    }

    // 2) Simpan donatur (belum paid)
    $donasi = new Donatur();
    $donasi->name        = trim($validated['name']);
    $donasi->email       = $email;
    $donasi->nominal     = (int) $validated['nominal'];
    $donasi->campaign_id = (int) $validated['campaign_id'];
    $donasi->message     = $request->message;
    $gross_amount        = (int) $validated['nominal'];

    // 3) Midtrans config
    \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
    \Midtrans\Config::$isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
    \Midtrans\Config::$isSanitized  = filter_var(env('MIDTRANS_IS_SANITIZED', true),  FILTER_VALIDATE_BOOLEAN);
    \Midtrans\Config::$is3ds        = filter_var(env('MIDTRANS_IS_3DS', true),        FILTER_VALIDATE_BOOLEAN);

    // 4) cURL options (AMAN untuk sandbox lokal)
    if (!is_array(\Midtrans\Config::$curlOptions)) {
      \Midtrans\Config::$curlOptions = [];
    }
    // header WAJIB ada (jangan kosongin)
    if (!isset(\Midtrans\Config::$curlOptions[CURLOPT_HTTPHEADER])) {
      \Midtrans\Config::$curlOptions[CURLOPT_HTTPHEADER] = [
        'Content-Type: application/json',
        'Accept: application/json',
      ];
    }
    \Midtrans\Config::$curlOptions[CURLOPT_IPRESOLVE]       = CURL_IPRESOLVE_V4;
    \Midtrans\Config::$curlOptions[CURLOPT_SSL_CIPHER_LIST] = 'DEFAULT@SECLEVEL=1';

    if (app()->environment('local')) {
      // lokal sandbox: no-verify (biar gak ribet Schannel)
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYHOST] = 0;
      // JANGAN set CAINFO di lokal
    } else {
      // production: verify ON + CA bundle
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = true;
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYHOST] = 2;
      if (!empty(env('CURL_CAFILE'))) {
        \Midtrans\Config::$curlOptions[CURLOPT_CAINFO] = env('CURL_CAFILE'); // atur di .env kalau perlu
      }
    }

    // 5) Data transaksi
    $orderId = 'ORDER-' . uniqid();

    $parts     = preg_split('/\s+/', $donasi->name, 2);
    $firstName = $parts[0] ?? $donasi->name;
    $lastName  = $parts[1] ?? '';
    $base = rtrim(config('app.url'), '/');
    $enabledPayments = ['bank_transfer', 'qris', 'gopay', 'shopeepay', 'echannel', 'permata_va', 'bca_va', 'bni_va', 'bri_va', 'other_va', 'dana']; // tambah metode lain kalau mau

    $params = [
      'transaction_details' => [
        'order_id'     => $orderId,
        'gross_amount' => $gross_amount,
      ],
      'customer_details' => [/* ... */],
      'callbacks' => [
        'finish'  => url('/sukses/payment?order_id=' . $orderId),
        'pending' => url('/menunggu/payment'),
        'error'   => url('/gagal/payment'),
      ],
      'enabled_payments' => ['bank_transfer', 'qris', 'gopay', 'shopeepay', 'echannel', 'permata_va', 'bca_va', 'bni_va', 'bri_va', 'other_va', 'dana'],
    ];

    // 6) Ambil Snap Token
    try {
      $snapToken = \Midtrans\Snap::getSnapToken($params);
    } catch (\Throwable $e) {
      \Log::error('Midtrans Snap error', [
        'msg'      => $e->getMessage(),
        'curl_ver' => function_exists('curl_version') ? curl_version() : null,
      ]);
      return response('Midtrans error: ' . $e->getMessage(), 500);
    }

    // 7) Simpan token & order_id lalu kirim ke view
    $donasi->snap_token = $snapToken;
    $donasi->order_id   = $orderId;
    $donasi->payment_status = 'pending';
    $donasi->save();

    return view('frontend.payment', compact('snapToken', 'orderId'));
  }

  public function payment($orderId)
  {
    // === Midtrans config ===
    \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
    \Midtrans\Config::$isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
    \Midtrans\Config::$isSanitized  = filter_var(env('MIDTRANS_IS_SANITIZED', true),  FILTER_VALIDATE_BOOLEAN);
    \Midtrans\Config::$is3ds        = filter_var(env('MIDTRANS_IS_3DS', true),        FILTER_VALIDATE_BOOLEAN);

    if (!is_array(\Midtrans\Config::$curlOptions)) {
      \Midtrans\Config::$curlOptions = [];
    }
    if (!isset(\Midtrans\Config::$curlOptions[CURLOPT_HTTPHEADER])) {
      \Midtrans\Config::$curlOptions[CURLOPT_HTTPHEADER] = [
        'Content-Type: application/json',
        'Accept: application/json',
      ];
    }
    \Midtrans\Config::$curlOptions[CURLOPT_IPRESOLVE]       = CURL_IPRESOLVE_V4;
    \Midtrans\Config::$curlOptions[CURLOPT_SSL_CIPHER_LIST] = 'DEFAULT@SECLEVEL=1';

    if (app()->environment('local')) {
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYHOST] = 0;
    } else {
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = true;
      \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYHOST] = 2;
      if (!empty(env('CURL_CAFILE'))) {
        \Midtrans\Config::$curlOptions[CURLOPT_CAINFO] = env('CURL_CAFILE');
      }
    }

    // === Ambil data lokal ===
    $donatur  = Donatur::where('order_id', $orderId)->firstOrFail();
    $campaign = Campaign::findOrFail($donatur->campaign_id);

    // === Cek status Midtrans ===
    try {
      $statusObj   = \Midtrans\Transaction::status($orderId);
      $trxStatus   = $statusObj->transaction_status ?? 'unknown';
      $fraud       = $statusObj->fraud_status ?? null;
      $paymentType = $statusObj->payment_type ?? null;
    } catch (\Throwable $e) {
      \Log::warning('MIDTRANS_STATUS_FALLBACK', [
        'order_id' => $orderId,
        'msg' => $e->getMessage()
      ]);
      $trxStatus   = 'pending';
      $fraud       = null;
      $paymentType = null;
    }

    // settlement (e-wallet/VA) atau capture + fraud accept (CC)
    $isSuccess = $trxStatus === 'settlement'
      || ($trxStatus === 'capture' && ($fraud === null || $fraud === 'accept'));

    if ($isSuccess) {
      // ⬇️ Simpan status sukses + tandai paid + tambah collected
      DB::transaction(function () use ($campaign, $donatur, $trxStatus, $paymentType, $fraud) {
        $camp = Campaign::whereKey($campaign->id)->lockForUpdate()->first();
        $don  = Donatur::whereKey($donatur->id)->lockForUpdate()->first();

        if (!$don->statusPay) {
          $camp->increment('collected', (int) $don->nominal);
        }

        $don->update([
          'statusPay'      => true,
          'payment_status' => $trxStatus,     // ⬅️ NEW
          'payment_type'   => $paymentType,   // ⬅️ NEW
          'fraud_status'   => $fraud,         // ⬅️ NEW
          'paid_at'        => $don->paid_at ?: now(), // ⬅️ NEW
        ]);
      });

      session()->flash('justPaid', now()->timestamp);

      return Inertia::render('frontend/TerimaKasih', [
        'donatur'      => $donatur->fresh(),
        'campaign'     => $campaign->fresh(),
        'status'       => $trxStatus,
        'payment_type' => $paymentType,
        'fraud'        => $fraud,
        'success'      => true,
      ]);
    }

    // ⬇️ Pending / expire / cancel / deny → simpan status-nya juga
    $donatur->update([
      'payment_status' => $trxStatus,        // ⬅️ NEW
      'payment_type'   => $paymentType,      // ⬅️ NEW
      'fraud_status'   => $fraud,            // ⬅️ NEW
      'expired_at'     => $trxStatus === 'expire' ? now() : $donatur->expired_at, // ⬅️ NEW
    ]);

    return Inertia::render('frontend/TerimaKasih', [
      'donatur'      => $donatur->fresh(),
      'campaign'     => $campaign->fresh(),
      'status'       => $trxStatus,
      'payment_type' => $paymentType,
      'fraud'        => $fraud,
      'success'      => false,
    ]);
  }

  public function midtransNotify(Request $req)
  {
    \Log::info('MIDTRANS_NOTIFY_IN', $req->all());

    // samakan config
    \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
    \Midtrans\Config::$isProduction = (bool) env('MIDTRANS_IS_PRODUCTION', false);

    $orderId     = $req->input('order_id');
    $status      = $req->input('transaction_status');
    $fraud       = $req->input('fraud_status');
    $statusCode  = $req->input('status_code');
    $grossAmount = $req->input('gross_amount');
    $signature   = $req->input('signature_key');

    if (!$orderId || !$status || !$statusCode || !$grossAmount || !$signature) {
      return response()->json(['message' => 'bad payload'], 400);
    }

    // verifikasi signature
    $serverKey = env('MIDTRANS_SERVER_KEY');
    $calc = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
    if (!hash_equals($calc, $signature)) {
      \Log::warning('MIDTRANS_INVALID_SIGNATURE', compact('orderId'));
      return response()->json(['message' => 'invalid signature'], 403);
    }

    $isSuccess = in_array($status, ['settlement', 'capture'], true)
      && ($fraud === null || $fraud === 'accept');

    if ($isSuccess) {
      DB::transaction(function () use ($orderId, $status) {
        $don = Donatur::where('order_id', $orderId)->lockForUpdate()->first();
        if (!$don) return;

        $camp = Campaign::whereKey($don->campaign_id)->lockForUpdate()->first();
        if (!$camp) return;

        if (!$don->statusPay) {
          $camp->increment('collected', (int) $don->nominal);
          $don->update([
            'statusPay'       => true,
            'payment_status'  => $status,                      // settlement / capture
            'payment_type'    => request('payment_type'),
            'fraud_status'    => request('fraud_status'),
            'paid_at'         => now(),
          ]);
        } else {
          // kalau sudah paid, tetap sinkronkan status/type terbaru
          $don->update([
            'payment_status'  => $status,
            'payment_type'    => request('payment_type'),
            'fraud_status'    => request('fraud_status'),
          ]);
        }
      });
    } else {
      // pending/expire/cancel/deny → simpan status terakhir
      Donatur::where('order_id', $orderId)->update([
        'payment_status' => $status,
        'payment_type'   => $req->input('payment_type'),
        'fraud_status'   => $fraud,
        'expired_at'     => $status === 'expire' ? now() : null,
      ]);
    }
    return response()->json(['message' => 'ok']);
  }

  public function paymentFromFinish(Request $request)
  {
    $orderId = $request->query('order_id') ?? $request->query('orderId');
    if (!$orderId) {
      \Log::warning('FINISH_WITHOUT_ORDER_ID', ['qs' => $request->query()]);
      return Inertia::render('frontend/TerimaKasih', [
        'status' => 'unknown',
        'payment_type' => null,
        'fraud' => null,
      ]);
    }
    return $this->payment($orderId);
  }

  public function rincian($id)
  {
    $campaign = Campaign::findOrFail($id);

    $feeRate   = (float) config('app.platform_fee_rate', 0.05);
    $collected = (int) ($campaign->collected ?? 0);

    // hanya withdraw sukses
    $withdrawn = (int) Withdraw::where('campaign_id', $campaign->id)
      ->where('status', 1)
      ->sum('nominal');

    // hitung di server biar konsisten
    $biayaKelola    = (int) floor($collected * $feeRate);
    $danaPenggalang = $collected - $biayaKelola;
    $sisaDana       = max(0, $danaPenggalang - $withdrawn);

    return Inertia::render('frontend/RincianPage', [
      'campaign'       => $campaign,
      'feeRate'        => $feeRate,
      'nominalsCount'  => $withdrawn,       // tetap kirim jika dipakai di UI
      'biayaKelola'    => $biayaKelola,
      'danaPenggalang' => $danaPenggalang,
      'sisaDana'       => $sisaDana,
    ]);
  }

  public function galang()
  {
    $categories = Category::all();
    foreach ($categories as $category) {
      $category->file = env('MASTER_IMG_URL') . 'img/' . $category->file;
    }
    return Inertia::render('frontend/GalangDana', ['categories' => $categories]);
  }

  public function withdraw()
  {
    $user_id  = \Auth::id();
    $campaigns = \App\Models\Campaign::where('user_id', $user_id)->get();

    $feeRate = (float) config('app.platform_fee_rate', 0.05);

    $totalSisa = 0;

    foreach ($campaigns as $c) {
      $gross       = (int) ($c->collected ?? 0);
      $saldoBersih = (int) floor($gross * (1 - $feeRate));

      // Tahan pending juga agar tidak dobel booking
      $sudahDitarik = (int) \App\Models\Withdraw::where('campaign_id', $c->id)->sum('nominal');

      $sisa = max(0, $saldoBersih - $sudahDitarik);
      $totalSisa += $sisa;

      // Jangan ubah collected (biarkan menunjukkan total donasi kotor)
      // Simpan atribut sementara untuk dipakai di view
      $c->setAttribute('withdrawable', $sisa);
      $c->setAttribute('saldo_bersih', $saldoBersih);
    }

    return \Inertia\Inertia::render('frontend/withdraw/index', [
      'campaigns' => $campaigns,
      'user_id'   => $user_id,
      'sisaSaldo' => $totalSisa,
      'feeRate'   => $feeRate,
    ]);
  }
  public function donations(\Illuminate\Http\Request $request)
  {
    $base  = rtrim((string) env('MASTER_IMG_URL', url('/')), '/') . '/img/';
    $catId = (int) $request->query('category_id', 0);

    // Kategori untuk filter (ikon + judul)
    $categories = \App\Models\Category::select('id', 'title', 'file')
      ->orderBy('title')
      ->get()
      ->map(fn($c) => [
        'id'    => $c->id,
        'title' => $c->title,
        'file'  => $c->file && !preg_match('#^https?://#i', $c->file)
          ? $base . ltrim($c->file, '/')
          : ($c->file ?: $base . 'default-category.png'),
      ])->values();

    // Campaign aktif (terfilter jika ada category_id)
    $q = \App\Models\Campaign::query()
      ->where('statusAktif', true)
      ->select('id', 'title', 'img', 'price', 'collected', 'category_id');

    if ($catId) {
      $q->where('category_id', $catId);
    }

    $campaigns = $q->latest()->get()->map(fn($c) => [
      'id'        => $c->id,
      'title'     => $c->title,
      'img'       => $c->img && !preg_match('#^https?://#i', $c->img)
        ? $base . ltrim($c->img, '/')
        : ($c->img ?: $base . 'default-campaign.jpg'),
      'price'     => (int) ($c->price ?? 0),
      'collected' => (int) ($c->collected ?? 0),
      'progress'  => ($c->price ?? 0) > 0
        ? (int) min(100, round(((int)$c->collected / (int)$c->price) * 100))
        : 0,
      'category_id' => $c->category_id,
    ])->values();

    return \Inertia\Inertia::render('frontend/DonationsPage', [
      'categories'         => $categories,
      'campaigns'          => $campaigns,
      'selectedCategoryId' => $catId ?: null,
    ]);
  }

  public function history($id)
  {
    $withdraw = Withdraw::where('user_id', $id)->latest()->get();
    // dd($withdraw);
    return Inertia::render('frontend/withdraw/history', ['withdraw' => $withdraw]);
  }

  public function confirmasi($id)
  {
    $user      = \Auth::user();
    $campaigns = \App\Models\Campaign::findOrFail($id);

    $feeRate     = (float) config('app.platform_fee_rate', 0.05);
    $saldoBersih = (int) floor(($campaigns->collected ?? 0) * (1 - $feeRate));

    // Kalau mau hanya success saja, tambahkan ->where('status', 1)
    $nominalsCount = (int) \App\Models\Withdraw::where('campaign_id', $campaigns->id)->sum('nominal');

    $sisaSaldo = max(0, $saldoBersih - $nominalsCount);

    return \Inertia\Inertia::render('frontend/withdraw/confir', [
      'campaigns'   => $campaigns,
      'saldoBersih' => $sisaSaldo,
      'user'        => $user,
      'feeRate'     => $feeRate,
    ]);
  }


  public function conStore(Request $request)
  {
    // Menyimpan data penarikan saldo
    $withdraw = new Withdraw();
    $withdraw->name = $request->name;
    $withdraw->user_id = $request->user_id;
    $withdraw->campaign_id = $request->campaign_id;
    $withdraw->email = $request->email;
    $withdraw->nominal = $request->nominal;
    $withdraw->ewallet = $request->ewallet;
    $withdraw->nohp = $request->nohp;
    $withdraw->save();

    $penarikSaldo = $withdraw->name;
    Mail::to($withdraw->email)->send(new MailWithdraw($penarikSaldo));

    $dataPenarik = [
      'name' => $withdraw->name,
      'nominal' => $withdraw->nominal,
      'ewallet' => $withdraw->ewallet,
      'nohp' => $withdraw->nohp,
    ];
    Mail::to(env('Admin_Email'))->send(new WithdrawRequest($dataPenarik));

    $campaign = Campaign::findOrFail($request->campaign_id);
    return Inertia::render('frontend/withdraw/waiting', [
      'withdraw' => $withdraw,
      'campaign' => $campaign
    ]);
  }

  public function email()
  {
    $userName = "ikhwan";
    Mail::to("ikhwanulhidayat22@gmail.com")->send(new RegisterEmail($userName));
    return "email berhasil dikirim";
  }

  public function about()
  {
    $masterImageUrl = env('MASTER_IMG_URL') . 'img/';

    return Inertia::render('frontend/AboutPage', [
      'masterImageUrl' => $masterImageUrl
    ]);
  }

  public function aktifkan($id, Request $request)
  {
    $campaign = Campaign::findOrFail($id);
    $campaign->statusAktif = 1;
    $campaign->save();
  }
  public function deaktifkan($id, Request $request)
  {
    $campaign = Campaign::findOrFail($id);
    $campaign->statusAktif = 0;
    $campaign->save();
  }
}
