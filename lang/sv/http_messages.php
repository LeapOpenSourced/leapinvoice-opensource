<?php

return [

    'email_not_found' => 'Kundens e-post hittades inte. Ange e-postadress.',
    'marked_as_paid' => 'Markerad som betald och fakturan skickades via e-post.',
    'failed' => 'Misslyckades',
    'success' => 'Lyckades',
    'vat_recorded' => 'Momsbetalning registrerad.',

    'template_deleted_success' => 'Mall raderades.',
    'template_applied_success' => 'Mall tillämpades.',

    'unable_to_credit_note' => 'Kan inte skapa kreditnota för denna faktura.',
    'unsufficient_amount' => 'Kreditnotans belopp måste vara mindre än eller lika med det ursprungliga fakturabeloppet.',
    'credit_note_credited' => 'Kreditnota skapad och tillämpad.',

    'refund_failed' => 'Återbetalning misslyckades. Försök igen.',
    'refund_unsufficient_funds' => 'Återbetalning misslyckades på grund av otillräckliga medel.',
    'refund_success' => 'Återbetalning genomförd.',

    'customer_created' => 'Kund skapades.',
    'customer_updated' => 'Kund uppdaterades.',

    'tenant_sync_success' => 'Synkroniseringsförfrågan skickades.',
    'tenant_sync_failed' => 'Misslyckades med att skicka synkroniseringsförfrågan. Försök igen.',

    'tenant_pending_sync' => 'Problem uppstod vid anslutning till databasen. Försök synkronisera igen.',
    'user_details_created' => 'Användaruppgifter skapades.',
    'db_preparing' => 'Förbereder databas. Vänligen vänta...',

    'expense_cannot_delete' => 'Kan inte ta bort. Andra utgifter använder denna kategori. Uppdatera utgiften.',
    'expense_deleted' => 'Kategori togs bort.',
    'expense_updated' => 'Kategori uppdaterades.',
    'expense_error' => 'Ett fel uppstod vid bearbetning av kategori.',
    'expense_atleast_one' => 'Skapa minst en utgiftskategori först.',

    'attachment_not_exceed' => 'Bilagans storlek får inte överstiga 5MB.',
    'attachment_only_images' => 'Endast JPG-, PNG- eller PDF-filer är tillåtna.',

    'expense_added' => 'Utgift lades till.',
    'expense_model_updated' => 'Utgift uppdaterades.',
    'expense_model_deleted' => 'Utgift togs bort.',

    'payment_mode_created' => 'Betalningsmetod skapades.',
    'payment_mode_error' => 'Ett fel uppstod vid skapande av betalningsmetod.',
    'payment_mode_removed' => 'Betalningsmetod togs bort.',
    'payment_mode_cannot_delete' => 'Kan inte ta bort. Andra utgifter använder denna metod. Uppdatera utgiften.',
    'payment_mode_updated' => 'Betalningsmetod uppdaterades.',

    'expense_created_from_invoice_request' => 'Utgift skapades från väntande fakturaförfrågan.',
    'expense_failed_from_invoice_request' => 'Misslyckades med att skapa utgift från väntande fakturaförfrågan.',

    'tax_created' => 'Ny skatt lades till.',
    'tax_updated' => 'Skatt uppdaterades.',
    'tax_error' => 'Ett fel uppstod vid bearbetning av skatt.',
    'tax_removed' => 'Skatt togs bort.',
    'tax_cannot_delete' => 'Kan inte ta bort. Andra utgifter använder denna skatt. Uppdatera utgiften.',
    'pending_expense_remove' => 'Väntande utgift borttagen',

    // Swedish (sv)
    'invoice_not_found' => 'Faktura hittades inte.',
    'invoice_duplicated_success' => 'Fakturan duplicerades framgångsrikt.',
    'invoice_duplicated_failed' => 'Det gick inte att duplicera fakturan. Försök igen.',
    'invoice_emailed_success' => 'Fakturan skickades via e-post.',
    'client_email_not_found' => 'Kundens e-postadress hittades inte. Ange kundens e-postadress.',

    'invitation_declined' => 'Inbjudan avböjdes.',
    'invitation_accepted' => 'Inbjudan accepterades.',
    'invitation_removed' => 'Inbjudan togs bort.',
    'client_request_accepted' => 'Kundförfrågan accepterades.',

    'company_account_required' => 'Företagskonto krävs för att utföra denna åtgärd.',
    'subscription_canceled_at_period_end' => 'Prenumerationen kommer att avslutas vid slutet av den aktuella faktureringsperioden.',
    'pro_only' => 'Denna funktion kräver en Pro-prenumeration. Uppgradera för att få tillgång till funktionen.',
    'tax_feature_disabled' => 'Skattefunktionen är för närvarande inaktiverad. Aktivera den i inställningarna för att använda funktionen.',

    'login_failed' => 'Inloggningen misslyckades. Försök igen.',
    'company_details_not_found' => 'Företagsuppgifter hittades inte för den valda kunden.',
    'no_user_found_email' => 'Ingen användare hittades med denna e-postadress.',
    'cannot_invite_self' => 'Du kan inte bjuda in dig själv.',
    'already_partner' => 'Denna användare är redan en partner.',
    'already_client' => 'Denna användare är redan din kund.',
    'already_invited' => 'Denna användare är redan inbjuden.',

    'recurring_save' => 'Faktura inställd som återkommande',
    'recurring_cleared' => 'Återkommande faktura borttagen',
    'please_create_customer' => 'Skapa en kund för att fortsätta onboarding.',
    'please_create_payment_mode' => 'Skapa en betalningsmetod för att fortsätta onboarding.',

];
