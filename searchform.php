<form action="/" method="get" class="my-3">
    <!-- Hidden input to pass the tag -->
    <input type="hidden" name="tag" value="test5">
    <label for="search"></label>
    <input type="text" name="s" id="search" value="<?php echo get_search_query(); ?>" required />

    <button type="submit">Search!</button>
</form>