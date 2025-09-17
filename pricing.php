<?php 
$page_title = "料金プラン";
include __DIR__ . '/includes/header.php'; 
?>

<main id="main-content">
    <!-- Hero Banner -->
    <section class="page-hero" style="background: linear-gradient(rgba(26, 35, 126, 0.8), rgba(26, 35, 126, 0.6)), url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-hero-title">料金プラン</h1>
                <p class="page-hero-subtitle">お客様のニーズに合わせた柔軟な料金体系をご用意しています</p>
                <nav class="breadcrumb">
                    <a href="index.php">ホーム</a>
                    <span>/</span>
                    <span>料金プラン</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Pricing Plans Section -->
    <section class="section pricing-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">プラン一覧</h2>
                <p class="section-subtitle animate-on-scroll">初回相談は無料。お客様の状況に最適なプランをお選びいただけます</p>
            </div>
            
            <div class="pricing-grid">
                <!-- Basic Plan -->
                <div class="pricing-card animate-on-scroll">
                    <div class="pricing-header">
                        <div class="plan-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <h3 class="plan-name">ベーシックプラン</h3>
                        <p class="plan-description">初めての車購入や基本的なアドバイスが欲しい方におすすめ</p>
                    </div>
                    
                    <div class="pricing-price">
                        <span class="currency">¥</span>
                        <span class="amount">15,000</span>
                        <span class="period">（税込）</span>
                    </div>
                    
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i>初回相談（60分）</li>
                        <li><i class="fas fa-check"></i>基本的な車種比較</li>
                        <li><i class="fas fa-check"></i>予算設定アドバイス</li>
                        <li><i class="fas fa-check"></i>メールサポート（1週間）</li>
                        <li><i class="fas fa-check"></i>購入先ディーラー紹介</li>
                        <li class="not-included"><i class="fas fa-times"></i>詳細市場分析</li>
                        <li class="not-included"><i class="fas fa-times"></i>ローン手続きサポート</li>
                        <li class="not-included"><i class="fas fa-times"></i>アフターフォロー</li>
                    </ul>
                    
                    <div class="pricing-footer">
                        <a href="#booking" class="btn btn-outline">
                            <i class="fas fa-shopping-cart"></i>
                            <span>このプランを選ぶ</span>
                        </a>
                    </div>
                </div>

                <!-- Premium Plan (Most Popular) -->
                <div class="pricing-card popular animate-on-scroll">
                    <div class="popular-badge">
                        <i class="fas fa-crown"></i>
                        <span>人気No.1</span>
                    </div>
                    
                    <div class="pricing-header">
                        <div class="plan-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="plan-name">プレミアムプラン</h3>
                        <p class="plan-description">包括的なサポートで安心の車選びを実現したい方におすすめ</p>
                    </div>
                    
                    <div class="pricing-price">
                        <span class="currency">¥</span>
                        <span class="amount">35,000</span>
                        <span class="period">（税込）</span>
                    </div>
                    
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i>詳細コンサルティング（120分×2回）</li>
                        <li><i class="fas fa-check"></i>詳細市場分析レポート</li>
                        <li><i class="fas fa-check"></i>リセールバリュー分析</li>
                        <li><i class="fas fa-check"></i>ローン・リース手続きサポート</li>
                        <li><i class="fas fa-check"></i>保険選定アドバイス</li>
                        <li><i class="fas fa-check"></i>ディーラー交渉サポート</li>
                        <li><i class="fas fa-check"></i>電話・メールサポート（1ヶ月）</li>
                        <li><i class="fas fa-check"></i>納車後フォローアップ</li>
                    </ul>
                    
                    <div class="pricing-footer">
                        <a href="#booking" class="btn btn-primary">
                            <i class="fas fa-shopping-cart"></i>
                            <span>このプランを選ぶ</span>
                        </a>
                    </div>
                </div>

                <!-- Enterprise Plan -->
                <div class="pricing-card animate-on-scroll">
                    <div class="pricing-header">
                        <div class="plan-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h3 class="plan-name">エンタープライズプラン</h3>
                        <p class="plan-description">法人様や高級車購入、複数台購入をお考えの方におすすめ</p>
                    </div>
                    
                    <div class="pricing-price">
                        <span class="currency">¥</span>
                        <span class="amount">70,000</span>
                        <span class="period">（税込）</span>
                    </div>
                    
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i>フルコンサルティング（無制限）</li>
                        <li><i class="fas fa-check"></i>カスタム分析レポート</li>
                        <li><i class="fas fa-check"></i>複数車種同時比較</li>
                        <li><i class="fas fa-check"></i>法人向け税務アドバイス</li>
                        <li><i class="fas fa-check"></i>専任コンサルタント配置</li>
                        <li><i class="fas fa-check"></i>優先サポート（24時間以内回答）</li>
                        <li><i class="fas fa-check"></i>継続フォローアップ（6ヶ月）</li>
                        <li><i class="fas fa-check"></i>特別ディーラー紹介</li>
                    </ul>
                    
                    <div class="pricing-footer">
                        <a href="#booking" class="btn btn-outline">
                            <i class="fas fa-shopping-cart"></i>
                            <span>このプランを選ぶ</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="pricing-note animate-on-scroll">
                <div class="note-content">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <h4>初回相談無料</h4>
                        <p>どのプランが最適かわからない方は、まず無料相談をご利用ください。お客様の状況をお聞きして、最適なプランをご提案いたします。</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Services Section -->
    <section class="section additional-services" style="background: var(--gray-50);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">追加サービス</h2>
                <p class="section-subtitle animate-on-scroll">基本プランに追加できるオプションサービス</p>
            </div>
            
            <div class="services-grid">
                <div class="service-item animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <h3>契約書類チェック</h3>
                    <p>購入契約書、ローン契約書の内容確認とアドバイス</p>
                    <div class="service-price">¥8,000</div>
                </div>
                
                <div class="service-item animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>メンテナンス計画</h3>
                    <p>購入後のメンテナンススケジュールと費用計画の作成</p>
                    <div class="service-price">¥12,000</div>
                </div>
                
                <div class="service-item animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h3>下取り・売却サポート</h3>
                    <p>現在お乗りの車の最適な売却方法と価格交渉サポート</p>
                    <div class="service-price">¥15,000</div>
                </div>
                
                <div class="service-item animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>保険最適化</h3>
                    <p>自動車保険の見直しと最適なプラン選定サポート</p>
                    <div class="service-price">¥10,000</div>
                </div>
                
                <div class="service-item animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3>出張コンサルティング</h3>
                    <p>お客様のご自宅やご指定の場所での対面コンサルティング</p>
                    <div class="service-price">¥20,000</div>
                </div>
                
                <div class="service-item animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>同行サービス</h3>
                    <p>ディーラー訪問や試乗時の専門家同行サービス</p>
                    <div class="service-price">¥25,000</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section faq-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">よくあるご質問</h2>
                <p class="section-subtitle animate-on-scroll">料金プランに関するよくあるご質問にお答えします</p>
            </div>
            
            <div class="faq-container">
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>支払い方法は何がありますか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>銀行振込、クレジットカード（Visa、MasterCard、JCB、American Express）、PayPalでのお支払いが可能です。法人様は請求書払いにも対応しております。</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>キャンセル・返金は可能ですか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>サービス開始前であれば全額返金いたします。サービス開始後は、未実施部分について日割り計算で返金いたします。詳細は利用規約をご確認ください。</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>プラン変更は可能ですか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>はい、サービス期間中でもプランのアップグレードが可能です。差額をお支払いいただくことで、上位プランのサービスをご利用いただけます。</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>遠方でもサービスを受けられますか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>オンラインでのコンサルティングにより全国対応しております。出張サービスは関東圏内が基本ですが、その他の地域についてもご相談ください。</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>法人割引はありますか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>複数台購入や継続利用の法人様には特別料金をご用意しております。詳細はお問い合わせください。</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Section -->
    <section class="section booking-section" id="booking" style="background: var(--gradient-primary); color: var(--white);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll" style="color: var(--white);">プラン選択・お申し込み</h2>
                <p class="section-subtitle animate-on-scroll" style="color: rgba(255,255,255,0.9);">まずは無料相談からお気軽にお試しください</p>
            </div>
            
            <form class="booking-form animate-on-scroll" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="color: var(--white);">お名前 <span style="color: var(--secondary-color);">*</span></label>
                        <input type="text" class="form-input" placeholder="山田太郎" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: var(--white);">メールアドレス <span style="color: var(--secondary-color);">*</span></label>
                        <input type="email" class="form-input" placeholder="example@email.com" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" style="color: var(--white);">電話番号 <span style="color: var(--secondary-color);">*</span></label>
                        <input type="tel" class="form-input" placeholder="87-9987-6345" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="color: var(--white);">希望プラン <span style="color: var(--secondary-color);">*</span></label>
                        <select class="form-select" required>
                            <option value="">選択してください</option>
                            <option value="free">無料相談</option>
                            <option value="basic">ベーシックプラン（¥15,000）</option>
                            <option value="premium">プレミアムプラン（¥35,000）</option>
                            <option value="enterprise">エンタープライズプラン（¥70,000）</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" style="color: var(--white);">ご希望・ご質問</label>
                    <textarea class="form-textarea" placeholder="追加サービスのご希望やご質問がございましたらお聞かせください" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn btn-secondary" style="width: 100%; font-size: 1.2rem; padding: 1rem;">
                    <i class="fas fa-paper-plane"></i>
                    <span>お申し込み・お問い合わせ</span>
                </button>
                
                <p style="text-align: center; margin-top: 1rem; color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                    <i class="fas fa-shield-alt"></i>
                    お客様の個人情報は厳重に管理いたします
                </p>
            </form>
        </div>
    </section>
