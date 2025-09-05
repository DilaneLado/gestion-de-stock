
  <!-- Bootstrap CSS + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- STYLES -->
  <style>
  

    .dashboard-container {
      padding: 30px;
    }

    .dashboard-card {
      background: rgba(44, 44, 44, 0.4);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.7);
      display: flex;
      align-items: center;
      gap: 15px;
      backdrop-filter: blur(8px);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .dashboard-card:hover {
      transform: translateY(-6px) scale(1.02);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.8);
    }

    .card-icon {
      font-size: 2rem;
    }

    .card-content h5 {
      margin: 0;
      font-weight: 400;
      color: #ccc;
    }

    .card-content h2 {
      margin: 0;
      font-size: 1.8rem;
      font-weight: bold;
      color :#ccc;
    }

    .dashboard-section {
      background: rgba(40, 40, 40, 0.35);
      padding: 20px;
      border-radius: 12px;
      backdrop-filter: blur(6px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.5);
    }

    .section-title {
      font-weight: 500;
      color: #ddd;
      margin-bottom: 15px;
    }

    canvas {
      background: rgba(62, 62, 62, 0.25);
      border-radius: 8px;
      backdrop-filter: blur(3px);
      padding: 10px;
    }

    .notification-list {
      list-style: none;
      padding-left: 0;
    }

    .notification-list li {
      margin-bottom: 10px;
      color: #ccc;
    }

    .table-dark {
      background-color: rgba(33, 33, 33, 0.3);
      backdrop-filter: blur(3px);
    }

    .table-dark th,
    .table-dark td {
      color: #eee;
      vertical-align: middle;
    }

    .stock-status .badge {
      font-size: 0.9rem;
      padding: 5px 10px;
    }

    .btn-add {
      float: right;
    }

    .btn-outline-light {
      border-color: #aaa;
      color: #fff;
    }

    .btn-outline-light:hover {
      background-color: rgba(255,255,255,0.1);
      border-color: #fff;
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <!-- LIGNE DE CARTES -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="dashboard-card">
          <div class="card-icon text-primary"><i class="bi bi-box-seam"></i></div>
          <div class="card-content">
            <h5>Total Produits</h5>
            <h2>854</h2>
            <span class="text-success">+12 ce jour</span>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-card">
          <div class="card-icon text-success"><i class="bi bi-truck"></i></div>
          <div class="card-content">
            <h5>Entrées Stock</h5>
            <h2>320</h2>
            <span class="text-info">+20%</span>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-card">
          <div class="card-icon text-warning"><i class="bi bi-box-arrow-right"></i></div>
          <div class="card-content">
            <h5>Sorties Stock</h5>
            <h2>275</h2>
            <span class="text-warning">-5%</span>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="dashboard-card">
          <div class="card-icon text-danger"><i class="bi bi-exclamation-circle-fill"></i></div>
          <div class="card-content">
            <h5>Ruptures</h5>
            <h2>6</h2>
            <span class="text-danger">+2</span>
          </div>
        </div>
      </div>
    </div>

    <!-- GRAPHIQUE + ALERTES -->
    <div class="row g-4 mb-4">
      <div class="col-md-8">
        <div class="dashboard-section">
          <h5 class="section-title">Graphique des mouvements</h5>
          <canvas id="stockChart"></canvas>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dashboard-section">
          <h5 class="section-title">Alertes stock</h5>
          <ul class="notification-list">
            <li><i class="bi bi-exclamation-triangle-fill text-danger"></i> Produit <strong>Toner HP</strong> en rupture</li>
            <li><i class="bi bi-exclamation-circle text-warning"></i> Stock bas pour <strong>Cahier 200p</strong></li>
            <li><i class="bi bi-truck text-info"></i> Livraison attendue pour <strong>Bics Bleus</strong></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- TABLEAU DES PRODUITS -->
    <div class="dashboard-section">
      <h5 class="section-title">Derniers produits enregistrés
        <a href="#" class="btn btn-sm btn-outline-light btn-add"><i class="bi bi-plus-circle"></i> Ajouter</a>
      </h5>
      <table class="table table-dark table-hover table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Quantité</th>
            <th>Date d’ajout</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Clé USB 32Go</td>
            <td>Informatique</td>
            <td>150</td>
            <td>12 Juin 2025</td>
            <td class="stock-status"><span class="badge bg-success">Disponible</span></td>
          </tr>
          <tr>
            <td>2</td>
            <td>Imprimante Epson</td>
            <td>Matériel</td>
            <td>5</td>
            <td>10 Juin 2025</td>
            <td class="stock-status"><span class="badge bg-warning text-dark">Stock faible</span></td>
          </tr>
          <tr>
            <td>3</td>
            <td>Rame Papier A4</td>
            <td>Fourniture</td>
            <td>0</td>
            <td>08 Juin 2025</td>
            <td class="stock-status"><span class="badge bg-danger">Rupture</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- CHART.JS SCRIPT -->
  <script>
    const ctx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['01 Juin', '03 Juin', '05 Juin', '07 Juin', '09 Juin', '11 Juin', '13 Juin'],
        datasets: [{
          label: 'Entrées',
          data: [100, 120, 140, 160, 180, 160, 190],
          borderColor: '#0dcaf0',
          backgroundColor: 'rgba(13, 202, 240, 0.2)',
          tension: 0.4,
          fill: true
        },
        {
          label: 'Sorties',
          data: [80, 100, 110, 130, 150, 145, 155],
          borderColor: '#ffc107',
          backgroundColor: 'rgba(255, 193, 7, 0.2)',
          tension: 0.4,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            labels: { color: '#fff' }
          }
        },
        scales: {
          x: {
            ticks: { color: '#ccc' },
            grid: { color: 'rgba(255,255,255,0.05)' }
          },
          y: {
            ticks: { color: '#ccc' },
            grid: { color: 'rgba(255,255,255,0.05)' }
          }
        }
      }
    });
  </script>
</body>
</html>
