<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Car Consultant Pro' : 'Car Consultant Pro - プロフェッショナル自動車コンサルティング'; ?></title>
    <meta name="description" content="Car Consultant Pro - 日本最高の自動車コンサルティングサービス。専門的なアドバイスで最適な車選びをサポートします。">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700;900&family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/png" href="assets/images/car-favicon.png">
</head>
<body>
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loader">
            <div class="car-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="loading-text">Car Consultant Pro</div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="index.php">
                        <i class="fas fa-car-side"></i>
                        <span>Car Consultant Pro</span>
                    </a>
                </div>
                
                <div class="nav-menu" id="nav-menu">
                    <ul class="nav-list">
                        <li class="nav-item">
                            <a href="index.php" class="nav-link">
                                <i class="fas fa-home"></i>
                                <span>ホーム</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="why-us.php" class="nav-link">
                                <i class="fas fa-star"></i>
                                <span>なぜ私たち</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="pricing.php" class="nav-link">
                                <i class="fas fa-tags"></i>
                                <span>料金プラン</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="reviews.php" class="nav-link">
                                <i class="fas fa-comments"></i>
                                <span>お客様の声</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="contact.php" class="nav-link">
                                <i class="fas fa-envelope"></i>
                                <span>お問い合わせ</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-toggle" id="nav-toggle">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Scroll to Top Button -->
    <button id="scroll-to-top" class="scroll-to-top">
        <i class="fas fa-chevron-up"></i>
    </button>
