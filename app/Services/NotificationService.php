<?php

namespace App\Services;

use App\Mail\NotificationMail;
use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Fatin ÚNIKU atu haruka notifikasaun (DB + email opsionál). Hotu-hotu
 * Controller (Leave, Disciplinary, módulu futuru) presiza uza método
 * `send()` ida-ne'e, LA'ÓS `Notification::create()` diretu — atu:
 *   1. Konsisténsia (hotu-hotu notifikasaun automátikamente iha kapasidade
 *      email, sein presiza hakerek lójika email kada Controller).
 *   2. Fásil aumenta canal foun futuru (SMS, push, WhatsApp) — mesak
 *      muda iha fatin ida-ne'e, la toka Controller sira seluk.
 */
class NotificationService
{
    /**
     * Haruka notifikasaun ba funsionáriu ida (DB sempre; email se
     * `notifications.email_enabled` = true no funsionáriu iha email).
     */
    public function send(
        int $recipientEmployeeId,
        string $type,
        string $title,
        string $message,
        ?string $relatedTable = null,
        ?int $relatedId = null,
    ): Notification {
        $notification = Notification::create([
            'recipient_id'  => $recipientEmployeeId,
            'type'          => $type,
            'title'         => $title,
            'message'       => $message,
            'related_table' => $relatedTable,
            'related_id'    => $relatedId,
        ]);

        if (config('notifications.email_enabled')) {
            $this->maybeSendEmail($notification);
        }

        return $notification;
    }

    /** Haruka ba VÁRIU funsionáriu dala ida (ez: hotu-hotu DRH) */
    public function sendToMany(array $recipientEmployeeIds, string $type, string $title, string $message, ?string $relatedTable = null, ?int $relatedId = null): void
    {
        foreach ($recipientEmployeeIds as $id) {
            $this->send($id, $type, $title, $message, $relatedTable, $relatedId);
        }
    }

    protected function maybeSendEmail(Notification $notification): void
    {
        $employee = Employee::find($notification->recipient_id);

        if (! $employee || ! $employee->email) {
            return;
        }

        try {
            Mail::to($employee->email)->send(new NotificationMail($notification, $employee));
        } catch (\Throwable $e) {
            // Nunka lansa erru ba user tanba email falha — DB notification
            // ona rai ho susesu, ida-ne'e mesak "bónus". Rai log ba debug.
            Log::warning('NotificationService: falha haruka email — ' . $e->getMessage(), [
                'notification_id' => $notification->id,
                'recipient_email' => $employee->email,
            ]);
        }
    }
}
