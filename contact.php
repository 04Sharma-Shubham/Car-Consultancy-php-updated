<?php 
$page_title = "お問い合わせ";
include __DIR__ . '/includes/header.php'; 
?>

<main id="main-content">
    <!-- Hero Banner -->
    <section class="page-hero" style="background: linear-gradient(rgba(26, 35, 126, 0.8), rgba(26, 35, 126, 0.6)), url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-hero-title">お問い合わせ</h1>
                <p class="page-hero-subtitle">お気軽にご相談ください。専門スタッフが丁寧にお答えいたします</p>
                <nav class="breadcrumb">
                    <a href="index.php">ホーム</a>
                    <span>/</span>
                    <span>お問い合わせ</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Contact Methods Section -->
    <section class="section contact-methods">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">お問い合わせ方法</h2>
                <p class="section-subtitle animate-on-scroll">お客様のご都合に合わせて、様々な方法でお問い合わせいただけます</p>
            </div>
            
            <div class="contact-methods-grid">
                <div class="contact-method animate-on-scroll">
                    <div class="method-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>お電話でのお問い合わせ</h3>
                    <div class="method-details">
                        <p class="phone-number">87-9987-6345</p>
                        <p class="method-hours">受付時間：平日 9:00-18:00</p>
                        <p class="method-note">土日祝日は留守番電話にて承ります</p>
                    </div>
                    <a href="tel:87-9987-6345" class="btn btn-primary">
                        <i class="fas fa-phone"></i>
                        <span>今すぐ電話する</span>
                    </a>
                </div>
                
                <div class="contact-method animate-on-scroll">
                    <div class="method-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>メールでのお問い合わせ</h3>
                    <div class="method-details">
                        <p class="email-address">info@carconsultantpro.jp</p>
                        <p class="method-hours">24時間受付</p>
                        <p class="method-note">営業日24時間以内にご返信いたします</p>
                    </div>
                    <a href="mailto:info@carconsultantpro.jp" class="btn btn-primary">
                        <i class="fas fa-envelope"></i>
                        <span>メールを送る</span>
                    </a>
                </div>
                
                <div class="contact-method animate-on-scroll">
                    <div class="method-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>オンライン相談</h3>
                    <div class="method-details">
                        <p class="online-service">Zoom・Teams対応</p>
                        <p class="method-hours">平日 9:00-18:00</p>
                        <p class="method-note">事前予約制（無料相談30分）</p>
                    </div>
                    <a href="#contact-form" class="btn btn-primary">
                        <i class="fas fa-video"></i>
                        <span>オンライン相談予約</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="section contact-form-section" id="contact-form" style="background: var(--gray-50);">
        <div class="container">
            <div class="contact-form-container">
                <div class="form-header animate-on-scroll">
                    <h2>お問い合わせフォーム</h2>
                    <p>下記フォームにご記入いただき、送信ボタンを押してください。内容を確認後、担当者よりご連絡いたします。</p>
                </div>
                
                <form class="contact-form animate-on-scroll" id="main-contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">お名前 <span class="required">*</span></label>
                            <input type="text" class="form-input" name="name" placeholder="山田太郎" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">フリガナ</label>
                            <input type="text" class="form-input" name="furigana" placeholder="ヤマダタロウ">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">メールアドレス <span class="required">*</span></label>
                            <input type="email" class="form-input" name="email" placeholder="example@email.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">電話番号 <span class="required">*</span></label>
                            <input type="tel" class="form-input" name="phone" placeholder="87-9987-6345" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">お住まいの地域</label>
                            <select class="form-select" name="prefecture">
                                <option value="">選択してください</option>
                                <option value="北海道">北海道</option>
                                <option value="青森県">青森県</option>
                                <option value="岩手県">岩手県</option>
                                <option value="宮城県">宮城県</option>
                                <option value="秋田県">秋田県</option>
                                <option value="山形県">山形県</option>
                                <option value="福島県">福島県</option>
                                <option value="茨城県">茨城県</option>
                                <option value="栃木県">栃木県</option>
                                <option value="群馬県">群馬県</option>
                                <option value="埼玉県">埼玉県</option>
                                <option value="千葉県">千葉県</option>
                                <option value="東京都">東京都</option>
                                <option value="神奈川県">神奈川県</option>
                                <option value="新潟県">新潟県</option>
                                <option value="富山県">富山県</option>
                                <option value="石川県">石川県</option>
                                <option value="福井県">福井県</option>
                                <option value="山梨県">山梨県</option>
                                <option value="長野県">長野県</option>
                                <option value="岐阜県">岐阜県</option>
                                <option value="静岡県">静岡県</option>
                                <option value="愛知県">愛知県</option>
                                <option value="三重県">三重県</option>
                                <option value="滋賀県">滋賀県</option>
                                <option value="京都府">京都府</option>
                                <option value="大阪府">大阪府</option>
                                <option value="兵庫県">兵庫県</option>
                                <option value="奈良県">奈良県</option>
                                <option value="和歌山県">和歌山県</option>
                                <option value="鳥取県">鳥取県</option>
                                <option value="島根県">島根県</option>
                                <option value="岡山県">岡山県</option>
                                <option value="広島県">広島県</option>
                                <option value="山口県">山口県</option>
                                <option value="徳島県">徳島県</option>
                                <option value="香川県">香川県</option>
                                <option value="愛媛県">愛媛県</option>
                                <option value="高知県">高知県</option>
                                <option value="福岡県">福岡県</option>
                                <option value="佐賀県">佐賀県</option>
                                <option value="長崎県">長崎県</option>
                                <option value="熊本県">熊本県</option>
                                <option value="大分県">大分県</option>
                                <option value="宮崎県">宮崎県</option>
                                <option value="鹿児島県">鹿児島県</option>
                                <option value="沖縄県">沖縄県</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">お問い合わせ種別 <span class="required">*</span></label>
                            <select class="form-select" name="inquiry_type" required>
                                <option value="">選択してください</option>
                                <option value="consultation">無料相談のお申し込み</option>
                                <option value="service">サービス内容について</option>
                                <option value="pricing">料金について</option>
                                <option value="appointment">予約・スケジュール</option>
                                <option value="corporate">法人のお客様</option>
                                <option value="other">その他</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">希望連絡方法</label>
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="contact_method[]" value="phone">
                                <span class="checkmark"></span>
                                お電話
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="contact_method[]" value="email">
                                <span class="checkmark"></span>
                                メール
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="contact_method[]" value="online">
                                <span class="checkmark"></span>
                                オンライン面談
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">希望連絡時間帯</label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="contact_time" value="morning">
                                <span class="radiomark"></span>
                                午前中（9:00-12:00）
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="contact_time" value="afternoon">
                                <span class="radiomark"></span>
                                午後（13:00-17:00）
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="contact_time" value="evening">
                                <span class="radiomark"></span>
                                夕方以降（17:00-19:00）
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="contact_time" value="anytime">
                                <span class="radiomark"></span>
                                いつでも
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">お問い合わせ内容 <span class="required">*</span></label>
                        <textarea class="form-textarea" name="message" placeholder="ご質問やご相談内容を詳しくお聞かせください。車の購入予定時期、予算、希望車種などもお書きいただけると、より具体的なアドバイスが可能です。" rows="6" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label privacy-check">
                            <input type="checkbox" name="privacy_agreement" required>
                            <span class="checkmark"></span>
                            <a href="terms.php" target="_blank">プライバシーポリシー</a>に同意します <span class="required">*</span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary submit-btn">
                        <i class="fas fa-paper-plane"></i>
                        <span>送信する</span>
                    </button>
                    
                    <p class="form-note">
                        <i class="fas fa-info-circle"></i>
                        送信後、自動返信メールをお送りいたします。24時間以内に担当者よりご連絡いたします。
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- Office Information Section -->
    <section class="section office-info">
        <div class="container">
            <div class="office-grid">
                <div class="office-details animate-on-scroll">
                    <h2>オフィス情報</h2>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>所在地</h4>
                            <p>〒150-0001<br>東京都渋谷区神宮前1-2-3<br>Car Consultant Pro ビル 5F</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-train"></i>
                        </div>
                        <div class="info-content">
                            <h4>アクセス</h4>
                            <p>JR山手線「原宿駅」徒歩5分<br>東京メトロ「明治神宮前駅」徒歩3分<br>東京メトロ「表参道駅」徒歩8分</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4>営業時間</h4>
                            <p>平日：9:00 - 18:00<br>土曜：10:00 - 17:00<br>日曜・祝日：定休日</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="info-content">
                            <h4>駐車場</h4>
                            <p>提携駐車場あり<br>（2時間まで無料）<br>事前にお申し付けください</p>
                        </div>
                    </div>
                </div>
                
                <div class="office-map animate-on-scroll">
                    <h3>アクセスマップ</h3>
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3241.0977354444!2d139.70193831525394!3d35.67027998019625!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188ca40296d2d1%3A0x5b1e4a8b4b4b4b4b!2z5p2x5Lqs6YO95riL6LC35Yy65oi_5a6u5YmN!5e0!3m2!1sja!2sjp!4v1620000000000!5m2!1sja!2sjp" 
                            width="100%" 
                            height="300" 
                            style="border:0; border-radius: 1rem;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                    <div class="map-links">
                        <a href="https://goo.gl/maps/example" target="_blank" class="btn btn-outline">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Google Mapsで開く</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section faq-section" style="background: var(--gray-50);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">よくあるご質問</h2>
                <p class="section-subtitle animate-on-scroll">お問い合わせの前に、こちらもご確認ください</p>
            </div>
            
            <div class="faq-container">
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>相談は本当に無料ですか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>はい、初回相談（30分）は完全無料です。お客様の状況をお聞きして、最適なサービスプランをご提案いたします。無理な勧誘は一切ございませんので、お気軽にご相談ください。</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>オンラインでの相談は可能ですか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>はい、ZoomやMicrosoft Teamsを使用したオンライン相談に対応しております。全国どこからでもご利用いただけます。事前にお申し込みいただければ、専用のミーティングルームをご用意いたします。</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>土日祝日の対応は可能ですか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>土曜日は10:00-17:00で営業しております。日曜・祝日は定休日ですが、事前にご相談いただければ特別対応も可能です。お急ぎの場合はメールでお問い合わせください。</p>
                    </div>
                </div>
                
                <div class="faq-item animate-on-scroll">
                    <div class="faq-question">
                        <h4>どのくらいで返事がもらえますか？</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>メールでのお問い合わせは営業日24時間以内にご返信いたします。お急ぎの場合はお電話でのお問い合わせをおすすめします。</p>
                    </div>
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

