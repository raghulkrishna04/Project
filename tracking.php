<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get booking details
$booking_result = $db->query("SELECT b.*, v.vehicle_type, v.reg_number FROM bookings b 
                             JOIN vehicles v ON b.vehicle_id = v.id 
                             WHERE b.id = $booking_id AND 
                             (b.shipper_id = {$_SESSION['user_id']} OR 
                              v.owner_id = {$_SESSION['user_id']})");
if ($booking_result->num_rows == 0) {
    die("Booking not found or access denied!");
}
$booking = $booking_result->fetch_assoc();

// Get tracking points
$tracking_result = $db->query("SELECT * FROM tracking WHERE booking_id = $booking_id ORDER BY timestamp");
$tracking_points = [];
while ($point = $tracking_result->fetch_assoc()) {
    $tracking_points[] = $point;
}

// Add mock tracking data for demo
if (empty($tracking_points) && $booking['status'] == 'in_transit') {
    // Generate random points between pickup and drop
    for ($i = 0; $i < 5; $i++) {
        $lat = 19.0760 + (rand(-100, 100) / 1000);
        $lng = 72.8777 + (rand(-100, 100) / 1000);
        $db->query("INSERT INTO tracking (booking_id, latitude, longitude) 
                   VALUES ($booking_id, $lat, $lng)");
    }
    // Refresh points
    $tracking_result = $db->query("SELECT * FROM tracking WHERE booking_id = $booking_id ORDER BY timestamp");
    $tracking_points = [];
    while ($point = $tracking_result->fetch_assoc()) {
        $tracking_points[] = $point;
    }
}
?>

<?php 
$page_title = "Track Shipment";
include '../includes/header.php'; 
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-map-marker-alt"></i> Live Tracking</h4>
            </div>
            <div class="card-body">
                <div id="map" style="height: 500px;"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Booking Details</h5>
            </div>
            <div class="card-body">
                <p><strong>Booking ID:</strong> #<?php echo $booking['id']; ?></p>
                <p><strong>Vehicle:</strong> <?php echo $booking['vehicle_type']; ?></p>
                <p><strong>Reg Number:</strong> <?php echo $booking['reg_number']; ?></p>
                <p><strong>Status:</strong> 
                    <span class="status-badge status-<?php echo $booking['status']; ?>">
                        <?php echo ucfirst($booking['status']); ?>
                    </span>
                </p>
                <hr>
                <p><i class="fas fa-map-pin text-danger"></i> 
                   <strong>Pickup:</strong> <?php echo $booking['pickup_location']; ?>
                </p>
                <p><i class="fas fa-flag-checkered text-success"></i> 
                   <strong>Drop:</strong> <?php echo $booking['drop_location']; ?>
                </p>
                <p><i class="fas fa-road"></i> 
                   <strong>Distance:</strong> <?php echo $booking['distance']; ?> km
                </p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tracking History</h5>
            </div>
            <div class="card-body">
                <div class="tracking-timeline">
                    <?php if (empty($tracking_points)): ?>
                        <p class="text-muted">No tracking data available yet.</p>
                    <?php else: ?>
                        <?php foreach ($tracking_points as $point): ?>
                        <div class="tracking-item">
                            <div class="tracking-dot"></div>
                            <div class="tracking-content">
                                <small><?php echo date('h:i A', strtotime($point['timestamp'])); ?></small>
                                <p class="mb-0">
                                    Location: <?php echo round($point['latitude'], 4); ?>, 
                                    <?php echo round($point['longitude'], 4); ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MapBox Integration -->
<script>
mapboxgl.accessToken = 'pk.eyJ1IjoiZXhhbXBsZSIsImEiOiJja2o5eTl1MW0wMDJ0MnJwY3NqY2hkaHNqIn0.1234567890'; // Replace with your token

// Use first tracking point or default location
const defaultLocation = <?php echo !empty($tracking_points) ? 
    json_encode([$tracking_points[0]['longitude'], $tracking_points[0]['latitude']]) : 
    '[72.8777, 19.0760]'; ?>;

const map = new mapboxgl.Map({
    container: 'map',
    style: 'mapbox://styles/mapbox/streets-v11',
    center: defaultLocation,
    zoom: 12
});

// Add navigation controls
map.addControl(new mapboxgl.NavigationControl());

// Add markers for tracking points
<?php foreach ($tracking_points as $index => $point): ?>
new mapboxgl.Marker({color: '#3498db'})
    .setLngLat([<?php echo $point['longitude']; ?>, <?php echo $point['latitude']; ?>])
    .setPopup(new mapboxgl.Popup().setHTML('Point <?php echo $index + 1; ?><br><?php echo $point['timestamp']; ?>'))
    .addTo(map);
<?php endforeach; ?>

// Draw line between points
<?php if (count($tracking_points) > 1): ?>
map.on('load', function() {
    const coordinates = [
        <?php foreach ($tracking_points as $point): ?>
        [<?php echo $point['longitude']; ?>, <?php echo $point['latitude']; ?>],
        <?php endforeach; ?>
    ];
    
    map.addSource('route', {
        'type': 'geojson',
        'data': {
            'type': 'Feature',
            'properties': {},
            'geometry': {
                'type': 'LineString',
                'coordinates': coordinates
            }
        }
    });
    
    map.addLayer({
        'id': 'route',
        'type': 'line',
        'source': 'route',
        'layout': {
            'line-join': 'round',
            'line-cap': 'round'
        },
        'paint': {
            'line-color': '#3498db',
            'line-width': 4
        }
    });
});
<?php endif; ?>
</script>

<style>
.tracking-timeline {
    position: relative;
    padding-left: 20px;
}

.tracking-item {
    position: relative;
    margin-bottom: 20px;
}

.tracking-dot {
    position: absolute;
    left: -20px;
    top: 5px;
    width: 10px;
    height: 10px;
    background: #3498db;
    border-radius: 50%;
}

.tracking-content {
    border-left: 2px solid #3498db;
    padding-left: 15px;
}
</style>

<?php include '../includes/footer.php'; ?>