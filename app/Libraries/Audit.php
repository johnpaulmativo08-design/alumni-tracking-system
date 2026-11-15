<?php

namespace App\Libraries;

/**
 * Appends a row to audit_logs for staff actions (who did what to which record).
 */
class Audit
{
    public static function log(string $action, ?string $entity = null, ?int $entityId = null, array $details = []): void
    {
        db_connect()->table('audit_logs')->insert([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'entity'     => $entity,
            'entity_id'  => $entityId,
            'details'    => $details ? json_encode($details, JSON_UNESCAPED_UNICODE) : null,
            'ip_address' => service('request')->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
