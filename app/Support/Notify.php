<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

/**
 * Tells the customer (and the restaurant) what happened to a table reservation.
 *  - Email:    always tried when the customer gave an email address.
 *  - SMS / WhatsApp automatic: only if TWILIO_* is filled in .env.
 *  - WhatsApp / SMS manual: the admin screen shows one-click links with the message already typed.
 */
class Notify
{
    public static function text(array $r, string $event): string
    {
        $site = Cms::t('site_name') ?: 'Saffron Table';
        $when = date('l, d M Y', strtotime($r['res_date'])).' at '.date('h:i A', strtotime($r['res_time']) ?: time());
        $details = "Branch: {$r['branch']}\nDate & time: $when\nGuests: {$r['guests']}";
        $extra = trim(Cms::t('reservation_extra'));

        $msg = match ($event) {
            'confirmed' => "Hello {$r['name']}, your table reservation at $site is CONFIRMED.\n\n$details",
            'cancelled' => "Hello {$r['name']}, we are sorry – your table reservation at $site could not be accommodated and has been CANCELLED.\n\n$details\n\nPlease contact us or book another time at ".url('reserve').'.',
            default => "Hello {$r['name']}, we received your table reservation request at $site. We will confirm it shortly.\n\n$details",
        };
        if ($extra !== '' && $event === 'confirmed') {
            $msg .= "\n\n".$extra;
        }
        $phone = Site::setting('phone');
        if ($phone !== '' && ! preg_match('/0000000/', $phone)) {
            $msg .= "\n\nQuestions? Call $phone.";
        }

        return $msg;
    }

    public static function subject(string $event): string
    {
        $site = Cms::t('site_name') ?: 'Saffron Table';

        return match ($event) {
            'confirmed' => "Your table at $site is confirmed",
            'cancelled' => "Your reservation at $site was cancelled",
            default => "We received your reservation – $site",
        };
    }

    /** Digits only, Pakistan numbers 03xx.. become 923xx.. */
    public static function intl(string $phone): string
    {
        $d = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($d, '00')) {
            $d = substr($d, 2);
        } elseif (str_starts_with($d, '0')) {
            $d = '92'.substr($d, 1);
        }

        return $d;
    }

    public static function whatsappLink(array $r, string $event): string
    {
        return 'https://wa.me/'.self::intl($r['phone']).'?text='.rawurlencode(self::text($r, $event));
    }

    public static function smsLink(array $r, string $event): string
    {
        return 'sms:+'.self::intl($r['phone']).'?body='.rawurlencode(self::text($r, $event));
    }

    /** @return string[] human readable results, e.g. ["Email sent to a@b.com"] */
    public static function reservation(array $r, string $event, bool $alertRestaurant = false): array
    {
        $out = [];
        $body = self::text($r, $event);
        $html = '<div style="font-family:Arial,sans-serif;font-size:15px;line-height:1.5;color:#222">'.nl2br(e($body)).'</div>';

        if (! empty($r['email'])) {
            try {
                Mail::html($html, fn ($m) => $m->to($r['email'], $r['name'])->subject(self::subject($event)));
                $out[] = 'Email sent to '.$r['email'];
            } catch (\Throwable $e) {
                report($e);
                $out[] = 'Email FAILED ('.\Illuminate\Support\Str::limit($e->getMessage(), 80).')';
            }
        }

        if (config('services.twilio.sid') && config('services.twilio.token')) {
            if (config('services.twilio.sms_from')) {
                $out[] = self::twilio('+'.self::intl($r['phone']), $body, config('services.twilio.sms_from')) ? 'SMS sent' : 'SMS FAILED';
            }
            if (config('services.twilio.whatsapp_from')) {
                $out[] = self::twilio('whatsapp:+'.self::intl($r['phone']), $body, 'whatsapp:'.config('services.twilio.whatsapp_from')) ? 'WhatsApp sent' : 'WhatsApp FAILED';
            }
        }

        if ($alertRestaurant) {
            $to = trim(Cms::t('reservation_admin_email'));
            if ($to === '') {
                $to = trim(Site::setting('email'));
            }
            if ($to !== '' && stripos($to, 'example.com') === false) {
                try {
                    $alert = "NEW TABLE RESERVATION\n\nName: {$r['name']}\nPhone: {$r['phone']}\nEmail: ".($r['email'] ?: '-')."\nBranch: {$r['branch']}\nDate: {$r['res_date']} {$r['res_time']}\nGuests: {$r['guests']}\nNote: ".($r['note'] ?: '-')."\n\nOpen: ".url('admin/inbox?t=reservations');
                    Mail::html('<div style="font-family:Arial,sans-serif">'.nl2br(e($alert)).'</div>', fn ($m) => $m->to($to)->subject('New reservation – '.$r['name'].' ('.$r['guests'].' guests)'));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        if (isset($r['id'])) {
            DB::table('reservations')->where('id', $r['id'])->update([
                'notified_at' => now('Asia/Karachi')->format('Y-m-d H:i:s'),
                'notify_log' => mb_substr(implode(' · ', $out) ?: 'No email on file', 0, 250),
            ]);
        }

        return $out;
    }

    private static function twilio(string $to, string $body, string $from): bool
    {
        try {
            $res = Http::asForm()->withBasicAuth(config('services.twilio.sid'), config('services.twilio.token'))
                ->post('https://api.twilio.com/2010-04-01/Accounts/'.config('services.twilio.sid').'/Messages.json', ['To' => $to, 'From' => $from, 'Body' => $body]);

            return $res->successful();
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
