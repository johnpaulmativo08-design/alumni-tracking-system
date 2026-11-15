<?php

namespace App\Commands;

use App\Libraries\Mailer;
use App\Libraries\SurveyTargets;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * php spark reminders:send [--dry-run] [--limit 150]
 *
 * Run daily from cron (shared hosting: "php /path/to/spark reminders:send").
 *  - Survey reminders: verified alumni who haven't answered an open survey closing within 21 days,
 *    at most once every 7 days per survey.
 *  - Event reminders: alumni who RSVP'd Going/Maybe to an event starting within 48 hours, once.
 * The limit keeps each run under typical shared-hosting hourly mail caps.
 */
class SendReminders extends BaseCommand
{
    protected $group       = 'Alumni';
    protected $name        = 'reminders:send';
    protected $description = 'Email survey and event reminders (safe to run daily).';
    protected $usage       = 'reminders:send [--dry-run] [--limit 150]';
    protected $options     = ['--dry-run' => 'Show who would be emailed without sending', '--limit' => 'Maximum emails this run (default 150)'];

    public function run(array $params): void
    {
        $dry   = CLI::getOption('dry-run') !== null || in_array('--dry-run', $params, true);
        $limit = (int) (CLI::getOption('limit') ?: 150);
        $db    = db_connect();
        $now   = date('Y-m-d H:i:s');
        $sent  = 0;

        // Surveys
        $surveys = $db->table('surveys')->where('status', 'open')->where('closes_at >=', $now)
            ->where('closes_at <=', date('Y-m-d H:i:s', strtotime('+21 days')))
            ->groupStart()->where('opens_at', null)->orWhere('opens_at <=', $now)->groupEnd()->get()->getResult();
        foreach ($surveys as $s) {
            $b = $db->table('alumni_profiles s_ap')
                ->select('s_ap.id, s_ap.user_id, s_ap.first_name, ai.secret AS email')
                ->join('auth_identities ai', "ai.user_id = s_ap.user_id AND ai.type = 'email_password'")
                ->join('survey_responses r', 'r.alumni_id = s_ap.id AND r.survey_id = ' . (int) $s->id, 'left')
                ->join('notifications_log n', "n.user_id = s_ap.user_id AND n.type = 'survey_reminder' AND n.related_id = " . (int) $s->id . " AND n.sent_at > '" . date('Y-m-d H:i:s', strtotime('-7 days')) . "'", 'left')
                ->where('s_ap.verification_status', 'verified')->where('s_ap.deleted_at', null)->where('r.id', null)->where('n.id', null);
            if ($s->target_batch_from) {
                $b->where('s_ap.batch_year >=', $s->target_batch_from);
            }
            if ($s->target_batch_to) {
                $b->where('s_ap.batch_year <=', $s->target_batch_to);
            }
            if ($s->target_program_id) {
                $b->where('s_ap.program_id', $s->target_program_id);
            }
            foreach ($b->limit(max(0, $limit - $sent))->get()->getResult() as $a) {
                $this->send($dry, $a->email, "Reminder: {$s->title} closes " . date('M j', strtotime($s->closes_at)), 'reminder_survey',
                    ['name' => $a->first_name, 's' => $s, 'url' => site_url('alumni/surveys/' . $s->id)], (int) $a->user_id, 'survey_reminder', (int) $s->id);
                $sent++;
            }
        }

        // Events
        $events = $db->table('events')->where('status', 'published')->where('starts_at >', $now)->where('starts_at <=', date('Y-m-d H:i:s', strtotime('+48 hours')))->get()->getResult();
        foreach ($events as $e) {
            if ($sent >= $limit) {
                break;
            }
            $rows = $db->table('event_rsvps r')->select('ap.user_id, ap.first_name, r.status, ai.secret AS email')
                ->join('alumni_profiles ap', 'ap.id = r.alumni_id')
                ->join('auth_identities ai', "ai.user_id = ap.user_id AND ai.type = 'email_password'")
                ->join('notifications_log n', "n.user_id = ap.user_id AND n.type = 'event_reminder' AND n.related_id = " . (int) $e->id, 'left')
                ->where('r.event_id', $e->id)->whereIn('r.status', ['going', 'maybe'])->where('n.id', null)
                ->limit(max(0, $limit - $sent))->get()->getResult();
            foreach ($rows as $a) {
                $this->send($dry, $a->email, "See you soon: {$e->title}", 'reminder_event',
                    ['name' => $a->first_name, 'e' => $e, 'status' => $a->status, 'url' => site_url('alumni/events/' . $e->id)], (int) $a->user_id, 'event_reminder', (int) $e->id);
                $sent++;
            }
        }

        CLI::write(($dry ? '[dry run] would send ' : 'Sent ') . $sent . ' reminder(s).', 'green');
    }

    private function send(bool $dry, string $to, string $subject, string $view, array $data, int $userId, string $type, int $related): void
    {
        if ($dry) {
            CLI::write("  {$type} → {$to}");

            return;
        }
        Mailer::send($to, $subject, $view, $data, $userId, $type, $related);
    }
}
