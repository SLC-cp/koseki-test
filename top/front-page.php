<?php get_header(); ?>
<main>
	<!--------------------------- ファーストビューブロック --------------------------->

    <!-- 2026-10-20 PC用/SP用を<picture>に統合。旧実装は両方をCSSで出し分けていたため、どの端末でも使わない方(最大2.4MB)まで必ずDLしていた -->
    <picture>
        <source srcset="https://kosekikai.or.jp/wp-content/uploads/2026/02/spmain.webp" media="(max-width:559px)">
        <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/pcmain02.webp"
            alt="矯正する場所で未来が変わる" class="main-image" fetchpriority="high" decoding="async">
    </picture>

	<div class="container">
		<div class="top__banner">
			<p><a href="<?php echo home_url(); ?>/kotosapo/">
					<picture>
						<source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/kotosapo/banner_sp.webp" media="(max-width:559px)" alt="歯科医とことばの専門家が一緒にサポート「ことサポ」">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/kotosapo/banner.webp" alt="歯科医とことばの専門家が一緒にサポート「ことサポ」">
					</picture>
				</a></p>
		</div>
	</div>
	<!--//container-->
	
	<!---------------------------歯を抜かない矯正テスト 0101 --------------------------->
    <section class="effort0101">
  <div class="contents0101">
    <div class="inner0101">
      <div class="text0101">
        <h2>抜歯が必要と言われた<br><em>難しい症例</em>でも<em><br>歯を抜かずに</em>矯正できる可能性</h2>
        <p>
          こせき矯正歯科は、<em>年間50症例以上のインビザライン治療実績</em>をもつ歯科医師にのみ認定される<em>インビザライン・プラチナプロバイダー</em>に認定されています。<br>
          豊富な治療経験をもとに、<em>抜歯が必要と診断された難症例</em>に対しても、歯を抜かない選択肢を含めた矯正治療をご提案できる可能性があります。
        </p>
      </div>
      <div class="img0101">
        <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/effort02.png" alt="ドクター写真" loading="lazy" decoding="async">
      </div>
    </div>
    <p class="commitment0101">
      広島で<em class="large0101">抜歯が必要な難症例</em>に対して<br>
      インビザライン矯正を行える<br class="sp_only">専門医は<em class="large0101">2～3人</em>です。<br>
      当院は、<em class="large0101">インビザライン <br class="sp_only">プラチナプロバイダー</em>を取得しており、<br>
      様々な症例に対応してきました。<br>
      抜歯しないと無理と断られた方でも、<br class="sp_only">諦めずまずはご相談ください。
    </p>
  </div>
		
		<!-- 他院で「抜歯が必要なのでマウスピース矯正は難しい」と言われた方へ -->
  <div class="rejuvenation-block pink01">
    <div class="rejuvenation-inner">
      <div class="rejuvenation-left">
		  <h3>他院で「<span class="accent">抜歯が必要なので<br>マウスピース矯正は難しい</span>」と<br class="sp_only">言われた方へ</h3>
		  <p class="rejuvenation-text">
			  マウスピース矯正をご希望でも、歯並びの状態によっては抜歯が必要になることがあります。そのような場合でも、当院では<strong>抜歯を伴うマウスピース矯正</strong>を検討できることがあります。
        </p>
        <div class="rejuvenation-box">
          <ul class="rejuvenation-list">
			  <li><span class="check">✓</span> 抜歯症例のマウスピース矯正実績があります</li>
			  <li><span class="check">✓</span> インビザラインプラチナプロバイダーが担当</li>
			  <li><span class="check">✓</span> 他院で難しいと言われた方の相談にも対応</li>
			  <li><span class="check">✓</span> 精密検査をもとに難しい歯並びも丁寧に診断</li>
          </ul>
        </div>
      </div>
      <div class="rejuvenation-right">
      <!-- 2026-10-20 ここの2枚に loading="lazy" を付けると、twentytwenty.js が初期化時に画像の寸法を取得できず
           コンテナの高さが0になり比較スライダーが表示されなくなる。遅延読み込みは付けないこと -->
      <div class="twentytwenty-container">
        <img src="https://kosekikai.or.jp/wp-content/uploads/2026/04/before-1.webp" alt="Before" decoding="async">
        <img src="https://kosekikai.or.jp/wp-content/uploads/2026/04/after-1.webp" alt="After" decoding="async">
      </div>
		  <p class="twentytwenty-note">※当院で抜歯を伴うマウスピース矯正を行った症例です。<br>左右にスライドして歯並びの変化をご確認いただけます</p>
    </div>
    </div>
  </div>
    </section>

	<!--============================== ▲矯正治療3カラム ==============================-->
<section class="ortho-choices" aria-labelledby="oc-heading">
  <section class="choose-ortho" aria-labelledby="choose-ortho-title">
    <div class="co-inner">
      <!-- 右側の七角形画像（CSSで配置するので空要素でOK） -->
      <div class="co-heptagon" aria-hidden="true"></div>
      <div class="co-head">
        <h2 id="choose-ortho-title" class="co-title">
          <span class="co-mark">選</span>べる矯正歯科治療法
        </h2>

        <p class="co-lead">
          <span class="co-uline">長期安定</span>・
          <span class="co-uline">目立たない</span>・
          <span class="co-uline">自宅でチェック</span>
          <br class="sp_only">―ライフスタイルに合わせて選べる矯正歯科治療
        </p>
        <p class="co-sub">確かな技術で実現する、理想の歯並び</p>
      </div>
    </div>
  </section>


  <div class="oc-inner">
    <div class="oc-grid">
      <!-- カード1：表側ワイヤー矯正 -->
<article class="oc-card oc-green">
  <p class="oc-kicker">ブラケットとワイヤーで歯を動かす矯正治療</p>
  <h3 class="oc-title">
    <a class="oc-title-link" href="<?php echo esc_url( home_url( '/' ) ); ?>medical-treatment-contents/bracket/">
      <span class="oc-strong">幅広い症例に対応</span><br aria-hidden="true">ワイヤー矯正
    </a>
  </h3>
  <p class="oc-lead">
    歯の表側に装置を装着し、ワイヤーの力で歯並びを整える矯正治療です。幅広い症例に対応でき、計画的に歯並びとかみ合わせを整えていきます。
  </p>

  <a class="oc-thumb" href="<?php echo esc_url( home_url( '/' ) ); ?>medical-treatment-contents/bracket/">
    <img src="https://kosekikai.or.jp/wp-content/uploads/2026/03/choose01.png" alt="表側ワイヤー矯正" loading="lazy" decoding="async">
  </a>

  <ul class="oc-badges" aria-label="特長">
    <li>幅広い症例に<br>対応</li>
    <li>歯並びを<br>細かく調整</li>
    <li>歴史ある<br>矯正方法</li>
    <li>安定した治療<br>計画が可能</li>
  </ul>

  <div class="oc-divider" role="presentation"></div>

  <dl class="oc-price">
    <div>
      <dt>ワイヤー矯正</dt>
      <dd><b>649,000円〜759,000円</b>（税込）</dd>
    </div>
  </dl>

  <div class="parent">
    <a class="hz-cta" href="<?php echo esc_url( home_url( '/' ) ); ?>medical-treatment-contents/bracket/">
      詳しくはこちら →
    </a>
  </div>
</article>

      <!-- カード2：マウスピース矯正 -->