</main>

<style>
.page-hero {
    padding: 8rem 0 4rem;
    color: white;
    text-align: center;
}

.page-hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 900;
    margin-bottom: 1rem;
}

.page-hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}

.breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
}

.breadcrumb a {
    color: white;
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.pricing-card {
    background: white;
    border-radius: 1.5rem;
    padding: 2rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    position: relative;
    border: 2px solid transparent;
}

.pricing-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
}

.pricing-card.popular {
    border-color: var(--secondary-color);
    transform: scale(1.05);
}

.pricing-card.popular:hover {
    transform: scale(1.05) translateY(-10px);
}

.popular-badge {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--gradient-secondary);
    color: white;
    padding: 0.5rem 1.5rem;
    border-radius: 2rem;
    font-weight: 600;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.pricing-header {
    text-align: center;
    margin-bottom: 2rem;
}

.plan-icon {
    width: 80px;
    height: 80px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 2rem;
    color: white;
}

.pricing-card.popular .plan-icon {
    background: var(--gradient-secondary);
}

.plan-name {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.plan-description {
    color: var(--gray-600);
    line-height: 1.5;
}

.pricing-price {
    text-align: center;
    margin-bottom: 2rem;
    padding: 1.5rem 0;
    border-top: 1px solid var(--gray-200);
    border-bottom: 1px solid var(--gray-200);
}

.currency {
    font-size: 1.5rem;
    color: var(--gray-600);
    vertical-align: top;
}

.amount {
    font-size: 3rem;
    font-weight: 900;
    color: var(--primary-color);
}

.period {
    font-size: 1rem;
    color: var(--gray-600);
}

.pricing-features {
    list-style: none;
    margin-bottom: 2rem;
}

.pricing-features li {
    display: flex;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--gray-100);
}

