<?php

namespace Database\Seeders;

use App\Models\Debtor;
use App\Models\Loan;
use App\Models\PaymentSchedule;
use Illuminate\Database\Seeder;

class DebtorNamesSeeder extends Seeder
{
    // Simple list of names so the Loans table is not empty.
    private const NAMES = [
        ['Maria', 'Santos'],
        ['Jose', 'Reyes'],
        ['Ana', 'Cruz'],
        ['Carlo', 'Garcia'],
        ['Liza', 'Mendoza'],
        ['Miguel', 'Torres'],
        ['Grace', 'Ramos'],
        ['Daniel', 'Flores'],
        ['Rosa', 'Bautista'],
        ['Leo', 'Villanueva'],
    ];

    private const TYPES = ['daily', 'weekly', 'monthly'];

    public function run(): void
    {
        foreach (self::NAMES as $i => [$fname, $lname]) {
            $email = strtolower($fname.'.'.$lname).'@names.example';

            if (Debtor::where('email', $email)->exists()) {
                continue;
            }

            $debtor = new Debtor();
            $debtor->fname = $fname;
            $debtor->lname = $lname;
            $debtor->barangay = 'Poblacion';
            $debtor->town = 'Catigbian';
            $debtor->province = 'Bohol';
            $debtor->email = $email;
            $debtor->cell_no = sprintf('0911000%04d', $i + 1);
            $debtor->reference = 'Juan '.$lname;
            $debtor->reference_no = sprintf('0922000%04d', $i + 1);
            $debtor->occupation = 'Vendor';
            $debtor->credit_limit = 50000;
            $debtor->save();

            $type = self::TYPES[$i % 3];
            $terms = match ($type) {
                'daily' => 45,
                'weekly' => 20,
                'monthly' => 12,
            };
            $principal = 10000 + ($i * 2000);

            $loan = new Loan();
            $loan->debtor_id = $debtor->id;
            $loan->type = $type;
            $loan->principal = $principal;
            $loan->terms = $terms;
            $loan->interest_rate = 12;
            $loan->start_date = now()->toDateString();
            $loan->end_date = match ($type) {
                'daily' => now()->addDays($terms)->toDateString(),
                'weekly' => now()->addWeeks($terms)->toDateString(),
                'monthly' => now()->addMonths($terms)->toDateString(),
            };
            $loan->status = 'approved';
            $loan->release_date = now()->toDateString();
            $loan->save();

            for ($t = 1; $t <= $terms; $t++) {
                $schedule = new PaymentSchedule();
                $schedule->loan_id = $loan->id;
                $schedule->date = match ($type) {
                    'daily' => now()->addDays($t)->toDateString(),
                    'weekly' => now()->addWeeks($t)->toDateString(),
                    'monthly' => now()->addMonths($t)->toDateString(),
                };
                $schedule->principal = $principal / $terms;
                $schedule->interest = 0;
                $schedule->payable = $principal / $terms;
                $schedule->balance = $principal / $terms;
                $schedule->save();
            }
        }
    }
}
