<?php

namespace App\Notifications;
use App\Models\Schedule;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PickupScheduled extends Notification
{
    use Queueable;

    public function __construct(public Schedule $schedule) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'pickup_scheduled',
            'title' => 'Jadwal Pengangkutan Dibuat',
            'message' => 'Jadwal pengangkutan untuk laporan Anda telah ditentukan.',
            'schedule_id' => $this->schedule->id,
            'pickup_date' => $this->schedule->pickup_date,
            'pickup_time' => $this->schedule->pickup_time,
            'pickup_location' => $this->schedule->pickup_location,
        ];
    }
}