.contact-methods-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.contact-method {
    background: white;
    padding: 2.5rem;
    border-radius: 1rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
}

.contact-method:hover {
    transform: translateY(-5px);
}

.method-icon {
    width: 80px;
    height: 80px;
    background: var(--gradient-secondary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
}

.contact-method h3 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
}

.method-details {
    margin-bottom: 2rem;
}

.phone-number,
.email-address,
.online-service {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.method-hours {
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 0.5rem;
}

.method-note {
    color: var(--gray-600);
    font-size: 0.9rem;
}

.contact-form-container {
    max-width: 800px;
    margin: 0 auto;
}

.form-header {
    text-align: center;
    margin-bottom: 3rem;
}

.form-header h2 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.contact-form {
    background: white;
    padding: 3rem;
    border-radius: 1.5rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--primary-color);
}

.required {
    color: var(--secondary-color);
}

.form-input,
.form-select,
.form-textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 0.5rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: var(--white);
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 120px;
}

.checkbox-group,
.radio-group {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.checkbox-label,
.radio-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-weight: 500;
}

.checkbox-label input,
.radio-label input {
    display: none;
}

.checkmark,
.radiomark {
    width: 20px;
    height: 20px;
    border: 2px solid var(--gray-300);
    margin-right: 0.5rem;
    transition: all 0.3s ease;
}

