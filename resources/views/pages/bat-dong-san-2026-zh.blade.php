@extends('layout.index')

@section('title')2026年越南房地产年度总结 | INDOCHINE
@endsection
@section('description')一图看懂2026年越南房地产：购买力、房贷利率、房价、12大里程碑、三大区域地图及2027年展望。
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
  <img src="tong-ket-bat-dong-san-2026/img/hero.jpg" alt="黄昏时分的西贡河畔高层建筑群" width="1447" height="815">
  <div class="ttl"><h1>2026年越南房地产重大事件年度总结</h1>
    <div class="by"><span>INDOCHINE整理，更新于2026/12/31</span><button id="copy">复制链接</button></div></div>
</header>

<section class="nums"><h2>四大亮点</h2><ul>
  <li><b>9.01%</b><span>前9个月GDP增速，2025年同期为7.8%&nbsp;<a class="r" data-s="gdp"></a></span></li>
  <li><b>58.11</b><em>亿美元</em><span>前11个月注册FDI，同比增长72.5%&nbsp;<a class="r" data-s="fdi"></a></span></li>
  <li><b>74,861</b><em>套</em><span>已完工的社会保障性住房与租赁住房&nbsp;<a class="r" data-s="danviet"></a></span></li>
  <li><b>3,783</b><em>个项目</em><span>积压项目已获处理（总计5,003个）&nbsp;<a class="r" data-s="bxd"></a></span></li></ul></section>

<section class="buy"><div class="bh"><h2>年底每开盘100套，有33套成交</h2><p>每扇亮灯的窗户代表新增供应被吸纳1%&nbsp;<a class="r" data-s="bxd"></a><a class="r" data-s="bacninh"></a></p></div>
  <div id="towers" role="img" aria-label="吸纳率：2025年Q3 76.6%，2026上半年 58%，2026年Q3 39.3%，2026年Q4 33%"></div></section>

<section><h2>为何市场放缓？</h2><div class="why">
  <div><h3>房贷利率上升</h3><b class="big">13–15%</b><p>优惠期后的年化购房贷款利率&nbsp;<a class="r" data-s="vietstock"></a><a class="r" data-s="cbre"></a></p>
    <ul class="rg"><li><span>2025</span><i><u style="left:0;width:53%" class="lt"></u></i><b>6–8%</b></li><li><span>2026</span><i><u style="left:0;width:100%"></u></i><b>13–15%</b></li></ul></div>
  <div><h3>价格回调</h3><b class="big">5–20%</b><p>年内跌幅（据越南建设部数据）&nbsp;<a class="r" data-s="danviet"></a><a class="r" data-s="dntt"></a></p>
    <ul class="rg"><li><span>公寓</span><i><u style="left:20%;width:40%"></u></i><b>5–15%</b></li><li><span>独栋住宅</span><i><u style="left:40%;width:40%"></u></i><b>10–20%</b></li><li><span>地块</span><i><u style="left:40%;width:40%"></u></i><b>10–20%</b></li></ul></div>
  <div><h3>库存增加</h3><b class="big">+37.4%</b><p>前11个月32个省市增至137,404套/块&nbsp;<a class="r" data-s="danviet"></a></p>
    <div id="stock" role="img" aria-label="每个图标约代表5,000套/块，金色图标为新增部分"></div><small>每个图标约代表5,000套/块，金色图标为新增部分。</small></div>
</div></section>