<article class="oc-card oc-blue">
  <p class="oc-kicker">インビザライン対応</p>
  <h3 class="oc-title">
    <a class="oc-title-link" href="<?php echo esc_url( home_url( '/' ) ); ?>medical-treatment-contents/invisalign/">
      <span class="oc-strong">目立ちにくく快適！</span><br aria-hidden="true">マウスピース矯正
    </a>
  </h3>
  <p class="oc-lead">透明なマウスピース型装置で歯を動かす矯正治療です。取り外しができるため、食事や歯みがきも普段通り行えます。</p>

  <a class="oc-thumb" href="<?php echo esc_url( home_url( '/' ) ); ?>medical-treatment-contents/invisalign/">
    <img src="https://kosekikai.or.jp/wp-content/uploads/2026/03/choose02.png"
      alt="マウスピース矯正" loading="lazy" decoding="async">
  </a>

  <ul class="oc-badges" aria-label="特長">
    <li>透明で<br>目立ちにくい</li>
    <li>取り外せて<br>衛生的</li>
    <li>非抜歯矯正<br>に対応</li>
    <li>抜歯を伴う<br>症例にも対応</li>
  </ul>

  <div class="oc-divider" role="presentation"></div>

  <dl class="oc-price">
    <div>
      <dt>前歯だけ</dt>
      <dd><b>440,000円〜649,000円</b>（税込）</dd>
    </div>
    <div>
      <dt>抜歯なし</dt>
      <dd><b>660,000円〜869,000円</b>（税込）</dd>
    </div>
    <div>
      <dt>抜歯あり</dt>
      <dd><b>880,000円〜1,100,000円</b>（税込）</dd>
    </div>
  </dl>

  <div class="parent">
    <a class="hz-cta" href="<?php echo esc_url( home_url( '/' ) ); ?>medical-treatment-contents/invisalign/">
      詳しくはこちら →
    </a>
  </div>
</article>

      <!-- カード3：遠隔診療（デンタルモニタリング） -->
<article class="oc-card oc-pink">
  <p class="oc-kicker">スマホで行う遠隔矯正サポート</p>
  <h3 class="oc-title">
    <a class="oc-title-link" href="<?php echo esc_url( home_url( '/' ) ); ?>features/dental-monitoring/">
      <span class="oc-strong">通院回数を減らせる！</span><br aria-hidden="true">
      遠隔診療（デンタルモニタリング）
    </a>
  </h3>
  <p class="oc-lead">スマートフォンで歯並びの変化を撮影し、医院がオンラインでチェック。通院回数を抑えながら矯正治療を進めることができます。</p>

  <a class="oc-thumb" href="<?php echo esc_url( home_url( '/' ) ); ?>features/dental-monitoring/">
    <img src="https://kosekikai.or.jp/wp-content/uploads/2026/03/choose03.png"
      alt="デンタルモニタリング" loading="lazy" decoding="async">
  </a>

  <ul class="oc-badges" aria-label="特長">
    <li>スマホで<br>簡単チェック</li>
    <li>通院回数を<br>軽減</li>
    <li>治療経過を<br>遠隔確認</li>
    <li>自宅から<br>相談可能</li>
  </ul>

  <div class="oc-divider" role="presentation"></div>

  <dl class="oc-price">
    <div>
      <dt>デンタル<br class="sp">モニタリング</dt>
      <dd><b>フルのインビザライン費用に含まれます</b></dd>
    </div>
  </dl>

  <div class="parent">
    <a class="hz-cta" href="<?php echo esc_url( home_url( '/' ) ); ?>features/dental-monitoring/">
      詳しくはこちら →
    </a>
  </div>
</article>
    </div>
  </div>
</section>

	<!-- ----------------------------------------------デンタルモニタリング ------------------------------------------- -->
	<section class="top-dm dm-sec dm-sec--pink">
		<div class="container">
			<div class="o-flex top-dm__flex">
				<div class="o-flex__item">
					<h2 class="dm-ttl shippori"><span>DENTAL MONITORING</span><br>スマホでできる、矯正チェック</h2>
					<h3 class="shippori red top-dm__subttl">来院時だけでなく、<br class="sp">ご自宅でも経過を確認できる！<br>
来院の負担を抑えながら、<br class="sp">治療中の変化を確認します。</h3>
					<p>
  ご自宅でスマートフォンと専用キットを使い、矯正治療の進み方を確認できるのが
  <span class="txt-underline-pink">デンタルモニタリング</span>です。<br>
  AIによる確認に加えてドクターも経過をチェックするため、<br>
  <span class="txt-underline-pink">来院の負担を抑えながら</span>治療を進めやすくなります。<br>
  <br>
  遠方にお住まいの方や、お仕事・学校などで忙しい方にも続けやすいです。<br>
  なお、
  <span class="txt-underline-pink">デンタルモニタリングの費用は治療費に含まれており、別途費用はかかりません</span>。
</p>
				</div>
				<div class="o-flex__item top-dm__item">
					<figure><img src="<?php echo get_template_directory_uri(); ?>/assets/images/dental-monitoring/top-dm.webp" alt="スマホを見る女性" width="" height="" loading="lazy" decoding="async"></figure>
				</div>
			</div>
			<div class="top-dm__banner">
				<a href="<?php echo esc_url(home_url('/')); ?>features/dental-monitoring/">
					<figure>
						<picture>
							<source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/dental-monitoring/dm_banner_sp.webp" media="(max-width:559px)" width="" height="" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/dental-monitoring/dm_banner.webp" alt="デンタルモニタリングバナー" width="" height="" loading="lazy" decoding="async">
						</picture>
					</figure>
				</a>
			</div>
		</div>
	</section>


	<!-- ----------------------------------------------アクセス情報 ------------------------------------------- -->
	<div class="container">
		<section class="info">
			<div class="flex">
				<div class="flexL">
					<h2 class="shippori sec_ttl1"><span>アクセス</span><br>ACCESS</h2>
					<address>〒733-0812 広島市西区己斐本町1-17-5</address>
					<p class="station">JR西広島駅<br>
						広電西広島・己斐駅から、徒歩<span class="red">2</span>分</p>
					<a href="https://goo.gl/maps/yjAPfjoU3vTLDQpN8" target="_blank" rel="noopener noreferrer">
						<p class="gmap red">Google Maps</p>
					</a>
					<p class="tel red"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/icon_tel2.webp" alt="電話番号" width="27" height="44" loading="lazy" decoding="async">082-271-8148</p>
					<p>はじめての場合は、必ずご予約の上ご来院ください。</p>
				</div>
				<div class="flexR">
					<h2 class="shippori sec_ttl1"><span>診療時間</span><br>SCHEDULE</h2>
					<table>
						<tr>
							<th>診療時間</th>
							<td>月</td>
							<td>火</td>
							<td>水</td>
							<td>木</td>
							<td>金</td>
							<td>土</td>
							<td>日</td>
						</tr>
						<tr>
							<th>10:00-13:00</th>
							<td>×</td>
							<td>○</td>
							<td>○</td>
							<td>○</td>
							<td>×</td>
							<td>○</td>
							<td>○</td>
						</tr>
						<tr>
							<th>14:00-18:00</th>
							<td>×</td>
							<td>○</td>
							<td>○</td>
							<td>○</td>
							<td>×</td>
							<td>○</td>
							<td>○</td>
						</tr>
					</table>
					<p>日曜日も診療しております（隔週17:00まで）<br>※休診日：月・金・祝</p>
				</div>
			</div>
		</section>
	</div>
	<!-- ----------------------------------------------当院が選ばれる理由 ------------------------------------------- -->
	<section class="reasons">
		<div class="container">
			<h2 class="shippori sec_ttl2"><span>広島市のこせき矯正歯科が選ばれる理由</span><br>REASONS</h2>
			<div class="contentsWrapper">
				<ul class="flex">
					<li>
						<figure><img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-49-scaled.jpg" alt="歯科衛生士が診療室で患者に説明を行っている様子" width="413" height="232" loading="lazy" decoding="async">
						</figure>
						<div class="textG flex">
							<p class="number shippori">01.</p>
							<h3><span>矯正治療を専門におこなう</span><br>矯正歯科医療機関</h3>
						</div>
						<p>矯正治療を専門に約40年にわたり、多くの症例を経験してきた歯科医師が診療を行います。豊富な経験と専門的な知識をもとに、初診から治療完了、その後のメンテナンスまで一貫して対応しています。</p>
						<p class="detailBT"><a href="<?php echo home_url(); ?>/introduction/greeting/">詳しくはこちら</a></p>
					</li>
					<li>
						<figure><img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-42-scaled.jpg" alt="歯科医師が、患者の口腔内を治療している様子" width="413" height="232" loading="lazy" decoding="async">
						</figure>
						<div class="textG flex">
							<p class="number shippori">02.</p>
							<h3><span>可能な限り</span><br>歯を抜かない矯正</h3>
						</div>
						<p>患者さまの心身への負担を考え、できる限り歯を抜かずに歯並びを整える治療を大切にしています。その一方で、歯並びや口元のバランスを整えるために抜歯が必要になる場合もあります。当院では、お口の状態を丁寧に確認し、必要に応じて抜歯を伴うマウスピース矯正も含めて、無理のない治療計画をご提案します。
