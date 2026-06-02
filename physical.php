<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>實物設計</title>
    <link rel="stylesheet" href="style.css?v=170">
</head>
<body style="background: #4564f1; color: white;">
<?php
    echo "<h1>實物設計</h1><br/>";
    echo "<big>根據需求選擇相應的資源</big><br/>";
    
    echo '<div class="circular-button-container">';
    
    // 👑 第一組：靈感
    echo '<div class="button-group">';
    echo '<a href="page.php?type=physical&cat=inspiration" class="circular-button" id="btn-phys-insp" data-hover="打破框架，激發你的無限創意"></a>';
    echo '<div class="btn-label">靈感</div>';
    echo '</div>';

    // 👑 第二組：教學
    echo '<div class="button-group">';
    echo '<a href="page.php?type=physical&cat=tutorial" class="circular-button" id="btn-phys-tut" data-hover="從零開始，學習專業軟體技能"></a>';
    echo '<div class="btn-label">教學</div>';
    echo '</div>';

    // 👑 第三組：素材
    echo '<div class="button-group">';
    echo '<a href="page.php?type=physical&cat=material" class="circular-button" id="btn-phys-mat" data-hover="高品質免費資源，隨下隨用"></a>';
    echo '<div class="btn-label">素材</div>';
    echo '</div>';

    echo '</div>';

    echo '<div class="square-button-container">';
    echo '<br/><a href="Mainpage.php" class="square-button">返回首頁</a>';
    echo '</div>';
?>
</body>
</html>