<section class="mile12"><h2>年度12大里程碑</h2><ol>
<li class=""><time>01/06</time><b>10–50%</b><span>住宅用地拍卖须预缴起拍价保证金比例&nbsp;<a class="r" data-s="danviet"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/metro.jpg" alt="" width="800" height="430"><time>01/15</time><b>11.3 km</b><span>胡志明市地铁2号线动工&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="bl"><time>04/24</time><b>第29号决议</b><span>为逾5,000个积压项目打通出路&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="nv"><time>04/25</time><b>45万亿越盾</b><span>岘港连沼港码头动工&nbsp;<a class="r" data-s="lienchieu"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/hanoi.jpg" alt="" width="800" height="430"><time>05/13</time><b>百年规划</b><span>河内百年城市总体规划获批&nbsp;<a class="r" data-s="dntt"></a></span></li>
<li class=""><time>06/22</time><b>303.5 km</b><span>河内5条地铁线路集中动工&nbsp;<a class="r" data-s="metrohn"></a></span></li>
<li class=""><time>07/01</time><b>183天</b><span>唯一住房出售免税所需持有天数&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="bl"><time>09/15</time><b>30.857万亿</b><span>VinFast签约收购玉回房地产&nbsp;<a class="r" data-s="danviet"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/thuthiem.jpg" alt="" width="800" height="430"><time>10/31</time><b>五大增长极</b><span>胡志明市新规划确立五大动力极&nbsp;<a class="r" data-s="vietstock"></a></span></li>
<li class="nv"><time>11/21</time><b>三部法律</b><span>《土地法》《住房法》《房地产经营法》获修订&nbsp;<a class="r" data-s="luatdat"></a><a class="r" data-s="dntt"></a></span></li>
<li class="wide "><img src="tong-ket-bat-dong-san-2026/img/longthanh.jpg" alt="" width="800" height="430"><time>12/18</time><b>2027/10</b><span>隆城国际机场提议的新投运时间&nbsp;<a class="r" data-s="longthanh"></a></span></li>
<li class=""><time>12/28</time><b>17 km</b><span>胡志明市三环路首批路段通车&nbsp;<a class="r" data-s="vd3"></a></span></li>
</ol></section>

<section class="regions"><div class="mp"><h2>三大区域，三种节奏</h2><p>2026年第三季度公寓价格与新房供应&nbsp;<a class="r" data-s="danang1"></a></p>
  <svg id="map" role="img" aria-label="越南三大区域地图"></svg></div>
  <div class="reg">
  <div class="n"><img src="tong-ket-bat-dong-san-2026/img/hanoi.jpg" alt="日新桥与河内市区" width="800" height="494"><div><h3>北部</h3><p>河内二手公寓&nbsp;<a class="r" data-s="cbre"></a></p><b>6,000万越盾/m²</b><span>同比下降8%</span></div></div>
  <div class="c"><img src="tong-ket-bat-dong-san-2026/img/danang.jpg" alt="岘港汉江夜景" width="800" height="494"><div><h3>中部</h3><p>岘港公寓均价&nbsp;<a class="r" data-s="danang1"></a></p><b>6,890万越盾/m²</b><span>环比持平</span></div></div>
  <div class="s"><img src="tong-ket-bat-dong-san-2026/img/hcm.jpg" alt="黄昏下的Landmark 81与西贡桥" width="800" height="494"><div><h3>南部</h3><p>胡志明市二手公寓&nbsp;<a class="r" data-s="cbre"></a></p><b>6,000万越盾/m²</b><span>环比下降4%</span></div></div>
  <h3 class="shh">全国新增供应占比</h3>
  <div class="share"><div class="n" style="flex:38"><b>38%</b>北部</div><div class="c" style="flex:29.6"><b>29.6%</b>中部</div><div class="s" style="flex:32.4"><b>32.4%</b>南部</div></div></div></section>

<section class="infra"><h2>重点基建进展如何？</h2><div id="infra"></div></section>

<section class="next"><div class="n1"><div><h2>2027年：多重动力助推市场回暖</h2>
    <b class="huge">68%</b><p>受访者预期2027年市场将逐步回暖或更加活跃&nbsp;<a class="r" data-s="vtv"></a></p></div>
  <div><div id="dots" aria-hidden="true"></div><ul class="key"><li><b>74%</b>胡志明市</li><li><b>60%</b>河内</li><li><b>63%</b>认为当前是购房良机</li></ul></div></div>
