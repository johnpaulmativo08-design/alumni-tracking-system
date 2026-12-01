<?php

/**
 * One-line "what is this page and what do I do here" guides, shown under page titles.
 * Keyed by path prefix; the longest matching prefix wins.
 */
if (! function_exists('page_guide')) {
    function page_guide(?string $path = null): ?array
    {
        $path ??= '/' . trim(uri_string(), '/');
        $guides = [
            // Staff
            '/admin/alumni?pending'     => ['user-check', 'Check each sign-up against the Registrar\'s record, then approve or reject. Tick several matched accounts to approve them at once.'],
            '/admin/alumni'             => ['users', 'Search every alumni account. Open a name to see their registrar match, career history and consent.'],
            '/admin/graduates/import'   => ['file-spreadsheet', 'Upload the Registrar\'s Excel file. You\'ll see a preview of new, changed and invalid rows before anything is saved.'],
            '/admin/graduates'          => ['school', 'The official list of graduates. Sign-ups are matched against it. Invite graduates who have an email but no account yet.'],
            '/admin/surveys'            => ['clipboard-list', 'A tracer survey is a questionnaire sent to graduates to trace what they did after graduation — whether they are employed, how long it took to land a first job, whether the job matches their course, and any board exams or further studies. CHED requires a Graduate Tracer Study, and the answers feed the employability report. Build one here (start from the CHED template), choose which batches answer it, and watch responses come in.'],
            '/admin/events'             => ['calendar-event', 'Create events, set a seat limit, and see who is coming. Export the attendee list for registration day.'],
            '/admin/announcements'      => ['speakerphone', 'Post news to every alumnus\' home page. Pin important items or schedule them for later.'],
            '/admin/jobs'               => ['briefcase', 'Alumni job posts wait here for review. Approve real openings; reject anything that asks applicants for fees.'],
            '/admin/reports/ched'       => ['certificate', 'CHED graduate employability from the tracer study. Pick a study and batch range, then export to Excel or PDF.'],
            '/admin/reports/employment' => ['chart-bar', 'Employment rate per program or batch from alumni career records. Use the filters, then export for meetings.'],
            '/admin/reports'            => ['chart-bar', 'Two official reports: employment rate per program, and CHED graduate employability.'],
            '/admin/staff'              => ['id-badge-2', 'Add staff and choose their role. They get an email to set their own password. Deans need a college.'],
            '/admin/programs'           => ['building-community', 'Colleges and degree programs used across sign-ups, the graduate list and reports.'],
            '/admin/privacy-requests'   => ['shield-lock', 'Alumni requests to correct or delete their data. Respond within 15 working days.'],
            '/admin/audit'              => ['history', 'Every staff action, who did it and when.'],
            '/admin/stories'            => ['award', 'Publish alumni success stories for the website and portal. Feature one to show it on the home page.'],
            '/admin/community'          => ['messages', 'Posts from the alumni community. Reported posts appear first; hide anything that breaks the community guidelines.'],
            '/admin/documents'          => ['file-certificate', 'Requests for alumni certificates and records. Move each request along — the alumnus is notified at every step.'],
            '/admin/inbox'              => ['inbox', 'Messages sent from the public Contact page. Reply by email, then mark them as replied.'],
            '/admin/notifications'      => ['bell-ringing', 'Send a notification to the alumni portal bell — to everyone, one batch or one program.'],
            '/alumni/community'         => ['messages', 'Share news, achievements and opportunities with fellow Northbridgers. Be kind — posts can be reported to the Alumni Office.'],
            '/alumni/notifications'     => ['bell', 'Updates about your account, requests, events and surveys.'],
            '/alumni/documents'         => ['file-certificate', 'Request an alumni certificate or a copy of your records. Track each request here until it is released.'],
            // Alumni
            '/alumni/profile'           => ['user-circle', 'Keep your mobile number and address current, and choose what classmates can see in the directory.'],
            '/alumni/career'            => ['briefcase-2', 'Your work and study history. Keep your current status up to date — it feeds the graduate tracer study.'],
            '/alumni/surveys'           => ['clipboard-check', 'Surveys for your batch. Each takes about five minutes, and you answer each one once.'],
            '/alumni/events'            => ['calendar-event', 'Upcoming reunions and talks. Open an event and tap Going so we can save you a seat.'],
            '/alumni/jobs'              => ['building-store', 'Openings shared by fellow alumni. Hiring? Post a job — the Alumni Office reviews it first.'],
            '/alumni/directory'         => ['address-book', 'Find classmates and other verified alumni who chose to be listed.'],
            '/alumni/privacy'           => ['shield-lock', 'Download everything we hold about you, or ask us to correct or delete it.'],
        ];
        if (str_starts_with($path, '/admin/alumni') && service('request')->getGet('status') === 'pending') {
            $path = '/admin/alumni?pending';
        }
        $best = null;
        foreach ($guides as $prefix => $g) {
            if (str_starts_with($path, $prefix) && ($best === null || strlen($prefix) > strlen($best))) {
                $best = $prefix;
            }
        }

        return $best ? $guides[$best] : null;
    }
}

if (! function_exists('page_guide_bar')) {
    function page_guide_bar(): string
    {
        $g = page_guide();
        if (! $g) {
            return '';
        }

        return '<div class="mb-6 flex items-start gap-3 rounded-xl border-[1.5px] border-sand bg-white px-4 py-3 text-sm text-stone-600 shadow-[var(--shadow-card)]">'
            . '<span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-gold-50 text-gold-600">' . icon($g[0], 'text-lg') . '</span>'
            . '<p class="pt-1.5">' . esc($g[1]) . '</p></div>';
    }
}
