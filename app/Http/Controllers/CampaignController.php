<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donatur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CampaignController extends Controller
{
    public function index()
    {
        $campaign = Campaign::all();
        return view('backend.campaign.index', compact('campaign'));
    }
    public function create()
    {
        $user = Auth::user();
        $categories = Category::all();
        return view('backend.campaign.create', ['categories' => $categories, 'user' => $user]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'img'         => ['required', 'array'],
            'img.*'       => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string'],
            'address'     => ['nullable', 'string'],
            'maps_url'    => ['nullable', 'string'],
            'price'       => ['required', 'integer'],
            'time'        => ['required'],
            'user_id'     => ['required'],
            'category_id' => ['required'],
        ]);


        $files = $request->file('img');

        // PAMFLET
        $pamflet = $files[0];
        $pamfletName = 'pamflet_' . time() . '.' . $pamflet->getClientOriginalExtension();
        $pamflet->move(public_path('img'), $pamfletName);

        // INSERT CAMPAIGN
        $campaign = Campaign::create([
            'title'       => $data['title'],
            'img'         => $pamfletName,
            'description' => $data['description'],
            'address'     => $data['address'],
            'maps_url'    => $data['maps_url'],
            'price'       => $data['price'],
            'time'        => Carbon::parse($data['time']),
            'user_id'     => $data['user_id'],
            'category_id' => $data['category_id'],
        ]);

        // GALERI
        foreach (array_slice($files, 1) as $galeri) {
            $name = 'galeri_' . time() . '_' . uniqid() . '.' . $galeri->getClientOriginalExtension();
            $galeri->move(public_path('media'), $name);

            \App\Models\CampaignImage::create([
                'campaign_id' => $campaign->id,
                'image' => $name,
            ]);
        }

        return redirect()->route('campaign')->with('success', 'Campaign berhasil dibuat.');
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('media'), $fileName);

            return response()->json([
                'fileName' => $fileName,
                'uploaded' => 1,
                'url' => asset('media/' . $fileName),
            ]);
        }

        return response()->json([
            'uploaded' => 0,
            'error' => ['message' => 'Upload gagal']
        ]);
    }
    public function edit(string $id)
    {
        $campaign = Campaign::find($id);
        $categories =  Category::all();
        return view('backend.campaign.edit', compact('categories', 'campaign'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $data = $request->validate([
            'title'       => ['required', 'string'],
            'img.*'       => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required'],
            'address'     => ['nullable'],
            'maps_url'    => ['nullable'],
            'price'       => ['required', 'integer'],
            'time'        => ['required', 'string'],
            'category_id' => ['required', 'integer'],
        ]);

        // HANDLE FILE UPLOAD BARU
        if ($request->hasFile('img')) {

            $files = $request->file('img');

            // 1 file → update pamflet saja
            if (count($files) == 1) {
                $pamflet = $files[0];
                $name = 'pamflet_' . time() . '.' . $pamflet->getClientOriginalExtension();
                $pamflet->move(public_path('img'), $name);
                $campaign->img = $name;
            }

            // >=2 file → pamflet + galeri
            if (count($files) >= 2) {

                // pamflet baru
                $pamflet = $files[0];
                $pamfletName = 'pamflet_' . time() . '.' . $pamflet->getClientOriginalExtension();
                $pamflet->move(public_path('img'), $pamfletName);
                $campaign->img = $pamfletName;

                // galeri baru
                foreach (array_slice($files, 1) as $galeri) {
                    $name = 'galeri_' . time() . '_' . uniqid() . '.' . $galeri->getClientOriginalExtension();
                    $galeri->move(public_path('media'), $name);

                    \App\Models\CampaignImage::create([
                        'campaign_id' => $campaign->id,
                        'image' => $name,
                    ]);
                }
            }
        }

        // UPDATE DATA LAIN
        $campaign->update([
            'title'       => $data['title'],
            'description' => $data['description'],
            'address'     => $data['address'],
            'maps_url'    => $data['maps_url'],
            'price'       => $data['price'],
            'time'        => Carbon::parse($data['time']),
            'category_id' => $data['category_id'],
        ]);

        return redirect()->route('campaign')->with('success', 'Campaign berhasil diperbarui.');
    }
    public function deleteImage($id)
    {
        $img = \App\Models\CampaignImage::findOrFail($id);

        // hapus file fisik
        $path = public_path('media/' . $img->image);
        if (file_exists($path)) unlink($path);

        $img->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    public function show($id)
    {
        $campaign = Campaign::with('images')->findOrFail($id);

        $donaturs = $campaign->donaturs()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($donation) {
                return [
                    'id' => $donation->id,
                    'name' => $donation->user->name ?? 'Anonim',
                    'nominal' => (int) $donation->nominal,
                    'message' => $donation->message,
                    'like' => $donation->like ?? 0,
                    'created_at' => optional($donation->created_at)->toIso8601String(),
                    'avatar' => $donation->user->avatar ?? null,
                ];
            });


        $messDonaturs = $donaturs->filter(fn($d) => !empty($d['message']))->values();

        return inertia('DetailCampaign', [
            'campaign' => $campaign,
            'images' => $campaign->images,
            'donaturs' => $donaturs->values(),
            'messDonaturs' => $messDonaturs,
        ]);
    }


    public function destroy(string $id)
    {
        // Lakukan penghapusan data berdasarkan id
        $affected = Campaign::where('id', $id)->delete();

        // Jika penghapusan berhasil, kembalikan respons
        if ($affected) {
            return redirect()->route('campaign')->with('success', 'Kategori berhasil dihapus.');
        } else {
            return redirect()->route('campaign')->with('error', 'Gagal menghapus kategori.');
        }
    }
}
