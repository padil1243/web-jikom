<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class AutoCheckoutBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:auto-checkout';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically checkout bookings that have passed their checkout date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Ambil semua booking yang status-nya checked_in dan checkout date sudah terlewat
        $now = Carbon::now();
        
        $checkoutBookings = Booking::where('status', 'checked_in')
            ->where('check_out', '<', $now->format('Y-m-d H:i:s'))
            ->update(['status' => 'checked_out']);

        $this->info("Auto-checkout completed. {$checkoutBookings} booking(s) checked out automatically.");

        return Command::SUCCESS;
    }
}
