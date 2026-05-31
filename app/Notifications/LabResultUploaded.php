<?php

namespace App\Notifications;

use App\Models\LabResult;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\LabRequest;

class LabResultUploaded extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public LabResult $labResult){}
    public function via($notifiable): array
    {
        return ['database'];
    }
    public function toDatabase($notifiable): array {
        return [
            'message' => 'lab result uploaded for your request',
            'lab_requester_id' => $this->labResult->lab_request_id,
            'appointment_id' => $this->labResult->labRequest->appointment_id,
        ];
    }


   
    

  
}
