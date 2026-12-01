<?php

return [
    'business_information_title' => 'Business Information',
    'business_information_hint' => 'Update your business identification and logo. This will appear on invoices.',

    'business_identification' => 'Business Identification',
    'business_identification_hint' => 'VAT, TIN, Business ID, or any official identifier.',

    'company_logo' => 'Company Logo',
    'current_logo' => 'Current logo',
    'company_logo_hint' => 'PNG or JPG, max 2MB. Used on invoices and exports.',

    'display_currency' => 'Display currency',
    'display_currency_hint' => 'Select the currencies you want to display on your profile or use in transactions. You can choose multiple currencies.',

    /*
    |--------------------------------------------------------------------------
    | Tabs
    |--------------------------------------------------------------------------
    */
    'vat_business_info' => 'VAT / Business Info',
    'profile_info' => 'Profile Information',
    'update_password' => 'Update Password',
    'manage_users' => 'Team Members',
    'delete_account' => 'Delete Account',

    /*
    |--------------------------------------------------------------------------
    | Profile Information Section
    |--------------------------------------------------------------------------
    */
    'profile_information_title' => 'Profile Information',
    'profile_information_hint' => "Update your account's profile information and email address.",

    'name' => 'Name',
    'business_name' => 'Business Name',
    'default_currency' => 'Default Currency',
    'default_currency_hint' => 'This will be used as the default currency across invoices, expenses, and reports.',

    'business_address' => 'Business Address',
    'city' => 'City',
    'state' => 'State/Province',
    'postal_code' => 'Postal Code',
    'country' => 'Country',
    'business_phone' => 'Business Phone',
    'email' => 'Email',

    'email_unverified' => 'Your email address is unverified.',
    'resend_verification' => 'Click here to re-send the verification email.',
    'verification_sent' => 'A new verification link has been sent to your email address.',

    /*
    |--------------------------------------------------------------------------
    | Update Password Section
    |--------------------------------------------------------------------------
    */
    'update_password_title' => 'Update Password',
    'update_password_hint' => 'Ensure your account is using a long, random password to stay secure.',

    'current_password' => 'Current Password',
    'new_password' => 'New Password',
    'confirm_password' => 'Confirm Password',

    /*
    |--------------------------------------------------------------------------
    | Delete Account Section
    |--------------------------------------------------------------------------
    */
    'delete_account_title' => 'Delete Account',
    'delete_account_warning' => 'Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.',

    'confirm_delete_title' => 'Are you sure you want to delete your account?',
    'confirm_delete_description' => 'Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.',

    /*
    |--------------------------------------------------------------------------
    | Team Members Section
    |--------------------------------------------------------------------------
    */
    'manage_users_title' => 'Manage Team Members',
    'manage_users_hint' => 'Add users to your company account. Team members have full access to company data.',
    'new_user_name' => 'New User Name',
    'new_user_email' => 'New User Email',
    'new_user_password' => 'Password',
    'new_user_password_confirmation' => 'Confirm Password',
    'add_user' => 'Add User',
    'user_created' => 'Team member created.',
    'user_deleted' => 'Team member deleted.',
    'ownership_transferred' => 'Ownership transferred.',
    'company_users' => 'Company Users',
    'access' => 'Access',
    'full_access' => 'Full Access',
    'actions' => 'Actions',
    'owner' => 'Owner',
    'transfer_ownership' => 'Make Owner',
    'delete_user' => 'Delete User',
    'confirm_delete_user' => 'Delete this user?',
    'owner_only_action_error' => 'Only the account owner can manage users.',
    'cannot_delete_yourself_error' => 'You cannot delete your own user from this list.',
    'cannot_delete_owner_error' => 'The account owner cannot be deleted.',
    'cannot_transfer_to_yourself_error' => 'You are already the account owner.',
    'you' => 'You',

    /*
    |--------------------------------------------------------------------------
    | Common / Buttons / Status
    |--------------------------------------------------------------------------
    */
    'password' => 'Password',
    'save' => 'Save',
    'saved' => 'Saved.',
    'cancel' => 'Cancel',

    // E-conomic

    'economic_tab' => 'E-conomic',
    'economic_title' => 'E-conomic Integration',
    'economic_desc' => 'Connect your e-conomic account. Invoices will be sent as drafts to e-conomic when created.',
    'economic_app_secret_token' => 'App Secret Token (X-AppSecretToken)',
    'economic_agreement_grant_token' => 'Agreement Grant Token (X-AgreementGrantToken)',
    'economic_credential_error' => 'E-conomic credentials are invalid or the service is unreachable.',
    'economic_connected' => 'Connected to e-conomic',
    'economic_disconnect' => 'Disconnect',
    'economic_connect' => 'Connect to e-conomic',

    // NAV

    'nav_title' => 'Hungary Nav Information',
    'nav_desc' => 'Add credentials for your nav account, all are required',

    'nav_username' => 'Nav Username',
    'nav_password' => 'Nav Password',
    'nav_tax' => 'Nav Tax',
    'sign_key' => 'Sign Key',
    'ex_key' => 'Exchange Key',

    'nav_credential_error' => 'NAV credentials are invalid or NAV service is unreachable.',

    'danger_zone' => 'Danger Zone',
    'action_irreversible' => 'These actions are irreversible. Please choose carefully.',

    'reset_account' => 'Reset Account',
    'reset_account_desc' => 'Remove all your data and start fresh. Your account will remain active.',

    'reset' => 'Reset',
    'delete_account_desc' => 'Permanently delete your account and all associated data.',

    'reset_account_title' => 'Are you sure you want to reset your account?',
    'confirm_reset_account' => 'Confirm Reset Account',
    'confirm_reset_account_description' => 'Resetting your account will permanently delete all your data, including invoices, expenses, customers, and settings. Your account will remain active, but all data will be removed. Please enter your password to confirm you would like to reset your account.',

    'account_reset_success' => 'Account reset successfully.',
    'account_reset_success_desc' => ' Your account has been reset successfully. You can now start fresh.',
    'ok' => 'OK',

    // PArtner
    'partner_title' => 'Account Mode',
    'partner_desc' => 'Account when partner mode, can invite and manage multiple clients',
    'partner_mode' => 'Partner Mode',

    // Nav
    'nav_banner_title' => 'NAV Integration',
    'nav_banner_subtitle' => 'Configure Hungarian NAV invoicing.',

    'profile_sub' => 'Update your account and personal details.',
    'password_sub' => 'Keep your account secure with a strong password.',
    'manage_sub' => 'Invite and manage your team members.',
    'subscription' => 'Subscription',
    'cancel_subscription' => 'Cancel Subscription',
    'subscription_sub' => 'Manage your subscription plan and billing details.',
    'subscription_management' => 'Subscription Management',
    'subscription_cancel_sub1' => 'You are currently on',
    'subscription_cancel_sub2' => 'Next payment:',
    'subscription_cancel_sub3' => 'Your subscription is set to cancel at the end of the billing period.',
    'subscription_cancel_sub4' => 'Your subscription will renew automatically.',
    'subscription_cancel_sub5' => ' You don’t have an active subscription.',
    'subscription_cancel_sub6' => 'Changes may take up to a minute to reflect.',
    'keep_subscription' => 'Keep Subscription',
    'subscription_cancel_sub7' => '  You will still have access until the end of your billing period.',
    'resume_subscription' => 'Resume Subscription',

    'partner_mode_desc' => 'When enabled, you can invite and manage multiple clients under one account. This is ideal for accountants, bookkeepers, or agencies managing multiple businesses. Each client will have their own separate data and invoices, but you can easily switch between them from your profile.',
    'vat_enabled' => 'VAT Enabled',
    'vat_enabled_desc' => 'When enabled, VAT will be calculated and displayed on invoices based on the VAT rate you set for each product or service. This is important for businesses that are required to charge VAT on their sales.',
    'payment_reminder_settings' => 'Payment Reminder Settings',
    'payment_reminder_settings_desc' => 'Set how many days before the due date the system should send a reminder.',
    'payment_reminder_count' => 'Days Before Due Date',
];
