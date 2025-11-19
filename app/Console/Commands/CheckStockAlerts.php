<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use App\Models\Setting;
use App\Notifications\CriticalStockAlert;
use App\Models\EmailLog;
use Illuminate\Support\Facades\Notification;

class CheckStockAlerts extends Command
{
    protected $signature = 'check:stock-alerts';
    protected $description = 'Check for items with critical stock levels and notify admins';

    // This sends email to the user address filled in Settings cron_email
    public function handle()
    {
        $criticalItems = Item::whereColumn('item_per_unit', '<', 'stock_alert')->get();
        $cron_email1 = Setting::orderBy('id', 'desc')->value('cron_email');

        if ($criticalItems->isEmpty()) {
            $this->info('No critical items found.');
                EmailLog::create([
                'to_email' => $cron_email1,
                'subject' => 'No critical items found',
                'status' => 'sent',
                'sent_at' => now(),
            ]);
            return;
        }

        foreach ($criticalItems as $item) {
            Notification::route('mail', $cron_email1)->notify(new CriticalStockAlert($item)); //To send a notification via email to a plain email address, use Laravel's Notification::route() helper instead.
        }

        EmailLog::create([
            'to_email' => $cron_email1,
            'subject' => 'Stock Alert Notification',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        $this->info('Critical stock notifications sent.');
    }

    // This sends email to the admin user address
    /*public function handle()
    {
        $criticalItems = Item::whereColumn('item_per_unit', '<', 'stock_alert')->get();
        $admin = User::where('role_id', 1)->first(); // Adjust as needed

        EmailLog::create([
            'to_email' => $admin->email,
            'subject' => 'Stock Alert Notification',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        if ($criticalItems->isEmpty()) {
            $this->info('No critical items found.');
            return;
        }

        foreach ($criticalItems as $item) {
            $admin->notify(new CriticalStockAlert($item));
        }

        $this->info('Critical stock notifications sent.');
    }*/

}

