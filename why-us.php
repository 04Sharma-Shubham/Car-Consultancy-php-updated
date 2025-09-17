<?php 
$page_title = "なぜ私たち";
include __DIR__ . '/includes/header.php'; 
?>

<main id="main-content">
    <!-- Hero Banner -->
    <section class="page-hero" style="background: linear-gradient(rgba(26, 35, 126, 0.8), rgba(26, 35, 126, 0.6)), url('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-hero-title">なぜCar Consultant Proなのか</h1>
                <p class="page-hero-subtitle">私たちが選ばれる理由と、お客様への価値提供について</p>
                <nav class="breadcrumb">
                    <a href="index.php">ホーム</a>
                    <span>/</span>
                    <span>なぜ私たち</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- USP Section -->
    <section class="section usp-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">私たちの強み</h2>
                <p class="section-subtitle animate-on-scroll">Car Consultant Proが業界をリードする理由</p>
            </div>
            
            <div class="usp-grid">
                <div class="usp-card animate-on-scroll">
                    <div class="usp-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>信頼性と実績</h3>
                    <p>10年以上の豊富な経験と1,200件以上のコンサルティング実績。お客様満足度98%の信頼できるサービスを提供しています。</p>
                    <ul class="usp-features">
                        <li><i class="fas fa-check"></i>業界経験10年以上</li>
                        <li><i class="fas fa-check"></i>コンサルティング実績1,200件+</li>
                        <li><i class="fas fa-check"></i>顧客満足度98%</li>
                        <li><i class="fas fa-check"></i>リピート率85%</li>
                    </ul>
                </div>
                
                <div class="usp-card animate-on-scroll">
                    <div class="usp-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>専門知識と技術</h3>
                    <p>自動車業界の最新トレンド、技術革新、市場動向を常に把握。データに基づいた科学的なアプローチでコンサルティングを行います。</p>
                    <ul class="usp-features">
                        <li><i class="fas fa-check"></i>認定自動車コンサルタント資格</li>
                        <li><i class="fas fa-check"></i>最新市場データの活用</li>
                        <li><i class="fas fa-check"></i>技術トレンドの把握</li>
                        <li><i class="fas fa-check"></i>継続的な研修・学習</li>
                    </ul>
                </div>
                
                <div class="usp-card animate-on-scroll">
                    <div class="usp-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>お客様第一主義</h3>
                    <p>販売ノルマや特定メーカーへの偏りなし。完全に中立的な立場から、お客様の利益を最優先に考えたアドバイスを提供します。</p>
                    <ul class="usp-features">
                        <li><i class="fas fa-check"></i>完全中立的な立場</li>
                        <li><i class="fas fa-check"></i>販売ノルマなし</li>
                        <li><i class="fas fa-check"></i>透明性のある料金体系</li>
                        <li><i class="fas fa-check"></i>長期的な関係性重視</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="section process-section" style="background: var(--gray-50);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">コンサルティングプロセス</h2>
                <p class="section-subtitle animate-on-scroll">お客様に最適な車選びを実現する、私たちの体系的なアプローチ</p>
            </div>
            
            <div class="process-timeline">
                <div class="process-step animate-on-scroll">
                    <div class="process-number">01</div>
                    <div class="process-content">
                        <h3>初回ヒアリング</h3>
                        <p>お客様のライフスタイル、予算、用途、好みを詳しくお聞きします。オンライン・対面どちらでも対応可能です。</p>
                        <ul>
                            <li>ライフスタイル分析</li>
                            <li>予算設定</li>
                            <li>用途・目的の明確化</li>
                            <li>優先順位の整理</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step animate-on-scroll">
                    <div class="process-number">02</div>
                    <div class="process-content">
                        <h3>市場調査・分析</h3>
                        <p>お客様の条件に合う車種を幅広く調査し、性能、価格、リセールバリューなど多角的に分析します。</p>
                        <ul>
                            <li>候補車種の選定</li>
                            <li>性能・安全性比較</li>
                            <li>価格・コスト分析</li>
                            <li>将来価値の予測</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step animate-on-scroll">
                    <div class="process-number">03</div>
                    <div class="process-content">
                        <h3>提案・プレゼンテーション</h3>
                        <p>分析結果をもとに、お客様に最適な選択肢を分かりやすく提案。疑問点にも丁寧にお答えします。</p>
                        <ul>
                            <li>カスタマイズ提案書</li>
                            <li>比較表・グラフ</li>
                            <li>メリット・デメリット説明</li>
                            <li>質疑応答・相談</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step animate-on-scroll">
                    <div class="process-number">04</div>
                    <div class="process-content">
                        <h3>購入サポート</h3>
                        <p>ディーラー交渉、ローン手続き、保険選びまで、購入に関わる全ての工程をサポートします。</p>
                        <ul>
                            <li>ディーラー紹介・交渉</li>
                            <li>ローン・リース手続き</li>
                            <li>保険選び・手続き</li>
                            <li>納車までのフォロー</li>
                        </ul>
                    </div>
                </div>
                
                <div class="process-step animate-on-scroll">
                    <div class="process-number">05</div>
                    <div class="process-content">
                        <h3>アフターサポート</h3>
                        <p>購入後も継続的にサポート。メンテナンス相談や将来の買い替え時期のアドバイスも行います。</p>
                        <ul>
                            <li>定期フォローアップ</li>
                            <li>メンテナンス相談</li>
                            <li>買い替え時期の提案</li>
                            <li>トラブル時のサポート</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="section team-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">プロフェッショナルチーム</h2>
                <p class="section-subtitle animate-on-scroll">経験豊富な専門家があなたの車選びをサポートします</p>
            </div>
            
            <div class="team-grid">
                <div class="team-member animate-on-scroll">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="代表取締役 山田太郎">
                    </div>
                    <div class="team-info">
                        <h3>山田太郎</h3>
                        <p class="team-role">代表取締役・シニアコンサルタント</p>
                        <p class="team-description">自動車業界歴15年。大手ディーラーでの営業経験を経て、お客様第一のコンサルティング会社を設立。</p>
                        <div class="team-credentials">
                            <span>認定自動車コンサルタント</span>
                            <span>ファイナンシャルプランナー</span>
                        </div>
                    </div>
                </div>
                
                <div class="team-member animate-on-scroll">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="シニアコンサルタント 田中花子">
                    </div>
                    <div class="team-info">
                        <h3>田中花子</h3>
                        <p class="team-role">シニアコンサルタント</p>
                        <p class="team-description">自動車メーカーでの商品企画経験12年。技術的な観点から最適な車選びをサポートします。</p>
                        <div class="team-credentials">
                            <span>自動車技術士</span>
                            <span>安全性評価専門家</span>
                        </div>
                    </div>
                </div>
                
                <div class="team-member animate-on-scroll">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="ファイナンシャルアドバイザー 佐藤次郎">
                    </div>
                    <div class="team-info">
                        <h3>佐藤次郎</h3>
                        <p class="team-role">ファイナンシャルアドバイザー</p>
                        <p class="team-description">金融業界出身。ローン・リース・保険など、車購入に関わる金融面を専門的にサポートします。</p>
                        <div class="team-credentials">
                            <span>ファイナンシャルプランナー1級</span>
                            <span>保険募集人資格</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Section -->
    <section class="section comparison-section" style="background: var(--gray-50);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">他社との違い</h2>
                <p class="section-subtitle animate-on-scroll">Car Consultant Proが選ばれる理由を他社と比較してご紹介</p>
            </div>
            
            <div class="comparison-table animate-on-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>比較項目</th>
                            <th class="highlight">Car Consultant Pro</th>
                            <th>一般的なディーラー</th>
                            <th>他社コンサルタント</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>中立性</td>
                            <td class="highlight"><i class="fas fa-check-circle"></i> 完全中立</td>
                            <td><i class="fas fa-times-circle"></i> 自社商品優先</td>
                            <td><i class="fas fa-minus-circle"></i> 限定的</td>
                        </tr>
                        <tr>
                            <td>専門知識</td>
                            <td class="highlight"><i class="fas fa-check-circle"></i> 業界横断的</td>
                            <td><i class="fas fa-minus-circle"></i> 自社商品のみ</td>
                            <td><i class="fas fa-check-circle"></i> 専門的</td>
                        </tr>
                        <tr>
                            <td>アフターサポート</td>
                            <td class="highlight"><i class="fas fa-check-circle"></i> 継続的サポート</td>
                            <td><i class="fas fa-minus-circle"></i> 販売後は限定的</td>
                            <td><i class="fas fa-times-circle"></i> なし</td>
                        </tr>
                        <tr>
                            <td>料金体系</td>
                            <td class="highlight"><i class="fas fa-check-circle"></i> 明確・定額</td>
                            <td><i class="fas fa-check-circle"></i> 無料（商品価格に含む）</td>
                            <td><i class="fas fa-minus-circle"></i> 不明確</td>
                        </tr>
                        <tr>
                            <td>対応範囲</td>
                            <td class="highlight"><i class="fas fa-check-circle"></i> 全メーカー対応</td>
                            <td><i class="fas fa-times-circle"></i> 自社商品のみ</td>
                            <td><i class="fas fa-minus-circle"></i> 限定的</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta-section" style="background: var(--gradient-primary); color: var(--white);">
        <div class="container">
            <div class="cta-content animate-on-scroll">
                <h2>あなたも理想の車選びを始めませんか？</h2>
                <p>経験豊富なプロフェッショナルチームが、あなたの車選びを全力でサポートします。まずは無料相談からお気軽にお試しください。</p>
                <div class="cta-buttons">
                    <a href="index.php#booking" class="btn btn-secondary">
                        <i class="fas fa-calendar-check"></i>
                        <span>無料相談を予約</span>
                    </a>
                    <a href="pricing.php" class="btn" style="background: transparent; border: 2px solid white; color: white;">
                        <i class="fas fa-tags"></i>
                        <span>料金プランを見る</span>
                    </a>
                </div>
            </div>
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

