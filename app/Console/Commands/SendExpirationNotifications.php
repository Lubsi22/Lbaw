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
    protected $description = 'Send notifications to employers for job offers expiring in 7 days and 1 day';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sevenDaysFromNow = Carbon::now()->addDays(7)->toDateString();
        $oneDayFromNow = Carbon::now()->addDays(1)->toDateString();

        // Send notification 7 days before expiration
        $expiringInSevenDays = JobOffer::where('enddate', $sevenDaysFromNow)
            ->where('isactive', true)
            ->get();

        foreach ($expiringInSevenDays as $offer) {
            $employer = $offer->employer;
            if ($employer) {
                $userId = $employer->idemployer;
                $content = "Your job offer '{$offer->title}' will expire in 7 days on {$offer->enddate->format('Y-m-d')}.";

                Notifications::create([
                    'content' => $content,
                    'timestamp' => now(),
                    'isread' => false,
                    'id' => $userId,
                ]);
            }
        }

        // Send notification 1 day before expiration, only if still active
        $expiringInOneDay = JobOffer::where('enddate', $oneDayFromNow)
            ->where('isactive', true)
            ->get();

        foreach ($expiringInOneDay as $offer) {
            $employer = $offer->employer;
            if ($employer) {
                $userId = $employer->idemployer;
                $content = "Your job offer '{$offer->title}' will expire tomorrow on {$offer->enddate->format('Y-m-d')}. Please close or delete it if necessary.";

                Notifications::create([
                    'content' => $content,
                    'timestamp' => now(),
                    'isread' => false,
                    'id' => $userId,
                ]);
            }
        }

        $this->info('Expiration notifications sent: ' . $expiringInSevenDays->count() . ' for 7 days, ' . $expiringInOneDay->count() . ' for 1 day.');
    }
}