</p><p class="detailBT"><a href="<?php echo home_url(); ?>/wisdom/">詳しくはこちら</a></p>
					</li>
					<li>
						<figure><img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-22-scaled.jpg" alt="歯科衛生士が診療室で患者に説明を行っている様子" width="413" height="232" loading="lazy" decoding="async">
						</figure>
						<div class="textG flex">
							<p class="number shippori">03.</p>
							<h3><span>抜歯を伴う</span><br>マウスピース矯正<span>に対応</span></h3>
						</div>
						<p>抜歯を伴う症例にも、マウスピース型矯正装置で対応しています。
目立ちにくさだけでなく、噛み合わせや口元のバランスまで考えながら治療を進めます。
他院で抜歯が必要と言われた方も、治療方法の選択肢をご相談いただけます。
</p>
						<p class="detailBT"><a href="<?php echo home_url(); ?>/medical-treatment-contents/invisalign/">詳しくはこちら</a></p>
					</li>
					<li>
						<figure><img src="https://kosekikai.or.jp/wp-content/uploads/2026/04/koseki-0211.jpg" alt="デンタルモニタリング" width="413" height="232" loading="lazy" decoding="async">
						</figure>
						<div class="textG flex">
							<p class="number shippori">04.</p>
							<h3><span>自宅から矯正チェック</span><br>デンタルモニタリング</h3>
						</div>
						<p>デンタルモニタリングを導入しており、スマートフォンを使ってご自宅から矯正の進行状況を確認できます。通院回数を抑えながら、治療の経過を確認できる体制を整えています。
忙しい方や遠方から通われる方にも続けやすい治療環境です。
</p>
						<p class="detailBT"><a href="https://kosekikai.or.jp/features/dental-monitoring/">詳しくはこちら</a></p>
					</li>
					<li>
						<figure><img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-26-scaled.jpg" alt="カウンセリングしている様子" width="413" height="232" loading="lazy" decoding="async">
						</figure>
						<div class="textG flex">
							<p class="number shippori">05.</p>
							<h3><span>たっぷり約90分</span><br>カウンセリング<span>（有料）</span></h3>
						</div>
						<p>治療内容や開始時期、費用について納得してから治療を始めていただけるよう、カウンセリングを行っています。カウンセリング時にはコンピューターシミュレーションによる診断も実施し、治療後の歯並びや口元の変化を視覚的に確認いただけます。
</p>
						<p class="detailBT"><a href="<?php echo home_url(); ?>/medical-treatment-contents/counseling/">詳しくはこちら</a></p>
					</li>
					<li>
						<figure><img src="<?php echo get_template_directory_uri(); ?>/assets/images/top/reasons04.webp" alt="子どもがマウスピースをはめている様子" width="413" height="232" loading="lazy" decoding="async">
						</figure>
						<div class="textG flex">
							<p class="number shippori">06.</p>
							<h3><span>お子さまの成長に合わせた</span><br>歯並び治療</h3>
						</div>
						<p>成長段階に応じた適切な治療を行うことで、将来的な負担を抑えた矯正が可能になります。お子さまの顎の成長や生活習慣を考慮し、無理のない方法で健やかな歯並びへ導きます。虫歯予防にも配慮し、歯を守りながら矯正治療を行っています。</p>
						<p class="detailBT"><a href="<?php echo home_url(); ?>/for-children/">詳しくはこちら</a></p>
					</li>
					
				</ul>
				<p class="linkBT"><a href="<?php echo home_url(); ?>/introduction/reasons/">選ばれる理由を詳しく見る</a></p>
			</div>
		</div>
	</section>
	<!-- ----------------------------------------------患者様のニーズに合わせた治療法 ------------------------------------------- -->
	<section class="koseki-needs" aria-labelledby="koseki-needs-title">
  <!-- タイトル（1文字ごとに箱） -->
<h2 id="koseki-needs-title" class="title-boxedR" aria-label="患者様のニーズに合わせた 矯正治療をご用意いたします！">
  <span>患</span><span>者</span><span>様</span><span>の</span>
  <span>ニ</span><span>ー</span><span>ズ</span><span>に</span>

  <!-- ↓ モバイル1回目の改行：ここで改行して2行目に -->
  <i class="br br-m1" aria-hidden="true"></i>

  <span>合</span><span>わ</span><span>せ</span><span>た</span>
  <span>矯</span><span>正</span><span>治</span><span>療</span>

  <!-- ↓ モバイル2回目の改行：ここで改行して3行目に -->
  <i class="br br-m2" aria-hidden="true"></i>

  <span>を</span><span>ご</span><span>用</span><span>意</span><span>い</span><span>た</span><span>し</span><span>ま</span><span>す</span><span>！</span>
</h2>

  <div class="card-grid">
 <!-- 1. 痛みの少ない治療 -->
    <article class="need-card">
      <figure class="media">
		  <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-31-scaled.jpg" alt="痛みを抑えた矯正治療のイメージ" loading="lazy" decoding="async">
      </figure>
      <div class="headband">
		  <h3 class="head">矯正の<em>痛みが不安</em>／<br>できるだけ痛くない治療がいい</h3>
      </div>
      <p class="lead">
        低摩擦ブラケットや細いワイヤーを使い、歯にかかる力を段階的に調整します。調整後の違和感にも配慮し、できるだけ負担の少ない矯正治療を行います。
      </p>
		<a class="more" href="https://kosekikai.or.jp/features/less-pain/">詳しくはこちら<span aria-hidden="true"> »</span></a>
    </article>

    <!-- 2. 通院負担を軽減（デンタルモニタリング） -->
    <article class="need-card">
      <figure class="media">
		  <img src="https://kosekikai.or.jp/wp-content/uploads/2025/10/needs02.png" alt="スマホを使った矯正チェック（デンタルモニタリング）" loading="lazy" decoding="async">
		  <span class="badge"><b>デンタル<br>モニタリング</b><br>対応</span>
      </figure>
      <div class="headband">
		  <h3 class="head"><em>通院回数を減らしたい</em>／<br>忙しくて頻繁に通えない</h3>
      </div>
      <p class="lead">
        デンタルモニタリングを活用し、ご自宅から治療の経過を確認できます。AIとドクターの両方でチェックし、来院間隔を調整しながら進められます。
      </p>
		<a class="more" href="https://kosekikai.or.jp/features/dental-monitoring/">詳しくはこちら<span aria-hidden="true"> »</span></a>
    </article>

    <!-- 3. 矯正中の虫歯予防 -->
    <article class="need-card">
      <figure class="media">
		  <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-43-scaled.jpg" alt="矯正中の虫歯予防ケア" loading="lazy" decoding="async">
      </figure>
      <div class="headband">
		  <h3 class="head">矯正中の<em>虫歯が心配</em>／<br>装置まわりの清掃が難しい</h3>
      </div>
      <p class="lead">
        装置のまわりは汚れがたまりやすいため、歯磨き指導やフッ素塗布などでケアをサポートします。矯正中の虫歯やトラブルを防ぎやすい環境を整えます。
      </p>
		<a class="more" href="https://kosekikai.or.jp/features/prevention/">詳しくはこちら<span aria-hidden="true"> »</span></a>
    </article>

    <!-- 4. 目立たない矯正装置 -->
    <article class="need-card">
      <figure class="media">
		  <img src="https://kosekikai.or.jp/wp-content/uploads/2025/10/needs04.png" alt="目立たない矯正装置の例" loading="lazy" decoding="async">
      </figure>
      <div class="headband">
		  <h3 class="head">装置が<em>目立つのは避けたい</em>／<br>仕事や学校で気になる</h3>
      </div>
      <p class="lead">
        マウスピース矯正やクリアブラケットなど、見た目に配慮した治療方法をご提案します。生活やお仕事に合わせて無理なく始めやすい矯正治療です。
      </p>
		<a class="more" href="https://kosekikai.or.jp/features/appliance/">詳しくはこちら<span aria-hidden="true"> »</span></a>
    </article>

    <!-- 5. 「矯正できない」と言われた方へ -->
    <article class="need-card">
      <figure class="media">
		  <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-28-scaled.jpg" alt="他院で矯正できないと言われた方の相談イメージ" loading="lazy" decoding="async">
      </figure>
      <div class="headband">
		  <h3 class="head">他院で「<em>抜歯が必要なのでマウスピース矯正は難しい</em>」と言われた</h3>
      </div>
      <p class="lead">
        抜歯が必要な症例では、マウスピース矯正は難しいと言われることがあります。当院では、状態を丁寧に確認したうえで、抜歯を伴うマウスピース矯正にも対応しています。
      </p>
		<a class="more" href="https://kosekikai.or.jp/medical-treatment-contents/counseling/">詳しくはこちら<span aria-hidden="true"> »</span></a>
    </article>

    <!-- 6. Step契約料金制 -->
    <article class="need-card">
      <figure class="media">
		  <img src="https://kosekikai.or.jp/wp-content/uploads/2025/10/needs06.png" alt="Step契約料金制で分割支払い" loading="lazy" decoding="async">
      </figure>
      <div class="headband">
		  <h3 class="head"><em>費用が一度に払えない</em>／<br>分割で無理なく通いたい</h3>
      </div>
      <p class="lead">
        治療費は進行段階に応じて分割でお支払いいただけます。月々のお支払い額を事前に確認できるデンタルローンもご利用いただけます。
      </p>
		<a class="more" href="https://kosekikai.or.jp/features/fee-system/">Step契約料金制について<span aria-hidden="true"> »</span></a>
		<a class="more" href="https://kosekikai.or.jp/price/#dental-loan">月々のお支払いを確認する<span aria-hidden="true"> »</span></a>
    </article>
  </div>
