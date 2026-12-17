<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Event;
use App\Models\Notification;
use Validator;

/**
 * EventController
 * Module 4: Event Management (Portal viewing for Alumni/Staff + CRUD for Admin & Authorized Staff).
 */
class EventController extends Controller
{
    private function manageRoutePrefix(): string
    {
        return is_admin() ? '/admin/events' : '/portal/manage/events';
    }

    /**
     * Registered User Portal
     */
    public function portalIndex(): void
    {
        $eventModel = new Event();
        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'timeframe' => trim((string) ($_GET['timeframe'] ?? 'all')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];
        if ($filters['timeframe'] === 'all') {
            $filters['timeframe'] = '';
        }
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $eventModel->paginate($filters, $page, 8, true);

        $this->view('events/portal_index', [
            'pageTitle'   => 'School Events',
            'breadcrumbs' => [['label' => 'School Events']],
            'events'      => $result['items'],
            'meta'        => $result['meta'],
            'filters'     => [
                'q'         => $filters['q'],
                'timeframe' => trim((string) ($_GET['timeframe'] ?? 'all')),
                'date_from' => $filters['date_from'],
                'date_to'   => $filters['date_to'],
            ],
        ], 'portal');
    }

    public function portalShow(string $id): void
    {
        $eventModel = new Event();
        $event = $eventModel->findDetailed((int) $id);

        if ($event === null || !in_array($event['status'], ['published', 'completed'], true)) {
            set_flash('error', 'Event not found or not currently published.');
            $this->redirect('/portal/events');
        }

        $this->view('events/portal_show', [
            'pageTitle'   => $event['title'],
            'breadcrumbs' => [
                ['label' => 'School Events', 'url' => '/portal/events'],
                ['label' => $event['title']],
            ],
            'event'       => $event,
        ], 'portal');
    }

