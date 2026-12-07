<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/asset.php'; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camille Mennesson UX-UI Designer</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
     <!-- Inter Sans serif -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" 
    rel="stylesheet">
     <!-- Styleguide CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo 'styles/styleguide.css?='.time(); ?>">
     <!-- Components CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo 'styles/components.css?='.time(); ?>">
    <!-- Specific Page CSS -->
    <link rel="stylesheet" type="text/css" media="all" href="<?php echo 'styles/btn.css?='.time(); ?>"/>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
</head>
    
<body id="btn">
<div class="bento-container">
    <div class="col-left">
        <div class="row row1"></div>
        <div class="row row2"></div>
        <div class="row row3">
            <div class="row-col left"></div>
            <div class="row-col right"></div>
        </div>
    </div>

    <div class="col-right">
        <div class="row top"></div>
        <div class="row bottom"></div>
    </div>
</div>

</body>
</html>
