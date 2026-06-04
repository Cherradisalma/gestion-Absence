<?php require_once('./securiteBySession.php'); ?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="./static/css/style.css">
</head>
<body>
    <?php require_once('./includes/navbar.php'); ?>

    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-warning">
                    <div class="panel-heading">
                        Avertissement de l'etudiant (e) : <span class="label label-primary"><?= $_GET['etd']; ?></span> 
                    </div>
                    <div class="panel-body">
                        <form action="addAvertissementHandler.php" method="post">
                            <input type="hidden" name="etd" value="<?= $_GET['etd']; ?>">
                            <input type="hidden" name="mod" value="<?= $_GET['mod']; ?>">   
                            <div class="form-group">
                                <textarea name="avert" placeholder="avertissement ...." rows="20" cols="70" required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <input type="submit" name="submit" class="form-control btn btn-danger" value="Avertir">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>