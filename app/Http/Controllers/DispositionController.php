<?php

namespace App\Http\Controllers;

use App\Jobs\SendTaskToUserJob;
use App\Models\Disposition;
use App\Models\Letter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DispositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function listTugas()
    {
        $user = Auth::user();
        $dispositions = $user->dispositions;
        return view('pages.task.index', compact('dispositions'));
    }

    public function detailTugas($id)
    {
        $user = Auth::user();
        $disposisi = $user->dispositions()
            ->where('dispositions.id', $id)
            ->firstOrFail();
        return view('pages.task.detail', compact('disposisi'));
    }

    public function markdone($id)
    {
        $user = Auth::user();

        // Ambil disposisi yang memang dimiliki user ini
        $disposisi = $user->dispositions()
            ->where('dispositions.id', $id)
            ->firstOrFail();

        // Update pivot user ini menjadi done
        $disposisi->users()->updateExistingPivot(
            $user->id,
            ['done' => true]
        );

        /**
         * 🔎 Cek apakah masih ada user lain
         * yang belum menyelesaikan tugas
         */

        $belumSelesai = Disposition::find($disposisi->id)->users()->wherePivot('done', false)->exists();
        // Jika SEMUA sudah done → update status surat
        if ($belumSelesai != true) {
            $disposisi->letter->update([
                'status' => 'selesai'
            ]);
        }

        toastify()->success('Status tugas berhasil diperbarui');
        return redirect()->route('list-task');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'letter_id' => 'required|exists:letters,id',
            'receiver_ids' => 'required|array',
            'catatan' => 'nullable'
        ]);

        $letter = Letter::find($validated['letter_id']);
        DB::beginTransaction();
        try {
            $letter = Letter::findOrFail($validated['letter_id']);

            // ambil disposisi jika sudah ada, atau buat baru
            $disposisi = $letter->disposisi;


            if (!$disposisi) {
                $disposisi = $letter->disposisi()->create([
                    'admin_id' => Auth::id(),
                    'catatan'  => $validated['catatan'],
                ]);
            }

            // sync users disposisi
            $disposisi->users()->sync($validated['receiver_ids']);


            SendTaskToUserJob::dispatch(
                $validated['receiver_ids'],
                $disposisi->id
            );

            $letter->status = 'disposisi';
            $letter->save();

            DB::commit();

            toastify()->success('Berhasil Mendisposisikan Users');
            return redirect()->route('letters.index');
        } catch (Exception $e) {
            DB::rollBack();
            toastify()->error("Gagal Mendisposisikan User");
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Disposition $disposition)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Disposition $disposition)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Disposition $disposition)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Disposition $disposition)
    {
        //
    }
}
