<?php

namespace App\Livewire;

use App\Helpers\CustomerDbHelper;
use App\Models\BankStatementFile;
use App\Models\CurrencyRate;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class AdminOverviewLiveWire extends Component
{
    use CustomerDbHelper;
    use WithPagination;

    public $selectedCurrency = 'DKK';

    protected $queryString = [
        'selectedCurrency' => ['except' => 'DKK'],
    ];

    public function updatedBaseCurrency()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $user = Auth::user();
        if (! $user->super_admin) {
            abort(403);
        }
    }

    public function render()
    {
        $thisMonthStart = Carbon::now()->startOfMonth();
        $thisMonthEnd = Carbon::now()->endOfMonth();

        $normal_users_count = User::where('is_partner', 0)->count();
        $partner_users_count = User::where('is_partner', 1)->count();
        $subscribed_users = User::where('is_pro', 1)->count();
        $all_users = User::count();

        $users_this_month = User::whereBetween('created_at', [$thisMonthStart, $thisMonthEnd])->count();

        $partner_this_month = User::where('is_partner', 1)
            ->whereBetween('created_at', [$thisMonthStart, $thisMonthEnd])
            ->count();

        $subscribed_this_month = User::where('is_pro', 1)
            ->whereBetween('updated_at', [$thisMonthStart, $thisMonthEnd])
            ->count();

        $bank_statement_count = BankStatementFile::where('parsed', 1)->count();

        $statement_this_month = BankStatementFile::where('parsed', 0)
            ->count();

        $currencies = CurrencyRate::query()
            ->select('from_currency_code')
            ->distinct()
            ->pluck('from_currency_code');

        $rates = CurrencyRate::query()
            ->where('from_currency_code', $this->selectedCurrency)
            ->paginate(5);

        $migrations = DB::table('migrations')
            ->orderByDesc('batch')
            ->orderByDesc('id')
            ->limit(5)->get();

        $online_users = DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', now()->subMinutes(5)->timestamp)
            ->distinct('user_id')
            ->count('user_id');

        $perfex_events = $this->retrieveEvents();

        return view('livewire.admin-overview-live-wire', [
            'stats' => $this->getSystemStats(),

            'normal_count' => $normal_users_count,
            'partner_count' => $partner_users_count,
            'users_count' => $all_users,
            'subscribed_count' => $subscribed_users,

            // monthly
            'users_this_month' => $users_this_month,
            'partner_this_month' => $partner_this_month,
            'subscribed_this_month' => $subscribed_this_month,
            'statement_this_month' => $statement_this_month,
            'migrations' => $migrations,
            'statement_count' => $bank_statement_count,
            'currencies' => $currencies,
            'rates' => $rates,
            'online_users' => $online_users,
            'perfex_events' => $perfex_events,
        ]);
    }

    public function getSystemStats(): array
    {
        $stats = [
            'os' => PHP_OS_FAMILY,
            'cpu_usage' => null,
            'memory_usage' => null,
            'disk_usage' => null,
        ];

        try {

            /*
            |--------------------------------------------------------------------------
            | WINDOWS
            |--------------------------------------------------------------------------
            */
            if (PHP_OS_FAMILY === 'Windows') {

                // CPU Usage
                $cpu = shell_exec(
                    'powershell "(Get-Counter \'\\Processor(_Total)\\% Processor Time\').CounterSamples.CookedValue"'
                );

                $stats['cpu_usage'] = round((float) trim($cpu), 2);

                // Memory Usage %
                $memory = shell_exec(
                    'powershell "(Get-CimInstance Win32_OperatingSystem | Select-Object @{Name=\'Usage\';Expression={((($_.TotalVisibleMemorySize - $_.FreePhysicalMemory)*100)/$_.TotalVisibleMemorySize)}}).Usage"'
                );

                $stats['memory_usage'] = round((float) trim($memory), 2);

                // Disk Usage %
                $disk = shell_exec(
                    'powershell "$disk = Get-PSDrive C; [math]::Round((($disk.Used / ($disk.Used + $disk.Free)) * 100),2)"'
                );

                $stats['disk_usage'] = round((float) trim($disk), 2);
            }

            /*
            |--------------------------------------------------------------------------
            | LINUX
            |--------------------------------------------------------------------------
            */ else {

                // CPU Load Average
                $load = sys_getloadavg();

                $stats['cpu_usage'] = round($load[0], 2);

                // Memory Usage %
                $free = shell_exec('free | grep Mem');

                $free = (string) trim($free);

                $free_arr = preg_split('/\s+/', $free);

                $total_memory = (float) ($free_arr[1] ?? 0);
                $used_memory = (float) ($free_arr[2] ?? 0);

                if ($total_memory > 0) {
                    $stats['memory_usage'] = round(($used_memory / $total_memory) * 100, 2);
                }

                // Disk Usage %
                $disk_total = disk_total_space('/');

                $disk_free = disk_free_space('/');

                if ($disk_total > 0) {
                    $stats['disk_usage'] = round(
                        (($disk_total - $disk_free) / $disk_total) * 100,
                        2
                    );
                }
            }

        } catch (\Throwable $e) {

            report($e);

        }

        return $stats;
    }
}
