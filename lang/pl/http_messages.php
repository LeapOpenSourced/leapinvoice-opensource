<?php

return [

    'email_not_found' => 'Nie znaleziono adresu e-mail klienta. Proszę ustawić adres e-mail.',
    'marked_as_paid' => 'Oznaczono jako opłacone, faktura została wysłana e-mailem.',
    'failed' => 'Niepowodzenie',
    'success' => 'Sukces',
    'vat_recorded' => 'Płatność VAT zarejestrowana.',

    'template_deleted_success' => 'Szablon został pomyślnie usunięty.',
    'template_applied_success' => 'Szablon został pomyślnie zastosowany.',

    'unable_to_credit_note' => 'Nie można utworzyć noty korygującej dla tej faktury.',
    'unsufficient_amount' => 'Kwota noty korygującej musi być mniejsza lub równa kwocie pierwotnej faktury.',
    'credit_note_credited' => 'Nota korygująca została utworzona i zastosowana.',

    'refund_failed' => 'Zwrot nie powiódł się. Proszę spróbować ponownie.',
    'refund_unsufficient_funds' => 'Zwrot nie powiódł się z powodu niewystarczających środków.',
    'refund_success' => 'Zwrot został pomyślnie przetworzony.',

    'customer_created' => 'Klient został pomyślnie utworzony.',
    'customer_updated' => 'Klient został pomyślnie zaktualizowany.',

    'tenant_sync_success' => 'Wysłano żądanie synchronizacji.',
    'tenant_sync_failed' => 'Nie udało się wysłać żądania synchronizacji. Spróbuj ponownie.',

    'tenant_pending_sync' => 'Wystąpił problem z połączeniem z bazą danych. Spróbuj ponownie zsynchronizować.',
    'user_details_created' => 'Dane użytkownika zostały utworzone.',
    'db_preparing' => 'Przygotowywanie bazy danych. Proszę czekać...',

    'expense_cannot_delete' => 'Nie można usunąć. Inne wydatki używają tej kategorii. Zaktualizuj wydatek.',
    'expense_deleted' => 'Kategoria została usunięta.',
    'expense_updated' => 'Kategoria została zaktualizowana.',
    'expense_error' => 'Wystąpił błąd podczas przetwarzania kategorii.',
    'expense_atleast_one' => 'Najpierw utwórz przynajmniej jedną kategorię wydatków.',

    'attachment_not_exceed' => 'Rozmiar załącznika nie może przekraczać 5MB.',
    'attachment_only_images' => 'Dozwolone są tylko pliki JPG, PNG lub PDF.',

    'expense_added' => 'Wydatek został dodany.',
    'expense_model_updated' => 'Wydatek został zaktualizowany.',
    'expense_model_deleted' => 'Wydatek został usunięty.',

    'payment_mode_created' => 'Tryb płatności został utworzony.',
    'payment_mode_error' => 'Wystąpił błąd podczas tworzenia trybu płatności.',
    'payment_mode_removed' => 'Tryb płatności został usunięty.',
    'payment_mode_cannot_delete' => 'Nie można usunąć. Inne wydatki używają tego trybu płatności. Zaktualizuj wydatek.',
    'payment_mode_updated' => 'Tryb płatności został zaktualizowany.',

    'expense_created_from_invoice_request' => 'Wydatek został utworzony z oczekującego żądania faktury.',
    'expense_failed_from_invoice_request' => 'Nie udało się utworzyć wydatku z oczekującego żądania faktury.',

    'tax_created' => 'Nowy podatek został dodany.',
    'tax_updated' => 'Podatek został zaktualizowany.',
    'tax_error' => 'Wystąpił błąd podczas przetwarzania podatku.',
    'tax_removed' => 'Podatek został usunięty.',
    'tax_cannot_delete' => 'Nie można usunąć. Inne wydatki używają tego podatku. Zaktualizuj wydatek.',
    'pending_expense_remove' => 'Oczekujący wydatek usunięty',

    // Polish (pl)
    'invoice_not_found' => 'Nie znaleziono faktury.',
    'invoice_duplicated_success' => 'Faktura została pomyślnie zduplikowana.',
    'invoice_duplicated_failed' => 'Nie udało się zduplikować faktury. Spróbuj ponownie.',
    'invoice_emailed_success' => 'Faktura została pomyślnie wysłana e-mailem.',
    'client_email_not_found' => 'Nie znaleziono adresu e-mail klienta. Ustaw adres e-mail dla klienta.',

    'invitation_declined' => 'Zaproszenie zostało odrzucone.',
    'invitation_accepted' => 'Zaproszenie zostało zaakceptowane.',
    'invitation_removed' => 'Zaproszenie zostało usunięte.',
    'client_request_accepted' => 'Prośba klienta została zaakceptowana.',

    'company_account_required' => 'Do wykonania tej akcji wymagane jest konto firmowe.',
    'subscription_canceled_at_period_end' => 'Subskrypcja zostanie anulowana po zakończeniu bieżącego okresu rozliczeniowego.',
    'pro_only' => 'Ta funkcja wymaga subskrypcji Pro. Uaktualnij plan, aby uzyskać dostęp do tej funkcji.',
    'tax_feature_disabled' => 'Funkcja podatków jest obecnie wyłączona. Włącz ją w ustawieniach, aby z niej korzystać.',

    'login_failed' => 'Logowanie nie powiodło się. Spróbuj ponownie.',
    'company_details_not_found' => 'Nie znaleziono danych firmy dla wybranego klienta.',
    'no_user_found_email' => 'Nie znaleziono użytkownika z tym adresem e-mail.',
    'cannot_invite_self' => 'Nie możesz zaprosić samego siebie.',
    'already_partner' => 'Ten użytkownik jest już partnerem.',
    'already_client' => 'Ten użytkownik jest już Twoim klientem.',
    'already_invited' => 'Ten użytkownik został już zaproszony.',

    'recurring_save' => 'Faktura ustawiona jako cykliczna',
    'recurring_cleared' => 'Usunięto fakturę cykliczną',
    'please_create_customer' => 'Utwórz klienta, aby kontynuować onboarding.',
    'please_create_payment_mode' => 'Utwórz metodę płatności, aby kontynuować onboarding.',

];
