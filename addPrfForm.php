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
                <div class="panel panel-success">
                    <div class="panel-heading">Ajouter Professeur</div>
                    <div class="panel-body">
                        <form action="addPrfHandler.php" method="post">
                            <div class="form-group">
                                <label for="">Nom & Prénom</label>
                                <input type="text" name="np" class="form-control" placeholder="entrer le nom et le prénom">
                            </div>
                            <div class="form-group">
                                <label for="">PPR</label>
                                <input type="text" name="ppr" class="form-control" placeholder="entrer le PPR">
                            </div>
                            <div class="form-group">
                                <input type="submit" name="submit" class="form-control btn btn-success" value="Ajouter">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>