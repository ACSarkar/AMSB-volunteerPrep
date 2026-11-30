<!--<h2><?= esc($title) ?></h2>-->
<h2>Add a book</h2>


<?= session()->getFlashdata('error') ?>
<?= validation_list_errors() ?>

<form action="/books" method="post">
    <?= csrf_field() ?>

    <label for="title">Title</label>
    <input type="input" name="title" value="<?= set_value('title') ?>">
    <br>

    <label for="author">Author</label>
    <input type="input" name="author" value="<?= set_value('author') ?>">
    <br>

    <label for="year">Year</label>
    <input type="input" name="year" value="<?= set_value('year') ?>">
    <br>

    <label for="genre">Genre</label>
    <input type="input" name="genre" value="<?= set_value('genre') ?>">
    <br>

    <!-- <label for="body">Text</label>
    <textarea name="body" cols="45" rows="4"><?= set_value('body') ?></textarea>
    <br> -->

    <input type="submit" name="submit" value="Add book">
</form>