</section>

<!-- ----------------------------------------------世代別ブロック ------------------------------------------- -->
<section class="ortho-pickup">
  <div class="treatmenthead">
    <div class="tate_txt">
      <h2>
        <span class="col col-1">子どもから大人まで、</span>
        <span class="col col-2 highlight">全世代に対応する</span>
        <span class="col col-3">矯正歯科治療</span>
      </h2>
    </div>

    <div class="catch">
      <p class="treatment-catch">
        歯科医師・スタッフ全員で<br>
        寄り添う矯正治療
      </p>
      <p class="treatment-lead">
        広島市で矯正治療を専門に行うこせき矯正歯科では、<br>
        成長期のお子さまから成人・シニア世代まで幅広く対応。<br>
        一人ひとりの成長段階やお悩みに合わせた矯正治療をご提案します。
      </p>
    </div>
  </div>

  <div class="ortho-pickup__inner">
    <div class="ortho-pickup__body">
      <div class="ortho-pickup__band"></div>

      <div class="ortho-card-list">

        <!-- 大人の治療 -->
        <article class="ortho-card">
          <div class="ortho-card__image">
            <img src="https://kosekikai.or.jp/wp-content/uploads/2026/01/6.png" alt="大人の矯正治療" loading="lazy" decoding="async">
          </div>
          <div class="ortho-card__content">
            <h3 class="ortho-card__tag">大人の矯正治療</h3>
            <p class="ortho-card__catch">目立たず、仕上がりにこだわった治療</p>
            <p class="ortho-card__sub">Adult orthodontic</p>

            <div class="ortho-card__bottom">
              <div class="ortho-card__thumb pc_only">
                <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-20-scaled.jpg" alt="治療説明" class="img_size" loading="lazy" decoding="async">
              </div>
              <div class="txt_box">
                <p class="ortho-card__text">
                  見た目の美しさだけでなく、将来まで安定した噛み合わせを重視した矯正治療を行っています。
                  「目立たない」マウスピース型矯正装置にも対応し、生活スタイルに配慮した治療が可能です。
                  Eラインや口元のバランスも丁寧に分析し、顔全体の調和を考えた治療計画を立てます。
                  治療期間の短縮よりも、噛み合わせや仕上がりの完成度を大切にしています。
                </p>
                <a href="<?php echo home_url(); ?>/otona/" class="ortho-card__more">詳しく見る<span>»</span></a>
              </div>
            </div>
          </div>
        </article>

        <!-- 子どもの治療 -->
        <article class="ortho-card">
          <div class="ortho-card__image">
            <img src="https://kosekikai.or.jp/wp-content/uploads/2026/01/5.png" alt="子どもの矯正治療" loading="lazy" decoding="async">
          </div>
          <div class="ortho-card__content">
            <h3 class="ortho-card__tag">子どもの矯正治療</h3>
            <p class="ortho-card__catch">成長を味方に、将来につながる治療</p>
            <p class="ortho-card__sub">Child orthodontic</p>

            <div class="ortho-card__bottom">
              <div class="ortho-card__thumb pc_only">
                <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-39-scaled.jpg" alt="歯科治療中" class="img_size" loading="lazy" decoding="async">
              </div>
              <div class="txt_box">
                <p class="ortho-card__text">
                  子どもの矯正治療は、歯並びだけでなく顎の成長や発育を正しく導くことが大切です。
                  成長段階に応じた診断を行い、無理のない治療計画を立てています。
                  顎の大きさやバランスを整えることで、将来永久歯がきれいに並ぶ土台をつくります。
                  お子さま本人はもちろん、保護者の方にも分かりやすく説明し、
                  安心して通える矯正治療を心がけています。
                </p>
                <a href="<?php echo home_url(); ?>/for-children/" class="ortho-card__more">詳しく見る<span>»</span></a>
              </div>
            </div>
          </div>
        </article>

      </div>
    </div>
  </div>
