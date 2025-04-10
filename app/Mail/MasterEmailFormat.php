<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;

class MasterEmailFormat extends Mailable
{
    use Queueable, SerializesModels;

    public $email_header_footer_setting;
    public $sender_information;
    public $basic_info;
    public $userIntegration;
    public $agency;

    public function __construct($email_header_footer_setting ,$sender_information, $basic_info, $userIntegration = null, $agency = null)
    {
        $this->email_header_footer_setting = $email_header_footer_setting;
        $this->basic_info = $basic_info;
        $this->sender_information = $sender_information;
        $this->userIntegration = $userIntegration;
        $this->agency = $agency;
    }

    public function envelope(): Envelope
    {
        if ($this->userIntegration) {
            $this->sender_information['from_email']    = $this->userIntegration->sender_email ??  $this->sender_information['from_email'];
            $this->sender_information['user_name'] = $this->userIntegration->sender_name??  $this->sender_information['user_name'];
            if ($this->userIntegration->integration_type == 'other') {
                $smtpConfig                           = $this->agency->smtp;
                $this->sender_information['sender_address'] = $this->userIntegration->sender_email ??  $this->sender_information['sender_address'];
                Config::set('mail.mailers.smtp', [
                    'transport'  => 'smtp',
                    'host'       => $smtpConfig->host,
                    'port'       => $smtpConfig->port,
                    'encryption' => $smtpConfig->encryption,
                    'username'   => $smtpConfig->username,
                    'password'   => $smtpConfig->password,
                ]);
            } else {
                $mail_config = config('travel-sass.secondary_smtp_config');
                $this->sender_information['from_email'] = $mail_config['from_address'];
                Config::set('mail.mailers.smtp', [
                    'transport'  => $mail_config['transport'],
                    'host'       => $mail_config['host'],
                    'port'       => $mail_config['port'],
                    'encryption' => $mail_config['encryption'],
                    'username'   => $mail_config['username'],
                    'password'   => $mail_config['password'],
                ]);
            }
        }

        return new Envelope(
            from: new Address(($this->sender_information['sender_address'] ?? $this->sender_information['from_email']), $this->sender_information['user_name']),
            to: [new Address($this->sender_information['to_email'])],
            replyTo: [
                new Address($this->sender_information['from_email'], $this->sender_information['user_name']),
            ],
            subject: $this->basic_info['subject'],
        );
    }

    public function content()
    {
        return new Content(
            markdown: 'mail.master_email_format',
        );
    }

    public function attachments()
    {
        return [];
    }
}
