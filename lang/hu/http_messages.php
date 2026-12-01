<?php

return [

    'email_not_found' => 'Az ügyfél e-mail címe nem található. Kérjük, adja meg az e-mail címet.',
    'marked_as_paid' => 'Fizetettként megjelölve, a számla sikeresen elküldve e-mailben.',
    'failed' => 'Sikertelen',
    'success' => 'Sikeres',
    'vat_recorded' => 'ÁFA befizetés rögzítve.',

    'template_deleted_success' => 'Sablon sikeresen törölve.',
    'template_applied_success' => 'Sablon sikeresen alkalmazva.',

    'unable_to_credit_note' => 'Ehhez a számlához nem lehet jóváíró számlát létrehozni.',
    'unsufficient_amount' => 'A jóváíró számla összege nem lehet nagyobb az eredeti számla összegénél.',
    'credit_note_credited' => 'A jóváíró számla sikeresen létrehozva és alkalmazva.',

    'refund_failed' => 'A visszatérítés sikertelen. Kérjük, próbálja újra.',
    'refund_unsufficient_funds' => 'A visszatérítés sikertelen elégtelen fedezet miatt.',
    'refund_success' => 'A visszatérítés sikeresen feldolgozva.',

    'customer_created' => 'Ügyfél sikeresen létrehozva.',
    'customer_updated' => 'Ügyfél sikeresen frissítve.',

    'tenant_sync_success' => 'Bérlő szinkronizálási kérelem sikeresen elküldve.',
    'tenant_sync_failed' => 'Nem sikerült elküldeni a bérlő szinkronizálási kérelmet. Kérjük, próbálja újra.',

    'tenant_pending_sync' => 'Hiba történt a bérlő adatbázishoz való csatlakozáskor. Kérjük, próbálja újra a szinkronizálást.',
    'user_details_created' => 'Felhasználói adatok sikeresen létrehozva.',
    'db_preparing' => 'Adatbázis előkészítése. Kérjük, várjon...',

    'expense_cannot_delete' => 'Nem törölhető. Más költségek használják ezt a kategóriát. Kérjük, frissítse a költséget.',
    'expense_deleted' => 'Kategória sikeresen törölve.',
    'expense_updated' => 'Kategória sikeresen frissítve.',
    'expense_error' => 'Hiba történt a kategória feldolgozása során.',
    'expense_atleast_one' => 'Kérjük, először hozzon létre legalább egy költségkategóriát.',

    'attachment_not_exceed' => 'A csatolmány mérete nem haladhatja meg az 5MB-ot.',
    'attachment_only_images' => 'Csak JPG, PNG vagy PDF fájlok engedélyezettek.',

    'expense_added' => 'Költség sikeresen hozzáadva.',
    'expense_model_updated' => 'Költség sikeresen frissítve.',
    'expense_model_deleted' => 'Költség sikeresen törölve.',

    'payment_mode_created' => 'Fizetési mód sikeresen létrehozva.',
    'payment_mode_error' => 'Hiba történt a fizetési mód létrehozásakor.',
    'payment_mode_removed' => 'Fizetési mód sikeresen törölve.',
    'payment_mode_cannot_delete' => 'Nem törölhető. Más költségek használják ezt a módot. Kérjük, frissítse a költséget.',
    'payment_mode_updated' => 'Fizetési mód sikeresen frissítve.',

    'expense_created_from_invoice_request' => 'Költség sikeresen létrehozva a függőben lévő számlakérelemből.',
    'expense_failed_from_invoice_request' => 'Nem sikerült költséget létrehozni a függőben lévő számlakérelemből.',

    'tax_created' => 'Új adó sikeresen hozzáadva.',
    'tax_updated' => 'Adó sikeresen frissítve.',
    'tax_error' => 'Hiba történt az adó feldolgozása során.',
    'tax_removed' => 'Adó sikeresen törölve.',
    'tax_cannot_delete' => 'Nem törölhető. Más költségek használják ezt az adót. Kérjük, frissítse a költséget.',
    'pending_expense_remove' => 'Függő költség eltávolítva',

    // Hungarian (hu)
    'invoice_not_found' => 'A számla nem található.',
    'invoice_duplicated_success' => 'A számla sikeresen másolva lett.',
    'invoice_duplicated_failed' => 'Nem sikerült másolni a számlát. Kérjük, próbálja újra.',
    'invoice_emailed_success' => 'A számla sikeresen elküldve e-mailben.',
    'client_email_not_found' => 'Az ügyfél e-mail címe nem található. Kérjük, állítsa be az ügyfél e-mail címét.',

    'invitation_declined' => 'A meghívás elutasítva.',
    'invitation_accepted' => 'A meghívás elfogadva.',
    'invitation_removed' => 'A meghívás eltávolítva.',
    'client_request_accepted' => 'Az ügyfélkérés elfogadva.',

    'company_account_required' => 'A művelet végrehajtásához vállalati fiók szükséges.',
    'subscription_canceled_at_period_end' => 'Az előfizetés a jelenlegi számlázási időszak végén kerül lemondásra.',
    'pro_only' => 'Ez a funkció Pro előfizetést igényel. Frissítsen a hozzáféréshez.',
    'tax_feature_disabled' => 'Az adó funkció jelenleg le van tiltva. Engedélyezze a beállításokban a használathoz.',

    'login_failed' => 'A bejelentkezés sikertelen. Kérjük, próbálja újra.',
    'company_details_not_found' => 'A kiválasztott ügyfélhez nem találhatók céges adatok.',
    'no_user_found_email' => 'Nem található felhasználó ezzel az e-mail címmel.',
    'cannot_invite_self' => 'Nem hívhatja meg saját magát.',
    'already_partner' => 'Ez a felhasználó már partner.',
    'already_client' => 'Ez a felhasználó már az Ön ügyfele.',
    'already_invited' => 'Ez a felhasználó már meg lett hívva.',

    'recurring_save' => 'Számla ismétlődőre állítva',
    'recurring_cleared' => 'Ismétlődő számla törölve',
    'please_create_customer' => 'Kérjük, hozzon létre egy ügyfelet az onboarding folytatásához.',
    'please_create_payment_mode' => 'Kérjük, hozzon létre egy fizetési módot az onboarding folytatásához.',
];