</section>

		<!-- ----------------------------------------------診療内容 ------------------------------------------- -->
	<section class="treatment">
		<div class="container">
			<div class="treatment_wrap">
				<picture class="treatment_img">
					<source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/top/treatment_sp.webp" media="(max-width: 767px)" />
					<img src="<?php echo get_template_directory_uri(); ?>/assets/images/top/treatment.webp" alt="マウスピースを持ち、笑顔を見せる女性の口元" width="922" height="590" loading="lazy" decoding="async">
				</picture>
				<div class="treatment_body">
					<div class="">
						<h2 class="shippori sec_ttl1"><span>診療内容</span><br>TREATMENT</h2>
						<h3 class="shippori sec_ttl1_sub red">骨格矯正から、インビザライン<br>ホワイトニングまで、<br>お口の健康と審美をあなたに</h3>
						<p>矯正治療の専門医として、患者様のライフステージや治療に対する考えを尊重し、痛みやリスクを最小限にした、思いやりのある治療を行います。</p>
						<!-- <p class="linkBT"><a href="">診療内容を詳しく見る</a></p> -->
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- ----------------------------------------------
		診療内容
		------------------------------------------- -->

	<div class="treatment_btm">
		<div class="container treatment_btm_wrap">
			<div class="treatment_btm_item treat_item">
				<div class="treat_item_wrap">
					<p class="treat_item_img">
						<img decoding="async" loading="lazy" src="<?php echo get_template_directory_uri() ?>/assets/images/top/treatment_img01.webp" alt="笑顔の女性" width="300" height="350">
					</p>
					<h4 class="treat_item_ttl shippori">骨格矯正</h4>
					<p class="treat_item_txt">歯並びを治すだけでなく、調和のとれた口元にすることを大切に治療を行っています。</p>
				</div>
				<p class="treat_item_btn">
					<a class="c-btn" href="<?php echo home_url(); ?>/medical-treatment-contents/body-realignment/">詳しくはこちら</a>
				</p>
			</div>
			<div class="treatment_btm_item treat_item">
				<div class="treat_item_wrap">
					<p class="treat_item_img">
						<img decoding="async" loading="lazy" src="<?php echo get_template_directory_uri() ?>/assets/images/top/treatment_img02.webp" alt="ブラケット装置" width="300" height="350">
					</p>
					<h4 class="treat_item_ttl shippori">ブラケット装置</h4>
					<p class="treat_item_txt">従来のブラケットより歯の動きを妨げることなく、かつ痛みを感じにくい矯正方法です。</p>
				</div>
				<p class="treat_item_btn">
					<a class="c-btn" href="<?php echo home_url(); ?>/medical-treatment-contents/bracket/">詳しくはこちら</a>
				</p>
			</div>
			<div class="treatment_btm_item treat_item">
				<div class="treat_item_wrap">
					<p class="treat_item_img">
						<img decoding="async" loading="lazy" src="<?php echo get_template_directory_uri() ?>/assets/images/top/treatment_img03.webp" alt="マウスピースをはめる口元" width="300" height="350">
					</p>
					<h4 class="treat_item_ttl shippori">マウスピース型<br class="tab">矯正装置</h4>
					<p class="treat_item_txt">透明なマウスピースで目立たず、取り外しが簡単で通院回数が少なく済む矯正治療です。</p>
				</div>
				<p class="treat_item_btn">
					<a class="c-btn" href="<?php echo home_url(); ?>/medical-treatment-contents/invisalign/">詳しくはこちら</a>
				</p>
			</div>
			<div class="treatment_btm_item treat_item">
				<div class="treat_item_wrap">
					<p class="treat_item_img">
						<img decoding="async" loading="lazy" src="<?php echo get_template_directory_uri() ?>/assets/images/top/treatment_img04.webp" alt="矯正中の女性の横顔" width="300" height="350">
					</p>
					<h4 class="treat_item_ttl shippori">保険適用の矯正</h4>
					<p class="treat_item_txt">特定の症状に限り、保険が適用されます。顎変形症の保険診療も行っています。</p>
				</div>
				<p class="treat_item_btn">
					<a class="c-btn" href="<?php echo home_url(); ?>/medical-treatment-contents/insurance/">詳しくはこちら</a>
				</p>
			</div>
			<div class="treatment_btm_item treat_item">
				<div class="treat_item_wrap">
					<p class="treat_item_img">
						<img decoding="async" loading="lazy" src="<?php echo get_template_directory_uri() ?>/assets/images/top/treatment_img06.webp" alt="笑顔で歯を見せる女性" width="300" height="350">
					</p>
					<h4 class="treat_item_ttl shippori">ホワイトニング</h4>
					<p class="treat_item_txt">ご自宅や医院で、歯を削らずに白くし、あなたの口元を美しくします。</p>
				</div>
				<p class="treat_item_btn">
					<a class="c-btn" href="<?php echo home_url(); ?>/medical-treatment-contents/whitening/">詳しくはこちら</a>
				</p>
			</div>
			<div class="treatment_btm_item treat_item">
				<div class="treat_item_wrap">
					<p class="treat_item_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-26-1.jpg" alt="カウンセリング" width="300" height="350">
					</p>
					<h4 class="treat_item_ttl shippori">カウンセリング</h4>
					<p class="treat_item_txt">初診相談、初診時検査、診断・治療計画書についてはこちらをご覧ください。</p>
				</div>
				<p class="treat_item_btn">
					<a class="c-btn" href="<?php echo home_url(); ?>/medical-treatment-contents/counseling/">詳しくはこちら</a>
				</p>
			</div>
		</div>
	</div>
	
	
	
		<!-- ----------------------------------------------成人矯正歯科保証制度 ------------------------------------------- -->
	<section class="guarantee top-guarantee">
		<div class="guarantee__cont">
			<div class="guarantee__continner">
				<div class="container">
					<div class="flexL">
						<h2 class="shippori sec_ttl1"><span>成人矯正歯科保証制度</span><br>GUARANTEE</h2>
						<h3 class="red shippori sec_ttl1_sub">日本矯正歯科学会認定医<br>だからこそできる。</h3>
						<p>当院で矯正歯科治療を始められる患者さまには、日本矯正歯科学会認定医専用の「成人矯正歯科治療保証制度」をご利用いただくことができます。<br>動的治療が完了した後、「後戻り」の状態になられ、当医院で再治療を希望される場合、税込15万円までは追加費用なしで再治療を受けていただけます。
						</p>
					</div>
				</div>
			</div>
		</div>
		<div class="container">
			<div class="guarantee__box">
				<div class="container">
					<h3 class="guarantee__ttl">成人矯正歯科治療<br class="sp">保証制度とは</h3>
					<div class="flex guarantee__boxflex">
						<div class="guarantee__boxflexitem">
							<div class="flex">
								<p class="guarantee__boxnumber">1</p>
								<p class="guarantee__boxtext">後戻りした場合に、保険に加入していただくと
									税込15万円までは追加費用なしで再治療を受けられる。</p>
							</div>
							<figure><img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-42-scaled.jpg" alt="歯科治療中" width="570" height="195" loading="lazy" decoding="async"></figure>
						</div>
						<div class="guarantee__boxflexitem">
							<div class="flex">
								<p class="guarantee__boxnumber">2</p>
								<p class="guarantee__boxtext">保定期間開始日の1年後から4年間の保証期間内に
									再治療を受けられる。</p>
							</div>
							<figure><img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-37-scaled.jpg" alt="歯科治療中" width="570" height="195" loading="lazy" decoding="async"></figure>
						</div>
					</div>
					<h4 class="guarantee__subttl">特徴</h4>
					<ul class="guarantee__list">
						<li class="guarantee__item"><span>✓</span>最低年に一回、定期メンテナンス(口腔状態の診察)を受けていただく事が必要です。</li>
						<li class="guarantee__item"><span>✓</span> 無償で再治療を受けられる「後戻りの状態」については、所定の基準に照らして判断されます。</li>
					</ul>
				</div><!-- //guarantee__box -->
			</div>
		</div>

	</section>

<!------------------- 理事長ご挨拶 ------------------->
<div class="staff">
  <div class="staff-container">
    <div class="staff-sec_ttl1">
      <h2>理事長ごあいさつ</h2><br><span>GREETING</span>
    </div>
    <div class="staff-con">
      <div class="staff-img">
        <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-17-scaled.jpg" alt="理事長 小跡 清隆" loading="lazy" decoding="async">
        <p class="staff-name">理事長 小跡 清隆</p>
      </div>
      <div class="staff-text">
        <p class="staff-sub-title">患者さまの笑顔のために、<br>リスクの少ない矯正治療。</p>
        <div class="affiliations">
          <p class="affiliation-title">所属学会</p>
          <ul class="affiliation-list">
            <li>日本矯正歯科学会</li>
            <li>日本臨床矯正歯科医会</li>
            <li>アメリカ矯正歯科医会インターナショナル会員</li>
            <li>World Federation of Orthodontics Active member</li>
            <li>中四国矯正歯科学会</li>
            <li>広島矯正歯科医会</li>
            <li>日本歯科医師会</li>
          </ul>
        </div>
		  <div class="top_faq_btn">
				<a class="c-btn2" href="<?php echo home_url(); ?>/greeting/">理事長挨拶について詳しく見る</a>
			</div>
      </div>
    </div>
   
    <!-- 院長の情報を追加 -->
    <div class="staff-con reversed">
      <div class="staff-text">
        <p class="staff-sub-title">長く通う矯正歯科だからこそ<br>楽しめる雰囲気を大切にしています。</p>
        <p>
          矯正治療は数回の通院で終わるものではなく、長期間にわたる治療です。だからこそ、患者さまとの信頼関係が大切だと感じています。<br>治療中は関係ない話題や冗談を交えて、リラックスできる雰囲気を作るよう心掛けています。そうすることで、患者さまも治療の不安を感じにくくなり、私も気軽にお願いできるようになります。
        </p>
        <div class="affiliations">
          <p class="affiliation-title">所属学会</p>
          <ul class="affiliation-list">
            <li>広島大学病院 歯科矯正科 診療医</li>
            <li>日本矯正歯科学会 認定医</li>
          </ul>
        </div>
      </div>
      <div class="staff-img">
        <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/koseki-19-scaled.jpg" alt="院長 小跡 弘幸" loading="lazy" decoding="async">
        <p class="staff-name">院長 小跡 弘幸</p>
      </div>
    </div>
  </div>
