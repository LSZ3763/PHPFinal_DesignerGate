<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>DesignerGate</title>
    <link rel="stylesheet" href="style.css?v=141">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@100..900&family=Space+Mono&display=swap" rel="stylesheet">
</head> 
<body style="background: #4564f1; color: white;">

    <div id="intro-overlay">
        <div class="intro-content">
            <h1 class="intro-title">DESIGNER GATE</h1>
            <p class="intro-subtitle">跨越領域的設計資源一站式傳送門</p>
        </div>
    </div>

   <?php
        echo "<h1>歡迎來到 DesignerGate</h1><br/>";
        echo "<big>這裡提供各式各樣的設計資源</big><br/>";

        echo '<div class="circular-button-container">';
        
        // 👑 第一組：UIUX 按鈕與專屬文字
        echo '<div class="button-group">';
        echo '<a href="uiux.php" class="circular-button" id="btn-uiux" data-hover="探索介面與使用者體驗設計"></a>';
        echo '<div class="btn-label">UI/UX設計</div>'; // 👈 這裡可以自由更改你想顯示的字
        echo '</div>';

        // 👑 第二組：實物設計按鈕與專屬文字
        echo '<div class="button-group">';
        echo '<a href="physical.php" class="circular-button" id="btn-physical" data-hover="尋找產品與實體製作資源"></a>';
        echo '<div class="btn-label">實物設計</div>'; // 👈 這裡可以自由更改你想顯示的字
        echo '</div>';

        // 👑 第三組：視覺設計按鈕與專屬文字
        echo '<div class="button-group">';
        echo '<a href="visual.php" class="circular-button" id="btn-visual" data-hover="激發平面與視覺創作靈感"></a>';
        echo '<div class="btn-label">視覺設計</div>'; // 👈 這裡可以自由更改你想顯示的字
        echo '</div>';

        echo '</div>';
    ?>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // 3000 毫秒 = 3 秒
            setTimeout(() => {
                const overlay = document.getElementById('intro-overlay');
                
                // 叫 CSS 開始執行「淡出透明」動畫
                overlay.classList.add('fade-out');
                
                // 等 0.5 秒淡出動畫播完後，徹底拔除區塊，下方的按鈕才能被點擊
                setTimeout(() => {
                    overlay.style.display = 'none';
                }, 800);
                
            }, 3500); 
        });
    </script>

</body>
</html>