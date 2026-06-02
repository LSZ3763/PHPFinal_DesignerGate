<?php
// 1. 接收網址傳過來的篩選參數
$type = $_GET['type'] ?? '';
$cat = $_GET['cat'] ?? '';

// 2. 準備翻譯對照字典
$typeName = ['uiux' => 'UI/UX設計', 'physical' => '實物設計', 'visual' => '視覺設計'][$type] ?? '未獲取領域';
$catName = ['inspiration' => '靈感推薦', 'tutorial' => '精選教學', 'material' => '常用素材'][$cat] ?? '未獲取分類';

// 3. 讀取 JSON 資料檔
$resourcesList = [];
$dataFile = 'resources.json';

if (file_exists($dataFile)) {
    $all_data = json_decode(file_get_contents($dataFile), true);
    if (is_array($all_data) && isset($all_data[$type][$cat])) {
        $resourcesList = $all_data[$type][$cat];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title><?php echo $typeName . " - " . $catName; ?></title>
    <link rel="stylesheet" href="style.css?v=163">
</head>
<body style="background: #4564f1; color="White">

<div style="width : 100%; max-width: 1500px; margin: 0 auto; box-sizing: border-box; position: relative; padding: 20px;">
    
    <div style="text-align: center; padding-top: 8vh; padding-bottom: 20px;">
        <h1><?php echo $typeName; ?> | <?php echo $catName; ?></h1>
        <big style="color: #eee;">為您精選的優質設計傳送門</big>
    </div>

    <div class="resource-grid">
        <?php if (count($resourcesList) > 0): ?>
            <?php foreach ($resourcesList as $res): ?>
                <div class="resource-card">
                    <h2 class="res-title"><?php echo $res['title']; ?></h2>
                    
                    <?php if (!empty($res['tags']) && is_array($res['tags'])): ?>
                        <div class="res-tags-container">
                            <?php foreach ($res['tags'] as $tag): ?>
                                <?php 
                                    $tagClass = 'tag-default';
                                    if (strpos($tag, '網頁') !== false) $tagClass = 'tag-web';
                                    elseif (strpos($tag, 'App') !== false) $tagClass = 'tag-app';
                                    elseif (strpos($tag, '產品') !== false) $tagClass = 'tag-product';
                                    elseif (strpos($tag, '室内') !== false) $tagClass = 'tag-indoor';
                                    elseif (strpos($tag, '建築') !== false) $tagClass = 'tag-building';
                                    elseif (strpos($tag, '遊戲') !== false) $tagClass = 'tag-game';
                                    elseif (strpos($tag, '企業') !== false) $tagClass = 'tag-business';
                                    elseif (strpos($tag, '包裝') !== false) $tagClass = 'tag-package';
                                    elseif (strpos($tag, '插畫') !== false) $tagClass = 'tag-draw';
                                    elseif (strpos($tag, '動態') !== false) $tagClass = 'tag-movement';
                                    elseif (strpos($tag, '角色') !== false) $tagClass = 'tag-character';
                                    elseif (strpos($tag, '服裝') !== false) $tagClass = 'tag-cloth';
                                    elseif (strpos($tag, '家具') !== false) $tagClass = 'tag-residence';
                                ?>
                                <span class="res-tag <?php echo $tagClass; ?>"><?php echo htmlspecialchars($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <p class="res-desc"><?php echo $res['description']; ?></p>
                    
                    <details class="res-details">
                        <summary>點擊查看大致教學與避坑指南</summary>
                        <div class="res-tutorial"><?php echo nl2br($res['tutorial']); ?></div>
                    </details>

                    <a href="<?php echo $res['url']; ?>" target="_blank" class="res-btn">前往該網站 ↗</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; margin-top: 50px;">此分類目前還沒有放入推薦網站喔，敬請期待！</p>
        <?php endif; ?>
    </div>

    <div class="fixed-back-container">
        <a href="javascript:history.back()" class="square-button">返回上一頁</a>
    </div>
</div>

</body>
</html>