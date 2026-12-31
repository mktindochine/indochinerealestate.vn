@extends('layout.index')

@section('title')2026 베트남 부동산 연말 결산 | INDOCHINE
@endsection
@section('description')인포그래픽으로 보는 2026 베트남 부동산: 구매력, 금리, 가격, 12대 이정표, 3대 권역 지도 및 2027년 전망.
@endsection
@section('robots')index, follow
@endsection
@section('url'){{ locale_url('bat-dong-san-2026') }}@endsection
@section('img'){{ asset('tong-ket-bat-dong-san-2026/img/og.jpg') }}@endsection

@section('css')
<link rel="stylesheet" href="tong-ket-bat-dong-san-2026/style.css?v=1">
<link rel="stylesheet" href="tong-ket-bat-dong-san-2026/site.css?v=1">
@endsection

@section('content')
<article class="idc">

<header class="hero">
  <img src="tong-ket-bat-dong-san-2026/img/hero.jpg" alt="해 질 녘 사이공 강변 고층 빌딩 스카이라인" width="1447" height="815">
  <div class="ttl"><h1>2026년 베트남 부동산 주요 이슈 총결산</h1>
    <div class="by"><span>INDOCHINE 정리, 2026/12/31 업데이트</span><button id="copy">링크 복사</button></div></div>
</header>

<section class="nums"><h2>4가지 긍정 지표</h2><ul>
  <li><b>9.01%</b><span>9개월 GDP 성장률 (2025년 동기 7.8%)&nbsp;<a class="r" data-s="gdp"></a></span></li>
  <li><b>58.11</b><em>억 달러</em><span>11개월 등록 FDI, 전년 대비 72.5% 증가&nbsp;<a class="r" data-s="fdi"></a></span></li>
  <li><b>74,861</b><em>세대</em><span>사회주택 및 임대주택 완공 물량&nbsp;<a class="r" data-s="danviet"></a></span></li>
  <li><b>3,783</b><em>개 프로젝트</em><span>지연 프로젝트 해결 (총 5,003개 중)&nbsp;<a class="r" data-s="bxd"></a></span></li></ul></section>

<section class="buy"><div class="bh"><h2>연말 분양 100세대 중 33세대 계약</h2><p>불이 켜진 창문 하나는 신규 공급 1% 흡수를 의미합니다&nbsp;<a class="r" data-s="bxd"></a><a class="r" data-s="bacninh"></a></p></div>
  <div id="towers" role="img" aria-label="흡수율: 2025년 3분기 76.6%, 2026 상반기 58%, 2026년 3분기 39.3%, 2026년 4분기 33%"></div></section>

<section><h2>시장이 둔화된 이유는?</h2><div class="why">
  <div><h3>대출 금리 상승</h3><b class="big">13–15%</b><p>우대 기간 종료 후 연 주택담보대출 금리&nbsp;<a class="r" data-s="vietstock"></a><a class="r" data-s="cbre"></a></p>
    <ul class="rg"><li><span>2025</span><i><u style="left:0;width:53%" class="lt"></u></i><b>6–8%</b></li><li><span>2026</span><i><u style="left:0;width:100%"></u></i><b>13–15%</b></li></ul></div>
  <div><h3>가격 조정</h3><b class="big">5–20%</b><p>연간 하락폭 (건설부 집계)&nbsp;<a class="r" data-s="danviet"></a><a class="r" data-s="dntt"></a></p>
    <ul class="rg"><li><span>아파트</span><i><u style="left:20%;width:40%"></u></i><b>5–15%</b></li><li><span>단독주택</span><i><u style="left:40%;width:40%"></u></i><b>10–20%</b></li><li><span>토지</span><i><u style="left:40%;width:40%"></u></i><b>10–20%</b></li></ul></div>
  <div><h3>재고 증가</h3><b class="big">+37.4%</b><p>11개월간 32개 지역 137,404세대·필지로 증가&nbsp;<a class="r" data-s="danviet"></a></p>
    <div id="stock" role="img" aria-label="아이콘 1개당 약 5,000세대/필지, 금색 아이콘은 증가분"></div><small>아이콘 1개당 약 5,000세대·필지. 금색 아이콘은 증가분입니다.</small></div>