</div>



	<!------------------- 症例集 ------------------->
	<section class="beforeafter" id="case">
  <div class="beforeafter__inner">

    <!-- 左カラム：ドクター写真 ＋ 縦書きキャッチコピー -->
    <div class="beforeafter__left">
      <div class="beforeafter__doctor">
        <!-- ドクター写真差し替え -->
        <!-- <img src="img/doctor.jpg" alt="ドクター写真" loading="lazy" decoding="async"> -->
      </div>
      <p class="beforeafter__catch">
        <span>もっと好きになれる、</span>
        <span>わたしの笑顔。</span>
      </p>
    </div>

    <!-- 右カラム：見出し ＋ 症例グリッド -->
    <div class="beforeafter__right">
      <p class="beforeafter__eyebrow">こんなに変わる、</p>
      <h2 class="beforeafter__title">「治療前」と「治療後」</h2>

      <div class="beforeafter__grid">
		  
		  <!-- 症例 1：マウスピース矯正 -->
        <article class="case">
          <div class="case__label">
            <span class="case__label-num">症例1</span>
            <span class="case__label-text">マウスピース矯正</span>
          </div>
          <div class="case__images">
            <figure class="case__img">
              <span class="case__badge case__badge--before">BEFORE</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2026/04/before-1.webp" alt="症例2 治療前" loading="lazy" decoding="async">
            </figure>
            <figure class="case__img">
              <span class="case__badge case__badge--after">AFTER</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2026/04/after-1.webp" alt="症例2 治療後" loading="lazy" decoding="async">
            </figure>
          </div>
          <p class="case__desc">
歯並びのガタガタ（叢生）を改善したい。歯並びをキレイにしたい。
          </p>
        </article>

        <!-- 症例 2：マウスピース矯正（前歯のデコボコ） -->
        <article class="case">
          <div class="case__label">
            <span class="case__label-num">症例2</span>
            <span class="case__label-text">ワイヤー矯正</span>
          </div>
          <div class="case__images">
            <figure class="case__img">
              <span class="case__badge case__badge--before">BEFORE</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/httpswww.claire-shika.compreventive.png" alt="症例1 治療前" loading="lazy" decoding="async">
            </figure>
            <figure class="case__img">
              <span class="case__badge case__badge--after">AFTER</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/httpswww.claire-shika.compreventive-1.png" alt="症例1 治療後" loading="lazy" decoding="async">
            </figure>
          </div>
          <p class="case__desc">
            前歯の噛み合わせが深くて、前歯が出ていて歯茎が出る（ガミースマイル）のを引っ込めて、口元を改善したい
          </p>
        </article>

        <!-- 症例 3：部分矯正（すきっ歯） -->
        <article class="case">
          <div class="case__label">
            <span class="case__label-num">症例3</span>
            <span class="case__label-text">マルチブラケット</span>
          </div>
          <div class="case__images">
            <figure class="case__img">
              <span class="case__badge case__badge--before">BEFORE</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/before-19.png" alt="症例3 治療前" loading="lazy" decoding="async">
            </figure>
            <figure class="case__img">
              <span class="case__badge case__badge--after">AFTER</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/after-15.png" alt="症例3 治療後" loading="lazy" decoding="async">
            </figure>
          </div>
          <p class="case__desc">
            物が噛みにくい。上下の前歯が噛み合わないのを治したい。
          </p>
        </article>

        <!-- 症例 4：小児矯正（受け口） -->
        <article class="case">
          <div class="case__label">
            <span class="case__label-num">症例4</span>
            <span class="case__label-text">マルチブラケット</span>
          </div>
          <div class="case__images">
            <figure class="case__img">
              <span class="case__badge case__badge--before">BEFORE</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/before-20.png" alt="症例4 治療前" loading="lazy" decoding="async">
            </figure>
            <figure class="case__img">
              <span class="case__badge case__badge--after">AFTER</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/after-16.png" alt="症例4 治療後" loading="lazy" decoding="async">
            </figure>
          </div>
          <p class="case__desc">
            八重歯になっていて前歯がデコボコしているのを治したい。
          </p>
        </article>

        <!-- 症例 5：マウスピース＋ワイヤー併用（叢生） -->
        <article class="case">
          <div class="case__label">
            <span class="case__label-num">症例5</span>
            <span class="case__label-text">マルチブラケット </span>
          </div>
          <div class="case__images">
            <figure class="case__img">
              <span class="case__badge case__badge--before">BEFORE</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/before-21.png" alt="症例5 治療前" loading="lazy" decoding="async">
            </figure>
            <figure class="case__img">
              <span class="case__badge case__badge--after">AFTER</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/after-17.png" alt="症例5 治療後" loading="lazy" decoding="async">
            </figure>
          </div>
          <p class="case__desc">
            すきっ歯。上下前歯の中心のずれ。切端咬合。歯並びをキレイにしたい。
          </p>
        </article>

        <!-- 症例 6：ワイヤー矯正（開咬） -->
        <article class="case">
          <div class="case__label">
            <span class="case__label-num">症例6</span>
            <span class="case__label-text">マルチブラケット</span>
          </div>
          <div class="case__images">
            <figure class="case__img">
              <span class="case__badge case__badge--before">BEFORE</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/before-22.png" alt="症例6 治療前" loading="lazy" decoding="async">
            </figure>
            <figure class="case__img">
              <span class="case__badge case__badge--after">AFTER</span>
				<img src="https://kosekikai.or.jp/wp-content/uploads/2025/11/after-18.png" alt="症例6 治療後" loading="lazy" decoding="async">
            </figure>
          </div>
          <p class="case__desc">
            下の前歯が出ていて、歯が凸凹しているのを揃えて、口元を引っ込めたい
          </p>
        </article>

      </div><!-- /.beforeafter__grid -->
    </div><!-- /.beforeafter__right -->

  </div><!-- /.beforeafter__inner -->
  <div class="beforeafter__btn-wrap">
	  <a href="https://kosekikai.or.jp/case/" class="beforeafter__btn">症例一覧はこちら</a>
		</div>
</section>
	<!-- ----------------- 症例集 ----------------- -->
		<!-- ----------------------------------------------歯並びの種類 ------------------------------------------- -->
	<section class="alignmen">
		<div class="container">
			<h2 class="shippori sec_ttl2"><span>歯並びの種類</span><br>ALIGNMENT</h2>
			<div class="alignmen_wrap">
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">そう生</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2025/11/before-20.png" alt="そう生" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/crowd/">詳しくはこちら</a>
				</div>
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">上顎前突</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2025/01/bd3c766d133434e74dc69e037298dbe1.jpg" alt="上顎前突" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/maxillaryprognathism/">詳しくはこちら</a>
					<!-- <a class="alignmen_btn c-btn" href="">詳しくはこちら</a> -->
				</div>
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">下顎前突</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2025/03/1.png" alt="下顎前突" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/mandibular-prognathism/">詳しくはこちら</a>
				</div>
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">上下顎前突</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2026/06/af7804057ab7b005f5c1fc84cda3e004-scaled-1.jpg" alt="上下顎前突" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/topandbottom/">詳しくはこちら</a>
				</div>
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">開咬</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2025/11/before-19.png" alt="開咬" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/open-bite/">詳しくはこちら</a>
				</div>
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">過蓋咬合</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2025/07/dbb2ade004f4a522d1d9af8f13f56a10.png" alt="過蓋咬合" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/overbite/">詳しくはこちら</a>
				</div>
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">空隙歯列</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2025/11/before-21.png" alt="空隙歯列" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/diatomia/">詳しくはこちら</a>
				</div>
				<div class="alignmen_item">
					<h3 class="alignmen_ttl shippori">先天性欠如</h3>
					<p class="alignmen_img">
						<img decoding="async" loading="lazy" src="https://kosekikai.or.jp/wp-content/uploads/2026/07/before02.jpg" alt="先天性欠如" width="200" height="110">
					</p>
					<a class="alignmen_btn c-btn" href="https://kosekikai.or.jp/anodontia/">詳しくはこちら</a>
				</div>
			</div>
		</div>
	</section>
	<!--============================== ▼支払いシミュレーション ==============================-->
