<?php
/**
 * HirePilot AI — Context-Aware AI Help Assistant Controller ("HirePilot Guide")
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

namespace HirePilot\Controllers;

use HirePilot\Core\Auth;
use HirePilot\Core\Csrf;
use HirePilot\Models\User;

class AssistantController
{
    public function __construct()
    {
        Auth::require();
    }

    private function linkCatalog(): array
    {
        return [
            'dashboard' => ['label' => 'Workspace Overview',  'url' => BASE_URL . '/dashboard',               'icon' => 'bi-grid-1x2'],
            'jobs'      => ['label' => 'Explore Jobs',        'url' => BASE_URL . '/jobs',                    'icon' => 'bi-briefcase'],
            'draft'     => ['label' => 'Draft AI Cover Letter','url' => BASE_URL . '/emails/create',          'icon' => 'bi-pencil-square'],
            'emails'    => ['label' => 'Application Drafts',  'url' => BASE_URL . '/emails',                  'icon' => 'bi-envelope-paper'],
            'apps'      => ['label' => 'Application Pipeline','url' => BASE_URL . '/applications',            'icon' => 'bi-kanban'],
            'resume'    => ['label' => 'Upload Resume',       'url' => BASE_URL . '/resume#upload',           'icon' => 'bi-file-earmark-arrow-up'],
            'onboarding'=> ['label' => 'AI Profile Inquiry',  'url' => BASE_URL . '/onboarding',              'icon' => 'bi-chat-square-text'],
            'profile'   => ['label' => 'Profile & Skills',    'url' => BASE_URL . '/profile',                 'icon' => 'bi-person'],
            'security'  => ['label' => 'Security & Password', 'url' => BASE_URL . '/profile/change-password', 'icon' => 'bi-shield-lock'],
            'about'     => ['label' => 'About & Author',      'url' => BASE_URL . '/about',                   'icon' => 'bi-info-circle'],
        ];
    }

    // ── POST /assistant/chat ──────────────────────────────────────────────────
    public function chat(array $params = []): void
    {
        header('Content-Type: application/json');

        if (!Csrf::validate()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'error' => 'Session expired. Please refresh the page.']);
            return;
        }

        $input   = json_decode((string) file_get_contents('php://input'), true) ?: $_POST;
        $message = trim((string) ($input['message'] ?? ''));
        $history = is_array($input['history'] ?? null) ? $input['history'] : [];
        $pageCtx = trim((string) ($input['current_path'] ?? ''));

        if ($message === '') {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Please enter a question.']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findById(Auth::id()) ?? [];

        $apiKey = (string) config('ai.api_key', '');
        $apiUrl = (string) config('ai.api_url', 'https://api.groq.com/openai/v1/chat/completions');
        $model  = (string) config('ai.model', 'llama-3.3-70b-versatile');

        if ($apiKey !== '') {
            $aiResp = $this->askGroq($apiKey, $apiUrl, $model, $user, $pageCtx, $history, $message);
            if ($aiResp !== null) {
                echo json_encode([
                    'ok'    => true,
                    'reply' => $aiResp['reply'],
                    'links' => $aiResp['links'],
                ]);
                return;
            }
        }

        $fallback = $this->localGuideFallback($message, $pageCtx);
        echo json_encode([
            'ok'    => true,
            'reply' => $fallback['reply'],
            'links' => $fallback['links'],
        ]);
    }

    private function askGroq(
        string $apiKey,
        string $apiUrl,
        string $model,
        array $user,
        string $pageCtx,
        array $history,
        string $message
    ): ?array {
        $userName   = $user['name'] ?? 'there';
        $targetRole = $user['target_role'] ?: 'not configured yet';

        $systemPrompt = <<<PROMPT
You are HirePilot Guide, the contextual in-app assistant for HirePilot AI.
User: {$userName} | Target role: {$targetRole} | Current page: {$pageCtx}.

How HirePilot AI works:
- /dashboard: Overview KPIs, top skill-matched opportunities, Profile Readiness progress bar, and shortcuts.
- /jobs: Job Discovery with search, filter pills, live ATS & LinkedIn sync buttons, match score pills (70% skill overlap + 20% work mode match + 10% active status), and slide-over details.
- /emails and /emails/create: Application Drafts two-pane studio. Pick a job and resume, generate cover letters or emails, edit, and click Approve before sending.
- /applications: 7-stage Application Pipeline (Saved, Applied, Under Review, Interviewing, Offer, Rejected, Withdrawn) with inline AJAX status updates and company notes.
- /resume: Resumes & Skills manager. Upload PDF/DOCX resumes (max 5MB) and set a primary resume for matching and AI drafting.
- /onboarding: Multi-turn AI Profile Inquiry to fill target role, skills, and work preferences.
- /profile: Manual profile, headline, skills tag editor, and career goals.
- /profile/change-password: Settings & Security to update account password.

Return ONLY valid JSON with no markdown fences:
{
  "reply": "Clear, concise answer in 2-4 plain sentences or short numbered steps.",
  "link_keys": ["1 to 2 relevant keys from: dashboard, jobs, draft, emails, apps, resume, onboarding, profile, security, about"]
}
PROMPT;

        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach (array_slice($history, -6) as $turn) {
            if (!empty($turn['content'])) {
                $messages[] = [
                    'role'    => ($turn['role'] ?? 'user') === 'assistant' ? 'assistant' : 'user',
                    'content' => (string) $turn['content'],
                ];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode([
                'model'       => $model,
                'messages'    => $messages,
                'max_tokens'  => 420,
                'temperature' => 0.3,
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey,
            ],
            CURLOPT_TIMEOUT        => 18,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $raw  = curl_exec($ch);
        $err  = curl_error($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err !== '' || $code < 200 || $code >= 300 || !$raw) {
            return null;
        }

        $decoded = json_decode($raw, true);
        $content = trim((string) ($decoded['choices'][0]['message']['content'] ?? ''));
        if ($content === '') {
            return null;
        }

        // Strip accidental markdown fences
        $cleanJson = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $content);
        $parsed    = json_decode(trim((string) $cleanJson), true);

        $catalog = $this->linkCatalog();
        if (is_array($parsed) && !empty($parsed['reply'])) {
            $links = [];
            foreach ((array) ($parsed['link_keys'] ?? []) as $k) {
                if (isset($catalog[$k])) {
                    $links[] = $catalog[$k];
                }
            }
            if (empty($links)) {
                $links = $this->inferLinks($message, $catalog);
            }
            return [
                'reply' => trim((string) $parsed['reply']),
                'links' => array_slice($links, 0, 2),
            ];
        }

        return [
            'reply' => $content,
            'links' => $this->inferLinks($message, $catalog),
        ];
    }

    private function inferLinks(string $message, array $catalog): array
    {
        $q = strtolower($message);
        if (str_contains($q, 'cover letter') || str_contains($q, 'draft') || str_contains($q, 'email')) {
            return [$catalog['draft'], $catalog['emails']];
        }
        if (str_contains($q, 'resume') || str_contains($q, 'cv') || str_contains($q, 'upload')) {
            return [$catalog['resume'], $catalog['profile']];
        }
        if (str_contains($q, 'match') || str_contains($q, 'score') || str_contains($q, 'job') || str_contains($q, 'linkedin')) {
            return [$catalog['jobs'], $catalog['profile']];
        }
        if (str_contains($q, 'track') || str_contains($q, 'application') || str_contains($q, 'status') || str_contains($q, 'pipeline')) {
            return [$catalog['apps'], $catalog['jobs']];
        }
        if (str_contains($q, 'password') || str_contains($q, 'security')) {
            return [$catalog['security'], $catalog['profile']];
        }
        if (str_contains($q, 'inquiry') || str_contains($q, 'onboard') || str_contains($q, 'profile')) {
            return [$catalog['onboarding'], $catalog['profile']];
        }
        return [$catalog['jobs'], $catalog['dashboard']];
    }

    private function localGuideFallback(string $message, string $pageCtx): array
    {
        $q       = strtolower($message);
        $catalog = $this->linkCatalog();

        if (str_contains($q, 'cover letter') || str_contains($q, 'draft') || str_contains($q, 'email')) {
            return [
                'reply' => "Open Application Drafts to launch the two-pane writing studio:\n1. Pick your target job and primary resume on the left.\n2. Click Generate Draft to create tailored copy.\n3. Edit if needed and click Approve Draft before sending.",
                'links' => [$catalog['draft'], $catalog['emails']],
            ];
        }
        if (str_contains($q, 'resume') || str_contains($q, 'cv') || str_contains($q, 'upload')) {
            return [
                'reply' => "Go to Resumes & Skills and click Upload New Resume (PDF or DOCX up to 5MB). Set one resume as Primary so HirePilot uses it automatically for AI cover letters and LinkedIn/ATS job matching.",
                'links' => [$catalog['resume'], $catalog['profile']],
            ];
        }
        if (str_contains($q, 'match') || str_contains($q, 'score')) {
            return [
                'reply' => "Your match score (0–100%) is computed from three signals:\n• 70% overlap between your profile skills and the job's required skills\n• 20% alignment with your remote/hybrid/on-site preference\n• 10% active listing status.\nAdd more skills in Profile & Preferences to sharpen your scores.",
                'links' => [$catalog['jobs'], $catalog['profile']],
            ];
        }
        if (str_contains($q, 'track') || str_contains($q, 'application') || str_contains($q, 'status') || str_contains($q, 'pipeline')) {
            return [
                'reply' => "In Applications, every tracked opportunity appears in a filterable pipeline table. Click any status pill to update stages inline (Saved, Applied, Under Review, Interviewing, Offer, Rejected) or open Details to log company feedback.",
                'links' => [$catalog['apps'], $catalog['jobs']],
            ];
        }
        if (str_contains($q, 'password') || str_contains($q, 'security')) {
            return [
                'reply' => "Password updates and account security settings live under Settings & Security in the left sidebar.",
                'links' => [$catalog['security']],
            ];
        }
        if (str_contains($q, 'live') || str_contains($q, 'linkedin') || str_contains($q, 'sync')) {
            return [
                'reply' => "Inside Job Discovery, click Sync Live Jobs to pull fresh ATS roles from Fantastic.jobs, or click Match My Resume (LinkedIn) to search openings tailored to your uploaded CV and skills.",
                'links' => [$catalog['jobs'], $catalog['resume']],
            ];
        }

        return [
            'reply' => "You are currently viewing {$pageCtx}. Here is the quickest path through HirePilot AI:\n1. Add skills in AI Profile Inquiry or Profile & Preferences.\n2. Upload your CV under Resumes & Skills.\n3. Browse Job Discovery, generate a Draft AI Cover Letter, and track progress in Applications.",
            'links' => [$catalog['jobs'], $catalog['draft']],
        ];
    }
}
