<?php

namespace App\Livewire;

use App\Helpers\CurrencyRateHelper;
use App\Helpers\CustomerDbHelper;
use App\Helpers\DashboardDbHelper;
use Auth;
use Livewire\Component;

class OnboardingLiveWire extends Component
{
    use CurrencyRateHelper;
    use CustomerDbHelper;
    use DashboardDbHelper;

    public $currencies;

    public $onboardingDone = false;

    public $vatEnabled = false;

    public $languages = [
        ['code' => 'en', 'name' => 'English'],
        ['code' => 'da', 'name' => 'Danish'],
        ['code' => 'pl', 'name' => 'Polish'],
        ['code' => 'sv', 'name' => 'Swedish'],
        ['code' => 'hu', 'name' => 'Hungarian'],
    ];

    public $language;

    public $currency;

    public function mount()
    {
        $user = Auth::user();

        $userCurrencies = $user->currencies ?? [];
        $this->language = $user->default_language;
        $this->currency = $user->default_currency;

        $this->vatEnabled = $user->tax_on;

        $this->currencies = collect($this->retrieveCurrencies())

            ->unique('id')
            ->values()
            ->all();
    }

    public function setLanguage($lang)
    {

        $allowedLanguages = collect($this->languages)
            ->pluck('code')
            ->toArray();

        if (! in_array($lang, $allowedLanguages)) {
            return;
        }

        auth()->user()->update([
            'default_language' => $lang,
        ]);

        session(['locale' => $lang]);

        app()->setLocale($lang);

        $this->dispatch('$refresh');
        $this->checkOnboarding();

    }

    public function setCurrency($currencyId)
    {
        auth()->user()->update([
            'default_currency' => $currencyId,
        ]);
        $this->checkOnboarding();
    }

    public function render()
    {
        $this->checkOnboarding();

        return view('livewire.onboarding-live-wire');
    }

    public function setVatEnabled($enabled)
    {
        auth()->user()->update([
            'tax_on' => $enabled,
        ]);

        $this->vatEnabled = $enabled;
    }

    public function checkOnboarding()
    {
        $user = Auth::user();

        $this->onboardingDone = $user->default_currency !== 0 && $user->default_language !== null;
    }

    public function completeOnboarding()
    {
        if ($this->onboardingDone) {
            return redirect()->route('dashboard');
        }
    }
}