<div class="sig">
<div class="sg"><h3>房贷压力趋缓</h3><ul><li><b>1.5–2%</b><em>每年</em><span>2026年底优惠贷款套餐常见降幅&nbsp;<a class="r" data-s="vayha"></a></span></li><li><b>3.99%</b><em>每年</em><span>30岁及以下购房者最低起步优惠利率&nbsp;<a class="r" data-s="vay399"></a></span></li><li><b>已过峰值</b><span>基准利率已触顶，有望企稳或小幅回落（艮文力博士）&nbsp;<a class="r" data-s="tnck"></a></span></li></ul></div>
<div class="sg"><h3>买家正在回归</h3><ul><li><b>翻倍</b><span>VARS预测2026年Q4成交量较Q3翻倍，约25,000套&nbsp;<a class="r" data-s="vars25"></a></span></li><li><b>+23%</b><span>One Mount数据：河内10月二手公寓成交环比增23%&nbsp;<a class="r" data-s="onemount"></a></span></li><li><b>78%</b><span>若交通基建完善，意向买家愿选择近郊&nbsp;<a class="r" data-s="cafef74"></a></span></li></ul></div>
<div class="sg"><h3>房价趋软，租金坚挺</h3><ul><li><b>近−14%</b><span>2026年Q4全国公寓挂牌价较年初跌幅&nbsp;<a class="r" data-s="thue"></a></span></li><li><b>+7%</b><span>2026年Q3胡志明市公寓挂牌租金环比涨幅&nbsp;<a class="r" data-s="thue7"></a></span></li><li><b>82,000</b><em>套</em><span>CBRE预测2027年河内与胡志明市新推公寓量，买家选择更多&nbsp;<a class="r" data-s="cbre27"></a></span></li></ul></div>
<div class="sg"><h3>大额资金持续流入</h3><ul><li><b>8.22</b><em>千万亿越盾</em><span>2026–2030年预计公共投资，为上一周期的2.86倍&nbsp;<a class="r" data-s="dtc"></a></span></li><li><b>7.38</b><em>亿美元</em><span>前11个月房地产新批及增资FDI，居各行业第二&nbsp;<a class="r" data-s="fdi"></a></span></li><li><b>+31.3%</b><span>2026年Q4胡志明市侨汇同比增长，约31.2亿美元&nbsp;<a class="r" data-s="kieuhoi"></a></span></li></ul></div>
<div class="sg"><h3>宏观与法规筑底</h3><ul><li><b>10%</b><em>以上</em><span>国会设定的2027年GDP增长目标&nbsp;<a class="r" data-s="gdp27"></a></span></li><li><b>5%</b><span>2027/07/01起定金上限，更好保障购房者权益&nbsp;<a class="r" data-s="coc"></a></span></li><li><b>176,000</b><em>套</em><span>2027年社会保障性住房最低完工目标&nbsp;<a class="r" data-s="noxh"></a></span></li></ul></div>
</div>
  <ol class="mile"><li><b>第二季度</b><span>嘉平机场预计启用服务APEC 2027的相关工程&nbsp;<a class="r" data-s="giabinh"></a></span></li><li><b>07/01</b><span>三部修订法律正式生效&nbsp;<a class="r" data-s="luatdat"></a><a class="r" data-s="dntt"></a></span></li><li><b>下半年</b><span>SHS认为随着利率回落，复苏机会将更明朗&nbsp;<a class="r" data-s="vov"></a></span></li><li><b>10月</b><span>首都圈四环路力争通车&nbsp;<a class="r" data-s="vd4"></a>，隆城机场提议启用节点&nbsp;<a class="r" data-s="longthanh"></a></span></li></ol>
  <p class="cond"><b>入市提示：</b>优惠期后房贷利率仍处13–15%/年高位&nbsp;<a class="r" data-s="vietstock"></a><a class="r" data-s="cbre"></a>。受访100家企业中，22家预计下半年复苏，52家预计横盘，26家预计走弱&nbsp;<a class="r" data-s="khaosat"></a>。MBS认为2027年流动性尚难全面恢复&nbsp;<a class="r" data-s="mbs"></a>。</p></section>

