<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../../css/stylesheet.css">
   <?php if (!empty($extra_css)): ?>
      <?php foreach ((array)$extra_css as $css): ?>
         <link rel="stylesheet" href="<?= htmlspecialchars($css, ENT_QUOTES, 'UTF-8') ?>">
      <?php endforeach; ?>
   <?php endif; ?>
   <title><?= htmlspecialchars($page_title ?? 'アイデア倉庫', ENT_QUOTES, 'UTF-8') ?></title>
</head>