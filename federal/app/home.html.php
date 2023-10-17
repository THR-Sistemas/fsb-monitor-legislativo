<?php $template = new tpl\Monitor() ?>
<?php $template->mainFull = true ?>

<?php $template->iniCss() ?>
    <link rel="stylesheet" href="home.css">
<?php $template->fimCss() ?>

<?php $template->iniMain() ?>
    <div id="carousel">
        <img id="img-1" src="img-1.jpeg" alt="herói 1">
        <img id="img-2"
             srcset="hero-2.jpg 3000w,img-2.jpeg 4300w"
             sizes="3000px, (min-width: 1024px) 4300px"
             src="hero-2.jpg" alt="herói 2">
        <img id="img-3"
             srcset="hero-3.jpg 3000w, img-3.jpeg 3595w"
             sizes="(max-width: 1023px) 3595px, 3000px"
             src="hero-3.jpg" alt="herói 3">
        <img id="img-4" src="img-4.jpeg" alt="herói 4">
    </div>
    <div id="carousel-controls" class="largura-maxima">
        <a class="sel" data-id="img-1"></a>
        <a data-id="img-2"></a>
        <a data-id="img-3"></a>
        <a data-id="img-4"></a>
    </div>
    <div id="carousel-texts" class="largura-maxima">
        <p class="img-1 show">
            Estamos presentes onde você precisa, mas não pode estar.
        </p>
        <p class="img-2">
            Há 16 anos conectamos o mundo dos negócios e das relações governamentais.
        </p>
        <p class="img-3">
            Oferecemos a mais completa cobertura de projetos de lei em tramitação.
        </p>
        <p class="img-4">
            Somos sua segurança jurídica, mas pode chamar de parceiros mesmo.
        </p>
    </div>
    <div id="icon-monitor"></div>
    <div class="botoes largura-maxima">
        <a href="nossos-produtos.php" class="button">Nossos produtos</a>
    </div>
<?php $template->fimMain() ?>

<?php $template->iniJs() ?>
    <script type="module" src="home.js"></script>
<?php $template->fimJs() ?>

<?php $template->renderiza() ?>