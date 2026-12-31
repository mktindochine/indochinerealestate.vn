{
const $ = s => document.querySelector('.idc ' + s);
const L = window.IDC_I18N || {};
const dec = L.dec ?? ',';
/* Tòa nhà: ô sáng = % được hấp thụ */
const tLabels = L.towers || ['Quý III/2025', 'Nửa đầu 2026', 'Quý III/2026', 'Quý IV/2026'];
$('#towers').innerHTML = [[tLabels[0], 76.6], [tLabels[1], 58], [tLabels[2], 39.3], [tLabels[3], 33]].map(([n, v], t) => {
  let w = ''; for (let i = 0; i < 100; i++) w += `<rect x="${12 + i % 10 * 13.4}" y="${286 - Math.floor(i / 10) * 25}" width="9" height="16" fill="${i < Math.round(v) ? '#F6D592' : '#183F6B'}"/>`;
  const top = ['M22 44V22h60V8h26v36z', 'M8 44L76 12l66 32z', 'M8 44V26h100v18zM56 26V2h3v24z', 'M30 44V14h84v30z'][t];
  return `<div class="tw${t === 3 ? ' on' : ''}"><b>${String(v).replace('.', dec)}%</b><svg viewBox="0 0 172 318" aria-hidden="true"><path d="M150 44l22 14v260h-22z" fill="#081B34"/><path d="${top}" fill="#1B4675"/><path d="M4 44h146v274H4z" fill="#123764"/>${w}</svg><span>${n}</span></div>`; }).join('');
/* Tồn kho: mỗi hình 5.000 căn; hình vàng là mức tăng */
$('#stock').innerHTML = Array.from({ length: 27 }, (_, i) => `<svg viewBox="0 0 20 22" class="${i < 20 ? '' : 'g'}"><path d="M1 22V9l9-8 9 8v13z"/></svg>`).join('');
/* Bản đồ */
const isl = L.islands || ['QĐ. Hoàng Sa', 'QĐ. Trường Sa'];
const m = $('#map'); m.setAttribute('viewBox', '-10 -10 920 1060');
m.innerHTML = VN.p.map(p => `<path class="${p.r}" d="${p.d}" fill-rule="evenodd"><title>${p.n}</title></path>`).join('') + Object.values(VN.pts).flat().map(p => `<circle class="isl" cx="${p.x}" cy="${p.y}" r="3.4"/>`).join('') + `<text x="760" y="550" text-anchor="end">${isl[0]}</text><text x="905" y="765" text-anchor="end">${isl[1]}</text>`;
/* Hạ tầng: 1 đồng ý chủ trương, 2 khởi công, 3 thi công, 4 khai thác */
const I = L.infra || [['Vành đai 3 TP.HCM', '76 km, đã khai thác 17 km', 4, ['vd3', 'vd3b']], ['Cao tốc Biên Hòa – Vũng Tàu', 'Dự kiến khai thác từ 31/12', 3, ['bhvt2']], ['Vành đai 4 vùng Thủ đô', '113,5 km, đích 10/2027', 3, ['vd4']], ['Sân bay Long Thành', 'Đề xuất lùi đến 10/2027', 3, ['longthanh']], ['5 tuyến metro Hà Nội', '303,5 km, đích 2030', 2, ['metrohn', 'dntt']], ['Metro số 2 TP.HCM', '11,3 km', 2, ['vietstock']], ['Bến cảng Liên Chiểu', 'Hơn 45.000 tỷ đồng', 2, ['lienchieu']]];
const S = L.stages || ['Chủ trương', 'Khởi công', 'Thi công', 'Khai thác'];
const partial = L.partial || 'Khai thác một phần';
$('#infra').innerHTML = `<div class="ir hd"><span></span><div class="st">${S.map(x => `<span>${x}</span>`).join('')}</div></div>` + I.map(x => `<div class="ir"><p><b>${x[0]}</b>${x[1]} ${x[3].map(k => `<a class="r" data-s="${k}"></a>`).join('')}</p><div class="st trk" role="img" aria-label="${x[2] === 4 ? partial : S[x[2] - 1]}">${S.map((_, j) => `<i class="${j < x[2] ? 'on' : ''}${j === x[2] - 1 ? ' now' : ''}"></i>`).join('')}</div></div>`).join('');
/* 100 doanh nghiệp */
$('#dots').innerHTML = Array.from({ length: 100 }, (_, i) => `<svg viewBox="0 0 20 22" class="${i < 68 ? 'd' : 'b'}"><path d="M2 21V9l8-7 8 7v12z"/></svg>`).join('');
/* Chú thích nguồn */
const K = Object.keys(SRC);
const srcPrefix = L.sourcePrefix || 'Nguồn: ';
document.querySelectorAll('.idc .r').forEach(a => { const x = SRC[a.dataset.s]; a.textContent = K.indexOf(a.dataset.s) + 1; a.href = x[3]; a.target = '_blank'; a.rel = 'noopener'; a.title = `${x[0]} (${x[1]}, ${x[2]})`; a.setAttribute('aria-label', srcPrefix + a.title); });
const copyBtn = $('#copy');
if (copyBtn) copyBtn.onclick = async e => { const b = e.currentTarget; try { await navigator.clipboard.writeText(SITE_URL || location.href); b.textContent = L.copied || 'Đã sao chép'; } catch { b.textContent = L.copyErr || 'Trình duyệt không cho sao chép'; } setTimeout(() => b.textContent = L.copy || 'Sao chép đường dẫn', 2200); };
}
