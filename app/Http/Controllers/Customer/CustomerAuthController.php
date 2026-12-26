<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CustomerAccount;
use App\Models\Order;
use App\Services\AdminNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class CustomerAuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('customer.home');
        }

        return view('customer.register');
    }

    public function register(Request $request)
    {
        $company = Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:customer_accounts,email'],
            'phone' => ['required', 'digits:10'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms' => ['accepted'],
        ]);

        $branchId = session('customer_branch_id');

        $selectedBranch = $branchId
            ? Branch::query()
                ->where('company_id', $company->id)
                ->where('is_active', true)
                ->find($branchId)
            : null;

        if (!$selectedBranch) {
            return redirect()
                ->route('customer.register')
                ->withErrors([
                    'branch' => 'Please select an active branch before creating your account.',
                ]);
        }

        $customerAccount = CustomerAccount::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'branch_id' => $selectedBranch->id,
        ]);

        app(AdminNotificationService::class)->create(
            companyId: (int) $company->id,
            branchId: $selectedBranch->id,
            type: 'new_customer_registration',
            title: 'New Customer Registration',
            message: $customerAccount->name . ' has registered a new website customer account.',
            data: [
                'customer_account_id' => $customerAccount->id,
                'customer_name' => $customerAccount->name,
                'customer_email' => $customerAccount->email,
            ],
            subject: $customerAccount
        );

        return redirect()
            ->route('customer.login')
            ->with('success', 'Your account has been created successfully. Please log in.');
    }
    public function showLogin()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('customer.home');
        }

        return view('customer.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower($credentials['email']);

        if (Auth::guard('customer')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->intended(route('customer.home'));
        }

        return back()
            ->withErrors([
                'email' => 'The email address or password is incorrect.',
            ])
            ->onlyInput('email');
    }

    public function account()
    {
        $customer = Auth::guard('customer')->user();

        $orders = Order::query()
            ->where('customer_account_id', $customer->id)
            ->whereHas('customCakeDetail')
            ->with([
                'customCakeDetail',
                'payments',
            ])
            ->latest('placed_at')
            ->get();

        return view('customer.account', compact('customer', 'orders'));
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('customer.home')
            ->with('success', 'You have been logged out successfully.');
    }
}
