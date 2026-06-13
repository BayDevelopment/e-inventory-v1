<?php
namespace App\Filament\Auth;

use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Filament\Notifications\Notification;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    protected function getFailureNotification(string $status): ?Notification
    {
        return Notification::make()
            ->title('Email Tidak Ditemukan')
            ->body('Email yang Anda masukkan tidak terdaftar di sistem.')
            ->danger();
    }

    protected function getRateLimitedNotification(TooManyRequestsException $exception): ?Notification
    {
        return Notification::make()
            ->title('Terlalu Banyak Percobaan!')
            ->body("Tunggu {$exception->secondsUntilAvailable} detik sebelum mencoba lagi.")
            ->warning();
    }

    public function request(): void
    {
        try {
            $this->rateLimit(3); // max 3x per menit
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();
            return;
        }

        parent::request();
    }
}