.usp-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

.usp-card {
    background: white;
    padding: 2.5rem;
    border-radius: 1rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.usp-card:hover {
    transform: translateY(-5px);
}

.usp-icon {
    width: 80px;
    height: 80px;
    background: var(--gradient-secondary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    font-size: 2rem;
    color: white;
}

.usp-features {
    list-style: none;
    margin-top: 1.5rem;
}

.usp-features li {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
    color: var(--gray-700);
}

.usp-features i {
    color: var(--secondary-color);
    margin-right: 0.5rem;
}

.process-timeline {
    position: relative;
    max-width: 800px;
    margin: 0 auto;
}

.process-step {
    display: flex;
    align-items: flex-start;
    margin-bottom: 3rem;
    position: relative;
}

.process-step:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 30px;
    top: 60px;
    width: 2px;
    height: calc(100% + 1rem);
    background: var(--primary-color);
    opacity: 0.3;
}

.process-number {
    width: 60px;
    height: 60px;
    background: var(--gradient-primary);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.2rem;
    margin-right: 2rem;
    flex-shrink: 0;
}

.process-content h3 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.process-content ul {
    list-style: none;
    margin-top: 1rem;
}

.process-content li {
    padding: 0.25rem 0;
    color: var(--gray-600);
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.team-member {
    background: white;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.team-member:hover {
    transform: translateY(-5px);
}

.team-image {
    height: 250px;
    overflow: hidden;
}

.team-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.team-info {
    padding: 1.5rem;
}

.team-role {
    color: var(--secondary-color);
    font-weight: 600;
    margin-bottom: 1rem;
}

.team-credentials {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 1rem;
}

.team-credentials span {
    background: var(--gray-100);
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.8rem;
    color: var(--gray-700);
}

.comparison-table {
    overflow-x: auto;
}

.comparison-table table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.comparison-table th,
.comparison-table td {
    padding: 1rem;
    text-align: center;
    border-bottom: 1px solid var(--gray-200);
}

.comparison-table th {
    background: var(--gray-100);
    font-weight: 600;
}

.comparison-table th.highlight {
    background: var(--primary-color);
    color: white;
}

.comparison-table td.highlight {
    background: rgba(26, 35, 126, 0.05);
    font-weight: 600;
}

.comparison-table i.fa-check-circle {
    color: #4caf50;
}

.comparison-table i.fa-times-circle {
    color: #f44336;
}

.comparison-table i.fa-minus-circle {
    color: #ff9800;
}

.cta-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 2rem;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .process-step {
        flex-direction: column;
        text-align: center;
    }
    
    .process-number {
        margin: 0 auto 1rem;
    }
    
    .process-step::after {
        display: none;
    }
    
    .comparison-table {
        font-size: 0.9rem;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
