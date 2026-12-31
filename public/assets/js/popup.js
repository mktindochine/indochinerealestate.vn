document.querySelectorAll('.click_popup').forEach(el => {
    el.addEventListener('click', function () {
        document.getElementById('popup-banggia').style.display = 'flex';
    });
});

var _cp = document.querySelector('.close-popup');
if (_cp) _cp.addEventListener('click', function () {
    document.getElementById('popup-banggia').style.display = 'none';
});

// Tắt popup khi click ra ngoài
document.getElementById('popup-banggia').addEventListener('click', function(e) {
    if (e.target === this) {
        this.style.display = 'none';
    }
});

