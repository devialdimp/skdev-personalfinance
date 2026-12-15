<?php

namespace App\Jobs;

use App\Models\Transaksi;
use App\Mail\TransaksiNotificationMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTransaksiNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $transaksi;
    protected $user;

    public function __construct(Transaksi $transaksi, $user)
    {
        $this->transaksi = $transaksi;
        $this->user = $user;
    }

    public function handle()
    {
        // Proses pengiriman email
        Mail::to($this->user->email)->send(new TransaksiNotificationMail($this->transaksi, $this->user));
    }
}
