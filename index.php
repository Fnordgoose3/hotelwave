<?php
// index.php - Front simples para apresentação do HotelWave
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>HotelWave - Painel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CDN -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    >
    <style>
        body { background: #f4f6fb; }
        .navbar { margin-bottom: 1.5rem; }
        .card { box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .badge-status { font-size: 0.75rem; }
        footer { margin-top: 2rem; font-size: 0.85rem; color: #666; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">HotelWave</span>
    <span class="navbar-text">Demo - Etapa 3</span>
  </div>
</nav>

<div class="container mb-4">
  <div class="row g-3">
    <div class="col-lg-4">
      <!-- “Login” simplificado: só ID do usuário -->
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Usuário para teste</h5>
          <p class="card-text small text-muted">
            Informe o <strong>ID</strong> de um usuário já existente na tabela
            <code>usuarios</code> (ex.: 1 = Admin, 2 = Cliente).
          </p>
          <div class="mb-3">
            <label for="userIdInput" class="form-label">ID do usuário</label>
            <input type="number" id="userIdInput" class="form-control" value="1" min="1">
          </div>
          <button class="btn btn-primary w-100" onclick="setCurrentUser()">Usar este usuário</button>
          <p id="currentUserInfo" class="mt-2 small text-success"></p>
        </div>
      </div>

      <!-- Formulário de nova reserva -->
      <div class="card mt-3">
        <div class="card-body">
          <h5 class="card-title">Nova Reserva</h5>
          <div class="mb-2">
            <label class="form-label">Quarto</label>
            <select id="roomSelect" class="form-select">
              <option value="">Selecione um quarto</option>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">Check-in</label>
            <input type="date" id="checkinInput" class="form-control">
          </div>
          <div class="mb-2">
            <label class="form-label">Check-out</label>
            <input type="date" id="checkoutInput" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Hóspedes</label>
            <input type="number" id="guestsInput" class="form-control" min="1" value="1">
          </div>
          <button class="btn btn-success w-100" onclick="createReservation()">Criar reserva</button>
          <p id="reserveMessage" class="mt-2 small"></p>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <!-- Lista de quartos -->
      <div class="card mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title m-0">Quartos cadastrados</h5>
            <button class="btn btn-outline-primary btn-sm" onclick="loadRooms()">Recarregar</button>
          </div>
          <div class="table-responsive">
            <table class="table table-striped table-sm align-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Número</th>
                  <th>Tipo</th>
                  <th>Capacidade</th>
                  <th>Preço</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="roomsTableBody">
                <tr><td colspan="6" class="text-center text-muted">Carregando...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Minhas reservas -->
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title m-0">Minhas reservas</h5>
            <button class="btn btn-outline-secondary btn-sm" onclick="loadMyReservations()">Atualizar</button>
          </div>
          <div class="table-responsive">
            <table class="table table-hover table-sm align-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Quarto</th>
                  <th>Check-in</th>
                  <th>Check-out</th>
                  <th>Hóspedes</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="myReservationsBody">
                <tr><td colspan="6" class="text-center text-muted">Nenhuma reserva carregada ainda.</td></tr>
              </tbody>
            </table>
          </div>
          <p class="small text-muted mb-0">
            Dados carregados via API: <code>get_quartos.php</code>, <code>post_reserva.php</code>, <code>get_reservas_me.php</code>.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="text-center mb-3">
  <span>HotelWave — Projeto Integrador · Etapa 3</span><br>
  <small>Backend em PHP + MySQL · Front em HTML, Bootstrap e JavaScript.</small>
</footer>

<script>
let currentUserId = 1;

function setCurrentUser() {
  const input = document.getElementById('userIdInput');
  const val = parseInt(input.value, 10);
  if (!val) {
    alert('Informe um ID de usuário válido (ex.: 1 ou 2).');
    return;
  }
  currentUserId = val;
  document.getElementById('currentUserInfo').textContent =
    'Usando usuário ID ' + currentUserId + ' para as reservas.';
}

// Carrega quartos da API
async function loadRooms() {
  const tbody = document.getElementById('roomsTableBody');
  tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Carregando...</td></tr>';
  try {
    const res = await fetch('routes/get_quartos.php');
    const data = await res.json();
    const rooms = data.quartos || [];
    if (!rooms.length) {
      tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Nenhum quarto cadastrado.</td></tr>';
      return;
    }

    tbody.innerHTML = '';
    const roomSelect = document.getElementById('roomSelect');
    roomSelect.innerHTML = '<option value="">Selecione um quarto</option>';

    rooms.forEach(q => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${q.id}</td>
        <td>${q.numero}</td>
        <td>${q.tipo}</td>
        <td>${q.capacidade}</td>
        <td>R$ ${parseFloat(q.preco).toFixed(2)}</td>
        <td>
          <span class="badge bg-${q.status === 'AVAILABLE' || q.status === 'livre' ? 'success' :
                                 (q.status === 'MAINTENANCE' || q.status === 'manutencao' ? 'warning' : 'secondary')} badge-status">
            ${q.status}
          </span>
        </td>
      `;
      tbody.appendChild(tr);

      const opt = document.createElement('option');
      opt.value = q.id;
      opt.textContent = `${q.numero} - ${q.tipo} (${q.capacidade} hósp.)`;
      roomSelect.appendChild(opt);
    });

  } catch (err) {
    console.error(err);
    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Erro ao carregar quartos.</td></tr>';
  }
}

// Cria reserva via API
async function createReservation() {
  const roomId = document.getElementById('roomSelect').value;
  const checkin = document.getElementById('checkinInput').value;
  const checkout = document.getElementById('checkoutInput').value;
  const guests = document.getElementById('guestsInput').value;
  const msgEl = document.getElementById('reserveMessage');
  msgEl.textContent = '';

  if (!roomId || !checkin || !checkout) {
    msgEl.textContent = 'Preencha quarto, check-in e check-out.';
    msgEl.className = 'mt-2 small text-danger';
    return;
  }

  try {
    const res = await fetch('routes/post_reserva.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        usuario_id: currentUserId,
        quarto_id: parseInt(roomId, 10),
        data_checkin: checkin,
        data_checkout: checkout,
        quantidade_hospedes: parseInt(guests, 10) || 1
      })
    });

    const data = await res.json();

    if (data.error) {
      msgEl.textContent = 'Erro ao criar reserva: ' + data.error;
      msgEl.className = 'mt-2 small text-danger';
    } else {
      msgEl.textContent = 'Reserva criada com sucesso!';
      msgEl.className = 'mt-2 small text-success';
      loadMyReservations();
    }
  } catch (err) {
    console.error(err);
    msgEl.textContent = 'Erro inesperado ao criar reserva.';
    msgEl.className = 'mt-2 small text-danger';
  }
}

// Carrega reservas do usuário atual
async function loadMyReservations() {
  const tbody = document.getElementById('myReservationsBody');
  tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Carregando...</td></tr>';

  try {
    const res = await fetch('routes/get_reservas_me.php?usuario_id=' + encodeURIComponent(currentUserId));
    const data = await res.json();
    const reservas = data.reservas || data || [];

    if (!reservas.length) {
      tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Nenhuma reserva encontrada.</td></tr>';
      return;
    }

    tbody.innerHTML = '';
reservas.forEach(r => {
  tbody.innerHTML += `
    <tr>
      <td>${r.id}</td>
      <td>${r.quarto || r.quarto_id || '-'}</td>
      <td>${r.data_checkin}</td>
      <td>${r.data_checkout}</td>
      <td>${r.quantidade_hospedes || '-'}</td>
      <td>${r.status}</td>
    </tr>
  `;
});


  } catch (err) {
    console.error(err);
    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Erro ao carregar reservas.</td></tr>';
  }
}

// Inicializar página
setCurrentUser();
loadRooms();
</script>
</body>
</html>
