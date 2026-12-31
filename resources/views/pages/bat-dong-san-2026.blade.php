@extends('layout.index')

@section('title')Tổng kết bất động sản Việt Nam 2026 | INDOCHINE
@endsection
@section('description')Bất động sản Việt Nam 2026 qua một infographic: sức mua, lãi suất, giá nhà, 12 dấu mốc, bản đồ ba miền và các mốc cần theo dõi năm 2027.
@endsection
@section('robots')index, follow
@endsection
@section('url'){{ url('bat-dong-san-2026') }}@endsection
@section('img'){{ asset('tong-ket-bat-dong-san-2026/img/og.jpg') }}@endsection

@section('css')
<link rel="stylesheet" href="tong-ket-bat-dong-san-2026/style.css?v=1">
<link rel="stylesheet" href="tong-ket-bat-dong-san-2026/site.css?v=1">
@endsection

@section('content')
<article class="idc">

<header class="hero">
  <img src="tong-ket-bat-dong-san-2026/img/hero.jpg" alt="Khu cao tầng ven sông Sài Gòn lúc chạng vạng" width="1447" height="815">
  <div class="ttl"><h1>Tổng kết các sự kiện bất động sản nổi bật năm 2026</h1>
    <div class="by"><span>INDOCHINE tổng hợp, cập nhật 31/12/2026</span><button id="copy">Sao chép đường dẫn</button></div></div>
</header>

<section class="nums"><h2>Bốn điểm sáng</h2><ul>
  <li><b>9,01%</b><span>GDP 9 tháng, cùng kỳ 2025 là 7,8%&nbsp;<a class="r" data-s="gdp"></a></span></li>
  <li><b>58,11</b><em>tỷ USD</em><span>FDI đăng ký 11 tháng, tăng 72,5%&nbsp;<a class="r" data-s="fdi"></a></span></li>
  <li><b>74.861</b><em>căn</em><span>nhà ở xã hội và nhà cho thuê hoàn thành&nbsp;<a class="r" data-s="danviet"></a></span></li>
  <li><b>3.783</b><em>dự án</em><span>tồn đọng đã xử lý, trên tổng 5.003&nbsp;<a class="r" data-s="bxd"></a></span></li></ul></section>

<section class="buy"><div class="bh"><h2>Cứ 100 căn mở bán cuối năm, 33 căn có người mua</h2><p>Mỗi ô cửa sáng là 1% nguồn cung mới được hấp thụ&nbsp;<a class="r" data-s="bxd"></a><a class="r" data-s="bacninh"></a></p></div>
  <div id="towers" role="img" aria-label="Tỷ lệ hấp thụ: quý III/2025 76,6%, nửa đầu 2026 58%, quý III/2026 39,3%, quý IV/2026 33%"></div></section>

<section><h2>Vì sao thị trường chậm lại?</h2><div class="why">
  <div><h3>Lãi vay tăng</h3><b class="big">13–15%</b><p>lãi vay mua nhà mỗi năm sau ưu đãi&nbsp;<a class="r" data-s="vietstock"></a><a class="r" data-s="cbre"></a></p>
    <ul class="rg"><li><span>2025</span><i><u style="left:0;width:53%" class="lt"></u></i><b>6–8%</b></li><li><span>2026</span><i><u style="left:0;width:100%"></u></i><b>13–15%</b></li></ul></div>
  <div><h3>Giá giảm</h3><b class="big">5–20%</b><p>mức giảm trong năm, theo Bộ Xây dựng&nbsp;<a class="r" data-s="danviet"></a><a class="r" data-s="dntt"></a></p>
    <ul class="rg"><li><span>Chung cư</span><i><u style="left:20%;width:40%"></u></i><b>5–15%</b></li><li><span>Nhà riêng lẻ</span><i><u style="left:40%;width:40%"></u></i><b>10–20%</b></li><li><span>Đất nền</span><i><u style="left:40%;width:40%"></u></i><b>10–20%</b></li></ul></div>
  <div><h3>Hàng tồn nhiều hơn</h3><b class="big">+37,4%</b><p>lên 137.404 căn, nền tại 32 địa phương, 11 tháng&nbsp;<a class="r" data-s="danviet"></a></p>
    <div id="stock" role="img" aria-label="Mỗi hình khoảng 5.000 căn, nền; hình đậm là phần tăng thêm"></div><small>Mỗi hình khoảng 5.000 căn, nền. Hình vàng là phần tăng thêm.</small></div>
