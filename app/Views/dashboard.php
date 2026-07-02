<?= view('layout/header') ?>

<?= view('layout/sidebar') ?>

<?= view('layout/topbar') ?>


<div class="right_col" role="main">

    <?php if(isset($contenido)): ?>

            <?= $this->include($contenido) ?>

    <?php endif; ?>

</div>

<?= view('layout/footer') ?>