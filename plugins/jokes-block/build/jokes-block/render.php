<?php
/**
 * PHP file to use when rendering the block type on the server to show on the front end.
 *
 * The following variables are exposed to the file:
 *     $attributes (array): The block attributes.
 *     $content (string): The block default content.
 *     $block (WP_Block): The block instance.
 *
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */
?>

<?php
$padding = esc_attr($attributes['buttonPaddingVertical']) . 'px ' . esc_attr($attributes['buttonPaddingHorizontal']) . 'px';
$bg_color = esc_attr($attributes['buttonColor']);
$text_color = esc_attr($attributes['buttonTextColor']);
?>


<div class="jokes-start-screen">
    <button
        class="punch-it-btn"
        style="background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>; padding: <?php echo $padding; ?>; border-radius: 6px; cursor: pointer;"
    >
        Punch it
    </button>
</div>

<div class="jokes-block" style="display:none;">
    <div class="jokes-block-filter">
        <button
            class="fetch-jokes-btn"
            style="background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>; padding: <?php echo $padding; ?>; border-radius: 6px; cursor: pointer;"
        >
            Give me jokes
        </button>

        <select class="jokes-filter" id="jokes-filter">
            <option value="all">All types</option>
        </select>
    </div>
    <ul class="jokes-list"></ul>

    <div class="buttons-row">
        <button
            class="fetch-more-jokes-btn"
            style="background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>; padding: <?php echo $padding; ?>; border-radius: 6px; cursor: pointer;"
        >
            Give me more jokes
        </button>

        <button
            class="reset-jokes-btn"
            style="background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>; padding: <?php echo $padding; ?>; border-radius: 6px; cursor: pointer;"
        >
            Reset
        </button>
    </div>
</div>