<?php
// Latar animasi besar untuk halaman login / registrasi
?>
<div class="auth-scene" aria-hidden="true">
    <span class="blob bl1"></span>
    <span class="blob bl2"></span>
    <span class="blob bl3"></span>

    <div class="gbottle gb1"><?= bottle_svg(75, 'g1') ?></div>
    <div class="gbottle gb2"><?= bottle_svg(45, 'g2') ?></div>
    <div class="gbottle gb3"><?= bottle_svg(90, 'g3') ?></div>
    <div class="gbottle gb4"><?= bottle_svg(25, 'g4') ?></div>

    <span class="gemoji ge1">♻️</span>
    <span class="gemoji ge2">⭐</span>
    <span class="gemoji ge3">🥤</span>
    <span class="gemoji ge4">🏆</span>
    <span class="gpts gp1">+1.000</span>
    <span class="gpts gp2">LEVEL UP!</span>

    <?php
    $bubs = [[8,70,13,0],[18,110,16,5],[30,50,11,3],[44,90,15,8],[58,60,12,1],[70,120,18,6],[82,55,10,4],[92,85,14,9]];
    foreach ($bubs as $b): ?>
        <span class="bub" style="left:<?= $b[0] ?>%;width:<?= $b[1] ?>px;height:<?= $b[1] ?>px;animation-duration:<?= $b[2] ?>s;animation-delay:-<?= $b[3] ?>s"></span>
    <?php endforeach; ?>

    <svg class="wave-big w1" viewBox="0 0 2400 120" preserveAspectRatio="none"><path d="M0 60 Q150 0 300 60 T600 60 T900 60 T1200 60 T1500 60 T1800 60 T2100 60 T2400 60 V120 H0 Z"/></svg>
    <svg class="wave-big w2" viewBox="0 0 2400 120" preserveAspectRatio="none"><path d="M0 60 Q150 0 300 60 T600 60 T900 60 T1200 60 T1500 60 T1800 60 T2100 60 T2400 60 V120 H0 Z"/></svg>
</div>
