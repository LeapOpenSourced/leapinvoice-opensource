<?php

namespace App\Services;

use App\Contracts\CustomerContract;
use App\Helpers\CustomerDbHelper;
use App\Models\CompanyDetail;
use App\Models\User;

class CustomerService implements CustomerContract
{
    use CustomerDbHelper;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(array $input, User $user, $isApi = false)
    {

        if ($isApi) {
            $db = $this->connectToPerfexDatabase();

            $currency = $db->table('tblcurrencies')->where('name', $input['default_currency'])->first();
            $input['default_currency'] = $currency->id ?? 1;
        }
        $company_email = $input['company_email'];
        unset($input['company_email']);

        $id = $this->createCustomer($input, $user->slug);

        $slug = $user->slug;

        CompanyDetail::updateOrCreate([
            'tenant_id' => $id,
            'slug' => $slug,
        ], ['email' => $company_email]);

        return $id;
    }

    public function get(User $user, $name)
    {
        return $this->retrieveCustomerFromPerfexName($name, '', $user->slug);
    }
}
