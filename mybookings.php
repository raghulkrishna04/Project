<div class="hero-section" style="
    background: linear-gradient(135deg, #9b59b6, #8e44ad);
    color: white;
    padding: 60px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">
            <i class="fas fa-history"></i> My Bookings
        </h1>
        <p class="lead">View and manage all your transport bookings</p>
    </div>
</div>

<div class="container py-5">
    <!-- Booking Tabs -->
    <ul class="nav nav-tabs mb-4" id="bookingTabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#active">Active Bookings</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#upcoming">Upcoming</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#completed">Completed</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#cancelled">Cancelled</button>
        </li>
    </ul>

    <!-- Booking Content -->
    <div class="tab-content">
        <!-- Active Bookings -->
        <div class="tab-pane fade show active" id="active">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Vehicle</th>
                                    <th>Route</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>#CC20240122001</strong></td>
                                    <td>Tata 407 (4 Ton)</td>
                                    <td>Mumbai → Delhi</td>
                                    <td><span class="badge bg-warning">In Transit</span></td>
                                    <td>₹15,800</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">Track</button>
                                        <button class="btn btn-sm btn-outline-secondary">Details</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Bookings -->
        <div class="tab-pane fade" id="upcoming">
            <!-- Similar structure -->
        </div>

        <!-- Completed Bookings -->
        <div class="tab-pane fade" id="completed">
            <!-- Similar structure -->
        </div>

        <!-- Cancelled Bookings -->
        <div class="tab-pane fade" id="cancelled">
            <!-- Similar structure -->
        </div>
    </div>
</div>