<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JobOffer;
use App\Models\Notifications;
use Carbon\Carbon;

class SendExpirationNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications to employers for job offers expiring in 3 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $threeDaysFromNow = Carbon::now()->addDays(3)->toDateString();

        // Send notification 3 days before expiration
        $expiringInThreeDays = JobOffer::where('enddate', $threeDaysFromNow)
            ->where('isactive', true)
            ->get();

        foreach ($expiringInThreeDays as $offer) {
            $employer = $offer->employer;
            if ($employer) {
                $userId = $employer->idemployer;
                $content = "Your job offer '{$offer->title}' will expire in 3 days on {$offer->enddate->format('Y-m-d')}.";

                Notifications::create([
                    'content' => $content,
                    'isread' => false,
                    'id' => $userId,
                ]);
            }
        }

        $this->info('Expiration notifications sent: ' . $expiringInThreeDays->count() . ' for 3 days.');
    }
}
