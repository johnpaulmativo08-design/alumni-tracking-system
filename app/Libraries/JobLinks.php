<?php

namespace App\Libraries;

/**
 * Demo job posts link to a real JobStreet Philippines search for the same role and area, so
 * "Apply online" opens live openings instead of a made-up address. Searches don't expire the
 * way single ads do. Format checked 2026-12: https://ph.jobstreet.com/<keywords>-jobs/in-<Location>
 */
class JobLinks
{
    private const AREAS = [
        'Clark Freeport Zone' => 'Pampanga', 'Angeles City' => 'Pampanga', 'Mabalacat City' => 'Pampanga',
        'City of San Fernando' => 'Pampanga', 'Makati City' => 'Makati-City', 'New Clark City, Tarlac' => 'Tarlac',
    ];

    public static function jobstreet(string $title, ?string $location): string
    {
        $words = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(preg_replace('/\(.*?\)/', '', $title))), '-');
        $area  = self::AREAS[(string) $location] ?? null;

        return 'https://ph.jobstreet.com/' . $words . '-jobs' . ($area ? '/in-' . $area : '');
    }
}
