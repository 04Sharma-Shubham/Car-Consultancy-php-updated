<?php 
$page_title = "ホーム";
include __DIR__ . '/includes/header.php'; 
?>

<main id="main-content">
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-slider">
            <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            </div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1544636331-e26879cd4d9b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            </div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            </div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            </div>
        </div>
        
        <div class="hero-content">
            <h1 class="hero-title">Car Consultant Proへようこそ</h1>
            <p class="hero-subtitle">プロフェッショナルな自動車コンサルティングサービスで、あなたの理想の車選びを全力でサポートします</p>
            <div class="hero-cta">
                <a href="#booking" class="btn btn-primary">
                    <i class="fas fa-calendar-check"></i>
                    <span>無料相談を予約</span>
                </a>
                <a href="#services" class="btn btn-secondary">
                    <i class="fas fa-info-circle"></i>
                    <span>サービス詳細</span>
                </a>
            </div>
        </div>
        
        <div class="hero-nav">
            <span class="hero-dot active"></span>
            <span class="hero-dot"></span>
            <span class="hero-dot"></span>
            <span class="hero-dot"></span>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="section about" id="about">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">私たちについて</h2>
                <p class="section-subtitle animate-on-scroll">Car Consultant Proは、お客様の理想の車選びを実現する専門コンサルティング会社です</p>
            </div>
            
            <div class="about-content">
                <div class="about-text animate-on-scroll">
                    <h3>なぜCar Consultant Proなのか？</h3>
                    <p>私たちは10年以上の豊富な経験と深い専門知識を持つ自動車コンサルタントチームです。お客様一人ひとりのライフスタイル、予算、ニーズに合わせて、最適な車選びをサポートします。</p>
                    <p>単なる車の販売ではなく、長期的な視点でお客様の満足度を最優先に考えたコンサルティングサービスを提供しています。</p>
                    
                    <ul class="about-features">
                        <li><i class="fas fa-check-circle"></i>10年以上の豊富な経験</li>
                        <li><i class="fas fa-check-circle"></i>中立的な立場でのアドバイス</li>
                        <li><i class="fas fa-check-circle"></i>アフターサポートも充実</li>
                        <li><i class="fas fa-check-circle"></i>全国対応可能</li>
                    </ul>
                    
                    <a href="why-us.php" class="btn btn-primary">
                        <i class="fas fa-arrow-right"></i>
                        <span>詳しく見る</span>
                    </a>
                </div>
                
                <div class="about-image animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Car Consultant Pro チーム">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section services" id="services">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">私たちのサービス</h2>
                <p class="section-subtitle animate-on-scroll">お客様のニーズに合わせた包括的な自動車コンサルティングサービスを提供します</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-search-dollar"></i>
                    </div>
                    <h3>車購入ガイダンス</h3>
                    <p>お客様の予算、用途、好みを詳しくヒアリングし、最適な車種選びから購入まで全工程をサポートします。市場価格の調査や交渉のアドバイスも行います。</p>
                </div>
                
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3>ローン・ファイナンスサポート</h3>
                    <p>各種金融機関との提携により、お客様に最適なローン商品をご提案。金利比較から審査サポートまで、資金調達を全面的にバックアップします。</p>
                </div>
                
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3>車種比較・分析</h3>
                    <p>複数の候補車種について、性能、燃費、安全性、コストパフォーマンスなど多角的に比較分析。データに基づいた客観的な評価をご提供します。</p>
                </div>
                
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>リセールバリューコンサルティング</h3>
                    <p>将来の売却を見据えた車選びをサポート。市場動向の分析により、資産価値を保ちやすい車種や仕様をアドバイスします。</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="section partners" id="partners">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">パートナー企業</h2>
                <p class="section-subtitle animate-on-scroll">信頼できる自動車メーカー・ディーラーとの強固なパートナーシップ</p>
            </div>
            
            <div class="partners-grid">
                <div class="partner-logo animate-on-scroll">
                    <img src="https://logos-world.net/wp-content/uploads/2021/03/Toyota-Logo.png" alt="Toyota">
                </div>
                <div class="partner-logo animate-on-scroll">
                    <img src="https://logos-world.net/wp-content/uploads/2021/03/Honda-Logo.png" alt="Honda">
                </div>
                <div class="partner-logo animate-on-scroll">
                    <img src="https://logos-world.net/wp-content/uploads/2021/03/Nissan-Logo.png" alt="Nissan">
                </div>
                <div class="partner-logo animate-on-scroll">
                    <img src="https://logos-world.net/wp-content/uploads/2021/03/Mazda-Logo.png" alt="Mazda">
                </div>
                <div class="partner-logo animate-on-scroll">
                    <img src="https://imgs.search.brave.com/K7l5seF32WNYwPRow-epspiIRVEvJZ_oexuUcC838LQ/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9icmFu/ZGxvZ29zLm5ldC93/cC1jb250ZW50L3Vw/bG9hZHMvMjAxNC8x/MS9zdWJhcnUtbG9n/by1icmFuZGxvZ29z/Lm5ldF8tMzAweDMw/MC5wbmc" alt="Subaru">
                </div>
                <div class="partner-logo animate-on-scroll">
                    <img src="https://logos-world.net/wp-content/uploads/2021/03/Mitsubishi-Logo.png" alt="Mitsubishi">
                </div>
                <div class="partner-logo animate-on-scroll">
                    <img src="https://logos-world.net/wp-content/uploads/2021/03/Lexus-Logo.png" alt="Lexus">
                </div>
                <div class="partner-logo animate-on-scroll">
                    <img src="https://logos-world.net/wp-content/uploads/2021/03/BMW-Logo.png" alt="BMW">
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="section reviews" id="reviews">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">お客様の声</h2>
                <p class="section-subtitle animate-on-scroll">実際にサービスをご利用いただいたお客様からの喜びの声をご紹介します</p>
            </div>
            
            <div class="reviews-grid">
                <div class="review-card animate-on-scroll">
                    <div class="review-header">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" alt="田中太郎様" class="review-avatar">
                        <div class="review-info">
                            <h4>田中太郎様</h4>
                            <div class="review-rating">★★★★★</div>
                        </div>
                    </div>
                    <p class="review-text">初めての車購入で不安でしたが、Car Consultant Proの丁寧なサポートのおかげで、理想の車に出会えました。予算内で最高の選択ができたと思います。アフターサポートも素晴らしく、本当に感謝しています。</p>
                </div>
                
                <div class="review-card animate-on-scroll">
                    <div class="review-header">
                        <img src="https://imgs.search.brave.com/tmWWgy23pamxFGnP6JKMihxeCD_A07ucnnsUvHz987A/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9mcmVl/Y291bnRyeS5jb20v/Y2RuL3Nob3AvY29s/bGVjdGlvbnMvTWVu/c19BY3RpdmVfQmFu/bmVyLmpwZz92PTE3/NDA2ODgxMTYmd2lk/dGg9NDYw" alt="鈴木花子様" class="review-avatar">
                        <div class="review-info">
                            <h4>鈴木花子様</h4>
                            <div class="review-rating">★★★★★</div>
                        </div>
                    </div>
                    <p class="review-text">ローンの手続きが複雑で困っていましたが、専門スタッフが親身になってサポートしてくれました。金利も想定より良い条件で契約でき、月々の支払いも無理のない範囲に収まりました。</p>
                </div>
                
                <div class="review-card animate-on-scroll">
                    <div class="review-header">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" alt="佐藤次郎様" class="review-avatar">
                        <div class="review-info">
                            <h4>佐藤次郎様</h4>
                            <div class="review-rating">★★★★★</div>
                        </div>
                    </div>
                    <p class="review-text">リセールバリューを重視した車選びをお願いしました。市場動向を詳しく分析してくれて、3年後の売却時も予想以上の価格で売ることができました。プロの知識と経験に感動です。</p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <a href="reviews.php" class="btn btn-primary">
                    <i class="fas fa-comments"></i>
                    <span>すべてのレビューを見る</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Counters Section -->
    <section class="section counters" id="counters">
        <div class="container">
            <div class="counters-grid">
                <div class="counter-item animate-on-scroll">
                    <span class="counter-number" data-target="1250">0</span>
                    <p class="counter-label">総コンサルティング数</p>
                </div>
                <div class="counter-item animate-on-scroll">
                    <span class="counter-number" data-target="1180">0</span>
                    <p class="counter-label">満足顧客数</p>
                </div>
                <div class="counter-item animate-on-scroll">
                    <span class="counter-number" data-target="25">0</span>
                    <p class="counter-label">パートナーブランド数</p>
                </div>
                <div class="counter-item animate-on-scroll">
                    <span class="counter-number" data-target="98">0</span>
                    <p class="counter-label">顧客満足度（%）</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Book Consultancy Section -->
    <section class="section booking" id="booking">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">コンサルティングを予約する</h2>
                <p class="section-subtitle animate-on-scroll">無料相談で、あなたにぴったりの車選びを始めましょう</p>
            </div>
            
            <form class="booking-form animate-on-scroll" id="booking-form">
                <div class="form-group">
                    <label class="form-label">お名前 <span style="color: var(--secondary-color);">*</span></label>
                    <input type="text" class="form-input" placeholder="山田太郎" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">メールアドレス <span style="color: var(--secondary-color);">*</span></label>
                    <input type="email" class="form-input" placeholder="example@email.com" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">電話番号 <span style="color: var(--secondary-color);">*</span></label>
                    <input type="tel" class="form-input" placeholder="87-9987-6345" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">希望車種カテゴリー</label>
                    <select class="form-select" required>
                        <option value="">選択してください</option>
                        <option value="compact">コンパクトカー</option>
                        <option value="sedan">セダン</option>
                        <option value="suv">SUV</option>
                        <option value="minivan">ミニバン</option>
                        <option value="sports">スポーツカー</option>
                        <option value="luxury">ラグジュアリー</option>
                        <option value="electric">電気自動車</option>
                        <option value="other">その他</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">予算範囲</label>
                    <select class="form-select">
                        <option value="">選択してください</option>
                        <option value="under-100">100万円以下</option>
                        <option value="100-200">100万円〜200万円</option>
                        <option value="200-300">200万円〜300万円</option>
                        <option value="300-500">300万円〜500万円</option>
                        <option value="500-800">500万円〜800万円</option>
                        <option value="over-800">800万円以上</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">ご相談内容・ご要望</label>
                    <textarea class="form-textarea" placeholder="車の用途、重視したいポイント、その他ご質問などをお聞かせください"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.2rem; padding: 1rem;">
                    <i class="fas fa-calendar-check"></i>
                    <span>無料相談を予約する</span>
                </button>
                
                <p style="text-align: center; margin-top: 1rem; color: var(--gray-600); font-size: 0.9rem;">
                    <i class="fas fa-shield-alt"></i>
                    お客様の個人情報は厳重に管理し、コンサルティング以外の目的では使用いたしません。
                </p>
            </form>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
