<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Warga;
use Illuminate\Console\Command;

class LinkUserWarga extends Command
{
    protected $signature = 'link:user-warga';
    protected $description = 'Menghubungkan user dengan data warga berdasarkan email';

    public function handle()
    {
        $users = User::all();

        foreach ($users as $user) {
            $warga = Warga::where('email', $user->email)->first();

            if ($warga && !$warga->user_id) {
                $warga->user_id = $user->id;
                $warga->save();
                $this->info("Linked user {$user->email} with warga {$warga->name}");
            }
        }

        $this->info('Proses selesai!');
        return 0;
    }
}