</div></section>

<section class="mile12"><h2>올해의 12대 이정표</h2><ol>
<li class=""><time>01/06</time><b>10–50%</b><span>주거용 토지 경매 시 사전 예치 보증금 비율&nbsp;<a class="r" data-s="danviet"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/metro.jpg" alt="" width="800" height="430"><time>01/15</time><b>11.3 km</b><span>호치민시 지하철 2호선 착공&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="bl"><time>04/24</time><b>결의안 29호</b><span>5,000개 이상 지연 프로젝트 해법 마련&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="nv"><time>04/25</time><b>45조 동</b><span>다낭 리엔찌에우 항만 착공&nbsp;<a class="r" data-s="lienchieu"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/hanoi.jpg" alt="" width="800" height="430"><time>05/13</time><b>100년 비전</b><span>하노이 100년 도시계획 승인&nbsp;<a class="r" data-s="dntt"></a></span></li>
<li class=""><time>06/22</time><b>303.5 km</b><span>하노이 5개 지하철 노선 착공&nbsp;<a class="r" data-s="metrohn"></a></span></li>
<li class=""><time>07/01</time><b>183일</b><span>1주택자 매도 시 비과세 적용 보유 기간&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="bl"><time>09/15</time><b>30.857조 동</b><span>빈패스트, 응옥호이 부동산 인수 계약&nbsp;<a class="r" data-s="danviet"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/thuthiem.jpg" alt="" width="800" height="430"><time>10/31</time><b>5대 성장축</b><span>호치민시 신규 도시계획의 5대 동력 거점&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="nv"><time>11/21</time><b>3대 법률</b><span>토지법·주택법·부동산사업법 개정&nbsp;<a class="r" data-s="luatdat"></a><a class="r" data-s="dntt"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/longthanh.jpg" alt="" width="800" height="430"><time>12/18</time><b>2027/10</b><span>롱탄 국제공항 신규 개항 목표 제안&nbsp;<a class="r" data-s="longthanh"></a></span></li>
<li class=""><time>12/28</time><b>17 km</b><span>호치민시 제3순환도로 부분 개통&nbsp;<a class="r" data-s="vd3"></a></span></li>
</ol></section>

<section class="regions"><div class="mp"><h2>3개 권역, 3가지 흐름</h2><p>2026년 3분기 아파트 가격 및 신규 주택 공급&nbsp;<a class="r" data-s="danang1"></a></p>
  <svg id="map" role="img" aria-label="베트남 3대 권역 지도"></svg></div>
  <div class="reg">
  <div class="n"><img src="tong-ket-bat-dong-san-2026/img/hanoi.jpg" alt="녓떤 대교와 하노이 도심" width="800" height="494"><div><h3>북부</h3><p>하노이 기존 아파트&nbsp;<a class="r" data-s="cbre"></a></p><b>6,000만 동/m²</b><span>전년 대비 8% 하락</span></div></div>
  <div class="c"><img src="tong-ket-bat-dong-san-2026/img/danang.jpg" alt="다낭 한강 야경" width="800" height="494"><div><h3>중부</h3><p>다낭 아파트 평균&nbsp;<a class="r" data-s="danang1"></a></p><b>6,890만 동/m²</b><span>전분기 대비 보합</span></div></div>
  <div class="s"><img src="tong-ket-bat-dong-san-2026/img/hcm.jpg" alt="랜드마크 81과 사이공 대교" width="800" height="494"><div><h3>남부</h3><p>호치민시 기존 아파트&nbsp;<a class="r" data-s="cbre"></a></p><b>6,000만 동/m²</b><span>전분기 대비 4% 하락</span></div></div>
  <h3 class="shh">전국 신규 공급 비중</h3>
  <div class="share"><div class="n" style="flex:38"><b>38%</b>북부</div><div class="c" style="flex:29.6"><b>29.6%</b>중부</div><div class="s" style="flex:32.4"><b>32.4%</b>남부</div></div></div></section>