</div></section>

<section class="mile12"><h2>12 dấu mốc trong năm</h2><ol>
<li class=""><time>06/01</time><b>10–50%</b><span>giá khởi điểm phải đặt trước khi đấu giá đất ở&nbsp;<a class="r" data-s="danviet"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/metro.jpg" alt="" width="800" height="430"><time>15/01</time><b>11,3 km</b><span>TP.HCM khởi công metro số 2&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="bl"><time>24/04</time><b>Nghị quyết 29</b><span>mở lối cho hơn 5.000 dự án tồn đọng&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="nv"><time>25/04</time><b>45.000 tỷ</b><span>Đà Nẵng khởi công bến cảng Liên Chiểu&nbsp;<a class="r" data-s="lienchieu"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/hanoi.jpg" alt="" width="800" height="430"><time>13/05</time><b>100 năm</b><span>tầm nhìn quy hoạch Hà Nội được duyệt&nbsp;<a class="r" data-s="dntt"></a></span></li>
<li class=""><time>22/06</time><b>303,5 km</b><span>Hà Nội khởi công 5 tuyến metro&nbsp;<a class="r" data-s="metrohn"></a></span></li>
<li class=""><time>01/07</time><b>183 ngày</b><span>sở hữu nhà ở duy nhất để được miễn thuế khi bán&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="bl"><time>15/09</time><b>30.857 tỷ</b><span>VinFast ký mua Bất động sản Ngọc Hồi&nbsp;<a class="r" data-s="danviet"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/thuthiem.jpg" alt="" width="800" height="430"><time>31/10</time><b>5 cực</b><span>động lực trong quy hoạch mới của TP.HCM&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="nv"><time>21/11</time><b>3 luật</b><span>Đất đai, Nhà ở, Kinh doanh BĐS được sửa đổi&nbsp;<a class="r" data-s="luatdat"></a><a class="r" data-s="dntt"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/longthanh.jpg" alt="" width="800" height="430"><time>18/12</time><b>10/2027</b><span>mốc mới được đề xuất cho sân bay Long Thành&nbsp;<a class="r" data-s="longthanh"></a></span></li>
<li class=""><time>28/12</time><b>17 km</b><span>Vành đai 3 TP.HCM bắt đầu khai thác&nbsp;<a class="r" data-s="vd3"></a></span></li>
</ol></section>

<section class="regions"><div class="mp"><h2>Ba miền, ba nhịp</h2><p>Giá căn hộ và nguồn cung nhà ở mới, quý III/2026&nbsp;<a class="r" data-s="danang1"></a></p>
  <svg id="map" role="img" aria-label="Bản đồ Việt Nam chia ba miền, có quần đảo Hoàng Sa và Trường Sa"></svg></div>
  <div class="reg">
  <div class="n"><img src="tong-ket-bat-dong-san-2026/img/hanoi.jpg" alt="Cầu Nhật Tân và nội đô Hà Nội" width="800" height="494"><div><h3>Miền Bắc</h3><p>Căn hộ thứ cấp Hà Nội&nbsp;<a class="r" data-s="cbre"></a></p><b>60 triệu/m²</b><span>Giảm 8% theo năm</span></div></div>
  <div class="c"><img src="tong-ket-bat-dong-san-2026/img/danang.jpg" alt="Bờ sông Hàn, Đà Nẵng về đêm" width="800" height="494"><div><h3>Miền Trung</h3><p>Căn hộ Đà Nẵng, bình quân&nbsp;<a class="r" data-s="danang1"></a></p><b>68,9 triệu/m²</b><span>Đi ngang theo quý</span></div></div>
  <div class="s"><img src="tong-ket-bat-dong-san-2026/img/hcm.jpg" alt="Landmark 81 và cầu Sài Gòn lúc hoàng hôn" width="800" height="494"><div><h3>Miền Nam</h3><p>Căn hộ thứ cấp TP.HCM&nbsp;<a class="r" data-s="cbre"></a></p><b>60 triệu/m²</b><span>Giảm 4% theo quý</span></div></div>
  <h3 class="shh">Tỷ trọng nguồn cung mới cả nước</h3>
  <div class="share"><div class="n" style="flex:38"><b>38%</b>Bắc</div><div class="c" style="flex:29.6"><b>29,6%</b>Trung</div><div class="s" style="flex:32.4"><b>32,4%</b>Nam</div></div></div></section>

