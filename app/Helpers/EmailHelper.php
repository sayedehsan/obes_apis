<?php

namespace App\Helpers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;

class EmailHelper
{
    /**
     * Send a welcome email with PDF attachment.
     *
     * @param string $toEmail
     * @param mixed $user
     * @param string $pdfContent (raw PDF data)
     * @return void
     */
    public static function sendWelcomeEmailWithPdf($toEmail, $user, $pdfContent)
    {
        // Render the Blade view as HTML for the email body
        $htmlBody = View::make('pdfs.welcome_pdf', is_array($user) ? $user : (array)$user)->render();
        $maildata = [
            'personalizations' => [
                [
                    'to' => [
                        [
                            'email' => $toEmail,
                            'name' => $toEmail
                        ]
                    ]
                ]
            ],
            'from' => [
                'email' => 'hello@obesitybes.com',
                'name' => 'OBES Team'
            ],
            'subject' => 'Welcome to OBES',
            'content' => [
                [
                    'type' => 'text/html',
                    'value' => $htmlBody
                ]
            ],
            'attachments' => [
                [
                    'content' => base64_encode($pdfContent),
                    'type' => 'application/pdf',
                    'filename' => 'welcome.pdf',
                    'disposition' => 'attachment'
                ]
            ]
        ];
        // SendGrid API headers
        // OB // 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
        /*
         $headers = [
            'Authorization: Bearer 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',
            'Content-Type: application/json'
        ]; */

        $headers = [
            'Authorization: Bearer ' . env('MAIL_PASSWORD'),
            'Content-Type: application/json'
        ];

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.sendgrid.com/v3/mail/send');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($maildata));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode >= 200 && $httpCode < 300) {
                // Success
                Log::info('SendGrid mail sent successfully to ' . $toEmail);
                return true;

            } else {
                Log::error('SendGrid mail failed: ' . $response);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('SendGrid mail exception: ' . $e->getMessage());
            return false;
        }
        return true;
    }

    public static function sentVerifyEmail($toEmail, $user, $urlVerifyEmail)
    {
        // Render the Blade view as HTML for the email
        $pdfData =[
            'user' => $user,
            'urlVerifyEmail' => $urlVerifyEmail
        ];
        // dd($pdfData['user']);
        $htmlBody = View::make('emails.email_verification', is_array($pdfData) ? $pdfData : (array)$pdfData)->render();

        $maildata = [
            'personalizations' => [
                [
                    'to' => [
                        [
                            'email' => $toEmail,
                            'name' => $toEmail
                        ]
                    ]
                ]
            ],
            'from' => [
                'email' => 'hello@obesitybes.com',
                'name' => 'OBES Team'
            ],
            'subject' => 'OBES Email Verification',
            'content' => [
                [
                    'type' => 'text/html',
                    'value' => $htmlBody
                ]
            ]

        ];
        // SendGrid API headers
        // OB // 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
        $headers = [
            'Authorization: Bearer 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',
            'Content-Type: application/json'
        ];

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.sendgrid.com/v3/mail/send');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($maildata));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode >= 200 && $httpCode < 300) {
                // Success
                Log::info('SendGrid mail sent successfully to ' . $toEmail);
                return true;

            } else {
                Log::error('SendGrid mail failed: ' . $response);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('SendGrid mail exception: ' . $e->getMessage());
            return false;
        }
        return true;
    }

    public static function sentForgotPassword($toEmail, $user, $otp)
    {
        // Render the Blade view as HTML for the email
        $pdfData =[
            'user' => $user,
            'otp' => $otp
        ];
        // dd($pdfData['user']);
        $htmlBody = View::make('emails.forgot_password', is_array($pdfData) ? $pdfData : (array)$pdfData)->render();

        $maildata = [
            'personalizations' => [
                [
                    'to' => [
                        [
                            'email' => $toEmail,
                            'name' => $toEmail
                        ]
                    ]
                ]
            ],
            'from' => [
                'email' => 'hello@obesitybes.com',
                'name' => 'OBES Team'
            ],
            'subject' => 'OBES Password Reset(OTP)',
            'content' => [
                [
                    'type' => 'text/html',
                    'value' => $htmlBody
                ]
            ]

        ];
        // SendGrid API headers
        // OB // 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
        $headers = [
            'Authorization: Bearer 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',
            'Content-Type: application/json'
        ];

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.sendgrid.com/v3/mail/send');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($maildata));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode >= 200 && $httpCode < 300) {
                // Success
                Log::info('SendGrid mail sent successfully to ' . $toEmail);
                return true;

            } else {
                Log::error('SendGrid mail failed: ' . $response);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('SendGrid mail exception: ' . $e->getMessage());
            return false;
        }
        return true;
    }
}
