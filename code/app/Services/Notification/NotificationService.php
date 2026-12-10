<?php

namespace App\Services\Notification;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class NotificationService
{
    /** Distribute a typed in-app notification independently of email delivery. */
    public function forPermission(string $permission, string $type, string $title, string $message, string $url, array $translationData = []): ?Notification
    {
        $users = User::where('enabled', true)->get()->filter(
            fn (User $user) => app(\App\Services\Personnel\PersonnelPermissionsService::class)->can($user, $permission)
        );

        if ($users->isEmpty()) {
            return null;
        }

        return DB::transaction(function () use ($users, $type, $title, $message, $url, $translationData) {
            $notification = Notification::create(compact('type', 'title', 'message', 'url') + ['translation_data' => $translationData ?: null]);
            $notification->users()->attach($users->modelKeys());

            return $notification;
        });
    }

    /** Store canonical text for compatibility; translate for each viewer at render time. */
    public function forPermissionTranslated(string $permission, string $type, string $title, string $message, array $parameters, string $url): ?Notification
    {
        return $this->forPermission(
            $permission,
            $type,
            __($title, $parameters, 'it'),
            __($message, $parameters, 'it'),
            $url,
            ['title' => $title, 'message' => $message, 'parameters' => $parameters]
        );
    }

    /**
     * Crea e distribuisce una notifica.
     *
     * @param string $title
     * @param string $message
     * @param string $url
     * @param array|string $roles
     *      - Array di nomi di ruoli (es. ['admin', 'manager'])
     *      - 'all' per inviare a tutti i ruoli
     * @return Notification
     * @throws \Exception
     */
    public function createAndDispatch(string $title, string $message, string $url, $roles = ['all'])
    {
        DB::beginTransaction();

        try {
            // Crea la notifica
            $notification = Notification::create([
                'title' => $title,
                'message' => $message,
                'url' => $url,
            ]);

            // Determina i ruoli destinatari
            if (is_string($roles) && strtolower($roles) === 'all') {
                // Recupera tutti i ruoli
                $roles = Role::all()->pluck('name')->toArray();
            } elseif (is_array($roles)) {
                // Verifica che i ruoli esistano
                $roles = Role::whereIn('name', $roles)->pluck('name')->toArray();
            } else {
                throw new \Exception('Parametro dei ruoli non valido.');
            }

            if (empty($roles)) {
                throw new \Exception('Nessun ruolo valido trovato per la notifica.');
            }

            // Assegna la notifica ai ruoli
            $roleModels = Role::whereIn('name', $roles)->get();
            $notification->roles()->attach($roleModels);

            // Recupera gli utenti appartenenti ai ruoli destinatari
            $users = User::role($roles)->get();

            // Assegna la notifica agli utenti
            foreach ($users as $user) {
                $user->notifications()->attach($notification->id);
            }

            DB::commit();

            return $notification;
        } catch (\Exception $e) {
            DB::rollBack();
            // Gestisci l'errore come preferisci
            throw $e;
        }
    }
}
