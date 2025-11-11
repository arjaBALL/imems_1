<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>📍 Dynamic Location Map</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Leaflet -->
  <link 
    rel="stylesheet" 
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
    crossorigin=""
  />
  <script 
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
    crossorigin="">
  </script>

  <!-- Styles -->
  <style>
    body {
      background: #f8f9fa;
      padding: 20px;
      font-family: Arial, sans-serif;
    }
    #map {
      height: 500px;
      border-radius: 8px;
      border: 2px solid #333;
      margin-top: 20px;
    }
    .coordinate-box {
      background: #e9ecef;
      padding: 15px;
      border-radius: 8px;
      margin-top: 15px;
    }
    .dms-group {
      display: flex;
      gap: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 10px;
      background: white;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1 class="mb-4">📍 Dynamic Location Map</h1>

    <div class="card p-4 shadow-sm">
      <div class="row mb-3">
        <!-- Latitude -->
        <div class="col-md-6">
          <h5>Latitude</h5>
          <div class="dms-group mt-2">
            <div>
              <label>Degrees</label>
              <input type="number" id="latDeg" class="form-control" min="-90" max="90" value="11">
            </div>
            <div>
              <label>Minutes</label>
              <input type="number" id="latMin" class="form-control" min="0" max="59" value="16">
            </div>
            <div>
              <label>Seconds</label>
              <input type="number" id="latSec" class="form-control" min="0" max="59.99" step="0.01" value="12.50">
            </div>
          </div>
        </div>

        <!-- Longitude -->
        <div class="col-md-6">
          <h5>Longitude</h5>
          <div class="dms-group mt-2">
            <div>
              <label>Degrees</label>
              <input type="number" id="lonDeg" class="form-control" min="-180" max="180" value="124">
            </div>
            <div>
              <label>Minutes</label>
              <input type="number" id="lonMin" class="form-control" min="0" max="59" value="57">
            </div>
            <div>
              <label>Seconds</label>
              <input type="number" id="lonSec" class="form-control" min="0" max="59.99" step="0.01" value="55.78">
            </div>
          </div>
        </div>
      </div>

      <button class="btn btn-primary w-100 btn-lg" id="updateBtn">🗺️ Update Map Location</button>

      <div class="coordinate-box mt-3" id="coordDisplay">
        <strong>Current Coordinates:</strong><br>
        <span id="displayCoords">Enter coordinates and click “Update Map”</span>
      </div>
    </div>

    <div id="map"></div>
  </div>

  <script>
    // ======== Utility Functions ========
    const dmsToDecimal = (d, m, s) => +d + m / 60 + s / 3600;
    const formatDMS = (d, m, s, isLat) => {
      const dir = isLat ? (d >= 0 ? 'N' : 'S') : (d >= 0 ? 'E' : 'W');
      return `${Math.abs(d)}°${m}'${s}"${dir}`;
    };

    // ======== Map Setup ========
    const map = L.map('map').setView([11.2701, 124.9655], 15);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '© OpenStreetMap contributors',
    }).addTo(map);

    let marker = null, circle = null;

    // ======== Update Map Function ========
    function updateMap() {
      const lat = dmsToDecimal(
        +document.getElementById('latDeg').value,
        +document.getElementById('latMin').value,
        +document.getElementById('latSec').value
      );
      const lon = dmsToDecimal(
        +document.getElementById('lonDeg').value,
        +document.getElementById('lonMin').value,
        +document.getElementById('lonSec').value
      );

      if (lat < -90 || lat > 90 || lon < -180 || lon > 180) {
        alert('⚠️ Invalid coordinates!');
        return;
      }

      const latDMS = formatDMS(lat, 0, 0, true);
      const lonDMS = formatDMS(lon, 0, 0, false);

      document.getElementById('displayCoords').innerHTML = `
        <strong>DMS:</strong> ${latDMS}, ${lonDMS}<br>
        <strong>Decimal:</strong> ${lat.toFixed(6)}°, ${lon.toFixed(6)}°
      `;

      if (marker) map.removeLayer(marker);
      if (circle) map.removeLayer(circle);

      map.setView([lat, lon], 15);
      marker = L.marker([lat, lon]).addTo(map);
      circle = L.circle([lat, lon], {
        color: 'red',
        fillColor: '#f03',
        fillOpacity: 0.2,
        radius: 100,
      }).addTo(map);

      marker.bindPopup(`
        <strong>📍 Pin Location</strong><br>
        Lat: ${latDMS}<br>Lon: ${lonDMS}<br>
        <hr style="margin:5px 0;">
        <strong>Decimal:</strong><br>${lat.toFixed(6)}°, ${lon.toFixed(6)}°
      `).openPopup();
    }

    // ======== Event Listeners ========
    document.getElementById('updateBtn').addEventListener('click', updateMap);
    document.querySelectorAll('input').forEach(input => {
      input.addEventListener('keypress', e => {
        if (e.key === 'Enter') updateMap();
      });
    });

    // Initialize
    updateMap();
  </script>
</body>
</html>
