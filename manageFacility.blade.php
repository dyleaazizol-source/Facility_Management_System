<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Vista Langkawi Resort - Manage Facilities</title>
    <link class="fluid-css" rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link class="fluid-css" rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="brand-section">
                <div class="bv-brand-logo">🌴</div>
                <h2 class="brand-title">Bella Vista</h2>
                <h5 class="brand-subtitle">Langkawi Resort</h5>
            </div>
            <hr class="bv-sidebar-divider">
            <div class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-item"><i class="bi bi-grid-1x2-fill"></i> Admin Dashboard</a>
                <a href="{{ route('admin.manageFacility') }}" class="nav-item active"><i class="bi bi-building"></i> Manage Facilities</a>
                <a href="{{ route('admin.manageBookings') }}" class="nav-item"><i class="bi bi-journal-text"></i> Manage Bookings</a>
                <a href="{{ route('admin.facilityStatus') }}" class="nav-item"><i class="bi bi-gear"></i> Facility Status</a>
                <a href="{{ route('admin.maintenanceReports') }}" class="nav-item"><i class="bi bi-tools"></i> Maintenance Reports</a>
            </div>
        </div>
        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout"><i class="bi bi-box-arrow-left"></i> Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-profile-header">
            <div class="welcome-msg">
                <h1>Manage Facilities</h1>
                <p>Register new facilities via database IDs and track basic placement.</p>
            </div>
            <a href="{{ route('admin.profile') }}" class="admin-profile-badge" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <div class="avatar-circle-top" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; background-color: #233427; color: white; font-weight: bold;">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ strtoupper(substr(Auth::user()->Username, 0, 1)) }}
                    @endif
                </div>
                <span class="username-display-text" style="font-weight: 500; color: #2d3748; background: #eec; padding: 6px 14px; border-radius: 20px; font-size: 14px;">
                    {{ Auth::user()->Username }}
                </span>
            </a>
        </div>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 6px; font-weight: 500;">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        <div class="facility-registration-card">
            <form id="facility-main-form" action="{{ route('admin.storeFacility') }}" method="POST" class="facility-inline-form">
                @csrf
                <input type="hidden" id="form-method" name="_method" value="POST">

                <div class="form-input-group">
                    <label id="form-card-title" style="color: #233427; font-weight: bold; display: block; margin-bottom: 5px;">ADD NEW FACILITY</label>
                    <div style="display: flex; gap: 15px; width: 100%;">

                        <div style="flex: 1;">
                            <label style="font-size: 11px; color: #7d776f;">FACILITY NAME</label>
                            <input type="text" name="facility_name" id="input-facility-name" placeholder="e.g., Executive Lounge" required>
                        </div>

                        <div style="flex: 1;">
                            <label style="font-size: 11px; color: #7d776f;">LOCATION / AREA</label>
                            <input type="text" name="location" id="input-location" placeholder="e.g., Level 4, Block B" required>
                        </div>

                        <div style="flex: 0.5;">
                            <label style="font-size: 11px; color: #7d776f;">CAPACITY</label>
                            <input type="number" name="capacity" id="input-capacity" placeholder="e.g., 30" required>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; align-items: flex-end;">
                    <button type="submit" id="btn-submit-text" class="btn-add-facility">
                        <i class="bi bi-plus-lg"></i> Add Facility
                    </button>
                    <button type="button" id="btn-cancel-edit" onclick="resetToAddMode()" style="display: none; background: #7d776f; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer;">
                        Cancel
                    </button>
                </div>
            </form>
        </div>

        <h2 class="section-title-label">Registered Facilities List</h2>

        <div class="workspace-table-container full-width-table-card">
            <table class="admin-data-table facilities-list-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">FACILITY ID</th>
                        <th style="width: 30%;">FACILITY NAME</th>
                        <th style="width: 25%;">LOCATION</th>
                        <th style="width: 15%;">CAPACITY</th>
                        <th style="width: 15%; text-align: center;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facilities ?? [] as $facility)
                        <tr>
                            <td class="facility-id-cell">{{ $facility->FacilityID }}</td>
                            <td class="facility-name-cell" style="font-weight: 500;">{{ $facility->FacilityName }}</td>
                            <td>{{ $facility->Location }}</td>
                            <td>{{ $facility->Capacity }}</td>
                            <td class="action-buttons-cell" style="text-align: center;">

                                <a href="javascript:void(0)" class="btn-action-pill edit-pill" title="Edit"
                                   onclick="switchToEditMode('{{ $facility->FacilityID }}', '{{ $facility->FacilityName }}', '{{ $facility->Location }}', '{{ $facility->Capacity }}')">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>

                                <form action="{{ route('admin.destroyFacility', $facility->FacilityID) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirm delete?? data will be permanently removed.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-pill delete-pill" title="Delete">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #7d776f; padding: 20px 0;">No registered facilities found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function switchToEditMode(id, name, location, capacity) {
            const form = document.getElementById('facility-main-form');

            // guna route Laravel sebenar, kemudian replace ID
            let updateUrl = "{{ route('admin.updateFacility', ':id') }}";
            updateUrl = updateUrl.replace(':id', id);
            form.action = updateUrl;

            document.getElementById('form-method').value = "PUT";

            document.getElementById('input-facility-name').value = name;
            document.getElementById('input-location').value = location;
            document.getElementById('input-capacity').value = capacity;

            document.getElementById('form-card-title').innerText = "EDIT FACILITY DETAILS (ID: " + id + ")";
            document.getElementById('btn-submit-text').innerHTML = "<i class='bi bi-arrow-clockwise'></i> Update Details";
            document.getElementById('btn-cancel-edit').style.display = "inline-block";

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetToAddMode() {
            const form = document.getElementById('facility-main-form');
            form.action = "{{ route('admin.storeFacility') }}";
            document.getElementById('form-method').value = "POST";

            document.getElementById('input-facility-name').value = "";
            document.getElementById('input-location').value = "";
            document.getElementById('input-capacity').value = "";

            document.getElementById('form-card-title').innerText = "ADD NEW FACILITY";
            document.getElementById('btn-submit-text').innerHTML = "<i class='bi bi-plus-lg'></i> Add Facility";
            document.getElementById('btn-cancel-edit').style.display = "none";
        }
    </script>
</body>
</html>
