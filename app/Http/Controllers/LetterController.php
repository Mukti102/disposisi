<?php

namespace App\Http\Controllers;

use App\Jobs\SendSuratToAdminJob;
use App\Mail\SendEmailToAdmin;
use App\Models\Letter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class LetterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $auth = Auth::user();
        if ($auth->role == 'admin') {
            $letters = Letter::with('user')->latest()->get();
        } else {
            $letters = Letter::where('user_id', $auth->id)->get();
        }
        return view('pages.letters.index', compact('letters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.letters.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat'   => 'required|string',
            'tanggal_masuk' => 'required|date',
            'jam_masuk'     => 'required',
            'tanggal_surat' => 'required|date',
            'perihal'       => 'required|string',
            'tanggal_acara' => 'nullable|date',
            'jam_acara'     => 'nullable',
            'tempat_acara'  => 'nullable|string',
            'document'      => 'required|max:2048',
        ]);

        $file = $request->file('document');

        // ambil ekstensi
        $extension = $file->getClientOriginalExtension();

        // rapikan nomor surat (biar aman untuk nama file)
        $nomorSurat = str_replace(['/', ' '], '-', $request->nomor_surat);

        // buat nama file
        $fileName = 'surat_' . time() . '_' . $nomorSurat . '.' . $extension;


        /** --------------------
         * HANDLE FILE
         * -------------------*/
        $validated['document'] = $file->storeAs('letters', $fileName, 'public');

        /** --------------------
         * HANDLE UNDANGAN
         * -------------------*/
        $validated['is_undangan'] = $request->has('is_undangan');

        if (!$validated['is_undangan']) {
            $validated['tanggal_acara'] = null;
            $validated['jam_acara']     = null;
            $validated['tempat_acara']  = null;
        }

        /** --------------------
         * SIMPAN DATA
         * -------------------*/
        $letter = Letter::create([
            'user_id'       => auth()->id(),
            'nomor_surat'   => $validated['nomor_surat'],
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'jam_masuk'     => $validated['jam_masuk'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'perihal'       => $validated['perihal'],
            'is_undangan'   => $validated['is_undangan'],
            'tanggal_acara' => $validated['tanggal_acara'],
            'jam_acara'     => $validated['jam_acara'],
            'tempat_acara'  => $validated['tempat_acara'],
            'document'      => $validated['document'],
            'status'        => 'menunggu',
        ]);

        $admins = User::where('role', 'admin')->get();

         SendSuratToAdminJob::dispatch($letter);

        toastify()->success('Berhasil membuat surat dan dikirim ke admin');

        return redirect()->route('letters.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Letter $letter)
    {
        $letter->load('disposisi.users');
        return view('pages.letters.show', compact('letter'));
    }



    public function edit(Letter $letter)
    {
        return view('pages.letters.edit', compact('letter'));
    }

    public function disposisi($id)
    {
        $letter = Letter::with('user')->find($id);
        $users = User::where('role', 'user')->get();
        return view('pages.letters.disposisi', compact('letter', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Letter $letter)
    {


        $validated = $request->validate([
            'nomor_surat'   => 'required|string',
            'tanggal_masuk' => 'required|date',
            'jam_masuk'     => 'required',
            'tanggal_surat' => 'required|date',
            'perihal'       => 'required|string',
            'tanggal_acara' => 'nullable|date',
            'jam_acara'     => 'nullable',
            'tempat_acara'  => 'nullable|string',
            'document'      => 'nullable|max:2048',
        ]);

        /** --------------------
         * HANDLE FILE
         * -------------------*/
        if ($request->hasFile('document')) {
            // hapus file lama jika ada

            if ($letter->document && Storage::disk('public')->exists($letter->document)) {
                Storage::disk('public')->delete($letter->document);
            }
            $file = $request->file('document');

            // ambil ekstensi
            $extension = $file->getClientOriginalExtension();

            // rapikan nomor surat (biar aman untuk nama file)
            $nomorSurat = str_replace(['/', ' '], '-', $request->nomor_surat);

            // buat nama file
            $fileName = 'surat_' . time() . '_' . $nomorSurat . '.' . $extension;



            // upload file baru
            $validated['document'] = $request->file('document')->storeAs('letters', $fileName, 'public');
        }

        /** --------------------
         * HANDLE UNDANGAN
         * -------------------*/
        $validated['is_undangan'] = $request->has('is_undangan');

        if (!$validated['is_undangan']) {
            $validated['tanggal_acara'] = null;
            $validated['jam_acara']     = null;
            $validated['tempat_acara']  = null;
        }

        /** --------------------
         * UPDATE DATA
         * -------------------*/
        $letter->update($validated);

        toastify()->success('Berhasil memperbarui surat');

        return redirect()
            ->route('letters.index')
            ->with('success', 'Surat berhasil diperbarui');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Letter $letter)
    {
        $letter->delete();
        toastify()->success("Berhasil Menghapus Admin");
        return redirect()
            ->route('letters.index')
            ->with('success', 'Surat berhasil dihapus');
    }
}