.checkmark {
    border-radius: 4px;
}

.radiomark {
    border-radius: 50%;
}

.checkbox-label input:checked + .checkmark {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.checkbox-label input:checked + .checkmark::after {
    content: '✓';
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
}

.radio-label input:checked + .radiomark {
    border-color: var(--primary-color);
}

.radio-label input:checked + .radiomark::after {
    content: '';
    width: 8px;
    height: 8px;
    background: var(--primary-color);
    border-radius: 50%;
    margin: 4px;
    display: block;
}

.privacy-check {
    margin-bottom: 2rem;
}

.privacy-check a {
    color: var(--primary-color);
    text-decoration: none;
}

.privacy-check a:hover {
    text-decoration: underline;
}

.submit-btn {
    width: 100%;
    padding: 1.2rem;
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

.form-note {
    text-align: center;
    color: var(--gray-600);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.office-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: start;
}

.office-details h2 {
    color: var(--primary-color);
    margin-bottom: 2rem;
}

.info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: white;
    border-radius: 1rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.info-icon {
    width: 50px;
    height: 50px;
    background: var(--gradient-secondary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    font-size: 1.2rem;
    color: white;
    flex-shrink: 0;
}

.info-content h4 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.info-content p {
    color: var(--gray-700);
    line-height: 1.6;
}

.office-map h3 {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.map-container {
    margin-bottom: 1rem;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.map-links {
    text-align: center;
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
    max-height: 200px; /* Adjust as needed for content */
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    .office-grid {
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
        const answer = item.querySelector('.faq-answer');

        question.addEventListener('click', () => {
            const isActive = item.classList.contains('active');

            // Close all FAQ items first
            faqItems.forEach(faq => {
                faq.classList.remove('active');
                faq.querySelector('.faq-answer').style.maxHeight = '0';
            });

            // If the clicked item was not active, open it
            if (!isActive) {
                item.classList.add('active');
                answer.style.maxHeight = answer.scrollHeight + 'px'; // Set max-height to scrollHeight for smooth transition
            }
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>