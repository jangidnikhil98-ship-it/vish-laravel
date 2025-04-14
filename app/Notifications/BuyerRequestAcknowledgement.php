<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuyerRequestAcknowledgement extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct($data)
    {
        //
        $this->name = $data['name'];
        $this->request_link = $data['request_link'];
        $this->support_link = $data['support_link'];
        $this->request_number = $data['request_number'];
        $this->submitted_at = $data['submitted_at'];
        $this->fabric_type = $data['fabric_type'];
        $this->qty_needed = $data['qty_needed'];

        $template = get_email_template('request-acknowledgement-buyer');

        $this->subject = $template->subject;
        $this->content = $template->content;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $keywords = [];
        if (!empty($this->content)) {

            $keywords['{{name}}']   = $this->name;
            $keywords['{{request_link}}'] = $this->request_link;
            $keywords['{{support_link}}'] = $this->support_link;

            $keywords['{{request_number}}'] = $this->request_number;
            $keywords['{{submitted_at}}'] = $this->submitted_at;
            $keywords['{{fabric_type}}'] = $this->fabric_type;
            $keywords['{{qty_needed}}'] = $this->qty_needed;

        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.buyer_request_acknowledgement', ['content' => $this->content]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}