<section class="prj"><h2>年度重点房地产项目</h2>
<h3 class="mien n"><b>北部</b></h3>
<ul class="p8">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-gamuda.jpg" width="760" height="460" alt="Gamuda Central Park"><div><h4><a href="https://indochinerealestate.vn/chung-cu/gamuda-central-park">Gamuda Central Park</a></h4><p>河内·安所</p></div></div><p class="pn"><b>2,605</b> 套公寓</p><p class="pf">3栋40层</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-lalalay.jpg" width="760" height="460" alt="Lalalay Residences"><div><h4><a href="https://indochinerealestate.vn/du-an/lalalay-residences">Lalalay Residences</a></h4><p>河内·怀德</p></div></div><p class="pn"><b>1,492</b> 套公寓</p><p class="pf">4栋20层</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-solera.jpg" width="760" height="460" alt="Hinode Solera"><div><h4><a href="https://indochinerealestate.vn/du-an/hinode-solera">Hinode Solera</a></h4><p>河内·范雄路28A</p></div></div><p class="pn"><b>300</b> 套公寓</p><p class="pf">5层商业裙楼</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-flamevine.jpg" width="760" height="460" alt="The Flame Vine"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-flame-vine-hinode-royal-park">The Flame Vine</a></h4><p>河内·怀德</p></div></div><p class="pn"><b>1,380</b> 套公寓</p><p class="pf">4栋35层，Hinode Royal Park</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-parkland.jpg" width="760" height="460" alt="The Parkland"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-parkland-imperia-ocean-city">The Parkland</a></h4><p>兴安·文江</p></div></div><p class="pn"><b>5,600</b> 套公寓</p><p class="pf">9栋楼，Ocean Park 2</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-kingpark.jpg" width="760" height="460" alt="Vinhomes King Park"><div><h4><a href="https://indochinerealestate.vn/du-an/vinhomes-king-park">Vinhomes King Park</a></h4><p>北宁·京北</p></div></div><p class="pn"><b>268.8 公顷</b></p><p class="pf">4,222套低层住宅，90公顷高尔夫球场</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-starlake.jpg" width="760" height="460" alt="Starlake The Prime"><div><h4><a href="https://indochinerealestate.vn/du-an/star-lake">Starlake The Prime</a></h4><p>河内·西湖西</p></div></div><p class="pn"><b>656</b> 套公寓</p><p class="pf">4栋23层</p></li>
<li><div class="ph"><svg viewBox="0 0 76 57" preserveAspectRatio="xMidYMax slice" role="img" aria-label="示意图"><path d="M0 0h76v57H0z" fill="#28649A"/><path d="M4 57V30h12v27M60 57V26h12v31" fill="#1D5282"/><path d="M14 57V16h13v41M32 57V8h13v49M50 57V20h12v37" fill="#7FA6CB"/><path d="M27 57V16l3 2v39M45 57V8l3 2v47" fill="#123B65"/></svg><div><h4>Heritage West Lake</h4><p>河内·貉龙君路</p></div></div><p class="pn"><b>375</b> 套</p><p class="pf">3栋25层，公寓与办公</p></li>
</ul>
<h3 class="mien c"><b>中部</b></h3>
<ul class="p5">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-mriverside.jpg" width="760" height="460" alt="M Riverside Danang"><div><h4><a href="https://indochinerealestate.vn/du-an/m-riverside-danang">M Riverside Danang</a></h4><p>岘港·9月2日路</p></div></div><p class="pn"><b>312</b> 套公寓</p><p class="pf">汉江畔25层塔楼</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-meridian.jpg" width="760" height="460" alt="The Meridian Danang"><div><h4><a href="https://indochinerealestate.vn/du-an/the-meridian-da-nang">The Meridian Danang</a></h4><p>岘港·和强</p></div></div><p class="pn"><b>518</b> 套公寓</p><p class="pf">2栋25层，毗邻宣山桥</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-legend.jpg" width="760" height="460" alt="The Legend"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-legend-city-da-nang">The Legend</a></h4><p>岘港·山茶</p></div></div><p class="pn"><b>1.12 公顷</b></p><p class="pf">公寓与酒店，龙桥桥头</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-capital.jpg" width="760" height="460" alt="Capital Square"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-capital-square">Capital Square</a></h4><p>岘港·山茶</p></div></div><p class="pn"><b>3,391</b> 套公寓</p><p class="pf">14栋楼，汉江畔6.1公顷</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-newtown.jpg" width="760" height="460" alt="Newtown Diamond"><div><h4><a href="https://indochinerealestate.vn/du-an/newtown-diamond">Newtown Diamond</a></h4><p>岘港·五行山</p></div></div><p class="pn"><b>1,733</b> 套公寓</p><p class="pf">3栋36层</p></li>
</ul>
<h3 class="mien s"><b>南部</b></h3>
<ul class="p6">
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-elite.jpg" width="760" height="460" alt="Happy One Elite"><div><h4><a href="https://indochinerealestate.vn/chung-cu/happy-one-elite">Happy One Elite</a></h4><p>胡志明市·三平</p></div></div><p class="pn"><b>784</b> 套产品</p><p class="pf">2栋25层，39项配套</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-prive.jpg" width="760" height="460" alt="The Privé"><div><h4><a href="https://indochinerealestate.vn/du-an/the-prive-q2">The Privé</a></h4><p>胡志明市·安富</p></div></div><p class="pn"><b>3,175</b> 套公寓</p><p class="pf">12栋33–35层，6.7公顷</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-ava.jpg" width="760" height="460" alt="AVA Center"><div><h4><a href="https://indochinerealestate.vn/du-an/ava-center">AVA Center</a></h4><p>胡志明市·顺交</p></div></div><p class="pn"><b>40 层</b></p><p class="pf">公寓与办公住宅</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-norton.jpg" width="760" height="460" alt="Norton Park"><div><h4><a href="https://indochinerealestate.vn/du-an/norton-park">Norton Park</a></h4><p>胡志明市·顺交</p></div></div><p class="pn"><b>1,286</b> 套产品</p><p class="pf">7.9公顷，建筑密度20%</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-wincity.jpg" width="760" height="460" alt="The Win City"><div><h4><a href="https://indochinerealestate.vn/chung-cu/the-win-city">The Win City</a></h4><p>西宁·德和</p></div></div><p class="pn"><b>6,000</b> 套公寓（约）</p><p class="pf">18栋楼，13.18公顷</p></li>
<li><div class="ph"><img src="tong-ket-bat-dong-san-2026/img/da-globalcity.jpg" width="760" height="460" alt="The Global City"><div><h4>The Global City</h4><p>胡志明市·安富</p></div></div><p class="pn"><b>117.4 公顷</b></p><p class="pf">高层与低层综合城区</p></li>
</ul>
</section>

