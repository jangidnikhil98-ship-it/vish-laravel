<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuyerPaymentReceipt extends Notification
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
        $this->receipt_number = $data['receipt_number'];
        $this->amount = $data['amount'];
        $this->transaction_date = $data['transaction_date'];
        $this->receipt_link = $data['receipt_link'];


        $template = get_email_template('buyer-payment-receipt');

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
            $keywords['{{receipt_number}}'] = $this->receipt_number;
            $keywords['{{order_number}}'] = $this->order_number;
            $keywords['{{amount}}'] = $this->amount;
            $keywords['{{transaction_date}}'] = $this->transaction_date;
            $keywords['{{receipt_link}}'] = $this->receipt_link;

            $this->subject .= ' ' . $this->receipt_number;
        }
        create_mail_content($keywords, $this->content);
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('emails.buyer_paymet_receipt', ['content' => $this->content]);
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
