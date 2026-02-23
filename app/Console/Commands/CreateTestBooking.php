<?php

namespace App\Console\Commands;

use App\Mail\BookingReceived;
use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CreateTestBooking extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test booking and send notification email (logged)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $data = [
            'fullname' => 'Test User',
            'phone' => '0123456789',
            'date' => now()->toDateString(),
            'heure_debut' => '09:00',
            'heure_fin' => '14:00',
            'parcours' => 'journee',
            'adults' => 2,
            'nb_jours' => 1,
            'total_price' => 300,
        ];

        $booking = Booking::create($data);

        $this->info('Booking created: ' . $booking->id);

        try {
            $admin = config('mail.from.address');
            if ($admin) {
                Mail::to($admin)->send(new BookingReceived($booking));
                $this->info('Email dispatched to ' . $admin . ' (driver: ' . config('mail.default') . ')');
            }
        } catch (\Exception $e) {
            $this->error('Mail sending failed: ' . $e->getMessage());
        }

        return 0;
    }
}
