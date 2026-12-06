<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumni;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Staff;

/**
 * PublicController
 * Serves all public-facing pages without requiring authentication.
 */
class PublicController extends Controller
{
    public function home(): void
    {
        $alumniModel = new Alumni();
        $eventModel = new Event();
        $donationModel = new Donation();
        $staffModel = new Staff();

        $upcomingEvents = $eventModel->getUpcomingPublished(3);
        $featuredAlumni = $alumniModel->paginatePublicDirectory([], 1, 4)['items'];
        $eventSummary = $eventModel->getSummaryCounts();
        $donationSummary = $donationModel->getGlobalSummary();

        $this->view('public/home', [
            'pageTitle'      => 'Welcome',
            'upcomingEvents' => $upcomingEvents,
            'featuredAlumni' => $featuredAlumni,
            'publicStats'    => [
                'total_alumni'    => $alumniModel->countAll(),
                'upcoming_events' => $eventSummary['upcoming_events'],
                'total_events'    => $eventSummary['total_events'],
                'active_staff'    => $staffModel->getSummaryCounts()['active_staff'],
                'total_donated'   => $donationSummary['total_amount'],
            ],
        ], 'public');
    }

    public function about(): void
    {
        $alumniModel = new Alumni();
        $eventModel = new Event();
        $donationModel = new Donation();

        $this->view('public/about', [
            'pageTitle' => 'About the System',
            'stats'     => [
                'alumni'    => $alumniModel->countAll(),
                'events'    => $eventModel->getSummaryCounts()['total_events'],
                'donations' => $donationModel->getGlobalSummary()['total_donations'],
            ],
        ], 'public');
    }

    public function alumni(): void
    {
        $alumniModel = new Alumni();
        $filters = [
            'q'               => trim((string) ($_GET['q'] ?? '')),
            'graduation_year' => trim((string) ($_GET['graduation_year'] ?? '')),
            'course'          => trim((string) ($_GET['course'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $directory = $alumniModel->paginatePublicDirectory($filters, $page, 9);

        $this->view('public/alumni', [
            'pageTitle'       => 'Public Alumni Directory',
            'alumniList'      => $directory['items'],
            'meta'            => $directory['meta'],
            'filters'         => $filters,
            'graduationYears' => $alumniModel->getDistinctGraduationYears(),
            'courses'         => $alumniModel->getDistinctCourses(),
        ], 'public');
    }

    public function events(): void
    {
        $eventModel = new Event();
        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'timeframe' => trim((string) ($_GET['timeframe'] ?? 'upcoming')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];
        if ($filters['timeframe'] === 'all') {
            $filters['timeframe'] = '';
        }
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $eventModel->paginate($filters, $page, 6, true);

        $this->view('public/events', [
            'pageTitle' => 'School & Alumni Events',
            'events'    => $result['items'],
            'meta'      => $result['meta'],
            'filters'   => $filters,
        ], 'public');
    }

    public function eventDetail(string $id): void
    {
        $eventModel = new Event();
        $event = $eventModel->findDetailed((int) $id);

        if ($event === null || !in_array($event['status'], ['published', 'completed'], true)) {
            http_response_code(404);
            $this->view('public/error_404', ['pageTitle' => 'Event Not Found'], 'public');
            return;
        }

        $this->view('public/event_detail', [
            'pageTitle' => $event['title'],
            'event'     => $event,
        ], 'public');
    }

    public function contact(): void
    {
        $this->view('public/contact', [
            'pageTitle' => 'Contact Information',
        ], 'public');
    }
}
