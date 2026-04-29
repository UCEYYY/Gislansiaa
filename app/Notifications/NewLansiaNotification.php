<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Lansia;

class NewLansiaNotification extends Notification
{
    use Queueable;

    public $lansia;

    public function __construct(Lansia $lansia)
    {
        $this->lansia = $lansia;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'new_lansia',
            'lansia_uuid' => $this->lansia->uuid,
            'lansia_nama' => $this->lansia->nama,
            'lansia_nik' => $this->lansia->nik,
            'message' => 'Lansia baru menunggu verifikasi: ' . $this->lansia->nama,
        ];
    }
}

