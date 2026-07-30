
// === DATA STORE ===
let children = JSON.parse(localStorage.getItem('sigizi-children') || '[]');
let editId = null;

// === WHO REFERENCE (approximate median & -2SD height-for-age) ===
// [ageMonth][gender(0=M,1=F)] = {median, sd2, sd3}
const whoRef = {
  0:  { L:{m:49.9,s2:46.1,s3:44.2}, P:{m:49.1,s2:45.4,s3:43.6} },
  1:  { L:{m:54.7,s2:50.8,s3:48.9}, P:{m:53.7,s2:49.8,s3:47.9} },
  2:  { L:{m:58.4,s2:54.4,s3:52.4}, P:{m:57.1,s2:53.0,s3:51.0} },
  3:  { L:{m:61.4,s2:57.3,s3:55.3}, P:{m:59.8,s2:55.6,s3:53.5} },
  4:  { L:{m:63.9,s2:59.7,s3:57.6}, P:{m:62.1,s2:57.8,s3:55.7} },
  5:  { L:{m:65.9,s2:61.7,s3:59.6}, P:{m:64.0,s2:59.6,s3:57.4} },
  6:  { L:{m:67.6,s2:63.3,s3:61.2}, P:{m:65.7,s2:61.5,s3:59.2} },
  7:  { L:{m:69.2,s2:64.8,s3:62.7}, P:{m:67.3,s2:62.7,s3:60.5} },
  8:  { L:{m:70.6,s2:66.2,s3:64.0}, P:{m:68.7,s2:64.0,s3:61.8} },
  9:  { L:{m:72.0,s2:67.5,s3:65.2}, P:{m:70.1,s2:65.3,s3:63.0} },
  10: { L:{m:73.3,s2:68.7,s3:66.4}, P:{m:71.5,s2:66.5,s3:64.1} },
  11: { L:{m:74.5,s2:69.9,s3:67.6}, P:{m:72.8,s2:67.7,s3:65.3} },
  12: { L:{m:75.7,s2:71.0,s3:68.6}, P:{m:74.0,s2:69.2,s3:66.7} },
  15: { L:{m:79.1,s2:74.0,s3:71.5}, P:{m:77.5,s2:72.1,s3:69.5} },
  18: { L:{m:82.3,s2:77.2,s3:74.5}, P:{m:80.7,s2:75.6,s3:72.8} },
  21: { L:{m:85.1,s2:79.9,s3:77.1}, P:{m:83.7,s2:78.2,s3:75.3} },
  24: { L:{m:87.8,s2:82.3,s3:79.4}, P:{m:86.4,s2:80.8,s3:77.8} },
  30: { L:{m:92.7,s2:86.7,s3:83.6}, P:{m:91.4,s2:85.3,s3:82.1} },
  36: { L:{m:96.1,s2:89.7,s3:86.4}, P:{m:95.1,s2:88.7,s3:85.4} },
  42: { L:{m:99.9,s2:93.0,s3:89.6}, P:{m:98.9,s2:92.0,s3:88.6} },
  48: { L:{m:103.3,s2:96.1,s3:92.6}, P:{m:102.7,s2:95.6,s3:92.0} },
  54: { L:{m:106.7,s2:99.2,s3:95.5}, P:{m:106.2,s2:98.8,s3:94.9} },
  60: { L:{m:110.0,s2:102.0,s3:98.0}, P:{m:109.4,s2:101.4,s3:97.4} },
};

function getWHORef(ageMonth, gender) {
  const keys = Object.keys(whoRef).map(Number).sort((a,b)=>a-b);
  let closest = keys[0];
  for(let k of keys) { if(k <= ageMonth) closest = k; else break; }
  return whoRef[closest][gender];
}

function calcStatus(ageMonth, gender, tinggi) {
  const ref = getWHORef(ageMonth, gender);
  if(!ref) return {status:'Tidak diketahui', zscore:null};
  const sd = (ref.m - ref.s2) / 2;
  const zscore = (tinggi - ref.m) / sd;
  let status;
  if(zscore >= -2) status = 'Normal';
  else if(zscore >= -3) status = 'Risiko Stunting';
  else status = 'Stunting';
  return {status, zscore: zscore.toFixed(2), ref};
}

// === SECTIONS ===
function showSection(id) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.getElementById('sec-' + id).classList.add('active');
  document.querySelectorAll('nav button').forEach((b,i) => b.classList.remove('active'));
  const map = {dashboard:0, data:1, panduan:2};
  document.querySelectorAll('nav button')[map[id]].classList.add('active');
  if(id==='dashboard') updateDashboard();
  if(id==='data') renderTable();
}

// === DASHBOARD ===