<section class="infra"><h2>Hạ tầng đang ở đâu?</h2><div id="infra"></div></section>

<section class="next"><div class="n1"><div><h2>2027: nhiều lực đẩy cho thị trường ấm lên</h2>
    <b class="huge">68%</b><p>người được khảo sát kỳ vọng thị trường năm 2027 ấm dần hoặc sôi động hơn&nbsp;<a class="r" data-s="vtv"></a></p></div>
  <div><div id="dots" aria-hidden="true"></div><ul class="key"><li><b>74%</b>tại TP.HCM</li><li><b>60%</b>tại Hà Nội</li><li><b>63%</b>cho rằng hiện là lúc thuận lợi để mua</li></ul></div></div>
<div class="sig">
<div class="sg"><h3>Vay mua nhà dễ thở hơn</h3><ul><li><b>1,5–2%</b><em>mỗi năm</em><span>Mức giảm phổ biến ở các gói vay ưu đãi cuối năm 2026&nbsp;<a class="r" data-s="vayha"></a></span></li><li><b>3,99%</b><em>một năm</em><span>Lãi ưu đãi khởi điểm thấp nhất, cho người từ 30 tuổi trở xuống&nbsp;<a class="r" data-s="vay399"></a></span></li><li><b>Qua đỉnh</b><span>Lãi suất cơ bản đã chạm đỉnh, có thể ổn định hoặc giảm nhẹ, theo TS. Cấn Văn Lực&nbsp;<a class="r" data-s="tnck"></a></span></li></ul></div>
<div class="sg"><h3>Người mua đang trở lại</h3><ul><li><b>Gấp đôi</b><span>Giao dịch quý IV/2026 so với quý III, khoảng 25.000 sản phẩm, VARS dự báo&nbsp;<a class="r" data-s="vars25"></a></span></li><li><b>+23%</b><span>Giao dịch căn hộ thứ cấp Hà Nội tháng 10 so với tháng 9, theo One Mount&nbsp;<a class="r" data-s="onemount"></a></span></li><li><b>78%</b><span>Người định mua sẵn sàng ra vùng ven nếu hạ tầng kết nối tốt&nbsp;<a class="r" data-s="cafef74"></a></span></li></ul></div>
<div class="sg"><h3>Giá mềm hơn, giá thuê vững</h3><ul><li><b>Gần −14%</b><span>Giá rao bán căn hộ cả nước quý IV/2026 so với đầu năm&nbsp;<a class="r" data-s="thue"></a></span></li><li><b>+7%</b><span>Giá rao thuê chung cư TP.HCM quý III/2026 so với quý trước&nbsp;<a class="r" data-s="thue7"></a></span></li><li><b>82.000</b><em>căn</em><span>Số căn hộ mở bán mới năm 2027 tại Hà Nội và TP.HCM theo dự báo của CBRE, người mua có thêm lựa chọn&nbsp;<a class="r" data-s="cbre27"></a></span></li></ul></div>
<div class="sg"><h3>Dòng vốn lớn đổ vào</h3><ul><li><b>8,22</b><em>triệu tỷ đồng</em><span>Đầu tư công dự kiến 2026–2030, gấp 2,86 lần giai đoạn trước&nbsp;<a class="r" data-s="dtc"></a></span></li><li><b>7,38</b><em>tỷ USD</em><span>FDI cấp mới và tăng thêm vào bất động sản 11 tháng, đứng thứ hai các ngành&nbsp;<a class="r" data-s="fdi"></a></span></li><li><b>+31,3%</b><span>Kiều hối về TP.HCM quý IV/2026 so với cùng kỳ, khoảng 3,12 tỷ USD&nbsp;<a class="r" data-s="kieuhoi"></a></span></li></ul></div>
<div class="sg"><h3>Kinh tế và luật tạo nền</h3><ul><li><b>10%</b><em>trở lên</em><span>Mục tiêu tăng trưởng GDP 2027 Quốc hội giao&nbsp;<a class="r" data-s="gdp27"></a></span></li><li><b>5%</b><span>Mức đặt cọc tối đa từ 01/07/2027, người mua được bảo vệ tốt hơn&nbsp;<a class="r" data-s="coc"></a></span></li><li><b>176.000</b><em>căn</em><span>Mục tiêu tối thiểu về nhà ở xã hội hoàn thành trong năm 2027&nbsp;<a class="r" data-s="noxh"></a></span></li></ul></div>
</div>
  <ol class="mile"><li><b>Quý II</b><span>Sân bay Gia Bình dự kiến đưa vào khai thác các công trình phục vụ APEC 2027&nbsp;<a class="r" data-s="giabinh"></a></span></li><li><b>01/07</b><span>Ba luật mới có hiệu lực&nbsp;<a class="r" data-s="luatdat"></a><a class="r" data-s="dntt"></a></span></li><li><b>Nửa cuối năm</b><span>Cơ hội phục hồi rõ hơn khi lãi vay hạ nhiệt, theo SHS&nbsp;<a class="r" data-s="vov"></a></span></li><li><b>Tháng 10</b><span>Mục tiêu thông tuyến Vành đai 4 vùng Thủ đô&nbsp;<a class="r" data-s="vd4"></a>, mốc đề xuất mở sân bay Long Thành&nbsp;<a class="r" data-s="longthanh"></a></span></li></ol>
  <p class="cond"><b>Lưu ý khi xuống tiền:</b> lãi vay sau ưu đãi vẫn ở mức 13–15% một năm&nbsp;<a class="r" data-s="vietstock"></a><a class="r" data-s="cbre"></a>. Trong 100 doanh nghiệp được hỏi, 22 dự báo phục hồi từ nửa cuối năm, 52 dự báo đi ngang, 26 dự báo suy yếu&nbsp;<a class="r" data-s="khaosat"></a>. MBS cho rằng thanh khoản chưa thể phục hồi trong năm 2027&nbsp;<a class="r" data-s="mbs"></a>.</p></section>

