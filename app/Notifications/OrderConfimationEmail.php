<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfimationEmail extends Notification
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
        $this->item_list = $data['item_list'];
        $this->total_amount = $data['total_amount'];
        $this->estimated_delivery_date = $data['estimated_delivery_date'];
        $this->suport_link = $data['suport_link'];
        $this->subject_order =$data['subject_order'];

        $template = get_email_template('order-confirmation');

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
            $keywords['{{order_number}}'] = $this->order_number;
            $keywords['{{item_list}}'] = $this->item_list;
            $keywords['{{total_amount}}'] = $this->total_amount;
            $keywords['{{estimated_delivery_date}}'] = $this->estimated_delivery_date;
            $keywords['{{suport_link}}'] = $this->suport_link;

            $this->subject .= '  ' . $this->subject_order;
        }
        create_mail_content($keywords, $this->content);

        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.order_confirmation', ['content' => $this->content]);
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
