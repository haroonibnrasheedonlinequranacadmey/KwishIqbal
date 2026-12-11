<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/site-data.php';
$pageTitle=($pageData['title']??'Page').' | Kawish Iqbal';
$metaDescription=$pageData['description']??'Explore services and work by Kawish Iqbal, Full Stack Web Developer.';
require __DIR__.'/header.php';
?>
<main id="main" class="inner-page">
<section class="inner-hero"><div class="container inner-hero-grid"><div><p class="eyebrow"><?=e($pageData['eyebrow']??'KAWISH IQBAL / PORTFOLIO')?></p><h1><?=e($pageData['headline']??$pageData['title'])?></h1><p class="inner-lead"><?=e($pageData['description']??'')?></p><div class="hero-actions"><a class="button button-primary" href="contact.php">Start a project <span>↗</span></a><a class="button button-secondary" href="portfolio.php">Explore portfolio</a></div></div><div class="inner-hero-image"><img src="<?=e($pageData['image']??'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1100&q=85')?>" alt="<?=e($pageData['image_alt']??'Developer workspace')?>" loading="eager"></div></div></section>
<?php foreach(($pageData['sections']??[]) as $si=>$section): ?>
<section class="section-pad <?=($si%2===1?'section-soft':'')?>"><div class="container"><div class="section-heading <?=!empty($section['center'])?'centered':''?>"><p class="eyebrow"><?=e($section['eyebrow']??'WHAT TO EXPECT')?></p><h2><?=e($section['title']??'')?></h2><?php if(!empty($section['text'])):?><p class="section-note"><?=e($section['text'])?></p><?php endif;?></div>
<?php if(!empty($section['body'])):?><div class="inner-body"><?= $section['body'] ?></div><?php endif;?>
<?php if(!empty($section['cards'])):?><div class="inner-cards"><?php foreach($section['cards'] as $card):?><article class="inner-card"><?php if(!empty($card['image'])):?><img src="<?=e($card['image'])?>" alt="<?=e($card['alt']??$card['title'])?>" loading="lazy"><?php endif;?><div class="inner-card-content"><span class="inner-card-icon"><?=e($card['icon']??'✦')?></span><h3><?=e($card['title'])?></h3><p><?=e($card['text'])?></p><?php if(!empty($card['link'])):?><a href="<?=e($card['link'])?>"><?=e($card['link_text']??'Learn more')?> ↗</a><?php endif;?></div></article><?php endforeach;?></div><?php endif;?>
</div></section>
<?php endforeach;?>
<section class="inner-cta"><div class="container"><p class="eyebrow">HAVE A PROJECT IN MIND?</p><h2>Let's turn your idea into a useful digital experience.</h2><a class="button button-primary" href="contact.php">Discuss your project ↗</a></div></section>
</main>
<?php require __DIR__.'/footer.php'; ?>
