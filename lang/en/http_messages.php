<?php

return [

    'email_not_found' => 'Client Email not found. Please set the email',
    'marked_as_paid' => 'Mark as paid and Invoice emailed successfully.',
    'failed' => 'Failed',
    'success' => 'Success',
    'vat_recorded' => 'VAT payment recorded.',

    'template_deleted_success' => 'Template deleted successfully.',
    'template_applied_success' => 'Template applied successfully.',

    'unable_to_credit_note' => 'Unable to create credit note for this invoice.',
    'unsufficient_amount' => 'The credit note amount must be less than or equal to the original invoice amount.',
    'credit_note_credited' => 'Credit note created and applied successfully.',

    'refund_failed' => 'Refund failed. Please try again.',
    'refund_unsufficient_funds' => 'Refund failed due to insufficient funds.',
    'refund_success' => 'Refund processed successfully.',

    'customer_created' => 'Customer created successfully.',
    'customer_updated' => 'Customer updated successfully.',

    'tenant_sync_success' => 'Tenant sync request sent successfully.',
    'tenant_sync_failed' => 'Failed to send tenant sync request. Please try again.',

    'tenant_pending_sync' => 'There was an issue connecting to your tenant database. Please try syncing again.',
    'user_details_created' => 'User details created successfully.',
    'db_preparing' => 'Preparing database. Please wait...',

    'expense_cannot_delete' => 'Cannot remove. Other expenses are using this category. Please update the expense.',
    'expense_deleted' => 'Successfully removed category.',
    'expense_updated' => 'Successfully updated category.',
    'expense_error' => 'Error has occur while processing category.',
    'expense_atleast_one' => 'Please create at least one expense category first.',

    'attachment_not_exceed' => 'Attachment size must not exceed 5MB.',
    'attachment_only_images' => 'Only JPG, PNG, or PDF files are allowed.',

    'expense_added' => 'Expense added successfully.',
    'expense_model_updated' => 'Expense updated successfully.',
    'expense_model_deleted' => 'Expense deleted successfully.',

    'payment_mode_created' => 'Successfully created payment mode.',
    'payment_mode_error' => 'Error has occur while creating payment mode.',
    'payment_mode_removed' => 'Successfully removed payment mode.',
    'payment_mode_cannot_delete' => 'Cannot remove. Other expenses are using this mode. Please update the expense.',
    'payment_mode_updated' => 'Successfully updated payment mode.',

    'expense_created_from_invoice_request' => 'Expense created successfully from pending invoice request.',
    'expense_failed_from_invoice_request' => 'Failed to create expense from pending invoice request.',

    'tax_created' => 'Successfully added new tax.',
    'tax_updated' => 'Successfully updated the tax.',
    'tax_error' => 'Error has occur while processing tax.',
    'tax_removed' => 'Successfully removed tax.',
    'tax_cannot_delete' => 'Cannot remove. Other expenses are using this tax. Please update the expense.',

    'pending_expense_remove' => 'Pending expense removed',

    'invoice_not_found' => 'Invoice not found.',
    'invoice_duplicated_success' => 'Invoice duplicated successfully.',
    'invoice_duplicated_failed' => 'Failed to duplicate invoice. Please try again.',
    'invoice_emailed_success' => 'Invoice emailed successfully.',
    'client_email_not_found' => 'Client email not found. Please set the email address for the client.',

    'invitation_declined' => 'Invitation declined.',
    'invitation_accepted' => 'Invitation accepted.',
    'invitation_removed' => 'Invitation removed.',
    'client_request_accepted' => 'Client request accepted.',

    'company_account_required' => 'Company account is required to perform this action.',
    'subscription_canceled_at_period_end' => 'Subscription will be canceled at the end of the current billing period.',
    'pro_only' => 'This feature requires a Pro subscription. Please upgrade to access this feature.',
    'tax_feature_disabled' => 'Tax feature is currently disabled. Please enable it in settings to use this feature.',

    'login_failed' => 'Login failed. Please try again.',
    'company_details_not_found' => 'Company details not found for the selected customer.',
    'no_user_found_email' => 'No user found with this email.',
    'cannot_invite_self' => 'You cannot invite yourself.',
    'already_partner' => 'This user is already a partner.',
    'already_client' => 'This user is already a client of yours.',
    'already_invited' => 'This user is already invited.',

    'recurring_save' => 'Invoice set to recurring',
    'recurring_cleared' => 'Recurring invoice cleared',
    'please_create_customer' => 'Please create a customer to proceed onboarding.',
    'please_create_payment_mode' => 'Please create a payment mode to proceed onboarding.',
    'ai_not_configured' => 'AI parsing is not set up on this server. Ask your administrator to add an Anthropic API key (CLAUDE_KEY).',

];