    /**
     * Management Index (Admin & Authorized Staff).
     */
    public function manageIndex(): void
    {
        $eventModel = new Event();
        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'status'    => trim((string) ($_GET['status'] ?? '')),
            'timeframe' => trim((string) ($_GET['timeframe'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $eventModel->paginate($filters, $page, 10, false);

        $this->view('events/manage_index', [
            'pageTitle'   => 'Event Management',
            'breadcrumbs' => [['label' => 'Event Management']],
            'events'      => $result['items'],
            'meta'        => $result['meta'],
            'filters'     => $filters,
            'summary'     => $eventModel->getSummaryCounts(),
            'routePrefix' => $this->manageRoutePrefix(),
            'errors'      => validation_errors(),
        ], $this->resolveManagementLayout());
        clear_old_input();
    }

    public function showManage(string $id): void
    {
        $eventModel = new Event();
        $event = $eventModel->findDetailed((int) $id);
        $prefix = $this->manageRoutePrefix();

        if ($event === null) {
            set_flash('error', 'Event record not found.');
            $this->redirect($prefix);
        }

        $this->view('events/manage_show', [
            'pageTitle'   => 'Edit Event - ' . $event['title'],
            'breadcrumbs' => [
                ['label' => 'Event Management', 'url' => $prefix],
                ['label' => $event['title']],
            ],
            'event'       => $event,
            'routePrefix' => $prefix,
            'errors'      => validation_errors(),
        ], $this->resolveManagementLayout());
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $prefix = $this->manageRoutePrefix();

        $data = [
            'title'       => trim((string) ($_POST['title'] ?? '')),
            'event_date'  => trim((string) ($_POST['event_date'] ?? '')),
            'venue'       => trim((string) ($_POST['venue'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'status'      => in_array($_POST['status'] ?? 'published', ['draft', 'published', 'completed', 'cancelled'], true)
                ? $_POST['status']
                : 'published',
            'created_by'  => (int) current_user()['user_id'],
        ];

        $validator = Validator::make($data)
            ->required('title', 'Event title')->minLength('title', 4, 'Event title')->maxLength('title', 200, 'Event title')
            ->required('event_date', 'Event date & time')->date('event_date', 'Event date & time')
            ->required('venue', 'Event venue')->minLength('venue', 3, 'Event venue')
            ->required('description', 'Event description')->minLength('description', 10, 'Event description');

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input($data);
            set_flash('error', $validator->firstError());
            $this->redirect($prefix);
        }

        $eventModel = new Event();
        $eventId = $eventModel->create($data);

        if ($data['status'] === 'published' && !empty($_POST['notify_community'])) {
            (new Notification())->broadcastAnnouncement(
                'all',
                'New Event Published: ' . $data['title'],
                'Scheduled for ' . format_datetime($data['event_date']) . ' at ' . $data['venue'] . '.',
                'announcement',
                '/portal/events/' . $eventId,
                (int) current_user()['user_id']
            );
        }

        $this->logActivity('EVENT_CREATE', 'Events', "Created event #{$eventId}: {$data['title']} (status={$data['status']}).");
        set_flash('success', "Event '{$data['title']}' created successfully.");
        $this->redirect($prefix);
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $eventId = (int) $id;
        $prefix = $this->manageRoutePrefix();

        $eventModel = new Event();
        $existing = $eventModel->findById($eventId);
        if ($existing === null) {
            set_flash('error', 'Event not found.');
            $this->redirect($prefix);
        }

        $data = [
            'title'       => trim((string) ($_POST['title'] ?? '')),
            'event_date'  => trim((string) ($_POST['event_date'] ?? '')),
            'venue'       => trim((string) ($_POST['venue'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'status'      => in_array($_POST['status'] ?? 'published', ['draft', 'published', 'completed', 'cancelled'], true)
                ? $_POST['status']
                : 'published',
        ];

        $validator = Validator::make($data)
            ->required('title', 'Event title')->minLength('title', 4, 'Event title')
            ->required('event_date', 'Event date & time')->date('event_date', 'Event date & time')
            ->required('venue', 'Event venue')
            ->required('description', 'Event description')->minLength('description', 10, 'Event description');

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect($prefix . '/' . $eventId);
        }

        $eventModel->update($eventId, $data);

        if ($existing['status'] !== 'published' && $data['status'] === 'published') {
            (new Notification())->broadcastAnnouncement(
                'all',
                'Event Published: ' . $data['title'],
                'Now open to the alumni community on ' . format_datetime($data['event_date']) . ' at ' . $data['venue'] . '.',
                'info',
                '/portal/events/' . $eventId,
                (int) current_user()['user_id']
            );
        }

        $this->logActivity('EVENT_UPDATE', 'Events', "Updated event #{$eventId}: {$data['title']} (status={$data['status']}).");
        set_flash('success', "Event '{$data['title']}' updated.");
        $this->redirect($prefix . '/' . $eventId);
    }

    public function changeStatus(string $id): void
    {
        $this->verifyCsrf();
        $eventId = (int) $id;
        $prefix = $this->manageRoutePrefix();
        $newStatus = (string) ($_POST['status'] ?? '');

        if (!in_array($newStatus, ['draft', 'published', 'completed', 'cancelled'], true)) {
            set_flash('error', 'Invalid event status selected.');
            $this->redirect($prefix);
        }

        $eventModel = new Event();
        $event = $eventModel->findById($eventId);
        if ($event === null) {
            set_flash('error', 'Event not found.');
            $this->redirect($prefix);
        }

        $eventModel->updateStatus($eventId, $newStatus);
        $this->logActivity('EVENT_UPDATE', 'Events', "Changed status of event #{$eventId} ({$event['title']}) to {$newStatus}.");

        if ($this->isAjax()) {
            $this->json(['success' => true, 'status' => $newStatus, 'message' => "Event marked as {$newStatus}."]);
        }

        set_flash('success', "Event '{$event['title']}' marked as {$newStatus}.");
        $this->redirect($prefix);
    }

    public function delete(string $id): void
    {
        $this->verifyCsrf();
        $eventId = (int) $id;
        $prefix = $this->manageRoutePrefix();

        if (!is_admin()) {
            set_flash('error', 'Only the System Administrator can delete event records.');
            $this->redirect($prefix);
        }

        $eventModel = new Event();
        $event = $eventModel->findById($eventId);
        if ($event === null) {
            set_flash('error', 'Event not found.');
            $this->redirect($prefix);
        }

        $depDonations = $eventModel->countDonations($eventId);
        if ($depDonations > 0) {
            set_flash(
                'error',
                "Cannot delete '{$event['title']}' because {$depDonations} financial donation record(s) are linked to this event. Mark the event as Completed or Cancelled instead."
            );
            $this->redirect($prefix);
        }

        $eventModel->delete($eventId);
        $this->logActivity('EVENT_DELETE', 'Events', "Deleted event #{$eventId}: {$event['title']}.");
        set_flash('success', "Event '{$event['title']}' deleted.");
        $this->redirect($prefix);
    }
}
