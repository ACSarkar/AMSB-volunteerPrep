<!--<h2><?= esc($title) ?></h2>
<h2>List of Books</h2>-->

<!--<h3> <a href="http://localhost:8080/books/new">Add book</a> </h3>-->
<h3>
    <form action="http://localhost:8080/books/new">
        <input type="submit" value="Add book" />
    </form>

    <?php
        if(session()->getFlashdata('status')) {
            ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('status'); ?>
                   <!-- <button type="button" class="btn-close" data-bs-dismiss="alert" label="Close"></button> -->
                </div>
            <?php
        }
    ?>

</h3>

<?php if ($books_list !== []): ?>

    <?php foreach ($books_list as $book_item): ?>

        <h3>
            <?= esc($book_item['title']) ?>

            <div style="display: flex;">
                <form action="<?= base_url('books/edit/'.$book_item['title']) ?>">
                    <input type="submit" value="Edit" />
                </form>
                <form action="<?= base_url('books/delete/'.$book_item['title']) ?>">
                    <input type="submit" value="Delete" />
                </form>
            </div>

        </h3>

        <div class="main">
            <p>Author: <?= esc($book_item['author']) ?> </p>
            <p>Released: <?= esc($book_item['year']) ?> </p>
            <p>Genre: <?= esc($book_item['genre']) ?> </p>
            <!--<a href = "<?= base_url('books/edit/'.$book_item['title']) ?>" class="btn btn-primary btn sm">Edit</a>-->
        </div>
        <!--<p><a href="/books/<?= esc($book_item['title'], 'url') ?>">View book</a></p>-->

    <?php endforeach ?>

<?php else: ?>

    <h3>No Books</h3>

    <p>Unable to find any books for you.</p>

<?php endif ?>
