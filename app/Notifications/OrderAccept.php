<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderAccept extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct($data)
    {
        //
        $this->name = $data['name'];
        $this->order_number = $data['order_number'];
        $this->amount = $data['amount'];
        $this->shipping_cost = $data['shipping_cost'];
        $this->total_amount = $data['total_amount'];

        $template = get_email_template('supplier-order-accepted');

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
    // public function toMail(object $notifiable): MailMessage
    // {
    //     $keywords = [];
    //     if (!empty($this->content)) {

    //         $keywords['{{name}}']   = $this->name;
    //         $keywords['{{order_number}}'] = $this->order_number;
    //         $keywords['{{amount}}'] = $this->amount;
    //         $keywords['{{shipping_cost}}'] = $this->shipping_cost;
    //         $keywords['{{total_amount}}'] = $this->total_amount;

    //         $this->subject .= ' ' . $this->order_number;
    //     }
    //     create_mail_content($keywords, $this->content);
    //     return (new MailMessage)
    //         ->subject($this->subject)
    //         ->markdown('emails.buyer_order_accept', ['content' => $this->content]);
    // }

    public function toMail(object $notifiable): MailMessage
    {
        $keywords = [];
        if (!empty($this->content)) {
            $keywords['{{name}}'] = $this->name;
            $keywords['{{order_number}}'] = $this->order_number;
            $keywords['{{amount}}'] = $this->amount;
            $keywords['{{shipping_cost}}'] = $this->shipping_cost;
            $keywords['{{total_amount}}'] = $this->total_amount;

            // Append order number to the subject
            $this->subject .= ' ' . $this->order_number;
        }
        create_mail_content($keywords, $this->content);

        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.buyer_order_accept', ['content' => $this->content]);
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