<section class="paymentsec">
  <!-- 見出し -->
  <div class="staff-sec_ttl1">
      <h2>支払方法</h2><br><span>PRICE</span>
    </div>

  <div class="payout">
    <div class="paytxtbox">
      <div class="paymark">
        <p class="marker"><span>現金、クレジットカード</span></p>
        <p class="marker"><span>デンタルローンでの決済可能</span></p>

      </div>
      <div class="payp">
        <p class="payptxt">当院では、現金、クレジットカード、デンタルローンで決済を行えます。<br>
          クレジットカード決済は（VISA／MASTER／JCB／AMEX）に対応しています。</p>
		  <div class="beforeafter__btn-wrap">
	  <a href="<?php echo home_url(); ?>/price/" class="beforeafter__btn">料金表を見る</a>
		</div>
      </div>
    </div>
    <div class="payimg">
      <figure class="text-center"><img
          src="https://kosekikai.or.jp/wp-content/uploads/2026/02/credit.png"
          alt="支払方法" loading="lazy" decoding="async"></figure>
    </div>
  </div>
  <!-- ▼ 料金一覧 ▼ -->
  <section class="pay-sim">
    <h3 class="pay-sim__ttl">「治療費用」</h3>
    <div class="pay-sim__cards">
      <div class="pay-sim__inner w95">
        <!-- 左カード：インビザライン部分矯正 -->
        <article class="pay-card">
          <h3 class="pay-card__headline">マウスピース矯正<br class="sp_only">(インビザライン)</h3>
          <div class="pay-card__inner">
            <figure class="pay-card__img">
              <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/pay2-scaled.png"
                alt="インビザライン(スピード矯正)" loading="lazy" decoding="async">
            </figure>
            <div class="pay-card__right">
              <p class="pay-card__lead">総額 <span class="tax">(税込)</span></p>
				<p class="pay-card__monthly">649,000<span>円〜</span></p>
            </div>
          </div>
        </article>

        <!-- 右カード：マルチブラケット -->
        <article class="pay-card">
          <h3 class="pay-card__headline">ワイヤー矯正<br class="sp_only">（ブラケット矯正）</h3>
          <div class="pay-card__inner">
            <figure class="pay-card__img">
              <img src="https://kosekikai.or.jp/wp-content/uploads/2026/02/pay1-scaled.png"
                alt="マルチブラケット（ワイヤー矯正）" loading="lazy" decoding="async">
            </figure>
            <div class="pay-card__right">
              <p class="pay-card__lead">総額<span class="tax">(税込)</span></p>
				<p class="pay-card__monthly">660,000<span>円〜</span></p>
            </div>
          </div>
        </article>
      </div>
		<div class="pay-sim__loan">
  <p class="pay-sim__loan-text">
    デンタルローンをご利用いただくことで、月々のお支払い額を事前に確認できます。<br>スマートフォンからシミュレーションも可能です。
  </p>

  <div class="pay-sim__loan-banner">
    <a href="https://www.eposcard.co.jp/dental_cre/index.html?root=dental_clinic" target="_blank" rel="noopener">
      <picture>
        <source
          media="(max-width: 768px)"
          srcset="<?php echo get_template_directory_uri(); ?>/assets/images/price/dental-bannersp.jpg"
        >
        <img
          src="<?php echo get_template_directory_uri(); ?>/assets/images/price/dental-bannerpc.jpg"
          alt="エポスのデンタルクレジット 分割払いでサポートします" loading="lazy" decoding="async">
      </picture>
    </a>
  </div>

  <div class="pay-sim__loan-link-wrap">
    <a class="pay-sim__loan-link" href="<?php echo esc_url(home_url('/price/#dental-loan')); ?>">
      デンタルローンについて詳しく見る
    </a>
  </div>
</div>
    </div>
  </section>
</section>
<!-- ----------------------------------------------よくある質問 ------------------------------------------- -->
<section class="top_faq">
  <div class="container">
    <h2 class="shippori sec_ttl1"><span>よくある質問</span><br />Q&A</h2>
    <section class="top_faq_wrap faqArea">
      <div class="faqWrap">
        <div class="question">
          <div class="hidden_box">
            <span>矯正治療にはどんな方法がありますか？</span>
            <label for="faq1">+</label> <input type="checkbox" id="faq1" />
            <div class="hidden_show">
              <div class="answer flex">
                <p>
                  矯正治療には、取り外しのできる装置や口の中に入ったままの固定式装置などいろいろ使用します。取り外しのできる装置には、歯を移動させるために、口の中で使用するものと口の外で使うものとがあります。
                  <br />
                  <br />
                  取り外しのできない装置は、歯に固定するので、より効果が得られ、広い範囲の治療に適応できるので多く用いられています。歯並びの状態により矯正歯科医が現状を診断し、装置を決定しますので、説明をよく聞いてください。
                </p>
              </div>
            </div>
          </div>
          <div class="hidden_box">
            <span>矯正治療は何歳くらいが時期的にいいでしょうか？</span>
            <label for="faq2">+</label> <input type="checkbox" id="faq2" />
            <div class="hidden_show">
              <div class="answer flex">
                <p>
                  これまで矯正治療は、子どもだけのものと思われがちでしたが、大人になってからでも治療ができます。ですから、矯正治療にはほとんど年齢制限はないといえるでしょう。治療の時期についてですが、悪い歯並びにはいろいろな形のものがあり、その原因や状態、程度は個人によってまったく違っています。<br />
                  <br />
                  ですから、治療の時期も一定ではありません。たとえば、上下の顎の骨に大きなズレがあるような受け口や出っ歯は、顎の骨が成長をしている時になるべく早く、乳歯の時期から治療を必要とすることもあります。<br />
                  <br />
                  一方、永久歯が生え揃ってから治療した方が、短期間に効率よく治療できる場合があります。このように、症例により治療の時期が違うので、一概に時期的には何歳頃が最適かということはできません。この意味からも、なるべく早く矯正歯科医に相談することが望ましいのです。
                </p>
              </div>
            </div>
          </div>
          <div class="hidden_box">
            <span>子どものうちから始めることのメリットは何ですか？</span>
            <label for="faq3">+</label> <input type="checkbox" id="faq3" />
            <div class="hidden_show">
              <div class="answer flex">
                <p>
                  成長を利用した治療ができるために、顎の成長を抑制したり促したりして治すことができ、歯を抜かずに治療できる可能性が高くなります。骨格と歯並びの両方から治療していけるために、最初のうちは装置も比較的シンプルなものや、取り外しのできる装置で治療を進めていくとこができることがメリットといえます。
                </p>
              </div>
            </div>
          </div>
          <div class="hidden_box">
            <span>子どもの歯ならびの問題点の指標は？</span>
            <label for="faq4">+</label> <input type="checkbox" id="faq4" />
            <div class="hidden_show">
              <div class="answer flex">
                <p>
                  ●6歳臼歯（第一大臼歯：前から6番目の歯）は正常に生えてきたか<br />
                  ●上顎の2本の前歯の隣には隙間があって乳歯の前歯が並んでいるか<br />
                  隣の乳歯の前歯が抜けている場合はその隙間が7mmくらいあるかどうか<br />
                  ●乳歯の前歯は自然に永久歯に生え替わったか<br />
                  ●側切歯（前から2番目の永久歯）は歯列からねじれずに並んでいるかどうか<br />
                  ●上下の前歯で上の前歯が下の前歯の前で噛み合っているかどうか<br />
                  ●指しゃぶりや舌を出すくせがないかどうか<br />
                  ●奥歯を噛み合わせて前歯が噛み合っているかどうか。離れていないかどうか
                </p>
              </div>
            </div>
          </div>
          <div class="hidden_box">
            <span
              >悪い歯並びをそのままにしておくと、どういう影響がありますか？</span
            >
            <label for="faq5">+</label> <input type="checkbox" id="faq5" />
            <div class="hidden_show">
              <div class="answer flex">
                <p>
                  歯をよくみがけない部分ができて、虫歯や歯肉炎、歯槽膿漏の原因にもなり、歯の寿命を短くします。<br />
                  歯は食べ物を噛みくだき、すりつぶして消化しやすくするので、歯が悪いと消化器官だけでなく、発育にも大きな影響を与えます。そのため、きれいな歯並びにする必要があるのです。<br />
                  <br />
                  昔から「健全な精神は健康な体に宿る」といわれますが、歯並びが悪いとそのの性格や考え方にも影響があるものです。治療によって、内気で無口だった人が、快活に変身することが多いのです。
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <div class="top_faq_btn">
      <a class="c-btn2" href="<?php echo home_url(); ?>/faq/"
        >その他のよくある質問を見る</a
      >
    </div>
  </div>
