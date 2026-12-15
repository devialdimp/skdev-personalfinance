<?php

namespace App\Mail;

use App\Models\Transaksi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TransaksiNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaksi;
    public $user;

    public function __construct(Transaksi $transaksi, $user)
    {
        $this->transaksi = $transaksi;
        $this->user = $user;
    }

    public function build()
    {
        $subject = $this->transaksi->jenis_transaksi == 'Pemasukan'
            ? 'Pemasukan Baru Dicatat'
            : 'Pengeluaran Baru Dicatat';

        return $this->subject("Notifikasi Sistem Keuangan - {$subject}")
            ->view('emails.transaksi_notification');
    }
}