<section class="infra"><h2>인프라는 어디까지 왔나?</h2><div id="infra"></div></section>

<section class="next"><div class="n1"><div><h2>2027년: 시장 회복을 이끌 다수의 동력</h2>
    <b class="huge">68%</b><p>응답자가 2027년 시장의 점진적 회복 또는 활성화를 기대&nbsp;<a class="r" data-s="vtv"></a></p></div>
  <div><div id="dots" aria-hidden="true"></div><ul class="key"><li><b>74%</b>호치민시</li><li><b>60%</b>하노이</li><li><b>63%</b>현재가 매수 적기라고 응답</li></ul></div></div>
<div class="sig">
<div class="sg"><h3>완화되는 주택 대출</h3><ul><li><b>1.5–2%</b><em>연</em><span>2026년 말 우대 대출 상품의 일반적 인하폭&nbsp;<a class="r" data-s="vayha"></a></span></li><li><b>3.99%</b><em>연</em><span>만 30세 이하 대상 최저 시작 우대금리&nbsp;<a class="r" data-s="vay399"></a></span></li><li><b>정점 통과</b><span>기준금리 정점 통과, 안정 또는 소폭 하락 전망 (껀반륵 박사)&nbsp;<a class="r" data-s="tnck"></a></span></li></ul></div>
<div class="sg"><h3>돌아오는 매수세</h3><ul><li><b>2배</b><span>VARS 전망: 2026년 4분기 거래량 3분기 대비 2배(약 25,000건)&nbsp;<a class="r" data-s="vars25"></a></span></li><li><b>+23%</b><span>One Mount: 10월 하노이 기존 아파트 거래 전월 대비 23% 증가&nbsp;<a class="r" data-s="onemount"></a></span></li><li><b>78%</b><span>교통 인프라가 양호하면 외곽 지역 매수 의향&nbsp;<a class="r" data-s="cafef74"></a></span></li></ul></div>
<div class="sg"><h3>낮아진 매매가, 견조한 임대료</h3><ul><li><b>약 −14%</b><span>2026년 4분기 전국 아파트 호가 연초 대비 하락&nbsp;<a class="r" data-s="thue"></a></span></li><li><b>+7%</b><span>2026년 3분기 호치민시 아파트 임대 호가 전분기 대비 상승&nbsp;<a class="r" data-s="thue7"></a></span></li><li><b>82,000</b><em>세대</em><span>CBRE 전망 2027년 하노이·호치민 신규 분양 물량, 선택지 확대&nbsp;<a class="r" data-s="cbre27"></a></span></li></ul></div>
<div class="sg"><h3>대규모 자본 유입</h3><ul><li><b>8.22</b><em>경 동</em><span>2026–2030년 공공투자 계획, 이전 기간 대비 2.86배&nbsp;<a class="r" data-s="dtc"></a></span></li><li><b>7.38</b><em>억 달러</em><span>11개월 부동산 신규·증액 FDI, 전체 업종 2위&nbsp;<a class="r" data-s="fdi"></a></span></li><li><b>+31.3%</b><span>2026년 4분기 호치민시 해외 송금 전년 대비 증가(약 31.2억 달러)&nbsp;<a class="r" data-s="kieuhoi"></a></span></li></ul></div>
<div class="sg"><h3>경제와 법제 기반</h3><ul><li><b>10%</b><em>이상</em><span>국회가 설정한 2027년 GDP 성장 목표&nbsp;<a class="r" data-s="gdp27"></a></span></li><li><b>5%</b><span>2027/07/01부터 계약금 상한 적용, 매수자 보호 강화&nbsp;<a class="r" data-s="coc"></a></span></li><li><b>176,000</b><em>세대</em><span>2027년 사회주택 최소 완공 목표&nbsp;<a class="r" data-s="noxh"></a></span></li></ul></div>
</div>
  <ol class="mile"><li><b>2분기</b><span>자빈 공항 APEC 2027 지원 시설 가동 예정&nbsp;<a class="r" data-s="giabinh"></a></span></li><li><b>07/01</b><span>개정 3대 법률 시행&nbsp;<a class="r" data-s="luatdat"></a><a class="r" data-s="dntt"></a></span></li><li><b>하반기</b><span>금리 안정에 따른 뚜렷한 회복 기회 (SHS 전망)&nbsp;<a class="r" data-s="vov"></a></span></li><li><b>10월</b><span>수도권 제4순환도로 개통 목표&nbsp;<a class="r" data-s="vd4"></a> 및 롱탄 공항 개항 제안 시점&nbsp;<a class="r" data-s="longthanh"></a></span></li></ol>
  <p class="cond"><b>투자 시 유의사항:</b> 우대 이후 대출금리는 여전히 연 13–15% 수준입니다&nbsp;<a class="r" data-s="vietstock"></a><a class="r" data-s="cbre"></a>. 설문 대상 100개 기업 중 22곳은 하반기 회복, 52곳은 보합, 26곳은 약세를 전망했습니다&nbsp;<a class="r" data-s="khaosat"></a>. MBS는 2027년 유동성 완전 회복은 어렵다고 보고 있습니다&nbsp;<a class="r" data-s="mbs"></a>.</p></section>

