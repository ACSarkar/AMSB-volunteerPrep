<h2>Edit book info</h2>


<?= session()->getFlashdata('error') ?>
<?= validation_list_errors() ?>

<!--<form action="/books" method="post">-->
<form action="<?= base_url('books/update/'.$books['title']) ?>" method="post">
    <input type="hidden" name="_method" value="put" />

    <?= csrf_field() ?>

    <label for="title">Title</label>
    <input type="input" name="title" value="<?= $books['title'] ?>">
    <br>

    <label for="author">Author</label>
    <input type="input" name="author" value="<?= $books['author'] ?>">
    <br>

    <label for="year">Year</label>
    <input type="input" name="year" value="<?= $books['year'] ?>">
    <br>

    <label for="genre">Genre</label>
    <input type="input" name="genre" value="<?= $books['genre'] ?>">
    <br>

    <!-- <label for="body">Text</label>
    <textarea name="body" cols="45" rows="4"><?= set_value('body') ?></textarea>
    <br> -->

    <input type="submit" name="submit" value="Update book">
</form>
