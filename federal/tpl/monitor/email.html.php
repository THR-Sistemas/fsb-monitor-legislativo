<?php /* @var $this \tpl\monitor\Email */ ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
</head>
<body>
<table width="100%" style="font-family: Arial, 'sans-serif'; max-width: 719px;">
    <tr style="background: url(<?= $this->img ?><?= $this->tema ?>.png); height: 66px">
        <td>
            <p style="font-family: Arial, 'sans-serif';color: white;font-size: 1rem;font-style: italic;
            font-weight: bold; padding-left: 1rem;">
                <?= $this->titulo ?>
            </p>
        </td>
    </tr>
    <?= $this->main ?>
    <tr>
        <td>
            <br>
            <br>
        </td>
    </tr>
    <tr style="background: url(<?= $this->img ?>rodape.png) no-repeat; background-size: contain; height: 80px">
        <td></td>
    </tr>
</table>
</body>
</html>