<section class="prj"><h2>올해의 주목할 부동산 프로젝트</h2>
<h3 class="mien n"><b>북부</b></h3>
<ul class="p8">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-gamuda.jpg" width="760" height="460" alt="Gamuda Central Park"><div><h4><a href="https://indochinerealestate.vn/chung-cu/gamuda-central-park">Gamuda Central Park</a></h4><p>하노이 옌서</p></div></div><p class="pn"><b>2,605</b> 세대</p><p class="pf">40층 3개 동</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-lalalay.jpg" width="760" height="460" alt="Lalalay Residences"><div><h4><a href="https://indochinerealestate.vn/du-an/lalalay-residences">Lalalay Residences</a></h4><p>하노이 호아이득</p></div></div><p class="pn"><b>1,492</b> 세대</p><p class="pf">20층 4개 동</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-solera.jpg" width="760" height="460" alt="Hinode Solera"><div><h4><a href="https://indochinerealestate.vn/du-an/hinode-solera">Hinode Solera</a></h4><p>하노이 팜흥 28A</p></div></div><p class="pn"><b>300</b> 세대</p><p class="pf">5층 상업 포디움</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-flamevine.jpg" width="760" height="460" alt="The Flame Vine"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-flame-vine-hinode-royal-park">The Flame Vine</a></h4><p>하노이 호아이득</p></div></div><p class="pn"><b>1,380</b> 세대</p><p class="pf">35층 4개 동, Hinode Royal Park</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-parkland.jpg" width="760" height="460" alt="The Parkland"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-parkland-imperia-ocean-city">The Parkland</a></h4><p>흥옌 반장</p></div></div><p class="pn"><b>5,600</b> 세대</p><p class="pf">9개 동, Ocean Park 2</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-kingpark.jpg" width="760" height="460" alt="Vinhomes King Park"><div><h4><a href="https://indochinerealestate.vn/du-an/vinhomes-king-park">Vinhomes King Park</a></h4><p>박닌 낀박</p></div></div><p class="pn"><b>268.8 ha</b></p><p class="pf">저층 4,222세대, 90ha 골프장</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-starlake.jpg" width="760" height="460" alt="Starlake The Prime"><div><h4><a href="https://indochinerealestate.vn/du-an/star-lake">Starlake The Prime</a></h4><p>하노이 서호서</p></div></div><p class="pn"><b>656</b> 세대</p><p class="pf">23층 4개 동</p></li>
<li><div class="ph"><svg viewBox="0 0 76 57" preserveAspectRatio="xMidYMax slice" role="img" aria-label="일러스트"><path d="M0 0h76v57H0z" fill="#28649A"/><path d="M4 57V30h12v27M60 57V26h12v31" fill="#1D5282"/><path d="M14 57V16h13v41M32 57V8h13v49M50 57V20h12v37" fill="#7FA6CB"/><path d="M27 57V16l3 2v39M45 57V8l3 2v47" fill="#123B65"/></svg><div><h4>Heritage West Lake</h4><p>하노이 락롱꿘</p></div></div><p class="pn"><b>375</b> 세대</p><p class="pf">25층 3개 동, 아파트 및 오피스</p></li>
</ul>
<h3 class="mien c"><b>중부</b></h3>
<ul class="p5">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-mriverside.jpg" width="760" height="460" alt="M Riverside Danang"><div><h4><a href="https://indochinerealestate.vn/du-an/m-riverside-danang">M Riverside Danang</a></h4><p>다낭 2/9 거리</p></div></div><p class="pn"><b>312</b> 세대</p><p class="pf">한강변 25층 타워</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-meridian.jpg" width="760" height="460" alt="The Meridian Danang"><div><h4><a href="https://indochinerealestate.vn/du-an/the-meridian-da-nang">The Meridian Danang</a></h4><p>다낭 호아끄엉</p></div></div><p class="pn"><b>518</b> 세대</p><p class="pf">25층 2개 동, 뚜옌선 다리 인근</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-legend.jpg" width="760" height="460" alt="The Legend"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-legend-city-da-nang">The Legend</a></h4><p>다낭 선짜</p></div></div><p class="pn"><b>1.12 ha</b></p><p class="pf">아파트 및 호텔, 용다리 초입</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-capital.jpg" width="760" height="460" alt="Capital Square"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-capital-square">Capital Square</a></h4><p>다낭 선짜</p></div></div><p class="pn"><b>3,391</b> 세대</p><p class="pf">14개 동, 한강변 6.1ha</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-newtown.jpg" width="760" height="460" alt="Newtown Diamond"><div><h4><a href="https://indochinerealestate.vn/du-an/newtown-diamond">Newtown Diamond</a></h4><p>다낭 응우하인선</p></div></div><p class="pn"><b>1,733</b> 세대</p><p class="pf">36층 3개 동</p></li>
</ul>
<h3 class="mien s"><b>남부</b></h3>
<ul class="p6">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-elite.jpg" width="760" height="460" alt="Happy One Elite"><div><h4><a href="https://indochinerealestate.vn/chung-cu/happy-one-elite">Happy One Elite</a></h4><p>호치민 땀빈</p></div></div><p class="pn"><b>784</b> 세대</p><p class="pf">25층 2개 동, 39개 편의시설</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-prive.jpg" width="760" height="460" alt="The Privé"><div><h4><a href="https://indochinerealestate.vn/du-an/the-prive-q2">The Privé</a></h4><p>호치민 안푸</p></div></div><p class="pn"><b>3,175</b> 세대</p><p class="pf">33–35층 12개 동, 6.7ha</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-ava.jpg" width="760" height="460" alt="AVA Center"><div><h4><a href="https://indochinerealestate.vn/du-an/ava-center">AVA Center</a></h4><p>호치민 투언자오</p></div></div><p class="pn"><b>40층</b></p><p class="pf">아파트 및 오피스텔</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-norton.jpg" width="760" height="460" alt="Norton Park"><div><h4><a href="https://indochinerealestate.vn/du-an/norton-park">Norton Park</a></h4><p>호치민 투언자오</p></div></div><p class="pn"><b>1,286</b> 세대</p><p class="pf">7.9ha, 건폐율 20%</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-wincity.jpg" width="760" height="460" alt="The Win City"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-win-city">The Win City</a></h4><p>떠이닌 득호아</p></div></div><p class="pn"><b>6,000</b> 세대 (약)</p><p class="pf">18개 동, 13.18ha</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-globalcity.jpg" width="760" height="460" alt="The Global City"><div><h4>The Global City</h4><p>호치민 안푸</p></div></div><p class="pn"><b>117.4 ha</b></p><p class="pf">고층·저층 복합 신도시</p></li>
</ul>
</section>