// === TABLE ===
function renderTable() {
  const q = document.getElementById('search-input').value.toLowerCase();
  const fs = document.getElementById('filter-status').value;
  let data = children.filter(c => {
    const matchQ = c.nama.toLowerCase().includes(q);
    const matchS = !fs || c.status === fs;
    return matchQ && matchS;
  });
  const cont = document.getElementById('table-container');
  if(data.length === 0) {
    cont.innerHTML = '<div class="empty-state"><div style="font-size:2rem;">👶</div><p>Tidak ada data ditemukan.</p></div>';
    return;
  }
  let rows = data.map((c,i) => {
    const orig = children.indexOf(c);
    const badgeStatus = c.status === 'Normal' ? 'badge-normal' : c.status === 'Risiko Stunting' ? 'badge-risiko' : 'badge-stunting';
    const badgeGender = c.gender === 'L' ? 'badge-l' : 'badge-p';
    return `<tr>
      <td><strong>${c.nama}</strong></td>
      <td>${c.umur} bln</td>
      <td><span class="badge ${badgeGender}">${c.gender === 'L' ? 'Laki-laki' : 'Perempuan'}</span></td>
      <td>${c.tinggi} cm</td>
      <td>${c.berat} kg</td>
      <td><span class="badge ${badgeStatus}">${c.status}</span></td>
      <td>${c.zscore ?? '-'}</td>
      <td style="white-space:nowrap;">
        <button class="btn-edit" onclick="openEdit(${orig})">Edit</button>
        <button class="btn-danger" onclick="deleteData(${orig})">Hapus</button>
      </td>
    </tr>`;
  }).join('');
  cont.innerHTML = `<table>
    <thead><tr>
      <th>Nama</th><th>Usia</th><th>JK</th><th>Tinggi</th><th>Berat</th><th>Status</th><th>Z-score</th><th>Aksi</th>
    </tr></thead>
    <tbody>${rows}</tbody>
  </table>`;
}


// === MODAL ===
function openModal() {
  editId = null;
  document.getElementById('modal-title').textContent = 'Tambah Data Anak';
  document.getElementById('f-nama').value = '';
  document.getElementById('f-umur').value = '';
  document.getElementById('f-gender').value = '';
  document.getElementById('f-tinggi').value = '';
  document.getElementById('f-berat').value = '';
  document.getElementById('result-box').style.display = 'none';
  document.getElementById('modal-overlay').classList.add('open');
}

function openEdit(idx) {
  const c = children[idx];
  editId = idx;
  document.getElementById('modal-title').textContent = 'Edit Data Anak';
  document.getElementById('f-nama').value = c.nama;
  document.getElementById('f-umur').value = c.umur;
  document.getElementById('f-gender').value = c.gender;
  document.getElementById('f-tinggi').value = c.tinggi;
  document.getElementById('f-berat').value = c.berat;
  document.getElementById('result-box').style.display = 'none';
  document.getElementById('modal-overlay').classList.add('open');
}

function closeModal() {
  document.getElementById('modal-overlay').classList.remove('open');
}

function closeModalOutside(e) {
  if(e.target === document.getElementById('modal-overlay')) closeModal();
}

function hitungStatus() {
  const umur = parseInt(document.getElementById('f-umur').value);
  const gender = document.getElementById('f-gender').value;
  const tinggi = parseFloat(document.getElementById('f-tinggi').value);
  if(isNaN(umur) || !gender || isNaN(tinggi)) {
    alert('Isi usia, jenis kelamin, dan tinggi badan terlebih dahulu.');
    return;
  }
  const {status, zscore, ref} = calcStatus(umur, gender, tinggi);
  const colors = {Normal:'var(--green-50)',  'Risiko Stunting':'var(--amber-50)', Stunting:'var(--red-50)'};
  const textc  = {Normal:'var(--green-800)', 'Risiko Stunting':'var(--amber-600)', Stunting:'var(--red-600)'};
  const box = document.getElementById('result-display');
  box.style.background = colors[status];
  box.style.color = textc[status];
  box.innerHTML = `<strong>Status: ${status}</strong><br>Z-score HAZ: ${zscore}<br>Tinggi median WHO (usia ${umur} bln, ${gender==='L'?'L':'P'}): ${ref?.m} cm<br>Batas -2SD: ${ref?.s2} cm`;
  document.getElementById('result-box').style.display = 'block';
}

function saveData() {
  const nama = document.getElementById('f-nama').value.trim();
  const umur = parseInt(document.getElementById('f-umur').value);
  const gender = document.getElementById('f-gender').value;
  const tinggi = parseFloat(document.getElementById('f-tinggi').value);
  const berat = parseFloat(document.getElementById('f-berat').value);
  if(!nama || isNaN(umur) || !gender || isNaN(tinggi) || isNaN(berat)) {
    alert('Harap isi semua field dengan benar.');
    return;
  }
  const {status, zscore} = calcStatus(umur, gender, tinggi);
  const record = {nama, umur, gender, tinggi, berat, status, zscore};
  if(editId !== null) {
    children[editId] = record;
    showToast('Data berhasil diperbarui ✓');
  } else {
    children.push(record);
    showToast('Data berhasil disimpan ✓');
  }
  localStorage.setItem('sigizi-children', JSON.stringify(children));
  closeModal();
  renderTable();
  updateDashboard();
}

function deleteData(idx) {
  if(!confirm(`Hapus data ${children[idx].nama}?`)) return;
  children.splice(idx, 1);
  localStorage.setItem('sigizi-children', JSON.stringify(children));
  renderTable();
  updateDashboard();
  showToast('Data dihapus.');
}

// === TOAST ===
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2500);
}
// ===============================
// Hamburger Menu
// ===============================

const menuToggle = document.getElementById("menuToggle");
const mobileMenu = document.getElementById("mobileMenu");
const overlay = document.getElementById("menuOverlay");
const closeMenu = document.getElementById("closeMenu");

menuToggle.addEventListener("click", function () {

    mobileMenu.classList.toggle("active");
    overlay.classList.toggle("active");

});

closeMenu.addEventListener("click", closeSidebar);
overlay.addEventListener("click", closeSidebar);

function closeSidebar() {
    mobileMenu.classList.remove("active");
    overlay.classList.remove("active");
}