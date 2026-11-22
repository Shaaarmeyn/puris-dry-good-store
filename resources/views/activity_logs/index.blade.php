
@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('page-heading', 'Activity Logs')

@section('content')

<style>
    .activity-page {
        color: #172554;
    }

    .activity-heading {
        margin-bottom: 25px;
    }

    .activity-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .activity-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .activity-panel {
        background: white;
        padding: 23px;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        box-shadow: 0 4px 15px rgba(23,37,84,0.05);
    }

    .activity-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .activity-panel-header h3 {
        font-size: 18px;
        font-weight: 800;
    }

    .activity-count {
        background: #fff4df;
        color: #a36c18;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .activity-table-wrapper {
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
        text-align: left;
    }

    .activity-table thead {
        background: #f3f5f9;
    }

    .activity-table th {
        padding: 15px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .activity-table td {
        padding: 16px 15px;
        border-bottom: 1px solid #edf0f5;
        color: #475569;
        font-size: 13px;
    }

    .activity-table tbody tr:hover {
        background: #fafbff;
    }

    .activity-user {
        color: #172554 !important;
        font-weight: 800;
    }

    .activity-action {
        display: inline-block;
        background: #e8edff;
        color: #354da1;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .activity-description {
        max-width: 350px;
        line-height: 1.5;
    }

    .activity-date {
        white-space: nowrap;
        color: #64748b !important;
    }

    .activity-empty {
        text-align: center;
        padding: 35px !important;
        color: #94a3b8 !important;
    }

    .pagination-wrapper {
        margin-top: 22px;
    }

    @media (max-width: 600px) {
        .activity-panel {
            padding: 16px;
        }
    }
</style>

<div class="activity-page">

    <!-- PAGE HEADER -->
    <div class="activity-heading">
        <h2>System Activity History</h2>
        <p>Monitor and review recorded activities within the system.</p>
    </div>

    <!-- ACTIVITY RECORDS -->
    <div class="activity-panel">

        <div class="activity-panel-header">
            <h3>Activity Records</h3>

            <span class="activity-count">
                {{ $activityLogs->total() }} Records
            </span>
        </div>

        <div class="activity-table-wrapper">

            <table class="activity-table">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($activityLogs as $log)

                        <tr>

                            <td class="activity-user">
                                {{ $log->user->name ?? 'Deleted User' }}
                            </td>

                            <td>
                                <span class="activity-action">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td class="activity-description">
                                {{ $log->description ?? 'No description' }}
                            </td>

                            <td class="activity-date">
                                {{ $log->created_at->format('M d, Y h:i A') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="activity-empty">
                                No activity records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $activityLogs->links() }}
        </div>

    </div>

</div>

@endsection
