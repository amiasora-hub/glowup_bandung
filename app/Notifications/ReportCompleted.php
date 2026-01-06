<?php

namespace App\Notifications;
use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportCompleted extends Notification
{
    use Queueable;

    public function __construct(public Report $report) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'report_completed',
            'title' => 'Sampah Telah Diangkut',
            'message' => 'Laporan Anda telah diselesaikan oleh petugas.',
            'report_id' => $this->report->id,
            'location_address' => $this->report->location_address,
            'waste_type' => $this->report->waste_type,
        ];
    }
}