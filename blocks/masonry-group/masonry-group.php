<?php

add_action('init', function () {
  wp_enqueue_block_style('core/group', [
    'handle' => 'masonry-group',
    'src'    => get_stylesheet_directory_uri() . '/blocks/masonry-group/masonry-group.css',
    'path'   => get_stylesheet_directory() . '/blocks/masonry-group/masonry-group.css',
  ]);
});

// Register only (nothing is printed yet).
add_action('wp_enqueue_scripts', function () {
  wp_register_script(
    'grid-masonry',
    get_stylesheet_directory_uri() . '/masonry.js',
    [],
    '1.0',
    ['in_footer' => true, 'strategy' => 'defer']
  );
});

// Enqueue when a masonry grid is actually rendered.
add_filter('render_block', function ($content, $block) {
  if (!in_array($block['blockName'], ['core/group', 'core/post-template'], true)) {
    return $content;
  }

  $attrs   = $block['attrs'] ?? [];
  $class   = $attrs['className'] ?? '';
  $is_grid = ($attrs['layout']['type'] ?? '') === 'grid';

  if ($is_grid && str_contains($class, 'is-style-masonry')) {
    wp_enqueue_script('grid-masonry');
  }

  return $content;
}, 10, 2);