<footer>
  <p>공개 자료 및 시장 보고서를 바탕으로 참고용으로 정리했으며, 투자 권유가 아닙니다. 하노이·호치민(CBRE)과 다낭(VARS)의 가격 통계는 산정 방식이 달라 직접 비교하지 않는 것이 좋습니다.</p>
  <p>이미지 출처(일부 편집), Wikimedia Commons: <a href="https://commons.wikimedia.org/wiki/File:Saigon_at_Blue_Hour.jpg">Radek Kucharski</a> (CC BY 2.0), <a href="https://commons.wikimedia.org/wiki/File:Hanoi_Skyline_-_NKS.jpg">NKSTTSSHNVN</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/wiki/File:Bright_Da_Nang_skyline_(Unsplash).jpg">Ngo Tung</a> (CC0), <a href="https://commons.wikimedia.org/wiki/File:Ho_Chi_Minh_City_panorama_2019.jpg">Lê Minh Phát</a> (CC BY 2.0), <a href="https://commons.wikimedia.org/wiki/File:Nh%E1%BA%ADt_T%C3%A2n_Bridge_at_dusk_(3358841).jpg">Quangpraha</a> (퍼블릭 도메인), <a href="https://commons.wikimedia.org/wiki/File:L110_BenThanh_Binh_Thai_Station_Railway_Front_(20250211).png">Kateru Zakuro</a> (CC BY 4.0, 지하철 1호선), <a href="https://commons.wikimedia.org/wiki/File:Dji-0031-2479-7509-26233946999421542541397.jpg">Hehebisbis</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/wiki/File:Vietnam_-_panoramio_(244).jpg">Андрей Бобровский</a> (CC BY 3.0, 2015년 투티엠).</p>
  <p>지도 경계: <a href="https://vnsdi.mae.gov.vn/">베트남 측량·지도·지리정보국</a> (<a href="https://data.humdata.org/dataset/cod-ab-vnm">HDX COD-AB</a> 경유), 2026/02/18, <a href="https://creativecommons.org/licenses/by/3.0/igo/">CC BY 3.0 IGO</a>, 단순화됨. 참고용 지도입니다.</p>
