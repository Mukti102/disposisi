<?php

namespace App\Jobs;

use App\Mail\SendEmailToAdmin;
use App\Models\Letter;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendSuratToAdminJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Letter $letter;

    public function __construct(Letter $letter)
    {
        $this->letter = $letter;
    }

    public function handle(): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(
                new SendEmailToAdmin($this->letter)
            );
        }

        Log::info('Email surat masuk dikirim via JOB', [
            'letter_id' => $this->letter->id
        ]);
    }
}