<section class="prj"><h2>DỰ ÁN BẤT ĐỘNG SẢN NỔI BẬT CỦA NĂM</h2>
<h3 class="mien n"><b>Miền Bắc</b></h3>
<ul class="p8">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-gamuda.jpg" width="760" height="460" alt="Phối cảnh dự án Gamuda Central Park"><div><h4><a href="https://indochinerealestate.vn/chung-cu/gamuda-central-park">Gamuda Central Park</a></h4><p>Yên Sở, Hà Nội</p></div></div><p class="pn"><b>2.605</b> căn hộ</p><p class="pf">3 tháp 40 tầng</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-lalalay.jpg" width="760" height="460" alt="Phối cảnh dự án Lalalay Residences"><div><h4><a href="https://indochinerealestate.vn/du-an/lalalay-residences">Lalalay Residences</a></h4><p>Hoài Đức, Hà Nội</p></div></div><p class="pn"><b>1.492</b> căn hộ</p><p class="pf">4 tháp 20 tầng</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-solera.jpg" width="760" height="460" alt="Phối cảnh dự án Hinode Solera"><div><h4><a href="https://indochinerealestate.vn/du-an/hinode-solera">Hinode Solera</a></h4><p>28A Phạm Hùng, Hà Nội</p></div></div><p class="pn"><b>300</b> căn hộ</p><p class="pf">Khối đế 5 tầng</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-flamevine.jpg" width="760" height="460" alt="Phối cảnh dự án The Flame Vine"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-flame-vine-hinode-royal-park">The Flame Vine</a></h4><p>Hoài Đức, Hà Nội</p></div></div><p class="pn"><b>1.380</b> căn hộ</p><p class="pf">4 tháp 35 tầng, Hinode Royal Park</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-parkland.jpg" width="760" height="460" alt="Phối cảnh dự án The Parkland"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-parkland-imperia-ocean-city">The Parkland</a></h4><p>Văn Giang, Hưng Yên</p></div></div><p class="pn"><b>5.600</b> căn hộ</p><p class="pf">9 tòa, Ocean Park 2</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-kingpark.jpg" width="760" height="460" alt="Phối cảnh dự án Vinhomes King Park"><div><h4><a href="https://indochinerealestate.vn/du-an/vinhomes-king-park">Vinhomes King Park</a></h4><p>Kinh Bắc, Bắc Ninh</p></div></div><p class="pn"><b>268,8 ha</b> </p><p class="pf">4.222 căn thấp tầng, sân golf 90 ha</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-starlake.jpg" width="760" height="460" alt="Phối cảnh dự án Starlake The Prime"><div><h4><a href="https://indochinerealestate.vn/du-an/star-lake">Starlake The Prime</a></h4><p>Tây Hồ Tây, Hà Nội</p></div></div><p class="pn"><b>656</b> căn hộ</p><p class="pf">4 tháp 23 tầng</p></li>
<li><div class="ph"><svg viewBox="0 0 76 57" preserveAspectRatio="xMidYMax slice" role="img" aria-label="Hình minh họa, chưa có ảnh dự án"><path d="M0 0h76v57H0z" fill="#28649A"/><path d="M4 57V30h12v27M60 57V26h12v31" fill="#1D5282"/><path d="M14 57V16h13v41M32 57V8h13v49M50 57V20h12v37" fill="#7FA6CB"/><path d="M27 57V16l3 2v39M45 57V8l3 2v47" fill="#123B65"/></svg><div><h4>Heritage West Lake</h4><p>Lạc Long Quân, Hà Nội</p></div></div><p class="pn"><b>375</b> căn</p><p class="pf">3 tháp 25 tầng, căn hộ và văn phòng</p></li>
</ul>
<h3 class="mien c"><b>Miền Trung</b></h3>
<ul class="p5">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-mriverside.jpg" width="760" height="460" alt="Phối cảnh dự án M Riverside Danang"><div><h4><a href="https://indochinerealestate.vn/du-an/m-riverside-danang">M Riverside Danang</a></h4><p>Đường 2/9, Đà Nẵng</p></div></div><p class="pn"><b>312</b> căn hộ</p><p class="pf">Tháp 25 tầng bên sông Hàn</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-meridian.jpg" width="760" height="460" alt="Phối cảnh dự án The Meridian Danang"><div><h4><a href="https://indochinerealestate.vn/du-an/the-meridian-da-nang">The Meridian Danang</a></h4><p>Hòa Cường, Đà Nẵng</p></div></div><p class="pn"><b>518</b> căn hộ</p><p class="pf">2 tháp 25 tầng, cạnh cầu Tuyên Sơn</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-legend.jpg" width="760" height="460" alt="Phối cảnh dự án The Legend"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-legend-city-da-nang">The Legend</a></h4><p>Sơn Trà, Đà Nẵng</p></div></div><p class="pn"><b>1,12 ha</b> </p><p class="pf">Căn hộ và khách sạn, đầu cầu Rồng</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-capital.jpg" width="760" height="460" alt="Phối cảnh dự án Capital Square"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-capital-square">Capital Square</a></h4><p>Sơn Trà, Đà Nẵng</p></div></div><p class="pn"><b>3.391</b> căn hộ</p><p class="pf">14 tòa, 6,1 ha ven sông Hàn</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-newtown.jpg" width="760" height="460" alt="Phối cảnh dự án Newtown Diamond"><div><h4><a href="https://indochinerealestate.vn/du-an/newtown-diamond">Newtown Diamond</a></h4><p>Ngũ Hành Sơn, Đà Nẵng</p></div></div><p class="pn"><b>1.733</b> căn hộ</p><p class="pf">3 tháp 36 tầng</p></li>
</ul>
<h3 class="mien s"><b>Miền Nam</b></h3>
<ul class="p6">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-elite.jpg" width="760" height="460" alt="Phối cảnh dự án Happy One Elite"><div><h4><a href="https://indochinerealestate.vn/chung-cu/happy-one-elite">Happy One Elite</a></h4><p>Tam Bình, TP.HCM</p></div></div><p class="pn"><b>784</b> sản phẩm</p><p class="pf">2 tháp 25 tầng, 39 tiện ích</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-prive.jpg" width="760" height="460" alt="Phối cảnh dự án The Privé"><div><h4><a href="https://indochinerealestate.vn/du-an/the-prive-q2">The Privé</a></h4><p>An Phú, TP.HCM</p></div></div><p class="pn"><b>3.175</b> căn hộ</p><p class="pf">12 tháp 33–35 tầng, 6,7 ha</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-ava.jpg" width="760" height="460" alt="Phối cảnh dự án AVA Center"><div><h4><a href="https://indochinerealestate.vn/du-an/ava-center">AVA Center</a></h4><p>Thuận Giao, TP.HCM</p></div></div><p class="pn"><b>40 tầng</b> </p><p class="pf">Căn hộ và officetel</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-norton.jpg" width="760" height="460" alt="Phối cảnh dự án Norton Park"><div><h4><a href="https://indochinerealestate.vn/du-an/norton-park">Norton Park</a></h4><p>Thuận Giao, TP.HCM</p></div></div><p class="pn"><b>1.286</b> sản phẩm</p><p class="pf">7,9 ha, mật độ xây dựng 20%</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-wincity.jpg" width="760" height="460" alt="Phối cảnh dự án The Win City"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-win-city">The Win City</a></h4><p>Đức Hòa, Tây Ninh</p></div></div><p class="pn"><b>6.000</b> căn hộ (khoảng)</p><p class="pf">18 tháp, 13,18 ha</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-globalcity.jpg" width="760" height="460" alt="Phối cảnh dự án The Global City"><div><h4>The Global City</h4><p>An Phú, TP.HCM</p></div></div><p class="pn"><b>117,4 ha</b> </p><p class="pf">Khu đô thị cao tầng và thấp tầng</p></li>
</ul>
</section>