</footer>
</article>
@endsection

@section('js')
<script>
window.IDC_I18N = {
  dec: '.',
  towers: ['2025년 3분기', '2026 상반기', '2026년 3분기', '2026년 4분기'],
  islands: ['호앙사 군도', '쯔엉사 군도'],
  infra: [
    ['호치민 제3순환도로', '76km, 17km 개통', 4, ['vd3', 'vd3b']],
    ['비엔호아–붕따우 고속도로', '12월 31일 개통 예정', 3, ['bhvt2']],
    ['수도권 제4순환도로', '113.5km, 2027/10 목표', 3, ['vd4']],
    ['롱탄 국제공항', '2027/10로 연기 제안', 3, ['longthanh']],
    ['하노이 지하철 5개 노선', '303.5km, 2030년 목표', 2, ['metrohn', 'dntt']],
    ['호치민 지하철 2호선', '11.3km', 2, ['vietstock']],
    ['리엔찌에우 항만', '45조 동 이상', 2, ['lienchieu']]
  ],
  stages: ['승인', '착공', '시공', '개통'],
  partial: '부분 개통',
  sourcePrefix: '출처: ',
  copy: '링크 복사',
  copied: '복사됨',
  copyErr: '복사를 지원하지 않습니다'
};
</script>
<script src="tong-ket-bat-dong-san-2026/data.js"></script>
<script src="tong-ket-bat-dong-san-2026/map.js"></script>
<script src="tong-ket-bat-dong-san-2026/app.js?v=2"></script>
@endsection
