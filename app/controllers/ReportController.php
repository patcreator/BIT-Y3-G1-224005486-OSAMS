<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumni;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Staff;
use App\Models\User;

/**
 * ReportController
 * Module 9: Reports, Analytics, Printable Views, and CSV Exports.
 */
class ReportController extends Controller
{
    public function index(): void
    {
        $alumniModel = new Alumni();
        $staffModel = new Staff();
        $eventModel = new Event();
        $donationModel = new Donation();
        $userModel = new User();

        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        $dateTo = trim((string) ($_GET['date_to'] ?? ''));
        $activeTab = trim((string) ($_GET['tab'] ?? 'overview'));

        $userStats = $userModel->getSummaryCounts();
        $staffStats = $staffModel->getSummaryCounts();
        $eventStats = $eventModel->getSummaryCounts();
        $donationStats = $donationModel->getGlobalSummary();

        $kpis = [
            'total_alumni'       => $alumniModel->countAll(),
            'total_staff'        => $staffStats['total_staff'],
            'total_users'        => $userStats['total_users'],
            'pending_staff'      => $staffStats['pending_staff'],
            'active_accounts'    => $userStats['active_accounts'],
            'suspended_accounts' => $userStats['suspended_accounts'],
            'total_events'       => $eventStats['total_events'],
            'upcoming_events'    => $eventStats['upcoming_events'],
            'completed_events'   => $eventStats['completed_events'],
            'donation_count'     => $donationStats['total_donations'],
            'donation_total'     => $donationStats['total_amount'],
        ];

        $this->view('reports/index', [
            'pageTitle'          => 'Reports & Analytics',
            'breadcrumbs'        => [['label' => 'Reports & Analytics']],
            'kpis'               => $kpis,
            'activeTab'          => $activeTab,
            'dateFrom'           => $dateFrom,
            'dateTo'             => $dateTo,
            'alumniByYear'       => $alumniModel->getReportByGraduationYear(),
            'alumniByCourse'     => $alumniModel->getReportByCourse(),
            'staffByDepartment'  => $staffModel->getReportByDepartment(),
            'donationsByEvent'   => $donationModel->getReportByEvent(),
            'donationsByAlumni'  => $donationModel->getReportByAlumni(),
            'donationsByDate'    => $donationModel->getReportByDate($dateFrom ?: null, $dateTo ?: null),
            'eventStatistics'    => $eventModel->getEventStatisticsReport(),
            'exportBaseUrl'      => is_admin() ? '/admin/reports/export' : '/portal/manage/reports/export',
            'routePrefix'        => is_admin() ? '/admin/reports' : '/portal/manage/reports',
        ], $this->resolveManagementLayout());
    }

    public function export(): void
    {
        $type = trim((string) ($_GET['type'] ?? 'alumni_by_year'));
        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        $dateTo = trim((string) ($_GET['date_to'] ?? ''));

        $alumniModel = new Alumni();
        $staffModel = new Staff();
        $eventModel = new Event();
        $donationModel = new Donation();

        $this->logActivity('REPORT_EXPORT', 'Reports', "Exported report '{$type}' to CSV.");

        switch ($type) {
            case 'alumni_by_year':
                $rows = array_map(fn($r) => [
                    $r['graduation_year'],
                    $r['alumni_count'],
                    $r['registered_portal_count'],
                    number_format((float) $r['cohort_donations'], 2, '.', ''),
                ], $alumniModel->getReportByGraduationYear());
                csv_download('report_alumni_by_graduation_year.csv', ['Graduation Year', 'Total Alumni', 'Portal Registered', 'Cohort Donations'], $rows);

            case 'alumni_by_course':
                $rows = array_map(fn($r) => [
                    $r['course'],
                    $r['alumni_count'],
                    $r['earliest_cohort'],
                    $r['latest_cohort'],
                    number_format((float) $r['course_donations'], 2, '.', ''),
                ], $alumniModel->getReportByCourse());
                csv_download('report_alumni_by_course.csv', ['Course / Program', 'Total Alumni', 'Earliest Class', 'Latest Class', 'Total Donations'], $rows);

            case 'staff_by_department':
                $rows = array_map(fn($r) => [
                    $r['department'],
                    $r['staff_count'],
                    $r['active_count'],
                    $r['pending_count'],
                    $r['suspended_count'],
                ], $staffModel->getReportByDepartment());
                csv_download('report_staff_by_department.csv', ['Department', 'Total Staff', 'Active', 'Pending Approval', 'Suspended'], $rows);

            case 'donations_by_event':
                $rows = array_map(fn($r) => [
                    $r['title'],
                    $r['event_date'],
                    $r['status'],
                    $r['donation_count'],
                    $r['donor_count'],
                    number_format((float) $r['total_amount'], 2, '.', ''),
                    number_format((float) $r['average_amount'], 2, '.', ''),
                ], $donationModel->getReportByEvent());
                csv_download('report_donations_by_event.csv', ['Event Title', 'Event Date', 'Status', 'Donations Count', 'Unique Donors', 'Total Raised', 'Average Donation'], $rows);

            case 'donations_by_alumni':
                $rows = array_map(fn($r) => [
                    $r['full_name'],
                    $r['graduation_year'],
                    $r['course'],
                    $r['email'],
                    $r['donation_count'],
                    number_format((float) $r['total_amount'], 2, '.', ''),
                    $r['latest_donation'],
                ], $donationModel->getReportByAlumni());
                csv_download('report_donations_by_alumni.csv', ['Alumni Name', 'Class Year', 'Course', 'Email', 'Donations Count', 'Total Contributed', 'Latest Donation'], $rows);

            case 'donations_by_date':
                $rows = array_map(fn($r) => [
                    $r['donation_month'],
                    $r['donation_count'],
                    $r['unique_donors'],
                    number_format((float) $r['total_amount'], 2, '.', ''),
                ], $donationModel->getReportByDate($dateFrom ?: null, $dateTo ?: null));
                csv_download('report_donations_by_month.csv', ['Month (YYYY-MM)', 'Donations Count', 'Unique Donors', 'Total Amount'], $rows);

            case 'event_statistics':
            default:
                $rows = array_map(fn($r) => [
                    $r['event_id'],
                    $r['title'],
                    $r['event_date'],
                    $r['venue'],
                    $r['status'],
                    $r['donation_count'],
                    $r['unique_donors'],
                    number_format((float) $r['total_raised'], 2, '.', ''),
                ], $eventModel->getEventStatisticsReport());
                csv_download('report_event_statistics.csv', ['Event ID', 'Title', 'Event Date', 'Venue', 'Status', 'Donations Count', 'Unique Donors', 'Total Raised'], $rows);
        }
    }
}
