<?php

return [

    'email_not_found' => 'Kundens e-post ble ikke funnet. Vennligst angi e-postadresse.',
    'marked_as_paid' => 'Markert som betalt og faktura sendt på e-post.',
    'failed' => 'Mislyktes',
    'success' => 'Vellykket',
    'vat_recorded' => 'MVA-betaling registrert.',

    'template_deleted_success' => 'Mal slettet.',
    'template_applied_success' => 'Mal brukt.',

    'unable_to_credit_note' => 'Kan ikke opprette kreditnota for denne fakturaen.',
    'unsufficient_amount' => 'Kreditnotaens beløp må være mindre enn eller lik det opprinnelige fakturabeløpet.',
    'credit_note_credited' => 'Kreditnota opprettet og brukt.',

    'refund_failed' => 'Refusjon mislyktes. Vennligst prøv igjen.',
    'refund_unsufficient_funds' => 'Refusjon mislyktes på grunn av utilstrekkelige midler.',
    'refund_success' => 'Refusjon behandlet.',

    'customer_created' => 'Kunde opprettet.',
    'customer_updated' => 'Kunde oppdatert.',

    'tenant_sync_success' => 'Forespørsel om synkronisering sendt.',
    'tenant_sync_failed' => 'Kunne ikke sende synkroniseringsforespørsel. Prøv igjen.',

    'tenant_pending_sync' => 'Det oppstod et problem med tilkoblingen til databasen. Prøv å synkronisere igjen.',
    'user_details_created' => 'Brukerdetaljer opprettet.',
    'db_preparing' => 'Forbereder database. Vennligst vent...',

    'expense_cannot_delete' => 'Kan ikke fjerne. Andre utgifter bruker denne kategorien. Oppdater utgiften.',
    'expense_deleted' => 'Kategori fjernet.',
    'expense_updated' => 'Kategori oppdatert.',
    'expense_error' => 'Det oppstod en feil under behandling av kategori.',
    'expense_atleast_one' => 'Vennligst opprett minst én utgiftskategori først.',

    'attachment_not_exceed' => 'Vedlegg må ikke overstige 5MB.',
    'attachment_only_images' => 'Kun JPG-, PNG- eller PDF-filer er tillatt.',

    'expense_added' => 'Utgift lagt til.',
    'expense_model_updated' => 'Utgift oppdatert.',
    'expense_model_deleted' => 'Utgift slettet.',

    'payment_mode_created' => 'Betalingsmåte opprettet.',
    'payment_mode_error' => 'Det oppstod en feil ved opprettelse av betalingsmåte.',
    'payment_mode_removed' => 'Betalingsmåte fjernet.',
    'payment_mode_cannot_delete' => 'Kan ikke fjerne. Andre utgifter bruker denne betalingsmåten. Oppdater utgiften.',
    'payment_mode_updated' => 'Betalingsmåte oppdatert.',

    'expense_created_from_invoice_request' => 'Utgift opprettet fra ventende fakturaforespørsel.',
    'expense_failed_from_invoice_request' => 'Kunne ikke opprette utgift fra ventende fakturaforespørsel.',

    'tax_created' => 'Ny avgift lagt til.',
    'tax_updated' => 'Avgift oppdatert.',
    'tax_error' => 'Det oppstod en feil under behandling av avgift.',
    'tax_removed' => 'Avgift fjernet.',
    'tax_cannot_delete' => 'Kan ikke fjerne. Andre utgifter bruker denne avgiften. Oppdater utgiften.',
    'pending_expense_remove' => 'Ventende utgift fjernet',

    // Norwegian (no)
    'invoice_not_found' => 'Faktura ble ikke funnet.',
    'invoice_duplicated_success' => 'Faktura ble duplisert.',
    'invoice_duplicated_failed' => 'Kunne ikke duplisere fakturaen. Vennligst prøv igjen.',
    'invoice_emailed_success' => 'Faktura sendt på e-post.',
    'client_email_not_found' => 'Kundens e-postadresse ble ikke funnet. Angi kundens e-postadresse.',

    'invitation_declined' => 'Invitasjonen ble avslått.',
    'invitation_accepted' => 'Invitasjonen ble akseptert.',
    'invitation_removed' => 'Invitasjonen ble fjernet.',
    'client_request_accepted' => 'Kundeforespørselen ble akseptert.',

    'company_account_required' => 'Firmakonto kreves for å utføre denne handlingen.',
    'subscription_canceled_at_period_end' => 'Abonnementet vil bli avsluttet ved slutten av gjeldende faktureringsperiode.',
    'pro_only' => 'Denne funksjonen krever et Pro-abonnement. Oppgrader for å få tilgang til funksjonen.',
    'tax_feature_disabled' => 'Skattefunksjonen er for øyeblikket deaktivert. Aktiver den i innstillingene for å bruke funksjonen.',

    'login_failed' => 'Innlogging mislyktes. Vennligst prøv igjen.',
    'company_details_not_found' => 'Firmadetaljer ble ikke funnet for den valgte kunden.',
    'no_user_found_email' => 'Ingen bruker funnet med denne e-postadressen.',
    'cannot_invite_self' => 'Du kan ikke invitere deg selv.',
    'already_partner' => 'Denne brukeren er allerede partner.',
    'already_client' => 'Denne brukeren er allerede din kunde.',
    'already_invited' => 'Denne brukeren er allerede invitert.',

    'recurring_save' => 'Faktura satt som gjentakende',
    'recurring_cleared' => 'Gjentakende faktura fjernet',
    'please_create_customer' => 'Opprett en kunde for å fortsette onboarding.',
    'please_create_payment_mode' => 'Opprett en betalingsmetode for å fortsette onboarding.',
];
