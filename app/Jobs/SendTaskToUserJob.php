<?php

namespace App\Jobs;

use App\Mail\SendMailToUser;
use App\Models\Disposition;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTaskToUserJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userIds;
    protected $disposisiId;

    public function __construct(array $userIds, int $disposisiId)
    {
        $this->userIds = $userIds;
        $this->disposisiId = $disposisiId;
    }

    public function handle(): void
    {
        $disposisi = Disposition::with(['letter', 'admin'])->findOrFail($this->disposisiId);
        $users = User::whereIn('id', $this->userIds)->get();

        foreach ($users as $user) {
            Mail::to($user->email)->send(
                new SendMailToUser($disposisi)
            );
        }

        Log::info('Email disposisi dikirim', [
            'disposisi_id' => $disposisi->id
        ]);
    }
}