<footer>
  <p>内容整理自公开资料与市场报告，仅供参考，不构成投资建议。河内、胡志明市（CBRE）与岘港（VARS）的房价统计口径不同，不宜直接对比。</p>
  <p>配图（经裁剪）来自 Wikimedia Commons：<a href="https://commons.wikimedia.org/wiki/File:Saigon_at_Blue_Hour.jpg">Radek Kucharski</a> (CC BY 2.0), <a href="https://commons.wikimedia.org/wiki/File:Hanoi_Skyline_-_NKS.jpg">NKSTTSSHNVN</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/wiki/File:Bright_Da_Nang_skyline_(Unsplash).jpg">Ngo Tung</a> (CC0), <a href="https://commons.wikimedia.org/wiki/File:Ho_Chi_Minh_City_panorama_2019.jpg">Lê Minh Phát</a> (CC BY 2.0), <a href="https://commons.wikimedia.org/wiki/File:Nh%E1%BA%ADt_T%C3%A2n_Bridge_at_dusk_(3358841).jpg">Quangpraha</a> (公有领域), <a href="https://commons.wikimedia.org/wiki/File:L110_BenThanh_Binh_Thai_Station_Railway_Front_(20250211).png">Kateru Zakuro</a> (CC BY 4.0, 地铁1号线), <a href="https://commons.wikimedia.org/wiki/File:Dji-0031-2479-7509-26233946999421542541397.jpg">Hehebisbis</a> (CC BY-SA 4.0), <a href="https://commons.wikimedia.org/wiki/File:Vietnam_-_panoramio_(244).jpg">Андрей Бобровский</a> (CC BY 3.0, 2015年守添)。</p>
  <p>地图边界：<a href="https://vnsdi.mae.gov.vn/">越南测绘与地理信息局</a> 经由 <a href="https://data.humdata.org/dataset/cod-ab-vnm">HDX COD-AB</a>，2026/02/18，<a href="https://creativecommons.org/licenses/by/3.0/igo/">CC BY 3.0 IGO</a>，已简化。仅作示意用途。</p>
</footer>
</article>
@endsection

@section('js')
<script>
window.IDC_I18N = {
  dec: '.',
  towers: ['2025年Q3', '2026上半年', '2026年Q3', '2026年Q4'],
  islands: ['黄沙群岛', '长沙群岛'],
  infra: [
    ['胡志明市三环路', '76公里，已通车17公里', 4, ['vd3', 'vd3b']],
    ['边和—头顿高速', '预计12月31日起通车', 3, ['bhvt2']],
    ['首都圈四环路', '113.5公里，目标2027/10', 3, ['vd4']],
    ['隆城国际机场', '提议推迟至2027/10', 3, ['longthanh']],
    ['河内5条地铁线', '303.5公里，目标2030年', 2, ['metrohn', 'dntt']],
    ['胡志明市地铁2号线', '11.3公里', 2, ['vietstock']],
    ['连沼港码头', '逾45万亿越盾', 2, ['lienchieu']]
  ],
  stages: ['立项', '动工', '施工', '通车'],
  partial: '部分通车',
  sourcePrefix: '来源：',
  copy: '复制链接',
  copied: '已复制',
  copyErr: '浏览器不支持复制'
};
</script>
<script src="tong-ket-bat-dong-san-2026/data.js"></script>
<script src="tong-ket-bat-dong-san-2026/map.js"></script>
<script src="tong-ket-bat-dong-san-2026/app.js?v=2"></script>
@endsection
