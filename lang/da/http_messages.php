<?php

return [

    'email_not_found' => 'Klientens e-mail blev ikke fundet. Angiv venligst en e-mail.',
    'marked_as_paid' => 'Markeret som betalt og faktura sendt via e-mail.',
    'failed' => 'Mislykkedes',
    'success' => 'Succes',
    'vat_recorded' => 'Momsbetaling registreret.',

    'template_deleted_success' => 'Skabelonen blev slettet.',
    'template_applied_success' => 'Skabelonen blev anvendt.',

    'unable_to_credit_note' => 'Kan ikke oprette kreditnota for denne faktura.',
    'unsufficient_amount' => 'Kreditnotaens beløb skal være mindre end eller lig med det oprindelige fakturabeløb.',
    'credit_note_credited' => 'Kreditnota oprettet og anvendt.',

    'refund_failed' => 'Refusion mislykkedes. Prøv venligst igen.',
    'refund_unsufficient_funds' => 'Refusion mislykkedes på grund af utilstrækkelige midler.',
    'refund_success' => 'Refusion gennemført.',

    'customer_created' => 'Kunden blev oprettet.',
    'customer_updated' => 'Kunden blev opdateret.',

    'tenant_sync_success' => 'Anmodning om synkronisering af tenant blev sendt.',
    'tenant_sync_failed' => 'Kunne ikke sende synkroniseringsanmodning til tenant. Prøv igen.',

    'tenant_pending_sync' => 'Der opstod et problem med forbindelsen til din tenant-database. Prøv at synkronisere igen.',
    'user_details_created' => 'Brugeroplysninger blev oprettet.',
    'db_preparing' => 'Forbereder database. Vent venligst...',

    'expense_cannot_delete' => 'Kan ikke fjerne. Andre udgifter bruger denne kategori. Opdater venligst udgiften.',
    'expense_deleted' => 'Kategori blev fjernet.',
    'expense_updated' => 'Kategori blev opdateret.',
    'expense_error' => 'Der opstod en fejl under behandling af kategori.',
    'expense_atleast_one' => 'Opret venligst mindst én udgiftskategori først.',

    'attachment_not_exceed' => 'Vedhæftningsstørrelsen må ikke overstige 5MB.',
    'attachment_only_images' => 'Kun JPG-, PNG- eller PDF-filer er tilladt.',

    'expense_added' => 'Udgift blev tilføjet.',
    'expense_model_updated' => 'Udgift blev opdateret.',
    'expense_model_deleted' => 'Udgift blev slettet.',

    'payment_mode_created' => 'Betalingsmetode blev oprettet.',
    'payment_mode_error' => 'Der opstod en fejl under oprettelse af betalingsmetode.',
    'payment_mode_removed' => 'Betalingsmetode blev fjernet.',
    'payment_mode_cannot_delete' => 'Kan ikke fjerne. Andre udgifter bruger denne metode. Opdater venligst udgiften.',
    'payment_mode_updated' => 'Betalingsmetode blev opdateret.',

    'expense_created_from_invoice_request' => 'Udgift blev oprettet fra afventende fakturaanmodning.',
    'expense_failed_from_invoice_request' => 'Kunne ikke oprette udgift fra afventende fakturaanmodning.',

    'tax_created' => 'Ny skat blev tilføjet.',
    'tax_updated' => 'Skatten blev opdateret.',
    'tax_error' => 'Der opstod en fejl under behandling af skatten.',
    'tax_removed' => 'Skatten blev fjernet.',
    'tax_cannot_delete' => 'Kan ikke fjerne. Andre udgifter bruger denne skat. Opdater venligst udgiften.',
    'pending_expense_remove' => 'Afventende udgift fjernet',

    // Danish (da)
    'invoice_not_found' => 'Faktura blev ikke fundet.',
    'invoice_duplicated_success' => 'Faktura blev duplikeret.',
    'invoice_duplicated_failed' => 'Kunne ikke duplikere fakturaen. Prøv igen.',
    'invoice_emailed_success' => 'Faktura blev sendt via e-mail.',
    'client_email_not_found' => 'Kundens e-mail blev ikke fundet. Angiv kundens e-mailadresse.',

    'invitation_declined' => 'Invitation afvist.',
    'invitation_accepted' => 'Invitation accepteret.',
    'invitation_removed' => 'Invitation fjernet.',
    'client_request_accepted' => 'Kundeanmodning accepteret.',

    'company_account_required' => 'Firmakonto er påkrævet for at udføre denne handling.',
    'subscription_canceled_at_period_end' => 'Abonnementet vil blive annulleret ved slutningen af den nuværende faktureringsperiode.',
    'pro_only' => 'Denne funktion kræver et Pro-abonnement. Opgrader for at få adgang til funktionen.',
    'tax_feature_disabled' => 'Skattefunktionen er i øjeblikket deaktiveret. Aktivér den i indstillingerne for at bruge funktionen.',

    'login_failed' => 'Login mislykkedes. Prøv igen.',
    'company_details_not_found' => 'Firmaoplysninger blev ikke fundet for den valgte kunde.',
    'no_user_found_email' => 'Ingen bruger fundet med denne e-mailadresse.',
    'cannot_invite_self' => 'Du kan ikke invitere dig selv.',
    'already_partner' => 'Denne bruger er allerede partner.',
    'already_client' => 'Denne bruger er allerede din kunde.',
    'already_invited' => 'Denne bruger er allerede inviteret.',

    'recurring_save' => 'Faktura er sat til gentagelse',
    'recurring_cleared' => 'Gentagende faktura fjernet',
    'please_create_customer' => 'Opret venligst en kunde for at fortsætte onboarding.',
    'please_create_payment_mode' => 'Opret venligst en betalingsmetode for at fortsætte onboarding.',
];
