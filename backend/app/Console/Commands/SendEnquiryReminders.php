<?php

namespace App\Console\Commands;

use App\Mail\EnquiryReminderMail;
use App\Models\Enquiry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendEnquiryReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-enquiry-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SLA reminder emails for enquiries pending beyond the configured threshold.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $thresholdDays = config('enquiries.sla_days_threshold', 3);
        $recipients = config('enquiries.sla_reminder_recipients');

        if (empty($recipients)) {
            $this->warn('No enquiry reminder recipients configured.');

            return self::SUCCESS;
        }

        $cutoff = now()->subDays($thresholdDays)->startOfDay();
        $today = now()->toDateString();

        $pendingEnquiries = Enquiry::query()
            ->where('status', Enquiry::STATUS_NEW)
            ->whereDate('created_at', '<=', $cutoff)
            ->where(function ($query) use ($today) {
                $query->whereNull('last_reminder_sent_at')
                    ->orWhereDate('last_reminder_sent_at', '<', $today);
            })
            ->orderBy('created_at')
            ->get();

        if ($pendingEnquiries->isEmpty()) {
            $this->info('No enquiries require SLA reminders.');

            return self::SUCCESS;
        }

        Mail::to($recipients)->send(new EnquiryReminderMail($pendingEnquiries, $thresholdDays));

        $pendingEnquiries->each(function (Enquiry $enquiry) {
            $enquiry->forceFill(['last_reminder_sent_at' => now()])->save();
        });

        $this->info(sprintf('Sent SLA reminder for %d enquiries.', $pendingEnquiries->count()));

        return self::SUCCESS;
    }
}