<footer>
  <p>Nội dung tổng hợp từ nguồn công khai và báo cáo thị trường, phục vụ mục đích tham khảo, không phải lời khuyên đầu tư. Số liệu giá của Hà Nội, TP.HCM (CBRE) và Đà Nẵng (VARS) dùng phương pháp khác nhau, không nên so trực tiếp.</p>
  <p>Ảnh minh họa, đã cắt cúp, từ Wikimedia Commons: <a href="https://commons.wikimedia.org/wiki/File:Saigon_at_Blue_Hour.jpg">Radek Kucharski</a> (CC BY 2.0), <a href="https://commons.wikimedia.org/wiki/File:Hanoi_Skyline_-_NKS.jpg">NKSTTSSHNVN</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/wiki/File:Bright_Da_Nang_skyline_(Unsplash).jpg">Ngo Tung</a> (CC0), <a href="https://commons.wikimedia.org/wiki/File:Ho_Chi_Minh_City_panorama_2019.jpg">Lê Minh Phát</a> (CC BY 2.0), <a href="https://commons.wikimedia.org/wiki/File:Nh%E1%BA%ADt_T%C3%A2n_Bridge_at_dusk_(3358841).jpg">Quangpraha</a> (phạm vi công cộng), <a href="https://commons.wikimedia.org/wiki/File:L110_BenThanh_Binh_Thai_Station_Railway_Front_(20250211).png">Kateru Zakuro</a> (CC BY 4.0, tuyến metro số 1), <a href="https://commons.wikimedia.org/wiki/File:Dji-0031-2479-7509-26233946999421542541397.jpg">Hehebisbis</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/wiki/File:Vietnam_-_panoramio_(244).jpg">Андрей Бобровский</a> (CC BY 3.0, Thủ Thiêm năm 2015).</p>
  <p>Ranh giới bản đồ: <a href="https://vnsdi.mae.gov.vn/">Cục Đo đạc, Bản đồ và Thông tin địa lý Việt Nam</a> qua <a href="https://data.humdata.org/dataset/cod-ab-vnm">HDX COD-AB</a>, 18/02/2026, <a href="https://creativecommons.org/licenses/by/3.0/igo/">CC BY 3.0 IGO</a>, đã giản lược. Bản đồ minh họa, không dùng để xác định mốc giới.</p>
</footer>
</article>
<!-- KẾT THÚC NỘI DUNG TRANG CON -->
@endsection

@section('js')
<script src="tong-ket-bat-dong-san-2026/data.js"></script>
<script src="tong-ket-bat-dong-san-2026/map.js"></script>
<script src="tong-ket-bat-dong-san-2026/app.js"></script>
@endsection