<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Generate Booking Report</title>
    <link rel="stylesheet" href="{{ asset('css/management.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* CSS Tambahan Kecil untuk Alert Mesej Kejayaan */
        .alert-success-banner {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-menu-wrapper">
            <div class="brand-section">
                <div class="brand-logo-icon">🌴</div>
                <h2 class="brand-title">Bella Vista</h2>
                <p class="brand-subtitle">Langkawi Resort</p>
            </div>

            <nav class="nav-menu">
                <a href="{{ route('management.dashboard') }}" class="nav-item">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('management.bookingReports') }}" class="nav-item active">
                    <i class="bi bi-file-earmark-bar-graph"></i> Booking Reports
                </a>
            </nav>
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">

        @if(session('success'))
            <div class="alert-success-banner">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="report-header-wrapper">
            <a href="{{ route('management.dashboard') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <div class="report-header-title">
                <h1>Generate Booking Report</h1>
                <p>Generate, view and print booking reports.</p>
            </div>
        </div>

        <div class="workspace-card full-width-card">

            <form action="{{ route('management.bookingReports') }}" method="GET" class="report-filter-form">
                <input type="hidden" name="generate_trigger" value="1">

                <div class="filter-input-group">
                    <div class="filter-field">
                        <label for="date_from">Date From</label>
                        <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}">
                    </div>

                    <div class="filter-field">
                        <label for="date_to">Date To</label>
                        <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}">
                    </div>

                    <div class="filter-field">
                        <label for="facility">Facility</label>
                        <select id="facility" name="facility">
                            <option value="all" {{ $selectedFacility == 'all' ? 'selected' : '' }}>All Facilities</option>
                            @foreach($facilitiesList as $fac)
                                <option value="{{ $fac->FacilityID }}" {{ $selectedFacility == $fac->FacilityID ? 'selected' : '' }}>
                                    {{ $fac->FacilityName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-generate">Generate Report</button>
            </form>

            <hr class="report-divider">

            <table class="report-data-table">
                <thead>
                    <tr>
                        <th>FACILITY</th>
                        <th>TOTAL BOOKINGS</th>
                        <th>APPROVED</th>
                        <th>PENDING</th>
                        <th>REJECTED</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td class="facility-name-cell">{{ $report['name'] }}</td>
                            <td>{{ $report['total'] }}</td>
                            <td>{{ $report['approved'] }}</td>
                            <td>{{ $report['pending'] }}</td>
                            <td>{{ $report['rejected'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-sub-muted); padding: 20px 0;">
                                No booking records found for the selected filter period.
                            </td>
                        </tr>
                    @endforelse

                    @if($reports->count() > 0)
                        <tr class="table-summary-row">
                            <td>Total</td>
                            <td>{{ $grandTotal['total'] }}</td>
                            <td>{{ $grandTotal['approved'] }}</td>
                            <td>{{ $grandTotal['pending'] }}</td>
                            <td>{{ $grandTotal['rejected'] }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <div class="print-action-wrapper">
                <button type="button" class="btn-print-large" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print Booking Report
                </button>
            </div>

        </div>
    </main>

</body>
</html>
