<?php
/**
 * Template Name: Full Screen (No Title)
 * Template Post Type: page
 *
 * Keeps the site navigation but drops the page title and header media, so
 * the page content starts directly below the nav. Meant for full-screen
 * experiences such as the virtual tour.
 *
 * The title is still printed as a visually hidden h1, so the page keeps a
 * heading for screen readers and search engines.
 *
 * Header behavior is set in includes/template-fullscreen-app-functions.php.
 */
?>
<?php get_header(); the_post(); ?>

<article class="<?php echo $post->post_status; ?> post-list-item">
	<h1 class="sr-only"><?php the_title(); ?></h1>
	<?php the_content(); ?>
</article>

<?php get_footer(); ?>
