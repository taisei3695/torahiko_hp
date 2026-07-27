<?php
/**
 *  404
 * class名はcontact系を転用してますわざわざ作ると記述が多くなるので(言い訳)
 */
?>

<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
    <section class="contact">
      <div class="contact__inner">
        <?php 
        get_template_part('components/Heading', null, [
            'tag'   => 'h1',  
            'type'  => 'h1',
            'text'  => "お探しのページを見つけられませんでした。",
            'class' => 'contact__heading',
        ]); 
        ?>
        <div class="contact__body">
          
        <p class="contact__message">
          申し訳ありません、このページは削除されたか、URLが変更された可能性があります。
        </p>

          <?php get_template_part('components/GradationButton', null, [
          'text' => 'TOPに戻る',
          'url'  => '/',
              'class' => 'contact-thanks__button',
          ]); 
          ?>
        </div>
      </div>
    </section>



</main>

<?php get_footer();?>