.pricing-features li:last-child {
    border-bottom: none;
}

.pricing-features i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
}

.pricing-features .fa-check {
    color: #4caf50;
}

.pricing-features .fa-times {
    color: var(--gray-400);
}

.pricing-features .not-included {
    color: var(--gray-400);
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
}

.btn-outline:hover {
    background: var(--primary-color);
    color: white;
}

.pricing-note {
    background: var(--gray-100);
    border-radius: 1rem;
    padding: 2rem;
    margin-top: 3rem;
}

.note-content {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.note-content i {
    color: var(--primary-color);
    font-size: 1.5rem;
    margin-top: 0.25rem;
}

.note-content h4 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.service-item {
    background: white;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
}

.service-item:hover {
    transform: translateY(-5px);
}

.service-item .service-icon {
    width: 60px;
    height: 60px;
    background: var(--gradient-secondary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
    color: white;
}

.service-item h3 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.service-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--secondary-color);
    margin-top: 1rem;
}

.faq-container {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: white;
    border-radius: 1rem;
    margin-bottom: 1rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    overflow: hidden;
}

.faq-question {
    padding: 1.5rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--gray-50);
    transition: background 0.3s ease;
}

.faq-question:hover {
    background: var(--gray-100);
}

.faq-question h4 {
    color: var(--primary-color);
    margin: 0;
}

.faq-question i {
    color: var(--gray-600);
    transition: transform 0.3s ease;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 1.5rem;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item.active .faq-answer {
    padding: 1.5rem;
    max-height: 200px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

@media (max-width: 768px) {
    .pricing-grid {
        grid-template-columns: 1fr;
    }
    
    .pricing-card.popular {
        transform: none;
    }
    
    .pricing-card.popular:hover {
        transform: translateY(-10px);
    }
    
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Toggle
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            
            // Close all FAQ items
            faqItems.forEach(faq => faq.classList.remove('active'));
            
            // Open clicked item if it wasn't active
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