</section>
	
<!--
<section class="sec09">
	<div class="container">
		<h2 class="under_sec_ttl3 shippori">矯正治療のリスク・副作用について</h2>
		<div class="new_sec">
			<ul>
				<li>●治療の初期段階では痛みや不快感が生じやすくなりますが、1週間ほどで慣れていきます。</li>
				<li>●歯の動き方には個人差があるため、予想された治療期間より長くなる場合がございます。</li>
				<li>●装置の使用状況や定期的な通院等、患者さまのご協力の程度が治療結果や期間に影響致します。</li>
				<li>●歯を動かすことで歯根が吸収して短くなったり、歯肉が下がることがあります。</li>
				<li>●ごくまれに歯が骨と癒着していて歯が動かないことがあります。</li>
			</ul>
		</div>
	</div>
</section>

<section class="sec10">
	<div class="container">
		<h2 class="under_sec_ttl3 shippori">未承認医療機器を用いた治療について</h2>
		<div class="new_sec">
			<p>※医療法に基づいて厚生労働省から出されている『医療広告ガイドラインに関するQ&A（2018年8月）』に従って、「限定解除の4要件」を満たすため、以下を掲載します。</p>
			<dl>
				<dt class="shippori red">●未承認医薬品等であること</dt>
				<dd>こせき矯正歯科で導入しているマウスピース型矯正装置(インビザライン)は医薬品医療機器等法(薬機法)において未承認の医療機器です。</dd>

				<dt class="shippori red">●入手経路</dt>
				<dd>
				マウスピース型矯正装置(インビザライン)は、米国アライン・テクノロジー社の製品であり、インビザライン・ジャパン社を介して入手しております。<br>
				以下のページをご覧ください。<br>
				<a class="offSite-Uline" href="https://www.mhlw.go.jp/topics/bukyoku/iyaku/kojinyunyu/050609-1.html" target="_blank" rel="noopener noreferrer">
				個人輸入において注意すべき医薬品等について
				</a><br>
				■本商品の問い合わせ先<br>
				電話：0120-296-303<br>
				Eメール：incognito.jp@mmm.com
				</dd>

				<dt class="shippori red">●国内の承認医薬品等の有無</dt>
				<dd>国内にも同一の性能を有する医薬品医療機器等法（薬機法）の承認を受けているものは存在します。</dd>

				<dt class="shippori red">●諸外国における安全性に係る情報</dt>
				<dd>マウスピース型矯正装置（インビザライン）は、1998年にFDA（米国食品医薬品局）から医療機器として認証を受けていて、これまでに治療を受けた人数は世界で経験者2,000万人以上にのぼりますが、重大な副作用の報告はありません。</dd>
			</dl>

			<p class="shippori red line-height15">
			●マウスピース型矯正装置(インビザライン)は医薬品医療機器等法（薬機法）の未承認の矯正装置であり、医薬品副作用被害救済制度の対象外となる場合があります。
			</p>

			<p>こせき矯正歯科ではマウスピース型矯正装置(インビザライン)を用いた治療の有効性を認め導入をしております。</p>
		</div>
	</div>
</section>
-->
	<!-- ----------------------------------------------感染症対策 ------------------------------------------- -->
	<section class="infection">
		<div class="container">
			<p class="red shippori">INFECTION CONTROL MEASURES</p>
			<h2 class="red shippori">こせき矯正歯科では、<br>徹底した感染症対策を<br>行っております。</h2>
			<div class="infection_contents">
				<ul class="flex">
					<li>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/top/Infection-prevention01.webp" alt="間隔をあけてお並びいただきます" width="195" height="195" loading="lazy" decoding="async">
						<p>間隔をあけて<br>お並びいただきます</p>
					</li>
					<li>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/top/Infection-prevention02.webp" alt="歯科医院内全員のマスク着用徹底" width="195" height="195" loading="lazy" decoding="async">
						<p>歯科医院内全員の<br>マスク着用徹底</p>
					</li>
					<li>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/top/Infection-prevention03.webp" alt="ご来院時の手指消毒のお願い" width="195" height="195" loading="lazy" decoding="async">
						<p>ご来院時の<br>手指消毒のお願い</p>
					</li>
					<li>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/top/Infection-prevention04.webp" alt="ご来院時の体温測定のお願い" width="195" height="195" loading="lazy" decoding="async">
						<p>ご来院時の<br>体温測定のお願い</p>
					</li>
					<li>
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/top/Infection-prevention05.webp" alt="待合室での座席間隔" width="195" height="195" loading="lazy" decoding="async">
						<p>待合室での<br>座席間隔</p>
					</li>
				</ul>
			</div>
		</div>
	</section>
	<!--============================== ▼公式Instagram ==============================-->
<section id="top_ig" class="top-ig-section">
    <div class="staff-sec_ttl1">
      <span>Instagram</span>
    </div>

    <div class="top-ig-inner">
        <?php echo do_shortcode('[instagram-feed feed="1"]'); ?>
    </div>
</section>

	<!-- ----------------------------------------------新着情報 ------------------------------------------- -->
	<section class="news">
		<div class="container">
			<div class="flex">
				<div class="flexL">
					<h2 class="shippori sec_ttl1"><span>お知らせ・コラム</span><br>NEWS</h2>
				</div>
				<div class="flexR">
					<?php
					$args = [
						'post_type' => 'information',
						'posts_per_page' => 5,
					];
					$my_query = new WP_Query($args); ?>

					<?php if ($my_query->have_posts()) : ?>
						<dl class="flex">
							<?php while ($my_query->have_posts()) : $my_query->the_post(); ?>
								<dt class="red"><?php the_time('Y.m.d'); ?></dt>
								<dd><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></dd>
							<?php endwhile; ?>
						</dl>
						<p class="linkBT"><a href="<?php echo home_url(); ?>/information/">過去のお知らせを見る</a></p>
					<?php endif;
					wp_reset_postdata(); ?>

				</div>
			</div>
		</div>
	</section>

</main>


<!-- お問合せ情報読み込み -->
<?php include('tmp/contact-info.php'); ?>
<!--アクセス情報読み込み-->
<?php include('tmp/second-info.php'); ?>
<script>
	jQuery(function ($) {
		var txt = "-";
		$('.hidden_box label').on('click', function() {
			txt = $(this).text();
			if (txt == "+") {
				$(this).text("-");
			} else {
				$(this).text("+");
			}
		});
	});
</script>

<?php get_footer(); ?>